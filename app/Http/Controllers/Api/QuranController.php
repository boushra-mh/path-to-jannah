<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\QuranService;

class QuranController extends Controller
{
    protected QuranService $quranService;
    public function __construct(QuranService $quranService)
    {
        $this->quranService=$quranService;

    }

    public function surahs()
    {
        return response()->json(
            $this->quranService->getSurahs()
        );
    }

    public function surah($id)
    {
        return response()->json(
            $this->quranService->getSurah($id)
        );
    }

    public function surahAudio($id)
    {
        return response()->json(
            $this->quranService->getSurahWithAudio($id)
        );
    }
}
