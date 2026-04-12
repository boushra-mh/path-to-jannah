<?php

namespace App\Models;
use App\Enums\KhatmaStatus;

use Illuminate\Database\Eloquent\Model;

class Khatma extends Model
{
    protected $fillable = [
    'reciter_id',
    'start_surah',
    'end_surah',
    'current_surah',
    'daily_reading',
    'start_date',
    'expected_end_date',
    'reminder_time',
    'status',
];
protected $casts = [
    'start_date' => 'date',
    'expected_end_date' => 'date',
    'reminder_time' => 'date',
    'status' => KhatmaStatus::class,
];

}
