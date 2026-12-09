<html lang="es-MX" style="--app-height: 993px;">

<head>
    <title>Calculadora |ZEEKR Interlomas</title>
    <link rel="stylesheet" href="{{ URL::asset('assets/css/calculadora/clientlib-dependencies.min.css')}}" type="text/css">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/calculadora/slick.css')}}" type="text/css">
     <link rel="icon" href="{{ URL::asset('favicon.png') }}">
    <link href="{{ URL::asset('assets/css/bootstrap.min.css')}}" rel="stylesheet">
      {{-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css"> --}}
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('assets/css/calculadora/calculator.css')}}">
    <style>
        @font-face {
      font-family: ZeekrHeadline;
      font-weight: normal;
      src: url("{{ URL::asset('assets/fonts/ZeekrHeadline-Regular.ttf') }}");
    }

    @font-face {
      font-family: ZeekrHeadline;
      font-weight: 500;
      src: url("{{ URL::asset('assets/fonts/ZeekrHeadline-Medium.ttf') }}");
    }

    @font-face {
      font-family: ZeekrText;
      font-weight: 400;
      src: url("{{ URL::asset('assets/fonts/ZeekrText-Regular.ttf') }}");
    }

    @font-face {
      font-family: ZeekrText;
      font-weight: 400;
      src: url("{{ URL::asset('assets/fonts/ZeekrText-Regular.ttf') }}");
    }

    @font-face {
      font-family: ZeekrText;
      font-weight: 500;
      src: url("{{ URL::asset('assets/fonts/ZeekrText-Medium.ttf') }}");
    }

    .form-control {
        display: block;
        width: 100%;
        padding: 0.375rem 0.75rem; /* altura y relleno interno */
        font-size: 1rem;
        font-weight: 400;
        line-height: 1.5;
        color: #212529;
        background-color: #fff;
        background-clip: padding-box;
        border: 1px solid #ced4da; /* borde gris */
        border-radius: 0.25rem;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }

        .form-control:focus {
        color: #212529;
        background-color: #fff;
        border-color: #86b7fe; /* azul claro */
        outline: 0;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }

        .form-control::placeholder {
        color: #6c757d;
        opacity: 1;
        }

        .form-control:disabled,
        .form-control[readonly] {
        background-color: #e9ecef;
        opacity: 1;
        }

    </style>

</head>

<body class="page basicpage peeking-nav-hidden peeking-nav-sticky peeking-nav-shadow">    
    
    <div class="container-fluid p-0">
        <div class="row"><!-- row -->
            <div class="col-sm-12 col-lg-12 ">
                           <a class="navbar-brand text-brand" href="{{ route('home') }}">
                    <img src="{{ URL::asset('assets/images/ZeekrInterlomasB.png') }}" class="logo img-black"
                        height="60px" alt="Logo Zeekr"></a>
            </div>
            <div class="col-sm-12 col-lg-12 ">
                
                <div class="row calculator-wrapper">
                    <div class="col-12">
                        <h2 class="calculator-title">Consumo estimado mensual</h2>
                    </div>
                    <div class="col-12 col-lg-6 calculator-container-range">
                        <h3 class="calculator-subtitle">¿Cuántos km recorres en tus trayectos diarios?</h3>
                        <label for="calculator-select-mobile" class="calculator-description" style="color: rgb(227, 135, 51) !important;">Selecciona tu modelo</label>
                        <select class="form-control" aria-label="Seleccione tu modelo" id="modeloSelect">                                
                            @foreach ($modelos as $value)
                                 <option value="{{ $value->ID }}"
                                    data-descripcion="{{ $value->Descripcion }}"
                                    data-autonomia="{{ $value->Autonomia }}"
                                    data-bateria="{{ $value->Bateria }}"
                                    data-preciokwh="{{ $value->PrecioKWH }}"
                                    data-preciogas="{{ $value->PrecioGas }}"
                                    data-rendimiento="{{ $value->Rendimiento }}"
                                    data-Imagen="{{ asset(is_file(base_path($__w = preg_replace('/\.(png|jpe?g)$/i', '.webp', (string) $value->Imagen))) ? $__w : $value->Imagen) }}" >{{-- [CWV] usa la version .webp si existe --}}
                                    {{ $value->Descripcion }}
                                </option>                         
                            @endforeach
                        </select>
                        
                        <div class="range-wrapper">
                            <input class="range-line" id="kmRange" type="range" value="10" min="1" max="" step="1"
                                style="background: linear-gradient(to right, rgb(227, 135, 51) 1.8315%, transparent 1.8315%), repeating-linear-gradient(to left, rgb(227, 135, 51) 0px, rgb(227, 135, 51) 1px, transparent 0px, transparent 5px);">
                            <span  id="kmSelected" class="calculator-km-selected" style="left: 2.89927px;">10 km</span>
                        </div>

                        <div class="row col-12 calculator-costos desktop">
                            <div class="col-12">
                                <h2>Costo mensual</h2>
                            </div>
                            <div class="col-4 col-lg-4">
                                <h3>Carga con electricidad</h3>
                                <p><span>$</span><span class="electric">181.94</span><span class="sticky-icon-wrap">⁠
                                        <button class="tooltip-trigger"
                                            aria-label="Haga click para ver el aviso de privacidad"
                                            data-trigger="modal.open" data-modal-content-id="ct-title-info-electric"
                                            data-modal-tooltip="true" tabindex="0">
                                            <svg class="icon icon-info" viewBox="0 0 13 13" aria-hidden="true">
                                                <path
                                                    d="M6.5.5c-3.3 0-6 2.7-6 6s2.7 6 6 6 6-2.7 6-6-2.7-6-6-6m0 1c2.757 0 5 2.243 5 5s-2.243 5-5 5-5-2.243-5-5 2.243-5 5-5">
                                                </path>
                                                <path
                                                    d="M7.75 3.8501c0 .2-.05.35-.2.5-.15.15-.3.2-.5.2s-.35-.05-.5-.2c-.15-.15-.2-.3-.2-.5s.05-.35.2-.5c.15-.15.3-.2.5-.2s.35.05.5.2c.1.15.2.3.2.5M7 7.5001h.45c-.4 1.45-.9 1.85-1.55 1.85-.25 0-.5-.05-.6-.15-.1-.1-.2-.3-.2-.5 0-.15.05-.35.15-.7l.55-1.5c.05-.1.05-.2-.3-.25v-.1c.35-.05.3 0 .25 0-.15 0-.35.2-.55.35h-.45c.4-.6.9-1.05 1.6-1.05.25 0 .45.05.55.2.1.15.2.3.2.5 0 .15-.05.4-.2.75l-.5 1.4c-.05.2-.1.3-.1.35 0 .05 0 .05.05.05s.05.05.1.05c.1 0 .15-.05.3-.2.15-.15.2-.25.25-1.05">
                                                </path>
                                            </svg>
                                        </button>
                                    </span></p>
                            </div>
                            <div class="col-4">
                                <h3>Carga con gasolina</h3>
                                <p><span>$</span><span class="gas">603.00</span><span class="sticky-icon-wrap">⁠
                                        <button class="tooltip-trigger"
                                            aria-label="Haga click para ver el aviso de privacidad"
                                            data-trigger="modal.open" data-modal-content-id="ct-title-info-gas"
                                            data-modal-tooltip="true" tabindex="0">
                                            <svg class="icon icon-info" viewBox="0 0 13 13" aria-hidden="true">
                                                <path
                                                    d="M6.5.5c-3.3 0-6 2.7-6 6s2.7 6 6 6 6-2.7 6-6-2.7-6-6-6m0 1c2.757 0 5 2.243 5 5s-2.243 5-5 5-5-2.243-5-5 2.243-5 5-5">
                                                </path>
                                                <path
                                                    d="M7.75 3.8501c0 .2-.05.35-.2.5-.15.15-.3.2-.5.2s-.35-.05-.5-.2c-.15-.15-.2-.3-.2-.5s.05-.35.2-.5c.15-.15.3-.2.5-.2s.35.05.5.2c.1.15.2.3.2.5M7 7.5001h.45c-.4 1.45-.9 1.85-1.55 1.85-.25 0-.5-.05-.6-.15-.1-.1-.2-.3-.2-.5 0-.15.05-.35.15-.7l.55-1.5c.05-.1.05-.2-.3-.25v-.1c.35-.05.3 0 .25 0-.15 0-.35.2-.55.35h-.45c.4-.6.9-1.05 1.6-1.05.25 0 .45.05.55.2.1.15.2.3.2.5 0 .15-.05.4-.2.75l-.5 1.4c-.05.2-.1.3-.1.35 0 .05 0 .05.05.05s.05.05.1.05c.1 0 .15-.05.3-.2.15-.15.2-.25.25-1.05">
                                                </path>
                                            </svg>
                                        </button>
                                    </span></p>
                            </div>
                            <div class="col-4">
                                <h3>Ahorro anual</h3>
                                <p><span></span><span class="ahorro">$5,052.77</span><span class="sticky-icon-wrap">⁠
                                        <button class="tooltip-trigger"
                                            aria-label="Haga click para ver el aviso de privacidad"
                                            data-trigger="modal.open" data-modal-content-id="ct-title-info-gas"
                                            data-modal-tooltip="true" tabindex="0">
                                            <svg class="icon icon-info" viewBox="0 0 13 13" aria-hidden="true">
                                                <path
                                                    d="M6.5.5c-3.3 0-6 2.7-6 6s2.7 6 6 6 6-2.7 6-6-2.7-6-6-6m0 1c2.757 0 5 2.243 5 5s-2.243 5-5 5-5-2.243-5-5 2.243-5 5-5">
                                                </path>
                                                <path
                                                    d="M7.75 3.8501c0 .2-.05.35-.2.5-.15.15-.3.2-.5.2s-.35-.05-.5-.2c-.15-.15-.2-.3-.2-.5s.05-.35.2-.5c.15-.15.3-.2.5-.2s.35.05.5.2c.1.15.2.3.2.5M7 7.5001h.45c-.4 1.45-.9 1.85-1.55 1.85-.25 0-.5-.05-.6-.15-.1-.1-.2-.3-.2-.5 0-.15.05-.35.15-.7l.55-1.5c.05-.1.05-.2-.3-.25v-.1c.35-.05.3 0 .25 0-.15 0-.35.2-.55.35h-.45c.4-.6.9-1.05 1.6-1.05.25 0 .45.05.55.2.1.15.2.3.2.5 0 .15-.05.4-.2.75l-.5 1.4c-.05.2-.1.3-.1.35 0 .05 0 .05.05.05s.05.05.1.05c.1 0 .15-.05.3-.2.15-.15.2-.25.25-1.05">
                                                </path>
                                            </svg>
                                        </button>
                                    </span></p>
                            </div>
                        </div>
                    </div>


                    <div class="col-12 col-lg-6 calculator-container-results">
                        <div class="row calculator-info">                            
                            <p  id="calculatorText" class="calculator-description"></p>
                            <div class="col-4 divider offset-4 offset-lg-2" style="top: -70px;">
                                
                                <p id="khwunidad">100 kWh</p>
                                <div>
                                    <h4 class="days">55</h4>
                                    <h5 class="days-load">días</h5>
                                    <span class="disclaimer" > entre <br>cargas<span class="sticky-icon-wrap">⁠
                                            <button class="tooltip-trigger"
                                                aria-label="Haga click para ver el aviso de privacidad"
                                                data-trigger="modal.open" data-modal-content-id="ct-title-info-carga"
                                                data-modal-tooltip="true" tabindex="0">
                                                <svg class="icon icon-info" viewBox="0 0 13 13" aria-hidden="true">
                                                    <path
                                                        d="M6.5.5c-3.3 0-6 2.7-6 6s2.7 6 6 6 6-2.7 6-6-2.7-6-6-6m0 1c2.757 0 5 2.243 5 5s-2.243 5-5 5-5-2.243-5-5 2.243-5 5-5">
                                                    </path>
                                                    <path
                                                        d="M7.75 3.8501c0 .2-.05.35-.2.5-.15.15-.3.2-.5.2s-.35-.05-.5-.2c-.15-.15-.2-.3-.2-.5s.05-.35.2-.5c.15-.15.3-.2.5-.2s.35.05.5.2c.1.15.2.3.2.5M7 7.5001h.45c-.4 1.45-.9 1.85-1.55 1.85-.25 0-.5-.05-.6-.15-.1-.1-.2-.3-.2-.5 0-.15.05-.35.15-.7l.55-1.5c.05-.1.05-.2-.3-.25v-.1c.35-.05.3 0 .25 0-.15 0-.35.2-.55.35h-.45c.4-.6.9-1.05 1.6-1.05.25 0 .45.05.55.2.1.15.2.3.2.5 0 .15-.05.4-.2.75l-.5 1.4c-.05.2-.1.3-.1.35 0 .05 0 .05.05.05s.05.05.1.05c.1 0 .15-.05.3-.2.15-.15.2-.25.25-1.05">
                                                    </path>
                                                </svg>
                                            </button>
                                            <div class="modal-temp-content" data-modal-content="ct-title-info-carga"
                                                role="alertdialog" aria-modal="true" aria-hidden="true">
                                                <div class="tooltip-content">
                                                    <div class="tooltip-text">
                                                        <p>
                                                            <span id="cargadias"></span>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </span></span>
                                </div>
                            </div>
                            <div class="col-4 divider month-data" style="top: -100px;">
                                <div>
                                    <h4 class="per-month">1</h4>
                                    <h5 class="month-load">carga</h5>
                                    <span class="disclaimer"> por <br>mes<span class="sticky-icon-wrap">⁠
                                            <button class="tooltip-trigger"
                                                aria-label="Haga click para ver el aviso de privacidad"
                                                data-trigger="modal.open" data-modal-content-id="ct-title-info-month"
                                                data-modal-tooltip="true" tabindex="0">
                                                <svg class="icon icon-info" viewBox="0 0 13 13" aria-hidden="true">
                                                    <path
                                                        d="M6.5.5c-3.3 0-6 2.7-6 6s2.7 6 6 6 6-2.7 6-6-2.7-6-6-6m0 1c2.757 0 5 2.243 5 5s-2.243 5-5 5-5-2.243-5-5 2.243-5 5-5">
                                                    </path>
                                                    <path
                                                        d="M7.75 3.8501c0 .2-.05.35-.2.5-.15.15-.3.2-.5.2s-.35-.05-.5-.2c-.15-.15-.2-.3-.2-.5s.05-.35.2-.5c.15-.15.3-.2.5-.2s.35.05.5.2c.1.15.2.3.2.5M7 7.5001h.45c-.4 1.45-.9 1.85-1.55 1.85-.25 0-.5-.05-.6-.15-.1-.1-.2-.3-.2-.5 0-.15.05-.35.15-.7l.55-1.5c.05-.1.05-.2-.3-.25v-.1c.35-.05.3 0 .25 0-.15 0-.35.2-.55.35h-.45c.4-.6.9-1.05 1.6-1.05.25 0 .45.05.55.2.1.15.2.3.2.5 0 .15-.05.4-.2.75l-.5 1.4c-.05.2-.1.3-.1.35 0 .05 0 .05.05.05s.05.05.1.05c.1 0 .15-.05.3-.2.15-.15.2-.25.25-1.05">
                                                    </path>
                                                </svg>
                                            </button>
                                            <div class="modal-temp-content" data-modal-content="ct-title-info-month"
                                                role="alertdialog" aria-modal="true" aria-hidden="true">
                                                <div class="tooltip-content">
                                                    <div class="tooltip-text">
                                                        <p>
                                                            <span id="cargames"></span>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </span></span>
                                </div>
                            </div>
                        </div>
                        <div class="calculator-img">
                            {{-- [CWV] La imagen del primer modelo va desde el HTML (antes la ponia el JS al
                                 cargar: LCP tardio) y con su proporcion reservada (evita el salto CLS).
                                 aspect-ratio "auto": al cambiar de modelo usa la proporcion real de la nueva imagen. --}}
                            @php
                                $__first = collect($modelos)->first();
                                $__img = '';
                                if ($__first && $__first->Imagen) {
                                    $__w = preg_replace('/\.(png|jpe?g)$/i', '.webp', (string) $__first->Imagen);
                                    $__img = is_file(base_path($__w)) ? $__w : $__first->Imagen;
                                }
                                $__dim = ($__img && is_file(base_path($__img))) ? @getimagesize(base_path($__img)) : null;
                            @endphp
                            <img id="modeloImagen" src="{{ $__img ? asset($__img) : '' }}"
                                @if ($__dim) style="aspect-ratio: auto {{ $__dim[0] }} / {{ $__dim[1] }}" @endif
                                fetchpriority="high"
                                alt="Modelo seleccionado">
                        </div>
                    </div>
                    <div class="row col-12 calculator-costos mobile">
                        <div class="col-12">
                            <h2>Costo mensual</h2>
                        </div>
                        <div class="col-12">
                            <h3>Carga con electricidad</h3>
                            <p><span>$</span><span class="electric">181.94</span><span class="sticky-icon-wrap">⁠
                                    <button class="tooltip-trigger"
                                        aria-label="Haga click para ver el aviso de privacidad"
                                        data-trigger="modal.open" data-modal-content-id="ct-title-info-electric"
                                        data-modal-tooltip="true" tabindex="0">
                                        <svg class="icon icon-info" viewBox="0 0 13 13" aria-hidden="true">
                                            <path
                                                d="M6.5.5c-3.3 0-6 2.7-6 6s2.7 6 6 6 6-2.7 6-6-2.7-6-6-6m0 1c2.757 0 5 2.243 5 5s-2.243 5-5 5-5-2.243-5-5 2.243-5 5-5">
                                            </path>
                                            <path
                                                d="M7.75 3.8501c0 .2-.05.35-.2.5-.15.15-.3.2-.5.2s-.35-.05-.5-.2c-.15-.15-.2-.3-.2-.5s.05-.35.2-.5c.15-.15.3-.2.5-.2s.35.05.5.2c.1.15.2.3.2.5M7 7.5001h.45c-.4 1.45-.9 1.85-1.55 1.85-.25 0-.5-.05-.6-.15-.1-.1-.2-.3-.2-.5 0-.15.05-.35.15-.7l.55-1.5c.05-.1.05-.2-.3-.25v-.1c.35-.05.3 0 .25 0-.15 0-.35.2-.55.35h-.45c.4-.6.9-1.05 1.6-1.05.25 0 .45.05.55.2.1.15.2.3.2.5 0 .15-.05.4-.2.75l-.5 1.4c-.05.2-.1.3-.1.35 0 .05 0 .05.05.05s.05.05.1.05c.1 0 .15-.05.3-.2.15-.15.2-.25.25-1.05">
                                            </path>
                                        </svg>
                                    </button>
                                </span></p>
                            <div class="modal-temp-content" data-modal-content="ct-title-info-electric"
                                role="alertdialog" aria-modal="true" aria-hidden="true">
                                <div class="tooltip-content">
                                    <div class="tooltip-text">
                                        <p>
                                            <span id="cargaelectricidad">
                                                
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <p></p>
                        </div>
                        <div class="col-12">
                            <h3>Carga con gasolina</h3>
                            <p><span>$</span><span class="gas">603.00</span><span class="sticky-icon-wrap">⁠
                                    <button class="tooltip-trigger"
                                        aria-label="Haga click para ver el aviso de privacidad"
                                        data-trigger="modal.open" data-modal-content-id="ct-title-info-gas"
                                        data-modal-tooltip="true" tabindex="0">
                                        <svg class="icon icon-info" viewBox="0 0 13 13" aria-hidden="true">
                                            <path
                                                d="M6.5.5c-3.3 0-6 2.7-6 6s2.7 6 6 6 6-2.7 6-6-2.7-6-6-6m0 1c2.757 0 5 2.243 5 5s-2.243 5-5 5-5-2.243-5-5 2.243-5 5-5">
                                            </path>
                                            <path
                                                d="M7.75 3.8501c0 .2-.05.35-.2.5-.15.15-.3.2-.5.2s-.35-.05-.5-.2c-.15-.15-.2-.3-.2-.5s.05-.35.2-.5c.15-.15.3-.2.5-.2s.35.05.5.2c.1.15.2.3.2.5M7 7.5001h.45c-.4 1.45-.9 1.85-1.55 1.85-.25 0-.5-.05-.6-.15-.1-.1-.2-.3-.2-.5 0-.15.05-.35.15-.7l.55-1.5c.05-.1.05-.2-.3-.25v-.1c.35-.05.3 0 .25 0-.15 0-.35.2-.55.35h-.45c.4-.6.9-1.05 1.6-1.05.25 0 .45.05.55.2.1.15.2.3.2.5 0 .15-.05.4-.2.75l-.5 1.4c-.05.2-.1.3-.1.35 0 .05 0 .05.05.05s.05.05.1.05c.1 0 .15-.05.3-.2.15-.15.2-.25.25-1.05">
                                            </path>
                                        </svg>
                                    </button>
                                </span></p>
                            <div class="modal-temp-content" data-modal-content="ct-title-info-gas" role="alertdialog"
                                aria-modal="true" aria-hidden="true">
                                <div class="tooltip-content">
                                    <div class="tooltip-text">
                                        <p>
                                            <span id="cargagasolina">
                                                
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <p></p>
                        </div>
                        <div class="col-12">
                            <h3>Ahorro anual</h3>
                            <p><span></span><span class="ahorro">$5,052.77</span><span class="sticky-icon-wrap">⁠
                                    <button class="tooltip-trigger"
                                        aria-label="Haga click para ver el aviso de privacidad"
                                        data-trigger="modal.open" data-modal-content-id="ct-title-info-gas"
                                        data-modal-tooltip="true" tabindex="0">
                                        <svg class="icon icon-info" viewBox="0 0 13 13" aria-hidden="true">
                                            <path
                                                d="M6.5.5c-3.3 0-6 2.7-6 6s2.7 6 6 6 6-2.7 6-6-2.7-6-6-6m0 1c2.757 0 5 2.243 5 5s-2.243 5-5 5-5-2.243-5-5 2.243-5 5-5">
                                            </path>
                                            <path
                                                d="M7.75 3.8501c0 .2-.05.35-.2.5-.15.15-.3.2-.5.2s-.35-.05-.5-.2c-.15-.15-.2-.3-.2-.5s.05-.35.2-.5c.15-.15.3-.2.5-.2s.35.05.5.2c.1.15.2.3.2.5M7 7.5001h.45c-.4 1.45-.9 1.85-1.55 1.85-.25 0-.5-.05-.6-.15-.1-.1-.2-.3-.2-.5 0-.15.05-.35.15-.7l.55-1.5c.05-.1.05-.2-.3-.25v-.1c.35-.05.3 0 .25 0-.15 0-.35.2-.55.35h-.45c.4-.6.9-1.05 1.6-1.05.25 0 .45.05.55.2.1.15.2.3.2.5 0 .15-.05.4-.2.75l-.5 1.4c-.05.2-.1.3-.1.35 0 .05 0 .05.05.05s.05.05.1.05c.1 0 .15-.05.3-.2.15-.15.2-.25.25-1.05">
                                            </path>
                                        </svg>
                                    </button>
                                </span></p>
                            <div class="modal-temp-content" data-modal-content="ct-title-info-gas" role="alertdialog"
                                aria-modal="true" aria-hidden="true">
                                <div class="tooltip-content">
                                    <div class="tooltip-text">
                                        <p>
                                            <span id="cargagasolina">
                                                
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <p></p>
                        </div>
                    </div>

                </div>
                <script type="text/javascript"
                    src="{{ URL::asset('assets/js/calculadora/calculator.js')}}"></script>
            </div><!-- Column -->

        </div><!-- /row -->
    </div><!-- /container -->


    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    {{-- <script src="https://www.hyundai.com.mx/resources/js/slick.js?inode=09b9b664-22db-4498-baf1-48f5577002e5"></script> --}}
    <script src="https://www.hyundai.com.mx/resources/js/utils.min.js?inode=4d17a509-0efb-4805-a302-475fcca969e2"></script>
    {{-- <script src="https://cdn.jsdelivr.net/npm/jarallax@2/dist/jarallax.min.js" defer=""></script> --}}
    {{-- <script src="https://www.hyundai.com.mx/resources/js/ease360.js?inode=76674dcc-801c-44b3-9a82-2f10a896b8dd"></script> --}}
    {{-- <script src="https://www.hyundai.com.mx/resources/js/pano2VR.js?inode=7e61073c-f996-4b34-88be-ff341f9fa31d" async=""></script> --}}
    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/iframe-resizer/4.3.9/iframeResizer.min.js" defer=""></script> --}}
    {{-- <script src="https://malsup.github.io/jquery.blockUI.js"></script>  --}}

    <script>
    document.addEventListener('DOMContentLoaded', function () {

        const select = document.getElementById('modeloSelect');
        const img    = document.getElementById('modeloImagen');
        const range  = document.getElementById('kmRange');
        const label  = document.getElementById('kmSelected');
        const text   = document.getElementById('calculatorText');
        const cargadias   = document.getElementById('cargadias');
        const cargames   = document.getElementById('cargames');
        const cargaelectricidad   = document.getElementById('cargaelectricidad');
        const cargagasolina   = document.getElementById('cargagasolina');
        const khwunidad   = document.getElementById('khwunidad');
    

        function pintarRange(valor, max) {
            const percent = (valor / max) * 100;
            range.style.background = `
                linear-gradient(
                    to right,
                    rgb(227, 135, 51) ${percent}%,
                    #e5e5e5 ${percent}%
                )
            `;
        }

        function actualizarImagen() {
            const option = select.options[select.selectedIndex];
            const nuevaImagen = option.dataset.imagen;

            if (nuevaImagen) {
                img.src = nuevaImagen;

                // (opcional) mejorar UX en carga
                img.style.opacity = '0';
                img.onload = () => img.style.opacity = '1';
            }
        }
        

        function actualizarUI() {
            actualizarImagen();
            const option   = select.options[select.selectedIndex];
            const modelo   = option.dataset.descripcion;
            const autonomia = parseInt(option.dataset.autonomia, 10);
            const bateria = parseInt(option.dataset.bateria, 10);
            const preciogas = parseFloat(option.dataset.preciogas, 2);
            const rendimiento = parseFloat(option.dataset.rendimiento);
            const PreciokWh = parseFloat(option.dataset.preciokwh, 10);
            const ConsumokWh100km =  (bateria/autonomia) * 100;
            const Costopor100km = ConsumokWh100km * PreciokWh;
            const Costoporkm = parseFloat(Costopor100km /100, 2).toFixed(2);
            let txtKMSelected = $('.calculator-km-selected'),rangeElem = $('.range-line');
            txtKMSelected.text(rangeElem.val().toString().replace(/\B(?=(\d{3})+(?!\d))/g, ','));
            
            const Costomensual = Costoporkm * (txtKMSelected.text() * 30);

            const Costoporkmgasolina = parseFloat(option.dataset.preciogas, 10) / parseFloat(option.dataset.rendimiento, 10);
            const Costomensualgasolina = Costoporkmgasolina * (txtKMSelected.text() * 30);
            const AhorromensualEVvsgasolina = Costomensualgasolina - Costomensual;
            
            const Ahorroa5anios = AhorromensualEVvsgasolina * 60;
            const Ahorroanual= AhorromensualEVvsgasolina * 12;

            let gas, electric, perMonth,days;
            const kmMensuales = txtKMSelected.text() * 30;
            electric = Number((kmMensuales * Costoporkm)).toFixed(2);
            perMonth = Math.round(kmMensuales/autonomia);
            electric = electric.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            $('.electric').text(electric);
            days = Math.round( autonomia/txtKMSelected.text());
            gas = Number((kmMensuales * Costoporkmgasolina)).toFixed(2);
            gas =gas.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            $('.gas').text(gas);
            $('.per-month').text(perMonth);
            $('.days').text(days);
            if(days < 2){
                $('.days-load').text('día');
            }else{
                $('.days-load').text('días');
            }
            if(perMonth == 1){
                $('.month-load').text('carga');
            }else{
                $('.month-load').text('cargas');
            }
            const formatoMXN = new Intl.NumberFormat('es-MX', {
                style: 'currency',
                currency: 'MXN',
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }).format(Ahorroanual);
            $('.ahorro').text(formatoMXN);

            // Texto
            text.textContent =
                `Calcula el número de días de viaje entre cargas para ${modelo}.`;
            khwunidad.textContent = `${bateria} kWh`;
            cargadias.textContent = `La información contenida es de referencia
                                                                y es calculada con base en la autonomía de
                                                                su ${modelo}, los valores podrán variar
                                                                dependiendo del uso, tiempo de carga y/o
                                                                cargador utilizado, entre otros. Para más
                                                                información consulte su Manual de Usuario
                                                                y/o Ficha Técnica de la unidad.`;
            cargames.textContent = `La información contenida es de referencia
                                                                y es calculada con base en la autonomía de
                                                                su ${modelo}, los valores podrán variar
                                                                dependiendo del uso, tiempo de carga y/o
                                                                cargador utilizado, entre otros. Para más
                                                                información consulte su Manual de Usuario
                                                                y/o Ficha Técnica de la unidad.`;
            cargaelectricidad.textContent = `La información contenida es de referencia y fue calculada
                                                con un valor de $${Costoporkm} por km conforme a los costos
                                                publicados por CFE. Los datos podrán variar conforme al
                                                precio determinado por CFE.`;                                                                
            cargagasolina.textContent = `La información contenida es de referencia y es calculada
                                                con un valor de $${preciogas} por litro y a un rendimiento de ${rendimiento}km
                                                por litro (la información podrá variar dependiendo del
                                                precio de gasolina vigente, las condiciones geográficas
                                                donde se ubique dicho auto, hábitos de manejo, entre
                                                otros).`
                                                // Actualizar max
            range.max = autonomia;

            // Ajustar valor si se pasa
            if (+range.value > autonomia) {
                range.value = autonomia;
            }

            // Label
            label.textContent = range.value + ' km';

            // 🔥 FORZAR REPINTADO
            pintarRange(range.value, autonomia);
        }

        // Eventos
        select.addEventListener('change', actualizarUI);
        select.addEventListener('change', actualizarImagen);

        range.addEventListener('input', function () {
            label.textContent = this.value + ' km';
            pintarRange(this.value, this.max);
        });

        // Inicial
        actualizarUI();
    });
</script>




    <script type="module">

        const headerTemplate = document.createElement('template');

        export class Header extends HTMLElement {
            constructor() {
                super();
                const headerComponent = document.getElementsByTagName('header-component').item(0);
                headerComponent.appendChild(headerTemplate.content);
            }

            connectedCallback() {
                var $document = $(document);
                var debounce = hma.utils.debounce;
                var ghSearchInputSelector = ".global-header-search-input";
                var ghSearchButtonSelector = ".global-header-search-svg";
                var ghSearchSuggestionsContainerSelector = ".global-header-search-suggestions";
                var ghSearchInput = $(ghSearchInputSelector);
                var ghDropdown = $(".global-header-dropdown");
                var ghSearchSuggestionsContainer = $(ghSearchSuggestionsContainerSelector);
                var MIN_PREDICTIVE_RESULTS_LENGTH = 3;
                var focusableElementsString = 'a[href], area[href], input:not([disabled]), select:not([disabled]), textarea:not([disabled]), button:not([disabled]), iframe, object, embed, [tabindex="0"], [contenteditable]';
                var firstTabStop;
                var lastTabStop;

                function navigationInit() {
                    updateAriaHiddenDetail();
                    window.addEventListener("resize", debounce(updateAriaHiddenDetail, 250));
                    $(".global-header-menu-toggle").on("click.globalHeadertoggleMenu", triggerHeaderMenuToggle);
                    $(".global-header-nav-link").on("focusin.globalHeaderActiveNav mouseover.globalHeaderActiveNav", function () {
                        var item = $(this);
                        mainNavActiveItem(item);
                    });
                    $(".global-header-nav-link").on("focusout.globalHeaderRemoveActiveNav mouseleave.globalHeaderRemoveActiveNav", mainNavRemoveActive);
                    $(window).on("resize.globalHeaderPositionUnderline", positionMainUnderline);
                    setInitialUnderlinePosition();
                    searchInputInit();
                    searchFocusInit();
                    appHeight();
                }

                function appHeight() {
                    const doc = document.documentElement
                    doc.style.setProperty('--app-height', `${window.innerHeight}px`)
                }

                function updateAriaHiddenDetail() {
                    if (window.innerWidth > 640) {
                        $(".global-header-logo-large").attr("aria-hidden", "false");
                        $(".global-header-logo-small").attr("aria-hidden", "true");
                    } else {
                        $(".global-header-logo-large").attr("aria-hidden", "true");
                        $(".global-header-logo-small").attr("aria-hidden", "false");
                    }
                }

                function searchInputInit() {
                    ghSearchInput.off("input.globalNavSearchInput");
                    ghSearchInput.on("input.globalNavSearchInput", function () {
                        if (this.value.length >= MIN_PREDICTIVE_RESULTS_LENGTH) {
                            performSearch(this.value);
                        } else {
                            ghSearchSuggestionsContainer.empty();
                            hideSearchResultLayout();
                        }
                    });
                }

                function searchFocusInit() {
                    $("".concat(ghSearchInputSelector, ",").concat(ghSearchButtonSelector)).off("focusin.globalNavSearchFocus");
                    $("".concat(ghSearchInputSelector, ",").concat(ghSearchButtonSelector)).on("focusin.globalNavSearchFocus", function () {
                        if (ghSearchSuggestionsContainer.children().length) {
                            displaySearchResultLayout();
                        }
                    });
                }

                function performSearch(searchValue) {
                    var baseUrl = hma.services.meta.get("service:search-suggestions");
                    var search = "?q=" + encodeURIComponent(searchValue);
                    axios.get(baseUrl + search).then(function (_ref) {
                        var data = _ref.data;
                        if (ghSearchInput.val() !== searchValue) {
                            return;
                        }
                        ghSearchSuggestionsContainer.empty();
                        var hrefBaseUrl = ghSearchSuggestionsContainer.parents("[data-search-page]").attr("data-search-page");
                        if (searchValue === "") {
                            return;
                        }
                        data.response.docs.forEach(function (result) {
                            ghSearchSuggestionsContainer.append(buildPredictiveSearchItem(result.title, searchValue, hrefBaseUrl));
                        });
                        displaySearchResultLayout();
                    });
                }

                function buildPredictiveSearchItem(itemText, searchValue, hrefBaseUrl) {
                    var linkText =
                        itemText.toLowerCase().indexOf(searchValue.toLowerCase()) === 0
                            ? '<span class="global-header-search-suggestion-already-typed">' + itemText.substring(0, searchValue.length) + "</span>" + itemText.substring(searchValue.length)
                            : itemText;
                    return $('<a\n        href="'.concat(hrefBaseUrl + encodeURIComponent(itemText), '"\n        class="global-header-search-suggestion"\n      >').concat(linkText, "</a>"));
                }

                function displaySearchResultLayout() {
                    $(ghDropdown).addClass("global-header-active-search");
                    searchResultListenersOn();
                }

                function hideSearchResultLayout() {
                    $(ghDropdown).removeClass("global-header-active-search");
                    searchResultListenersOff();
                }

                function searchResultListenersOn() {
                    searchResultListenersOff();
                    searchResultClickListenerOn();
                    searchResultFocusListenerOn();
                }

                function searchResultListenersOff() {
                    searchResultClickListenerOff();
                    searchResultFocusListenerOff();
                }

                function searchResultClickListenerOn() {
                    searchResultClickListenerOff();
                    $document.on("click.navSearchResults", searchResultCheckEventElement);
                }

                function searchResultClickListenerOff() {
                    $document.off("click.navSearchResults");
                }

                function searchResultFocusListenerOn() {
                    searchResultFocusListenerOff();
                    $document.on("focusin.navSearchResults", searchResultCheckEventElement);
                }

                function searchResultFocusListenerOff() {
                    $document.off("focusin.navSearchResults");
                }

                function searchResultCheckEventElement(event) {
                    var $target = $(event.target);
                    if (!$target.is(ghSearchInputSelector) && !$target.is(ghSearchButtonSelector) && !$target.is(ghSearchSuggestionsContainerSelector) && !$target.parents().is(ghSearchSuggestionsContainerSelector)) {
                        hideSearchResultLayout();
                    }
                }

                function mainNavRemoveActive() {
                    $(".global-header-nav-link").removeClass("global-header-nav-link-active");
                }

                function mainNavActiveItem(item) {
                    mainNavRemoveActive();
                    item.addClass("global-header-nav-link-active");
                    positionMainUnderline();
                }

                function positionMainUnderline() {
                    if ($(".global-header-nav-link-active").length > 0) {
                        var x = Math.round($(".global-header-nav-link-active").offset().left - $(".global-header-nav").offset().left);
                        var activeWidth = Math.round($(".global-header-nav-link-active").outerWidth());
                        $(".global-header-nav-underline")
                            .css("transform", "translateX(" + x + "px)")
                            .css("width", activeWidth + "px");
                    }
                }

                function setInitialUnderlinePosition() {
                    var initialUnderlineCenterPos = Math.round($(".global-header-nav").width() / 2) - 60;
                    $(".global-header-nav-underline").css("transform", "translateX(" + initialUnderlineCenterPos + "px)");
                }

                function triggerHeaderMenuToggle() {
                    if (isHeaderDropdownOpen()) {
                        $(document).off("click.globalHeaderBackdrop touchend.globalHeaderBackdrop");
                        $(window).off("keydown.globalHeaderEsc", toggleMenuOnEsc);
                        $(ghDropdown).off("keydown.headerTab", tabTrapKey);
                        $(".global-header")
                            .removeClass("global-header-dropdown-is-open")
                            .delay(400)
                            .queue(function () {
                                hma.backdrop.off("global-header-backdrop");
                                hideSearchResultLayout();
                                $(this).dequeue();
                            });
                        $('body').removeClass("no-scroll");
                        var ariaLableMenuOpen = $(".global-header-menu-toggle").data("open-submenu-text");
                        $(".global-header-menu-toggle").attr("aria-label", ariaLableMenuOpen);
                    } else {
                        var focusableElements = $(ghDropdown).find(focusableElementsString);
                        firstTabStop = $(".global-header-menu-toggle");
                        lastTabStop = focusableElements[focusableElements.length - 1];
                        $(document).on("click.globalHeaderBackdrop touchend.globalHeaderBackdrop", ".backdrop", triggerHeaderMenuToggle);
                        $(window).on("keydown.globalHeaderEsc", toggleMenuOnEsc);
                        $(ghDropdown).on("keydown.headerTab", tabTrapKey);
                        $(".global-header").addClass("global-header-dropdown-is-open");
                        $('body').addClass("no-scroll");
                        hma.backdrop.on("global-header-backdrop");
                        var ariaLableMenuClose = $(".global-header-menu-toggle").data("close-submenu-text");
                        $(".global-header-menu-toggle").attr("aria-label", ariaLableMenuClose);
                    }
                    $(".global-header-menu-toggle").focus();
                }

                function isHeaderDropdownOpen() {
                    return $(".global-header").hasClass("global-header-dropdown-is-open");
                }

                function toggleMenuOnEsc(e) {
                    if (e.keyCode === 27) {
                        triggerHeaderMenuToggle();
                    }
                }

                function tabTrapKey(e) {
                    if (e.keyCode === 9) {
                        if (e.shiftKey) {
                            if (document.activeElement === firstTabStop) {
                                e.preventDefault();
                                lastTabStop.focus();
                            }
                        } else if (document.activeElement === lastTabStop) {
                            e.preventDefault();
                            firstTabStop.focus();
                        }
                    }
                }

                navigationInit();
            }
        }

        customElements.define('header-component', Header);
    </script>
    <script type="module">
        const footerTemplate = document.createElement('template');
        export class Footer extends HTMLElement {
            constructor() {
                super();
                const footerComp = document.getElementsByTagName('footer-component').item(0);
                footerComp.appendChild(footerTemplate.content);
            }

            connectedCallback() {
                function toggleFooterAccordion(footerCell) {
                    footerCell.toggleClass("footer-panel-active");
                }

                function footerInit() {
                    $(".footer-cell-accordion-toggle")
                        .off("click.footerAccordion")
                        .on("click.footerAccordion", function () {
                            var footerCell = $(this).parents(".footer-cell");
                            toggleFooterAccordion(footerCell);
                        });
                    setActiveLanguage();
                }

                function setActiveLanguage() {
                    var langFromUrl = hma.utils.extractLanguageFromUrl();
                    if (langFromUrl) {
                        $(".footer-lang .dropdown-item-active").removeClass("dropdown-item-active");
                        $('.footer-lang [data-language-code="' + langFromUrl + '"]').addClass("dropdown-item-active");
                        $(".footer-lang .footer-dropdown-button-text").html($(".footer-lang .dropdown-item-active").html());
                    }
                }

                footerInit();
            }
        }

        customElements.define('footer-component', Footer);
    </script>




    <!-- <div class="cookie-disclaimer-wrapper cookie-disclaimer-hide" data-last-updated-date="10/10/2020" role="alert"
        aria-labelledby="cookie-disclaimer-title" aria-describedby="cookie-disclaimer-desc">
        <h2 id="cookie-disclaimer-title" class="sr-only">Política de cookies</h2>
        <div class="cookie-disclaimer-action-box">

            <div id="cookie-disclaimer-desc" class="cookie-disclaimer-text">
                Hyundai Motor de México, S. de R.L. de C.V. (Hyundai) ha detectado la existencia de sitios web ajenos a
                Hyundai que pretenden engañar a las y los
                consumidores mediante ofertas falsas. Por este medio te informamos que esta es la única página oficial
                de la marca Hyundai en México en la que encontrarás
                la información oficial de los vehículos, promociones y de nuestra Red de Distribuidores Autorizados.
                Hyundai no se hará responsable de la compraventa de
                productos que se realice por cualquier tercero no autorizado.<br><br>

                Nuestro sitio utiliza cookies y tecnologías similares ("cookies"). Al hacer uso de este sitio confirmas
                estar de acuerdo en el uso de cookies,
                al igual que en nuestro <a href="/privacidad" target="_self">Aviso de Privacidad</a> y <a
                    href="/terminos" target="_self">Términos de Uso</a>.
                Para más información conoce nuestra <a href="/politica-cookies" target="_self">Política de Cookies</a>.
            </div>

            <button class="cookie-disclaimer-cta button button-navy" aria-label="Aceptar y cerrar">Aceptar y
                cerrar</button>
        </div>
        <button class="cookie-disclaimer-close-btn" aria-label="Cerrar la notificación de cookies">
            <svg class="icon icon-close" viewBox="0 0 16 16" aria-hidden="true">
                <path
                    d="M15.242 0L8.025 7.217.808 0 .1.706l7.218 7.218L.1 15.143l.708.706 7.217-7.218 7.217 7.218.707-.706-7.217-7.219L15.949.706z">
                </path>
            </svg>
        </button>
    </div> -->
















</body>

</html>