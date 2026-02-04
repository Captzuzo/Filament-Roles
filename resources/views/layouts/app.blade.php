<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'E-Learning Sekolah')</title>
    @if (class_exists(\Livewire\Livewire::class))
        @livewireStyles
    @endif
</head>

<body>
    <header>
        <a href="/">E-Learning</a>
        @auth
            <form method="POST" action="{{ route('logout') }}" style="display:inline">@csrf<button
                    type="submit">Logout</button></form>
        @endauth
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <small>© {{ date('Y') }} E-Learning</small>
    </footer>

    @if (class_exists(\Livewire\Livewire::class))
        @livewireScripts
    @endif
</body>

</html>
