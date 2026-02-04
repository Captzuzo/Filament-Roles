<?php

namespace App\Filament\Resources\AbsensiResource;

use App\Filament\Resources\AbsensiResource\Pages;
use App\Models\Absensi;
use App\Models\Siswa;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;

class AbsensiResource extends Resource
{
    protected static ?string $model = Absensi::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationGroup = 'Akademik';

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->check() && (auth()->user()->can('view absensi') || auth()->user()->can('rekap absensi'));
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Select::make('siswa_id')->label('Siswa')->options(Siswa::all()->pluck('nama','id'))->required(),
            DatePicker::make('tanggal')->required(),
            Select::make('status')->options(['hadir' => 'Hadir', 'izin' => 'Izin', 'alpha' => 'Alpha'])->required(),
            Forms\Components\Textarea::make('keterangan')->rows(2)->nullable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('siswa.nama')->label('Siswa'),
            TextColumn::make('tanggal')->date()->label('Tanggal'),
            TextColumn::make('status')->label('Status'),
            TextColumn::make('keterangan')->limit(40)->label('Keterangan'),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAbsensis::route('/'),
            'create' => Pages\CreateAbsensi::route('/create'),
            'edit' => Pages\EditAbsensi::route('/{record}/edit'),
        ];
    }
}
