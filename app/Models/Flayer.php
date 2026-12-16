<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Flayer extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'slug',
        'description',
        'pdf_path',
        'pdf_size',
        'is_published',
        'published_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
            'pdf_size' => 'integer',
        ];
    }

    /**
     * Scope a query to only include published flayers.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * Get the public URL for the uploaded PDF file.
     */
    public function pdfUrl(): string
    {
        return asset(ltrim(str_replace('public/', '', $this->pdf_path), '/'));
    }
}
