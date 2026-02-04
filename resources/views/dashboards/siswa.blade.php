@extends('layouts.app')

@section('content')
    <h2>Dashboard Siswa</h2>
    <p>Halo, {{ auth()->user()->name }} — ini area siswa untuk mengakses materi, tugas, dan melihat nilai.</p>
@endsection
