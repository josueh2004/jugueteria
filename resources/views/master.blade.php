<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Juguetería Feliz - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Comic+Neue:wght@400;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Comic Neue', cursive; }
        
        /* Hacer que el body ocupe toda la altura */
        html, body {
            height: 100%;
            margin: 0;
            display: flex;
            flex-direction: column;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e8f0fe 100%);
            flex: 1;
        }
        
        /* El contenido principal ocupa el espacio disponible */
        main {
            flex: 1;
        }
        
        .logo { max-height: 60px; }
        
        .navbar {
            background: linear-gradient(135deg, #FF6B6B 0%, #FF8E8E 100%) !important;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .navbar-brand, .nav-link {
            color: white !important;
            font-weight: bold;
        }
        
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .btn-juguete {
            background: linear-gradient(135deg, #FF6B6B 0%, #FF8E8E 100%);
            border: none;
            border-radius: 25px;
            padding: 8px 20px;
            color: white;
            font-weight: bold;
        }
        
        /* Footer pegado al final */
        footer {
            background: linear-gradient(135deg, #2C3E50 0%, #34495E 100%);
            color: white;
            border-radius: 30px 30px 0 0;
            padding: 20px 0;
            margin-top: auto;
        }
        
        h1, h2, h3 {
            color: #FF6B6B;
            font-weight: bold;
        }
        
        /* Estilos para el buscador flotante */
        #buscadorFlotante {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background: white;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            z-index: 10000;
            padding: 20px 0;
            transform: translateY(-100%);
            transition: transform 0.3s ease;
        }
        
        #buscadorFlotante.mostrar {
            transform: translateY(0);
        }
        
        #buscadorFlotante input:focus {
            border-color: #FF6B6B;
            box-shadow: none;
        }
        
        .overlay-buscar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 9999;
            display: none;
        }
    </style>
</head>
<body>
    @include('seccione.menu')
    
    <main class="py-4">
        <div class="container">
            @include('seccione.mensajes')
            @yield('content')
        </div>
    </main>
    
    @include('seccione.footer')
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    {{-- Aquí se cargan los scripts adicionales de las vistas hijas --}}
    @stack('scripts')
    
    {{-- BUSCADOR FLOTANTE ESTILO CINÉPOLIS --}}
    <div class="overlay-buscar" id="overlayBuscar"></div>
    
    <div id="buscadorFlotante">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <form action="{{ route('buscar') }}" method="GET" class="flex-grow-1 me-3">
                    <div class="input-group input-group-lg">
                        <span class="input-group-text" style="background: #FF6B6B; color: white; border: none;">🔍</span>
                        <input type="text" name="q" class="form-control" placeholder="Busca juguetes..." autofocus required>
                        <button type="submit" class="btn" style="background: #FF6B6B; color: white;">Buscar</button>
                    </div>
                </form>
                <button type="button" id="cerrarBuscar" class="btn btn-outline-secondary btn-lg">
                    ✕ Cerrar
                </button>
            </div>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btnBuscar = document.getElementById('btnBuscar');
            const buscador = document.getElementById('buscadorFlotante');
            const overlay = document.getElementById('overlayBuscar');
            const cerrar = document.getElementById('cerrarBuscar');
            
            if (btnBuscar) {
                btnBuscar.addEventListener('click', function(e) {
                    e.preventDefault();
                    buscador.classList.add('mostrar');
                    overlay.style.display = 'block';
                    document.body.style.overflow = 'hidden';
                    setTimeout(function() {
                        const input = document.querySelector('#buscadorFlotante input');
                        if (input) input.focus();
                    }, 100);
                });
            }
            
            function cerrarBuscador() {
                buscador.classList.remove('mostrar');
                overlay.style.display = 'none';
                document.body.style.overflow = '';
            }
            
            if (cerrar) {
                cerrar.addEventListener('click', cerrarBuscador);
            }
            
            if (overlay) {
                overlay.addEventListener('click', cerrarBuscador);
            }
            
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    cerrarBuscador();
                }
            });
        });
    </script>
</body>
</html>