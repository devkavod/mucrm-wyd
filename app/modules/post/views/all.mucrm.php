<div class="bg-zinc-950 text-zinc-400 min-h-screen">
    <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => 'Todos os posts']) ?>
    </div>

    <div class="px-6 pt-6 pb-4">
        <form action="<?= e(to('posts.all')) ?>" class="bg-zinc-900/20 border border-zinc-900  rounded p-4 flex flex-col md:flex-row items-center gap-3">
            <input 
                type="text" 
                name="search" 
                placeholder="Pesquisar por título..."
                autocomplete="off"
                class="w-full md:flex-1 bg-zinc-950 border border-zinc-800  rounded p-2.5 text-sm text-zinc-300 outline-none focus:border-zinc-600 transition-colors placeholder:text-zinc-700"
                value="<?= e(request('search')) ?>">
            
            <select 
                name="category"
                class="w-full md:w-auto bg-zinc-950 border border-zinc-800  rounded p-2.5 text-sm text-zinc-300 outline-none focus:border-zinc-600 transition-colors cursor-pointer">
                <option value="">Todas as categorias</option>
                <?php foreach ($categories as $category): ?>
                <option value="<?= e($category->slug) ?>" <?= e(request('category') == $category->slug ? 'selected' : '') ?>>
                    <?= e($category->name) ?>
                </option>
                <?php endforeach; ?>
            </select>
            
            <button 
                type="submit" 
                class="w-full md:w-auto px-6 py-2.5 bg-zinc-200 text-black text-xs font-semibold rounded hover:bg-white transition-colors">
                Filtrar
            </button>
        </form>
    </div>

    <div class="px-6 pb-6 flex flex-col gap-4">
        <?php $_i = $posts;

    if (count($_i ?? []) > 0): foreach ($posts as $post): ?>
        <div class="bg-zinc-900/30 p-5  rounded border border-zinc-900 hover:border-zinc-800 transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            
            <div>
                <div class="flex items-center gap-2 mb-2 text-[11px]">
                    <span class="text-zinc-600 font-medium">Categoria</span>
                    <span class="font-semibold" style="color: #<?= e($post->category->color_tag) ?>"> <?= e($post->category->name) ?> </span>
                </div>
                <h2 class="text-base font-semibold text-zinc-200 leading-snug"><?= e($post->title) ?></h2>
            </div>

            <a 
                href="<?= e(to('posts.show', ['post' => $post->slug])) ?>" 
                class="inline-flex justify-center px-4 py-2 border border-zinc-800  rounded text-xs font-semibold text-zinc-400 hover:bg-zinc-800 hover:text-zinc-200 transition-colors whitespace-nowrap">
                Ler publicação
            </a>

        </div>
        <?php endforeach;
    else: ?>
        <div class="py-12 border border-dashed border-zinc-900  rounded">
            <p class="text-center text-zinc-600 text-sm">Nenhum post encontrado na sua pesquisa.</p>
        </div>
        <?php endif; ?>
    </div>

    <div class="px-6 pb-12">
        <?= $posts->links() ?>
    </div>
    
</div>