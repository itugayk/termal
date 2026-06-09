<?php

namespace App\Filament\Widgets;

use App\Models\Reservation;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Carbon;

class UpcomingReservationsWidget extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Yaklaşan Rezervasyonlar';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Reservation::query()
                    ->whereIn('status', ['pending', 'confirmed'])
                    ->whereDate('check_in', '>=', Carbon::today())
                    ->orderBy('check_in')
                    ->limit(8)
            )
            ->columns([
                Tables\Columns\TextColumn::make('reference')->label('Kod')->weight('bold'),
                Tables\Columns\TextColumn::make('guest_name')->label('Misafir'),
                Tables\Columns\TextColumn::make('roomType.name')->label('Oda'),
                Tables\Columns\TextColumn::make('check_in')->label('Giriş')->date('d.m.Y'),
                Tables\Columns\TextColumn::make('check_out')->label('Çıkış')->date('d.m.Y'),
                Tables\Columns\TextColumn::make('guests')->label('Kişi')->badge()->color('gray'),
                Tables\Columns\TextColumn::make('total_price')->label('Toplam')->money('TRY', locale: 'tr'),
                Tables\Columns\TextColumn::make('status')
                    ->label('Durum')->badge()
                    ->formatStateUsing(fn (string $state) => Reservation::STATUSES[$state] ?? $state)
                    ->color(fn (string $state) => match ($state) {
                        'confirmed' => 'success',
                        'pending' => 'warning',
                        default => 'gray',
                    }),
            ])
            ->paginated(false);
    }
}
