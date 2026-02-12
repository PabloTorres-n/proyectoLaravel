@extends("plantilla")
@section("contenido")
    <h2>Clientes</h2>
    <br>
        <a href="{{ route('clientes.create') }}">agregar nuevo</a>
    <br><br><br>

    @if(session('mensaje'))

            <span>{{  session('mensaje')}}</span>
    @endif
    <br><br>

    <table border="1">
        <tr>
            <th>id</th>
            <th>nombre</th>
            <th>ap_paterno</th>
            <th>ap_materno</th>
            <th>RFC</th>
            <th>telefono</th>
            <th>correo</th>
        </tr>
    @foreach($clientes as $cli)
        <tr>
            <td>{{$cli->id}}</td>
            <td>{{$cli->nombre}}</td>
            <td>{{$cli->ap_paterno}}</td>
            <td>{{$cli->ap_materno}}</td>
            <td>{{$cli->RFC}}</td>
            <td>{{$cli->telefono}}</td>
            <td>{{$cli->email}}</td>
            <td>
         
                <form action="{{route('clientes.destroy',$cli->id)}}" method="post" onsubmit="return confirm('seguro que desesa eliminar el registro {{$cli->nombre}} {{$cli->ap_paterno}}')">
                    @csrf
                    @method("DELETE")
                    
                    <input type="submit" value="eliminar">
                </form>
            </td>
            <td>
                <form action="{{ route('clientes.edit',$cli->id) }}" method="get">
                    @csrf
                    @method('GET')
                <input type="submit" value="modficar">
                </form>
            </td>
        </tr>
    @endforeach
    {{$clientes->links()}} 
    </table>
    

@endsection