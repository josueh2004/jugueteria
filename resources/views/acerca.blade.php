@extends('master')

@section('title', 'Acerca de Nosotros')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold text-primary">Acerca de Nosotros</h1>
        <p class="lead">Conoce más sobre Juguetería Feliz</p>
    </div>
    
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card h-100 shadow">
                <div class="card-body text-center p-5">
                    <h2>Misión</h2>
                    <p class="fs-5">Ofrecer juguetes de calidad que fomenten la creatividad, el aprendizaje y la diversión sana en niños y niñas.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card h-100 shadow">
                <div class="card-body text-center p-5">
                    <h2>Visión</h2>
                    <p class="fs-5">Ser la juguetería líder en México, reconocida por la calidad y variedad de nuestros productos.</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-body p-5">
                    <h2 class="text-center mb-4">Contáctanos</h2>
                    <div class="row text-center">
                        <div class="col-md-4">
                            <h4>Dirección</h4>
                            <p>Calle Principal #123<br>Colonia Centro, CDMX</p>
                        </div>
                        <div class="col-md-4">
                            <h4>Email</h4>
                            <p>contacto@jugueteriafeliz.com</p>
                        </div>
                        <div class="col-md-4">
                            <h4>Teléfono</h4>
                            <p>(55) 1234-5678</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection