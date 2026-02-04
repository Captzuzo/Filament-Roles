<?php

namespace App\Filament\Resources\NilaiResource;

use App\Filament\Resources\NilaiResource\Pages;
use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\MataPelajaran;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;

class NilaiResource extends Resource
{
    protected static ?string $model = Nilai::class;

    protected static ?string $navigationIcon = 'heroicon-o-chart-pie';
    protected static ?string $navigationGroup = 'Akademik';

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->check() && (auth()->user()->can('input nilai') || auth()->user()->can('rekap nilai'));
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Select::make('siswa_id')->label('Siswa')->options(Siswa::all()->pluck('nama','id'))->required(),
            Select::make('mapel_id')->label('Mapel')->options(MataPelajaran::all()->pluck('nama_mapel','id'))->required(),
            Select::make('semester_id')->label('Semester')->relationship('semester','nama_semester')->required(),
            TextInput::make('nilai_tugas')->numeric()->default(0),
            TextInput::make('nilai_ujian')->numeric()->default(0),
            TextInput::make('total')->numeric()->default(0),
            TextInput::make('huruf')->nullable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('siswa.nama')->label('Siswa'),
            TextColumn::make('mapel.nama_mapel')->label('Mapel'),
            TextColumn::make('semester.nama_semester')->label('Semester'),
            TextColumn::make('total')->label('Total'),
            TextColumn::make('huruf')->label('Huruf'),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNilais::route('/'),
            'create' => Pages\CreateNilai::route('/create'),
            'edit' => Pages\EditNilai::route('/{record}/edit'),
        ];
    }
}
