<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TestimonialResource\Pages;
use App\Models\Testimonial;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TestimonialResource extends Resource
{
    protected static ?string $model = Testimonial::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-bottom-center-text';

    protected static ?string $navigationGroup = 'İçerik';

    protected static ?string $navigationLabel = 'Misafir Yorumları';

    protected static ?string $modelLabel = 'Yorum';

    protected static ?string $pluralModelLabel = 'Misafir Yorumları';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('guest_name')->label('Misafir Adı')->required()->maxLength(255),
                    Forms\Components\TextInput::make('location')->label('Şehir / Konum')->maxLength(255),
                    Forms\Components\Select::make('rating')
                        ->label('Puan')
                        ->options([5 => '★★★★★ (5)', 4 => '★★★★ (4)', 3 => '★★★ (3)', 2 => '★★ (2)', 1 => '★ (1)'])
                        ->default(5)->required(),
                    Forms\Components\TextInput::make('experience')
                        ->label('Deneyim / Program')
                        ->placeholder('Örn: Detoks Programı')->maxLength(255),
                    Forms\Components\Textarea::make('comment')->label('Yorum')->required()->rows(4)->columnSpanFull(),
                    Forms\Components\TextInput::make('sort_order')->label('Sıra')->numeric()->default(0),
                    Forms\Components\Group::make([
                        Forms\Components\Toggle::make('is_featured')->label('Öne Çıkan')->default(false),
                        Forms\Components\Toggle::make('is_active')->label('Yayında')->default(true),
                    ]),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                Tables\Columns\TextColumn::make('guest_name')->label('Misafir')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('location')->label('Konum')->toggleable(),
                Tables\Columns\TextColumn::make('rating')->label('Puan')
                    ->formatStateUsing(fn ($state) => str_repeat('★', (int) $state)),
                Tables\Columns\TextColumn::make('experience')->label('Deneyim')->limit(30),
                Tables\Columns\IconColumn::make('is_featured')->label('Öne Çıkan')->boolean(),
                Tables\Columns\IconColumn::make('is_active')->label('Yayında')->boolean(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_featured')->label('Öne Çıkan'),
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
            'index' => Pages\ListTestimonials::route('/'),
            'create' => Pages\CreateTestimonial::route('/create'),
            'edit' => Pages\EditTestimonial::route('/{record}/edit'),
        ];
    }
}
