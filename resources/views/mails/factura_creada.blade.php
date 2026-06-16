<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura Creada</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #FF6B6B; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; border: 1px solid #ddd; }
        .footer { text-align: center; padding: 10px; font-size: 12px; color: #777; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        .total { font-size: 18px; font-weight: bold; text-align: right; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎉 ¡Factura Generada! 🎉</h1>
        </div>
        
        <div class="content">
            <p>Hola <strong>{{ $cliente->nombre }}</strong>,</p>
            <p>Se ha generado una nueva factura con los siguientes detalles:</p>
            
            <table>
                <tr>
                    <th>Folio</th>
                    <td>{{ $factura->folio }}</td>
                </tr>
                <tr>
                    <th>Fecha</th>
                    <td>{{ $factura->fecha }}</td>
                </tr>
                <tr>
                    <th>Total</th>
                    <td><strong>${{ number_format($factura->total, 2) }}</strong></td>
                </tr>
                <tr>
                    <th>Forma de Pago</th>
                    <td>{{ $factura->formaPago->nombre ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Estado</th>
                    <td>{{ $factura->estado->nombre ?? 'N/A' }}</td>
                </tr>
            </table>
            
            @if($factura->observaciones)
            <div style="margin-top: 20px; padding: 10px; background: #f5f5f5;">
                <strong>Observaciones:</strong>
                <p>{!! $factura->observaciones !!}</p>
            </div>
            @endif
            
            <p style="margin-top: 30px;">¡Gracias por tu compra!</p>
            <p><strong>Juguetería Feliz</strong></p>
        </div>
        
        <div class="footer">
            <p>© {{ date('Y') }} Juguetería Feliz - Los mejores juguetes para tus pequeños</p>
        </div>
    </div>
</body>
</html>