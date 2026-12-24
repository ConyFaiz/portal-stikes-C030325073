<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Database\Factories\PracticeSiteFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class PracticeSite extends Model
{
    public const TYPES = [
        'rumah-sakit' => 'Rumah Sakit',
        'puskesmas' => 'Puskesmas',
        'klinik' => 'Klinik',
        'apotek' => 'Apotek',
        'laboratorium' => 'Laboratorium',
    ];

    /** @use HasFactory<PracticeSiteFactory> */
    use HasFactory, HasUniqueSlug;

    protected $fillable = [
        'name', 'slug', 'type', 'city', 'address',
        'phone', 'services', 'photo_path', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    public function studyPrograms(): BelongsToMany
    {
        return $this->belongsToMany(
            StudyProgram::class,
            'practice_site_study_program',
            'practice_site_id',
            'study_program_id'
        )->withPivot('quota')->withTimestamps();
    }
}
