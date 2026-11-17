<?php

declare(strict_types=1);

use Livewire\Livewire;
use VmEngine\WireUtil\Tests\Fixtures\ListComponent;

use function Livewire\invade;

it('toggles direction on the same column and starts a new column ascending', function (): void {
    Livewire::test(ListComponent::class)
        ->assertSet('sortField', 'id')->assertSet('sortDirection', 'desc')
        ->call('sortBy', 'id')->assertSet('sortDirection', 'asc')
        ->call('sortBy', 'id')->assertSet('sortDirection', 'desc')
        ->call('sortBy', 'title')->assertSet('sortField', 'title')->assertSet('sortDirection', 'asc');
});

it('falls back to id for a field outside the whitelist and to desc for a bad direction', function (): void {
    $component = Livewire::test(ListComponent::class)->set('sortField', 'password')->set('sortDirection', 'sideways');

    expect(invade($component->instance())->validatedSortField())->toBe('id')
        ->and(invade($component->instance())->validatedSortDirection())->toBe('desc');
});

it('clamps a forged per-page value to the allowed sizes', function (int $given, int $used): void {
    $component = Livewire::test(ListComponent::class)->set('perPage', $given);

    expect(invade($component->instance())->validatedPerPage())->toBe($used);
})->with([[25, 25], [100000, 15], [0, 15], [-5, 15]]);

it('goes back to page 1 when the sort or per-page value changes', function (string $change): void {
    $component = Livewire::test(ListComponent::class)->call('gotoPage', 3);
    expect($component->instance()->getPage())->toBe(3);

    $change === 'sort' ? $component->call('sortBy', 'title') : $component->set('perPage', 25);

    expect($component->instance()->getPage())->toBe(1);
})->with(['sort', 'perPage']);

it('keeps the page when another property changes', function (): void {
    $component = Livewire::test(ListComponent::class)->call('gotoPage', 3)->set('status', 'paid');

    expect($component->instance()->getPage())->toBe(3);
});
