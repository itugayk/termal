<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AmenityResource\Pages;
use App\Models\Amenity;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AmenityResource extends Resource
{
    protected static ?string $model = Amenity::class;

    protected static ?string $navigationIcon = 'heroicon-o-check-badge';

    protected static ?string $navigationGroup = 'Termal & Wellness';

    protected static ?string $navigationLabel = 'Olanaklar';

    protected static ?string $modelLabel = 'Olanak';

    protected static ?string $pluralModelLabel = 'Olanaklar';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('name')->label('Olanak Adı')->required()->maxLength(255),
                    Forms\Components\TextInput::make('icon')
                        ->label('İkon (heroicon adı)')
                        ->placeholder('heroicon-o-sun'),
                    Forms\Components\Textarea::make('description')
                        ->label('Açıklama')->columnSpanFull()->rows(2),
                    Forms\Components\TextInput::make('sort_order')->label('Sıra')->numeric()->default(0),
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
                Tables\Columns\TextColumn::make('name')->label('Olanak')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('icon')->label('İkon')->badge()->color('gray'),
                Tables\Columns\TextColumn::make('description')->label('Açıklama')->limit(50),
                Tables\Columns\IconColumn::make('is_active')->label('Yayında')->boolean(),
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
            'index' => Pages\ListAmenities::route('/'),
            'create' => Pages\CreateAmenity::route('/create'),
            'edit' => Pages\EditAmenity::route('/{record}/edit'),
        ];
    }
}
