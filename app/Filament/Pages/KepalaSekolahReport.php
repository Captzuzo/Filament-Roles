<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class KepalaSekolahReport extends Page
{
    protected static string $view = 'filament.pages.kepala-sekolah-report';
    protected static ?string $navigationIcon = 'heroicon-o-chart-pie';
    protected static ?string $navigationGroup = 'Laporan';

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->check() && auth()->user()->hasRole('kepala_sekolah');
    }
}
