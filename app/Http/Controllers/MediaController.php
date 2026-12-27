<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Http\Requests\UpdateMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class MediaController extends Controller
{
    /**
     * Display a listing of the media with optional query filters (title, vibe, type).
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Media::with('users');

        // Query filter: Search by title (partial match)
        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->query('title') . '%');
        }

        // Query filter: Filter by Vibe (The Vibe Grid)
        if ($request->filled('vibe')) {
            $query->where('vibe', $request->query('vibe'));
        }

        // Query filter: Filter by Type (anime, manga, light_novel)
        if ($request->filled('type')) {
            $query->where('type', $request->query('type'));
        }

        $perPage = min(max($request->integer('per_page', 10), 1), 50);
        $mediaList = $query->paginate($perPage);

        return MediaResource::collection($mediaList);
    }

    /**
     * Store a newly created media in storage.
     * Uses Form Request Validation (StoreMediaRequest).
     */
    public function store(StoreMediaRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $coverPath = null;

        try {
            if ($request->hasFile('cover')) {
                $coverPath = $request->file('cover')->store('media-covers', 'public');
                if ($coverPath === false) {
                    throw new RuntimeException('Cover file could not be stored.');
                }
                $validated['cover_path'] = $coverPath;
            }

            $media = Media::create($validated);
        } catch (Throwable $exception) {
            if ($coverPath !== null) {
                Storage::disk('public')->delete($coverPath);
            }

            throw $exception;
        }

        return (new MediaResource($media))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified media along with the users who added it to their collection.
     */
    public function show(Media $media): MediaResource
    {
        return new MediaResource($media->load('users'));
    }

    /**
     * Update the specified media in storage.
     * Uses Form Request Validation (UpdateMediaRequest).
     */
    public function update(UpdateMediaRequest $request, Media $media): MediaResource
    {
        $validated = $request->validated();
        $oldCoverPath = $media->cover_path;
        $newCoverPath = null;

        try {
            if ($request->hasFile('cover')) {
                $newCoverPath = $request->file('cover')->store('media-covers', 'public');
                if ($newCoverPath === false) {
                    throw new RuntimeException('Cover file could not be stored.');
                }
                $validated['cover_path'] = $newCoverPath;
            }

            $media->update($validated);
        } catch (Throwable $exception) {
            if ($newCoverPath !== null) {
                Storage::disk('public')->delete($newCoverPath);
            }

            throw $exception;
        }

        if ($newCoverPath !== null && $oldCoverPath !== null) {
            Storage::disk('public')->delete($oldCoverPath);
        }

        return new MediaResource($media->load('users'));
    }

    /**
     * Remove the specified media from storage.
     */
    public function destroy(Media $media): JsonResponse
    {
        $coverPath = $media->cover_path;
        $media->delete();
        if ($coverPath !== null) {
            Storage::disk('public')->delete($coverPath);
        }

        return response()->json([
            'message' => 'Media berhasil dihapus dari sistem.'
        ], 200);
    }
}
