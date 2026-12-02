<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClassificationKnowledge extends Model
{
    protected $table = 'classification_knowledge';

    protected $primaryKey = 'knowledge_id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'knowledge_id',
        'knowledge_code',
        'knowledge_type',
        'title',
        'content',
        'keywords',
        'category_id',
        'group_code',
        'source_name',
        'source_page',
        'priority',
        'is_active',
    ];

    protected static function booted(): void
    {
        static::creating(function ($knowledge) {
            if (empty($knowledge->knowledge_id)) {
                $knowledge->knowledge_id = 'KNOW_'
                    . strtoupper(bin2hex(random_bytes(6)));
            }
        });
    }

    protected function casts(): array
    {
        return [
            'keywords' => 'array',
            'source_page' => 'integer',
            'priority' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Danh mục liên quan đến kiến thức.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(
            Category::class,
            'category_id',
            'category_id'
        );
    }
}
