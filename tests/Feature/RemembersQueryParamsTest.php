<?php

declare(strict_types=1);

use Livewire\Livewire;
use VmEngine\WireUtil\Tests\Fixtures\ListComponent;

const SYNC_URL_JS = "(query) => { const url = new URL(window.location.href); Object.entries(query).forEach(([key, value]) => url.searchParams.set(key, value)); window.history.replaceState(window.history.state, '', url); }";

it('remembers params in the session and restores them, with the url synced, when the url has none', function (): void {
    Livewire::test(ListComponent::class)->set('search', 'invoice')->set('status', 'paid');

    Livewire::test(ListComponent::class)
        ->assertSet('search', 'invoice')
        ->assertSet('status', 'paid')
        ->assertJs(SYNC_URL_JS, ['q' => 'invoice', 'status' => 'paid']);
});

it('lets the url win over the session', function (): void {
    Livewire::test(ListComponent::class)->set('search', 'invoice');

    Livewire::withQueryParams(['q' => 'receipt'])->test(ListComponent::class)
        ->assertSet('search', 'receipt');
});

it('reads the page url from the referer on livewire update requests', function (): void {
    Livewire::test(ListComponent::class)->set('search', 'invoice');

    // Components mounted during an update request (lazy, nested) only see the page URL in the Referer.
    Livewire::withHeaders(['Referer' => 'http://localhost/notes?q=receipt', 'X-Livewire' => '1'])->test(ListComponent::class)
        ->assertSet('search', 'receipt');
});

it('ignores the referer on a full page load, where it is the previous page', function (): void {
    Livewire::test(ListComponent::class)->set('search', 'invoice');

    Livewire::withHeaders(['Referer' => 'http://localhost/other-list?q=receipt'])->test(ListComponent::class)
        ->assertSet('search', 'invoice');
});

it('skips a stored value that no longer fits the property type', function (): void {
    // e.g. a deploy changed the property's type while old sessions still hold the old value.
    session(['wire-util:query_params:'.ListComponent::class => ['search' => ['stale'], 'status' => 'paid']]);

    Livewire::test(ListComponent::class)
        ->assertSet('search', '')
        ->assertSet('status', 'paid')
        ->assertJs(SYNC_URL_JS, ['status' => 'paid']);
});

it('queues no url sync when nothing was restored', function (): void {
    Livewire::test(ListComponent::class)->assertNoJs();
});

it('forgets remembered params for good when called from an action', function (): void {
    // The end-of-request save must not write the values straight back.
    Livewire::test(ListComponent::class)->set('search', 'invoice')->call('forgetRememberedParams');

    expect(session('wire-util:query_params:'.ListComponent::class))->toBeNull();

    Livewire::test(ListComponent::class)->assertSet('search', '')->assertNoJs();
});

it('remembers again on the next request after forgetting', function (): void {
    Livewire::test(ListComponent::class)
        ->call('forgetRememberedParams')
        ->set('search', 'receipt');

    Livewire::test(ListComponent::class)->assertSet('search', 'receipt');
});
