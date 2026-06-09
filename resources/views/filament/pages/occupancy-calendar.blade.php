@php($data = $this->getCalendarData())

<x-filament-panels::page>
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-2">
            <x-filament::button wire:click="previousMonth" color="gray" icon="heroicon-m-chevron-left" size="sm">
                Önceki
            </x-filament::button>
            <span class="text-lg font-semibold text-gray-700 dark:text-gray-200">{{ $data['label'] }}</span>
            <x-filament::button wire:click="nextMonth" color="gray" icon="heroicon-m-chevron-right" icon-position="after" size="sm">
                Sonraki
            </x-filament::button>
        </div>
        <div class="flex items-center gap-3 text-xs text-gray-500">
            <span class="inline-flex items-center gap-1"><span class="size-3 rounded bg-emerald-200"></span> Müsait</span>
            <span class="inline-flex items-center gap-1"><span class="size-3 rounded bg-amber-300"></span> Kısmen dolu</span>
            <span class="inline-flex items-center gap-1"><span class="size-3 rounded bg-rose-400"></span> Dolu</span>
        </div>
    </div>

    <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-900">
        <table class="min-w-full border-collapse text-center text-xs">
            <thead>
                <tr class="bg-gray-50 dark:bg-gray-800">
                    <th class="sticky left-0 z-10 bg-gray-50 px-3 py-2 text-left font-semibold text-gray-600 dark:bg-gray-800 dark:text-gray-300">Oda Tipi</th>
                    @foreach ($data['days'] as $day)
                        <th class="px-1.5 py-2 font-medium {{ $day->isWeekend() ? 'text-rose-500' : 'text-gray-500' }} dark:text-gray-400">
                            <div>{{ $day->format('d') }}</div>
                            <div class="text-[10px] uppercase opacity-70">{{ $day->locale('tr')->isoFormat('dd') }}</div>
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($data['rooms'] as $row)
                    <tr class="border-t border-gray-100 dark:border-gray-800">
                        <td class="sticky left-0 z-10 bg-white px-3 py-2 text-left font-medium text-gray-700 dark:bg-gray-900 dark:text-gray-200">
                            {{ $row['room']->name }}
                            <span class="block text-[10px] text-gray-400">{{ $row['room']->quantity }} oda</span>
                        </td>
                        @foreach ($row['cells'] as $cell)
                            @php
                                $ratio = $cell['ratio'];
                                $bg = $ratio <= 0 ? 'bg-emerald-100 text-emerald-700' : ($ratio >= 1 ? 'bg-rose-400 text-white' : 'bg-amber-200 text-amber-800');
                            @endphp
                            <td class="px-1 py-1">
                                <div class="mx-auto flex h-8 w-8 items-center justify-center rounded {{ $bg }}"
                                     title="{{ $cell['date']->format('d.m.Y') }} — {{ $cell['occupied'] }}/{{ $cell['capacity'] }} dolu">
                                    {{ $cell['occupied'] }}/{{ $cell['capacity'] }}
                                </div>
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-filament-panels::page>
