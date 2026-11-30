
<div class="my-4 border border-[#4A1418] bg-[#1A0709] p-3 sm:p-4">

    <div class="mb-4 flex flex-wrap items-start justify-between gap-3 border-b border-[#4A1418] pb-3">

        <div class="min-w-0">

            <h3 class="text-xs font-bold uppercase tracking-wide text-[#FF4B57]">
                Socket System
            </h3>

            <p class="mt-2 text-xs leading-5 text-[#A8877F]">
                Personalize os sockets disponíveis para este equipamento.
            </p>

        </div>

        <span class="shrink-0 border border-[#6B2228] bg-[#3A0F14] px-3 py-1.5 text-xs font-semibold text-[#FF4B57]">
            Máximo: <?= e((int) $itemOptions['max_sockets']) ?>
        </span>

    </div>

    <?php if (!$category->repeat_socket): ?>

        <div class="mb-4 border border-[#6B2228] bg-[#3A0F14] px-3 py-2.5">

            <p class="text-xs font-medium leading-5 text-[#FF4B57]">
                Não é possível repetir sockets neste equipamento.
            </p>

        </div>

    <?php endif; ?>

    <div class="grid grid-cols-1 gap-2">

        <?php for ($i = 0; $i < (int) $itemOptions['max_sockets']; $i++): ?>

            <div class="group flex min-w-0 items-center gap-3 border border-[#4A1418] bg-[#260A0E] p-2 transition-colors hover:border-[#FF4B57] focus-within:border-[#FF4B57]">

                <div class="flex size-10 shrink-0 items-center justify-center border border-[#6B2228] bg-[#3A0F14]">

                    <span class="text-xs font-bold tabular-nums text-[#FF4B57]">
                        <?= e($i + 1) ?>
                    </span>

                </div>

                <div class="min-w-0 flex-1">

                    <label for="socket-<?= e($i) ?>"
                        class="mb-1.5 block text-xs font-semibold text-[#A8877F]">
                        Socket <?= e($i + 1) ?>
                    </label>

                    <select
                        id="socket-<?= e($i) ?>"
                        name="sockets[]"
                        @change="changeSocket(<?= e($i) ?>, $event)"
                        class="h-10 w-full min-w-0 cursor-pointer border border-[#5A1A1F] bg-[#22090C] px-3 text-xs font-medium text-[#E2CFC8] outline-none transition-colors hover:border-[#6B2228] focus:border-[#FF4B57]">

                        <option value="255" class="bg-[#22090C] text-[#A8877F]">
                            Slot vazio
                        </option>

                        <?php foreach ($itemOptions['socket_seeds'] as $element => $seeds): ?>

                            <optgroup
                                label="<?= e($element) ?>"
                                class="bg-[#1A0709] text-[#FF4B57]">

                                <?php foreach ($seeds as $id => $desc): ?>

                                    <option
                                        value="<?= e($id) ?>"
                                        class="bg-[#1A0709] text-[#E2CFC8]">

                                        <?= e($desc) ?>

                                    </option>

                                <?php endforeach; ?>

                            </optgroup>

                        <?php endforeach; ?>

                    </select>

                </div>

            </div>

        <?php endfor; ?>

    </div>

</div>
