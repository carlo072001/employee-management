<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['employee_id', 'face_descriptor', 'enrolled_at'])]
class FaceData extends Model
{
    protected $table = 'face_data';

    protected function casts(): array
    {
        return [
            'enrolled_at' => 'datetime',
            'face_descriptor' => 'encrypted',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
