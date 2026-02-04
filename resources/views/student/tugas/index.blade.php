@extends('layouts.app')

@section('content')
    <div class="container">
        <h1 class="mb-4">Tugas untuk Kelas Anda</h1>

        @foreach ($tugas as $t)
            <div class="card mb-3">
                <div class="card-body">
                    <h5>{{ $t->judul }}</h5>
                    <p class="text-muted">{{ $t->mapel->nama_mapel }} — {{ $t->guru->nama }}</p>
                    <p>{{ Str::limit($t->deskripsi, 200) }}</p>
                    <a href="{{ route('siswa.tugas.show', $t) }}" class="btn btn-primary">Lihat &amp; Kerjakan</a>
                </div>
            </div>
        @endforeach

        {{ $tugas->links() }}
    </div>
@endsection
