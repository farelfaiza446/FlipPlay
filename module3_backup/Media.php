<?php

declare(strict_types=1);

namespace FlipPlay\Models;

/**
 * Abstract base class representing any media item in the FlipPlay ecosystem.
 * Demonstrates abstraction, protected access modifiers, constructor, and type hints.
 */
abstract class Media
{
    protected int $id;
    protected string $title;
    protected string $vibe;
    protected float $rating;
    protected string $synopsis;
    protected int $releaseYear;

    public function __construct(
        int $id,
        string $title,
        string $vibe,
        float $rating,
        string $synopsis,
        int $releaseYear
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->vibe = $vibe;
        $this->rating = $rating;
        $this->synopsis = $synopsis;
        $this->releaseYear = $releaseYear;
    }

    // --- Getters and Setters with Type Hinting ---

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function getVibe(): string
    {
        return $this->vibe;
    }

    public function setVibe(string $vibe): void
    {
        $this->vibe = $vibe;
    }

    public function getRating(): float
    {
        return $this->rating;
    }

    public function setRating(float $rating): void
    {
        $this->rating = $rating;
    }

    public function getSynopsis(): string
    {
        return $this->synopsis;
    }

    public function setSynopsis(string $synopsis): void
    {
        $this->synopsis = $synopsis;
    }

    public function getReleaseYear(): int
    {
        return $this->releaseYear;
    }

    public function setReleaseYear(int $releaseYear): void
    {
        $this->releaseYear = $releaseYear;
    }

    /**
     * Abstract method to be implemented by child classes (Anime, Manga, etc.)
     */
    abstract public function getMediaType(): string;

    /**
     * Abstract method returning format-specific details.
     */
    abstract public function getSpecificDetails(): string;

    /**
     * Returns a short single-line summary of the media.
     */
    public function getSummary(): string
    {
        return sprintf(
            "[%s] #%03d %s (%d) | Vibe: %s | ★ %.1f/10",
            $this->getMediaType(),
            $this->id,
            $this->title,
            $this->releaseYear,
            $this->vibe,
            $this->rating
        );
    }

    /**
     * Formats detailed media card for terminal display with automatic wrapping.
     */
    public function getDetailedInfo(): string
    {
        $width = 72;
        $border = str_repeat("═", $width);
        $divider = str_repeat("─", $width);

        $output  = "╔" . $border . "╗\n";
        $output .= sprintf("║ %-" . $width . "s ║\n", "TITLE   : " . $this->title);
        $output .= sprintf("║ %-" . $width . "s ║\n", "TYPE    : " . $this->getMediaType() . " (" . $this->releaseYear . ")");
        $output .= sprintf("║ %-" . $width . "s ║\n", "VIBE    : " . $this->vibe . " | RATING: ★ " . number_format($this->rating, 1) . "/10");
        $output .= "╠" . $divider . "╣\n";

        // Wrap Details
        $detailLines = explode("\n", wordwrap("DETAILS : " . $this->getSpecificDetails(), $width, "\n"));
        foreach ($detailLines as $dLine) {
            $output .= sprintf("║ %-" . $width . "s ║\n", $dLine);
        }

        $output .= "╠" . $divider . "╣\n";
        $output .= sprintf("║ %-" . $width . "s ║\n", "SYNOPSIS:");
        
        // Wrap synopsis text
        $wrapped = wordwrap($this->synopsis, $width - 4, "\n");
        foreach (explode("\n", $wrapped) as $line) {
            $output .= sprintf("║   %-" . ($width - 2) . "s ║\n", trim($line));
        }
        $output .= "╚" . $border . "╝\n";

        return $output;
    }
}
