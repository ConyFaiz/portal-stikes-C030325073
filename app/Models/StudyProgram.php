<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Database\Factories\StudyProgramFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class StudyProgram extends Model
{
    /** @use HasFactory<StudyProgramFactory> */
    use HasFactory, HasUniqueSlug;

    protected $fillable = ['name', 'slug', 'degree', 'description'];

    protected function casts(): array
    {
        return [];
    }

    public function practiceSites(): BelongsToMany
    {
        return $this->belongsToMany(
            PracticeSite::class,
            'practice_site_study_program',
            'study_program_id',
            'practice_site_id'
        )->withPivot('quota')->withTimestamps();
    }
}
