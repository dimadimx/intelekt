<?php

namespace App\Http\Controllers;

use App\DataTables\HistoryDataTable;
use App\Models\History;
use App\Repositories\HistoryRepository;
use Flash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class HistoryController extends AppBaseController
{
    /** @var HistoryRepository */
    private $historyRepository;

    public function __construct(HistoryRepository $historyRepo)
    {
        $this->historyRepository = $historyRepo;
    }

    public function index(HistoryDataTable $historyDataTable)
    {
        return $historyDataTable->render('histories.index');
    }

    public function show($id)
    {
        $history = $this->historyRepository->find($id);

        if (empty($history) || $history->user_id != Auth::id()) {
            Flash::error('History not found');

            return redirect(route('histories.index'));
        }

        return view('histories.show')->with('history', $history);
    }

    public function file($id)
    {
        /** @var History|null $history */
        $history = $this->historyRepository->find($id);

        if (empty($history) || $history->user_id != Auth::id() || !$history->file_path || !Storage::disk('local')->exists($history->file_path)) {
            Flash::error('File not found');

            return redirect(route('histories.index'));
        }

        return Storage::disk('local')->response(
            $history->file_path,
            $history->file_name,
            ['Content-Type' => $history->file_mime ?: 'application/octet-stream']
        );
    }
}
