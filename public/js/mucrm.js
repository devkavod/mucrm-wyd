const lucideIconAttrs = {
  "stroke-width": 2,
  "stroke-linecap": "round",
  "stroke-linejoin": "round",
};

document.addEventListener("DOMContentLoaded", () => {
  lucide.createIcons({ attrs: lucideIconAttrs });
});

window.addEventListener("alpine:init", () => {
  Alpine.data("MUCRMSlider", (totalSlides) => ({
    active: 0,
    timer: null,
    total: totalSlides,
    isWaiting: false,

    init() {
      this.startTimer();
      document.addEventListener("visibilitychange", () => {
        if (document.hidden) {
          this.stopTimer();
        } else {
          this.startTimer();
        }
      });
    },

    startTimer() {
      this.stopTimer();
      this.timer = setInterval(() => {
        this.next();
      }, 5000);
    },

    stopTimer() {
      if (this.timer) clearInterval(this.timer);
    },

    handleNav(direction) {
      if (this.isWaiting) return;

      this.isWaiting = true;

      if (direction === "next") {
        this.active = (this.active + 1) % this.total;
      } else {
        this.active = (this.active - 1 + this.total) % this.total;
      }

      this.startTimer();

      setTimeout(() => {
        this.isWaiting = false;
      }, 600);
    },

    next() {
      this.handleNav("next");
    },

    prev() {
      this.handleNav("prev");
    },

    jump(index) {
      if (this.active === index) return;

      this.isWaiting = true;

      this.active = index;
      this.startTimer();

      setTimeout(() => {
        this.isWaiting = false;
      }, 600);
    },
  }));

  Alpine.data("MUCRMModal", (totalSlides) => ({
    open: false,
    active: 0,
    total: totalSlides,
    timer: null,
    isWaiting: false,
    cooldown: 10 * 60 * 1000,
    storageKey: "mucrm_modal_last_closed",

    init() {
      if (this.canShow()) {
        setTimeout(() => {
          this.open = true;
          this.startTimer();
        }, 300);
      }
    },

    canShow() {
      const lastClosed = localStorage.getItem(this.storageKey);
      if (!lastClosed) return true;
      const now = new Date().getTime();
      return now - lastClosed > this.cooldown;
    },

    closeModal() {
      this.open = false;
      this.stopTimer();
      localStorage.setItem(this.storageKey, new Date().getTime());
    },

    startTimer() {
      this.stopTimer();
      this.timer = setInterval(() => {
        this.next();
      }, 5000);
    },

    stopTimer() {
      if (this.timer) clearInterval(this.timer);
    },

    handleNav(direction) {
      if (this.isWaiting) return;
      this.isWaiting = true;

      if (direction === "next") {
        this.active = (this.active + 1) % this.total;
      } else {
        this.active = (this.active - 1 + this.total) % this.total;
      }

      this.startTimer();

      setTimeout(() => {
        this.isWaiting = false;
      }, 600);
    },

    next() {
      this.handleNav("next");
    },

    prev() {
      this.handleNav("prev");
    },

    jump(index) {
      if (this.active === index || this.isWaiting) return;
      this.isWaiting = true;

      this.active = index;
      this.startTimer();

      setTimeout(() => {
        this.isWaiting = false;
      }, 600);
    },
  }));

  Alpine.data("shopItem", (excellentCount, basePrice, taxes, repeatSocket) => ({
    maxExcelents: excellentCount,
    selectedCount: 0,
    totalPrice: basePrice,
    basePrice: basePrice,
    taxes: taxes,
    sockets: [255, 255, 255, 255, 255],
    repeatSocket: repeatSocket,

    checkLimit(e) {
      if (e.target.checked) {
        if (this.selectedCount >= this.maxExcelents) {
          e.target.checked = false;
          return;
        }
        this.selectedCount++;
        this.totalPrice += this.taxes.excellent;
      } else {
        this.selectedCount--;
        this.totalPrice -= this.taxes.excellent;
      }
    },

    changeLevel(e) {
      const newLevel = parseInt(e.target.value);

      const oldLevelCost = this.currentLevel * this.taxes.level;
      this.totalPrice -= oldLevelCost;

      const newLevelCost = newLevel * this.taxes.level;
      this.totalPrice += newLevelCost;

      this.currentLevel = newLevel;
    },

    changeSocket(index, e) {
      const val = parseInt(e.target.value);
      if (
        !this.repeatSocket &&
        val < 250 &&
        this.sockets.some((s, i) => s === val && i !== index)
      ) {
        window.MUCRMAlert({
          title: "Informação",
          text: "Este atributo já foi selecionado em outro slot!",
          type: "info",
          timer: 3000,
        });
        e.target.value = 254;
        this.sockets[index] = 254;
        return;
      }

      this.sockets[index] = val;
    },

    toggleLuck(e) {
      if (e.target.checked) {
        this.totalPrice += this.taxes.luck;
      } else {
        this.totalPrice -= this.taxes.luck;
      }
    },

    toggleSkill(e) {
      if (e.target.checked) {
        this.totalPrice += this.taxes.skill;
      } else {
        this.totalPrice -= this.taxes.skill;
      }
    },

    toggleAncient(tier) {
      if (tier === "ancient_1" && this.ancient_1) {
        if (this.ancient_2) {
          this.ancient_2 = false;
        }
      }

      if (tier === "ancient_2" && this.ancient_2) {
        if (this.ancient_1) {
          this.ancient_1 = false;
        }
      }
    },
  }));

  Alpine.data("deleteConfirm", () => ({
    open: false,
    formToSubmit: null,
    title: "Confirmar ação",
    message: "Deseja realmente continuar com esta ação?",
    confirmLabel: "Confirmar",

    confirm(e) {
      e.preventDefault();

      this.formToSubmit = e.target.closest("form");

      const el = e.target.closest("[data-confirm-message],button,a");
      this.title = el?.getAttribute("data-confirm-title") || "Confirmar ação";
      this.message =
        el?.getAttribute("data-confirm-message") ||
        "Deseja realmente continuar com esta ação?";
      this.confirmLabel = el?.getAttribute("data-confirm-label") || "Confirmar";

      this.open = true;
    },

    submit() {
      if (this.formToSubmit) {
        this.formToSubmit.submit();
      }
      this.open = false;
    },

    cancel() {
      this.open = false;
      this.formToSubmit = null;
    },
  }));
});

document.addEventListener("DOMContentLoaded", function () {
  const el = document.getElementById("sortable-list");
  if (!el) return;

  Sortable.create(el, {
    animation: 150,
    handle: ".handle",
    ghostClass: "bg-zinc-100",
  });
});

document.addEventListener("alpine:init", () => {
  Alpine.data("sortableComponents", () => ({
    hasChanges: false,
    sortableInstance: null,

    initSortable(element) {
      this.sortableInstance = new Sortable(element, {
        animation: 150,
        ghostClass: "opacity-40",
        onUpdate: () => {
          this.hasChanges = true;
        },
      });
    },

    submitNewOrder() {
      const orderedIds = this.sortableInstance.toArray();
      const container = document.getElementById("hidden-inputs-container");

      container.innerHTML = "";

      orderedIds.forEach((id) => {
        const input = document.createElement("input");
        input.type = "hidden";
        input.name = "categories_order[]";
        input.value = id;
        container.appendChild(input);
      });

      document.getElementById("hidden-reorder-form").submit();
    },
  }));

  Alpine.data("manageEvents", (dayly, weekly) => ({
    dailyEvents: dayly,
    weeklyEvents: weekly,

    addDaily() {
      this.dailyEvents.push({ name: "", times: "", active: true });
      this.$nextTick(() => {
        if (typeof lucide !== "undefined") {
          lucide.createIcons({ attrs: lucideIconAttrs });
        }
      });
    },
    removeDaily(index) {
      this.dailyEvents.splice(index, 1);
    },
    addWeekly() {
      this.weeklyEvents.push({ name: "", days: [], times: "", active: true });
      this.$nextTick(() => {
        if (typeof lucide !== "undefined") {
          lucide.createIcons({ attrs: lucideIconAttrs });
        }
      });
    },
    removeWeekly(index) {
      this.weeklyEvents.splice(index, 1);
    },
    toggleDay(eventIndex, day) {
      let days = this.weeklyEvents[eventIndex].days || [];
      if (days.includes(day)) {
        this.weeklyEvents[eventIndex].days = days.filter((d) => d !== day);
      } else {
        this.weeklyEvents[eventIndex].days.push(day);
      }
    },
  }));
});
