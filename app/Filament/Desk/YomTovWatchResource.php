<?php

namespace App\Filament\Desk;

use App\Filament\Desk\YomTovWatchResource\Pages;
use App\Models\YomTovWatch;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class YomTovWatchResource extends Resource
{
    protected static ?string $model = YomTovWatch::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationLabel = 'Countdown';

    protected static ?string $modelLabel = 'Holiday Countdown';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('festival_name')->label('Festival')->required()->maxLength(180),
                Forms\Components\DatePicker::make('starts_on')->label('Starts'),
                Forms\Components\TextInput::make('city_name')->label('Candle city')->required()->maxLength(180),
                Forms\Components\TextInput::make('days_left')->label('Days left')->numeric(),
                Forms\Components\Toggle::make('ready')->label('Ready'),
                Forms\Components\TextInput::make('menu_gap')->label('Still to cook')->required()->maxLength(180),
                Forms\Components\Textarea::make('prep')->label('Preparation')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('festival_name')->label('Festival')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('starts_on')->label('Starts')->date()->sortable(),
                Tables\Columns\TextColumn::make('city_name')->label('Candle city')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('days_left')->label('Days left')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('ready')->label('Ready')->boolean(),
                Tables\Columns\TextColumn::make('menu_gap')->label('Still to cook')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('prep')->label('Preparation')->limit(40)->toggleable(),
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
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
