<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recibo</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #111; }
        .header { text-align: center; margin-bottom: 16px; }
        .title { font-size: 18px; font-weight: bold; }
        .muted { color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .totals { margin-top: 12px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">Recibo de Pago</div>
        <div class="muted">Escuela de Natacion</div>
    </div>

    <table>
        <tbody>
            <tr>
                <th>Numero recibo</th>
                <td>{{ $pago->numero_recibo }}</td>
            </tr>
            <tr>
                <th>Fecha</th>
                <td>{{ optional($pago->fecha_pago)->format('Y-m-d H:i') }}</td>
            </tr>
            <tr>
                <th>Alumno</th>
                <td>{{ $pago->inscripcion?->alumno?->nombres }} {{ $pago->inscripcion?->alumno?->apellidos }}</td>
            </tr>
            <tr>
                <th>Modulo</th>
                <td>{{ $pago->inscripcion?->modulo?->nombre }}</td>
            </tr>
            <tr>
                <th>Recepcionista</th>
                <td>{{ $pago->recepcionista?->nombres }} {{ $pago->recepcionista?->apellidos }}</td>
            </tr>
            <tr>
                <th>Metodo</th>
                <td>{{ $pago->metodo_pago }}</td>
            </tr>
            <tr>
                <th>Estado</th>
                <td>{{ $pago->estado_pago }}</td>
            </tr>
        </tbody>
    </table>

    <div class="totals">
        <table>
            <tbody>
                <tr>
                    <th>Monto total</th>
                    <td>{{ number_format((float) $pago->monto_total, 2) }}</td>
                </tr>
                <tr>
                    <th>Monto pagado</th>
                    <td>{{ number_format((float) $pago->monto_pagado, 2) }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</body>
</html>
