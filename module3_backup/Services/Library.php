<?php

declare(strict_types=1);

namespace FlipPlay\Services;

use FlipPlay\Models\Media;

/**
 * Service class for managing FlipPlay media catalog, searching, filtering, and indexing.
 * Demonstrates Service layer pattern, type hinting, and robust query operations.
 */
class Library
{
    /** @var array<int, Media> Keyed by media ID */
    private array $catalog = [];

    /**
     * Add a media item to the global FlipPlay library.
     */
    public function addMedia(Media $media): void
    {
        $this->catalog[$media->getId()] = $media;
    }

    /**
     * Get all media items currently available in the library.
     * 
     * @return array<int, Media>
     */
    public function getAllMedia(): array
    {
        return array_values($this->catalog);
    }

    /**
     * Find a media item by its unique ID.
     */
    public function findById(int $id): ?Media
    {
        return $this->catalog[$id] ?? null;
    }

    /**
     * Search media by title (case-insensitive substring match).
     * 
     * @return array<int, Media>
     */
    public function searchByTitle(string $query): array
    {
        $query = strtolower(trim($query));
        if ($query === '') {
            return [];
        }

        return array_values(array_filter(
            $this->catalog,
            fn(Media $media): bool => str_contains(strtolower($media->getTitle()), $query)
        ));
    }

    /**
     * Filter media by vibe (e.g. "High-Energy", "Melancholy", "Binge-Mode", "Cozy-Escapism").
     * 
     * @return array<int, Media>
     */
    public function filterByVibe(string $vibe): array
    {
        $vibe = strtolower(trim($vibe));

        return array_values(array_filter(
            $this->catalog,
            fn(Media $media): bool => strtolower($media->getVibe()) === $vibe
        ));
    }

    /**
     * Total number of media in the library.
     */
    public function count(): int
    {
        return count($this->catalog);
    }
}
