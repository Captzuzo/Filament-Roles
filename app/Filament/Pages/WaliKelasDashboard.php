<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class WaliKelasDashboard extends Page
{
    protected static string $view = 'filament.pages.wali-kelas-dashboard';
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationGroup = 'Laporan';

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->check() && auth()->user()->hasRole('wali_kelas');
    }
}
