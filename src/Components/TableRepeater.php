<?php

namespace Awcodes\TableRepeater\Components;

use Closure;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Schema;

class TableRepeater extends Repeater
{
    use Concerns\CanBeStreamlined;
    use Concerns\HasBreakPoints;
    use Concerns\HasEmptyLabel;
    use Concerns\HasExtraActions;
    use Concerns\HasHeader;

    protected bool | Closure | null $showLabels = null;

    protected string $view = 'table-repeater::components.table-repeater';

    protected function setUp(): void
    {
        parent::setUp();

        $this->registerActions([
            fn (TableRepeater $component): array => $component->getExtraActions()
        ]);
    }

    public function getDefaultChildComponents(): array | Schema
    {
        $components = parent::getDefaultChildComponents();

        if ($this->shouldShowLabels()) {
            return $components;
        }

        foreach ($components instanceof Schema ? $components->getComponents(withHidden: true) : $components as $component) {
            if (
                method_exists($component, 'hiddenLabel') &&
                ! $component instanceof Placeholder
            ) {
                $component->hiddenLabel();
            }
        }

        return $components;
    }

    public function showLabels(bool | Closure | null $condition = true): static
    {
        $this->showLabels = $condition;

        return $this;
    }

    public function shouldShowLabels(): bool
    {
        return $this->evaluate($this->showLabels) ?? false;
    }

    public function getTableRepeaterAlpineAttributes(): array
    {
        return $this->getAlpineAttributes($this->getItems());
    }

    public function getTableRepeaterReorderingDescription(): string
    {
        return $this->generateReorderingDescriptionHtml($this->getItems());
    }
}
