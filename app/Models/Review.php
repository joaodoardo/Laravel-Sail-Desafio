<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    public function produto()
    {
        return $this->belongsTo(Produto::class);
    }

    protected $fillable = ['nome_usuario', 'nota', 'comentario', 'produto_id'];
}
