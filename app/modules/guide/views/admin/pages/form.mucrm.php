<?php $isEdit = (bool) $page; ?>
<?= view('panels.admin._components.title', ['title' => $isEdit ? 'Editar página' : 'Nova página']) ?>

<div class="mt-5 space-y-4"
    x-data="guidePageEditor({
        uploadUrl: <?= e(json_encode((string) to('admin.guide.upload'))) ?>,
        csrf: <?= e(json_encode((string) csrf_token())) ?>
    })">
    <?= view('panels.admin._components.alert-message') ?>

    <div class="flex flex-wrap gap-2">
        <?= view('panels.admin._components.button-action', [
            'route' => 'admin.guide.pages',
            'label' => 'Voltar',
            'icon'  => 'arrow-left',
        ]) ?>
    </div>

    <?php if (empty($categories)): ?>
        <div class="rounded-lg border border-amber-900/40 bg-amber-950/20 px-4 py-3 text-sm text-amber-200">
            Crie ao menos uma categoria antes de adicionar páginas.
            <a href="<?= e(to('admin.guide.categories.create')) ?>" class="underline">Nova categoria</a>
        </div>
    <?php else: ?>
        <form method="POST"
            action="<?= e(to($isEdit ? 'admin.guide.pages.update' : 'admin.guide.pages.store', $isEdit ? ['page' => $page->id] : [])) ?>"
            class="space-y-4 rounded-lg border border-[#222222] bg-[#0A0A0A] p-4">
            <?= csrf() ?>

            <div class="grid gap-4 lg:grid-cols-2">
                <?= view('panels.admin._components.input', [
                    'label' => 'Título', 'model' => 'title', 'value' => old('title', $page->title ?? ''), 'placeholder' => 'Título da página',
                ]) ?>
                <?= view('panels.admin._components.input', [
                    'label' => 'Slug (opcional)', 'model' => 'slug', 'value' => old('slug', $page->slug ?? ''), 'placeholder' => 'gerado do título',
                ]) ?>
            </div>

            <?= view('panels.admin._components.input', [
                'label' => 'Descrição introdutória', 'model' => 'description', 'value' => old('description', $page->description ?? ''),
                'placeholder' => 'Resumo curto exibido no topo do artigo',
            ]) ?>

            <div class="grid gap-4 lg:grid-cols-3">
                <?= view('panels.admin._components.select', [
                    'label' => 'Categoria', 'model' => 'category_id',
                    'value' => old('category_id', $page->category_id ?? ''),
                    'options' => $categories, 'placeholder' => 'Categoria',
                ]) ?>
                <?= view('panels.admin._components.select', [
                    'label' => 'Status', 'model' => 'status',
                    'value' => old('status', $page->status ?? 'draft'),
                    'options' => $statuses, 'placeholder' => 'Status',
                ]) ?>
                <?= view('panels.admin._components.input', [
                    'label' => 'Ordem', 'model' => 'sort_order', 'type' => 'number',
                    'value' => old('sort_order', $page->sort_order ?? 0),
                ]) ?>
            </div>

            <div>
                <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                    <label class="block text-xs font-semibold text-[#FAFAFA]">Conteúdo</label>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" @click="promptImageUrl()"
                            class="inline-flex h-8 items-center gap-1.5 rounded-md border border-[#222222] px-2.5 text-[11px] text-[#A1A1A1] hover:bg-[#171717] hover:text-[#FAFAFA]">
                            <i data-lucide="link-2" class="size-3.5 shrink-0"></i> Imagem por URL
                        </button>
                        <label class="inline-flex h-8 cursor-pointer items-center gap-1.5 rounded-md border border-[#222222] px-2.5 text-[11px] text-[#A1A1A1] hover:bg-[#171717] hover:text-[#FAFAFA]">
                            <i data-lucide="image-up" class="size-3.5 shrink-0"></i> Upload
                            <input type="file" class="hidden" accept="image/jpeg,image/png,image/gif,image/webp" @change="uploadFile($event)">
                        </label>
                    </div>
                </div>

                <input id="guide_content" type="hidden" name="content" value="<?= e(old('content', $page->content ?? '')) ?>">
                <trix-editor input="guide_content" id="guide_trix"
                    class="custom-scrollbar min-h-[320px] rounded border border-[#222222] bg-[#0A0A0A] text-sm text-[#FAFAFA]"></trix-editor>

                <p class="mt-1.5 text-[11px] text-[#737373]" x-text="hint"></p>
                <p class="text-[11px] text-red-400" x-show="error" x-text="error"></p>
            </div>

            <div class="flex flex-wrap gap-2 border-t border-[#222222] pt-4">
                <?= view('panels.admin._components.button-submit', ['title' => $isEdit ? 'Salvar alterações' : 'Criar página']) ?>
                <button type="submit" name="preview" value="1"
                    class="inline-flex h-9 items-center rounded-md border border-sky-800/50 bg-sky-950/30 px-4 text-xs text-sky-300 hover:bg-sky-900/40">
                    Salvar e visualizar
                </button>
                <a href="<?= e(to('admin.guide.pages')) ?>"
                    class="inline-flex h-9 items-center gap-1.5 rounded-md border border-[#222222] px-4 text-xs text-[#A1A1A1] hover:bg-[#171717] hover:text-[#FAFAFA]">
                    <i data-lucide="x" class="size-3.5 shrink-0"></i> Cancelar
                </a>
            </div>
        </form>
    <?php endif; ?>
</div>

<script>
function guidePageEditor(cfg) {
    return {
        uploadUrl: cfg.uploadUrl,
        csrf: cfg.csrf,
        error: '',
        hint: 'H2/H3 geram índice no portal. Cole URL do Imgur ou faça upload. HTML é sanitizado ao salvar.',
        editor() {
            return document.getElementById('guide_trix');
        },
        insertImage(url, alt) {
            const ed = this.editor();
            if (!ed || !url) return;
            const attachment = new Trix.Attachment({
                url: url,
                href: url,
                contentType: 'image',
                filename: alt || 'image',
            });
            ed.editor.insertAttachment(attachment);
            this.hint = 'Imagem inserida.';
            this.error = '';
        },
        promptImageUrl() {
            const url = window.prompt('Cole a URL da imagem (ex: https://i.imgur.com/...)');
            if (!url) return;
            const trimmed = url.trim();
            if (!/^https?:\/\//i.test(trimmed) && !trimmed.startsWith('/')) {
                this.error = 'URL inválida. Use https:// ou caminho local.';
                return;
            }
            this.insertImage(trimmed, 'imagem');
        },
        async uploadFile(event) {
            const file = event.target.files && event.target.files[0];
            event.target.value = '';
            if (!file) return;
            this.error = '';
            this.hint = 'Enviando imagem…';
            try {
                const body = new FormData();
                body.append('file', file);
                body.append('_token', this.csrf);
                const res = await fetch(this.uploadUrl, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrf,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body,
                });
                const json = await res.json();
                if (!res.ok || !json.ok || !json.url) {
                    throw new Error(json.error || 'Falha no upload');
                }
                this.insertImage(json.url, file.name);
            } catch (e) {
                this.error = e.message || 'Erro no upload';
                this.hint = 'H2/H3 geram índice no portal. Cole URL do Imgur ou faça upload.';
            }
        },
        init() {
            // Trix: intercepta arrastar/soltar e botão de anexo → nosso upload
            document.addEventListener('trix-file-accept', (event) => {
                const file = event.file;
                if (!file || !file.type.startsWith('image/')) {
                    event.preventDefault();
                    this.error = 'Apenas imagens são permitidas.';
                    return;
                }
                event.preventDefault();
                this.uploadAccepted(file);
            });
        },
        async uploadAccepted(file) {
            this.error = '';
            this.hint = 'Enviando imagem…';
            try {
                const body = new FormData();
                body.append('file', file);
                body.append('_token', this.csrf);
                const res = await fetch(this.uploadUrl, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrf,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body,
                });
                const json = await res.json();
                if (!res.ok || !json.ok || !json.url) throw new Error(json.error || 'Falha no upload');
                this.insertImage(json.url, file.name);
            } catch (e) {
                this.error = e.message || 'Erro no upload';
                this.hint = 'H2/H3 geram índice no portal. Cole URL do Imgur ou faça upload.';
            }
        },
    };
}
</script>
