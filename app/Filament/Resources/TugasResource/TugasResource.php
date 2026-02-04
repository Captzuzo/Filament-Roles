<?php

namespace App\Filament\Resources\TugasResource;

use App\Filament\Resources\TugasResource\Pages;
use App\Models\Tugas;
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
use Filament\Forms\Components\Textarea;

class TugasResource extends Resource
{
    protected static ?string $model = Tugas::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationGroup = 'E-Learning';

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->check() && auth()->user()->can('manage tugas');
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Select::make('guru_id')->label('Pengajar')->options(Guru::all()->pluck('nama','id'))->required(),
            Select::make('mapel_id')->label('Mata Pelajaran')->options(MataPelajaran::all()->pluck('nama_mapel','id'))->required(),
            Select::make('kelas_id')->label('Kelas')->options(Kelas::all()->pluck('nama_kelas','id'))->required(),
            TextInput::make('judul')->required(),
            Textarea::make('deskripsi')->rows(4),
            Forms\Components\DateTimePicker::make('deadline')->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('judul')->searchable()->label('Judul'),
            TextColumn::make('guru.nama')->label('Pengajar'),
            TextColumn::make('mapel.nama_mapel')->label('Mapel'),
            TextColumn::make('kelas.nama_kelas')->label('Kelas'),
            TextColumn::make('deadline')->dateTime()->label('Deadline'),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTugass::route('/'),
            'create' => Pages\CreateTugas::route('/create'),
            'edit' => Pages\EditTugas::route('/{record}/edit'),
        ];
    }
}
