<?php
namespace App\Services;

use App\Enums\KhatmaStatus;
use App\Models\Khatma;
use Illuminate\Validation\ValidationException;

class KhatmaService
{
    public function createKhatma($data)
    {
        $start_surah = $data['start_surah'] ?? 1;
        $end_surah = $data['end_surah'] ?? 114;
        if ($start_surah < 1 || $end_surah > 114 || $start_surah > $end_surah) {
            throw ValidationException::withMessages([
                'start_surah' => ['Invalid surah range']
            ]);
        }
        $daily_reading = $data['daily_reading'] ?? 1;
        if ($daily_reading < 1 || $daily_reading > 10) {
            throw ValidationException::withMessages([
                'daily_reading' => ['Daily reading must be between 1 and 10']
            ]);
        }
        $total_surahs = $end_surah - $start_surah + 1;
        $total_days = ceil($total_surahs / $daily_reading);
        $start_date = $data['start_date'] ?? now()->toDateString();
        $expected_end_date = now()->addDays($total_days);

        return Khatma::create([
            'reciter_id' => $data['reciter_id'] ?? null,
            'start_surah' => $start_surah,
            'end_surah' => $end_surah,
            'current_surah' => $start_surah,
            'daily_reading' => $daily_reading,
            'start_date' => $start_date,
            'expected_end_date' => $expected_end_date,
            'reminder_time' => $data['reminder_time'] ?? null,
            'status' => KhatmaStatus::ACTIVE,
        ]);
    }

    public function getKhatmaById($id)
    {
        return Khatma::findOrFail($id);
    }

    public function updateKhatma($id, $data)
    {
        $khatma = Khatma::findOrFail($id);

        $khatma->update([
            'reciter_id' => $data['reciter_id'] ?? $khatma->reciter_id,
            'daily_reading' => $data['daily_reading'] ?? $khatma->daily_reading,
            'reminder_time' => $data['reminder_time'] ?? $khatma->reminder_time,
        ]);
        return $khatma;
    }

    public function deleteKhatma($id)
    {
        $khatma = Khatma::find($id);
        if ($khatma) {
            $khatma->delete();
            return true;
        }
        return false;
    }
}
