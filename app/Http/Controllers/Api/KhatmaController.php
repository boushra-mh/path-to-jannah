<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\KhatmaRequest;
use App\Services\KhatmaService;


class KhatmaController extends Controller
{
    protected $khatmaService;
    public function __construct(KhatmaService $khatmaService)
    {
        $this->khatmaService = $khatmaService;
    }

    public function store(KhatmaRequest $request)
    {
        

        $khatma = $this->khatmaService->createKhatma($request->validated());
        return response()->json($khatma, 201);
    }
    public function show($id)
    {
        $khatma = $this->khatmaService->getKhatmaById($id);
        if ($khatma) {
            return response()->json($khatma);
        }
        return response()->json(['message' => 'Khatma not found'], 404);
    }
    public function update(KhatmaRequest $request, $id)
    {
       

        $khatma = $this->khatmaService->updateKhatma($id, $request->validated());
        if ($khatma) {
            return response()->json($khatma);
        }
        return response()->json(['message' => 'Khatma not found'], 404);
    }
    public function destroy($id)
    {
        $deleted = $this->khatmaService->deleteKhatma($id);
        if ($deleted) {
            return response()->json(['message' => 'Khatma deleted']);
        }
        return response()->json(['message' => 'Khatma not found'], 404);
    }


}
