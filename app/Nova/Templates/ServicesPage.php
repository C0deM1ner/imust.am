<?php

namespace App\Nova\Templates;

use App\Nova\Traits\HasMetaFields;
use Exception;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Tabs\Tab;
use Oneduo\NovaFileManager\FileManager;
use Whitecube\NovaFlexibleContent\Flexible;
use Whitecube\NovaPage\Pages\Template;

class ServicesPage extends Template
{
    use HasMetaFields;

    // The three collaboration models. Names are brand names and stay the same in every language.
    public const PACKAGES = ['start' => 'Start', 'grow' => 'Grow', 'maintain' => 'Maintain'];

    protected $jsonAttributes = [
        'hero_image',
        'start_groups',
        'grow_groups',
        'maintain_groups',
        'process_steps',
        'meta_image',
    ];

    /** @throws Exception */
    public function fields(NovaRequest $request): array
    {
        $packageTabs = [];
        foreach (self::PACKAGES as $key => $name) {
            $packageTabs[] = $this->packageTab($key, $name);
        }

        return [
            Tab::group('CONTENT', [
                Tab::make('HERO SECTION', [
                    Text::make('Eyebrow', 'hero_eyebrow')
                        ->translatable(),

                    Text::make('Title', 'hero_title')
                        ->translatable()
                        ->rules('required'),

                    Textarea::make('Lead', 'hero_lead')
                        ->translatable(),

                    FileManager::make('Background Image', 'hero_image')
                        ->nullable()
                        ->hideFromIndex(),

                    Textarea::make('Introduction', 'intro_text')
                        ->translatable()
                        ->help('The paragraph under the hero.'),
                ]),

                Tab::make('COLLABORATION MODELS', [
                    Text::make('Title', 'packages_title')
                        ->translatable(),

                    Textarea::make('Lead', 'packages_lead')
                        ->translatable(),
                ]),

                ...$packageTabs,

                Tab::make('SERVICE CATALOGUE', [
                    Text::make('Title', 'catalogue_title')
                        ->translatable(),

                    Textarea::make('Lead', 'catalogue_lead')
                        ->translatable()
                        ->help('The services themselves are edited under Service Catalogue in the menu.'),
                ]),

                Tab::make('FULL SERVICE', [
                    Text::make('Title', 'premium_title')
                        ->translatable(),

                    Text::make('Tagline', 'premium_tagline')
                        ->translatable(),

                    Textarea::make('Text', 'premium_text')
                        ->translatable(),

                    Textarea::make('Note', 'premium_note')
                        ->translatable(),

                    Text::make('Button Label', 'premium_cta')
                        ->translatable()
                        ->help('The active services from the catalogue are listed as possible components.'),
                ]),

                Tab::make('HOW WE WORK', [
                    Text::make('Title', 'process_title')
                        ->translatable(),

                    Flexible::make('Steps', 'process_steps')
                        ->addLayout('Step', 'step', [
                            Text::make('Title', 'title')
                                ->translatable()
                                ->rules('required'),

                            Textarea::make('Text', 'text')
                                ->translatable(),
                        ])
                        ->fullWidth()
                        ->button('Add Step'),
                ]),

                Tab::make('CALL TO ACTION', [
                    Text::make('Title', 'help_title')
                        ->translatable(),

                    Textarea::make('Lead', 'help_lead')
                        ->translatable(),

                    Text::make('Button Label', 'help_cta')
                        ->translatable(),
                ]),

                $this->metaFieldsTab(),
            ]),
        ];
    }

    // One collaboration model card, also shown in short on the home page. Prices are agreed individually, so there is none.
    protected function packageTab(string $key, string $name): Tab
    {
        return Tab::make('I MUST '.strtoupper($name), [
            Text::make('Label', "{$key}_label")
                ->translatable()
                ->help('The localized name shown next to the brand name, for example "Ստեղծում".'),

            Text::make('Tagline', "{$key}_summary")
                ->translatable(),

            Textarea::make('Description', "{$key}_description")
                ->translatable(),

            Flexible::make('May Include', "{$key}_groups")
                ->addLayout('Feature Group', 'group', [
                    Text::make('Group Title', 'title')
                        ->translatable()
                        ->help('For example "Depending on the project, this may include:".'),

                    Textarea::make('Features', 'features')
                        ->translatable()
                        ->help('One feature per line.'),
                ])
                ->fullWidth()
                ->button('Add Feature Group'),

            Textarea::make('Note', "{$key}_note")
                ->translatable()
                ->help('For example how the final scope is agreed.'),

            Text::make('Button Label', "{$key}_cta")
                ->translatable(),
        ]);
    }

    public function cards(NovaRequest $request): array
    {
        return [];
    }
}
