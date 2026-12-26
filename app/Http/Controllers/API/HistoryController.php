<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Http\Requests\StoreHistoryRequest;
use App\Models\History;
use App\Repositories\HistoryRepository;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class HistoryController extends AppBaseController
{
    /** @var HistoryRepository */
    private $historyRepository;

    public function __construct(HistoryRepository $historyRepository)
    {
        $this->historyRepository = $historyRepository;
    }

    public function index(Request $request)
    {
        $histories = $this->historyRepository->paginateForUser($request->user()->id);

        $histories->getCollection()->transform(function (History $history) {
            return $this->payload($history);
        });

        return $this->sendResponse($histories, 'Histories retrieved.');
    }

    public function store(StoreHistoryRequest $request)
    {
        $userId = $request->user()->id;
        $phone = $request->input('phone');
        $type = $request->input('type');
        $date = $this->normalizeDate($request->input('date'));
        $coordinates = $request->input('coordinates');
        $file = $request->file('file');

        $existing = $this->historyRepository->findDuplicate($userId, $phone, $date);
        if ($existing !== null) {
            $existing = $this->attachFileIfMissing($existing, $file);

            return $this->sendResponse($this->payload($existing), 'History saved.');
        }

        $fileAttributes = $file !== null
            ? $this->storeFile($file)
            : $this->emptyFileAttributes();

        try {
            $history = $this->historyRepository->create([
                'user_id' => $userId,
                'phone' => $phone,
                'type' => $type,
                'date' => $date,
                'rings' => (int) ($request->input('rings') ?? 0),
                'duration' => (int) ($request->input('duration') ?? 0),
                'file_path' => $fileAttributes['file_path'],
                'file_name' => $fileAttributes['file_name'],
                'file_mime' => $fileAttributes['file_mime'],
                'file_size' => $fileAttributes['file_size'],
                'coordinates' => $coordinates,
            ]);
        } catch (UniqueConstraintViolationException $exception) {
            $existing = $this->historyRepository->findDuplicate($userId, $phone, $date);
            if ($existing === null) {
                $this->deleteStoredFile($fileAttributes['file_path']);
                throw $exception;
            }

            if ($fileAttributes['file_path'] !== null) {
                if ($existing->file_path) {
                    $this->deleteStoredFile($fileAttributes['file_path']);
                } else {
                    try {
                        $existing = $this->historyRepository->attachFile($existing, $fileAttributes);
                    } catch (\Throwable $saveException) {
                        $this->deleteStoredFile($fileAttributes['file_path']);
                        throw $saveException;
                    }
                }
            }

            return $this->sendResponse($this->payload($existing), 'History saved.');
        } catch (\Throwable $exception) {
            $this->deleteStoredFile($fileAttributes['file_path']);
            throw $exception;
        }

        return $this->sendResponse($this->payload($history), 'History saved.');
    }

    public function file(Request $request, $history)
    {
        $history = $this->historyRepository->findForUser($history, $request->user()->id);
        if ($history === null) {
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

    private function normalizeDate($value)
    {
        $timezone = config('app.timezone', 'UTC');
        if ($value === null || $value === '') {
            return now($timezone)->format('Y-m-d H:i:s');
        }

        return Carbon::parse($value, $timezone)
            ->setTimezone($timezone)
            ->format('Y-m-d H:i:s');
    }

    private function attachFileIfMissing(History $history, ?UploadedFile $file)
    {
        if ($file === null || $history->file_path) {
            return $history;
        }

        $attributes = $this->storeFile($file);
        try {
            return $this->historyRepository->attachFile($history, $attributes);
        } catch (\Throwable $exception) {
            $this->deleteStoredFile($attributes['file_path']);
            throw $exception;
        }
    }

    private function storeFile(UploadedFile $file)
    {
        $path = $file->store('calls', 'local');
        if ($path === false) {
            throw new \RuntimeException('Failed to store file.');
        }

        return [
            'file_path' => $path,
            'file_name' => $file->getClientOriginalName(),
            'file_mime' => $file->getMimeType() ?: $file->getClientMimeType(),
            'file_size' => $file->getSize(),
        ];
    }

    private function emptyFileAttributes()
    {
        return [
            'file_path' => null,
            'file_name' => null,
            'file_mime' => null,
            'file_size' => null,
        ];
    }

    private function deleteStoredFile($path)
    {
        if ($path !== null) {
            Storage::disk('local')->delete($path);
        }
    }

    private function payload(History $history)
    {
        return [
            'id' => $history->id,
            'phone' => $history->phone,
            'type' => $history->type,
            'date' => optional($history->date)->toDateTimeString(),
            'rings' => $history->rings,
            'duration' => $history->duration,
            'coordinates' => $history->coordinates,
            'file_name' => $history->file_name,
            'file_size' => $history->file_size,
        ];
    }
}
