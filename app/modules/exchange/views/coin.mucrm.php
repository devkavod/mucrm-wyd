<div class="bg-zinc-950 text-zinc-400">
    <?= view('_components.web.title', ['title' => 'Troca de Moedas']) ?>

    <div class="p-6 space-y-6">
        <div class="flex justify-center">
            <a
                href="<?= e(to('user.panel')) ?>"
                class="flex items-center gap-2 px-4 py-2  rounded border border-zinc-800 text-xs font-bold uppercase tracking-widest text-zinc-500 hover:text-zinc-100 hover:bg-zinc-900 transition-all">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Voltar
            </a>
        </div>

        <?= view('_components.web.alert-message') ?>

        <div class="p-3 bg-amber-400/10 text-amber-600 text-sm">
            <?= e('A cada ' . $info['quantity_remove'] . ' ' . $config_coin_discount['name'] . ', você receberá ' . $info['quantity_receive'] . ' ' . $config_coin_receive['name'] . '.') ?>
        </div>

        <form action="<?= e(to('plugins.coin.trade')) ?>" method="POST" class="space-y-6">
            <?= csrf() ?> 
            <?= view('_components.web.input', [
                'type'        => 'text',
                'label'       => 'Digite a quantidade',
                'model'       => 'quantity',
                'placeholder' => "0",
            ]) ?> 

            <div class="flex justify-center pt-4">
                <?= view('_components.web.button-submit', ['title' => 'Confirmar Troca']) ?>
            </div>
        </form>
    </div>
</div>