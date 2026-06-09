<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RoomTypeResource\Pages;
use App\Models\RoomType;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RoomTypeResource extends Resource
{
    protected static ?string $model = RoomType::class;

    protected static ?string $navigationIcon = 'heroicon-o-home-modern';

    protected static ?string $navigationGroup = 'Konaklama & Paketler';

    protected static ?string $navigationLabel = 'Oda Tipleri';

    protected static ?string $modelLabel = 'Oda Tipi';

    protected static ?string $pluralModelLabel = 'Oda Tipleri';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Genel Bilgiler')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->label('Oda Adı')
                        ->required()
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (Forms\Set $set, ?string $state) => $set('slug', \Illuminate\Support\Str::slug((string) $state)))
                        ->maxLength(255),
                    Forms\Components\TextInput::make('slug')
                        ->label('URL (slug)')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(255),
                    Forms\Components\TextInput::make('short_description')
                        ->label('Kısa Açıklama')
                        ->columnSpanFull()
                        ->maxLength(255),
                    Forms\Components\RichEditor::make('description')
                        ->label('Açıklama')
                        ->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Fiyat & Kapasite')
                ->columns(3)
                ->schema([
                    Forms\Components\TextInput::make('base_price')
                        ->label('Gecelik Fiyat (₺)')
                        ->numeric()->required()->minValue(0)->prefix('₺'),
                    Forms\Components\TextInput::make('capacity')
                        ->label('Maks. Kişi')
                        ->numeric()->required()->minValue(1)->default(2),
                    Forms\Components\TextInput::make('quantity')
                        ->label('Oda Adedi (stok)')
                        ->helperText('Bu tipten kaç fiziksel oda var')
                        ->numeric()->required()->minValue(1)->default(1),
                    Forms\Components\TextInput::make('size_m2')
                        ->label('Alan (m²)')
                        ->numeric()->minValue(0),
                    Forms\Components\TextInput::make('bed_type')
                        ->label('Yatak Tipi')
                        ->maxLength(255),
                    Forms\Components\TextInput::make('sort_order')
                        ->label('Sıra')
                        ->numeric()->default(0),
                ]),

            Forms\Components\Section::make('Özellikler & Durum')
                ->columns(2)
                ->schema([
                    Forms\Components\TagsInput::make('features')
                        ->label('Özellikler')
                        ->placeholder('Özellik ekleyin')
                        ->columnSpanFull(),
                    Forms\Components\Toggle::make('is_active')
                        ->label('Yayında')
                        ->default(true),
                ]),

            Forms\Components\Section::make('Görseller')
                ->schema([
                    Forms\Components\SpatieMediaLibraryFileUpload::make('cover')
                        ->label('Kapak Görseli')
                        ->collection('cover')
                        ->image()
                        ->imageEditor(),
                    Forms\Components\SpatieMediaLibraryFileUpload::make('gallery')
                        ->label('Galeri')
                        ->collection('gallery')
                        ->multiple()
                        ->reorderable()
                        ->image()
                        ->panelLayout('grid'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                Tables\Columns\SpatieMediaLibraryImageColumn::make('cover')
                    ->label('Görsel')
                    ->collection('cover')
                    ->conversion('thumb')
                    ->height(48),
                Tables\Columns\TextColumn::make('name')
                    ->label('Oda Adı')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('base_price')
                    ->label('Gecelik')
                    ->money('TRY', locale: 'tr')
                    ->sortable(),
                Tables\Columns\TextColumn::make('capacity')
                    ->label('Kişi')
                    ->badge(),
                Tables\Columns\TextColumn::make('quantity')
                    ->label('Stok')
                    ->badge()
                    ->color('gray'),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Yayında')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')->label('Yayın Durumu'),
            ])
            ->actions([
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
            'index' => Pages\ListRoomTypes::route('/'),
            'create' => Pages\CreateRoomType::route('/create'),
            'edit' => Pages\EditRoomType::route('/{record}/edit'),
        ];
    }
}
