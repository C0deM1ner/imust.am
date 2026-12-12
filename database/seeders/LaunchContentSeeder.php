<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Project;
use App\Models\Tag;
use App\Nova\Services\NovaPage\Models\StaticPage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Outl1ne\NovaSettings\Models\Settings;

/**
 * One-off update of an existing database to the launch content: run it once, after a database backup,
 * with `php artisan db:seed --class=LaunchContentSeeder --force`. Running it again gives the same result.
 * Rollback: restore the backup.
 *
 * Unlike the other seeders it overwrites the launch copy (page texts, services, contact details).
 * It keeps uploaded page images and leaves old page keys (such as the former package prices) in place.
 */
class LaunchContentSeeder extends Seeder
{
    use WithoutModelEvents;

    // MVP portfolio filter slugs => their service in the new catalogue.
    private const RENAMED_SERVICES = [
        'website' => 'web-development',
        'social' => 'social-media-marketing',
        'video' => 'photo-video-production',
        'ads' => 'meta-ads',
        'branding' => 'branding-graphic-design',
    ];

    public function run(): void
    {
        foreach (self::RENAMED_SERVICES as $old => $new) {
            if (! Tag::withoutGlobalScopes()->where('slug', $new)->exists()) {
                Tag::withoutGlobalScopes()->where('slug', $old)->update(['slug' => $new]);
            }
        }

        $order = 0;
        foreach ((new ServiceSeeder)->services() as $slug => $data) {
            Tag::withoutGlobalScopes()->updateOrCreate(['slug' => $slug], $data + ['is_active' => true, 'order' => ++$order]);
        }

        $this->updatePages();

        Project::withoutGlobalScopes()->whereIn('slug', PortfolioSeeder::SAMPLES)->update(['is_active' => false]);
        Post::withoutGlobalScopes()->whereIn('slug', BlogSeeder::SAMPLES)->update(['is_active' => false]);

        $this->call([PortfolioSeeder::class, BlogSeeder::class, TeamSeeder::class]);

        Settings::updateOrCreate(['key' => 'phone_number'], ['value' => '033 322362']);
        Settings::updateOrCreate(['key' => 'address'], ['value' => json_encode([
            'hy' => __('common.address', [], 'hy'),
            'ru' => __('common.address', [], 'ru'),
            'en' => __('common.address', [], 'en'),
        ], JSON_UNESCAPED_UNICODE)]);

        Artisan::call('sitemap:generate');
    }

    private function updatePages(): void
    {
        foreach ((new PageSeeder)->pages() as $name => $page) {
            $row = StaticPage::where('name', $name)->first();

            if (! $row) {
                continue;
            }

            $attributes = json_decode($row->getRawOriginal('attributes'), true) ?: [];

            foreach ($page['attributes'] as $key => $value) {
                if (str_ends_with($key, '_image') && ! empty($attributes[$key])) {
                    continue;
                }

                $attributes[$key] = $value;
            }

            $attributes['meta_title'] = $page['meta_title'];
            $attributes['meta_description'] = $page['meta_description'];

            $row->fill([
                'meta_title' => $page['meta_title'],
                'meta_description' => $page['meta_description'],
                'attributes' => json_encode($attributes, JSON_UNESCAPED_UNICODE),
            ])->save();

            Cache::forget("static_page_{$name}");
            $this->command?->info("  {$name} updated.");
        }
    }
}
