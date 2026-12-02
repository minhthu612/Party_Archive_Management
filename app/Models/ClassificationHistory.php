<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClassificationHistory extends Model
{
    protected $table = 'classification_histories';

    protected $primaryKey = 'history_id';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'history_id',
        'result_id',
        'user_id',
        'old_category_id',
        'new_category_id',
        'action',
        'note',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    /**
     * Kết quả phân loại liên quan đến lịch sử.
     */
    public function classificationResult(): BelongsTo
    {
        return $this->belongsTo(
            ClassificationResult::class,
            'result_id',
            'result_id'
        );
    }

    /**
     * Người thực hiện thao tác.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'user_id',
            'user_id'
        );
    }

    /**
     * Danh mục trước khi thay đổi.
     */
    public function oldCategory(): BelongsTo
    {
        return $this->belongsTo(
            Category::class,
            'old_category_id',
            'category_id'
        );
    }

    /**
     * Danh mục sau khi thay đổi.
     */
    public function newCategory(): BelongsTo
    {
        return $this->belongsTo(
            Category::class,
            'new_category_id',
            'category_id'
        );
    }
}
