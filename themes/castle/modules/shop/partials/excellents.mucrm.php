
<?php
$excellent_labels = $itemOptions['excellent'] ?? [];
?>

<?php if ($subCategory->luck || $subCategory->skill): ?>

    <div class="my-4 border border-[#4A1418] bg-[#1A0709] p-3 sm:p-4">

        <div class="mb-4 border-b border-[#4A1418] pb-3">

            <h3 class="text-xs font-bold uppercase tracking-wide text-[#FF4B57]">
                Opções adicionais
            </h3>

            <p class="mt-2 text-xs leading-5 text-[#A8877F]">
                Personalize seu item com os atributos disponíveis.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">

            <?php if ($subCategory->luck): ?>

                <div class="group flex min-h-12 items-center gap-3 border border-[#4A1418] bg-[#260A0E] px-3 py-3 transition-colors hover:border-[#FF4B57] hover:bg-[#1A0709] focus-within:border-[#FF4B57]">

                    <input
                        id="luck"
                        type="checkbox"
                        name="luck"
                        value="1"
                        @change="toggleLuck($event)"
                        class="peer size-4 shrink-0 cursor-pointer rounded-none border border-[#6B2228] bg-[#22090C] accent-[#FF4B57] focus:ring-2 focus:ring-[#FF4B57]/30 focus:ring-offset-0" />

                    <label
                        for="luck"
                        class="flex min-w-0 flex-1 cursor-pointer select-none flex-col gap-1">

                        <span class="text-xs font-semibold text-[#E2CFC8] transition-colors group-hover:text-[#F3E3DC] peer-checked:text-[#FF4B57]">
                            Luck
                        </span>

                        <span class="text-xs leading-5 text-[#A8877F]">
                            Jewel of Soul +25% / Critical +5%
                        </span>

                    </label>

                </div>

            <?php endif; ?>

            <?php if ($subCategory->skill): ?>

                <div class="group flex min-h-12 items-center gap-3 border border-[#4A1418] bg-[#260A0E] px-3 py-3 transition-colors hover:border-[#FF4B57] hover:bg-[#1A0709] focus-within:border-[#FF4B57]">

                    <input
                        id="skill"
                        type="checkbox"
                        name="skill"
                        value="1"
                        @change="toggleLuck($event)"
                        class="peer size-4 shrink-0 cursor-pointer rounded-none border border-[#6B2228] bg-[#22090C] accent-[#FF4B57] focus:ring-2 focus:ring-[#FF4B57]/30 focus:ring-offset-0" />

                    <label
                        for="skill"
                        class="flex min-w-0 flex-1 cursor-pointer select-none items-center text-xs font-semibold text-[#E2CFC8] transition-colors group-hover:text-[#F3E3DC] peer-checked:text-[#FF4B57]">

                        Weapon Skill

                    </label>

                </div>

            <?php endif; ?>

        </div>

    </div>

<?php endif; ?>

<?php if ($subCategory->excellent_count > 0 && !empty($excellent_labels)): ?>

    <div class="my-4 border border-[#4A1418] bg-[#1A0709] p-3 sm:p-4">

        <div class="mb-4 flex flex-wrap items-center justify-between gap-3 border-b border-[#4A1418] pb-3">

            <div class="min-w-0">

                <h3 class="text-xs font-bold uppercase tracking-wide text-[#FF4B57]">
                    Opções Excellent
                </h3>

                <p class="mt-2 text-xs leading-5 text-[#A8877F]">
                    Escolha os atributos especiais para seu equipamento.
                </p>

            </div>

            <span class="shrink-0 border border-[#6B2228] bg-[#3A0F14] px-3 py-1.5 text-xs font-semibold text-[#FF4B57]">
                Limite: <?= e($subCategory->excellent_count) ?>
            </span>

        </div>

        <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">

            <?php foreach ($excellent_labels as $optionKey => $label): ?>

                <?php
                $optionNumber = (int) str_replace('option_', '', $optionKey);
                ?>

                <?= view('shop._components.shop.option-check', [
                    'name' => 'excellent_' . $optionNumber,
                    'label' => $label
                ]) ?>

            <?php endforeach; ?>

        </div>

    </div>

<?php endif; ?>
