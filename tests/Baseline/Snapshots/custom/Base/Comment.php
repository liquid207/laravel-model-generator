<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models\Base;

use Baseline\Models\Post;
use Baseline\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class Comment
 * 
 * @property int $id
 * @property int $post_id
 * @property int|null $user_id
 * @property int|null $parent_id
 * @property string $body
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property \Baseline\Models\Comment|null $parent
 * @property Post $post
 * @property User|null $user
 * @property Collection|\Baseline\Models\Comment[] $comments_where_parent
 *
 * @package Baseline\Models\Base
 */
class Comment extends Model
{
    const ID = 'id';
    const POST_ID = 'post_id';
    const USER_ID = 'user_id';
    const PARENT_ID = 'parent_id';
    const BODY = 'body';
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    protected $table = 'comments';

    protected $columns = [
        'id',
        'post_id',
        'user_id',
        'parent_id',
        'body',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        self::ID => 'int',
        self::POST_ID => 'int',
        self::USER_ID => 'int',
        self::PARENT_ID => 'int',
        self::CREATED_AT => 'datetime',
        self::UPDATED_AT => 'datetime'
    ];

    protected $fillable = [
        self::POST_ID,
        self::USER_ID,
        self::PARENT_ID,
        self::BODY
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(\Baseline\Models\Comment::class, \Baseline\Models\Comment::PARENT_ID);
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function comments_where_parent(): HasMany
    {
        return $this->hasMany(\Baseline\Models\Comment::class, \Baseline\Models\Comment::PARENT_ID);
    }
}
