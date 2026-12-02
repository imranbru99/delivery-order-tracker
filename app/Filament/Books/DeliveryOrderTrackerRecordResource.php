<?php

namespace App\Filament\Books;

use App\Filament\Books\DeliveryOrderTrackerRecordResource\Pages;
use App\Models\DeliveryOrderTrackerRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DeliveryOrderTrackerRecordResource extends Resource
{
    protected static ?string $model = DeliveryOrderTrackerRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Delivery Order Tracker';

    protected static ?string $modelLabel = 'Delivery Order Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('stop_name')->label('Stop')->required()->maxLength(180),
                Forms\Components\TextInput::make('route_code')->label('Route')->required()->maxLength(180),
                Forms\Components\DateTimePicker::make('window_start')->label('Window start'),
                Forms\Components\Toggle::make('pod_captured')->label('Proof captured'),
                Forms\Components\Toggle::make('allergy_flag')->label('Allergy'),
                Forms\Components\Select::make('priority_band')->label('Priority')->options(['low' => 'Low', 'normal' => 'Normal', 'high' => 'High', 'urgent' => 'Urgent'])->required(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('stop_name')->label('Stop')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('route_code')->label('Route')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('window_start')->label('Window start')->date()->sortable(),
                Tables\Columns\IconColumn::make('pod_captured')->label('Proof captured')->boolean(),
                Tables\Columns\IconColumn::make('allergy_flag')->label('Allergy')->boolean(),
                Tables\Columns\TextColumn::make('priority_band')->label('Priority')->badge()->searchable(),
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
