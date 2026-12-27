<?php

declare(strict_types=1);

namespace FlipPlay\Models;

/**
 * Class User representing a registered FlipPlay user with a personal watchlist / collection.
 * Demonstrates encapsulation (private fields), type hinting, and collection management.
 */
class User
{
    private int $id;
    private string $username;
    private string $membershipTier;
    /** @var array<int, Media> Keyed by media ID */
    private array $mediaCollection = [];

    public function __construct(int $id, string $username, string $membershipTier = "Standard")
    {
        $this->id = $id;
        $this->username = $username;
        $this->membershipTier = $membershipTier;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function getMembershipTier(): string
    {
        return $this->membershipTier;
    }

    public function setMembershipTier(string $tier): void
    {
        $this->membershipTier = $tier;
    }

    /**
     * Add a media item to user's personal collection.
     */
    public function addToCollection(Media $media): bool
    {
        if ($this->hasMedia($media->getId())) {
            return false; // Already in collection
        }

        $this->mediaCollection[$media->getId()] = $media;
        return true;
    }

    /**
     * Remove a media item from user's personal collection.
     */
    public function removeFromCollection(int $mediaId): bool
    {
        if (isset($this->mediaCollection[$mediaId])) {
            unset($this->mediaCollection[$mediaId]);
            return true;
        }

        return false;
    }

    public function hasMedia(int $mediaId): bool
    {
        return isset($this->mediaCollection[$mediaId]);
    }

    /**
     * @return array<int, Media>
     */
    public function getCollection(): array
    {
        return $this->mediaCollection;
    }

    public function getCollectionCount(): int
    {
        return count($this->mediaCollection);
    }
}
