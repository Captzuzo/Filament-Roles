<?php

namespace App\Filament\Resources\UjianResource;

use App\Filament\Resources\UjianResource\Pages;
use App\Models\Ujian;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;

class UjianResource extends Resource
{
    protected static ?string $model = Ujian::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'E-Learning';

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->check() && auth()->user()->can('manage ujian');
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Select::make('guru_id')->label('Pengajar')->options(Guru::all()->pluck('nama','id'))->required(),
            Select::make('mapel_id')->label('Mata Pelajaran')->options(MataPelajaran::all()->pluck('nama_mapel','id'))->required(),
            Select::make('kelas_id')->label('Kelas')->options(Kelas::all()->pluck('nama_kelas','id'))->required(),
            TextInput::make('judul')->required(),
            TextInput::make('durasi')->numeric()->help('Durasi (menit)')->required(),
            Forms\Components\DateTimePicker::make('mulai')->required(),
            Forms\Components\DateTimePicker::make('selesai')->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('judul')->searchable(),
            TextColumn::make('guru.nama')->label('Pengajar'),
            TextColumn::make('mapel.nama_mapel')->label('Mapel'),
            TextColumn::make('kelas.nama_kelas')->label('Kelas'),
            TextColumn::make('mulai')->dateTime()->label('Mulai'),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUjians::route('/'),
            'create' => Pages\CreateUjian::route('/create'),
            'edit' => Pages\EditUjian::route('/{record}/edit'),
        ];
    }
}
