<div class="w-full max-w-md mx-auto">
    <header class="relative flex justify-center items-center h-[300px] pointer-events-none">
        <img
            src="<?= e(src('images/logo.png')) ?>"
            title="<?= e(config('app.server.name')) ?>"
            class="h-40 drop-shadow-[0_20px_50px_rgba(0,0,0,0.8)] transform hover:scale-105 transition-transform duration-700 pointer-events-auto"
        />
    </header>

    <div class="rounded-lg border border-[#222222] bg-[#0A0A0A] p-8">
        <div class="mb-8 text-center">
            <h1 class="text-xl font-semibold text-[#FAFAFA]">Acesse sua conta</h1>
            <p class="mt-1 text-xs text-[#737373]">Insira suas credenciais para gerenciar o servidor</p>
        </div>

        <form action="<?= e(to('admin.auth.login')) ?>" class="space-y-5" method="POST">
            <?= csrf() ?>

            <div class="space-y-1.5">
                <label for="account" class="ml-1 text-xs font-medium text-[#A1A1A1]">Login</label>
                <input
                    type="text"
                    name="account"
                    id="account"
                    value="<?= e(old('account')) ?>"
                    placeholder="Digite sua conta"
                    autocomplete="off"
                    class="w-full rounded-md border border-[#222222] bg-black px-4 py-3 text-sm text-[#FAFAFA] outline-none transition-colors placeholder:text-[#737373] focus:border-[#3B82F6] focus:ring-2 focus:ring-[#3B82F6]/20"
                />
                <span class="text-xs text-red-500"><?= e(error('account')) ?></span>
            </div>

            <div class="space-y-1.5">
                <label for="password" class="ml-1 text-xs font-medium text-[#A1A1A1]">Senha</label>
                <input
                    type="password"
                    name="password"
                    id="password"
                    value="<?= e(old('password')) ?>"
                    placeholder="••••••••"
                    autocomplete="off"
                    class="w-full rounded-md border border-[#222222] bg-black px-4 py-3 text-sm text-[#FAFAFA] outline-none transition-colors placeholder:text-[#737373] focus:border-[#3B82F6] focus:ring-2 focus:ring-[#3B82F6]/20"
                />
                <span class="text-xs text-red-500"><?= e(error('password')) ?></span>
            </div>

            <div class="pt-4"><?= view('panels.admin._components.button-submit', ['title' => 'Entrar no Painel']) ?></div>
        </form>
    </div>
</div>
