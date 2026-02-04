<?php

namespace App\Filament\Resources\TugasPengumpulanResource\Pages;

use App\Filament\Resources\TugasPengumpulanResource\TugasPengumpulanResource;
use Filament\Resources\Pages\ListRecords;

use Illuminate\Database\Eloquent\Builder;

class ListTugasPengumpulans extends ListRecords
{
    protected static string $resource = TugasPengumpulanResource::class;

    protected function getTableQuery(): ?Builder
    {
        $query = parent::getTableQuery();

        if ($tugasId = request()->query('related_tugas_id')) {
            $query->where('tugas_id', $tugasId);
        }

        return $query;
    }
}
