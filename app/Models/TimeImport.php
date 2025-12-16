<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TimeImport extends Model
{
    protected $fillable = [
        'file_name',
        'imported_by',
        'status',
        'total_rows',
        'invalid_rows',
        'variance_flagged',
    ];

    protected function casts(): array
    {
        return [
            'total_rows' => 'integer',
            'invalid_rows' => 'integer',
            'variance_flagged' => 'integer',
        ];
    }

    public function importer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'imported_by');
    }
}

