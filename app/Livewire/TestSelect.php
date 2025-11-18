<?php

declare(strict_types=1);

namespace App\Livewire;

use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Components\Select;
use Filament\Forms\Contracts\HasForms;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Illuminate\Contracts\View\View;
use Livewire\Component;

final class TestSelect extends Component implements HasSchemas, HasActions
{
    use InteractsWithSchemas;
    use InteractsWithActions;

    public function form(Schema $form): Schema
    {
        return $form->components([
            Select::make('test')
                ->searchable()
                ->options(function () {
                    sleep(2);
                    return [
                        'foo',
                        'bar',
                        'baz'
                    ];
                })
        ]);
    }

    public function render(): View
    {
        return view('livewire.test-select');
    }
}
