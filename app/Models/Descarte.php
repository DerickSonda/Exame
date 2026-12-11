<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Descarte extends Model
{
    protected $fillable = ['ponto_coleta_id', 'cidadao_nome', 'peso_kg'];
}
