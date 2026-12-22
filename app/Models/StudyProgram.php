<?php

namespace App\Models;

use Database\Factories\StudyProgramFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug', 'degree', 'description'])]
class StudyProgram extends Model
{
    /** @use HasFactory<StudyProgramFactory> */
    use HasFactory;

    public function laboratories(): HasMany
    {
        return $this->hasMany(Laboratory::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
