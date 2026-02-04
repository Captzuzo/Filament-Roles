<?php

namespace App\Filament\Resources\MateriResource;

use App\Filament\Resources\MateriResource\Pages;
use App\Models\Materi;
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

class MateriResource extends Resource
{
    protected static ?string $model = Materi::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'E-Learning';

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->check() && auth()->user()->can('manage materi');
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Select::make('guru_id')->label('Pengajar')->options(Guru::all()->pluck('nama','id'))->required(),
            Select::make('mapel_id')->label('Mata Pelajaran')->options(MataPelajaran::all()->pluck('nama_mapel','id'))->required(),
            Select::make('kelas_id')->label('Kelas')->options(Kelas::all()->pluck('nama_kelas','id'))->required(),
            TextInput::make('judul')->required(),
            Textarea::make('deskripsi')->rows(4),
            TextInput::make('link')->url()->nullable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('judul')->searchable()->label('Judul'),
            TextColumn::make('guru.nama')->label('Pengajar'),
            TextColumn::make('mapel.nama_mapel')->label('Mapel'),
            TextColumn::make('kelas.nama_kelas')->label('Kelas'),
            TextColumn::make('published_at')->dateTime()->label('Dipublikasikan'),
        ])->filters([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMateris::route('/'),
            'create' => Pages\CreateMateri::route('/create'),
            'edit' => Pages\EditMateri::route('/{record}/edit'),
        ];
    }
}
