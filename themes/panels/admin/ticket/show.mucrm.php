<div class="bg-[#0A0A0A] text-[#A1A1A1] rounded-lg border border-[#222222] shadow-sm" x-data="{ showImage: false }">
    <?= view('_components.web.title', ['title' => $ticket->subject]) ?>

    <div class="px-4 py-6 space-y-4">
        <?= view('panels.admin._components.alert-message') ?>

        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 bg-[#111111] p-4 border border-[#222222]  rounded">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs uppercase tracking-wider font-semibold px-2 py-0.5 rounded border border-[#222222] bg-[#111111] text-[#A1A1A1]">
                    <?= e((['financial' => 'Financeiro & Compras', 'technical' => 'Problemas Técnicos & Erros', 'bugs' => 'Reportar Bugs', 'complaints' => 'Denúncias & Revisão de Ban'][$ticket->department] ?? $ticket->department)) ?>
                </span>

                <?php if ($ticket->status === 'open'): ?>
                <span class="text-xs uppercase tracking-wider font-semibold px-2 py-0.5 rounded border border-emerald-900/50 bg-emerald-950/30 text-emerald-400">
                    Aberto
                </span>
                <?php elseif ($ticket->status === 'answered'): ?>
                <span class="text-xs uppercase tracking-wider font-semibold px-2 py-0.5 rounded border border-amber-900/50 bg-amber-950/30 text-amber-400">
                    Respondido
                </span>
                <?php else: ?>
                <span class="text-xs uppercase tracking-wider font-semibold px-2 py-0.5 rounded border border-[#222222] bg-[#111111] text-[#737373]">
                    Fechado
                </span>
                <?php endif; ?>
            </div>

            <?php if ($ticket->status !== 'closed'): ?>
            <form action="<?= e(to('admin.tickets.close', ['ticket' => $ticket->id])) ?>" method="POST" class="m-0 flex items-center gap-3 bg-[#0A0A0A] border border-[#222222]/60 px-3 py-1.5  rounded shadow-sm w-full lg:w-auto justify-between lg:justify-start">
                <?= csrf() ?>
                <?= method('PUT') ?>
                <span class="text-xs text-[#A1A1A1] font-medium">
                    Deseja finalizar este ticket?
                </span>
                <button type="submit" class="relative inline-flex h-5 w-9 shrink-0 items-center rounded-full transition-colors focus:outline-none bg-[#333333]">
                    <span class="inline-block h-3 w-3 transform rounded-full bg-[#0A0A0A] transition-transform translate-x-1"></span>
                </button>
            </form>
            <?php else: ?>
            <div class="flex items-center gap-2 bg-[#171717] border border-[#222222]/60 px-3 py-1.5  rounded shadow-sm w-full lg:w-auto">
                <i data-lucide="lock" class="w-3.5 h-3.5 text-[#737373] shrink-0"></i>
                <span class="text-[11px] text-[#A1A1A1] font-medium leading-tight">
                    Este ticket foi encerrado. O envio de uma nova resposta reabrirá o chamado automaticamente.
                </span>
            </div>
            <?php endif; ?>

            <a href="<?= e(to('admin.tickets.index')) ?>"
                class="w-full lg:w-auto px-4 py-2 flex items-center justify-center gap-2 rounded border border-[#222222] bg-[#0A0A0A] hover:bg-[#171717] text-sm font-medium text-[#A1A1A1] shadow-sm transition-all duration-200">
                <i data-lucide="arrow-left" class="w-4 h-4 text-[#A1A1A1]"></i>
                Voltar
            </a>
        </div>

        <?php if ($ticket->image): ?>
        <button @click="showImage = !showImage" class="px-4 py-2 flex items-center justify-center gap-2 rounded border border-zinc-800 bg-zinc-900 hover:bg-zinc-800 text-sm font-medium text-zinc-300 transition-all duration-200">
            <i x-show="!showImage" data-lucide="eye" class="w-4 h-4"></i>
            <i x-show="showImage" data-lucide="x" class="w-4 h-4"></i>
            <span x-text="showImage ? 'Ocultar Anexo' : 'Visualizar Anexo'"></span>
        </button>
        <div x-show="showImage" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" 
            x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="flex justify-center items-center">
            <img x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" 
                x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-300" 
                x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" 
                src="<?= e(src('platform/tickets/' . $ticket->image)) ?>" alt="Anexo do Chamado" 
                class="w-full h-auto aspect-video max-w-5xl rounded-lg">
        </div>
        <?php endif; ?>

        <div x-data x-init="$nextTick(() => { $el.scrollTop = $el.scrollHeight })"
            class="space-y-4 max-h-[500px] overflow-y-auto pr-2 custom-scrollbar scroll-smooth">
            <?php foreach ($messages as $msg): ?>
            <?php if ($msg->sender_type === 'player'): ?>
            <div class="flex flex-col items-start space-y-1 max-w-[85%] mr-auto">
                <div class="bg-[#111111] border border-[#222222] p-4 rounded-lg rounded-tl-sm text-[#FAFAFA] text-sm shadow-sm w-full">
                    <?= nl2br($msg->message) ?>
                </div>
                <span class="text-[10px] text-[#737373] px-1">
                    Jogador (<?= e($msg->sender_id) ?>) • <?= e($msg->created_at->format('d/m/Y H:i')) ?>
                </span>
            </div>
            <?php else: ?>
            <div class="flex flex-col items-end space-y-1 max-w-[85%] ml-auto">
                <div class="bg-zinc-800 border border-zinc-900 p-4 rounded-lg rounded-tr-sm text-zinc-100 text-sm shadow-md w-full">
                    <?= nl2br($msg->message) ?>
                </div>
                <span class="text-[10px] text-amber-400 font-semibold px-1 flex items-center gap-1">
                    <i data-lucide="shield-check" class="size-3"></i>
                    Staff • <?= e($msg->created_at->format('d/m/Y H:i')) ?>
                </span>
            </div>
            <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <div class="pt-4 border-t border-[#222222]">
            <form action="<?= e(to('admin.tickets.reply', ['ticket' => $ticket->id])) ?>" method="POST">
                <?= csrf() ?>
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-[#A1A1A1]">
                        Sua Resposta
                    </label>
                    <textarea name="message" rows="4" required
                        placeholder="Digite sua resposta ou informações adicionais aqui..."
                        class="w-full px-4 py-3 bg-[#0A0A0A] border border-[#222222]  rounded text-[#FAFAFA] placeholder-zinc-400 focus:outline-none focus:border-[#3B82F6] focus:ring-1 focus:ring-zinc-400 resize-none text-sm shadow-sm transition-all duration-200"></textarea>
                </div>

                <div class="flex justify-end pt-3">
                    <button type="submit"
                        class="px-5 py-2.5 flex items-center gap-2  rounded bg-zinc-900 border border-zinc-800 hover:bg-zinc-800 text-white text-sm font-medium shadow-sm transition-all duration-200 hover:-translate-y-0.5">
                        <i data-lucide="send" class="w-4 h-4 text-emerald-400"></i>
                        Enviar Resposta
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>