
<a href="<?= e(to('user.tickets.show', ['ticket' => $ticket->id])) ?>"
    class="group flex min-w-0 flex-col gap-4 border border-[#4A1418] bg-[#1F080B] p-4 transition-colors duration-200 hover:border-[#FF4B57] hover:bg-[#202020] sm:flex-row sm:items-center sm:justify-between">

    <div class="min-w-0 flex-1">

        <div class="mb-3 flex flex-wrap items-center gap-2">

            <span class="inline-flex max-w-full items-center border border-[#4A1418] bg-[#1A0709] px-2.5 py-1 text-xs font-semibold text-[#FF4B57]">

                <?= e(([
                    'financial' => 'Financeiro & Compras',
                    'technical' => 'Problemas Técnicos & Erros',
                    'bugs' => 'Reportar Bugs',
                    'complaints' => 'Denúncias & Revisão de Ban'
                ][$ticket->department] ?? $ticket->department)) ?>

            </span>

        </div>

        <h4 class="truncate text-sm font-semibold text-[#F3E3DC] transition-colors group-hover:text-[#FF4B57]"
            title="<?= e($ticket->subject) ?>">
            <?= e($ticket->subject) ?>
        </h4>

        <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-2">

            <time datetime="<?= e($ticket->updated_at->format('c')) ?>"
                class="text-xs text-[#A8877F]">
                Atualizado em <?= e($ticket->updated_at->format('d/m/Y H:i')) ?>
            </time>

            <span class="text-xs font-medium text-[#E2CFC8]">
                <?= e($ticket->messages_count) ?>
                <?= (int) $ticket->messages_count === 1 ? 'mensagem' : 'mensagens' ?>
            </span>

        </div>

    </div>

    <span class="flex shrink-0 items-center justify-between gap-3 border-t border-[#4A1418] pt-3 text-xs font-bold uppercase text-[#FF4B57] transition-colors group-hover:text-[#FF4B57] sm:border-l sm:border-t-0 sm:py-2 sm:pl-4">

        Ver chamado

        <span aria-hidden="true" class="transition-transform duration-200 group-hover:translate-x-1">
            →
        </span>

    </span>

</a>
