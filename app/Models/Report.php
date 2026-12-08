<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    protected $fillable = [
        'category_id',
        'player_name',
        'title',
        'body',
        'status',
    ];

    /**
     * 1つの報告は1つのカテゴリに属する
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
