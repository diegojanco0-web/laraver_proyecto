<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto; //incrustamos modelo 

class ControllerEstudiante extends Controller
{
 public function metodoinicio() 
{ 
return view('vistainicio'); 
} 

 public function metodocategorias() 
{ 
return view('categoria.categoria_index'); 
} 

 public function metodoproductos() 
{ 
 $productos=Producto::all(); //select * from productos
 //$productos=Producto::where('stock','>=',100)->get();
 return view('producto.producto_index',compact('productos')); 
}

public function nuevoproducto()
{
 return view('producto.formnuevoproducto');
} 

public function nuevoproductobd(Request $request)
{
 //https://laravel.com/docs/10.x/validation#available-validation-rules
 // Validar los datos del formulario
 // Si se quiere editar los mensajes para todo el sistema se debe editar el archivo
 // vendor\laravel\framework\src\Illuminate\Translation\lang\en\validation.php

 $request->validate([
 'nombre' => 'required|max:100',
 'precio' => 'required|numeric|min:0',
 'stock' => 'required|integer|min:0'
 ], [
 'nombre.required' => 'El campo nombre es obligatorio.',
 'nombre.max' => 'El campo nombre no debe ser mayor de 100 caracteres.',
 'precio.required' => 'El campo precio es obligatorio.',
 'precio.numeric' => 'El campo precio debe ser un número.',
 'precio.min' => 'El campo precio debe ser al menos 0.',
 'stock.required' => 'El campo stock es obligatorio.',
 'stock.integer' => 'El campo stock debe ser un número entero.',
 'stock.min' => 'El campo stock debe ser al menos 0.'
 ]);

 // Crear el nuevo producto
 Producto::create([
 'nombre' => $request->nombre,
 'precio' => $request->precio,
 'stock' => $request->stock
 ]);

 // Redireccionar con mensaje
 return redirect()->to('/producto')->with('success', 'Producto creado exitosamente.');
}

}
