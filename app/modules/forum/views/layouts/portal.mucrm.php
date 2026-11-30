<!DOCTYPE html>
<html lang="pt-BR" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1A1A1E">
    <?php
    $muName = (string) config('app.server.name', 'MU');
    $muLogo = asset('images/logo.png');
    ?>
    <title><?= e($title ?? 'Fórum') ?> · <?= e($muName) ?></title>
    <?php
    // Trix só em páginas com editor (home/lista não precisam — era peso morto em todo request)
    $forumNeedsEditor = str_contains((string) ($content ?? ''), 'trix-editor')
        || str_contains((string) ($content ?? ''), 'forumTrixEditor');
    ?>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link href="https://fonts.bunny.net/css?family=Geist:400,500,600,700" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/lucide@0.468.0/dist/umd/lucide.min.js"></script>
    <?php if ($forumNeedsEditor): ?>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/trix@2.0.8/dist/trix.css">
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/trix@2.0.8/dist/trix.umd.min.js"></script>
    <script>
        /* Tem que registrar ANTES de qualquer <trix-editor> inicializar */
        (function () {
            if (!window.Trix) return;
            Trix.config.textAttributes.foregroundColor = {
                styleProperty: 'color',
                inheritable: true
            };
        })();
    </script>
    <?php endif; ?>
    <style>
        :root {
            /* Dark + azul - alinhado ao tema default (blue-400 / blue-500) */
            --forum-bg: #1A1A1E;
            --forum-panel: #121214;
            --forum-elevated: #1c1c20;
            --forum-border: #2a2a30;
            --forum-border-soft: rgba(255, 255, 255, 0.04);
            --forum-text: #f5f5f5;
            --forum-muted: #737373;
            --forum-subtle: #a3a3a3;
            --forum-accent: #60a5fa;
            --forum-accent-soft: rgba(59, 130, 246, 0.14);
            --forum-link: #93c5fd;
            --forum-cta: #3b82f6;
            --forum-cta-text: #ffffff;
        }

        * { font-family: "Geist", ui-sans-serif, system-ui, sans-serif; }
        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            min-height: 100%;
            background: var(--forum-bg);
            color: var(--forum-text);
            color-scheme: dark;
        }

        svg.lucide, svg[data-lucide] {
            stroke-width: 2.5 !important;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        [x-cloak] { display: none !important; }

        .forum-shell {
            width: 100%;
            max-width: 80rem;
            margin-left: auto;
            margin-right: auto;
        }

        .forum-section-bar {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .forum-section-bar::before {
            content: "";
            width: 3px;
            height: 0.9rem;
            border-radius: 1px;
            background: var(--forum-accent);
            flex-shrink: 0;
        }

        /* Barra estilo Lorencia - cabeçalho de seção (print DIVERSOS) */
        .forum-lorencia {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.85rem 1rem;
            overflow: hidden;
            background:
                linear-gradient(180deg, #2a2a30 0%, #1a1a1e 55%, #141416 100%);
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.05);
        }
        .forum-lorencia__title {
            position: relative;
            z-index: 1;
            display: flex;
            min-width: 0;
            align-items: center;
            gap: 0.65rem;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #f5f5f5;
        }
        .forum-lorencia__title::before {
            content: "";
            width: 3px;
            height: 1rem;
            border-radius: 1px;
            background: linear-gradient(180deg, #93c5fd 0%, #3b82f6 100%);
            box-shadow: 0 0 10px rgba(59, 130, 246, 0.45);
            flex-shrink: 0;
        }
        .forum-lorencia__title i,
        .forum-lorencia__title svg {
            color: var(--forum-accent);
            flex-shrink: 0;
        }
        .forum-lorencia__desc {
            position: relative;
            z-index: 1;
            max-width: 48%;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            font-size: 11px;
            color: #737373;
        }
        .forum-lorencia__chevron {
            color: #737373;
            flex-shrink: 0;
            opacity: 0.85;
        }

        .forum-board-icon {
            position: relative;
            display: inline-flex;
            shrink: 0;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-radius: 9999px;
            border: 1px solid var(--forum-border);
            background: #0c0c0e;
            color: var(--forum-accent);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.04);
        }

        .forum-last-card {
            border-radius: 0.4rem;
            border: 1px solid var(--forum-border);
            background: rgba(0, 0, 0, 0.35);
            padding: 0.55rem 0.7rem;
            min-width: 0;
        }

        .forum-btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            min-height: 2.5rem;
            padding: 0 1rem;
            border-radius: 0.375rem;
            border: 1px solid rgba(59, 130, 246, 0.45);
            background: rgba(30, 58, 138, 0.45);
            color: #93c5fd;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            text-transform: uppercase;
            transition: background .15s ease, border-color .15s ease, color .15s ease;
        }
        .forum-btn-primary:hover {
            background: rgba(37, 99, 235, 0.55);
            border-color: rgba(96, 165, 250, 0.6);
            color: #fff;
        }

        .forum-btn-ghost {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            min-height: 2.5rem;
            padding: 0 1rem;
            border-radius: 0.375rem;
            border: 1px solid var(--forum-border);
            background: var(--forum-elevated);
            color: var(--forum-subtle);
            font-size: 0.75rem;
            font-weight: 600;
            transition: color .15s ease, border-color .15s ease;
        }
        .forum-btn-ghost:hover {
            color: var(--forum-text);
            border-color: #3f3f46;
        }

        .forum-tag {
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            padding: 0.15rem 0.55rem;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.02em;
        }

        .forum-topic-tag {
            --tag-color: #4ade80;
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            padding: 0.12rem 0.55rem;
            border: 1px solid color-mix(in srgb, var(--tag-color) 45%, #2a2a30);
            background: color-mix(in srgb, var(--tag-color) 12%, #121214);
            color: var(--tag-color);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.02em;
            line-height: 1.2;
            white-space: nowrap;
        }

        .forum-tag-pick {
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            padding: 0.35rem 0.75rem;
            border: 1px solid var(--forum-border);
            background: #0c0c0e;
            color: var(--forum-subtle);
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            transition: border-color .15s ease, background .15s ease, color .15s ease;
        }
        .forum-tag-pick[style*="--tag-color"] {
            color: var(--tag-color, var(--forum-subtle));
            border-color: color-mix(in srgb, var(--tag-color) 35%, #2a2a30);
        }
        .forum-tag-pick:hover {
            background: var(--forum-elevated);
        }
        .forum-tag-pick.is-active {
            border-color: color-mix(in srgb, var(--tag-color, var(--forum-accent)) 55%, #2a2a30);
            background: color-mix(in srgb, var(--tag-color, var(--forum-accent)) 14%, #121214);
            color: var(--tag-color, var(--forum-accent));
            box-shadow: 0 0 0 1px color-mix(in srgb, var(--tag-color, var(--forum-accent)) 25%, transparent);
        }

        /* Cargo - pill + logo sobreposta à direita (print Admin) */
        .forum-role-badge {
            --role-color: #60a5fa;
            display: inline-flex;
            justify-content: center;
            margin-top: 0.55rem;
            max-width: 100%;
        }
        .forum-role-badge__pill {
            position: relative;
            display: inline-flex;
            align-items: center;
            max-width: 100%;
            min-height: 1.55rem;
            padding: 0.2rem 0.7rem;
            padding-right: 0.85rem;
            border-radius: 999px;
            border: 1px solid color-mix(in srgb, var(--role-color) 50%, #2a2a30);
            background: color-mix(in srgb, var(--role-color) 16%, #121214);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.04);
        }
        .forum-role-badge__pill:has(.forum-role-badge__logo) {
            padding-right: 1.55rem;
        }
        .forum-role-badge__label {
            color: var(--role-color);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 9.5rem;
        }
        .forum-role-badge__logo {
            position: absolute;
            right: -0.45rem;
            top: 50%;
            transform: translateY(-50%);
            width: 1.55rem;
            height: 1.55rem;
            border-radius: 9999px;
            object-fit: cover;
            border: 1.5px solid color-mix(in srgb, var(--role-color) 55%, #111);
            background: #0a0a0a;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.45);
        }
        .forum-role-badge--sm .forum-role-badge__pill {
            min-height: 1.3rem;
            padding: 0.12rem 0.55rem;
        }
        .forum-role-badge--sm .forum-role-badge__pill:has(.forum-role-badge__logo) {
            padding-right: 1.25rem;
        }
        .forum-role-badge--sm .forum-role-badge__label {
            font-size: 9px;
            max-width: 7.5rem;
        }
        .forum-role-badge--sm .forum-role-badge__logo {
            width: 1.25rem;
            height: 1.25rem;
            right: -0.35rem;
        }

        /* Personagem principal: nome em destaque em cima, classe embaixo (centralizado) */
        .forum-char-chip {
            display: block;
            width: 100%;
            margin-top: 0.65rem;
            padding: 0.5rem 0.65rem;
            border-radius: 0.4rem;
            border: 1px solid var(--forum-border);
            background: rgba(0, 0, 0, 0.35);
            text-align: center;
            transition: border-color .15s ease, background .15s ease;
        }
        .forum-char-chip:hover {
            border-color: color-mix(in srgb, var(--forum-accent) 40%, #2a2a30);
            background: rgba(59, 130, 246, 0.08);
        }
        .forum-char-chip__v {
            display: block;
            min-width: 0;
        }
        .forum-char-chip__name {
            display: block;
            font-size: 14px;
            line-height: 1.25;
            font-weight: 700;
            color: var(--forum-text);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .forum-char-chip__class {
            display: block;
            margin-top: 0.1rem;
            font-size: 11px;
            color: var(--forum-muted);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .forum-row-divider {
            border-bottom: 1px solid var(--forum-border-soft);
        }

        /* Prose compartilhado: post publicado + preview do Trix */
        .forum-post-body,
        .forum-prose,
        trix-editor {
            line-height: 1.7;
            color: #d4d4d4;
            font-size: 0.925rem;
        }
        .forum-post-body p,
        .forum-prose p,
        trix-editor div,
        trix-editor p { margin: 0.55em 0; }
        .forum-post-body a,
        .forum-prose a,
        trix-editor a {
            color: var(--forum-link);
            text-underline-offset: 2px;
        }
        .forum-post-body strong, .forum-post-body b,
        .forum-prose strong, .forum-prose b,
        trix-editor strong, trix-editor b { font-weight: 700; }
        .forum-post-body em, .forum-post-body i,
        .forum-prose em, .forum-prose i,
        trix-editor em, trix-editor i { font-style: italic; }
        .forum-post-body del, .forum-post-body s,
        .forum-prose del, .forum-prose s,
        trix-editor del, trix-editor s { text-decoration: line-through; color: #a1a1aa; }

        .forum-post-body h1, .forum-prose h1, trix-editor h1 {
            margin: 0.9em 0 0.4em; font-size: 1.45rem; font-weight: 700; color: #fafafa; line-height: 1.3;
        }
        .forum-post-body h2, .forum-prose h2, trix-editor h2 {
            margin: 0.85em 0 0.35em; font-size: 1.25rem; font-weight: 700; color: #fafafa; line-height: 1.3;
        }
        .forum-post-body h3, .forum-prose h3, trix-editor h3,
        .forum-post-body h4, .forum-prose h4, trix-editor h4 {
            margin: 0.75em 0 0.3em; font-size: 1.05rem; font-weight: 700; color: #f4f4f5; line-height: 1.35;
        }

        /* Tailwind preflight zera list-style - restaura bolinhas/números */
        .forum-post-body ul, .forum-prose ul, trix-editor ul {
            list-style-type: disc !important;
            margin: 0.65em 0 0.65em 1.35rem !important;
            padding-left: 0.35rem !important;
        }
        .forum-post-body ol, .forum-prose ol, trix-editor ol {
            list-style-type: decimal !important;
            margin: 0.65em 0 0.65em 1.35rem !important;
            padding-left: 0.35rem !important;
        }
        .forum-post-body li, .forum-prose li, trix-editor li {
            display: list-item !important;
            margin: 0.2em 0;
            padding-left: 0.15rem;
        }
        .forum-post-body ul ul, .forum-prose ul ul, trix-editor ul ul { list-style-type: circle !important; }
        .forum-post-body ul ul ul, .forum-prose ul ul ul, trix-editor ul ul ul { list-style-type: square !important; }

        .forum-post-body blockquote,
        .forum-prose blockquote,
        trix-editor blockquote {
            border-left: 3px solid var(--forum-accent);
            margin: 0.75rem 0;
            padding: 0.4rem 0 0.4rem 0.9rem;
            color: #a3a3a3;
            background: rgba(255, 255, 255, 0.02);
            border-radius: 0 0.3rem 0.3rem 0;
        }

        .forum-post-body pre, .forum-prose pre, trix-editor pre {
            margin: 0.75rem 0;
            padding: 0.75rem 0.9rem;
            overflow-x: auto;
            border-radius: 0.4rem;
            border: 1px solid var(--forum-border);
            background: #09090b;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.82rem;
            line-height: 1.55;
            color: #e4e4e7;
        }
        .forum-post-body code, .forum-prose code, trix-editor code {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.86em;
            padding: 0.12em 0.35em;
            border-radius: 0.25rem;
            background: rgba(255, 255, 255, 0.06);
            color: #93c5fd;
        }
        .forum-post-body pre code, .forum-prose pre code, trix-editor pre code {
            padding: 0;
            background: transparent;
            color: inherit;
            font-size: inherit;
        }

        .forum-post-body hr, .forum-prose hr, trix-editor hr {
            margin: 1rem 0;
            border: 0;
            border-top: 1px solid var(--forum-border);
        }

        .forum-post-body img,
        .forum-post-body figure img,
        .forum-lightbox-img,
        trix-editor img {
            max-width: 100%;
            height: auto;
            border-radius: 0.35rem;
            cursor: zoom-in;
        }
        trix-editor .attachment,
        trix-editor figure {
            display: inline-block;
            max-width: 100%;
            margin: 0.4rem 0.35rem 0.4rem 0;
        }
        trix-editor .attachment__caption,
        trix-editor figcaption {
            display: none !important;
        }

        /* Grid de imagens no topo do post (até 10) */
        .forum-img-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(112px, 1fr));
            gap: 0.5rem;
            margin: 0 0 0.85rem;
        }
        @media (min-width: 640px) {
            .forum-img-grid {
                grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            }
        }
        .forum-img-grid__item {
            position: relative;
            aspect-ratio: 1;
            overflow: hidden;
            border-radius: 0.4rem;
            border: 1px solid var(--forum-border);
            background: #0c0c0e;
        }
        .forum-img-grid__item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            margin: 0;
            border-radius: 0;
            transition: transform .2s ease, opacity .2s ease;
        }
        .forum-img-grid__item:hover img {
            transform: scale(1.04);
            opacity: 0.92;
        }
        /* 1 imagem â†’ largura total do post */
        .forum-img-grid--solo {
            grid-template-columns: 1fr;
        }
        .forum-img-grid--solo .forum-img-grid__item {
            aspect-ratio: auto;
            max-height: min(70vh, 560px);
            border-radius: 0.45rem;
        }
        .forum-img-grid--solo .forum-img-grid__item img {
            height: auto;
            max-height: min(70vh, 560px);
            object-fit: contain;
            object-position: center;
            background: #0a0a0a;
        }
        .forum-post-text { min-width: 0; }

        .forum-sig-img { max-height: 90px; width: auto; cursor: zoom-in; }

        /* Tabelas estilo guia MU - sempre 100% da largura do post */
        .forum-table-wrap,
        .forum-post-body .forum-table-wrap,
        .forum-prose .forum-table-wrap,
        trix-editor .forum-table-wrap {
            display: block;
            width: 100%;
            max-width: 100%;
            margin: 0.85rem 0;
            overflow-x: auto;
            border-radius: 0.4rem;
            border: 1px solid var(--forum-border);
            background: #0c0c0e;
            box-sizing: border-box;
        }
        .forum-table,
        .forum-post-body table,
        .forum-prose table,
        trix-editor table {
            width: 100% !important;
            max-width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
            font-size: 0.875rem;
            color: #e4e4e7;
        }
        .forum-table th,
        .forum-table td,
        .forum-post-body table th,
        .forum-post-body table td,
        .forum-prose table th,
        .forum-prose table td,
        trix-editor table th,
        trix-editor table td {
            border: 1px solid #2a2a30;
            padding: 0.55rem 0.75rem;
            vertical-align: middle;
            text-align: left;
            word-wrap: break-word;
            overflow-wrap: anywhere;
        }
        .forum-table thead th,
        .forum-table tr:first-child th,
        .forum-post-body table thead th,
        .forum-prose table thead th,
        trix-editor table thead th {
            background: #161618;
            color: #fafafa;
            font-weight: 700;
            font-size: 0.8rem;
            letter-spacing: 0.02em;
        }
        /* Cores inline dentro da tabela (nao herdar branco do th) */
        .forum-table span[style*="color"],
        .forum-post-body table span[style*="color"],
        trix-editor table span[style*="color"] {
            font-weight: inherit;
        }
        .forum-table td img,
        .forum-table th img,
        .forum-post-body table td img,
        trix-editor table td img,
        trix-editor table th img {
            display: inline-block;
            max-height: 48px;
            max-width: 100%;
            width: auto;
            height: auto;
            vertical-align: middle;
            margin: 0 0.4rem 0 0;
            border-radius: 0.2rem;
            cursor: zoom-in;
        }
        .forum-table td img.forum-table-icon--lg,
        .forum-post-body table td img.forum-table-icon--lg {
            max-height: 72px;
        }
        .forum-table--center td,
        .forum-table--center th { text-align: center; }
        /* ===== Editor completo de tabela (FTE) ===== */
        .fte-overlay { align-items: stretch; padding: 1rem; }
        .fte-panel {
            max-width: min(96vw, 64rem) !important;
            width: min(96vw, 64rem) !important;
            max-height: calc(100vh - 2rem);
            overflow: auto;
            margin: auto;
        }
        .fte-canvas {
            border: 1px solid var(--forum-border);
            border-radius: 0.45rem;
            background: #0a0a0c;
            overflow: hidden;
        }
        .fte-width-bar {
            display: grid;
            gap: 0;
            border-bottom: 1px solid var(--forum-border);
            background: #121214;
        }
        .fte-width-chip {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.25rem;
            min-height: 2rem;
            padding: 0.25rem 0.5rem;
            font-size: 11px;
            color: var(--forum-muted);
            border-right: 1px solid var(--forum-border);
        }
        .fte-width-chip:last-child { border-right: 0; }
        .fte-width-input {
            width: 2.75rem;
            height: 1.5rem;
            border-radius: 0.25rem;
            border: 1px solid var(--forum-border);
            background: #0c0c0e;
            color: var(--forum-text);
            text-align: center;
            font-size: 11px;
            outline: none;
        }
        .fte-width-input:focus { border-color: var(--forum-accent); }
        .fte-resizer {
            position: absolute;
            top: 0;
            right: -4px;
            z-index: 2;
            width: 8px;
            height: 100%;
            cursor: col-resize;
        }
        .fte-resizer::after {
            content: '';
            position: absolute;
            left: 3px;
            top: 20%;
            bottom: 20%;
            width: 2px;
            border-radius: 1px;
            background: var(--forum-accent);
            opacity: 0.35;
        }
        .fte-resizer:hover::after,
        .fte-resizing .fte-resizer::after { opacity: 1; }
        .fte-table-wrap { width: 100%; overflow-x: auto; }
        .fte-table {
            width: 100% !important;
            table-layout: fixed;
            border-collapse: collapse;
            color: #e4e4e7;
            font-size: 0.875rem;
        }
        .fte-table td {
            border: 1px solid #2a2a30;
            padding: 0;
            vertical-align: top;
            background: #0c0c0e;
        }
        .fte-table td.is-head { background: #161618; }
        .fte-cell {
            min-height: 2.5rem;
            padding: 0.55rem 0.65rem;
            outline: none;
            word-break: break-word;
        }
        .fte-cell:focus {
            box-shadow: inset 0 0 0 1px var(--forum-accent);
            background: rgba(59, 130, 246, 0.06);
        }
        .fte-cell img {
            display: inline-block;
            max-height: 48px;
            max-width: 100%;
            vertical-align: middle;
            margin-right: 0.35rem;
            border-radius: 0.2rem;
        }
        .fte-table td.is-head .fte-cell { font-weight: 700; color: #fafafa; }
        trix-editor .forum-table-wrap {
            position: relative;
        }
        /* Evita a tabela "prender" o foco do Trix — clique passa pro editor;
           so o botao Editar recebe pointer-events */
        trix-editor figure.attachment--content .forum-table-wrap,
        trix-editor figure.attachment--content .forum-table-wrap * {
            pointer-events: none;
            user-select: none;
        }
        trix-editor .forum-table-wrap .fte-edit-btn {
            position: absolute;
            top: 0.35rem;
            right: 0.35rem;
            z-index: 8;
            display: inline-block;
            padding: 0.25rem 0.55rem;
            border: 1px solid var(--forum-border);
            border-radius: 0.35rem;
            background: rgba(12, 12, 14, 0.92);
            color: var(--forum-text);
            font-size: 11px;
            line-height: 1.2;
            cursor: pointer;
            opacity: 0;
            transition: opacity 0.15s ease;
            pointer-events: auto !important;
            user-select: none;
        }
        trix-editor .forum-table-wrap:hover .fte-edit-btn,
        trix-editor .forum-table-wrap .fte-edit-btn:focus {
            opacity: 1;
        }
        trix-editor .forum-table-wrap .fte-edit-btn:hover {
            border-color: var(--forum-accent);
            color: #fff;
        }
        trix-editor:empty:not(:focus)::before {
            pointer-events: none;
        }
        /* Attachment de tabela no Trix - força 100% (Trix usa inline-block por padrão) */
        trix-editor .attachment,
        trix-editor figure.attachment,
        trix-editor figure.attachment--content {
            display: block !important;
            width: 100% !important;
            max-width: 100% !important;
            margin: 0.5rem 0 !important;
            float: none !important;
        }
        trix-editor figure.attachment--content .forum-table-wrap {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
        }
        .forum-post-body .forum-table-wrap,
        .forum-post-text .forum-table-wrap {
            width: 100% !important;
        }

        /* Span colorido (nao forçar cor branca em strong dentro de span) */
        .forum-post-body span[style*="color"],
        .forum-prose span[style*="color"],
        trix-editor span[style*="color"] {
            font-weight: inherit;
        }
        .forum-post-body span[style*="color"] strong,
        .forum-prose span[style*="color"] strong,
        trix-editor span[style*="color"] strong {
            color: inherit;
        }

        .forum-color-pop {
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            z-index: 40;
            width: 11.5rem;
            padding: 0.65rem;
            border-radius: 0.45rem;
            border: 1px solid var(--forum-border);
            background: var(--forum-panel);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.55);
        }
        .forum-color-swatch {
            width: 1.55rem;
            height: 1.55rem;
            border-radius: 0.3rem;
            border: 1px solid rgba(255, 255, 255, 0.18);
            cursor: pointer;
        }
        .forum-color-swatch:hover {
            outline: 2px solid var(--forum-accent);
            outline-offset: 1px;
        }
        /* ===== Modal de confirmacao (substitui window.confirm) ===== */
        .forum-confirm {
            position: fixed;
            inset: 0;
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            background: rgba(0, 0, 0, 0.72);
            backdrop-filter: blur(4px);
            opacity: 0;
            transition: opacity .16s ease;
        }
        .forum-confirm[hidden] { display: none; }
        .forum-confirm.is-open { opacity: 1; }
        .forum-confirm__panel {
            --confirm-tone: #f87171;
            --confirm-tone-soft: rgba(239, 68, 68, 0.12);
            --confirm-tone-border: rgba(239, 68, 68, 0.35);
            position: relative;
            width: 100%;
            max-width: 26rem;
            overflow: hidden;
            border-radius: 0.6rem;
            border: 1px solid var(--forum-border);
            background: var(--forum-panel);
            box-shadow: 0 24px 70px rgba(0, 0, 0, 0.6);
            transform: translateY(8px) scale(0.98);
            transition: transform .18s cubic-bezier(.2, .8, .2, 1);
        }
        .forum-confirm.is-open .forum-confirm__panel { transform: none; }
        /* Faixa de cor no topo indica o tipo da acao */
        .forum-confirm__panel::before {
            content: "";
            position: absolute;
            inset: 0 0 auto 0;
            height: 2px;
            background: var(--confirm-tone);
        }
        .forum-confirm__panel[data-variant="primary"] {
            --confirm-tone: #60a5fa;
            --confirm-tone-soft: rgba(59, 130, 246, 0.14);
            --confirm-tone-border: rgba(59, 130, 246, 0.45);
        }
        .forum-confirm__panel[data-variant="success"] {
            --confirm-tone: #4ade80;
            --confirm-tone-soft: rgba(34, 197, 94, 0.12);
            --confirm-tone-border: rgba(34, 197, 94, 0.4);
        }
        .forum-confirm__body {
            display: flex;
            gap: 0.9rem;
            padding: 1.35rem 1.35rem 1.1rem;
        }
        .forum-confirm__icon {
            display: inline-flex;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 999px;
            border: 1px solid var(--confirm-tone-border);
            background: var(--confirm-tone-soft);
            color: var(--confirm-tone);
        }
        .forum-confirm__title {
            margin: 0.1rem 0 0;
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--forum-text);
        }
        .forum-confirm__message {
            margin: 0.35rem 0 0;
            font-size: 0.8rem;
            line-height: 1.55;
            color: var(--forum-subtle);
        }
        .forum-confirm__actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 0.5rem;
            padding: 0.85rem 1.35rem;
            border-top: 1px solid var(--forum-border);
            background: var(--forum-elevated);
        }
        .forum-confirm__ok {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            min-height: 2.25rem;
            padding: 0 1rem;
            border-radius: 0.375rem;
            border: 1px solid var(--confirm-tone-border);
            background: var(--confirm-tone-soft);
            color: var(--confirm-tone);
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            text-transform: uppercase;
            transition: background .15s ease, color .15s ease, border-color .15s ease;
        }
        .forum-confirm__ok:hover { background: var(--confirm-tone); border-color: var(--confirm-tone); color: #0c0c0e; }
        .forum-confirm__ok:disabled { opacity: .6; cursor: progress; }
        .forum-confirm button:focus-visible {
            outline: 2px solid var(--forum-accent);
            outline-offset: 2px;
        }
        @media (prefers-reduced-motion: reduce) {
            .forum-confirm, .forum-confirm__panel { transition: none; }
        }

        /* Modal URLs de imagem */
        .forum-img-modal {
            position: fixed;
            inset: 0;
            z-index: 90;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            background: rgba(0, 0, 0, 0.78);
            backdrop-filter: blur(4px);
        }
        .forum-img-modal__panel {
            width: 100%;
            max-width: 28rem;
            border-radius: 0.5rem;
            border: 1px solid var(--forum-border);
            background: var(--forum-panel);
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.5);
            padding: 1.15rem 1.2rem 1.2rem;
        }

        /* Sem upload de arquivo no Trix (paperclip) */
        trix-toolbar .trix-button-group--file-tools { display: none !important; }

        .forum-lightbox {
            position: fixed;
            inset: 0;
            z-index: 80;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 1.25rem;
            background: rgba(0, 0, 0, 0.88);
            backdrop-filter: blur(4px);
        }
        .forum-lightbox.is-open { display: flex; }
        .forum-lightbox__img {
            max-width: min(96vw, 1100px);
            max-height: 90vh;
            width: auto;
            height: auto;
            object-fit: contain;
            border-radius: 0.5rem;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.55);
            cursor: zoom-out;
        }
        .forum-lightbox__close {
            position: absolute;
            top: 1rem;
            right: 1rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 0.5rem;
            border: 1px solid var(--forum-border);
            background: var(--forum-elevated);
            color: var(--forum-text);
            cursor: pointer;
        }

        /* Trix - dark discreto (sem barrinhas brancas) */
        trix-toolbar {
            background: var(--forum-elevated) !important;
            border: 1px solid var(--forum-border) !important;
            border-bottom: none !important;
            border-radius: 0.375rem 0.375rem 0 0;
            padding: 0.35rem 0.4rem !important;
        }
        trix-toolbar .trix-button-row {
            gap: 0.25rem;
        }
        trix-toolbar .trix-button-group {
            border: 0 !important;
            margin: 0 0.15rem 0 0 !important;
            background: transparent !important;
            box-shadow: none !important;
        }
        trix-toolbar .trix-button-group:not(:first-child) {
            margin-left: 0.15rem !important;
            padding-left: 0.35rem !important;
            border-left: 1px solid var(--forum-border-soft) !important;
        }
        trix-toolbar .trix-button {
            border: 0 !important;
            border-bottom: 0 !important;
            border-radius: 0.3rem !important;
            background: transparent !important;
            color: #a1a1aa !important;
            opacity: 1 !important;
            box-shadow: none !important;
        }
        trix-toolbar .trix-button:not(:first-child) {
            border-left: 0 !important;
        }
        trix-toolbar .trix-button:hover,
        trix-toolbar .trix-button:focus {
            background: rgba(255, 255, 255, 0.05) !important;
            color: #e4e4e7 !important;
        }
        trix-toolbar .trix-button.trix-active {
            background: var(--forum-accent-soft) !important;
            color: var(--forum-accent) !important;
        }
        /* Ícones do Trix são pretos por padrão - inverte no tema dark */
        trix-toolbar .trix-button--icon::before {
            opacity: 1 !important;
            filter: invert(1) brightness(1.35) !important;
        }
        trix-toolbar .trix-button:hover::before {
            filter: invert(1) brightness(1.55) !important;
        }
        trix-toolbar .trix-button.trix-active::before {
            filter: invert(48%) sepia(79%) saturate(1800%) hue-rotate(190deg) brightness(1.1) !important;
        }
        trix-toolbar .trix-dialogs {
            background: var(--forum-panel) !important;
            border-color: var(--forum-border) !important;
            color: var(--forum-text) !important;
        }
        trix-toolbar .trix-input {
            background: #0c0c0e !important;
            border-color: var(--forum-border) !important;
            color: var(--forum-text) !important;
        }
        trix-editor {
            min-height: 180px;
            padding: 0.85rem 1rem !important;
            background: #0c0c0e !important;
            color: var(--forum-text);
            border: 1px solid var(--forum-border) !important;
            border-radius: 0 0 0.375rem 0.375rem;
            box-shadow: none !important;
            overflow-wrap: anywhere;
        }
        trix-editor:empty:not(:focus)::before {
            color: #52525b !important;
        }
        /* Indentação do Trix */
        trix-editor [data-trix-attribute="quote"] {
            border-left: 3px solid var(--forum-accent);
            padding-left: 0.85rem;
            color: #a3a3a3;
        }
        trix-editor [data-trix-attribute="code"] {
            display: block;
            margin: 0.5rem 0;
            padding: 0.65rem 0.8rem;
            border-radius: 0.35rem;
            border: 1px solid var(--forum-border);
            background: #09090b;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.82rem;
            white-space: pre-wrap;
        }
        trix-editor [data-trix-attribute="heading1"] {
            font-size: 1.35rem;
            font-weight: 700;
            color: #fafafa;
            line-height: 1.3;
        }

        .forum-scroll { scrollbar-width: thin; scrollbar-color: #333 transparent; }
        .forum-scroll::-webkit-scrollbar { width: 8px; height: 8px; }
        .forum-scroll::-webkit-scrollbar-thumb { background: #333; border-radius: 999px; }
    </style>
</head>
<body class="flex min-h-dvh flex-col antialiased">
    <header class="sticky top-0 z-40 border-b border-[var(--forum-border)] bg-[#121214]/95 backdrop-blur-md">
        <div class="forum-shell flex h-14 items-center gap-3 px-4 sm:px-6">
            <a href="<?= e(to('plugins.forum')) ?>" class="flex min-w-0 items-center gap-2.5">
                <img src="<?= e($muLogo) ?>" alt="<?= e($muName) ?>" class="h-9 w-auto max-w-[7rem] object-contain">
                <span class="min-w-0">
                    <span class="block truncate text-sm font-semibold text-[var(--forum-text)]"><?= e($muName) ?></span>
                    <span class="block truncate text-[11px] font-semibold text-[var(--forum-accent)]">Fórum</span>
                </span>
            </a>

            <nav class="ml-auto flex flex-wrap items-center gap-1.5 sm:gap-2">
                <a href="<?= e(to('plugins.forum')) ?>"
                    class="rounded-md px-2.5 py-1.5 text-xs text-[var(--forum-subtle)] hover:bg-[var(--forum-elevated)] hover:text-[var(--forum-text)]">
                    Início
                </a>
                <?php if (auth_check()): ?>
                    <a href="<?= e(to('user.forum.profile')) ?>"
                        class="rounded-md px-2.5 py-1.5 text-xs text-[var(--forum-subtle)] hover:bg-[var(--forum-elevated)] hover:text-[var(--forum-text)]">
                        Avatar &amp; assinatura
                    </a>
                    <a href="<?= e(to('user.panel')) ?>"
                        class="rounded-md px-2.5 py-1.5 text-xs text-[var(--forum-subtle)] hover:bg-[var(--forum-elevated)] hover:text-[var(--forum-text)]">
                        Minha conta
                    </a>
                <?php else: ?>
                    <a href="<?= e(to('login')) ?>" class="forum-btn-ghost !min-h-8 !px-3 !text-[11px]">Entrar</a>
                <?php endif; ?>
                <a href="<?= e(to('home')) ?>"
                    class="rounded-md px-2.5 py-1.5 text-xs text-[var(--forum-muted)] hover:text-[var(--forum-text)]">
                    Site
                </a>
            </nav>
        </div>
    </header>

    <main class="forum-shell forum-scroll flex-1 px-4 py-6 sm:px-6 sm:py-8">
        <?php if (!empty($breadcrumbs) && is_array($breadcrumbs)): ?>
            <nav class="mb-5 flex flex-wrap items-center gap-1.5 text-[12px] text-[var(--forum-muted)]">
                <?php foreach ($breadcrumbs as $i => $crumb): ?>
                    <?php if ($i > 0): ?><span class="text-[var(--forum-border)]">/</span><?php endif; ?>
                    <?php if ($i < count($breadcrumbs) - 1 && !empty($crumb['url'])): ?>
                        <a href="<?= e($crumb['url']) ?>" class="hover:text-[var(--forum-link)]"><?= e($crumb['label']) ?></a>
                    <?php else: ?>
                        <span class="text-[var(--forum-subtle)]"><?= e($crumb['label']) ?></span>
                    <?php endif; ?>
                <?php endforeach; ?>
            </nav>
        <?php endif; ?>

        <?php if ($flash = flash_message()): ?>
            <?php
            $flashMap = [
                'success' => 'border-emerald-800/50 bg-emerald-950/30 text-emerald-300',
                'error'   => 'border-red-800/50 bg-red-950/30 text-red-300',
                'warning' => 'border-amber-800/50 bg-amber-950/30 text-amber-300',
            ];
            $flashClass = $flashMap[$flash['type'] ?? ''] ?? 'border-[var(--forum-border)] bg-[var(--forum-elevated)] text-[var(--forum-subtle)]';
            ?>
            <div class="mb-5 flex items-center gap-2 rounded-md border px-3 py-2.5 text-sm <?= e($flashClass) ?>">
                <span><?= e($flash['message'] ?? '') ?></span>
            </div>
        <?php endif; ?>

        <?= $content ?? '' ?>
    </main>

    <footer class="mt-auto border-t border-[var(--forum-border)] bg-[#121214]">
        <div class="forum-shell flex flex-wrap items-center justify-between gap-2 px-4 py-4 text-[11px] text-[var(--forum-muted)] sm:px-6">
            <p class="text-[#525252]">&copy; <?= e(date('Y')) ?> <?= e($muName) ?> - Todos os direitos reservados.</p>
            <p>
                Criado pela
                <a href="https://mucrm.com.br" target="_blank" rel="noopener noreferrer"
                    class="font-medium text-[var(--forum-subtle)] underline-offset-2 hover:text-[var(--forum-text)] hover:underline">
                    MUCRM Game Framework
                </a>
            </p>
        </div>
    </footer>

    <div id="forum-lightbox" class="forum-lightbox" role="dialog" aria-modal="true" aria-label="Imagem ampliada" hidden>
        <button type="button" class="forum-lightbox__close" data-forum-lightbox-close aria-label="Fechar">
            <i data-lucide="x" class="size-4"></i>
        </button>
        <img class="forum-lightbox__img" alt="" decoding="async">
    </div>

    <!-- Modal de confirmacao: usado por qualquer <form data-forum-confirm="..."> -->
    <div id="forum-confirm" class="forum-confirm" hidden>
        <div class="forum-confirm__panel" role="alertdialog" aria-modal="true"
            aria-labelledby="forum-confirm-title" aria-describedby="forum-confirm-message">
            <div class="forum-confirm__body">
                <span class="forum-confirm__icon">
                    <!-- Um icone por variante; o JS mostra so o da variante atual -->
                    <i data-lucide="trash-2" class="size-5" data-confirm-icon="danger"></i>
                    <i data-lucide="circle-help" class="size-5" data-confirm-icon="primary" hidden></i>
                    <i data-lucide="circle-check" class="size-5" data-confirm-icon="success" hidden></i>
                </span>
                <div class="min-w-0">
                    <h2 id="forum-confirm-title" class="forum-confirm__title">Tem certeza?</h2>
                    <p id="forum-confirm-message" class="forum-confirm__message"></p>
                </div>
            </div>
            <div class="forum-confirm__actions">
                <button type="button" class="forum-btn-ghost !min-h-9" data-confirm-cancel>Cancelar</button>
                <button type="button" class="forum-confirm__ok" data-confirm-ok>Confirmar</button>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const box = document.getElementById('forum-lightbox');
            const img = box ? box.querySelector('.forum-lightbox__img') : null;

            function openLightbox(src) {
                if (!box || !img || !src) return;
                img.src = src;
                box.hidden = false;
                box.classList.add('is-open');
                document.body.style.overflow = 'hidden';
                if (window.lucide) lucide.createIcons();
            }
            function closeLightbox() {
                if (!box || !img) return;
                box.classList.remove('is-open');
                box.hidden = true;
                img.removeAttribute('src');
                document.body.style.overflow = '';
            }

            document.addEventListener('click', (e) => {
                if (e.target.closest('[data-forum-lightbox-close]')) {
                    e.preventDefault();
                    closeLightbox();
                    return;
                }
                if (e.target === box) {
                    closeLightbox();
                    return;
                }
                const hit = e.target.closest('img.forum-lightbox-img, .forum-post-body img, .forum-sig-img');
                if (!hit || !hit.getAttribute('src')) return;
                // Nao abrir lightbox de dentro do editor (quebra o foco do Trix)
                if (hit.closest('trix-editor')) return;
                // Não seguir link pai
                e.preventDefault();
                e.stopPropagation();
                openLightbox(hit.currentSrc || hit.src);
            }, true);

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && box && box.classList.contains('is-open')) {
                    closeLightbox();
                }
            });

            /* ---- Modal de confirmacao (substitui window.confirm) ----
             * Uso em qualquer view do portal:
             *   <form ... data-forum-confirm="Mensagem"
             *         data-confirm-title="Excluir topico?"      (opcional)
             *         data-confirm-ok="Excluir"                 (opcional, texto do botao)
             *         data-confirm-variant="danger|primary|success"> (opcional, padrao danger)
             * O submit e interceptado; o form so e enviado se o usuario confirmar. */
            (function () {
                const modal = document.getElementById('forum-confirm');
                if (!modal) return;
                const panel = modal.querySelector('.forum-confirm__panel');
                const titleEl = document.getElementById('forum-confirm-title');
                const msgEl = document.getElementById('forum-confirm-message');
                const okBtn = modal.querySelector('[data-confirm-ok]');
                const cancelBtn = modal.querySelector('[data-confirm-cancel]');
                const VARIANTS = ['danger', 'primary', 'success'];

                let pendingForm = null;
                let pendingSubmitter = null;
                let lastFocus = null;
                let hideTimer = null;

                function openConfirm(form, submitter) {
                    pendingForm = form;
                    pendingSubmitter = submitter || null;
                    lastFocus = document.activeElement;

                    const variant = VARIANTS.includes(form.dataset.confirmVariant) ? form.dataset.confirmVariant : 'danger';
                    panel.dataset.variant = variant;
                    modal.querySelectorAll('[data-confirm-icon]').forEach((el) => {
                        el.toggleAttribute('hidden', el.getAttribute('data-confirm-icon') !== variant);
                    });

                    // textContent (nunca innerHTML): a mensagem vem de atributo e nao deve virar HTML
                    titleEl.textContent = form.dataset.confirmTitle || 'Tem certeza?';
                    msgEl.textContent = form.dataset.forumConfirm || '';
                    okBtn.textContent = form.dataset.confirmOk || 'Confirmar';
                    okBtn.disabled = false;

                    clearTimeout(hideTimer);
                    modal.hidden = false;
                    document.body.style.overflow = 'hidden';
                    // Proximo frame: deixa o browser aplicar display antes da transicao de opacidade
                    requestAnimationFrame(() => modal.classList.add('is-open'));
                    // Foco no Cancelar: Enter acidental nao confirma uma acao destrutiva
                    cancelBtn.focus();
                }

                function closeConfirm(restoreFocus = true) {
                    if (modal.hidden) return;
                    modal.classList.remove('is-open');
                    document.body.style.overflow = '';
                    pendingForm = null;
                    pendingSubmitter = null;
                    hideTimer = setTimeout(() => { modal.hidden = true; }, 170);
                    if (restoreFocus && lastFocus && typeof lastFocus.focus === 'function') lastFocus.focus();
                }

                function confirmAndSubmit() {
                    const form = pendingForm;
                    if (!form) return;
                    okBtn.disabled = true; // evita duplo envio enquanto a pagina carrega
                    form.dataset.confirmed = '1';
                    const submitter = pendingSubmitter && pendingSubmitter.form === form ? pendingSubmitter : undefined;
                    // requestSubmit dispara o evento submit de novo (agora liberado pela flag);
                    // form.submit() e o fallback para navegadores antigos.
                    if (typeof form.requestSubmit === 'function') form.requestSubmit(submitter);
                    else form.submit();
                    // Se a validacao HTML5 barrar o envio, a flag nao pode ficar "presa"
                    delete form.dataset.confirmed;
                }

                // Fase de captura: roda antes de qualquer outro handler de submit
                document.addEventListener('submit', (e) => {
                    const form = e.target;
                    if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-forum-confirm')) return;
                    if (form.dataset.confirmed === '1') return;
                    e.preventDefault();
                    openConfirm(form, e.submitter);
                }, true);

                okBtn.addEventListener('click', confirmAndSubmit);
                cancelBtn.addEventListener('click', () => closeConfirm());
                modal.addEventListener('click', (e) => {
                    if (e.target === modal) closeConfirm();
                });

                modal.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape') {
                        e.preventDefault();
                        closeConfirm();
                        return;
                    }
                    // Mantem o Tab preso entre os dois botoes do modal
                    if (e.key === 'Tab') {
                        e.preventDefault();
                        (document.activeElement === okBtn ? cancelBtn : okBtn).focus();
                    }
                });

                // Voltar pelo historico (bfcache) nao pode reabrir a pagina com o modal travado
                window.addEventListener('pageshow', (e) => {
                    if (e.persisted) closeConfirm(false);
                });
            })();

            /* ---- Anti duplo envio ----
             * Depois que um form POST do fórum é enviado, os botões dele travam até a
             * página trocar. Evita duplo clique em "Publicar"/"Responder" (o servidor
             * também descarta envio repetido, isto é a primeira barreira).
             * Use data-forum-no-lock no <form> para não travar algum form específico. */
            (function () {
                function lockButtons(form, submitter) {
                    form.querySelectorAll('button[type="submit"], button:not([type]), input[type="submit"]').forEach((btn) => {
                        btn.disabled = true;
                        btn.classList.add('opacity-60', 'cursor-wait');
                    });
                    if (submitter && submitter.tagName === 'BUTTON' && !submitter.dataset.forumLabel) {
                        submitter.dataset.forumLabel = submitter.innerHTML;
                        submitter.textContent = 'Enviando…';
                    }
                }

                function unlockAll() {
                    document.querySelectorAll('form[data-forum-submitting]').forEach((form) => {
                        delete form.dataset.forumSubmitting;
                        form.querySelectorAll('button, input[type="submit"]').forEach((btn) => {
                            btn.disabled = false;
                            btn.classList.remove('opacity-60', 'cursor-wait');
                            if (btn.dataset.forumLabel) {
                                btn.innerHTML = btn.dataset.forumLabel;
                                delete btn.dataset.forumLabel;
                            }
                        });
                    });
                }

                // Fase de bolha: roda DEPOIS do modal de confirmação (fase de captura).
                // Se o modal cancelou o envio (defaultPrevented), não trava nada.
                document.addEventListener('submit', (e) => {
                    const form = e.target;
                    if (!(form instanceof HTMLFormElement) || e.defaultPrevented) return;
                    if ((form.getAttribute('method') || 'get').toLowerCase() !== 'post') return;
                    if (form.hasAttribute('data-forum-no-lock')) return;

                    if (form.dataset.forumSubmitting === '1') {
                        e.preventDefault(); // 2º clique: já está enviando
                        return;
                    }
                    form.dataset.forumSubmitting = '1';

                    // setTimeout 0: desabilitar o botão ANTES do envio tiraria o name/value
                    // dele dos dados do form; assim o navegador já capturou os dados.
                    setTimeout(() => lockButtons(form, e.submitter), 0);
                });

                // Voltar pelo histórico (bfcache) devolve a página com os botões travados
                window.addEventListener('pageshow', (e) => {
                    if (e.persisted) unlockAll();
                });
            })();

            <?php if (!empty($forumNeedsEditor)): ?>
            window.forumSafeImageUrl = function (raw) {
                const src = String(raw || '').trim();
                if (!src || src.length > 2048) return null;
                if (/[<>"'`\\]/.test(src)) return null;
                if (/^(javascript|data|vbscript|blob|file)\s*:/i.test(src)) return null;
                if (!/^https?:\/\//i.test(src)) return null;
                try {
                    const u = new URL(src);
                    if (u.username || u.password) return null;
                    const path = (u.pathname || '').toLowerCase();
                    if (/\.svg(\?|#|$)/i.test(path)) return null;
                    if (!/\.(jpe?g|png|gif|webp|avif|bmp)(\?|#|$)/i.test(path)) return null;
                    return u.toString();
                } catch (err) {
                    return null;
                }
            };

            /** Refs de Attachment do Trix FORA do Alpine (Proxy quebra setAttributes/re-render) */
            window.__forumTableAtts = window.__forumTableAtts || Object.create(null);

            /** Alpine helper - cor, editor de tabela completo, imagens */
            window.forumTrixEditor = function (cfg) {
                cfg = cfg || {};
                return {
                    editorId: cfg.editorId || '',
                    error: '',
                    imgModal: false,
                    urlLines: '',
                    cellImgUrl: '',
                    imgTarget: null,
                    colorOpen: false,
                    tableColorOpen: false,
                    activeColor: '#f5f5f5',
                    savedMode: null,
                    savedDomRange: null,
                    savedTrixRange: null,
                    colors: [
                        { hex: '#f5f5f5', label: 'Branco' },
                        { hex: '#a3a3a3', label: 'Cinza' },
                        { hex: '#fbbf24', label: 'Ouro' },
                        { hex: '#fb923c', label: 'Laranja' },
                        { hex: '#4ade80', label: 'Verde' },
                        { hex: '#f87171', label: 'Vermelho' },
                        { hex: '#f472b6', label: 'Rosa' },
                        { hex: '#60a5fa', label: 'Azul' },
                        { hex: '#c084fc', label: 'Roxo' },
                        { hex: '#22d3ee', label: 'Ciano' },
                    ],
                    tableModal: false,
                    tableRows: 3,
                    tableCols: 3,
                    tableHeader: true,
                    tableCells: [],
                    tableColWidths: [20, 50, 30],
                    tableGridKey: 0,
                    tableEditAttachment: null,
                    activeFteCell: null,
                    activeFteRi: null,
                    activeFteCi: null,
                    tableImgBar: false,
                    tableError: '',
                    _resize: null,
                    get tableWidthsSum() {
                        return (this.tableColWidths || []).reduce((a, b) => a + (parseInt(b, 10) || 0), 0);
                    },
                    editor() {
                        return this.editorId ? document.getElementById(this.editorId) : null;
                    },
                    fteColStyle() {
                        return 'grid-template-columns: ' + (this.tableColWidths || []).map((w) => w + '%').join(' ');
                    },
                    setColWidth(i, v) {
                        const next = (this.tableColWidths || []).slice();
                        next[i] = Math.max(1, Math.min(100, parseInt(v, 10) || 1));
                        this.tableColWidths = next;
                    },
                    bumpGrid() {
                        this.tableGridKey += 1;
                        this.$nextTick(() => { if (window.lucide) lucide.createIcons(); });
                    },
                    emptyGrid(rows, cols) {
                        const cells = [];
                        for (let r = 0; r < rows; r++) {
                            const row = [];
                            for (let c = 0; c < cols; c++) row.push('');
                            cells.push(row);
                        }
                        return cells;
                    },
                    evenWidths(cols) {
                        const even = Math.floor(100 / cols);
                        let left = 100 - even * cols;
                        const out = [];
                        for (let i = 0; i < cols; i++) {
                            out.push(even + (left > 0 ? 1 : 0));
                            if (left > 0) left--;
                        }
                        return out;
                    },
                    harvestCellsFromDom() {
                        const root = this.$refs && this.$refs.fteCanvas;
                        if (!root) return;
                        root.querySelectorAll('.fte-cell').forEach((el) => {
                            const ri = parseInt(el.getAttribute('data-ri'), 10);
                            const ci = parseInt(el.getAttribute('data-ci'), 10);
                            if (Number.isNaN(ri) || Number.isNaN(ci)) return;
                            if (!this.tableCells[ri]) this.tableCells[ri] = [];
                            this.tableCells[ri][ci] = el.innerHTML;
                        });
                    },

                    /* ---- seleção / cor (Trix + celulas do editor de tabela) ---- */
                    captureSelection() {
                        const ed = this.editor();
                        if (!ed) return;
                        const sel = window.getSelection();
                        if (sel && sel.rangeCount > 0) {
                            const node = sel.anchorNode;
                            const el = node && (node.nodeType === 1 ? node : node.parentElement);
                            const fte = el && el.closest && el.closest('.fte-cell');
                            if (fte) {
                                try { this.savedDomRange = sel.getRangeAt(0).cloneRange(); } catch (e) {}
                                this.activeFteCell = fte;
                                this.savedMode = 'fte';
                                return;
                            }
                        }
                        if (ed.editor) {
                            try {
                                const r = ed.editor.getSelectedRange();
                                if (r) {
                                    this.savedTrixRange = r;
                                    this.savedMode = 'trix';
                                }
                            } catch (e) {}
                        }
                    },
                    captureTableCellSelection() {
                        this.rememberFteCell();
                    },
                    /** Guarda a célula ativa + seleção (antes do blur do botão da toolbar). */
                    rememberFteCell() {
                        const sel = window.getSelection();
                        if (sel && sel.rangeCount > 0) {
                            const node = sel.anchorNode;
                            const el = node && (node.nodeType === 1 ? node : node.parentElement);
                            const fte = el && el.closest && el.closest('.fte-cell');
                            if (fte) {
                                this.activeFteCell = fte;
                                this.activeFteRi = parseInt(fte.getAttribute('data-ri'), 10);
                                this.activeFteCi = parseInt(fte.getAttribute('data-ci'), 10);
                                try {
                                    if (!sel.isCollapsed) this.savedDomRange = sel.getRangeAt(0).cloneRange();
                                    else this.savedDomRange = null;
                                } catch (e) { this.savedDomRange = null; }
                                this.savedMode = 'fte';
                                return;
                            }
                        }
                        // Sem seleção: resolve pela última célula focada (ri/ci)
                        if (this.activeFteRi != null && this.activeFteCi != null) {
                            const root = this.$refs && this.$refs.fteCanvas;
                            const el = root && root.querySelector(
                                '.fte-cell[data-ri="' + this.activeFteRi + '"][data-ci="' + this.activeFteCi + '"]'
                            );
                            if (el) this.activeFteCell = el;
                        }
                    },
                    getActiveFteCell() {
                        if (this.activeFteCell && document.contains(this.activeFteCell)) return this.activeFteCell;
                        if (this.activeFteRi == null || this.activeFteCi == null) return null;
                        const root = this.$refs && this.$refs.fteCanvas;
                        if (!root) return null;
                        const el = root.querySelector(
                            '.fte-cell[data-ri="' + this.activeFteRi + '"][data-ci="' + this.activeFteCi + '"]'
                        );
                        if (el) this.activeFteCell = el;
                        return el;
                    },
                    restoreDomSelection() {
                        if (!this.savedDomRange) return false;
                        const sel = window.getSelection();
                        if (!sel) return false;
                        try {
                            sel.removeAllRanges();
                            sel.addRange(this.savedDomRange);
                            return true;
                        } catch (e) {
                            return false;
                        }
                    },
                    wrapSelectionWithColor(hex) {
                        const cell = this.getActiveFteCell();
                        if (!cell) return false;

                        // Tenta restaurar seleção de texto; se falhar, colore a célula inteira
                        const restored = this.restoreDomSelection();
                        const sel = window.getSelection();
                        if (restored && sel && sel.rangeCount && !sel.isCollapsed) {
                            const range = sel.getRangeAt(0);
                            // seleção precisa estar dentro da célula
                            if (cell.contains(range.commonAncestorContainer) || cell === range.commonAncestorContainer) {
                                const span = document.createElement('span');
                                span.style.color = hex;
                                try {
                                    range.surroundContents(span);
                                } catch (err) {
                                    const frag = range.extractContents();
                                    span.appendChild(frag);
                                    range.insertNode(span);
                                }
                                this.syncFteCellToModel(cell);
                                return true;
                            }
                        }
                        return this.colorizeElement(cell, hex);
                    },
                    colorizeElement(el, hex) {
                        if (!el) return false;
                        // Já tem um único span colorido envolvendo tudo → só troca a cor
                        if (el.childNodes.length === 1 && el.firstChild.nodeType === 1
                            && el.firstChild.tagName === 'SPAN') {
                            el.firstChild.style.color = hex;
                            this.syncFteCellToModel(el);
                            return true;
                        }
                        const span = document.createElement('span');
                        span.style.color = hex;
                        while (el.firstChild) span.appendChild(el.firstChild);
                        el.appendChild(span);
                        this.syncFteCellToModel(el);
                        return true;
                    },
                    syncFteCellToModel(el) {
                        if (!el) return;
                        const ri = parseInt(el.getAttribute('data-ri'), 10);
                        const ci = parseInt(el.getAttribute('data-ci'), 10);
                        if (Number.isNaN(ri) || Number.isNaN(ci)) return;
                        const rows = (this.tableCells || []).map((r) => r.slice());
                        if (!rows[ri]) return;
                        rows[ri][ci] = el.innerHTML;
                        this.tableCells = rows;
                    },
                    unwrap(el) {
                        const parent = el.parentNode;
                        if (!parent) return;
                        while (el.firstChild) parent.insertBefore(el.firstChild, el);
                        parent.removeChild(el);
                    },
                    stripColors(root) {
                        [...root.querySelectorAll('span[style*="color"]')].forEach((s) => this.unwrap(s));
                        [...root.querySelectorAll('font[color]')].forEach((f) => this.unwrap(f));
                    },
                    removeColorFromSelection() {
                        if (this.activeFteCell && (!window.getSelection() || !window.getSelection().rangeCount
                            || window.getSelection().getRangeAt(0).collapsed)) {
                            this.stripColors(this.activeFteCell);
                            return true;
                        }
                        const sel = window.getSelection();
                        if (!sel || !sel.rangeCount) return false;
                        const range = sel.getRangeAt(0);
                        const root = range.commonAncestorContainer.nodeType === 1
                            ? range.commonAncestorContainer
                            : range.commonAncestorContainer.parentElement;
                        if (!root) return false;
                        const spans = [...(root.querySelectorAll ? root.querySelectorAll('span[style*="color"]') : [])];
                        if (root.matches && root.matches('span[style*="color"]')) spans.push(root);
                        spans.forEach((span) => {
                            try {
                                if (!range.intersectsNode || range.intersectsNode(span)) this.unwrap(span);
                            } catch (e) { this.unwrap(span); }
                        });
                        return true;
                    },
                    applyColor(hex) {
                        this.colorOpen = false;
                        this.tableColorOpen = false;
                        const ed = this.editor();
                        if (!ed) return;

                        // Caminho da tabela so no modal (celulas .fte-cell)
                        if (this.tableModal && this.getActiveFteCell()) {
                            this.applyTableCellColor(hex);
                            return;
                        }

                        if (!ed.editor || !window.Trix) return;
                        // Garante atributo (caso script do head falhe)
                        if (!Trix.config.textAttributes.foregroundColor) {
                            Trix.config.textAttributes.foregroundColor = {
                                styleProperty: 'color',
                                inheritable: true
                            };
                        }

                        ed.focus();
                        let range = this.savedTrixRange;
                        try {
                            if (range) ed.editor.setSelectedRange(range);
                            range = ed.editor.getSelectedRange();
                        } catch (e) {
                            range = ed.editor.getSelectedRange();
                        }

                        // Sem seleção: expande pra palavra atual (ou todo o texto)
                        if (range && range[0] === range[1]) {
                            const text = ed.editor.getDocument().toString();
                            let s = range[0];
                            let e = range[1];
                            const max = Math.max(0, text.length - 1); // Trix inclui \n final
                            while (s > 0 && text[s - 1] && !/\s/.test(text[s - 1])) s--;
                            while (e < max && text[e] && !/\s/.test(text[e])) e++;
                            if (s === e) {
                                s = 0;
                                e = max;
                            }
                            try { ed.editor.setSelectedRange([s, e]); } catch (err) {}
                        }

                        if (hex) {
                            ed.editor.activateAttribute('foregroundColor', hex);
                            this.activeColor = hex;
                        } else {
                            ed.editor.deactivateAttribute('foregroundColor');
                        }
                        this.savedTrixRange = ed.editor.getSelectedRange();
                        this.savedMode = 'trix';
                    },
                    applyTableCellColor(hex) {
                        this.tableColorOpen = false;
                        this.tableError = '';
                        this.rememberFteCell();
                        const cell = this.getActiveFteCell();
                        if (!cell) {
                            this.tableError = 'Clique numa célula antes de aplicar a cor.';
                            return;
                        }
                        if (hex) {
                            if (this.wrapSelectionWithColor(hex)) this.activeColor = hex;
                            else this.tableError = 'Nao foi possivel aplicar a cor.';
                        } else {
                            this.stripColors(cell);
                            this.syncFteCellToModel(cell);
                        }
                    },

                    /* ---- imagens ---- */
                    insertImage(url) {
                        const ed = this.editor();
                        if (!ed || !url || !window.Trix) return;
                        ed.editor.insertAttachment(new Trix.Attachment({
                            url: url,
                            contentType: 'image/jpeg',
                            filename: 'image.jpg'
                        }));
                    },
                    insertImgIntoFteCell(url) {
                        const cell = this.getActiveFteCell();
                        if (!cell || !url) return false;
                        const safe = window.forumSafeImageUrl(url);
                        if (!safe) return false;
                        const img = document.createElement('img');
                        img.src = safe;
                        img.alt = '';
                        img.className = 'forum-lightbox-img';
                        img.setAttribute('loading', 'lazy');
                        img.setAttribute('referrerpolicy', 'no-referrer');
                        if (cell.firstChild) {
                            cell.insertBefore(img, cell.firstChild);
                            cell.insertBefore(document.createTextNode(' '), img.nextSibling);
                        } else {
                            cell.appendChild(img);
                        }
                        this.syncFteCellToModel(cell);
                        return true;
                    },
                    openImageModal() {
                        this.error = '';
                        this.colorOpen = false;
                        this.tableModal = false;
                        this.tableImgBar = false;
                        this.imgTarget = null;
                        this.cellImgUrl = '';
                        this.urlLines = '';
                        this.imgModal = true;
                        document.body.style.overflow = 'hidden';
                        this.$nextTick(() => {
                            const el = this.$refs && this.$refs.urlBox;
                            if (el) el.focus();
                            if (window.lucide) lucide.createIcons();
                        });
                    },
                    toggleTableCellImage() {
                        this.tableError = '';
                        this.tableColorOpen = false;
                        this.rememberFteCell();
                        if (!this.getActiveFteCell()) {
                            this.tableError = 'Clique numa celula antes de inserir a imagem.';
                            this.tableImgBar = false;
                            return;
                        }
                        this.tableImgBar = !this.tableImgBar;
                        this.cellImgUrl = '';
                        if (this.tableImgBar) {
                            this.$nextTick(() => {
                                const el = this.$refs && this.$refs.fteImgUrl;
                                if (el) el.focus();
                                if (window.lucide) lucide.createIcons();
                            });
                        }
                    },
                    submitTableCellImage() {
                        this.tableError = '';
                        const raw = String(this.cellImgUrl || '').trim();
                        if (!raw) {
                            this.tableError = 'Cole a URL da imagem.';
                            return;
                        }
                        if (!this.insertImgIntoFteCell(raw)) {
                            this.tableError = 'URL invalida. Use https:// com .jpg / .png / .gif / .webp.';
                            return;
                        }
                        this.tableImgBar = false;
                        this.cellImgUrl = '';
                    },
                    closeImageModal() {
                        this.imgModal = false;
                        this.imgTarget = null;
                        if (!this.tableModal) document.body.style.overflow = '';
                    },
                    submitImageUrls() {
                        const rawLines = String(this.urlLines || '').split(/[\n\r]+/).map((s) => s.trim()).filter(Boolean);
                        if (!rawLines.length) { this.error = 'Cole pelo menos uma URL (uma por linha).'; return; }
                        if (rawLines.length > 10) { this.error = 'Maximo de 10 URLs por vez.'; return; }
                        const safe = [];
                        let bad = 0;
                        for (const raw of rawLines) {
                            const u = window.forumSafeImageUrl(raw);
                            if (u && !safe.includes(u)) safe.push(u);
                            else if (!u) bad++;
                        }
                        if (!safe.length) {
                            this.error = 'Nenhuma URL valida. Use https:// com .jpg / .png / .gif / .webp.';
                            return;
                        }
                        safe.slice(0, 10).forEach((u) => this.insertImage(u));
                        this.closeImageModal();
                        this.error = bad > 0
                            ? (safe.length + ' imagem(ns) inserida(s). ' + bad + ' ignorada(s).')
                            : '';
                    },

                    /* ---- editor de tabela (MODAL) — Trix nao deixa digitar em attachment ---- */
                    tableEditMode: false,
                    _pendingEditWrap: null,
                    _pendingNewTid: null,
                    _editTableId: null,

                    normalizeWidths(widths) {
                        const n = widths.length;
                        if (!n) return [];
                        let nums = widths.map((w) => Math.max(1, parseInt(w, 10) || 1));
                        let sum = nums.reduce((a, b) => a + b, 0);
                        if (sum === 100) return nums;
                        nums = nums.map((w) => Math.max(1, Math.round(w * 100 / sum)));
                        sum = nums.reduce((a, b) => a + b, 0);
                        nums[nums.length - 1] = Math.max(1, nums[nums.length - 1] + (100 - sum));
                        return nums;
                    },
                    harvestCellsFromDom() {
                        const root = this.$refs && this.$refs.fteCanvas;
                        if (!root) return;
                        root.querySelectorAll('.fte-cell').forEach((el) => {
                            const ri = parseInt(el.getAttribute('data-ri'), 10);
                            const ci = parseInt(el.getAttribute('data-ci'), 10);
                            if (Number.isNaN(ri) || Number.isNaN(ci)) return;
                            if (!this.tableCells[ri]) this.tableCells[ri] = [];
                            this.tableCells[ri][ci] = el.innerHTML;
                        });
                    },
                    rememberFteCell() {
                        const sel = window.getSelection();
                        if (sel && sel.rangeCount > 0) {
                            const node = sel.anchorNode;
                            const el = node && (node.nodeType === 1 ? node : node.parentElement);
                            const fte = el && el.closest && el.closest('.fte-cell');
                            if (fte) {
                                this.activeFteCell = fte;
                                this.activeFteRi = parseInt(fte.getAttribute('data-ri'), 10);
                                this.activeFteCi = parseInt(fte.getAttribute('data-ci'), 10);
                                try {
                                    this.savedDomRange = sel.isCollapsed ? null : sel.getRangeAt(0).cloneRange();
                                } catch (e) { this.savedDomRange = null; }
                                this.savedMode = 'fte';
                                return;
                            }
                        }
                        if (this.activeFteRi != null && this.activeFteCi != null) {
                            const root = this.$refs && this.$refs.fteCanvas;
                            const el = root && root.querySelector(
                                '.fte-cell[data-ri="' + this.activeFteRi + '"][data-ci="' + this.activeFteCi + '"]'
                            );
                            if (el) this.activeFteCell = el;
                        }
                    },
                    getActiveFteCell() {
                        if (this.activeFteCell && document.contains(this.activeFteCell)) return this.activeFteCell;
                        if (this.activeFteRi == null || this.activeFteCi == null) return null;
                        const root = this.$refs && this.$refs.fteCanvas;
                        if (!root) return null;
                        const el = root.querySelector(
                            '.fte-cell[data-ri="' + this.activeFteRi + '"][data-ci="' + this.activeFteCi + '"]'
                        );
                        if (el) this.activeFteCell = el;
                        return el;
                    },
                    onTableCellFocus(e, ri, ci) {
                        this.activeFteCell = e.target;
                        this.activeFteRi = ri;
                        this.activeFteCi = ci;
                        this.savedMode = 'fte';
                        this.tableError = '';
                    },
                    onTableCellBlur(e, ri, ci) {
                        if (!this.tableCells[ri]) return;
                        const rows = this.tableCells.map((r) => r.slice());
                        rows[ri][ci] = e.target.innerHTML;
                        this.tableCells = rows;
                        this.activeFteRi = ri;
                        this.activeFteCi = ci;
                    },
                    openTableModal() {
                        // Nova tabela — zera so quando e NOVA
                        this.colorOpen = false;
                        this.imgModal = false;
                        this.tableColorOpen = false;
                        this.tableImgBar = false;
                        this.tableError = '';
                        this.error = '';
                        this.tableEditMode = false;
                        this.tableEditAttachment = null;
                        this._pendingEditWrap = null;
                        this._editTableId = 'ft' + Date.now();
                        this.tableRows = 3;
                        this.tableCols = 3;
                        this.tableHeader = true;
                        this.tableColWidths = [20, 50, 30];
                        this.tableCells = this.emptyGrid(3, 3);
                        this.bumpGrid();
                        this.tableModal = true;
                        document.body.style.overflow = 'hidden';
                        this.$nextTick(() => { if (window.lucide) lucide.createIcons(); });
                    },
                    openTableModalForEdit(att, wrap) {
                        // Edicao — NAO zera cells (ja vieram do parse)
                        this.colorOpen = false;
                        this.imgModal = false;
                        this.tableColorOpen = false;
                        this.tableImgBar = false;
                        this.tableError = '';
                        this.error = '';
                        this.tableEditMode = true;
                        // NAO guardar Attachment no estado Alpine (Proxy quebra o Trix)
                        this.tableEditAttachment = true;
                        this._pendingEditWrap = wrap || null;
                        if (wrap && att) {
                            const raw = this.unwrapAttachment(att) || att;
                            wrap._forumAttachment = raw;
                            const tid = wrap.getAttribute('data-forum-tid') || this._editTableId;
                            if (tid) this.storeAtt(tid, raw);
                        }
                        this.bumpGrid();
                        this.tableModal = true;
                        document.body.style.overflow = 'hidden';
                        this.$nextTick(() => { if (window.lucide) lucide.createIcons(); });
                    },
                    closeTableModal() {
                        this.tableModal = false;
                        this.tableEditMode = false;
                        this.tableEditAttachment = null;
                        this._pendingEditWrap = null;
                        this.activeFteCell = null;
                        this.tableImgBar = false;
                        this.tableColorOpen = false;
                        document.body.style.overflow = '';
                    },
                    /** Solta o Trix quando o usuario clica em titulo/outro input (bug de contenteditable + attachment). */
                    releaseEditorFocus(e) {
                        if (this.tableModal || this.imgModal) return;
                        const ed = this.editor();
                        if (!ed) return;
                        const t = e && e.target;
                        if (!t || !t.closest) return;
                        if (ed.contains(t) || t.closest('trix-toolbar, .forum-img-modal')) return;
                        // So age em campos que precisam receber foco (titulo, select, etc.)
                        const field = t.closest('input, textarea, select, [contenteditable="true"]');
                        if (!field || ed.contains(field)) return;
                        try {
                            const ae = document.activeElement;
                            if (ae && (ae === ed || ed.contains(ae))) ae.blur();
                            if (typeof ed.blur === 'function') ed.blur();
                        } catch (err) {}
                    },
                    addTableRow() {
                        this.harvestCellsFromDom();
                        if (this.tableRows >= 20) return;
                        const row = [];
                        for (let c = 0; c < this.tableCols; c++) row.push('');
                        this.tableCells = this.tableCells.concat([row]);
                        this.tableRows = this.tableCells.length;
                        this.bumpGrid();
                    },
                    removeTableRow() {
                        this.harvestCellsFromDom();
                        if (this.tableRows <= 1) return;
                        this.tableCells = this.tableCells.slice(0, -1);
                        this.tableRows = this.tableCells.length;
                        this.bumpGrid();
                    },
                    addTableCol() {
                        this.harvestCellsFromDom();
                        if (this.tableCols >= 8) return;
                        const cols = this.tableCols + 1;
                        this.tableCells = this.tableCells.map((row) => row.concat(['']));
                        const widths = this.tableColWidths.slice();
                        const give = Math.max(1, Math.floor(100 / cols));
                        let sum = 0;
                        for (let i = 0; i < widths.length; i++) {
                            widths[i] = Math.max(1, widths[i] - Math.floor(give / Math.max(1, widths.length)));
                            sum += widths[i];
                        }
                        widths.push(Math.max(1, 100 - sum));
                        this.tableColWidths = this.normalizeWidths(widths);
                        this.tableCols = cols;
                        this.bumpGrid();
                    },
                    removeTableCol() {
                        this.harvestCellsFromDom();
                        if (this.tableCols <= 1) return;
                        this.tableCells = this.tableCells.map((row) => row.slice(0, -1));
                        this.tableColWidths = this.normalizeWidths(this.tableColWidths.slice(0, -1));
                        this.tableCols = this.tableCells[0].length;
                        this.bumpGrid();
                    },
                    startColResize(e, colIndex) {
                        if (colIndex >= this.tableCols - 1) return;
                        const canvas = this.$refs.fteCanvas;
                        const totalPx = canvas ? canvas.clientWidth : 600;
                        this._resize = {
                            col: colIndex,
                            startX: e.clientX,
                            left: this.tableColWidths[colIndex],
                            right: this.tableColWidths[colIndex + 1],
                            totalPx: totalPx || 600,
                        };
                        const move = (ev) => {
                            if (!this._resize) return;
                            const dx = ev.clientX - this._resize.startX;
                            const dPct = (dx / this._resize.totalPx) * 100;
                            let left = this._resize.left + dPct;
                            let right = this._resize.right - dPct;
                            if (left < 5) { right -= (5 - left); left = 5; }
                            if (right < 5) { left -= (5 - right); right = 5; }
                            left = Math.round(Math.max(5, Math.min(90, left)));
                            const pair = this._resize.left + this._resize.right;
                            right = pair - left;
                            const next = this.tableColWidths.slice();
                            next[this._resize.col] = left;
                            next[this._resize.col + 1] = right;
                            this.tableColWidths = next;
                        };
                        const up = () => {
                            this._resize = null;
                            window.removeEventListener('mousemove', move);
                            window.removeEventListener('mouseup', up);
                        };
                        window.addEventListener('mousemove', move);
                        window.addEventListener('mouseup', up);
                    },
                    buildTableHtml() {
                        this.harvestCellsFromDom();
                        const rows = this.tableCells || [];
                        const cols = this.tableCols;
                        const header = !!this.tableHeader;
                        const widths = this.normalizeWidths((this.tableColWidths || []).slice(0, cols));
                        this.tableColWidths = widths;
                        if (!this._editTableId) this._editTableId = 'ft' + Date.now();

                        let html = '<div class="forum-table-wrap" data-forum-tid="' + this._editTableId + '" style="width:100%"><table class="forum-table" style="width:100%;table-layout:fixed;max-width:100%">';
                        html += '<colgroup>';
                        widths.forEach((pct) => { html += '<col style="width:' + pct + '%">'; });
                        html += '</colgroup>';

                        rows.forEach((row, ri) => {
                            if (header && ri === 0) html += '<thead>';
                            if ((header && ri === 1) || (!header && ri === 0)) html += '<tbody>';
                            html += '<tr>';
                            for (let ci = 0; ci < cols; ci++) {
                                const raw = (row && row[ci]) || '';
                                const tag = (header && ri === 0) ? 'th' : 'td';
                                const pct = widths[ci];
                                const inner = String(raw).trim() !== '' ? raw : '&nbsp;';
                                html += '<' + tag + ' style="width:' + pct + '%">' + inner + '</' + tag + '>';
                            }
                            html += '</tr>';
                            if (header && ri === 0) html += '</thead>';
                        });
                        html += '</tbody></table></div>';
                        return html;
                    },
                    parseTableFromHtml(html) {
                        const tmp = document.createElement('div');
                        tmp.innerHTML = html;
                        const table = tmp.querySelector('table');
                        if (!table) return false;
                        const widths = [];
                        table.querySelectorAll('colgroup col').forEach((col) => {
                            const m = String(col.getAttribute('style') || '').match(/width\s*:\s*(\d+)%/i);
                            widths.push(m ? parseInt(m[1], 10) : 0);
                        });
                        const rows = [];
                        let header = false;
                        table.querySelectorAll('tr').forEach((tr, ri) => {
                            const cells = [];
                            tr.querySelectorAll('th,td').forEach((td, ci) => {
                                if (ri === 0 && td.tagName === 'TH') header = true;
                                cells.push(td.innerHTML);
                                if (ri === 0 && !widths[ci]) {
                                    const m = String(td.getAttribute('style') || '').match(/width\s*:\s*(\d+)%/i);
                                    widths[ci] = m ? parseInt(m[1], 10) : 0;
                                }
                            });
                            rows.push(cells);
                        });
                        if (!rows.length) return false;
                        const cols = rows[0].length;
                        this.tableRows = rows.length;
                        this.tableCols = cols;
                        this.tableHeader = header;
                        this.tableCells = rows;
                        let w = widths.slice(0, cols);
                        while (w.length < cols) w.push(0);
                        if (w.every((x) => !x)) w = this.evenWidths(cols);
                        this.tableColWidths = this.normalizeWidths(w);
                        return true;
                    },
                    alpineRaw(value) {
                        if (value == null) return value;
                        try {
                            if (window.Alpine && typeof Alpine.raw === 'function') {
                                return Alpine.raw(value);
                            }
                        } catch (e) {}
                        return value;
                    },
                    storeAtt(tid, att) {
                        if (!tid || !att) return;
                        const raw = this.unwrapAttachment(att);
                        window.__forumTableAtts[tid] = raw || att;
                    },
                    getStoredAtt(tid) {
                        if (!tid) return null;
                        return window.__forumTableAtts[tid] || null;
                    },
                    unwrapAttachment(att) {
                        if (!att) return null;
                        att = this.alpineRaw(att);
                        // ManagedAttachment guarda o Attachment real em .attachment
                        if (att && att.attachment) {
                            return this.alpineRaw(att.attachment) || att.attachment;
                        }
                        return att;
                    },
                    liveTableAttachment(ed, att) {
                        const raw = this.unwrapAttachment(att);
                        if (!raw || !ed || !ed.editor) return raw;
                        try {
                            const list = ed.editor.getDocument().getAttachments() || [];
                            for (let i = 0; i < list.length; i++) {
                                if (list[i] && list[i].id === raw.id) return list[i];
                            }
                        } catch (e) {}
                        return raw;
                    },
                    replaceTableAttachment(ed, att, html, tid) {
                        const live = this.liveTableAttachment(ed, att);
                        if (!live) return false;

                        let range = null;
                        try {
                            range = ed.editor.getDocument().getRangeOfAttachment(live);
                        } catch (e) { range = null; }

                        // Caminho confiavel: remove + reinsere na mesma posicao
                        if (range && typeof range[0] === 'number') {
                            const pos = range[0];
                            try {
                                ed.editor.setSelectedRange([pos, pos + 1]);
                                ed.editor.deleteInDirection('forward');
                            } catch (e) {
                                return false;
                            }
                            this._pendingNewTid = tid || null;
                            try {
                                ed.editor.setSelectedRange([pos, pos]);
                            } catch (e) {}
                            ed.editor.insertAttachment(new Trix.Attachment({
                                content: html,
                                contentType: 'application/vnd.mucrm.table+html'
                            }));
                            return true;
                        }

                        // Fallback: setAttributes no attachment vivo (sem Proxy do Alpine)
                        try {
                            live.setAttributes({ content: html });
                            try {
                                const comp = ed.editor.composition;
                                if (comp && comp.delegate && comp.delegate.compositionDidEditAttachment) {
                                    comp.delegate.compositionDidEditAttachment(live);
                                }
                            } catch (e) {}
                            if (tid) this.storeAtt(tid, live);
                            return true;
                        } catch (e) {
                            return false;
                        }
                    },
                    commitTable() {
                        const ed = this.editor();
                        if (!ed || !ed.editor || !window.Trix) return;
                        const html = this.buildTableHtml();
                        const tid = this._editTableId;

                        if (this.tableEditMode) {
                            let att = null;
                            if (this._pendingEditWrap) {
                                att = this.resolveTableAttachment(this._pendingEditWrap);
                            }
                            if (!att && tid) att = this.getStoredAtt(tid);
                            if (!att) {
                                this.tableError = 'Nao foi possivel vincular a tabela. Feche e tente Editar de novo.';
                                return;
                            }
                            const ok = this.replaceTableAttachment(ed, att, html, tid);
                            if (!ok) {
                                this.tableError = 'Falha ao atualizar a tabela no editor.';
                                return;
                            }
                            this.closeTableModal();
                            this.$nextTick(() => this.decorateTables(ed));
                            return;
                        }

                        this._pendingNewTid = tid;
                        ed.editor.insertAttachment(new Trix.Attachment({
                            content: html,
                            contentType: 'application/vnd.mucrm.table+html'
                        }));
                        this.closeTableModal();
                    },
                    decorateTables(ed) {
                        if (!ed || this._decorating) return;
                        this._decorating = true;
                        try {
                            ed.querySelectorAll('.forum-table-wrap').forEach((wrap) => {
                                // data-trix-mutable PRIMEIRO: faz o MutationObserver do Trix ignorar
                                // o que mexemos aqui dentro. Sem isso, cada decoracao dispara um
                                // reparse/render do Trix, que apaga o botao -> nosso observer decora
                                // de novo -> loop infinito. Cada render restaura a selecao no editor
                                // e rouba o foco do titulo/outros campos.
                                if (!wrap.hasAttribute('data-trix-mutable')) {
                                    wrap.setAttribute('data-trix-mutable', '');
                                }

                                const tid = wrap.getAttribute('data-forum-tid');
                                const stored = tid && this.getStoredAtt(tid);
                                if (stored) wrap._forumAttachment = stored;

                                // NUNCA contenteditable no Trix — so botao Editar
                                wrap.querySelectorAll('td, th').forEach((c) => {
                                    if (c.getAttribute('contenteditable') !== 'false') {
                                        c.setAttribute('contenteditable', 'false');
                                    }
                                });

                                if (!wrap.querySelector('.fte-edit-btn')) {
                                    // span (nao <button>) — button dentro de contenteditable prende o foco
                                    const btn = document.createElement('span');
                                    btn.className = 'fte-edit-btn';
                                    btn.setAttribute('role', 'button');
                                    btn.setAttribute('tabindex', '-1');
                                    btn.textContent = 'Editar tabela';
                                    wrap.appendChild(btn);
                                }
                            });
                        } finally {
                            this._decorating = false;
                        }
                    },
                    resolveTableAttachment(wrap) {
                        if (!wrap) return null;
                        if (wrap._forumAttachment) return this.unwrapAttachment(wrap._forumAttachment) || wrap._forumAttachment;
                        const tid = wrap.getAttribute('data-forum-tid');
                        const stored = tid && this.getStoredAtt(tid);
                        if (stored) {
                            wrap._forumAttachment = stored;
                            return stored;
                        }
                        const ed = this.editor();
                        if (!ed || !ed.editor) return null;
                        try {
                            const list = ed.editor.getDocument().getAttachments() || [];
                            for (let i = 0; i < list.length; i++) {
                                const a = list[i];
                                if (!a || a.getContentType() !== 'application/vnd.mucrm.table+html') continue;
                                const content = String(a.getAttribute('content') || a.getContent?.() || '');
                                if (tid && content.indexOf('data-forum-tid="' + tid + '"') !== -1) {
                                    this.storeAtt(tid, a);
                                    wrap._forumAttachment = a;
                                    return a;
                                }
                            }
                            const tables = [];
                            for (let i = 0; i < list.length; i++) {
                                const a = list[i];
                                if (a && a.getContentType() === 'application/vnd.mucrm.table+html') tables.push(a);
                            }
                            if (tables.length === 1) {
                                wrap._forumAttachment = tables[0];
                                if (tid) this.storeAtt(tid, tables[0]);
                                return tables[0];
                            }
                        } catch (e) {}
                        return null;
                    },
                    editTableFromWrap(wrap) {
                        const clone = wrap.cloneNode(true);
                        clone.querySelectorAll('.fte-edit-btn').forEach((b) => b.remove());
                        if (!this.parseTableFromHtml(clone.outerHTML)) {
                            this.error = 'Nao foi possivel ler a tabela.';
                            return;
                        }
                        const tid = wrap.getAttribute('data-forum-tid');
                        if (tid) this._editTableId = tid;
                        else this._editTableId = 'ft' + Date.now();
                        const att = this.resolveTableAttachment(wrap);
                        if (att && this._editTableId) this.storeAtt(this._editTableId, att);
                        // IMPORTANTE: openTableModalForEdit nao zera as cells
                        this.openTableModalForEdit(att, wrap);
                    },
                    bindTableAttachment(ed, att) {
                        att = this.unwrapAttachment(att) || att;
                        this.$nextTick(() => {
                            let wrap = null;
                            const pendingTid = this._pendingNewTid;
                            if (pendingTid) {
                                wrap = ed.querySelector('.forum-table-wrap[data-forum-tid="' + pendingTid + '"]');
                                if (wrap) this.storeAtt(pendingTid, att);
                                this._pendingNewTid = null;
                            }
                            if (!wrap) {
                                const unbound = [...ed.querySelectorAll('.forum-table-wrap')]
                                    .filter((w) => !w._forumAttachment);
                                wrap = unbound[unbound.length - 1] || null;
                            }
                            if (wrap) {
                                wrap._forumAttachment = att;
                                const tid = wrap.getAttribute('data-forum-tid');
                                if (tid) this.storeAtt(tid, att);
                            }
                            if (this._pendingEditWrap) {
                                this._pendingEditWrap._forumAttachment = att;
                            }
                            this.decorateTables(ed);
                        });
                    },
                    applyTableCellColor(hex) {
                        this.tableColorOpen = false;
                        this.tableError = '';
                        this.rememberFteCell();
                        const cell = this.getActiveFteCell();
                        if (!cell) {
                            this.tableError = 'Clique numa celula antes de aplicar a cor.';
                            return;
                        }
                        if (hex) {
                            this.activeFteCell = cell;
                            if (this.wrapSelectionWithColor(hex)) this.activeColor = hex;
                            else this.tableError = 'Nao foi possivel aplicar a cor.';
                        } else {
                            this.stripColors(cell);
                            this.syncFteCellToModel(cell);
                        }
                    },
                    toggleTableCellImage() {
                        this.tableError = '';
                        this.tableColorOpen = false;
                        this.rememberFteCell();
                        if (!this.getActiveFteCell()) {
                            this.tableError = 'Clique numa celula antes de inserir a imagem.';
                            this.tableImgBar = false;
                            return;
                        }
                        this.tableImgBar = !this.tableImgBar;
                        this.cellImgUrl = '';
                        if (this.tableImgBar) {
                            this.$nextTick(() => {
                                const el = this.$refs && this.$refs.fteImgUrl;
                                if (el) el.focus();
                                if (window.lucide) lucide.createIcons();
                            });
                        }
                    },
                    submitTableCellImage() {
                        this.tableError = '';
                        const raw = String(this.cellImgUrl || '').trim();
                        if (!raw) { this.tableError = 'Cole a URL da imagem.'; return; }
                        if (!this.insertImgIntoFteCell(raw)) {
                            this.tableError = 'URL invalida. Use https:// com .jpg / .png / .gif / .webp.';
                            return;
                        }
                        this.tableImgBar = false;
                        this.cellImgUrl = '';
                    },

                    init() {
                        const ed = this.editor();
                        this.tableCells = this.emptyGrid(this.tableRows, this.tableCols);
                        this.tableColWidths = this.normalizeWidths(this.tableColWidths);
                        if (!ed) return;

                        // Clique fora do Trix: solta contenteditable (tabela/attachment prende o foco)
                        this._releaseFocusHandler = (e) => this.releaseEditorFocus(e);
                        document.addEventListener('mousedown', this._releaseFocusHandler, true);

                        ed.addEventListener('click', (e) => {
                            const btn = e.target && e.target.closest && e.target.closest('.fte-edit-btn');
                            if (!btn || !ed.contains(btn)) return;
                            e.preventDefault();
                            e.stopPropagation();
                            const wrap = btn.closest('.forum-table-wrap');
                            if (wrap) this.editTableFromWrap(wrap);
                        });
                        ed.addEventListener('dblclick', (e) => {
                            const wrap = e.target && e.target.closest && e.target.closest('.forum-table-wrap');
                            if (!wrap || !ed.contains(wrap)) return;
                            if (e.target.closest('.fte-edit-btn')) return;
                            e.preventDefault();
                            e.stopPropagation();
                            this.editTableFromWrap(wrap);
                        });

                        ed.addEventListener('trix-file-accept', (e) => {
                            e.preventDefault();
                            this.error = 'Upload de arquivo desativado. Use Imagem.';
                        });
                        ed.addEventListener('trix-attachment-add', (event) => {
                            const att = event.attachment;
                            if (!att || att.getContentType() !== 'application/vnd.mucrm.table+html') return;
                            this.bindTableAttachment(ed, att);
                        });
                        ed.addEventListener('trix-initialize', () => {
                            this.$nextTick(() => this.decorateTables(ed));
                        });
                        ed.addEventListener('trix-selection-change', () => this.captureSelection());
                        ed.addEventListener('mouseup', () => this.captureSelection());
                        ed.addEventListener('keyup', () => this.captureSelection());
                        const mo = new MutationObserver((mutations) => {
                            let needed = false;
                            for (let i = 0; i < mutations.length; i++) {
                                const nodes = mutations[i].addedNodes;
                                for (let j = 0; j < nodes.length; j++) {
                                    const n = nodes[j];
                                    if (!n || n.nodeType !== 1) continue;
                                    if (
                                        (n.classList && n.classList.contains('forum-table-wrap'))
                                        || (n.querySelector && n.querySelector('.forum-table-wrap'))
                                    ) {
                                        needed = true;
                                        break;
                                    }
                                }
                                if (needed) break;
                            }
                            if (!needed) return;
                            clearTimeout(this._decoTimer);
                            this._decoTimer = setTimeout(() => this.decorateTables(ed), 50);
                        });
                        mo.observe(ed, { childList: true, subtree: true });
                    }

                };
            };
            <?php endif; ?>

            document.addEventListener('DOMContentLoaded', () => {
                if (window.lucide) {
                    lucide.createIcons({
                        attrs: { 'stroke-width': 2.5, 'stroke-linecap': 'round', 'stroke-linejoin': 'round' },
                    });
                }
            });
        })();
    </script>
</body>
</html>
