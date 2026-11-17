<?php

declare(strict_types=1);

use VmEngine\WireUtil\Tests\Fixtures\Note;
use VmEngine\WireUtil\Tests\Fixtures\OtherNote;

it('appends a hidden delete_token that round-trips to the id', function (): void {
    $note = Note::query()->create(['title' => 'A'])->fresh();

    expect($note->toArray())->not->toHaveKey('delete_token')
        ->and(Note::validateDeleteToken($note->delete_token))->toBe((string) $note->getKey());
});

it('gives the same record the same token for the whole session', function (): void {
    $note = Note::query()->create(['title' => 'A']);

    expect($note->fresh()->delete_token)->toBe($note->fresh()->delete_token);
});

it('rejects a token issued for another model class', function (): void {
    $other = OtherNote::query()->create(['title' => 'B'])->fresh();

    expect(Note::validateDeleteToken($other->delete_token))->toBeFalse();
});

it('rejects a token from another session', function (): void {
    $token = Note::query()->create(['title' => 'A'])->fresh()->delete_token;
    session(['dToken' => bin2hex(random_bytes(16))]);

    expect(Note::validateDeleteToken($token))->toBeFalse();
});

it('rejects garbage', function (mixed $token): void {
    expect(Note::validateDeleteToken($token))->toBeFalse();
})->with([null, '', 'not-a-token', 42, [['x']]]);

it('validates a bulk selection all-or-nothing', function (): void {
    $a = Note::query()->create(['title' => 'A'])->fresh();
    $b = Note::query()->create(['title' => 'B'])->fresh();

    expect(Note::validateDeleteTokens([$a->delete_token, $b->delete_token, $a->delete_token]))
        ->toBe([(string) $a->getKey(), (string) $b->getKey()])
        ->and(Note::validateDeleteTokens([$a->delete_token, 'forged']))->toBeFalse();
});
