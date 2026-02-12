@extends("plantilla")
@section("contenido")


<h2>ACTULIZAR CLIENTE</h2><br>
    <form action="{{route('clientes.update', $cliente->id)  }}" method="post">
        @csrf
        @method('PUT')
        <table>

            <tr>
                <td>nombre:</td>
                <td><input type="text" name="nombre" value="{{$cliente->nombre}}"></td>
            </tr>

            <tr>
                <td>ap_paterno</td>
                <td><input type="text" name="ap_paterno" value="{{$cliente->ap_paterno  }}"></td>
            </tr>

            <tr>
                <td>ap_matenro</td>
                <td><input type="text" name="ap_materno" id="" value="{{$cliente->ap_materno  }}"></td>
            </tr>

            <tr>
                <td>RFC:</td>
                <td><input type="text" name="RFC" value="{{$cliente->RFC  }}"></td>
            </tr>

            <tr>
                <td>telefono:</td>
                <td><input type="text" name="telefono" value="{{$cliente->telefono  }}"></td>
            </tr>

            <tr>
                <td>email:</td>
                <td><input type="email" name="email" value="{{$cliente->email  }}"></td>
            </tr>

            <tr>
                <td colspan="2"> <input type="submit" value="modificar" ></td>
            </tr>

        </table>
    </form>

@endsection