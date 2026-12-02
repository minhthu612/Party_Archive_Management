<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentExtractionTask extends Model
{
    protected $table = 'document_extraction_tasks';

    protected $primaryKey = 'extraction_task_id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'extraction_task_id',
        'document_id',
        'user_id',
        'status',
        'total_pages',
        'processed_pages',
        'extracted_content',
        'error_message',
        'started_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'total_pages' => 'integer',
            'processed_pages' => 'integer',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }
}