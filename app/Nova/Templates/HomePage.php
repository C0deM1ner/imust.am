<?php

namespace App\Nova\Templates;

use App\Models\Tag;
use App\Nova\Traits\HasMetaFields;
use Exception;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Tabs\Tab;
use Oneduo\NovaFileManager\FileManager;
use Whitecube\NovaFlexibleContent\Flexible;
use Whitecube\NovaPage\Pages\Template;

class HomePage extends Template
{
    use HasMetaFields;

    protected $jsonAttributes = [
        'team_roles',
        'faq_items',
        'studio_image',
        'meta_image',
    ];

    /** @throws Exception */
    public function fields(NovaRequest $request): array
    {
        return [
            Tab::group('CONTENT', [
                Tab::make('HERO SECTION', [
                    Textarea::make('Subtitle', 'hero_subtitle')
                        ->translatable()
                        ->rules('required'),

                    Textarea::make('Lead', 'hero_lead')
                        ->translatable()
                        ->help('One or two sentences under the headline.'),
                ]),

                Tab::make('DISCIPLINES SECTION', [
                    Text::make('Title', 'team_title')
                        ->translatable()
                        ->rules('required'),

                    Textarea::make('Lead', 'team_lead')
                        ->translatable(),

                    Flexible::make('Disciplines', 'team_roles')
                        ->addLayout('Discipline', 'role', [
                            Select::make('Discipline', 'discipline')
                                ->options(Tag::DISCIPLINES)
                                ->rules('required')
                                ->help('The services listed under it are the ones with this discipline in the Service Catalogue.'),

                            Text::make('Title', 'title')
                                ->translatable()
                                ->rules('required'),

                            Text::make('Text', 'text')
                                ->translatable(),
                        ])
                        ->limit(3)
                        ->fullWidth()
                        ->button('Add Discipline'),
                ]),

                Tab::make('COLLABORATION MODELS', [
                    Text::make('Title', 'packages_title')
                        ->translatable()
                        ->help('The Start, Grow and Maintain cards themselves are edited on the Services page.'),
                ]),

                Tab::make('I MUST TALKS SECTION', [
                    Text::make('Title', 'studio_title')
                        ->translatable(),

                    Textarea::make('Lead', 'studio_lead')
                        ->translatable(),

                    FileManager::make('Image', 'studio_image')
                        ->nullable()
                        ->hideFromIndex(),

                    Text::make('Image Description', 'studio_image_alt')
                        ->translatable(),
                ]),

                Tab::make('BLOG SECTION', [
                    Text::make('Title', 'blog_title')
                        ->translatable()
                        ->help('The three newest published articles are shown below it.'),
                ]),

                Tab::make('FAQ', [
                    Text::make('Title', 'faq_title')
                        ->translatable(),

                    Flexible::make('Questions', 'faq_items')
                        ->addLayout('Question', 'question', [
                            Text::make('Question', 'question')
                                ->translatable()
                                ->rules('required'),

                            Textarea::make('Answer', 'answer')
                                ->translatable()
                                ->rules('required'),
                        ])
                        ->fullWidth()
                        ->button('Add Question'),
                ]),

                Tab::make('CALL TO ACTION', [
                    Text::make('Title', 'cta_title')
                        ->translatable(),

                    Textarea::make('Lead', 'cta_lead')
                        ->translatable(),
                ]),

                $this->metaFieldsTab(),
            ]),
        ];
    }

    public function cards(NovaRequest $request): array
    {
        return [];
    }
}
