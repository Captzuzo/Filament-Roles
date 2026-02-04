<?php

namespace App\Filament\Resources\TugasPengumpulanResource;

use App\Filament\Resources\TugasPengumpulanResource\Pages;
use App\Models\TugasPengumpulan;
use App\Models\Tugas;
use App\Models\Siswa;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;

class TugasPengumpulanResource extends Resource
{
    protected static ?string $model = TugasPengumpulan::class;

    protected static ?string $navigationIcon = 'heroicon-o-inbox-stack';
    protected static ?string $navigationGroup = 'E-Learning';

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->check() && auth()->user()->can('grade tugas');
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('nilai')->numeric()->min(0)->max(100)->required(),
            Textarea::make('keterangan')->rows(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('tugas.judul')->label('Tugas')->wrap(),
            TextColumn::make('siswa.nama')->label('Siswa'),
            BadgeColumn::make('nilai')->label('Nilai')->colors([
                'secondary' => fn ($state): bool => $state === null,
                'danger' => fn ($state): bool => $state < 60,
                'warning' => fn ($state): bool => $state >= 60 && $state < 75,
                'success' => fn ($state): bool => $state >= 75,
            ]),
            TextColumn::make('dikumpulkan_pada')->dateTime()->label('Dikirim'),
        ])->filters([])->actions([
            Action::make('download')->label('Download')->url(fn (TugasPengumpulan $record): string => $record->file ? asset('storage/' . $record->file) : '#')->openUrlInNewTab(),
            Action::make('grade')->label('Beri Nilai')->action(function (TugasPengumpulan $record, array $data) {
                $record->nilai = $data['nilai'];
                $record->save();
            })->form([
                TextInput::make('nilai')->numeric()->required()->min(0)->max(100),
            ]),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTugasPengumpulans::route('/'),
            'edit' => Pages\EditTugasPengumpulan::route('/{record}/edit'),
        ];
    }
}
