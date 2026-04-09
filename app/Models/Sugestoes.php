<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sugestoes extends Model
{
    protected $table = 'sugestoes';

    protected $fillable = ['nome', 'preco', 'icone'];
}
