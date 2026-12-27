<?php

declare(strict_types=1);

namespace FlipPlay\Models;

/**
 * Class Manga representing readable media in FlipPlay.
 * Demonstrates inheritance (extends Media), specific properties, and polymorphic methods.
 */
class Manga extends Media
{
    private int $chapterCount;
    private int $volumeCount;
    private string $author;
    private string $readingDirection;

    public function __construct(
        int $id,
        string $title,
        string $vibe,
        float $rating,
        string $synopsis,
        int $releaseYear,
        int $chapterCount,
        int $volumeCount,
        string $author,
        string $readingDirection = "Right-to-Left (RTL)"
    ) {
        // Call the parent constructor
        parent::__construct($id, $title, $vibe, $rating, $synopsis, $releaseYear);

        $this->chapterCount = $chapterCount;
        $this->volumeCount = $volumeCount;
        $this->author = $author;
        $this->readingDirection = $readingDirection;
    }

    public function getMediaType(): string
    {
        return "Manga (Read)";
    }

    public function getChapterCount(): int
    {
        return $this->chapterCount;
    }

    public function getVolumeCount(): int
    {
        return $this->volumeCount;
    }

    public function getAuthor(): string
    {
        return $this->author;
    }

    public function getReadingDirection(): string
    {
        return $this->readingDirection;
    }

    /**
     * Estimates reading time assuming approx 8 minutes per chapter.
     */
    public function getEstimatedReadingHours(): float
    {
        $minutes = $this->chapterCount * 8;
        return round($minutes / 60, 1);
    }

    public function getSpecificDetails(): string
    {
        return sprintf(
            "%d Chapters (%d Vols, ~%.1f hrs read) | Author: %s | Direction: %s",
            $this->chapterCount,
            $this->volumeCount,
            $this->getEstimatedReadingHours(),
            $this->author,
            $this->readingDirection
        );
    }
}
