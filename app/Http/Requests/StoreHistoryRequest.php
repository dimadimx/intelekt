<?php

namespace App\Http\Requests;

use App\Support\Coordinates;
use App\Support\Phone;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

class StoreHistoryRequest extends FormRequest
{
    private const AUDIO_EXTENSIONS = [
        'mp3', 'wav', 'ogg', 'm4a', 'aac', 'amr', '3gp', '3gpp', 'webm', 'mp4', 'gsm', 'opus',
    ];

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Normalize phone and coordinates before validation.
     *
     * @return void
     */
    protected function prepareForValidation()
    {
        $phone = Phone::normalize($this->input('phone'));
        if ($phone !== null) {
            $this->merge(['phone' => $phone]);
        }

        $coordinates = null;
        if ($this->filled('coordinates')) {
            $coordinates = Coordinates::normalize($this->input('coordinates'));
            if ($coordinates === null) {
                $coordinates = $this->input('coordinates');
            }
        }
        $this->merge(['coordinates' => $coordinates]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'phone' => [
                'required',
                function ($attribute, $value, $fail) {
                    if (Phone::normalize($value) === null) {
                        $fail('Phone must be a valid phone number.');
                    }
                },
            ],
            'type' => 'nullable|string|max:32',
            'date' => 'nullable|date',
            'rings' => 'nullable|integer|min:0',
            'duration' => 'nullable|integer|min:0',
            'coordinates' => [
                'nullable',
                function ($attribute, $value, $fail) {
                    if ($value !== null && Coordinates::normalize($value) === null) {
                        $fail('Coordinates must be latitude,longitude.');
                    }
                },
            ],
            'file' => [
                'nullable',
                'file',
                'max:51200',
                function ($attribute, $value, $fail) {
                    if (!$value instanceof UploadedFile) {
                        return;
                    }

                    $extension = strtolower($value->getClientOriginalExtension());
                    if (!in_array($extension, self::AUDIO_EXTENSIONS, true)) {
                        $fail('The file must be an audio recording.');
                    }
                },
            ],
        ];
    }
}
