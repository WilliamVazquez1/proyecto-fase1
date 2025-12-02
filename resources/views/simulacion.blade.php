<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Simulación de Sensores</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

    <h1 class="mb-4">Datos Simulados de Sensores</h1>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Temperatura (°C)</th>
                <th>Humedad (%)</th>
                <th>Luz (Lumens)</th>
                <th>Hora</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sensores as $sensor)
            <tr>
                <td>{{ $sensor['id'] }}</td>
                <td>{{ $sensor['temperatura'] }}</td>
                <td>{{ $sensor['humedad'] }}</td>
                <td>{{ $sensor['luz'] }}</td>
                <td>{{ $sensor['hora'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <form method="get" action="/simulacion">
        <button type="submit" class="btn btn-primary mt-3">Generar nuevos datos</button>
    </form>

</body>
</html>
