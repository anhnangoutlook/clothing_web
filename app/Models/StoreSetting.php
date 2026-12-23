<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreSetting extends Model
{
    protected $primaryKey = 'setting_id';

    protected $fillable = ['key', 'value'];
}
