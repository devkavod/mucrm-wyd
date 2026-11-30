
<div class="my-4 border border-[#4A1418] bg-[#1A0709] p-3 sm:p-4">

    <div class="mb-4 border-b border-[#4A1418] pb-3">

        <h3 class="text-xs font-bold uppercase tracking-wide text-[#FF4B57]">
            Adicional de Harmony
        </h3>

        <p class="mt-2 text-xs leading-5 text-[#A8877F]">
            Selecione o atributo Harmony que deseja adicionar ao equipamento.
        </p>

    </div>

    <div>

        <label for="harmony"
            class="mb-2 block text-xs font-semibold text-[#E2CFC8]">
            Atributo Harmony
        </label>

        <select
            name="harmony"
            id="harmony"
            class="h-11 w-full min-w-0 cursor-pointer border border-[#5A1A1F] bg-[#1A0709] px-3 text-sm text-[#E2CFC8] outline-none transition-colors hover:border-[#FF4B57] focus:border-[#FF4B57]">

            <option value="0">
                Nenhum (Item Limpo)
            </option>

            <?php foreach ($itemOptions['harmony_options'] as $opt): ?>

                <option
                    value="<?= e($opt['value']) ?>"
                    class="bg-[#1A0709] text-[#E2CFC8]">

                    <?= e($opt['label']) ?>

                </option>

            <?php endforeach; ?>

        </select>

    </div>

</div>
