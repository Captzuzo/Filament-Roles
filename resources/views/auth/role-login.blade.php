<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login - {{ ucfirst($role) }}</title>
</head>

<body>
    <h1>Login {{ ucfirst($role) }}</h1>

    @if ($errors->any())
        <div style="color:maroon">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login.role.attempt', $role) }}">
        @csrf
        <input type="hidden" name="role" value="{{ $role }}">

        <div>
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>
        </div>

        <div>
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required>
        </div>

        <div>
            <button type="submit">Masuk</button>
        </div>
    </form>

    <p>Login sebagai: <a href="/login/admin">Admin</a> · <a href="/login/guru">Guru</a> · <a
            href="/login/siswa">Siswa</a></p>
</body>

</html>
