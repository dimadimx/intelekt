<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Models\History;
use App\Support\Coordinates;
use App\Support\Phone;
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

    public function store(Request $request)
    {
        $request->validate([
            'phone' => 'required',
            'date' => 'nullable|date',
            'rings' => 'nullable|integer|min:0',
            'duration' => 'nullable|integer|min:0',
            'coordinates' => 'required',
            'file' => 'required|file|max:51200',
        ]);

        $phone = Phone::normalize($request->input('phone'));
        if ($phone === null) {
            return $this->sendError('Phone must be a Ukrainian number, stored as 380XXXXXXXXX.', 422);
        }

        $coordinates = Coordinates::normalize($request->input('coordinates'));
        if ($coordinates === null) {
            return $this->sendError('Coordinates must be latitude,longitude.', 422);
        }

        $file = $request->file('file');
        $extension = strtolower($file->getClientOriginalExtension());
        $allowed = ['mp3', 'wav', 'ogg', 'm4a', 'aac', 'amr', '3gp', '3gpp', 'webm', 'mp4', 'gsm', 'opus'];
        if (!in_array($extension, $allowed, true)) {
            return $this->sendError('The file must be an audio recording.', 422);
        }

        $path = $file->store('calls', 'local');

        try {
            $history = History::create([
                'user_id' => $request->user()->id,
                'phone' => $phone,
                'date' => $request->input('date') ?: now(),
                'rings' => (int) $request->input('rings'),
                'duration' => (int) $request->input('duration'),
                'file_path' => $path,
                'file_name' => $file->getClientOriginalName(),
                'file_mime' => $file->getMimeType() ?: $file->getClientMimeType(),
                'file_size' => $file->getSize(),
                'coordinates' => $coordinates,
            ]);
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($path);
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
