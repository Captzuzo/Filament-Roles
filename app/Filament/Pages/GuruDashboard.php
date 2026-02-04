<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class GuruDashboard extends Page
{
    protected static string $view = 'filament.pages.guru-dashboard';
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationGroup = 'Laporan';

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->check() && auth()->user()->hasRole('guru');
    }
}
