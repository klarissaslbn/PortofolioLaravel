<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    // Relasi Many to Many
    public function projects()
    {
        return $this->belongsToMany(
            Project::class,
            'project_skill'
        );
    }
}