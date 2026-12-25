<?php

namespace App\Repositories;

use App\Models\History;

class HistoryRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'phone',
        'date',
        'rings',
        'duration',
        'coordinates',
        'user_id',
    ];

    public function getFieldsSearchable()
    {
        return $this->fieldSearchable;
    }

    public function model()
    {
        return History::class;
    }
}
