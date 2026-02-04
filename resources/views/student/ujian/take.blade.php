@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>{{ $ujian->judul }}</h1>
        <p>Durasi: {{ $ujian->durasi }} menit — Berakhir: {{ $ujian->selesai->format('d M Y H:i') }}</p>

        <form method="post" action="{{ route('siswa.ujian.submit', $ujian) }}">
            @csrf

            @foreach ($ujian->soal as $qs)
                @php($bank = $qs->bankSoal)
                <div class="card mb-3 p-3">
                    <div class="fw-bold">{!! nl2br(e($bank->pertanyaan)) !!}</div>

                    @if ($bank->tipe_soal === 'pg')
                        <div class="mt-2">
                            @foreach (['opsi_a', 'opsi_b', 'opsi_c', 'opsi_d'] as $opt)
                                @if ($bank->$opt)
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="answers[{{ $bank->id }}]"
                                            value="{{ $bank->$opt }}" id="ans-{{ $bank->id }}-{{ $opt }}">
                                        <label class="form-check-label"
                                            for="ans-{{ $bank->id }}-{{ $opt }}">{{ $bank->$opt }}</label>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @else
                        <textarea name="answers[{{ $bank->id }}]" class="form-control" rows="4"></textarea>
                    @endif
                </div>
            @endforeach

            <button class="btn btn-primary">Submit Ujian</button>
        </form>
    </div>
@endsection
