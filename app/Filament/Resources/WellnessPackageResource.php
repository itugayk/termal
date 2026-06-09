<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WellnessPackageResource\Pages;
use App\Models\WellnessPackage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class WellnessPackageResource extends Resource
{
    protected static ?string $model = WellnessPackage::class;

    protected static ?string $navigationIcon = 'heroicon-o-gift';

    protected static ?string $navigationGroup = 'Konaklama & Paketler';

    protected static ?string $navigationLabel = 'Wellness Paketleri';

    protected static ?string $modelLabel = 'Wellness Paketi';

    protected static ?string $pluralModelLabel = 'Wellness Paketleri';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Genel Bilgiler')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->label('Paket Adı')
                        ->required()
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (Forms\Set $set, ?string $state) => $set('slug', \Illuminate\Support\Str::slug((string) $state)))
                        ->maxLength(255),
                    Forms\Components\TextInput::make('slug')
                        ->label('URL (slug)')
                        ->required()->unique(ignoreRecord: true)->maxLength(255),
                    Forms\Components\Select::make('category')
                        ->label('Kategori')
                        ->options(WellnessPackage::CATEGORIES)
                        ->required(),
                    Forms\Components\TextInput::make('short_description')
                        ->label('Kısa Açıklama')->maxLength(255),
                    Forms\Components\RichEditor::make('description')
                        ->label('Açıklama')->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Fiyat & Kapsam')
                ->columns(3)
                ->schema([
                    Forms\Components\TextInput::make('price')
                        ->label('Paket Fiyatı (₺)')
                        ->numeric()->required()->minValue(0)->prefix('₺'),
                    Forms\Components\TextInput::make('duration_nights')
                        ->label('Süre (gece)')
                        ->numeric()->required()->minValue(1)->default(3),
                    Forms\Components\TextInput::make('sort_order')
                        ->label('Sıra')->numeric()->default(0),
                    Forms\Components\TagsInput::make('includes')
                        ->label('Pakete Dahil Olanlar')
                        ->placeholder('Madde ekleyin')
                        ->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Görsel & Durum')
                ->columns(2)
                ->schema([
                    Forms\Components\SpatieMediaLibraryFileUpload::make('cover')
                        ->label('Kapak Görseli')
                        ->collection('cover')->image()->imageEditor()
                        ->columnSpanFull(),
                    Forms\Components\Toggle::make('is_featured')->label('Öne Çıkan')->default(false),
                    Forms\Components\Toggle::make('is_active')->label('Yayında')->default(true),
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
                    ->label('Görsel')->collection('cover')->conversion('thumb')->height(48),
                Tables\Columns\TextColumn::make('name')->label('Paket')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('category')
                    ->label('Kategori')->badge()
                    ->formatStateUsing(fn (string $state) => WellnessPackage::CATEGORIES[$state] ?? $state),
                Tables\Columns\TextColumn::make('duration_nights')->label('Gece')->badge()->color('gray'),
                Tables\Columns\TextColumn::make('price')->label('Fiyat')->money('TRY', locale: 'tr')->sortable(),
                Tables\Columns\IconColumn::make('is_featured')->label('Öne Çıkan')->boolean(),
                Tables\Columns\IconColumn::make('is_active')->label('Yayında')->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')->label('Kategori')->options(WellnessPackage::CATEGORIES),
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
            'index' => Pages\ListWellnessPackages::route('/'),
            'create' => Pages\CreateWellnessPackage::route('/create'),
            'edit' => Pages\EditWellnessPackage::route('/{record}/edit'),
        ];
    }
}
