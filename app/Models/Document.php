<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Document extends Model
{
    protected $table = 'documents';

    protected $primaryKey = 'document_id';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'document_id',
        'user_id',
        'category_id',
        'document_name',
        'storage_purpose',
        'file_path',
        'source_url',
        'file_type',
        'extracted_content',
        'status',
        'uploaded_at',
        'is_hidden',
        'hidden_by',
        'hidden_at',
        'hidden_reason',
    ];

    protected function casts(): array
    {
        return [
            'uploaded_at' => 'datetime',
            'is_hidden' => 'boolean',
            'hidden_at' => 'datetime',
        ];
    }

    /**
     * Người dùng đã tải tài liệu lên.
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
     * Người dùng thực hiện ẩn tài liệu.
     */
    public function hiddenByUser(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'hidden_by',
            'user_id'
        );
    }

    /**
     * Danh mục của tài liệu.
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
     * Các kết quả phân loại của tài liệu.
     */
    public function classificationResults(): HasMany
    {
        return $this->hasMany(
            ClassificationResult::class,
            'document_id',
            'document_id'
        );
    }

    /**
     * Lịch sử ẩn và khôi phục tài liệu.
     */
    public function visibilityHistories(): HasMany
    {
        return $this->hasMany(
            DocumentVisibilityHistory::class,
            'document_id',
            'document_id'
        );
    }
}
