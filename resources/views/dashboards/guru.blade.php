@extends('layouts.app')

@section('content')
    <h2>Dashboard Guru</h2>
    <p>Selamat datang, {{ auth()->user()->name }} — Anda masuk sebagai <strong>Guru</strong>.</p>
@endsection
