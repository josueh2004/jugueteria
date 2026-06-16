<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido a Juguetería Feliz</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #FF6B6B 0%, #FF8E8E 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
        }
        .header .emoji {
            font-size: 50px;
            display: block;
            margin-bottom: 10px;
        }
        .content {
            padding: 30px;
            background: #fff;
        }
        .content p {
            color: #555;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background: #f9f9f9;
            border-radius: 10px;
            overflow: hidden;
        }
        .data-table th {
            background: #FF6B6B;
            color: white;
            padding: 12px;
            text-align: left;
            width: 40%;
        }
        .data-table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            color: #333;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(135deg, #FF6B6B 0%, #FF8E8E 100%);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            margin-top: 20px;
            transition: transform 0.3s;
        }
        .btn:hover {
            transform: scale(1.05);
        }
        .footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #999;
        }
        .footer a {
            color: #FF6B6B;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="header">
                <span class="emoji">🎈🧸🎀</span>
                <h1>¡Bienvenido a Juguetería Feliz!</h1>
            </div>
            
            <div class="content">
                <p>Hola <strong>{{ $user->name }}</strong>,</p>
                <p>¡Gracias por formar parte de nuestra gran familia! 🎉</p>
                <p>Estamos felices de tenerte con nosotros. En Juguetería Feliz encontrarás los mejores juguetes para niños y niñas.</p>
                
                <p><strong>Tus datos de acceso son:</strong></p>
                
                <table class="data-table">
                    <tr>
                        <th>📧 Email</th>
                        <td>{{ $user->email }}</td>
                    </tr>
                    <tr>
                        <th>🔒 Contraseña</th>
                        <td>La que elegiste al registrarte</td>
                    </tr>
                </table>
                
                <div style="text-align: center;">
                    <a href="{{ url('/') }}" class="btn">✨ Comenzar a comprar ✨</a>
                </div>
                
                <p style="margin-top: 30px; font-size: 14px; text-align: center;">
                    🎁 ¡Disfruta de nuestras ofertas exclusivas!
                </p>
            </div>
            
            <div class="footer">
                <p>© {{ date('Y') }} Juguetería Feliz - Los mejores juguetes para tus pequeños</p>
                <p>
                    <a href="{{ url('/') }}">Ir a la tienda</a> | 
                    <a href="#">Contacto</a> | 
                    <a href="#">Términos y condiciones</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>