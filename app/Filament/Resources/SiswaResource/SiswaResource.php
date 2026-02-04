<?php

namespace App\Filament\Resources\SiswaResource;

use App\Filament\Resources\SiswaResource\Pages;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Jurusan;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;

class SiswaResource extends Resource
{
    protected static ?string $model = Siswa::class;

    protected static ?string $navigationIcon = 'heroicon-o-user';
    protected static ?string $navigationGroup = 'Master Data';

    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('nis')->label('NIS')->required(),
            TextInput::make('nama')->label('Nama')->required(),
            Select::make('kelas_id')
                ->label('Kelas')
                ->options(Kelas::all()->pluck('nama_kelas','id'))
                ->required(),
            Select::make('jurusan_id')
                ->label('Jurusan')
                ->options(Jurusan::all()->pluck('nama','id'))
                ->required(),
            Select::make('jenis_kelamin')
                ->label('Jenis Kelamin')
                ->options(['L' => 'Laki-laki', 'P' => 'Perempuan'])
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('nis')->label('NIS')->searchable(),
            TextColumn::make('nama')->label('Nama')->searchable(),
            TextColumn::make('kelas.nama_kelas')->label('Kelas'),
            TextColumn::make('jurusan.nama')->label('Jurusan'),
            TextColumn::make('created_at')->dateTime()->label('Dibuat'),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSiswas::route('/'),
            'create' => Pages\CreateSiswa::route('/create'),
            'edit' => Pages\EditSiswa::route('/{record}/edit'),
        ];
    }
}
