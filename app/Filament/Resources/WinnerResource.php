<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WinnerResource\Pages;
use App\Models\Winner;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class WinnerResource extends Resource
{
    protected static ?string $model = Winner::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-trophy';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->required(),
                Select::make('competition_id')
                    ->relationship('competition', 'title')
                    ->searchable()
                    ->required(),
                TextInput::make('prize_name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('ticket_number')
                    ->required()
                    ->maxLength(255),
                DateTimePicker::make('announced_at')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Winner')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('competition.title')
                    ->label('Competition')
                    ->searchable()
                    ->sortable()
                    ->limit(25),
                TextColumn::make('prize_name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('ticket_number')
                    ->label('Ticket #')
                    ->sortable(),
                TextColumn::make('announced_at')
                    ->dateTime('j M Y, g:ia')
                    ->sortable(),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('announced_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWinners::route('/'),
        ];
    }
}
