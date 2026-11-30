
<section
    x-data="{ tab: 'open' }"
    class="min-w-0 border border-[#4A1418] bg-[#1A0709] p-3 text-[#E2CFC8] sm:p-4">

    <div class="border border-[#4A1418] bg-[#22090C] px-4 py-3">

        <?= view('_components.web.title', ['title' => 'Suporte']) ?>

        <p class="mt-2 text-xs leading-5 text-[#A8877F]">
            Acompanhe seus chamados e converse com nossa equipe de suporte.
        </p>

    </div>

    <div class="mt-3 space-y-3">

        <?= view('_components.web.alert-message') ?>

        <div class="flex flex-col gap-4 border border-[#4A1418] bg-[#1A0709] p-4 sm:flex-row sm:items-center sm:justify-between">

            <div class="min-w-0">

                <h2 class="text-sm font-bold text-[#F3E3DC]">
                    Meus Chamados
                </h2>

                <p class="mt-2 max-w-lg text-xs leading-5 text-[#A8877F]">
                    Consulte seus atendimentos ou abra um novo chamado para solicitar ajuda.
                </p>

            </div>

            <a
                href="<?= e(to('user.tickets.create')) ?>"
                class="inline-flex min-h-11 shrink-0 items-center justify-center bg-[#B0202C] px-5 py-2.5 text-xs font-bold uppercase text-[#FFF1EC] transition-colors hover:bg-[#D4303C]">

                Abrir Chamado

            </a>

        </div>

        <div class="min-w-0 border border-[#4A1418] bg-[#1A0709]">

            <div class="grid grid-cols-3 gap-1 border-b border-[#4A1418] bg-[#22090C] p-2">

                <button
                    type="button"
                    @click="tab = 'open'"
                    :aria-selected="tab === 'open'"
                    :class="tab === 'open'
                        ? 'border-[#FF4B57] bg-[#3A0F14] text-[#FF4B57]'
                        : 'border-[#3E1115] bg-[#260A0E] text-[#A8877F] hover:border-[#FF4B57] hover:bg-[#1A0709] hover:text-[#F3E3DC]'"
                    class="flex min-h-11 min-w-0 cursor-pointer flex-col items-center justify-center gap-1.5 border px-2 py-2.5 text-xs font-semibold transition-colors sm:flex-row sm:gap-3">

                    <span class="min-w-0 text-center">
                        Abertos
                    </span>

                    <span
                        :class="tab === 'open'
                            ? 'border-[#FF4B57] bg-[#B0202C] text-[#FFF1EC]'
                            : 'border-[#4A1418] bg-[#22090C] text-[#A8877F]'"
                        class="inline-flex min-w-7 shrink-0 items-center justify-center border px-2 py-1 text-xs font-bold tabular-nums">

                        <?= e(count($tickets_open)) ?>

                    </span>

                </button>

                <button
                    type="button"
                    @click="tab = 'answered'"
                    :aria-selected="tab === 'answered'"
                    :class="tab === 'answered'
                        ? 'border-[#FF4B57] bg-[#3A0F14] text-[#FF4B57]'
                        : 'border-[#3E1115] bg-[#260A0E] text-[#A8877F] hover:border-[#FF4B57] hover:bg-[#1A0709] hover:text-[#F3E3DC]'"
                    class="flex min-h-11 min-w-0 cursor-pointer flex-col items-center justify-center gap-1.5 border px-1 py-2.5 text-xs font-semibold transition-colors sm:flex-row sm:gap-3 sm:px-2">

                    <span class="min-w-0 text-center">
                        Respondidos
                    </span>

                    <span
                        :class="tab === 'answered'
                            ? 'border-[#FF4B57] bg-[#B0202C] text-[#FFF1EC]'
                            : 'border-[#4A1418] bg-[#22090C] text-[#A8877F]'"
                        class="inline-flex min-w-7 shrink-0 items-center justify-center border px-2 py-1 text-xs font-bold tabular-nums">

                        <?= e(count($tickets_answered)) ?>

                    </span>

                </button>

                <button
                    type="button"
                    @click="tab = 'closed'"
                    :aria-selected="tab === 'closed'"
                    :class="tab === 'closed'
                        ? 'border-[#FF4B57] bg-[#3A0F14] text-[#FF4B57]'
                        : 'border-[#3E1115] bg-[#260A0E] text-[#A8877F] hover:border-[#FF4B57] hover:bg-[#1A0709] hover:text-[#F3E3DC]'"
                    class="flex min-h-11 min-w-0 cursor-pointer flex-col items-center justify-center gap-1.5 border px-2 py-2.5 text-xs font-semibold transition-colors sm:flex-row sm:gap-3">

                    <span class="min-w-0 text-center">
                        Fechados
                    </span>

                    <span
                        :class="tab === 'closed'
                            ? 'border-[#FF4B57] bg-[#B0202C] text-[#FFF1EC]'
                            : 'border-[#4A1418] bg-[#22090C] text-[#A8877F]'"
                        class="inline-flex min-w-7 shrink-0 items-center justify-center border px-2 py-1 text-xs font-bold tabular-nums">

                        <?= e(count($tickets_closed)) ?>

                    </span>

                </button>

            </div>

            <div class="min-w-0 p-3 sm:p-4">

                <div
                    x-show="tab === 'open'"
                    class="space-y-2">

                    <?php if (count($tickets_open ?? []) > 0): ?>

                        <?php foreach ($tickets_open as $ticket): ?>

                            <?= view('_components.web.ticket-row', [
                                'ticket' => $ticket,
                                'badge_color' => 'text-[#4CD07A] bg-[#40B759]/10 border-[#40B759]/30'
                            ]) ?>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="border border-[#3E1115] bg-[#260A0E] px-5 py-12 text-center">

                            <h3 class="text-sm font-bold text-[#F3E3DC]">
                                Nenhum chamado aberto
                            </h3>

                            <p class="mx-auto mt-3 max-w-md text-xs leading-6 text-[#A8877F]">
                                Você não possui chamados aguardando atendimento no momento.
                            </p>

                        </div>

                    <?php endif; ?>

                </div>

                <div
                    x-show="tab === 'answered'"
                    x-cloak
                    class="space-y-2">

                    <?php if (count($tickets_answered ?? []) > 0): ?>

                        <?php foreach ($tickets_answered as $ticket): ?>

                            <?= view('_components.web.ticket-row', [
                                'ticket' => $ticket,
                                'badge_color' => 'text-amber-400 bg-amber-400/10 border-amber-400/30'
                            ]) ?>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="border border-[#3E1115] bg-[#260A0E] px-5 py-12 text-center">

                            <h3 class="text-sm font-bold text-[#F3E3DC]">
                                Nenhum chamado respondido
                            </h3>

                            <p class="mx-auto mt-3 max-w-md text-xs leading-6 text-[#A8877F]">
                                Ainda não existem chamados com respostas da equipe de suporte.
                            </p>

                        </div>

                    <?php endif; ?>

                </div>

                <div
                    x-show="tab === 'closed'"
                    x-cloak
                    class="space-y-2">

                    <?php if (count($tickets_closed ?? []) > 0): ?>

                        <?php foreach ($tickets_closed as $ticket): ?>

                            <?= view('_components.web.ticket-row', [
                                'ticket' => $ticket,
                                'badge_color' => 'text-[#A8877F] bg-[#1A0709] border-[#4A1418]'
                            ]) ?>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="border border-[#3E1115] bg-[#260A0E] px-5 py-12 text-center">

                            <h3 class="text-sm font-bold text-[#F3E3DC]">
                                Nenhum chamado fechado
                            </h3>

                            <p class="mx-auto mt-3 max-w-md text-xs leading-6 text-[#A8877F]">
                                O histórico de chamados finalizados aparecerá aqui.
                            </p>

                        </div>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>

</section>
