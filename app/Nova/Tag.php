<?php

namespace App\Nova;

use App\Nova\Traits\HasMetaFields;
use Laravel\Nova\Fields\BelongsToMany;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Slug;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Tabs\Tab;
use Mostafaznv\NovaCkEditor\CkEditor;
use Outl1ne\NovaSortable\Traits\HasSortableRows;

class Tag extends Resource
{
    use HasMetaFields;
    use HasSortableRows;

    public static string $model = \App\Models\Tag::class;

    public static $title = 'name';

    public static $search = [
        'id',
        'slug',
        'name->hy',
        'name->ru',
        'name->en',
    ];

    public static function label(): string
    {
        return 'Services';
    }

    public static function singularLabel(): string
    {
        return 'Service';
    }

    public function fields(NovaRequest $request): array
    {
        return [
            ID::make()->sortable(),

            Boolean::make('Active', 'is_active')
                ->default(true)
                ->sortable(),

            Text::make('Name', 'name')
                ->translatable()
                ->rules('required', 'max:255')
                ->help('Shown in the service catalogue, as a portfolio filter and as a label on project cards.'),

            Select::make('Discipline', 'discipline')
                ->options(\App\Models\Tag::DISCIPLINES)
                ->displayUsingLabels()
                ->nullable()
                ->sortable()
                ->help('The home page column this service is listed in. Leave empty to list it only on the services page.'),

            Tab::group('Details', [
                Tab::make('CONTENT', [
                    Slug::make('Slug')
                        ->nullable()
                        ->hideFromIndex()
                        ->help('The service page URL (/services/web-development) and the portfolio filter value. Leave empty to make it from the English name.'),

                    Textarea::make('Summary', 'summary')
                        ->translatable()
                        ->help('The description in the service catalogue.'),

                    CkEditor::make('Page Text', 'body')
                        ->translatable()
                        ->hideFromIndex()
                        ->help('Fill this in to give the service its own page. Leave empty to show it in the catalogue only.'),

                    Text::make('Button Label', 'cta_label')
                        ->translatable()
                        ->hideFromIndex()
                        ->help('The contact button on the service page, for example "Discuss your website project".'),
                ]),

                $this->metaFieldsTab(),
            ]),

            BelongsToMany::make('Projects', 'projects', Project::class),
        ];
    }
}
