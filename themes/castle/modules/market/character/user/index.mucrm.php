<div class="bg-[#22090C] text-[#A8877F]">
    <div class="p-2 border-b border-[#4A1418] bg-gradient-to-r from-[#3A0F14] via-[#2A0B0F] to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => 'Vender Personagem']) ?>
    </div>

    <div class="flex items-center gap-2 justify-center my-6">
        <a
            href="<?= e(to('user.panel')) ?>"
            class="flex items-center gap-2 px-4 py-2  rounded border border-[#4A1418] text-xs font-bold uppercase tracking-widest text-[#9A7A73] hover:text-[#F3E3DC] hover:bg-[#260A0E] transition-all">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Voltar
        </a>
        <a href="<?= e(to('plugins.market.character.ads')) ?>"
            class="flex items-center gap-2 px-4 py-2  rounded border border-[#4A1418] text-xs font-bold uppercase tracking-widest text-[#9A7A73] hover:text-[#F3E3DC] hover:bg-[#260A0E] transition-all">
            Meus Anúncios<i data-lucide="arrow-right" class="w-4 h-4"></i>
        </a>
    </div>

    <div class="px-4 mb-1"><?= view('_components.web.alert-message') ?></div>



    <div class="p-4 grid grid-cols-1 lg:grid-cols-12 gap-6">
        <?php $_i = $characters;

        if (count($_i ?? []) > 0): foreach ($_i as $character): ?>
                <div x-data="{ open: false }" class="lg:col-span-12 grid grid-cols-1 lg:grid-cols-12 gap-6 border-b border-[#4A1418] pb-6 last:border-0">

                    <div class="lg:col-span-4 space-y-4">
                        <div class="bg-[#260A0E] border border-[#4A1418] rounded p-6 flex flex-col items-center">
                            <div class="relative group">
                                <div class="absolute inset-0 bg-zinc-100/5 blur-2xl rounded-full"></div>
                                <img
                                    src="<?= e(avatar($character?->Avatar)) ?>"
                                    alt="<?= e($character?->Name) ?>"
                                    class="relative w-40 h-40 object-contain drop-shadow-[0_10px_20px_rgba(0,0,0,0.8)]" />
                            </div>

                            <div class="text-center mt-4 w-full">
                                <h2 class="text-[#F3E3DC] font-bold text-xl tracking-tight"><?= e($character->Name) ?></h2>
                                <span
                                    class="text-xs text-[#D6C0B8] bg-[#22090C] px-3 py-1 rounded-full border border-[#4A1418] mt-2 inline-block">
                                    <?= e(config('character.classes')[$character->Class]['name']) ?>
                                </span>

                                <button
                                    @click="open = !open"
                                    type="button"
                                    class="mt-4 w-full block text-center text-[10px] uppercase font-black tracking-wider text-[#9A7A73] hover:text-[#D6C0B8] border border-[#4A1418] bg-zinc-950/50 py-2 rounded transition-all">
                                    <span x-show="!open">Ampliar Estatísticas</span>
                                    <span x-show="open">Ocultar Estatísticas</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-8 space-y-6">

                        <div class="space-y-6 mb-6">
                            <?= view('_components.web.sub_title', ['title' => 'Atributos Base']) ?>

                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                <div class="bg-[#260A0E] border border-[#4A1418] p-3  rounded text-center">
                                    <p class="text-[10px] uppercase font-black text-[#9A7A73]">Força</p>
                                    <p class="text-lg font-bold text-[#F3E3DC]"><?= e($character->Strength) ?></p>
                                </div>
                                <div class="bg-[#260A0E] border border-[#4A1418] p-3  rounded text-center">
                                    <p class="text-[10px] uppercase font-black text-[#9A7A73]">Agilidade</p>
                                    <p class="text-lg font-bold text-[#F3E3DC]"><?= e($character->Dexterity) ?></p>
                                </div>
                                <div class="bg-[#260A0E] border border-[#4A1418] p-3  rounded text-center">
                                    <p class="text-[10px] uppercase font-black text-[#9A7A73]">Vitalidade</p>
                                    <p class="text-lg font-bold text-[#F3E3DC]"><?= e($character->Vitality) ?></p>
                                </div>
                                <div class="bg-[#260A0E] border border-[#4A1418] p-3  rounded text-center">
                                    <p class="text-[10px] uppercase font-black text-[#9A7A73]">Energia</p>
                                    <p class="text-lg font-bold text-[#F3E3DC]"><?= e($character->Energy) ?></p>
                                </div>
                                <?php if ($character->class == 64 || $character->class == 65): ?>
                                    <div class="bg-[#260A0E] border border-[#4A1418] p-3  rounded text-center border-t-zinc-600">
                                        <p class="text-[10px] uppercase font-black text-[#9A7A73]">Comando</p>
                                        <p class="text-lg font-bold text-[#F3E3DC]"><?= e($character->Leadership) ?></p>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div x-show="open" x-collapse>
                                <?= view('_components.web.sub_title', ['title' => 'Estatísticas Gerais']) ?>


                                <div class="bg-zinc-900/30 border border-[#4A1418] rounded overflow-hidden divide-y divide-zinc-800">
                                    <div class="flex justify-between items-center p-3">
                                        <span class="text-sm font-medium">Resets Totais</span>
                                        <span class="text-[#F3E3DC] font-bold bg-zinc-800 px-3 py-1 rounded text-xs">
                                            <?= e($character->{config('user.character.columns_profile.resets')}) ?>
                                        </span>
                                    </div>
                                    <div class="flex justify-between items-center p-3">
                                        <span class="text-sm font-medium">Master Resets</span>
                                        <span
                                            class="text-amber-500 font-bold bg-amber-500/10 px-3 py-1 rounded text-xs border border-amber-500/20">
                                            <?= e($character->{config('user.character.columns_profile.mresets')}) ?>
                                        </span>
                                    </div>
                                    <div class="flex justify-between items-center p-3">
                                        <span class="text-sm font-medium">Pontos PK</span>
                                        <span class="text-rose-500 font-bold">
                                            <?= e($character->{config('user.character.columns_profile.pk')}) ?> kills
                                        </span>
                                    </div>
                                    <div class="flex justify-between items-center p-3">
                                        <span class="text-sm font-medium">Status de Herói</span>
                                        <span class="text-sky-500 font-bold uppercase text-[10px] tracking-widest">
                                            <?= e($character->{config('user.character.columns_profile.hero')}) ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <?= view('_components.web.sub_title', ['title' => 'Configurações de Venda']) ?>

                        <form action="#" method="POST" class="bg-[#260A0E] border border-[#4A1418] rounded p-5 space-y-4">
                            <?= csrf() ?>
                            <input type="hidden" name="character" value="<?= e($character->Name) ?>">

                            <div class="flex flex-col sm:flex-row items-end gap-2">
                                <div class="flex-1 w-full">
                                    <label for="price" class="block text-xs uppercase font-black text-[#9A7A73] mb-2">
                                        Preço do Personagem
                                    </label>
                                    <div class="relative">
                                        <input
                                            type="number"
                                            name="price"
                                            id="price"
                                            min="1"
                                            step="1"
                                            placeholder="0"
                                            value=""
                                            class="w-full bg-[#22090C] border border-[#4A1418]  rounded p-2 text-[#F3E3DC] text-sm focus:outline-none focus:border-zinc-600 transition-all"
                                            required>
                                    </div>
                                </div>
                                <button
                                    type="submit"
                                    class="group relative rounded flex items-center justify-center p-2 bg-[#B0202C] 
                                    hover:bg-[#D4303C] border 
                                    border-[#6A1018] text-[#FFF1EC] text-xs font-bold uppercase tracking-wider transition-all
                                    duration-200 cursor-pointer overflow-hidden select-none mb-1">
                                    Colocar à Venda
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endforeach;
        else: ?>
            <div class="col-span-full bg-yellow-500/10 border border-yellow-800  rounded p-2">
                <p class="text-center text-yellow-100 text-sm font-semibold flex items-center justify-center gap-2">
                    Nenhum Personagem disponível no momento
                </p>
            </div>
        <?php endif; ?>
    </div>
</div>