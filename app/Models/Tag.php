<?php

namespace App\Models;

use App\Models\Traits\IsActiveTrait;
use App\Models\Traits\RegeneratesSitemap;
use App\Models\Traits\SortByOrderTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Oneduo\NovaFileManager\Casts\Asset;
use Spatie\EloquentSortable\Sortable;
use Spatie\EloquentSortable\SortableTrait;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use Spatie\Translatable\HasTranslations;

class Tag extends Model implements Sortable
{
    use HasSlug;
    use HasTranslations;
    use IsActiveTrait;
    use RegeneratesSitemap;
    use SortableTrait;
    use SortByOrderTrait;

    // The three groups the home page sorts services into.
    public const DISCIPLINES = ['strategy' => 'Strategy', 'technology' => 'Technology', 'content' => 'Content'];

    protected $fillable = [
        'slug',
        'order',
        'is_active',
        'name',
        'discipline',
        'summary',
        'body',
        'cta_label',
        'is_indexable',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'meta_image',
    ];

    protected array $translatable = [
        'name',
        'summary',
        'body',
        'cta_label',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_indexable' => 'boolean',
        'meta_image' => Asset::class,
    ];

    // The slug is the service page URL and the portfolio filter value (?tag=web-development), shared by all languages.
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom(fn (self $tag) => $tag->getTranslation('name', 'en', false))
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate();
    }

    // A service gets its own page (/services/{slug}) once its page text is filled in.
    public function hasPage(): bool
    {
        return filled(strip_tags((string) $this->body));
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class);
    }
}
