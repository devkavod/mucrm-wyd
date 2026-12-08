function showAlert({ title, text, icon = "success" }) {
  $(".mucrm-alert-overlay").remove();

  const isError = icon === "error";
  const accentColor = isError
    ? "text-rose-500 bg-rose-500/10 border-rose-500/20"
    : "text-emerald-500 bg-emerald-500/10 border-emerald-500/20";

  const iconSymbol = isError
    ? `<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>`
    : `<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>`;

  const alertHtml = `
        <div class="mucrm-alert-overlay fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm">
            <div class="mucrm-alert bg-zinc-950 border border-zinc-800 w-full max-w-sm  rounded p-6 shadow-2xl text-center animate-fade-in">
                <div class="mx-auto flex items-center justify-center w-14 h-14 rounded-full border mb-4 ${accentColor}">
                    ${iconSymbol}
                </div>
                <h3 class="text-lg font-bold text-zinc-100 tracking-wide">${title}</h3>
                <p class="text-sm text-zinc-400 mt-2 leading-relaxed break-words">${text}</p>
                ${
                  title !== "Instalando"
                    ? `<button type="button" class="mucrm-alert-close mt-5 w-full bg-zinc-100 hover:bg-zinc-200 text-zinc-950 font-bold py-2.5 px-4 rounded text-xs uppercase tracking-wider transition-colors">Fechar</button>`
                    : `<div class="mt-5 flex justify-center"><div class="w-5 h-5 border-2 border-zinc-500 border-t-zinc-200 rounded-full animate-spin"></div></div>`
                }
            </div>
        </div>
    `;

  $("body").append(alertHtml);
}

$(document).on("click", ".mucrm-alert-close", function () {
  $(this).closest(".mucrm-alert-overlay").remove();
});

function handleResponse(response, form = null) {
  if (response.message) {
    showAlert({
      title: response.title || "Aviso",
      text: response.message,
      icon: response.icon || "success",
    });
  }

  if (response.clear && form) {
    form.trigger("reset");
  }

  if (response.redirect) {
    setTimeout(() => (window.location.href = response.redirect), 1600);
  }

  if (response.refresh) {
    setTimeout(() => window.location.reload(), 2000);
  }
}

function currentDriver() {
  return $('input[name="driver"]:checked').val() || "sqlsrv";
}

function applyDriverDefaults(driver) {
  const isMysql = driver === "mysql";

  $("#port").val(isMysql ? "3306" : "1433");

  const user = $("#username");
  if (!user.data("touched")) {
    user.val(isMysql ? "root" : "sa");
  }

  const db = $("#dbname");
  if (!db.data("touched")) {
    db.val(isMysql ? "mucrm" : "MuOnline");
  }
}

$("#username, #dbname").on("input", function () {
  $(this).data("touched", true);
});

$('input[name="driver"]').on("change", function () {
  applyDriverDefaults(currentDriver());
});

$(document).on("submit", "#install-form", function (e) {
  e.preventDefault();

  const form = $(this);
  const data = new FormData(form[0]);

  $.ajax({
    url: form.attr("action"),
    method: "POST",
    data,
    processData: false,
    contentType: false,
    dataType: "json",
    beforeSend: () => {
      showAlert({
        title: "Instalando",
        text: "Conectando ao banco e executando as migrations...",
        icon: "success",
      });
    },
    success: (response) => handleResponse(response, form),
    error: (xhr) => {
      let message = "Falha interna ao processar a instalação.";
      try {
        const parsed = JSON.parse(xhr.responseText);
        if (parsed && parsed.message) message = parsed.message;
      } catch (_) {}
      showAlert({ title: "Erro crítico", text: message, icon: "error" });
    },
  });
});

$(function () {
  applyDriverDefaults(currentDriver());
});
