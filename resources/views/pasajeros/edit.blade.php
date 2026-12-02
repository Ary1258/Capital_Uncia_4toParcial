<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Pasajero</title>
</head>
<body>

<h1>EDITAR PASAJERO</h1>

<form action="{{ route('pasajeros.update', $pasajero->ci_pasajero) }}"
      method="POST">

    @csrf
    @method('PUT')

    CI:
    <input type="text" value="{{ $pasajero->ci_pasajero }}" disabled>
    <br><br>

    Nombres:
    <input type="text" name="nombres" value="{{ old('nombres', $pasajero->nombres) }}">
    <br><br>

    Apellidos:
    <input type="text" name="apellidos" value="{{ old('apellidos', $pasajero->apellidos) }}">
    <br><br>

    Edad:
    <input type="number" name="edad" value="{{ old('edad', $pasajero->edad) }}">
    <br><br>

    Teléfono:
    <input type="text" name="telefono" value="{{ old('telefono', $pasajero->telefono) }}">
    <br><br>

    Género:
    <select name="genero">
        <option value="Masculino" {{ $pasajero->genero == 'Masculino' ? 'selected' : '' }}>Masculino</option>
        <option value="Femenino" {{ $pasajero->genero == 'Femenino' ? 'selected' : '' }}>Femenino</option>
    </select>
    <br><br>

    Procedencia:
    <input type="text" name="procedencia" value="{{ old('procedencia', $pasajero->procedencia) }}">
    <br><br>

    <button type="submit">Actualizar pasajero</button>

</form>

<a href="{{ route('pasajeros.index') }}">Volver</a>

</body>
</html>