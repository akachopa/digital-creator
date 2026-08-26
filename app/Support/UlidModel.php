<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

abstract class UlidModel extends Model
{
    use HasUlids;

    public $incrementing = false;

    protected $keyType = 'string';
}
