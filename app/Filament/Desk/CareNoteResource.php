<?php

namespace App\Filament\Desk;

use App\Filament\Desk\CareNoteResource\Pages;
use App\Models\CareNote;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CareNoteResource extends Resource
{
    protected static ?string $model = CareNote::class;

    protected static ?string $navigationIcon = 'heroicon-o-heart';

    protected static ?string $navigationLabel = 'Care';

    protected static ?string $modelLabel = 'Christian Counseling Notes';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('theme_word')->label('Theme')->required()->maxLength(180),
                Forms\Components\DatePicker::make('met_on')->label('Met'),
                Forms\Components\DatePicker::make('next_on')->label('Next meeting'),
                Forms\Components\TextInput::make('counselor')->label('Listener')->required()->maxLength(180),
                Forms\Components\Toggle::make('confidential')->label('Confidential'),
                Forms\Components\TextInput::make('session_no')->label('Session')->numeric(),
                Forms\Components\Textarea::make('care_note')->label('Pastoral note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('theme_word')->label('Theme')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('met_on')->label('Met')->date()->sortable(),
                Tables\Columns\TextColumn::make('next_on')->label('Next meeting')->date()->sortable(),
                Tables\Columns\TextColumn::make('counselor')->label('Listener')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('confidential')->label('Confidential')->boolean(),
                Tables\Columns\TextColumn::make('session_no')->label('Session')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('care_note')->label('Pastoral note')->limit(40)->toggleable(),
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
