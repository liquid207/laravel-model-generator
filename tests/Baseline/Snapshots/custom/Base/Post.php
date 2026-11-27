<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models\Base;

use Baseline\Models\Comment;
use Baseline\Models\PostTag;
use Baseline\Models\Tag;
use Baseline\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Post
 * 
 * @property int $id
 * @property int $user_id
 * @property string $title
 * @property string $body
 * @property string $status
 * @property array|null $meta_json
 * @property array|null $config_json
 * @property Carbon|null $published_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property User $user
 * @property Collection|Comment[] $comments
 * @property Collection|Tag[] $tags
 *
 * @package Baseline\Models\Base
 */
class Post extends Model
{
    use SoftDeletes;
    const ID = 'id';
    const USER_ID = 'user_id';
    const TITLE = 'title';
    const BODY = 'body';
    const STATUS = 'status';
    const META_JSON = 'meta_json';
    const CONFIG_JSON = 'config_json';
    const PUBLISHED_AT = 'published_at';
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    const DELETED_AT = 'deleted_at';
    protected $table = 'posts';

    protected $columns = [
        'id',
        'user_id',
        'title',
        'body',
        'status',
        'meta_json',
        'config_json',
        'published_at',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $casts = [
        self::ID => 'int',
        self::USER_ID => 'int',
        self::META_JSON => 'json',
        self::CONFIG_JSON => 'json',
        self::PUBLISHED_AT => 'datetime',
        self::CREATED_AT => 'datetime',
        self::UPDATED_AT => 'datetime'
    ];

    protected $fillable = [
        self::USER_ID,
        self::TITLE,
        self::BODY,
        self::STATUS,
        self::META_JSON,
        self::CONFIG_JSON,
        self::PUBLISHED_AT
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class)
                    ->withPivot(PostTag::POSITION, PostTag::NOTE)
                    ->withTimestamps();
    }
}
