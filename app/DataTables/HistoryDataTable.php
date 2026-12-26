<?php

namespace App\DataTables;

use App\Models\History;
use App\Support\Phone;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Services\DataTable;

class HistoryDataTable extends DataTable
{
    public function dataTable($query)
    {
        $dataTable = new EloquentDataTable($query);

        return $dataTable
            ->addColumn('action', 'histories.datatables_actions')
            ->editColumn('phone', function (History $history) {
                return Phone::format($history->phone);
            })
            ->editColumn('type', function (History $history) {
                return $history->type;
            })
            ->editColumn('date', function (History $history) {
                return optional($history->date)->format('d-m-Y H:i:s');
            })
            ->editColumn('duration', function (History $history) {
                return $history->durationHuman();
            })
            ->editColumn('user_id', function (History $history) {
                return $history->user ? e($history->user->name) : '';
            })
            ->addColumn('file', function (History $history) {
                return '<a href="'.route('histories.file', $history->id).'">'.e($history->file_name).'</a>';
            })
            ->filterColumn('date', function ($query, $keyword) {
                $query->whereRaw("DATE_FORMAT(date,'%d-%m-%Y %H:%i:%s') like ?", ["%$keyword%"]);
            })
            ->filterColumn('phone', function ($query, $keyword) {
                $digits = preg_replace('/\D+/', '', $keyword);
                $query->where('phone', 'like', '%'.($digits !== '' ? $digits : $keyword).'%');
            })
            ->filterColumn('user_id', function ($query, $keyword) {
                $query->whereHas('user', function ($userQuery) use ($keyword) {
                    $userQuery->where('name', 'like', "%$keyword%");
                });
            })
            ->rawColumns(['file', 'action']);
    }

    public function query(History $model)
    {
        return $model->newQuery()
            ->with('user')
            ->where('user_id', Auth::id())
            ->select('histories.*');
    }

    public function html()
    {
        return $this->builder()
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->addAction(['width' => '80px', 'printable' => false])
            ->parameters([
                'dom' => 'Bfrtip',
                'stateSave' => true,
                'order' => [[0, 'desc']],
                'buttons' => [
                    ['extend' => 'export', 'className' => 'btn btn-default btn-sm no-corner'],
                    ['extend' => 'print', 'className' => 'btn btn-default btn-sm no-corner'],
                    ['extend' => 'reset', 'className' => 'btn btn-default btn-sm no-corner'],
                    ['extend' => 'reload', 'className' => 'btn btn-default btn-sm no-corner'],
                ],
                'initComplete' => 'function () {
                  this.api().columns().every(function () {
                    var column = this;
                    var input = document.createElement("input");
                    $(input).
                      appendTo($(column.footer()).empty()).
                      on(\'change\', function () {
                        column.search($(this).val(), false, false, true).draw();
                      });
                  });
                }',
            ]);
    }

    protected function getColumns()
    {
        return [
            'id',
            'phone' => ['title' => 'Phone'],
            'type' => ['title' => 'Type'],
            'date' => ['title' => 'Date'],
            'rings' => ['title' => 'Rings'],
            'duration' => ['title' => 'Duration'],
            'coordinates' => ['title' => 'Coordinates'],
            'user_id' => ['title' => 'User'],
            'file' => ['title' => 'File', 'orderable' => false, 'searchable' => false],
        ];
    }

    protected function filename(): string
    {
        return 'historiesdatatable_'.time();
    }
}
