<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

protected $table='productos'; //tabla
protected $fillable=['nombre','precio ','stock'];
 //campos permiƟdos para insercion masiva

 // Mutador para converƟr 'nombre' a mayúsculas antes de guardar
 public function setNombreAƩribute($value)
 {
 $this->aƩributes['nombre'] = strtoupper($value);
 } 

}
