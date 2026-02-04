<?php

namespace App\Filament\Resources\KelasResource;

use App\Filament\Resources\KelasResource\Pages;
use App\Models\Kelas;
use App\Models\Jurusan;
use App\Models\Guru;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;

class KelasResource extends Resource
{
    protected static ?string $model = Kelas::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationGroup = 'Master Data';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('jurusan_id')
                    ->label('Jurusan')
                    ->options(Jurusan::all()->pluck('nama', 'id'))
                    ->required(),

                TextInput::make('nama_kelas')->required()->label('Nama Kelas'),

                TextInput::make('tingkat')->required()->label('Tingkat'),

                Select::make('wali_kelas_id')
                    ->label('Wali Kelas')
                    ->options(Guru::all()->pluck('nama', 'id'))
                    ->nullable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->sortable(),
                TextColumn::make('jurusan.nama')->label('Jurusan'),
                TextColumn::make('nama_kelas')->label('Kelas')->sortable()->searchable(),
                TextColumn::make('tingkat')->label('Tingkat'),
                TextColumn::make('waliKelas.nama')->label('Wali Kelas')->nullable(),
                TextColumn::make('created_at')->dateTime()->label('Dibuat'),
            ])
            ->filters([

            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKelas::route('/'),
            'create' => Pages\CreateKelas::route('/create'),
            'edit' => Pages\EditKelas::route('/{record}/edit'),
        ];
    }
}
