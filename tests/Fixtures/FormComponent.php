<?php

declare(strict_types=1);

namespace VmEngine\WireUtil\Tests\Fixtures;

use Livewire\Component;
use VmEngine\WireUtil\WithReturnUrl;

class FormComponent extends Component
{
    use WithReturnUrl;

    public function save(): void
    {
        $this->redirectBack('notes.index');
    }

    public function render(): string
    {
        return '<div></div>';
    }
}
