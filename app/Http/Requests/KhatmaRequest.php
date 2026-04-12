<?php

namespace App\Http\Requests;

use App\Enums\KhatmaStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class KhatmaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'reciter_id' => 'nullable|integer|exists:reciters,id',
            'start_surah' => 'nullable|integer|min:1|max:114',
            'end_surah' => 'nullable|integer|min:1|max:114',
            'daily_reading' => 'nullable|integer|min:1|max:10',
            'reminder_time' => 'nullable|date_format:H:i',
        ];
    }
}
