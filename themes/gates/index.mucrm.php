<script src="<?= e(resource('js/dist/tailwind.js')) ?>"></script>

<div class="min-h-screen flex justify-center items-start bg-zinc-50 antialiased relative selection:bg-zinc-950 selection:text-white transition-colors duration-300">
    
    <div class="w-full max-w-[440px] min-h-screen flex flex-col relative z-10 bg-white shadow-[0_0_50px_-15px_rgba(0,0,0,0.08)] border-x border-zinc-200/80 pb-12">

        <div class="w-full aspect-[16/9] bg-zinc-100 relative overflow-hidden group flex-shrink-0 border-b border-zinc-200/60">
            <img src="<?= e(src('images/gate-wallpaper.png')) ?>" class="w-full h-full object-cover scale-105 group-hover:scale-100 transition-transform duration-700">
            <div class="absolute inset-0 bg-gradient-to-t from-white via-transparent to-transparent"></div>
        </div>

        <div class="px-6 flex flex-col items-center -mt-12 relative z-20 text-center mb-8">
            <div class="size-24 rounded-2xl border-2 border-white p-1 bg-white shadow-[0_15px_35px_-5px_rgba(0,0,0,0.12)] overflow-hidden flex-shrink-0">
                <img src="<?= e(src('images/logo.png')) ?>" class="w-full h-full object-cover  rounded">
            </div>

            <h1 class="text-2xl font-bold text-zinc-950 mt-4 uppercase tracking-tighter sm:text-3xl">
                <?= e(config('app.server.name')) ?>
            </h1>

            <div class="w-8 h-[2px] my-3 bg-zinc-200"></div>

            <p class="text-xs text-zinc-500 font-medium max-w-[85%] leading-relaxed tracking-wide">
                Links Oficiais e Canais de Atendimento
            </p>
        </div>

        <div class="flex-1 px-6">
            <div class="grid grid-cols-2 gap-3">
                <?php foreach (config('gate.gates') ?? [] as $item): ?>
                    <a href="<?= e($item['link']) ?>" target="_blank" rel="noopener noreferrer" class="flex flex-col justify-between p-4 min-h-[95px] bg-white hover:bg-zinc-50 text-zinc-900 border border-zinc-200/70  rounded transition-all duration-200 group relative shadow-sm hover:shadow-md overflow-hidden">
                        
                        <div class="flex justify-between items-start w-full mb-2">
                            <div class="size-8 flex items-center justify-center rounded bg-zinc-50 border border-zinc-100 transition-transform duration-200 group-hover:border-zinc-300 group-hover:bg-white flex-shrink-0">
                                <img src="<?= e(src('images/redes/' . $item['icon'] . '.svg')) ?>" class="size-4 object-contain" alt="<?= e($item['icon']) ?>" />
                            </div>

                            <x-lucide-arrow-up-right class="size-3.5 text-zinc-400 opacity-60 group-hover:opacity-100 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-all flex-shrink-0" />
                        </div>

                        <div class="w-full leading-tight truncate">
                            <span class="text-xs font-semibold tracking-wide block truncate uppercase text-zinc-800 group-hover:text-zinc-950 transition-colors">
                                <?= e($item['title']) ?>
                            </span>
                            <?php if (!empty($item['description'])): ?>
                                <span class="text-[10px] block text-zinc-500 truncate mt-0.5 normal-case tracking-wide">
                                    <?= e($item['description']) ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <footer class="mt-12 text-center pt-4 border-t border-zinc-100 opacity-50 hover:opacity-90 transition-opacity duration-300">
            <a href="https://mucrm.com.br" target="_blank" class="text-[10px] tracking-[0.25em] text-zinc-700 uppercase hover:text-zinc-900 transition-colors">
                Powered by <span class="text-zinc-500 font-bold">MUCRM Gamge Framework</span>
            </a>
        </footer>

    </div>
</div>