<?php

declare(strict_types=1);

namespace App\MoonShine\Resources;

use Illuminate\Database\Eloquent\Model;
use App\Models\NavigationMenu;

use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Switcher;
use MoonShine\UI\Fields\Select;
use MoonShine\Support\ListOf;
use MoonShine\Laravel\Enums\Action;

/**
 * @extends ModelResource<NavigationMenu>
 */
class NavigationMenuResource extends ModelResource
{
    protected string $model = NavigationMenu::class;

    protected string $title = 'Navigation Menus';

    protected array $with = ['parent'];

    protected function indexFields(): iterable
    {
        return [
            ID::make()->sortable(),
            Text::make('Label', 'label')->sortable(),
            Text::make('URL', 'url')->sortable(),
            Number::make('Order', 'order')->sortable(),
            Switcher::make('Active', 'is_active')->sortable(),
        ];
    }

    protected function formFields(): iterable
    {
        return [
            ID::make()->sortable(),
            Text::make('Label', 'label')
                ->required()
                ->sortable(),
            Text::make('URL', 'url')
                ->required()
                ->sortable(),
            Number::make('Order', 'order')
                ->default(0)
                ->sortable(),
            Switcher::make('Active', 'is_active')
                ->sortable(),
            BelongsTo::make('Parent Menu', 'parent', resource: self::class)
                ->nullable(),
            Select::make('Target', 'target')
                ->options([
                    '_self' => 'Same Window',
                    '_blank' => 'New Window',
                ])
                ->default('_self'),
            Text::make('Icon', 'icon'),
            Text::make('CSS Class', 'css_class'),
        ];
    }

    public function rules(mixed $item): array
    {
        return [
            'label' => 'required|string|max:255',
            'url' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:navigation_menus,id',
            'order' => 'integer',
            'is_active' => 'boolean',
            'target' => 'in:_self,_blank',
            'icon' => 'nullable|string|max:255',
            'css_class' => 'nullable|string|max:255',
        ];
    }

    public function search(): array
    {
        return ['label', 'url'];
    }

    public function filters(): array
    {
        return [
            Switcher::make('Active', 'is_active'),
        ];
    }

    protected function activeActions(): ListOf
    {
        return new ListOf(Action::class, [
            Action::CREATE,
            Action::VIEW,
            Action::UPDATE,
            Action::DELETE,
            Action::MASS_DELETE,
        ]);
    }
}
