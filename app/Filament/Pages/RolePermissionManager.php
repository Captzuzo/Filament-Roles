<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class RolePermissionManager extends Page
{
    protected static ?string $view = 'filament.pages.role-permission-manager';

    protected static ?string $navigationIcon = 'heroicon-o-shield-check';
    protected static ?string $navigationGroup = 'Setting';
    protected static ?int $navigationSort = 1;

    public static function canView(): bool
    {
        $user = auth()->user();

        return $user && ($user->can('manage roles') || $user->can('manage permissions') || $user->hasRole('superadmin'));
    }
}
