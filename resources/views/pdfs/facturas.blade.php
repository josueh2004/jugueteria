<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Listado de Facturas</title>
    <style>
        body { font-family: Arial, sans-serif; }
        h1 { text-align: center; color: #FF6B6B; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .footer { text-align: center; margin-top: 30px; font-size: 12px; color: #777; }
    </style>
</head>
<body>
    <h1>🧾 Listado de Facturas</h1>
    <p>Fecha de generación: {{ now()->format('d/m/Y H:i:s') }}</p>
    
    <table>
        <thead>
            <tr>
                <th>Folio</th>
                <th>Cliente</th>
                <th>RFC</th>
                <th>Fecha</th>
                <th>Total</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($facturas as $factura)
            <tr>
                <td>{{ $factura->folio }}</td>
                <td>{{ $factura->cliente->nombre ?? 'N/A' }}</td>
                <td>{{ $factura->cliente->rfc ?? 'N/A' }}</td>
                <td>{{ $factura->fecha }}</td>
                <td>${{ number_format($factura->total, 2) }}</td>
                <td>{{ $factura->estado->nombre ?? 'N/A' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="footer">
        <p>© {{ date('Y') }} Juguetería Feliz - Los mejores juguetes para tus pequeños</p>
    </div>
</body>
</html>