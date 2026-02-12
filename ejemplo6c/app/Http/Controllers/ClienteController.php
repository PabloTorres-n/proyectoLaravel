<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;

class ClienteController extends Controller
{
    //
    public function index(){

        $clientes = Cliente::Reorder("id","desc")->latest()->paginate();

        return view("cliente.index",["clientes"=>$clientes]);
    }

    public function store(Request $request){
     //Cliente::create($request->all());

     $cli =new Cliente;
     $cli->nombre = $request->nombre;
    $cli->ap_paterno = $request->ap_paterno;
     $cli->ap_materno= $request->ap_materno;
    $cli->RFC= $request->RFC;
     $cli->email = $request->email;
     $cli->telefono = $request->telefono;
    $cli->save();

     return redirect()->route("clientes.index")->with("mensaje","registro exitoso");
    }

    public function create(){
        return view("cliente.create");
    }

     public function update($id,Request $request){
     $clientes = Cliente::findOrFail( $id )->update( $request->all() );
    // $clientes->nombre = $request->nombre;
    // $clientes->ap_paterno = $request->ap_paterno;
    // $clientes->ap_materno= $request->ap_materno;
    // $clientes->RFC= $request->RFC;
    //  $clientes->email = $request->email;
    //  $clientes->telefono = $request->telefono;
    //  $clientes->update();
    return redirect("clientes")->with("mensaje","registro exitoso");
    
    }

    public function edit($id){
        $cliente = Cliente::find($id);
        return view("cliente.edit",["cliente"=>$cliente]);
    }

     public function destroy($id){
        $cliente=Cliente::find($id);
        $cliente->Delete();

         $clientes = Cliente::Reorder("id","desc")->latest()->paginate();

          return view("cliente.index",["clientes"=>$clientes]);
    
    }


}
