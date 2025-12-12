<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pene extends Model
{
     protected $table = 'Pene';

      protected $fillable = [
      'id',
    'NombreP', 
    'CantidadP',
    ];
}
