<?php

namespace Awcodes\TableRepeater\Tests\Fixtures;

use Awcodes\TableRepeater\Components\TableRepeater;
use Awcodes\TableRepeater\Header;
use Awcodes\TableRepeater\Tests\Models\Page;
use Filament\Forms;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Illuminate\View\View;
use Livewire\Component;

class Livewire extends Component implements HasActions, HasSchemas
{
    use InteractsWithActions;
    use InteractsWithSchemas;

    public ?array $data = [];

    public static function make(): static
    {
        return new static();
    }

    public function mount(): void
    {
        $this->form->fill();
    }

    public function data($data): static
    {
        $this->data = $data;

        return $this;
    }

    public function getData(): ?array
    {
        return $this->data;
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $model = app($this->form->getModel());

        $model->update($data);
    }

    public function create(): void
    {
        $data = $this->form->getState();
        $model = app($this->form->getModel());

        $model->create($data);
    }

    public function form(Schema $form): Schema
    {
        return $form
            ->statePath('data')
            ->model(Page::class)
            ->schema(static::getFullFormSchema());
    }

    public function render(): View
    {
        return view('fixtures.form');
    }

    public static function getFullFormSchema(): array
    {
        return [
            TableRepeater::make('table_repeater')
                ->headers(static::getRepeaterHeaders())
                ->schema(static::getRepeaterFormSchema()),
        ];
    }

    public static function getRepeaterHeaders(): array
    {
        return [
            Header::make('name'),
        ];
    }

    public static function getRepeaterFormSchema(): array
    {
        return [
            Forms\Components\TextInput::make('name'),
        ];
    }
}
