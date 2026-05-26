<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SiteContentVersion extends Model
{
    public $timestamps = false;

    protected $fillable = ['site_content_id', 'value', 'changed_by', 'note', 'created_at'];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    public function content(): BelongsTo
    {
        return $this->belongsTo(SiteContent::class, 'site_content_id');
    }

    public function changedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
