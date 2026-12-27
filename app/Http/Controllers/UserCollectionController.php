<?php

namespace App\Http\Controllers;

use App\Http\Resources\MediaResource;
use App\Http\Resources\UserResource;
use App\Models\Media;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UserCollectionController extends Controller
{
    /**
     * Display the media collection owned by a user.
     */
    public function index(User $user): AnonymousResourceCollection
    {
        abort_unless(auth('api')->id() === $user->id, 403);

        $collection = $user->media()->with('users')->get();

        return MediaResource::collection($collection);
    }

    /**
     * Add media into a user's personal collection (Attach relationship).
     * Validates input, prevents duplicate entries, and returns 422 if already added.
     */
    public function store(Request $request, User $user): JsonResponse
    {
        abort_unless(auth('api')->id() === $user->id, 403);

        $validated = $request->validate([
            'media_id' => 'required|integer|exists:media,id',
            'status' => 'nullable|string|in:watching,reading,completed,plan_to_consume',
            'notes' => 'nullable|string|max:500',
        ], [
            'media_id.required' => 'ID media wajib disertakan.',
            'media_id.exists' => 'Media dengan ID yang diberikan tidak ditemukan.',
            'status.in' => 'Status harus salah satu dari: watching, reading, completed, plan_to_consume.',
        ]);

        $mediaId = (int) $validated['media_id'];

        // Failure scenario handling: Check if already in user's collection
        if ($user->media()->where('media_id', $mediaId)->exists()) {
            return response()->json([
                'message' => 'Media ini sudah ada dalam koleksi pengguna.',
                'errors' => [
                    'media_id' => ['Media sudah terdaftar di dalam koleksi Anda.']
                ]
            ], 422);
        }

        $user->media()->attach($mediaId, [
            'status' => $validated['status'] ?? 'plan_to_consume',
            'notes' => $validated['notes'] ?? null,
        ]);

        $addedMedia = Media::with('users')->find($mediaId);

        return response()->json([
            'message' => 'Media berhasil ditambahkan ke koleksi pengguna.',
            'data' => new MediaResource($addedMedia)
        ], 201);
    }

    /**
     * Remove media from a user's collection (Detach relationship).
     * Validates existence in collection and returns 404 if not found.
     */
    public function destroy(User $user, Media $media): JsonResponse
    {
        abort_unless(auth('api')->id() === $user->id, 403);

        // Failure scenario handling: Check if the media is actually in user's collection
        if (!$user->media()->where('media_id', $media->id)->exists()) {
            return response()->json([
                'message' => 'Media tidak ditemukan di dalam koleksi pengguna ini.'
            ], 404);
        }

        $user->media()->detach($media->id);

        return response()->json([
            'message' => 'Media berhasil dihapus dari koleksi pengguna.'
        ], 200);
    }
}
