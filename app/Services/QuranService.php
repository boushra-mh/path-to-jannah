<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class QuranService
{
    public function getSurahs()
    {
        return Http::get("http://api.alquran.cloud/v1/surah")->json();
    }

    public function getSurah($id)
    {
        return Http::get("http://api.alquran.cloud/v1/surah/$id")->json();
    }

    public function getSurahWithAudio($id)
    {
        return Http::get("http://api.alquran.cloud/v1/surah/$id/ar.alafasy")->json();
    }
}
