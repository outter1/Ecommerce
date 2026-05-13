<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movimento extends Model
{
    protected $fillable = [
        'produto_id', 'quantidade', 'tipo'
    ];

    public function produto(){
        return $this-> BelongsTo(Produto::class, 'produto_id');
    }
}
