<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Factura {{ $factura->folio }}</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { color: #FF6B6B; margin: 0; }
        .info { margin-bottom: 20px; }
        .info table { width: 100%; }
        .info td { padding: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .total { text-align: right; margin-top: 20px; font-size: 18px; font-weight: bold; }
        .footer { text-align: center; margin-top: 30px; font-size: 12px; color: #777; }
        .observaciones { margin-top: 20px; padding: 10px; background: #f5f5f5; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Juguetería Feliz</h1>
        <h2>Factura {{ $factura->folio }}</h2>
    </div>
    
    <div class="info">
        <table>
            <tr><td><strong>Cliente:</strong></td><td>{{ $factura->cliente->nombre ?? 'N/A' }}</td></tr>
            <tr><td><strong>RFC:</strong></td><td>{{ $factura->cliente->rfc ?? 'N/A' }}</td></tr>
            <tr><td><strong>Dirección:</strong></td><td>{{ $factura->cliente->direccion ?? 'N/A' }}</td></tr>
            <tr><td><strong>Fecha:</strong></td><td>{{ $factura->fecha }}</td></tr>
            <tr><td><strong>Forma de Pago:</strong></td><td>{{ $factura->formaPago->nombre ?? 'N/A' }}</td></tr>
            <tr><td><strong>Estado:</strong></td><td>{{ $factura->estado->nombre ?? 'N/A' }}</td></tr>
        </table>
    </div>
    
    <table>
        <thead>
            <tr><th>Producto</th><th>Cantidad</th><th>Precio</th><th>Subtotal</th></tr>
        </thead>
        <tbody>
            @if($factura->pedido)
            <tr>
                <td>{{ $factura->pedido->producto->nombre ?? 'N/A' }}</td>
                <td>{{ $factura->pedido->cantidad ?? 0 }}</td>
                <td>${{ number_format($factura->pedido->precio_unitario ?? 0, 2) }}</td>
                <td>${{ number_format($factura->pedido->subtotal ?? 0, 2) }}</td>
            </tr>
            @endif
        </tbody>
    </table>
    
    <div class="total">
        TOTAL: ${{ number_format($factura->total, 2) }}
    </div>
    
    @if($factura->observaciones)
    <div class="observaciones">
        <strong>Observaciones:</strong>
        <p>{!! $factura->observaciones !!}</p>
    </div>
    @endif
    
    <div class="footer">
        <p>© {{ date('Y') }} Juguetería Feliz - Los mejores juguetes para tus pequeños</p>
    </div>
</body>
</html>