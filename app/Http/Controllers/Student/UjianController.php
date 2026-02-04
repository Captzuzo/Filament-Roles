<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Ujian;
use App\Models\UjianJawaban;
use Illuminate\Http\Request;
use App\Services\Exam\AutoGrader;

class UjianController extends Controller
{
    public function index(Request $request)
    {
        $siswa = $request->user()->siswa;

        $ujians = Ujian::where('kelas_id', $siswa->kelas_id)->where('mulai', '<=', now())->where('selesai', '>=', now())->get();

        return view('student.ujian.index', compact('ujians'));
    }

    public function take(Request $request, Ujian $ujian)
    {
        $siswa = $request->user()->siswa;

        // ensure siswa belongs to class
        abort_unless($siswa->kelas_id === $ujian->kelas_id, 403);

        return view('student.ujian.take', compact('ujian'));
    }

    public function submit(Request $request, Ujian $ujian)
    {
        $request->validate([
            'answers' => 'required|array',
        ]);

        $siswa = $request->user()->siswa;

        foreach ($request->input('answers') as $bankSoalId => $answer) {
            UjianJawaban::updateOrCreate([
                'ujian_id' => $ujian->id,
                'siswa_id' => $siswa->id,
                'bank_soal_id' => $bankSoalId,
            ], [
                'jawaban' => is_array($answer) ? json_encode($answer) : $answer,
            ]);
        }

        // auto-grade MCQ
        $auto = new AutoGrader();
        $auto->gradeUjianForStudent($ujian, $siswa);

        return redirect()->route('siswa.ujian.index')->with('success', 'Ujian berhasil dikumpulkan.');
    }
}
