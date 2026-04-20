<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\KhatmaRequest;
use App\Services\KhatmaService;
use App\Helpers\ApiResponse;
use App\Http\Resources\KhatmaResource;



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
        return ApiResponse::success( new KhatmaResource( $khatma),201);
    }
    public function show($id)
    {
        $khatma = $this->khatmaService->getKhatmaById($id);
        if ($khatma) {
           return ApiResponse::success( new KhatmaResource( $khatma));
        }

        return ApiResponse::error( 'khatma Not found',404);
    }
    public function update(KhatmaRequest $request, $id)
    {


        $khatma = $this->khatmaService->updateKhatma($id, $request->validated());
        if ($khatma) {
             return  ApiResponse::success( new KhatmaResource( $khatma),200);
        }
        return ApiResponse::error( 'khatma Not found',404);
    }
    public function destroy($id)
    {
        $deleted = $this->khatmaService->deleteKhatma($id);
        if (!$deleted) {
            return ApiResponse::error( 'khatma Not found',404);
        }
       return ApiResponse::success( null,200);
    }


}
