<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Produto extends Model
{
    use HasFactory;

    protected $fillable = ['nome', 'descricao', 'preco', 'estoque'];

    public function estoque()
    {
        return $this->hasOne(Estoque::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
