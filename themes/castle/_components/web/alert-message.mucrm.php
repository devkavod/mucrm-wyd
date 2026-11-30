
<?php if ($flash = flash_message()): ?>

    <?php if ($flash['type'] === 'warning'): ?>

        <div role="alert"
            class="mb-4 border border-[#6B4A1F] bg-[#2E1A0C] px-3 py-3">

            <p class="mb-1 text-xs font-bold uppercase text-[#E8B04A]">
                Atenção
            </p>

            <p class="text-xs leading-5 text-[#E8C67A]">
                <?= e($flash['message']) ?>
            </p>

        </div>

    <?php elseif ($flash['type'] === 'error'): ?>

        <div role="alert"
            class="mb-4 border border-[#7A2028] bg-[#3A0F14] px-3 py-3">

            <p class="mb-1 text-xs font-bold uppercase text-[#CE583A]">
                Ocorreu um erro
            </p>

            <p class="text-xs leading-5 text-[#FF7A82]">
                <?= e($flash['message']) ?>
            </p>

        </div>

    <?php elseif ($flash['type'] === 'success'): ?>

        <div role="status"
            class="mb-4 border border-[#1F5A33] bg-[#0E2316] px-3 py-3">

            <p class="mb-1 text-xs font-bold uppercase text-[#4CD07A]">
                Sucesso
            </p>

            <p class="text-xs leading-5 text-[#7CE3A0]">
                <?= e($flash['message']) ?>
            </p>

        </div>

    <?php endif; ?>

<?php endif; ?>
