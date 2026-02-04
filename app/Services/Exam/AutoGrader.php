<?php

namespace App\Services\Exam;

use App\Models\Ujian;
use App\Models\UjianJawaban;
use App\Models\BankSoal;
use App\Models\Nilai;
use App\Models\Siswa;

class AutoGrader
{
    /**
     * Grade all MCQ answers for a given ujian and siswa, persist skor and update Nilai.
     */
    public function gradeUjianForStudent(Ujian $ujian, Siswa $siswa): void
    {
        $soalIds = $ujian->soal()->pluck('bank_soal_id')->all();

        $totalScore = 0;
        $totalWeight = 0;

        foreach ($soalIds as $bankSoalId) {
            $bank = BankSoal::find($bankSoalId);
            if (! $bank) continue;

            $jawaban = UjianJawaban::where('ujian_id', $ujian->id)->where('siswa_id', $siswa->id)->where('bank_soal_id', $bank->id)->first();
            if (! $jawaban) continue;

            if ($bank->tipe_soal === 'pg') {
                $isCorrect = trim(strtolower($jawaban->jawaban)) === trim(strtolower($bank->jawaban_benar));
                $jawaban->benar = $isCorrect;
                $jawaban->skor = $isCorrect ? $bank->bobot : 0;
                $jawaban->save();

                $totalScore += $jawaban->skor ?? 0;
                $totalWeight += $bank->bobot;
            }
        }

        // persist summary into nilais table (simple aggregation)
        if ($totalWeight > 0) {
            $percent = (int) round(($totalScore / $totalWeight) * 100);

            $nilai = Nilai::updateOrCreate([
                'siswa_id' => $siswa->id,
                'mapel_id' => $ujian->mapel_id,
                'semester_id' => \DB::table('semesters')->where('aktif', true)->value('id') ?? 1,
            ], [
                'nilai_ujian' => $percent,
                'total' => $percent, // placeholder: aggregation should include tugas
                'huruf' => $this->convertToLetter($percent),
            ]);
        }
    }

    private function convertToLetter(int $score): string
    {
        if ($score >= 85) return 'A';
        if ($score >= 70) return 'B';
        if ($score >= 55) return 'C';
        if ($score >= 40) return 'D';
        return 'E';
    }
}
