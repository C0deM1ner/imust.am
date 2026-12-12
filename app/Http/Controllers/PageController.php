<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Models\Post;
use App\Models\Project;
use App\Models\Tag;
use App\Models\TeamMember;
use App\Support\StructuredData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('home', [
            'content' => page('home-page'),
            'services' => page('services-page'),
            'catalogue' => Tag::all(),
            'posts' => Post::newestFirst()->take(3)->get(),
        ]);
    }

    public function about(): View
    {
        return view('about', [
            'content' => page('about-page'),
            'team' => TeamMember::all(),
            'projects' => Project::with('tags')->take(5)->get(),
        ]);
    }

    public function services(): View
    {
        return view('services', [
            'content' => page('services-page'),
            'services' => Tag::all(),
        ]);
    }

    public function service(Tag $tag): View
    {
        abort_unless($tag->hasPage(), 404);

        return view('service', [
            'service' => $tag,
            'content' => $tag,
            'listing' => page('services-page'),
            'others' => Tag::whereKeyNot($tag->getKey())->get()->filter->hasPage(),
            'schema' => [
                StructuredData::service($tag),
                StructuredData::breadcrumbs([
                    __('common.nav.home') => route('home'),
                    __('common.nav.services') => route('services'),
                    $tag->name => route('services.show', $tag),
                ]),
            ],
        ]);
    }

    public function contact(Request $request): View
    {
        $package = $request->query('package');
        $service = Tag::firstWhere('slug', $request->query('service'));

        return view('contact', [
            'selectedPackage' => $service ? 'service' : (in_array($package, StoreContactRequest::PACKAGES, true) ? $package : 'unsure'),
            'prefill' => $service ? __('contact.form.service_prefill', ['service' => $service->name]) : '',
            'content' => page('contact-page'),
            'email' => setting('email', config('app.contact.email')),
            'phone' => setting('phone_number', config('app.contact.phone')),
            'address' => setting('address', __('common.address')),
            'mapUrl' => 'https://www.google.com/maps/search/?api=1&query='.urlencode(__('common.address', [], 'en')),
        ]);
    }
}
