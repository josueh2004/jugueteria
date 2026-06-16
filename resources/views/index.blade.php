@extends('master')

@section('title', 'Inicio')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<style>
    :root {
        --color-primario: #FF6B6B;
    }

    .main-container {
        padding: 40px 0;
    }

    .swiper {
        width: 100%;
        height: 500px;
        border-radius: 25px;
        overflow: hidden;
        background-color: white;
        box-shadow: 0 15px 35px rgba(0,0,0,0.08);
    }

    .swiper-slide {
        display: flex;
        height: 100%;
        align-items: stretch;
    }

    .slide-text-block {
        flex: 0 0 40%;
        padding: 50px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        background-color: white;
    }

    .slide-image-block {
        flex: 0 0 60%;
        background-color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .slide-image-block img {
        width: 100%;
        height: 100%;
        object-fit: contain; 
        padding: 20px;
    }

    .badge-discount {
        background-color: var(--color-primario);
        color: white;
        padding: 6px 14px;
        border-radius: 10px;
        font-weight: bold;
        width: fit-content;
        margin-bottom: 20px;
    }

    .product-title {
        color: var(--color-primario);
        font-weight: 700;
        font-size: 2.5rem;
        margin-bottom: 10px;
    }

    .price-block .current-price {
        font-size: 2.8rem;
        font-weight: 800;
        color: #2d2d2d;
    }

    .btn-buy {
        background-color: var(--color-primario);
        color: white;
        border-radius: 15px;
        padding: 14px 30px;
        font-weight: bold;
        border: none;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        width: fit-content;
    }

    .btn-buy:hover {
        background-color: #ff5252;
        transform: translateY(-3px);
        color: white;
    }

    .category-card {
        border-radius: 25px;
        border: none;
        background: white;
        text-align: center; 
    }

    .icon-display {
        font-size: 4.5rem;
        margin-bottom: 15px;
        display: block;
    }
</style>

<div class="container main-container">
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold">🎈 Juguetería Feliz 🎈</h1>
        <p class="text-muted fs-5">Los mejores juguetes para niños y niñas</p>
    </div>

    <div class="swiper mySwiper mb-5">
        <div class="swiper-wrapper">
            @forelse($promociones as $promocion)
                <div class="swiper-slide">
                    <div class="slide-text-block">
                        <span class="badge-discount">{{ $promocion->descuento }}% OFF</span>
                        <h2 class="product-title">{{ $promocion->nombre }}</h2>
                        <p class="text-muted mb-4">{{ $promocion->descripcion }}</p>
                        <div class="price-block mb-4">
                            <span class="current-price">${{ number_format($promocion->precio_con_descuento, 2) }}</span>
                        </div>
                        <a href="{{ route('juguetes.' . ($promocion->categoria == 'niño' ? 'ninos' : 'ninas')) }}" class="btn-buy">¡Comprar ahora! →</a>
                    </div>
                    <div class="slide-image-block">
                        <img src="{{ asset($promocion->imagen) }}" alt="{{ $promocion->nombre }}">
                    </div>
                </div>
            @empty
                <div class="swiper-slide">
                    <div class="slide-text-block"><h2>¡Bienvenidos!</h2></div>
                </div>
            @endforelse
        </div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-next" style="color: var(--color-primario)"></div>
        <div class="swiper-button-prev" style="color: var(--color-primario)"></div>
    </div>

    <div class="row mt-5">
        <div class="col-md-6 mb-4">
            <div class="card category-card shadow-sm p-5" style="background-color: #f0fdfa;">
                <span class="icon-display">🧸</span>
                <h3 class="fw-bold" style="color: var(--color-primario);">Juguetes para Niños</h3>
                <p class="text-muted mb-4">Carritos, pelotas, superhéroes y más aventuras.</p>
                <div class="d-flex justify-content-center">
                    <a href="{{ route('juguetes.ninos') }}" class="btn-buy">Ver juguetes de niños →</a>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card category-card shadow-sm p-5" style="background-color: #fff1f2;">
                <span class="icon-display">🎀</span>
                <h3 class="fw-bold" style="color: var(--color-primario);">Juguetes para Niñas</h3>
                <p class="text-muted mb-4">Muñecas, casitas, manualidades y más magia.</p>
                <div class="d-flex justify-content-center">
                    <a href="{{ route('juguetes.ninas') }}" class="btn-buy">Ver juguetes de niñas →</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        new Swiper('.mySwiper', {
            loop: true,
            pagination: { el: '.swiper-pagination', clickable: true },
            navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
        });
    });
</script>
@endsection