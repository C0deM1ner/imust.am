<?php

namespace App\Models;

use App\Models\Traits\IsActiveTrait;
use App\Models\Traits\SortByOrderTrait;
use Illuminate\Database\Eloquent\Model;
use Oneduo\NovaFileManager\Casts\Asset;
use Spatie\EloquentSortable\Sortable;
use Spatie\EloquentSortable\SortableTrait;
use Spatie\Translatable\HasTranslations;

class TeamMember extends Model implements Sortable
{
    use HasTranslations;
    use IsActiveTrait;
    use SortableTrait;
    use SortByOrderTrait;

    protected $fillable = [
        'order',
        'is_active',
        'name',
        'headline',
        'bio',
        'photo',
    ];

    protected array $translatable = [
        'name',
        'headline',
        'bio',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'photo' => Asset::class,
    ];

    public function initials(): string
    {
        return collect(preg_split('/\s+/u', trim($this->name)))
            ->map(fn (string $word) => mb_substr($word, 0, 1))
            ->take(2)
            ->implode('');
    }
}
