<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;

abstract class Model extends EloquentModel
{
    const EMAIL_FORMAT = '/\A[^@\s]+@[^@\s]+\.[^@\s]+\z/';

    public array $errors = [];

    protected $guarded = [];

    protected $dateFormat = 'Y-m-d H:i:s.u';
}
