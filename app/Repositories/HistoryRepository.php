<?php

namespace App\Repositories;

use App\Models\History;

class HistoryRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'phone',
        'type',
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

    public function paginateForUser($userId, $perPage = 50)
    {
        return $this->model->newQuery()
            ->where('user_id', $userId)
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    public function findForUser($id, $userId)
    {
        return $this->model->newQuery()
            ->where('id', $id)
            ->where('user_id', $userId)
            ->first();
    }

    public function findDuplicate($userId, $phone, $date)
    {
        return $this->model->newQuery()
            ->where('user_id', $userId)
            ->where('phone', $phone)
            ->where('date', $date)
            ->first();
    }

    public function attachFile(History $history, array $attributes)
    {
        $history->forceFill($attributes)->save();

        return $history->fresh() ?? $history;
    }
}
