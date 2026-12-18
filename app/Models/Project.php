<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'status',
        'thumbnail',
        'category_id',
    ];

    // Scope project yang sudah dipublikasikan
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    // Relasi One to Many dengan gambar
    public function images()
    {
        return $this->hasMany(ProjectImage::class)
            ->orderBy('sort_order');
    }

    // Relasi Many to Many dengan skill
    public function skills()
    {
        return $this->belongsToMany(
            Skill::class,
            'project_skill'
        );
    }

    // Relasi Many to One dengan kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}