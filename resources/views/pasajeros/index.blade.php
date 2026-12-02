<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pasajeros - Capital Uncia</title>
</head>
<body>

<h1>CAPITAL UNCIA - PASAJEROS</h1>

<a href="{{ route('pasajeros.create') }}">Registrar pasajero</a>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@if(session('error'))
    <p style="color:red">{{ session('error') }}</p>
@endif

<table border="1" cellpadding="10">
    <tr>
        <th>CI</th>
        <th>Nombres</th>
        <th>Apellidos</th>
        <th>Edad</th>
        <th>Teléfono</th>
        <th>Género</th>
        <th>Procedencia</th>
        <th>Acciones</th>
    </tr>

    @foreach($pasajeros as $p)
    <tr>
        <td>{{ $p->ci_pasajero }}</td>
        <td>{{ $p->nombres }}</td>
        <td>{{ $p->apellidos }}</td>
        <td>{{ $p->edad }}</td>
        <td>{{ $p->telefono }}</td>
        <td>{{ $p->genero }}</td>
        <td>{{ $p->procedencia }}</td>
        <td>
            <a href="{{ route('pasajeros.edit', $p->ci_pasajero) }}">Editar</a>

            <form action="{{ route('pasajeros.destroy', $p->ci_pasajero) }}"
                  method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit"
                    onclick="return confirm('¿Eliminar pasajero?')">
                    Eliminar
                </button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

{{ $pasajeros->links() }}

</body>
</html>