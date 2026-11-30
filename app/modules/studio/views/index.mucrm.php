<?php $studioTheme = (string) config('system.theme_live', config('system.theme', '')); ?>
<div
    class="studio"
    data-studio
    data-api-tree="<?= e(to('studio.fs.tree')) ?>"
    data-api-file="<?= e(to('studio.fs.file')) ?>"
    data-api-save="<?= e(to('studio.fs.save')) ?>"
    data-api-create="<?= e(to('studio.fs.create')) ?>"
    data-api-rename="<?= e(to('studio.fs.rename')) ?>"
    data-api-copy="<?= e(to('studio.fs.copy')) ?>"
    data-api-delete="<?= e(to('studio.fs.delete')) ?>"
    data-api-upload="<?= e(to('studio.fs.upload')) ?>"
    data-api-raw="<?= e(to('studio.fs.raw')) ?>"
    data-api-trash="<?= e(to('studio.fs.trash')) ?>"
    data-api-restore="<?= e(to('studio.fs.restore')) ?>"
    data-upload-limit="<?= (int) \MUCRM\modules\studio\support\studio_filesystem::upload_limit() ?>"
    data-default-dir="<?= e($studioTheme !== '' && is_dir(base_path('themes/' . $studioTheme)) ? 'themes/' . $studioTheme : '') ?>"
    data-api-terminal-commands="<?= e(to('studio.terminal.commands')) ?>"
    data-api-terminal-run="<?= e(to('studio.terminal.run')) ?>">

    <header class="studio-topbar">
        <div class="studio-brand">
            <img class="studio-brand__mark" src="<?= e(src('assets/studio/brand/mucrm-icon.png')) ?>" alt="" width="24" height="24" />
            <span class="studio-brand__name">MUCRM <strong>Editor</strong></span>
        </div>

        <button type="button" class="studio-command-center" data-action="quick-open" title="Busca rápida de arquivos (Ctrl+P)">
            <span data-icon="search"></span>
            <span class="studio-command-center__text">Buscar arquivos</span>
            <kbd>Ctrl P</kbd>
        </button>

        <div class="studio-topbar__actions">
            <button type="button" class="studio-btn studio-btn--primary" data-action="save" disabled title="Salvar (Ctrl+S)">
                <span data-icon="save"></span><span>Salvar</span>
            </button>
            <button type="button" class="studio-icon-btn" data-action="toggle-sidebar" title="Alternar barra lateral (Ctrl+B)"><span data-icon="panel-left"></span></button>
            <button type="button" class="studio-icon-btn" data-action="toggle-panel" title="Alternar painel inferior (Ctrl+J)"><span data-icon="panel-bottom"></span></button>
            <button type="button" class="studio-icon-btn" data-action="settings" title="Configurações do editor"><span data-icon="settings"></span></button>
            <a class="studio-btn studio-btn--ghost" href="<?= e(to('admin.dashboard')) ?>" title="Voltar ao painel administrativo">
                <span data-icon="arrow-left"></span><span class="studio-btn__text">Painel</span>
            </a>
        </div>
    </header>

    <div class="studio-workbench">
        <nav class="studio-rail" aria-label="Visões">
            <button type="button" class="studio-rail__btn is-active" data-action="toggle-sidebar" title="Explorador (Ctrl+B)"><span data-icon="files"></span></button>
            <button type="button" class="studio-rail__btn" data-action="quick-open" title="Busca rápida (Ctrl+P)"><span data-icon="search"></span></button>
            <button type="button" class="studio-rail__btn" data-action="command-palette" title="Paleta de comandos (Ctrl+Shift+P)"><span data-icon="command"></span></button>
            <button type="button" class="studio-rail__btn" data-action="trash" title="Lixeira (itens excluídos pelo editor)"><span data-icon="trash-restore"></span></button>
            <span class="studio-rail__spacer"></span>
            <button type="button" class="studio-rail__btn" data-action="settings" title="Configurações"><span data-icon="settings"></span></button>
        </nav>

        <aside class="studio-sidebar" aria-label="Explorador de arquivos" data-studio-sidebar>
            <div class="studio-sidebar__header">
                <span class="studio-sidebar__title">Explorador</span>
                <div class="studio-sidebar__actions">
                    <button type="button" class="studio-icon-btn studio-icon-btn--sm" data-action="explorer-new-file" title="Novo arquivo na pasta selecionada"><span data-icon="file-plus"></span></button>
                    <button type="button" class="studio-icon-btn studio-icon-btn--sm" data-action="explorer-new-folder" title="Nova pasta na pasta selecionada"><span data-icon="folder-plus"></span></button>
                    <button type="button" class="studio-icon-btn studio-icon-btn--sm" data-action="explorer-upload" title="Enviar arquivos para a pasta selecionada (ou arraste do computador)"><span data-icon="upload"></span></button>
                    <button type="button" class="studio-icon-btn studio-icon-btn--sm" data-action="explorer-refresh" title="Atualizar"><span data-icon="refresh"></span></button>
                    <button type="button" class="studio-icon-btn studio-icon-btn--sm" data-action="explorer-collapse" title="Recolher pastas"><span data-icon="collapse"></span></button>
                </div>
            </div>
            <div class="studio-explorer" data-studio-explorer>
                <p class="studio-empty">Carregando estrutura…</p>
            </div>
            <div class="studio-upload" data-studio-upload hidden></div>
        </aside>

        <div class="studio-sash studio-sash--vertical" role="separator" aria-orientation="vertical" aria-label="Redimensionar barra lateral" tabindex="0" data-sash="sidebar"></div>

        <div class="studio-center">
            <main class="studio-main">
                <div class="studio-tabs" role="tablist" aria-label="Arquivos abertos" data-studio-tabs></div>
                <nav class="studio-breadcrumbs" aria-label="Caminho do arquivo" data-studio-breadcrumbs></nav>
                <div class="studio-editor-area">
                    <div class="studio-editor" data-studio-editor>
                        <p class="studio-empty">
                            Carregando editor… Se esta mensagem permanecer, gere o build do editor
                            (<code>npm run build</code> em app/modules/studio/frontend).
                        </p>
                    </div>
                    <div class="studio-codemap" data-studio-codemap aria-hidden="true" hidden></div>
                </div>
            </main>

            <div class="studio-sash studio-sash--horizontal" role="separator" aria-orientation="horizontal" aria-label="Redimensionar painel inferior" tabindex="0" data-sash="panel"></div>

            <section class="studio-panel" aria-label="Painel inferior" data-studio-panel>
                <div class="studio-panel__header">
                    <div class="studio-panel__tabs" role="tablist">
                        <button type="button" role="tab" class="studio-panel__tab" data-panel-tab="problems">
                            Problemas <span class="studio-badge" data-problems-count>0</span>
                        </button>
                        <button type="button" role="tab" class="studio-panel__tab" data-panel-tab="output">Saída</button>
                        <button type="button" role="tab" class="studio-panel__tab" data-panel-tab="terminal">
                            Terminal <span class="studio-term__busy" data-terminal-busy hidden></span>
                        </button>
                    </div>
                    <div class="studio-panel__actions">
                        <button type="button" class="studio-icon-btn studio-icon-btn--sm" data-action="output-clear" title="Limpar"><span data-icon="eraser"></span></button>
                        <button type="button" class="studio-icon-btn studio-icon-btn--sm" data-action="toggle-panel" title="Fechar painel (Ctrl+J)"><span data-icon="close"></span></button>
                    </div>
                </div>
                <ul class="studio-log" role="tabpanel" data-panel-view="problems"></ul>
                <ul class="studio-log" role="tabpanel" data-panel-view="output" hidden></ul>
                <div class="studio-term" role="tabpanel" data-panel-view="terminal" hidden></div>
            </section>
        </div>
    </div>

    <footer class="studio-statusbar">
        <button type="button" class="studio-status__item" data-action="show-problems" title="Problemas">
            <span data-icon="error"></span><span data-status="errors">0</span>
            <span data-icon="warning"></span><span data-status="warnings">0</span>
        </button>
        <span class="studio-status__item studio-status__index" data-status="index"></span>
        <span class="studio-status__spacer"></span>
        <span class="studio-status__item" data-status="cursor"></span>
        <span class="studio-status__item studio-status__optional" data-status="indent"></span>
        <span class="studio-status__item studio-status__optional" data-status="encoding"></span>
        <span class="studio-status__item studio-status__optional" data-status="eol"></span>
        <span class="studio-status__item" data-status="language"></span>
    </footer>
</div>
