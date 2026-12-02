<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClassificationResult extends Model
{
    protected $table = 'classification_results';

    protected $primaryKey = 'result_id';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'result_id',
        'document_id',
        'category_id',
        'suggested_group',
        'confidence_score',
        'ai_reason',
        'response_data',
        'created_at',
        'scope_status',
    ];

    protected function casts(): array
    {
        return [
            'confidence_score' => 'decimal:2',
            'created_at' => 'datetime',
            'response_data' => 'array',
        ];
    }

    /**
     * Tài liệu được phân loại.
     */
    public function document(): BelongsTo
    {
        return $this->belongsTo(
            Document::class,
            'document_id',
            'document_id'
        );
    }

    /**
     * Danh mục được đề xuất hoặc xác nhận.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(
            Category::class,
            'category_id',
            'category_id'
        );
    }

    /**
     * Lịch sử thao tác của kết quả phân loại.
     */
    public function classificationHistories(): HasMany
    {
        return $this->hasMany(
            ClassificationHistory::class,
            'result_id',
            'result_id'
        );
    }
}
