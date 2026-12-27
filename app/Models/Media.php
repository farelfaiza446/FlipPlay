<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * App\Models\Media
 *
 * @property int $id
 * @property string $title
 * @property string $type
 * @property string $vibe
 * @property float|null $rating
 * @property string|null $synopsis
 * @property int|null $release_year
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $users
 * @property-read int|null $users_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Media newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Media newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Media query()
 * @method static \App\Models\Media create(array $attributes = [])
 * @method static \App\Models\Media|null find(mixed $id, array $columns = ['*'])
 * @method static \App\Models\Media findOrFail(mixed $id, array $columns = ['*'])
 * @method static \App\Models\Media first(array $columns = ['*'])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Media with(mixed $relations)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Media where(string|array|\Closure $column, mixed $operator = null, mixed $value = null, string $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Media whereDoesntHave(string $relation, \Closure|null $callback = null, string $operator = '>=', int $count = 1)
 */
class Media extends Model
{
    use HasFactory;

    /**
     * Explicit table name.
     */
    protected $table = 'media';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'type',
        'vibe',
        'rating',
        'synopsis',
        'release_year',
        'cover_path',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'rating' => 'float',
        'release_year' => 'integer',
    ];

    /**
     * The users who have added this media to their collection (Many-to-Many).
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<\App\Models\User, $this>
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'media_user')
            ->withPivot(['status', 'notes'])
            ->withTimestamps();
    }
}
