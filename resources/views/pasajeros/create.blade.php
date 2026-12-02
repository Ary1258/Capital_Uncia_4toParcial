<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Pasajero</title>
</head>
<body>

<h1>REGISTRAR PASAJERO</h1>

<form action="{{ route('pasajeros.store') }}" method="POST">
    @csrf

    CI:
    <input type="text" name="ci_pasajero" value="{{ old('ci_pasajero') }}">
    @error('ci_pasajero') <p>{{ $message }}</p> @enderror
    <br><br>

    Nombres:
    <input type="text" name="nombres" value="{{ old('nombres') }}">
    @error('nombres') <p>{{ $message }}</p> @enderror
    <br><br>

    Apellidos:
    <input type="text" name="apellidos" value="{{ old('apellidos') }}">
    @error('apellidos') <p>{{ $message }}</p> @enderror
    <br><br>

    Edad:
    <input type="number" name="edad" value="{{ old('edad') }}">
    <br><br>

    Teléfono:
    <input type="text" name="telefono" value="{{ old('telefono') }}">
    <br><br>

    Género:
    <select name="genero">
        <option value="">Seleccione</option>
        <option value="Masculino">Masculino</option>
        <option value="Femenino">Femenino</option>
    </select>
    <br><br>

    Procedencia:
    <input type="text" name="procedencia" value="{{ old('procedencia') }}">
    <br><br>

    <button type="submit">Guardar pasajero</button>

</form>

<a href="{{ route('pasajeros.index') }}">Volver</a>

</body>
</html>