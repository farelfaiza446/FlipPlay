<?php

declare(strict_types=1);

namespace FlipPlay\Models;

/**
 * Class Anime representing watchable media in FlipPlay.
 * Demonstrates inheritance (extends Media), method overriding, and polymorphism.
 */
class Anime extends Media
{
    private int $episodeCount;
    private int $durationPerEpisode; // in minutes
    private string $studio;
    private string $streamQuality;

    public function __construct(
        int $id,
        string $title,
        string $vibe,
        float $rating,
        string $synopsis,
        int $releaseYear,
        int $episodeCount,
        int $durationPerEpisode = 24,
        string $studio = "Unknown",
        string $streamQuality = "1080p FHD"
    ) {
        // Call the parent constructor
        parent::__construct($id, $title, $vibe, $rating, $synopsis, $releaseYear);

        $this->episodeCount = $episodeCount;
        $this->durationPerEpisode = $durationPerEpisode;
        $this->studio = $studio;
        $this->streamQuality = $streamQuality;
    }

    public function getMediaType(): string
    {
        return "Anime (Watch)";
    }

    public function getEpisodeCount(): int
    {
        return $this->episodeCount;
    }

    public function getDurationPerEpisode(): int
    {
        return $this->durationPerEpisode;
    }

    public function getStudio(): string
    {
        return $this->studio;
    }

    public function getStreamQuality(): string
    {
        return $this->streamQuality;
    }

    /**
     * Calculates total watch time in minutes.
     */
    public function getTotalWatchMinutes(): int
    {
        return $this->episodeCount * $this->durationPerEpisode;
    }

    /**
     * Formats watch time into hours and minutes.
     */
    public function getFormattedWatchTime(): string
    {
        $totalMinutes = $this->getTotalWatchMinutes();
        $hours = intdiv($totalMinutes, 60);
        $minutes = $totalMinutes % 60;

        return sprintf("%dh %02dm (%d total mins)", $hours, $minutes, $totalMinutes);
    }

    public function getSpecificDetails(): string
    {
        return sprintf(
            "%d Episodes (~%s) | Studio: %s | Quality: %s",
            $this->episodeCount,
            $this->getFormattedWatchTime(),
            $this->studio,
            $this->streamQuality
        );
    }
}
