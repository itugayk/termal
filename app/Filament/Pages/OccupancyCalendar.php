<?php

namespace App\Filament\Pages;

use App\Models\Reservation;
use App\Models\RoomType;
use Filament\Pages\Page;
use Illuminate\Support\Carbon;

class OccupancyCalendar extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-table-cells';

    protected static ?string $navigationGroup = 'Rezervasyon';

    protected static ?string $navigationLabel = 'Doluluk Takvimi';

    protected static ?string $title = 'Doluluk Takvimi';

    protected static ?int $navigationSort = 2;

    protected static string $view = 'filament.pages.occupancy-calendar';

    public string $month;

    public function mount(): void
    {
        $this->month = Carbon::today()->format('Y-m');
    }

    public function previousMonth(): void
    {
        $this->month = Carbon::parse($this->month.'-01')->subMonth()->format('Y-m');
    }

    public function nextMonth(): void
    {
        $this->month = Carbon::parse($this->month.'-01')->addMonth()->format('Y-m');
    }

    /**
     * @return array{label:string, days:array, rooms:array}
     */
    public function getCalendarData(): array
    {
        $start = Carbon::parse($this->month.'-01')->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $days = [];
        for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
            $days[] = $d->copy();
        }

        $rooms = RoomType::where('is_active', true)->orderBy('sort_order')->get();

        $reservations = Reservation::whereIn('status', ['pending', 'confirmed'])
            ->where('check_in', '<=', $end)
            ->where('check_out', '>', $start)
            ->get();

        $grid = [];
        foreach ($rooms as $room) {
            $row = ['room' => $room, 'cells' => []];
            foreach ($days as $day) {
                $occupied = $reservations
                    ->where('room_type_id', $room->id)
                    ->filter(fn (Reservation $r) => $day->betweenIncluded($r->check_in, $r->check_out->copy()->subDay()))
                    ->count();
                $row['cells'][] = [
                    'date' => $day,
                    'occupied' => $occupied,
                    'capacity' => $room->quantity,
                    'ratio' => $room->quantity > 0 ? $occupied / $room->quantity : 0,
                ];
            }
            $grid[] = $row;
        }

        return [
            'label' => $start->locale('tr')->isoFormat('MMMM YYYY'),
            'days' => $days,
            'rooms' => $grid,
        ];
    }
}
