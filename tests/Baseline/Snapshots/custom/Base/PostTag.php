<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models\Base;

use Baseline\Models\Post;
use Baseline\Models\Tag;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class PostTag
 * 
 * @property int $post_id
 * @property int $tag_id
 * @property int $position
 * @property string|null $note
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Post $post
 * @property Tag $tag
 *
 * @package Baseline\Models\Base
 */
class PostTag extends Model
{
    const POST_ID = 'post_id';
    const TAG_ID = 'tag_id';
    const POSITION = 'position';
    const NOTE = 'note';
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    protected $table = 'post_tag';
    public $incrementing = false;

    protected $columns = [
        'post_id',
        'tag_id',
        'position',
        'note',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        self::POST_ID => 'int',
        self::TAG_ID => 'int',
        self::POSITION => 'int',
        self::CREATED_AT => 'datetime',
        self::UPDATED_AT => 'datetime'
    ];

    protected $fillable = [
        self::POSITION,
        self::NOTE
    ];

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    public function tag(): BelongsTo
    {
        return $this->belongsTo(Tag::class);
    }
}
