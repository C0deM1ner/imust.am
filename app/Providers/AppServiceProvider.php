<?php

namespace App\Providers;

use App\View\Composers\FooterComposer;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Http::fake(['nova.laravel.com/*' => Http::response(['success' => true], 204)]);

        View::composer('partials.footer', FooterComposer::class);

        Blueprint::macro('metaFields', function () {
            $this->boolean('is_indexable')->default(true);
            $this->text('meta_title')->nullable();
            $this->text('meta_description')->nullable();
            $this->text('meta_keywords')->nullable();
            $this->string('meta_image')->nullable();
        });
    }
}
