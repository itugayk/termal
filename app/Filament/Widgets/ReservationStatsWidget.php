<?php

namespace App\Filament\Widgets;

use App\Models\Reservation;
use App\Models\RoomType;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

class ReservationStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $today = Carbon::today();

        $pending = Reservation::where('status', 'pending')->count();
        $upcoming = Reservation::whereIn('status', ['pending', 'confirmed'])
            ->whereDate('check_in', '>=', $today)->count();

        $monthRevenue = Reservation::whereIn('status', ['confirmed', 'completed'])
            ->whereBetween('check_in', [$today->copy()->startOfMonth(), $today->copy()->endOfMonth()])
            ->sum('total_price');

        // Tonight occupancy across all room types
        $totalRooms = (int) RoomType::where('is_active', true)->sum('quantity');
        $occupiedTonight = Reservation::whereIn('status', ['pending', 'confirmed'])
            ->whereDate('check_in', '<=', $today)
            ->whereDate('check_out', '>', $today)
            ->count();
        $occupancy = $totalRooms > 0 ? round($occupiedTonight / $totalRooms * 100) : 0;

        return [
            Stat::make('Onay Bekleyen', $pending)
                ->description('İşlem bekleyen rezervasyon')
                ->descriptionIcon('heroicon-m-clock')
                ->color($pending > 0 ? 'warning' : 'success'),
            Stat::make('Yaklaşan Konaklama', $upcoming)
                ->description('Bugün ve sonrası')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('info'),
            Stat::make('Bu Ay Gelir', '₺'.number_format((float) $monthRevenue, 0, ',', '.'))
                ->description('Onaylı + tamamlanan')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),
            Stat::make('Bu Gece Doluluk', "%{$occupancy}")
                ->description("{$occupiedTonight} / {$totalRooms} oda dolu")
                ->descriptionIcon('heroicon-m-home-modern')
                ->color($occupancy >= 80 ? 'danger' : 'primary'),
        ];
    }
}
