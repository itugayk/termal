<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TreatmentResource\Pages;
use App\Models\Treatment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TreatmentResource extends Resource
{
    protected static ?string $model = Treatment::class;

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';

    protected static ?string $navigationGroup = 'Termal & Wellness';

    protected static ?string $navigationLabel = 'Termal & Spa Hizmetleri';

    protected static ?string $modelLabel = 'Hizmet';

    protected static ?string $pluralModelLabel = 'Termal & Spa Hizmetleri';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->label('Hizmet Adı')->required()
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (Forms\Set $set, ?string $state) => $set('slug', \Illuminate\Support\Str::slug((string) $state)))
                        ->maxLength(255),
                    Forms\Components\TextInput::make('slug')
                        ->label('URL (slug)')->required()->unique(ignoreRecord: true),
                    Forms\Components\Select::make('category')
                        ->label('Kategori')->options(Treatment::CATEGORIES)->required(),
                    Forms\Components\TextInput::make('icon')
                        ->label('İkon (heroicon adı)')
                        ->placeholder('heroicon-o-sparkles')
                        ->helperText('Örn: heroicon-o-sun, heroicon-o-fire'),
                    Forms\Components\TextInput::make('short_description')
                        ->label('Kısa Açıklama')->columnSpanFull()->maxLength(255),
                    Forms\Components\Textarea::make('description')
                        ->label('Açıklama')->columnSpanFull()->rows(3),
                    Forms\Components\TextInput::make('price')
                        ->label('Fiyat (₺)')->numeric()->minValue(0)->prefix('₺')
                        ->helperText('Boş bırakırsanız "dahil / ücretsiz" gösterilir'),
                    Forms\Components\TextInput::make('duration_min')
                        ->label('Süre (dk)')->numeric()->minValue(0)->suffix('dk'),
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
                Tables\Columns\TextColumn::make('name')->label('Hizmet')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('category')
                    ->label('Kategori')->badge()
                    ->formatStateUsing(fn (string $state) => Treatment::CATEGORIES[$state] ?? $state),
                Tables\Columns\TextColumn::make('duration_min')->label('Süre')
                    ->formatStateUsing(fn ($state) => $state ? "{$state} dk" : '—'),
                Tables\Columns\TextColumn::make('price')->label('Fiyat')
                    ->formatStateUsing(fn ($state) => $state ? '₺'.number_format((float) $state, 0, ',', '.') : 'Dahil')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')->label('Yayında')->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')->label('Kategori')->options(Treatment::CATEGORIES),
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
            'index' => Pages\ListTreatments::route('/'),
            'create' => Pages\CreateTreatment::route('/create'),
            'edit' => Pages\EditTreatment::route('/{record}/edit'),
        ];
    }
}
