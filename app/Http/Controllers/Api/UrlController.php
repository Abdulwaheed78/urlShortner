<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Url\StoreUrlRequest;
use App\Http\Requests\Url\UpdateUrlRequest;
use App\Http\Resources\UrlResource;
use App\Models\Url;
use App\Services\UrlShortenerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UrlController extends Controller
{
    public function __construct(private readonly UrlShortenerService $service)
    {
    }

    public function index(Request $request): JsonResponse
    {
        return response()->json([
            'data' => UrlResource::collection($request->user()->urls()->latest()->paginate()),
        ]);
    }

    public function store(StoreUrlRequest $request): JsonResponse
    {
        $url = $this->service->create($request->user(), $request->validated());

        return response()->json(['data' => new UrlResource($url)], 201);
    }

    public function show(Url $url): JsonResponse
    {
        return response()->json(['data' => new UrlResource($url)]);
    }

    public function update(UpdateUrlRequest $request, Url $url): JsonResponse
    {
        return response()->json(['data' => new UrlResource($this->service->update($url, $request->validated()))]);
    }

    public function destroy(Url $url): JsonResponse
    {
        $url->delete();

        return response()->json([], 204);
    }

    public function archive(Url $url): JsonResponse
    {
        return response()->json(['data' => new UrlResource($this->service->archive($url))]);
    }

    public function restore(Url $url): JsonResponse
    {
        return response()->json(['data' => new UrlResource($this->service->restore($url))]);
    }

    public function expire(Request $request, Url $url): JsonResponse
    {
        return response()->json(['data' => new UrlResource($this->service->expire($url, $request->date('expires_at')))]);
    }
}
