<?php

declare(strict_types=1);

namespace VmEngine\WireUtil\Tests\Fixtures;

use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use VmEngine\WireUtil\RemembersQueryParams;
use VmEngine\WireUtil\WithSortablePagination;

class ListComponent extends Component
{
    use RemembersQueryParams;
    use WithPagination;
    use WithSortablePagination;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url]
    public string $status = 'all';

    /**
     * @return list<string>
     */
    protected function rememberedParams(): array
    {
        return ['search', 'status'];
    }

    /**
     * @return list<string>
     */
    protected function allowedSortFields(): array
    {
        return ['id', 'title'];
    }

    public function render(): string
    {
        return '<div>{{ $search }}|{{ $status }}</div>';
    }
}
