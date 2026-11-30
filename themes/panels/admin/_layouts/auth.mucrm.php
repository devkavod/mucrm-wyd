<!DOCTYPE html>
<html lang="pt-br" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0" />
    <meta name="robots" content="index, follow" />
    <meta name="description" content="<?= e(description()) ?>" />
    <link rel="canonical" href="<?= e(config('app.base_url')) ?>" />

    <meta property="og:type" content="website" />
    <meta property="og:viewrl" content="<?= e(config('app.base_url')) ?>" />
    <meta property="og:title" content="<?= e(title()) ?>" />
    <meta property="og:description" content="<?= e(description()) ?>" />
    <meta property="og:image" content="<?= e(image()) ?>" />
    <meta property="og:site_name" content="<?= e(config('app.server.name', 'MUCRM Game Framework')) ?>" />
    <meta property="og:locale" content="pt_BR" />

    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:viewrl" content="<?= e(config('app.base_url')) ?>" />
    <meta name="twitter:title" content="<?= e(title()) ?>" />
    <meta name="twitter:description" content="<?= e(description()) ?>" />
    <meta name="twitter:image" content="<?= e(image()) ?>" />

    <link rel="icon" href="<?= e(src('images/favicon.ico')) ?>" type="image/x-icon" />
    <link rel="shortcut icon" href="<?= e(src('images/favicon.ico')) ?>" type="image/x-icon" />
    <meta name="theme-color" content="#111827" />

    <link rel="stylesheet" href="<?= e(src('css/mucrm.css')) ?>" />
    <script src="<?= e(src('js/dist/tailwind.js')) ?>?v=4"></script>
    <script>
        window.addEventListener('unhandledrejection', function (event) {
            var msg = event && event.reason ? String(event.reason.message || event.reason) : '';
            if (msg.indexOf("reading 'before'") !== -1) {
                event.preventDefault();
            }
        });
    </script>

    <script src="<?= e(src('js/dist/mucrm-core.min.js')) ?>" defer></script>
    <script src="<?= e(src('js/mucrm.js')) ?>"></script>

    <?= stack_styles() ?>

    <title><?= e(title()) ?></title>

    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link href="https://fonts.bunny.net/css?family=Geist:100,200,300,400,500,600,700,800,900" rel="stylesheet" />
    <style>
        * { font-family: "Geist", sans-serif; }
    </style>
</head>

<body class="bg-black font-inter antialiased text-[#A1A1A1] selection:bg-[#FAFAFA] selection:text-black">
    <main class="relative flex flex-col justify-center items-center max-w-[1070px] mx-auto pb-32 px-4">
        <div class="w-full max-w-md flex flex-col space-y-4"><?= $content ?? '' ?></div>
    </main>

    <footer class="border-t border-[#222222] bg-black py-10">
        <div class="max-w-[1070px] mx-auto px-4 flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="text-center md:text-left">
                <p class="text-zinc-100 font-bold tracking-tight text-lg uppercase">
                    <?= e(config('app.server.name')) ?>
                </p>
                <p class="text-xs text-zinc-500 mt-1">
                    © Copyright <?= e(date('Y')) ?> | Todos os direitos reservados.
                </p>
            </div>

            <div class="flex flex-col items-center md:items-end">
                <span class="text-[10px] bg-zinc-800 px-2 py-1 rounded text-zinc-400  tracking-tighter">
                    ENGINE: MUCRM WEB 4.0
                </span>
                <p class="text-[10px] text-zinc-600 mt-2 uppercase tracking-widest italic-none">
                    Powered by MUCRM Game Framework
                </p>
            </div>
        </div>
    </footer>

    <?= stack_scripts() ?>
</body>

</html>