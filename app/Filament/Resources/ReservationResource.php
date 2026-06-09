<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReservationResource\Pages;
use App\Models\Reservation;
use App\Models\RoomType;
use App\Models\WellnessPackage;
use App\Services\ReservationService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ReservationResource extends Resource
{
    protected static ?string $model = Reservation::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationGroup = 'Rezervasyon';

    protected static ?string $navigationLabel = 'Rezervasyonlar';

    protected static ?string $modelLabel = 'Rezervasyon';

    protected static ?string $pluralModelLabel = 'Rezervasyonlar';

    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::where('status', 'pending')->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    protected static function recalculate(Get $get, Set $set): void
    {
        $room = RoomType::find($get('room_type_id'));
        $checkIn = $get('check_in');
        $checkOut = $get('check_out');

        if (! $room || ! $checkIn || ! $checkOut) {
            return;
        }

        $package = $get('wellness_package_id') ? WellnessPackage::find($get('wellness_package_id')) : null;
        $quote = app(ReservationService::class)->quote($room, $checkIn, $checkOut, $package);

        $set('nights', $quote['nights']);
        $set('room_total', $quote['room_total']);
        $set('package_total', $quote['package_total']);
        $set('total_price', $quote['total']);
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Misafir Bilgileri')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('reference')
                        ->label('Rezervasyon Kodu')
                        ->disabled()->dehydrated(false)
                        ->placeholder('Kaydedince otomatik oluşur'),
                    Forms\Components\Select::make('status')
                        ->label('Durum')
                        ->options(Reservation::STATUSES)
                        ->default('pending')->required(),
                    Forms\Components\TextInput::make('guest_name')->label('Ad Soyad')->required(),
                    Forms\Components\TextInput::make('guest_email')->label('E-posta')->email()->required(),
                    Forms\Components\TextInput::make('guest_phone')->label('Telefon')->tel(),
                    Forms\Components\TextInput::make('guests')->label('Kişi Sayısı')->numeric()->minValue(1)->default(2)->required(),
                ]),

            Forms\Components\Section::make('Konaklama & Tarih')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('room_type_id')
                        ->label('Oda Tipi')
                        ->relationship('roomType', 'name')
                        ->searchable()->preload()->required()
                        ->live()
                        ->afterStateUpdated(fn (Get $get, Set $set) => static::recalculate($get, $set)),
                    Forms\Components\Select::make('wellness_package_id')
                        ->label('Wellness Paketi (opsiyonel)')
                        ->relationship('wellnessPackage', 'name')
                        ->searchable()->preload()
                        ->live()
                        ->afterStateUpdated(fn (Get $get, Set $set) => static::recalculate($get, $set)),
                    Forms\Components\DatePicker::make('check_in')
                        ->label('Giriş Tarihi')->required()->native(false)
                        ->live()
                        ->afterStateUpdated(fn (Get $get, Set $set) => static::recalculate($get, $set)),
                    Forms\Components\DatePicker::make('check_out')
                        ->label('Çıkış Tarihi')->required()->native(false)
                        ->after('check_in')
                        ->live()
                        ->afterStateUpdated(fn (Get $get, Set $set) => static::recalculate($get, $set)),
                ]),

            Forms\Components\Section::make('Fiyatlandırma')
                ->columns(4)
                ->schema([
                    Forms\Components\TextInput::make('nights')->label('Gece')->numeric()->readOnly(),
                    Forms\Components\TextInput::make('room_total')->label('Oda Toplamı')->numeric()->prefix('₺')->readOnly(),
                    Forms\Components\TextInput::make('package_total')->label('Paket Toplamı')->numeric()->prefix('₺')->readOnly(),
                    Forms\Components\TextInput::make('total_price')->label('Genel Toplam')->numeric()->prefix('₺')->required(),
                    Forms\Components\Textarea::make('notes')->label('Notlar')->rows(2)->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('check_in', 'asc')
            ->columns([
                Tables\Columns\TextColumn::make('reference')->label('Kod')->searchable()->copyable()->weight('bold'),
                Tables\Columns\TextColumn::make('guest_name')->label('Misafir')->searchable()
                    ->description(fn (Reservation $r) => $r->guest_email),
                Tables\Columns\TextColumn::make('roomType.name')->label('Oda')->toggleable(),
                Tables\Columns\TextColumn::make('check_in')->label('Giriş')->date('d.m.Y')->sortable(),
                Tables\Columns\TextColumn::make('check_out')->label('Çıkış')->date('d.m.Y')->sortable(),
                Tables\Columns\TextColumn::make('nights')->label('Gece')->badge()->color('gray'),
                Tables\Columns\TextColumn::make('total_price')->label('Toplam')->money('TRY', locale: 'tr')->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Durum')->badge()
                    ->formatStateUsing(fn (string $state) => Reservation::STATUSES[$state] ?? $state)
                    ->color(fn (string $state) => match ($state) {
                        'confirmed' => 'success',
                        'pending' => 'warning',
                        'completed' => 'info',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->label('Durum')->options(Reservation::STATUSES),
                Tables\Filters\SelectFilter::make('room_type_id')->label('Oda')->relationship('roomType', 'name'),
                Tables\Filters\Filter::make('check_in')
                    ->form([
                        Forms\Components\DatePicker::make('from')->label('Giriş (başlangıç)'),
                        Forms\Components\DatePicker::make('until')->label('Giriş (bitiş)'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['from'], fn ($q, $d) => $q->whereDate('check_in', '>=', $d))
                            ->when($data['until'], fn ($q, $d) => $q->whereDate('check_in', '<=', $d));
                    }),
            ])
            ->actions([
                Tables\Actions\Action::make('confirm')
                    ->label('Onayla')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Reservation $r) => $r->status === 'pending')
                    ->action(fn (Reservation $r) => $r->update(['status' => 'confirmed'])),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReservations::route('/'),
            'create' => Pages\CreateReservation::route('/create'),
            'edit' => Pages\EditReservation::route('/{record}/edit'),
        ];
    }
}
