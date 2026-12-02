<?php

namespace App\Filament\Desk;

use App\Filament\Desk\RandomPickResource\Pages;
use App\Models\RandomPick;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RandomPickResource extends Resource
{
    protected static ?string $model = RandomPick::class;

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';

    protected static ?string $navigationLabel = 'Picks';

    protected static ?string $modelLabel = 'Random Generator';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('list_name')->label('List')->required()->maxLength(180),
                Forms\Components\Textarea::make('options')->label('Options')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('picked')->label('Picked')->required()->maxLength(180),
                Forms\Components\DatePicker::make('on_date')->label('Date'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('list_name')->label('List')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('options')->label('Options')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('picked')->label('Picked')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('on_date')->label('Date')->date()->sortable(),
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
