<?php

namespace App\Models;

use Database\Factories\CampusProfileFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CampusProfile extends Model
{
    /** @use HasFactory<CampusProfileFactory> */
    use HasFactory;

    protected $fillable = [
        'hero_title', 'hero_text', 'head_name', 'head_photo_path',
        'welcome', 'vision', 'mission',
    ];

    protected function casts(): array
    {
        return [];
    }
}
