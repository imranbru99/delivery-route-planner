<?php

namespace App\Filament\Books;

use App\Filament\Books\DeliveryRoutePlannerRecordResource\Pages;
use App\Models\DeliveryRoutePlannerRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DeliveryRoutePlannerRecordResource extends Resource
{
    protected static ?string $model = DeliveryRoutePlannerRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Delivery Route Planner';

    protected static ?string $modelLabel = 'Delivery Route Planner';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('stop_name')->label('Stop')->required()->maxLength(180),
                Forms\Components\TextInput::make('route_code')->label('Route')->required()->maxLength(180),
                Forms\Components\DateTimePicker::make('window_start')->label('Window start'),
                Forms\Components\TextInput::make('ticket_no')->label('Ticket')->required()->maxLength(180),
                Forms\Components\Toggle::make('allergy_flag')->label('Allergy'),
                Forms\Components\TextInput::make('money_amount')->label('Amount')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('stop_name')->label('Stop')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('route_code')->label('Route')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('window_start')->label('Window start')->date()->sortable(),
                Tables\Columns\TextColumn::make('ticket_no')->label('Ticket')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('allergy_flag')->label('Allergy')->boolean(),
                Tables\Columns\TextColumn::make('money_amount')->label('Amount')->searchable()->sortable(),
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
