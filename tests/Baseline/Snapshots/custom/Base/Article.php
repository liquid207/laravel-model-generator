<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models\Base;

use Baseline\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class Article
 * 
 * @property int $id
 * @property int $author_id
 * @property int|null $editor_id
 * @property int|null $reviewer_id
 * @property string $title
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property User $author
 * @property User|null $editor
 * @property User|null $reviewer
 *
 * @package Baseline\Models\Base
 */
class Article extends Model
{
    const ID = 'id';
    const AUTHOR_ID = 'author_id';
    const EDITOR_ID = 'editor_id';
    const REVIEWER_ID = 'reviewer_id';
    const TITLE = 'title';
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    protected $table = 'articles';

    protected $columns = [
        'id',
        'author_id',
        'editor_id',
        'reviewer_id',
        'title',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        self::ID => 'int',
        self::AUTHOR_ID => 'int',
        self::EDITOR_ID => 'int',
        self::REVIEWER_ID => 'int',
        self::CREATED_AT => 'datetime',
        self::UPDATED_AT => 'datetime'
    ];

    protected $fillable = [
        self::AUTHOR_ID,
        self::EDITOR_ID,
        self::REVIEWER_ID,
        self::TITLE
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, \Baseline\Models\Article::AUTHOR_ID);
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, \Baseline\Models\Article::EDITOR_ID);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, \Baseline\Models\Article::REVIEWER_ID);
    }
}
