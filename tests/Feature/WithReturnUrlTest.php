<?php

declare(strict_types=1);

use Livewire\Livewire;
use VmEngine\WireUtil\Tests\Fixtures\FormComponent;

it('redirects back to a safe return url', function (string $back): void {
    Livewire::withQueryParams(['back' => $back])->test(FormComponent::class)
        ->call('save')
        ->assertRedirect($back);
})->with([
    'relative path' => ['/notes?page=2'],
    'same origin' => [fn (): string => url('/notes?status=paid')],
]);

it('falls back to the default route for an unsafe return url', function (string $back): void {
    Livewire::withQueryParams(['back' => $back])->test(FormComponent::class)
        ->call('save')
        ->assertRedirect(route('notes.index'));
})->with([
    'other host' => ['https://evil.test/x'],
    'protocol relative' => ['//evil.test/x'],
    'backslash' => ['/\\evil.test'],
    'javascript' => ['javascript:alert(1)'],
    'tab trick' => ['/'.chr(9).'/evil.test'],
    // PHP reads the host as the app's; browsers treat \ as / and go to evil.test.
    'backslash userinfo' => [fn (): string => str_replace('://', '://evil.test\\@', url('/notes'))],
    'other port' => [fn (): string => (string) preg_replace('#^(https?://[^/:]+)(:\d+)?#', '$1:8443', url('/notes'))],
    'empty' => [''],
]);
