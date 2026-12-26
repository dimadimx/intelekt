<?php

namespace App\Models;

use App\User;
use Eloquent as Model;
use Illuminate\Support\Facades\Storage;

class History extends Model
{
    public $table = 'histories';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    public $fillable = [
        'user_id',
        'phone',
        'type',
        'date',
        'rings',
        'duration',
        'file_path',
        'file_name',
        'file_mime',
        'file_size',
        'coordinates',
    ];

    protected $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
        'phone' => 'string',
        'type' => 'string',
        'date' => 'datetime',
        'rings' => 'integer',
        'duration' => 'integer',
        'file_path' => 'string',
        'file_name' => 'string',
        'file_mime' => 'string',
        'file_size' => 'integer',
        'coordinates' => 'string',
    ];

    public static $rules = [
        'phone' => 'required',
        'type' => 'nullable|string|max:32',
        'rings' => 'required|integer|min:0',
        'duration' => 'required|integer|min:0',
        'coordinates' => 'required',
    ];

    protected static function boot()
    {
        parent::boot();

        static::deleting(function (History $history) {
            if ($history->file_path) {
                Storage::disk('local')->delete($history->file_path);
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function durationHuman()
    {
        $seconds = (int) $this->duration;

        return sprintf(
            '%02d:%02d:%02d',
            intdiv($seconds, 3600),
            intdiv($seconds % 3600, 60),
            $seconds % 60
        );
    }
}
