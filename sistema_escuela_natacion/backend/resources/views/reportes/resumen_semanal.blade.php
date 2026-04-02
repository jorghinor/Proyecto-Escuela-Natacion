<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resumen semanal</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #111; }
        .header { text-align: center; margin-bottom: 16px; }
        .title { font-size: 18px; font-weight: bold; }
        .muted { color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f5f5f5; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">{{ $titulo }}</div>
        <div class="muted">{{ $alumno->nombres }} {{ $alumno->apellidos }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Semana (Lunes)</th>
                <th>Programadas</th>
                <th>Dictadas</th>
                <th>Canceladas</th>
                <th>Asistio</th>
                <th>Falto</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($rows as $row)
            <tr>
                <td>{{ $row['semana'] }}</td>
                <td>{{ $row['programadas'] }}</td>
                <td>{{ $row['dictadas'] }}</td>
                <td>{{ $row['canceladas'] }}</td>
                <td>{{ $row['asistio'] }}</td>
                <td>{{ $row['falto'] }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</body>
</html>
