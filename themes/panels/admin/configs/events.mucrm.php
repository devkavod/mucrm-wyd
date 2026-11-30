<?= view('panels.admin._components.title', ['title' => 'Configurações de Eventos Automáticos']) ?>

<div class="p-4 space-y-4"
    x-data="manageEvents(<?= e(collect(config('events.daily'))) ?>, <?= e(collect(config('events.weekly'))) ?>)">

    <?= view('panels.admin._components.alert-message') ?>

    <form action="<?= e(to('admin.config.events.update')) ?>" method="POST" class="space-y-4">
        <?= csrf() ?>
        <?= method('PUT') ?>

        <div class="bg-[#0A0A0A]  rounded border border-[#222222] p-4 shadow-sm">
            <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h3 class="text-sm font-bold text-[#FAFAFA]">Eventos Diários</h3>
                    <p class="text-xs text-[#A1A1A1]">Eventos que ocorrem repetidamente todos os dias.</p>
                </div>
                <button type="button" @click="addDaily()" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-zinc-900 hover:bg-zinc-800 text-white text-xs font-semibold  rounded shadow-sm transition-all">
                    Adicionar Diário
                </button>
            </div>

            <div class="space-y-4 grid  grid-cols-1 md:grid-cols-2 gap-2">
                <template x-for="(eventData, id) in dailyEvents" :key="'daily-'+id">
                    <div class="flex flex-col gap-4 p-4 bg-[#111111]/50  rounded border border-[#222222] transition-all hover:border-[#333333]">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-center gap-3 flex-1">
                                <div class="flex-1">
                                    <input type="text" :name="'daily[' + id + '][name]'" x-model="eventData.name" class="w-full bg-[#0A0A0A] border border-[#222222] text-[#FAFAFA] text-xs  rounded px-2.5 py-1.5 font-medium outline-none focus:border-zinc-900 transition-all" placeholder="Nome do Evento" required />
                                </div>
                            </div>

                            <div class="flex items-center justify-end gap-4 shrink-0 sm:border-l sm:border-[#222222] sm:pl-4">
                                <label class="relative inline-flex items-center cursor-pointer select-none">
                                    <input type="hidden" :name="'daily[' + id + '][active]'" value="false">
                                    <input type="checkbox" :name="'daily[' + id + '][active]'" value="true" x-model="eventData.active" class="sr-only peer">
                                    <div class="w-9 h-5 bg-[#333333] rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-emerald-500 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-[#FAFAFA] after:border-[#333333] after:border after:rounded-full after:h-4 after:w-4 after:transition-all"></div>
                                    <span class="ml-2 text-[#A1A1A1] text-xs font-semibold uppercase tracking-wider w-12" x-text="eventData.active ? 'Ativo' : 'Inativo'"></span>
                                </label>
                                <button type="button" @click="removeDaily(id)" class="p-1.5 group/btn relative text-red-400 border border-red-900/50 hover:text-red-600  rounded hover:bg-red-950/40 transition-all">
                                    <i data-lucide="trash-2" class="size-4"></i>
                                    <?= view('panels.admin._components.btn-tooltip', ['label' => 'Deletar', 'variant' => 'danger']) ?>
                                </button>
                            </div>
                        </div>

                        <div class="w-full">
                            <label class="block text-[10px] font-bold text-[#A1A1A1] uppercase tracking-wider mb-1">Horários (Ex: 01:30, 03:30, 05:30)</label>
                            <input type="text" :name="'daily[' + id + '][times]'" :value="Array.isArray(eventData.times) ? eventData.times.join(', ') : eventData.times" @input="eventData.times = $event.target.value" class="w-full bg-[#0A0A0A] border border-[#222222] text-[#A1A1A1] text-xs  rounded px-2.5 py-1.5  outline-none focus:border-zinc-900 transition-all" />
                        </div>
                    </div>
                </template>
                <div x-show="dailyEvents.length === 0" class="text-center py-6 col-span-full text-[#737373] text-xs">Nenhum evento diário configurado.</div>
            </div>
        </div>

        <div class="bg-[#0A0A0A]  rounded border border-[#222222] p-4 shadow-sm">
            <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h3 class="text-sm font-bold text-[#FAFAFA]">Eventos Semanais</h3>
                    <p class="text-xs text-[#A1A1A1]">Eventos que ocorrem apenas em dias específicos da semana.</p>
                </div>
                <button type="button" @click="addWeekly()" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-zinc-900 hover:bg-zinc-800 text-white text-xs font-semibold  rounded shadow-sm transition-all">
                    Adicionar Semanal
                </button>
            </div>

            <div class="space-y-4 grid  grid-cols-1 md:grid-cols-2 gap-2">
                <template x-for="(eventData, id) in weeklyEvents" :key="'weekly-'+id">
                    <div class="flex flex-col gap-4 p-4 bg-[#111111]/50  rounded border border-[#222222] transition-all hover:border-[#333333]">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-center gap-3 flex-1">
                                <div class="flex-1">
                                    <input type="text" :name="'weekly[' + id + '][name]'" x-model="eventData.name" class="w-full bg-[#0A0A0A] border border-[#222222] text-[#FAFAFA] text-xs  rounded px-2.5 py-1.5 font-medium outline-none focus:border-zinc-900 transition-all" placeholder="Nome do Evento Semanal" required />
                                </div>
                            </div>

                            <div class="flex items-center justify-end gap-4 shrink-0 sm:border-l sm:border-[#222222] sm:pl-4">
                                <label class="relative inline-flex items-center cursor-pointer select-none">
                                    <input type="hidden" :name="'weekly[' + id + '][active]'" value="false">
                                    <input type="checkbox" :name="'weekly[' + id + '][active]'" value="true" x-model="eventData.active" class="sr-only peer">
                                    <div class="w-9 h-5 bg-[#333333] rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-emerald-500 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-[#FAFAFA] after:border-[#333333] after:border after:rounded-full after:h-4 after:w-4 after:transition-all"></div>
                                    <span class="ml-2 text-[#A1A1A1] text-xs font-semibold uppercase tracking-wider w-12" x-text="eventData.active ? 'Ativo' : 'Inativo'"></span>
                                </label>
                                <button type="button" @click="removeWeekly(id)" class="p-1.5 group/btn relative text-red-400 border border-red-900/50 hover:text-red-600  rounded hover:bg-red-950/40 transition-all">
                                    <i data-lucide="trash-2" class="size-4"></i>
                                    <?= view('panels.admin._components.btn-tooltip', ['label' => 'Deletar', 'variant' => 'danger']) ?>
                                </button>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-[#A1A1A1] uppercase tracking-wider mb-2">Dias da Semana</label>
                            <div class="flex flex-wrap gap-1.5">
                                <template x-for="(dayName, dayIndex) in ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb']">
                                    <label class="cursor-pointer select-none">
                                        <input type="checkbox" :name="'weekly[' + id + '][days][]'" :value="dayIndex" :checked="(eventData.days || []).map(Number).includes(dayIndex)" @change="toggleDay(id, dayIndex)" class="sr-only peer">
                                        <div class="px-2.5 py-1 text-xs border border-[#222222]  rounded bg-[#0A0A0A] text-[#A1A1A1] font-medium transition-all peer-checked:bg-zinc-900 peer-checked:text-white peer-checked:border-zinc-900" x-text="dayName"></div>
                                    </label>
                                </template>
                            </div>
                        </div>

                        <div class="w-full">
                            <label class="block text-[10px] font-bold text-[#A1A1A1] uppercase tracking-wider mb-1">Horários (Ex: 16:00)</label>
                            <input type="text" :name="'weekly[' + id + '][times]'" :value="Array.isArray(eventData.times) ? eventData.times.join(', ') : eventData.times" @input="eventData.times = $event.target.value" class="w-full bg-[#0A0A0A] border border-[#222222] text-[#A1A1A1] text-xs  rounded px-2.5 py-1.5  outline-none focus:border-zinc-900 transition-all" />
                        </div>
                    </div>
                </template>
                <div x-show="weeklyEvents.length === 0" class="text-center py-6 col-span-full text-[#737373] text-xs">Nenhum evento semanal configurado.</div>
            </div>
        </div>

        <div class="pt-4 border-t border-[#222222] flex justify-end">
            <?= view('panels.admin._components.button-submit', ['title' => 'Salvar Configurações de Eventos']) ?>
        </div>
    </form>
</div>