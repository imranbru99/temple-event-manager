<?php

namespace App\Filament\Desk;

use App\Filament\Desk\TempleEventResource\Pages;
use App\Models\TempleEvent;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TempleEventResource extends Resource
{
    protected static ?string $model = TempleEvent::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Events';

    protected static ?string $modelLabel = 'Temple Event Manager';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('program_name')->label('Program')->required()->maxLength(180),
                Forms\Components\DateTimePicker::make('meets_on')->label('When'),
                Forms\Components\TextInput::make('hall_name')->label('Hall')->required()->maxLength(180),
                Forms\Components\TextInput::make('priest_name')->label('Priest')->required()->maxLength(180),
                Forms\Components\TextInput::make('expected')->label('Expected')->numeric(),
                Forms\Components\Toggle::make('confirmed')->label('Confirmed'),
                Forms\Components\Textarea::make('plan')->label('Plan')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('program_name')->label('Program')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('meets_on')->label('When')->date()->sortable(),
                Tables\Columns\TextColumn::make('hall_name')->label('Hall')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('priest_name')->label('Priest')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('expected')->label('Expected')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('confirmed')->label('Confirmed')->boolean(),
                Tables\Columns\TextColumn::make('plan')->label('Plan')->limit(40)->toggleable(),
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
