@extends("plantilla")
@section("contenido")

    <h2>Guardar cliente</h2>

    <form action="{{route('clientes.store')  }}" method="post">
        @csrf
        @method('POST')
        <table>

            <tr>
                <td>nombre:</td>
                <td><input type="text" name="nombre"></td>
            </tr>

            <tr>
                <td>ap_paterno</td>
                <td><input type="text" name="ap_paterno"></td>
            </tr>

            <tr>
                <td>ap_matenro</td>
                <td><input type="text" name="ap_materno" id=""></td>
            </tr>

            <tr>
                <td>RFC:</td>
                <td><input type="text" name="RFC"></td>
            </tr>

            <tr>
                <td>telefono:</td>
                <td><input type="text" name="telefono"></td>
            </tr>

            <tr>
                <td>email:</td>
                <td><input type="email" name="email"></td>
            </tr>

            <tr>
                <td colspan="2"> <input type="submit" value="guardar"></td>
            </tr>

        </table>
    </form>

@endsection