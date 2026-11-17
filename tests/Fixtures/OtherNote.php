<?php

declare(strict_types=1);

namespace VmEngine\WireUtil\Tests\Fixtures;

use Illuminate\Database\Eloquent\Model;
use VmEngine\WireUtil\WithDeleteToken;

class OtherNote extends Model
{
    use WithDeleteToken;

    protected $table = 'notes';

    protected $guarded = [];
}
