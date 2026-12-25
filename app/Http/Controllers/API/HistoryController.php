<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Http\Requests\StoreHistoryRequest;
use App\Models\History;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HistoryController extends AppBaseController
{
    public function index(Request $request)
    {
        $histories = History::query()
            ->where('user_id', $request->user()->id)
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->paginate(50);

        $histories->getCollection()->transform(function (History $history) {
            return $this->payload($history);
        });

        return $this->sendResponse($histories, 'Histories retrieved.');
    }

    public function store(StoreHistoryRequest $request)
    {
        $phone = $request->input('phone');
        $coordinates = $request->input('coordinates');

        $file = $request->file('file');
        $path = null;
        $fileName = null;
        $fileMime = null;
        $fileSize = null;

        if ($file !== null) {
            $path = $file->store('calls', 'local');
            $fileName = $file->getClientOriginalName();
            $fileMime = $file->getMimeType() ?: $file->getClientMimeType();
            $fileSize = $file->getSize();
        }

        try {
            $history = History::create([
                'user_id' => $request->user()->id,
                'phone' => $phone,
                'date' => $request->input('date') ?: now(),
                'rings' => (int) ($request->input('rings') ?? 0),
                'duration' => (int) ($request->input('duration') ?? 0),
                'file_path' => $path,
                'file_name' => $fileName,
                'file_mime' => $fileMime,
                'file_size' => $fileSize,
                'coordinates' => $coordinates,
            ]);
        } catch (\Throwable $exception) {
            if ($path !== null) {
                Storage::disk('local')->delete($path);
            }
            throw $exception;
        }

        return $this->sendResponse($this->payload($history), 'History saved.');
    }

    public function file(Request $request, History $history)
    {
        if ($history->user_id !== $request->user()->id) {
            return $this->sendError('History not found.', 404);
        }

        if (!$history->file_path || !Storage::disk('local')->exists($history->file_path)) {
            return $this->sendError('File not found.', 404);
        }

        return Storage::disk('local')->download(
            $history->file_path,
            $history->file_name,
            ['Content-Type' => $history->file_mime ?: 'application/octet-stream']
        );
    }

    private function payload(History $history)
    {
        return [
            'id' => $history->id,
            'phone' => $history->phone,
            'date' => optional($history->date)->toDateTimeString(),
            'rings' => $history->rings,
            'duration' => $history->duration,
            'coordinates' => $history->coordinates,
            'file_name' => $history->file_name,
            'file_size' => $history->file_size,
        ];
    }
}
