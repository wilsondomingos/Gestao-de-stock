<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    function Categorias(){
        return $this->belongsTo('App\Categoria');
    }
}
