<?php

namespace App\Filament\Resources\GuruResource;

use App\Filament\Resources\GuruResource\Pages;
use App\Models\Guru;
use App\Models\User;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;

class GuruResource extends Resource
{
    protected static ?string $model = Guru::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationGroup = 'Master Data';

    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('nip')->label('NIP')->required(),
            TextInput::make('nama')->label('Nama')->required(),
            TextInput::make('email')->label('Email')->email()->required(),
            Select::make('user_id')
                ->label('Akun (User)')
                ->options(User::whereHas('roles', function($q){ $q->where('name','guru'); })->pluck('name','id'))
                ->searchable()
                ->nullable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('id'),
            TextColumn::make('nip')->label('NIP')->searchable(),
            TextColumn::make('nama')->label('Nama')->searchable(),
            TextColumn::make('email')->label('Email')->searchable(),
            TextColumn::make('created_at')->dateTime()->label('Dibuat'),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGurus::route('/'),
            'create' => Pages\CreateGuru::route('/create'),
            'edit' => Pages\EditGuru::route('/{record}/edit'),
        ];
    }
}
