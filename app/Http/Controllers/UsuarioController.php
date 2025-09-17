<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    private $usuarios=[
         ['id'=>1,'nombre'=>'usuario1'],
         ['id'=>2,'nombre'=>'usuario2'],
         ['id'=>3,'nombre'=>'usuario3']
    ];
    public function index(){
        return response()->json($this->usuarios);
    }

    public function store(Request $request){
        $nuevoUsuario=[
            'id'=>count($this->usuarios)+1,
            'nombre'=>$request->input('nombre')
        ];
        $this->usuarios[]=$nuevoUsuario;
        return response()->json($nuevoUsuario, 201);

    }

    public function show(string $id){
        $usuario=collect($this->usuarios)->firstWhere('id',$id);
        if($usuario){
            return response()->json($usuario);

        }else{
            return response()->json(['messaje'=>'usuario no encontrado'],404);
        }

    }
    public function update(Request $request,string $id){
        $usuario=collect($this->usuarios)->firstWhere('id',$id);
        if($usuario){
            $usuario['nombre']=$request->input('nombre');
            return response()->json($usuario);
        }
        return response()->json(['messaje'=>'Usuario no encontrado'],404);
    }

    public function destroy(string $id){
        $usuario=collect($this->usuarios)->firstWhere('id',$id);
        if($usuario){
            $this->usuarios=collect($this->usuarios)->reject(function($u) use($id){
                return $u['id']==$id;

            })->values()->all();
            return response()->json(['messaje'=>'Usuarios Eliminado']);
        }
        return response()->json(['messaje'=>'Usuariono encontrado']);
    }
}
