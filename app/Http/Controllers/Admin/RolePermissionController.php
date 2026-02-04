<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class RolePermissionController extends Controller
{
    public function seedDefaults(Request $request)
    {
        if (! $request->user() || ! $request->user()->can('manage roles')) {
            abort(403);
        }

        // run the seeder idempotently
        Artisan::call('db:seed', [
            '--class' => 'Database\\Seeders\\RolePermissionSeeder',
            '--force' => true,
        ]);

        // refresh permission cache
        Artisan::call('permission:cache-reset');

        return back()->with('success', 'Default roles & permissions have been re-seeded.');
    }
}
