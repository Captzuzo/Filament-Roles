@php
    $roleUrl = route('filament.resources.roles.index');
    $permUrl = route('filament.resources.permissions.index');
@endphp

<x-filament::page>
    <div class="filament-page-heading">
        <h1 class="text-2xl font-bold">Role & Permission Manager</h1>
        <p class="text-sm text-muted-foreground">Quick links and utilities to manage roles and permissions.</p>
    </div>

    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="card p-4">
            <h2 class="font-semibold">Manage Roles</h2>
            <p class="text-sm text-muted-foreground">Create, edit or delete roles and assign permissions.</p>
            <div class="mt-4">
                <a href="{{ $roleUrl }}" class="filament-button filament-primary">Open Roles</a>
            </div>
        </div>

        <div class="card p-4">
            <h2 class="font-semibold">Manage Permissions</h2>
            <p class="text-sm text-muted-foreground">Create new permissions or audit existing ones.</p>
            <div class="mt-4">
                <a href="{{ $permUrl }}" class="filament-button">Open Permissions</a>
            </div>
        </div>

        <div class="card p-4 md:col-span-2">
            <h2 class="font-semibold">Utilities</h2>
            <p class="text-sm text-muted-foreground">Reset default role→permission mappings (idempotent).</p>
            <div class="mt-4 flex items-center gap-3">
                <form method="post" action="{{ route('admin.roles.seed-defaults') }}" onsubmit="return confirm('Re-seed default roles & permissions? This will re-sync default permissions for built-in roles.');">
                    @csrf
                    <button type="submit" class="filament-button filament-danger">Re-seed defaults</button>
                </form>

                <a href="{{ $roleUrl }}" class="filament-button">Open Roles</a>
                <a href="{{ $permUrl }}" class="filament-button">Open Permissions</a>
            </div>
        </div>
    </div>
</x-filament::page>
