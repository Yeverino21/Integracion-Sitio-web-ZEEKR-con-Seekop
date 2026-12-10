@extends('layouts.master')
@section('title', 'Autos Eléctricos Premium en México')
@section('description','Descubre ZEEKR Interlomas: autos eléctricos premium con autonomía superior, diseño innovador y tecnología de vanguardia. Agenda tu prueba de manejo.')
@section('keywords','Zeekr Interlomas,Autos Eléctricos,Zeekr,carros electricos,zeekr 001 precio,comprar coche electrico,autos electricos,zeekr 001,coches eléctricos precios,zeekr x,carro electrico,coches electricos,cargadores para vehiculos electricos,coches 100 electricos,vehiculos electricos')
@section('url-canocical', url()->full())

@section('og_title', 'Autos Eléctricos Premium en México')
@section('og_description', 'Descubre ZEEKR Interlomas: autos eléctricos premium con autonomía superior, diseño innovador y tecnología de vanguardia. Agenda tu prueba de manejo.')

@section('twitter_title', 'Autos Eléctricos Premium en México')
@section('twitter_description', 'Descubre ZEEKR Interlomas: autos eléctricos premium con autonomía superior, diseño innovador y tecnología de vanguardia. Agenda tu prueba de manejo.')

@section('styles')
    <link href="{{ URL::asset('assets/css/barner/owl.carousel.min.css') }}" rel="stylesheet" />
    <link href="{{ URL::asset('assets/css/Button.css') }}" rel="stylesheet" />
    <link href="{{ URL::asset('assets/css/SwiperCover.css') }}" rel="stylesheet" />
    
    <style>
        .card {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease-in-out;
        }

        .card:hover {
            transform: scale(1.03);
        }

        .card img {
            height: 200px;
            object-fit: cover;
        }

        .card-title {
            font-size: 1.2rem;
            font-weight: bold;
        }

        .btn-primary {
            border-radius: 20px;
            padding: 8px 20px;
        }
        .bg-video {
            position: relative;
            overflow: hidden;
        }

        .bg-video-element {
            position: absolute;
            top: 0;
            left: 0;
            min-width: 100%;
            min-height: 100%;
            object-fit: cover;
            z-index: -1;
        }

    </style>
    <style>
        .bg-video-element {
            width: 100%;            /* Ocupa todo el ancho del contenedor */
            height: 100%;           /* Ocupa toda la altura del contenedor */
            object-fit: cover;      /* Escala el video para cubrir el área, recortando si es necesario */
            position: absolute;     /* Opcional, si quieres que quede de fondo */
            top: 0;
            left: 0;
            z-index: -1;            /* Para que quede detrás de otros elementos */
        }
        .zk-btn, .zk-btn:active, .zk-btn:focus {
            outline: 0;
        }
        .zk-btn-round {
            border-radius: 4px;
            font-size: 16px;
            height: 48px;
            padding: 11.8px 24px;
        }
        .zk-btn-filled-dark {
            font-family: ZeekrHeadline, sans-serif;
            background: #fff4e2;
            border-color: #fff4e2;
            box-shadow: 0 2px 0 rgba(0, 0, 0, .045);
            color: #000;
            text-shadow: 0 -1px 0 rgba(0, 0, 0, .12);
        }
        .zk-btn-filled-dark:hover {
            background: #f5e1cb;
            border-color: #f5e1cb;
            color: #000;
            text-decoration: none;
        }
        .button-customizable:hover {
            background-color: #fff4e2;
            border-color: #fff4e2;
            color: #000 !important;
            text-decoration: none !important;
        }
        .button-customizable{
            color: #fff !important;
        }

        @media screen and (max-width:576px) {            
            .zk-btn-filled-dark{
                width: 100% !important;
            }
        }
    </style>
    
    <link href="{{ URL::asset('assets/css/bootstrap.min.css') }}" rel="stylesheet" />
    {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"> --}}
@endsection


@section('content')
     <!--/ Carousel Star /-->
    <div class="intro intro-carousel">
        <div id="carousel" class="owl-carousel owl-theme">
            
            <div class="carousel-item-a intro-item bg-video">
                <video autoplay muted loop playsinline preload="none" class="bg-video-element" poster="{{ URL::asset('assets/images/home/barnner/poster-7x.webp') }}">
                    {{-- [CWV] Video diferido: se carga al terminar la pagina (9.2 MB) --}}
                    <source data-src="{{ URL::asset('assets/images/home/barnner/Zeekr-7X.webm') }}" type="video/webm">
                </video>
                <div class="overlay-a"></div>
                <div class="cover-content">
                    <div class="cover-content-wrapper">
                        <div class="h2 white-text">
                            <pre style="text-wrap: wrap; white-space: pre-wrap; overflow: visible;">ZEEKR 7X</pre>
                        </div>                        
                        <p class="body2 white-text content-caption">Una nueva generación de SUV ah llegado.</p>
                    </div>
                    <div class="button-wrapper">
                        <a class="model-content-link button-link" target="_blank" href="https://api.whatsapp.com/send?phone=+5215652042441&text=Estoy interesado en manejar el ZEEKR 7X" aria-label="link">
                            <button 
                             class="ant-btn button-customizable button body5 light" type="button">
                                <span>Conoce más aquí</span>
                        </button>
                        </a>
                    </div>
                    <!--<br><br>-->
                    <!--<p class="body2 white-text content-caption">Iniciamos Preventa.</p><br>-->
                    <!--<p class="body2 white-text content-caption">Apártala y llévate estos beneficios exclusivos:</p>-->
                    <!--<ul class="body2 white-text content-caption">-->
                    <!--    <li>* Instalación de cargador domiciliario sin costo</li>-->
                    <!--    <li>* Welcome Kit exclusivo de Zeekr</li>-->
                    <!--</ul>-->
                </div>
            </div>
            
            
            <!--<div class="carousel-item-a intro-item bg-image"-->
            <!--    style="background-image: url('assets/images/home/barnner/2.webp')">-->
            <!--    <div class="overlay"></div>-->
            <!--    <div class="cover-content">-->
            <!--        <div class="cover-content-wrapper">-->
            <!--            <div class="h2 white-text">-->
            <!--                <pre style="text-wrap: wrap; white-space: pre-wrap; overflow: visible;">ZEEKR House Interlomas</pre>-->
            <!--            </div>-->
            <!--            {{-- <p class="body2 white-text content-caption">Bono de $100,000 MXN*</p> --}}-->
            <!--        </div>-->
            <!--        <div class="button-wrapper">-->
            <!--            <a href="https://api.whatsapp.com/send?phone=+5215652042441&text=Estoy interesado en visitar ZEEKR House Interlomas"-->
            <!--                target="_blank" class="model-content-link button-link" aria-label="link">-->
            <!--                <button class="ant-btn button-customizable button body5 light" type="button">-->
            <!--                    <span>Conoce más aquí</span></button>-->
            <!--            </a>-->
            <!--        </div>-->
            <!--    </div>-->
            <!--</div>-->
            
            <div class="carousel-item-a intro-item bg-image"
                style="background-image: url('assets/images/home/barnner/1754058305-25em_lhd_001_lifestyle_29.avif')">
                <div class="overlay"></div>
                <div class="cover-content">
                    <div class="cover-content-wrapper">
                        <div class="h2 white-text">
                            <pre style="text-wrap: wrap; white-space: pre-wrap; overflow: visible;">Zeekr 001 2026</pre>
                        </div>
                        <p class="body2 white-text content-caption">Nuevos colores, mismo estilo.</p> 
                    </div>
                    <div class="button-wrapper">
                        <a href="https://api.whatsapp.com/send?phone=+5215652042441&text=Estoy interesado en visitar ZEEKR 001 2026"
                            target="_blank" class="model-content-link button-link" aria-label="link">
                            <button class="ant-btn button-customizable button body5 light" type="button">
                                <span>Conoce más aquí</span></button>
                        </a>
                    </div>
                </div>
            </div>
            <div class="carousel-item-a intro-item bg-image"
                style="background-image: url('assets/images/home/barnner/1747383226-ri_bx1e_city_life_106-min.avif')">
                <div class="overlay"></div>
                <div class="cover-content">
                    <div class="cover-content-wrapper">
                        <div class="h2 white-text">
                            <pre style="text-wrap: wrap; white-space: pre-wrap; overflow: visible;">Zeekr X 2026</pre>
                        </div>
                        <p class="body2 white-text content-caption">Nueva Pantalla Deslizable, diseñado para quien ya vive en el futuro.</p> 
                    </div>
                    <div class="button-wrapper">
                        <a href="https://api.whatsapp.com/send?phone=+5215652042441&text=Estoy interesado en manejar ZEEKR X 2026"
                            target="_blank" class="model-content-link button-link" aria-label="link">
                            <button class="ant-btn button-customizable button body5 light" type="button">
                                <span>Conoce más aquí</span></button>
                        </a>
                    </div>
                </div>
            </div>

            <!--{{-- <div class="carousel-item-a intro-item bg-image"-->
            <!--    style="background-image: url('assets/images/home/barnner/Collage.webp')">-->
            <!--    <div class="overlay"></div>-->
            <!--    <div class="cover-content">-->
            <!--        <div class="cover-content-wrapper">-->
            <!--            <div class="h2 white-text">-->
            <!--                <pre style="text-wrap: wrap; white-space: pre-wrap; overflow: visible;">Zeekr Interlomas</pre>-->
            <!--            </div>-->
            <!--            <p class="body2 white-text content-caption">Bono de $100,000 MXN*</p>-->
            <!--        </div>-->
            <!--        <div class="button-wrapper">-->
            <!--            <a href="https://api.whatsapp.com/send?phone=+5215652042441&text=Estoy interesado en Zeekr Holiday para el Bono de $100,000 MXN"-->
            <!--                target="_blank" class="model-content-link button-link" aria-label="link">-->
            <!--                <button class="ant-btn button-customizable button body5 solid-white" type="button">-->
            <!--                    <span>Prueba de Manejo</span></button>-->
            <!--            </a>-->
            <!--        </div>-->
            <!--    </div>-->
            <!--</div> --}}-->

            <!--{{-- <div class="carousel-item-a intro-item bg-video">-->
            <!--    <video autoplay muted loop playsinline class="bg-video-element">-->
            <!--        <source src="assets/videos/ZEEKRInterlomasHome.mp4" type="video/mp4">-->
            <!--    </video>-->
            <!--    <div class="overlay overlay-a"></div>-->
            <!--    <div class="cover-content">-->
            <!--        <div class="cover-content-wrapper">-->
            <!--            <div class="h2 white-text">-->
            <!--                <pre style="text-wrap: wrap; white-space: pre-wrap; overflow: visible;">No es para todos, Es para ti.</pre>-->
            <!--            </div>-->
            <!--            <p class="body2 white-text content-caption">Siente el futuro hoy mismo</p> -->
            <!--        </div>-->
            <!--        <div class="button-wrapper">-->
            <!--            <a class="model-content-link" aria-label="link">-->
            <!--                <button onclick="gtag_report_conversion('https://api.whatsapp.com/send?phone=+5215652042441&amp;text=Me interesa conocer más sobre los modelos en video')"-->
            <!--                    class="ant-btn button-customizable button body5 solid-white" type="button">-->
            <!--                    <span>Ver más</span>-->
            <!--                </button>-->
            <!--            </a>-->
            <!--        </div>-->
            <!--    </div>-->
            <!--</div> --}}-->
            
        
            <div class="carousel-item-a intro-item bg-video">
                <video autoplay muted loop playsinline preload="none" class="bg-video-element" poster="{{ URL::asset('assets/images/home/barnner/poster-001.webp') }}">
                    {{-- [CWV] Video diferido (8.2 MB) --}}
                    <source data-src="assets/videos/zeekr_001.mp4" type="video/mp4">
                </video>
                <div class="overlay-a"></div>
                <div class="cover-content">
                    <div class="cover-content-wrapper">
                        <div class="h2 white-text">
                            <pre style="text-wrap: wrap; white-space: pre-wrap; overflow: visible;">ZEEKR 001</pre>
                        </div>                        
                        <p class="body2 white-text content-caption">El shooting brake de lujo.</p>
                    </div>
                    <div class="button-wrapper">
                        <a class="model-content-link button-link" aria-label="link">
                            <button onclick="gtag_report_conversion('https://api.whatsapp.com/send?phone=+5215652042441&amp;text=Me interesa agendar una prueba de manejo')"
                             class="ant-btn button-customizable button body5 light" type="button">
                                <span>Ordénalo ahora</span>
                        </button>
                        </a>
                    </div>
                </div>
            </div>

            <div class="carousel-item-a intro-item bg-video">
                <video autoplay muted loop playsinline preload="none" class="bg-video-element" poster="{{ URL::asset('assets/images/home/barnner/poster-x.webp') }}">
                    {{-- [CWV] Video diferido (9.8 MB) --}}
                    <source data-src="assets/videos/ZEEKR_X.mp4" type="video/mp4">
                </video>
                <div class="overlay-a"></div>
                <div class="cover-content">
                    <div class="cover-content-wrapper">
                        <div class="h2 white-text">
                            <pre style="text-wrap: wrap; white-space: pre-wrap; overflow: visible;">ZEEKR X</pre>
                        </div>                        
                        <p class="body2 white-text content-caption">El SUV urbano que potencializa tu estilo de vida.</p>
                    </div>
                    <div class="button-wrapper">
                        <a class="model-content-link button-link" aria-label="link">
                            <button onclick="gtag_report_conversion('https://api.whatsapp.com/send?phone=+5215652042441&amp;text=Me interesa agendar una prueba de manejo')"
                             class="ant-btn button-customizable button body5 light" type="button">
                                <span>Ordénalo ahora</span>
                        </button>
                        </a>
                    </div>
                </div>
            </div>

            {{-- <div class="carousel-item-a intro-item bg-image"
                style="background-image: url('assets/images/home/barnner/ZeekrInterlomas-Barnner-2.webp')">
                <div class="overlay overlay-a"></div>
                <div  class="cover-content">
                  <div  class="cover-content-wrapper">
                    <div  class="h2 white-text">
                      <pre  style="text-wrap: wrap; white-space: pre-wrap; overflow: visible;">Disfruta ya de Zeekr 001 </pre>
                    </div>
                    <p  class="body2 white-text content-caption">Con un 0% de comisión por apertura y tasa desde 11.99 %</p>
                  </div>
                  <div  class="button-wrapper">
                    <a href="https://api.whatsapp.com/send?phone=+5215652042441&text=Me interesa el ZEEKR 001" target="_blank"  class="model-content-link button-link" aria-label="link">
                      <button  class="ant-btn button-customizable button body5 solid-white" type="button">
                        <span>Ordénalo ahora</span>
                      </button>
                    </a>
                  </div>
                </div>              
            </div>
            <div class="carousel-item-a intro-item bg-image"
                style="background-image: url(assets/images/home/barnner/ZeekrInterlomas-Barnner-3.webp)">
                <div class="overlay overlay-a"></div>
                <div  class="cover-content">
                  <div  class="cover-content-wrapper">
                    <div  class="h2 white-text">
                      <pre 
                        style="text-wrap: wrap; white-space: pre-wrap; overflow: visible;">Zeekr X es el SUV urbano de tus sueños.</pre>
                    </div>
                    <p  class="body2 white-text content-caption"> Ahora con el 0% de comisión por
                      apertura y tasa desde 11.99 %.</p>
                  </div>
                  <div  class="button-wrapper"><a href="https://api.whatsapp.com/send?phone=+5215652042441&text=Me interesa el ZEEKR X" target="_blank"
                      class="model-content-link button-link"
                      aria-label="link">
                      <button class="ant-btn button-customizable button body5 solid-white" type="button">
                      <span>Ordénalo ahora</span></button></a></div>
                </div>              
            </div> --}}

            <div class="carousel-item-a intro-item bg-image"
                style="background-image: url(assets/images/home/barnner/ZeekrInterlomas-Barnner-4.webp)">
                <div class="cover-content">
                    <div class="cover-content-wrapper">
                        <div class="h2 white-text">
                            <pre style="text-wrap: wrap; white-space: pre-wrap; overflow: visible;">Desarrollando experiencias innovadoras
                      </pre>
                        </div>
                        <p class="body2 white-text content-caption">En una vida de movilidad eléctrica
                            pura.</p>
                    </div>
                    <div class="button-wrapper">
                        <a href="{{ route('Modelos.Zeekr-001') }}" class="model-content-link button-link" aria-label="link">
                            <button class="ant-btn button-customizable button body5 light" type="button">
                                <span>Descubre 001</span>
                            </button>
                        </a>
                        <a href="{{ route('Modelos.Zeekr-X') }}" class="model-content-link button-link" aria-label="link">
                            <button class="ant-btn button-customizable button body5 light" type="button">
                                <span>Descubre X</span>
                            </button>
                        </a>
                        <a class="model-content-link button-link" aria-label="link">
                            <button class="ant-btn button-customizable button body5 light" onclick="gtag_report_conversion('https://api.whatsapp.com/send?phone=+5215652042441&text=Me interesa agendar una prueba de manejo')" type="button">
                                <span>Agenda tu prueba de manejo</span>
                            </button>
                        </a>
                    </div>
                </div>
            </div>


        </div>
    </div>
    <!--/ Carousel end /-->

    <section data-v-6abf81e9="" class="slogan" index="1" __typename="SloganRecord">
        <div data-v-6abf81e9="" class="slogan-content header-container white-text h4">
            <div data-v-6abf81e9="">
                <p>La primera luz del día conecta el hoy y el mañana, el presente y el futuro, la realidad y los sueños.
                    La luz del amanecer brilla y trae inspiración. </p>
                <p><strong class="primary-text">Somos ZEEKR</strong></p>
            </div>
        </div>
    </section>

    <section data-v-243c283e="" class="model model1">
        <figure data-v-243c283e="" class="model-picture">
            <picture data-v-93c0a6d8="" data-v-243c283e="" class="picture model-picture-entity">
                <source data-v-93c0a6d8="" srcset="{{ URL::asset('https://www.datocms-assets.com/143653/1745917602-zeekr-is-coming-to-europe_0628.jpg') }}"
                    media="(min-width: 992px)">
                <source data-v-93c0a6d8="" srcset="{{ URL::asset('https://www.datocms-assets.com/143653/1745917602-bg.jpg') }}"
                    media="(min-width: 576px)">
                {{-- [CWV] mock-up.jpg venia de datocms-assets.com sin optimizar: 1217 KB.
                     Ya existe copia local identica (780x1688) en 182 KB. Ahorro: 1035 KB. --}}
                <img data-v-93c0a6d8="" src="{{ URL::asset('assets/images/modelos/7X/1745917602-mock-up.webp') }}"
                    alt="Zeekr Interlomas" loading="lazy">
            </picture>
        </figure>
        <div data-v-243c283e="" class="model-content">
            <div data-v-243c283e="" class="header-container model-content-wrapper">
                <p data-v-243c283e="" class="h4 wt">ZEEKR 7X</p>
                <p data-v-243c283e="" class="h4 wt">Indulge Every Journey</p>
                {{-- <p data-v-243c283e="" class="model-content-desc body3 wt">Impresionante, Potente, Refinado.</p> --}}
                <p data-v-243c283e="" class="h4 wt"></p>
                <div data-v-243c283e="" class="buttons">
                    <a data-v-243c283e="" href="{{ route('Modelos.Zeekr-7X') }}" class="model-content-link"
                        aria-label="link">
                        <button class="ant-btn button-customizable button body5 light"type="button">
                            <span>Más información</span>
                        </button>
                    </a>
                    <a data-v-a26eb400="" target="_blank" href="https://api.whatsapp.com/send?phone=+5215652042441&text=Quiero más información sobre la promoción de ZEEKR 7X Apártala y llévate estos beneficios exclusivos: Instalación de cargador domiciliario sin costo, Welcome Kit exclusivo de Zeekr" rel="nofollow" aria-label="link">
                        <button class="zk-btn zk-btn-filled-dark zk-btn-round body5 light" type="button">
                            <span>Aparta tu ZEEKR 7X</span>
                        </button>
                    </a>
                </div>
            </div>
        </div>
    </section>
    
    <section data-v-243c283e="" class="model model1">
        <figure data-v-243c283e="" class="model-picture">
            <picture data-v-93c0a6d8="" data-v-243c283e="" class="picture model-picture-entity">
                <source data-v-93c0a6d8="" srcset="{{ URL::asset('assets/images/home/1732784433-pc.avif') }}"
                    media="(min-width: 992px)">
                <source data-v-93c0a6d8="" srcset="{{ URL::asset('assets/images/home/1732784457-pad.avif') }}"
                    media="(min-width: 576px)">
                <img data-v-93c0a6d8="" src="{{ URL::asset('assets/images/home/1732784477-m.avif') }}"
                    alt="Zeekr Interlomas" loading="lazy">
            </picture>
        </figure>
        <div data-v-243c283e="" class="model-content">
            <div data-v-243c283e="" class="header-container model-content-wrapper">
                <p data-v-243c283e="" class="h4 wt">ZEEKR 001</p>
                <p data-v-243c283e="" class="h4 wt">El shooting brake de lujo</p>
                <p data-v-243c283e="" class="model-content-desc body3 wt">Impresionante, Potente, Refinado.</p>
                <p data-v-243c283e="" class="h4 wt"></p>
                <div data-v-243c283e="" class="buttons">
                    <a data-v-243c283e="" href="{{ route('Modelos.Zeekr-001') }}" class="model-content-link"
                        aria-label="link">
                        <button class="ant-btn button-customizable button body5 light"type="button">
                            <span>Más información</span>
                        </button>
                    </a>
                    <a data-v-a26eb400="" href="{{ route('configurador.index') }}" rel="nofollow" aria-label="link">
                        <button class="zk-btn zk-btn-filled-dark zk-btn-round body5" type="button">
                            <span>Ordénalo ahora</span>
                        </button>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section data-v-243c283e="" class="model model2">
        <figure data-v-243c283e="" class="model-picture">
            <picture data-v-93c0a6d8="" data-v-243c283e="" class="picture model-picture-entity">
                <source data-v-93c0a6d8="" srcset="{{ URL::asset('assets/images/home/1730450500-.avif') }}"
                    media="(min-width: 992px)">
                <source data-v-93c0a6d8="" srcset="{{ URL::asset('assets/images/home/1730450501-bg.avif') }}"
                    media="(min-width: 576px)">
                <img data-v-93c0a6d8="" src="{{ URL::asset('assets/images/home/1730450499-group-1739332124-1.avif') }}"
                    alt="Zeekr Interlomas" loading="lazy">
            </picture>
        </figure>
        <div data-v-243c283e="" class="model-content">
            <div data-v-243c283e="" class="header-container model-content-wrapper">
                <p data-v-243c283e="" class="h4 wt">ZEEKR X </p>
                <p data-v-243c283e="" class="h4 wt">Audaz, inteligente y elegante</p>
                <p data-v-243c283e="" class="model-content-desc body3 wt">el SUV urbano que potencializa tu estilo de vida
                </p>
                <div data-v-243c283e="" class="buttons">
                    <a data-v-243c283e="" href="{{ route('Modelos.Zeekr-X') }}" class="model-content-link"
                        aria-label="link">
                        <button class="ant-btn button-customizable button body5 light" type="button">
                            <span>Más información</span>
                        </button>
                    </a>
                    <a data-v-a26eb400="" href="{{ route('configurador.index') }}" rel="nofollow" aria-label="link">
                        <button class="zk-btn zk-btn-filled-dark zk-btn-round body5" type="button">
                            <span>Ordénalo ahora</span>
                        </button>
                    </a>
                </div>
            </div>
        </div>
    </section>
        <style>
                .quote[data-v-e95eebb9] {
                background-color: var(--bc, #f1efeb);
                /* padding: var(--vertical-gutter) 0; */
                padding: 30px 15px;
                text-align: center
            }

            .quote-content[data-v-e95eebb9] {
                color: var(--tc, #000);
                display: flex
            }

            .quote-content p[data-v-e95eebb9]:last-child {
                margin-left: 6px
            }
        </style>

    <section class="quote" style="--tc:#040404;--bc:#F1EFEB;" index="2" __typename="QuoteRecord" data-v-e95eebb9>
        <center>
            <div class="quote-content content-container h3" data-v-e95eebb9 >
                <div data-v-e95eebb9>
                    <h1 style="text-wrap:wrap;white-space:pre-wrap;overflow:visible;" data-v-e95eebb9>
                        Últimas noticias
                    </h1>
                </div>
            </div>
        </center>
    </section>

    <div class="container-fluid container mt-4">
        <div class="row">
            @foreach ($noticias as $noticia)
                <div class="col-12 col-md-6 col-lg-4 mb-4">
                    <div class="card">
                        <a><img src="{{ URL::asset('assets/images/noticias') }}/{{ $noticia->slug }}/{{ $noticia->foto }}" class="card-img-top" alt="ZEEKR Interlomas" loading="lazy"></a>
                        <div class="card-body">
                            <a href="{{ route('noticias.detalles', [$noticia->slug]) }}"><h5 class="card-title">{{ $noticia->titulo }}</h5></a>
                            <p class="text-muted">{{ \Carbon\Carbon::parse($noticia->fecha)->translatedFormat('l, d \d\e F \d\e Y') }}</p>
                            <a href="{{ route('noticias.detalles', [$noticia->slug]) }}" class="model-content-link button-link" >
                                <button data-v-0e67c588="" class="ant-btn control-button body5 light" type="button" onclick="">
                                    <span>Leer más</span>
                                </button>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
            <div class="col-12 col-md-12 col-lg-12 mb-4 text-center">
                <a class="model-content-link button-link" href="{{ route('noticias.index') }}">
                    <button data-v-0e67c588="" class="ant-btn control-button body5 light" type="button">
                        <span>Conoce más</span>
                    </button>
                </a>
            </div>
        </div>
    </div>
     <a href="https://wa.me/5215652042441?text=Quiero más información" class="whatsapp"
        target="_blank">

        <svg width="42" height="42" viewBox="0 0 42 42" version="1.1" xmlns="http://www.w3.org/2000/svg"
            class="whatsapp-icon">

            <path
                d="M35.4795383,12.9473459 C29.9927031,7.5378538 21.3448428,6.99859903 15.2253123,11.6843528 C9.10578184,16.3701066 7.39309247,24.8424839 11.2140082,31.5275785 L9,39.5 L17.1844504,37.3578258 C19.4474264,38.5917135 21.9854782,39.2372852 24.5644778,39.2349888 L24.5644778,39.2349888 C30.8077513,39.2333972 36.4355638,35.4813028 38.8245453,29.7277211 C41.2135268,23.9741395 39.8934017,17.351674 35.4795383,12.9473459 Z M24.5644778,36.6364078 L24.5644778,36.6364078 C22.2656207,36.6375252 20.0091075,36.0195021 18.0331535,34.8475804 L17.5682118,34.5752078 L12.6900137,35.8413726 L13.9888985,31.1227002 L13.6789374,30.6368463 C11.2020369,26.6885723 11.068949,21.7103443 13.3313729,17.6360072 C15.5937969,13.5616701 19.8951314,11.0333758 24.5644778,11.0333758 C31.6507382,11.0415004 37.3909654,16.7738509 37.3909654,23.8422525 C37.3828316,30.9049052 31.6449794,36.628293 24.5644778,36.6364078 L24.5644778,36.6364078 Z M31.5976439,27.0665559 C31.2138825,26.8751589 29.3172154,25.9402582 28.9629741,25.815114 C28.6087328,25.6899698 28.3504318,25.623717 28.0995109,26.006511 C27.84859,26.389305 27.1032072,27.2579529 26.8744264,27.4787956 C26.6456455,27.6996383 26.4242447,27.7658912 26.0404833,27.5744941 C24.9033044,27.1249449 23.8541519,26.4795985 22.9408718,25.6678855 C22.1051076,24.894893 21.3866287,24.004638 20.8080438,23.0251345 C20.586643,22.6349791 20.8080438,22.4288592 20.9777845,22.2374622 C21.1475251,22.0460652 21.3615459,21.7884154 21.5534266,21.5675727 C21.7111789,21.3693045 21.8426433,21.1515743 21.9445681,20.9197674 C22.0409223,20.7035337 22.0271925,20.4542801 21.9076679,20.2498779 C21.8117276,20.0584809 21.0442047,18.1665951 20.7194835,17.3936456 C20.3947623,16.6206962 20.0921812,16.7458404 19.8560203,16.7311175 L19.1180176,16.7311175 C18.7229077,16.7424384 18.3507172,16.9187165 18.0921938,17.2169715 C17.2077388,18.0485325 16.7171422,19.2144392 16.7416487,20.4265521 C16.8652206,21.8775803 17.4145183,23.2601645 18.3209746,24.4017207 C18.5128553,24.6593705 21.0368247,28.546202 24.9039591,30.2098837 C25.6268019,30.5193811 26.3658819,30.789694 27.1179673,31.0196403 C27.9043837,31.2580514 28.7355734,31.3109723 29.5459963,31.1742302 C30.283999,31.0638088 31.8264248,30.2466908 32.151146,29.3412358 C32.4006318,28.7669189 32.4775466,28.1326929 32.3725468,27.5156028 C32.2397063,27.3389286 31.9814053,27.2432301 31.5976439,27.0518331 L31.5976439,27.0665559 Z"
                fill="currentColor" fill-rule="nonzero" stroke="none" stroke-width="1" />

        </svg>

    </a>

    {{-- <section data-v-bab4aeae="" class="news-banner" index="4" __typename="NewsBannerRecord">
        <div data-v-bab4aeae="" class="news-banner-content header-container">
            <p data-v-bab4aeae="" class="h4">Últimas noticias</p>
            <ul data-v-bab4aeae="" class="news-banner-list">
                <li data-v-bab4aeae="" class="news-banner-list-item">
                    <div data-v-bab4aeae="" class="news-banner-list-item__image">
                      <a data-v-bab4aeae="" href="#" rel="noopener noreferrer" target="_blank" class="news-banner-list-item__title title2">
                            <figure data-v-bab4aeae="" class="image">
                                <div data-v-bab4aeae="" style="display: block; overflow: hidden; position: relative;">
                                  <img style="display: block; width: 100%;" src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyMjUyIiBoZWlnaHQ9IjE0OTciPjwvc3ZnPg==" role="presentation">
                                    <div aria-hidden="true" style="background-image: url(&quot;data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/2wCEAAoHBwgHBgoICAgLFRULFRwXFQ0NDh0ODRENFx8dGBYfFiEaHysjGh0oHRUWJDUlKC0vMjIyGSI4PTcwPCsxMi8BCgsLDg0PFRAQFzsdFhwvLy8vLy8vLy8vLy8vLy8vLy8vLy8vLy8vLy8vLy8vLy8vLy8vLy8vLy8vLy8vLy8vL//AABEIABAAGAMBIgACEQEDEQH/xAAYAAACAwAAAAAAAAAAAAAAAAAEBgADBf/EAB4QAAEFAAIDAAAAAAAAAAAAAAEAAgMEBQYhERJB/8QAFgEBAQEAAAAAAAAAAAAAAAAAAgMB/8QAFxEAAwEAAAAAAAAAAAAAAAAAAAECEf/aAAwDAQACEQMRAD8AwJ9Z4i6KvobMjI/JKXZq9wM7YUVn0rUzQ31KkpNqmOmfyIj6ohs3jNl0YcWlRLA6z//Z&quot;); background-size: cover; opacity: 0; transition: opacity 500ms 500ms; position: absolute; left: -5%; top: -5%; width: 110%; height: 110%;">
                                    </div>
                                    <picture>
                                      <img src="https://www.datocms-assets.com/128965/1723184156-entrega2.jpg?ar64=NTU4OjM3MQ&amp;auto=format&amp;fit=crop" style="opacity: 1; transition: opacity 500ms 500ms; position: absolute; left: 0px; top: 0px; width: 100%; height: 100%;" loading="lazy">
                                    </picture>
                                    <noscript>
                                        <picture>
                                          <img src="https://www.datocms-assets.com/128965/1723184156-entrega2.jpg?ar64=NTU4OjM3MQ&amp;auto=format&amp;fit=crop" style="position: absolute; left: 0px; top: 0px; width: 100%; height: 100%; " loading="lazy" />
                                        </picture>
                                    </noscript>
                                </div>
                            </figure>
                        </a></div>
                    <div data-v-bab4aeae="" class="news-banner-list-item__date body5">8 de agosto de 2024</div><a
                        data-v-bab4aeae=""
                        href="#"
                        rel="noopener noreferrer" target="_blank" class="news-banner-list-item__title title2">Celebramos
                        la
                        entrega del primer auto Zeekr vendido en México</a>
                </li>
                <li data-v-bab4aeae="" class="news-banner-list-item">
                    <div data-v-bab4aeae="" class="news-banner-list-item__image"><a data-v-bab4aeae=""
                            href="#"
                            rel="noopener noreferrer" target="_blank" class="news-banner-list-item__title title2">
                            <figure data-v-bab4aeae="" class="image">
                                <div data-v-bab4aeae="" style="display: block; overflow: hidden; position: relative;"><img
                                        style="display: block; width: 100%;"
                                        src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI2MDAwIiBoZWlnaHQ9IjM5ODkiPjwvc3ZnPg=="
                                        role="presentation">
                                    <div aria-hidden="true"
                                        style="background-image: url(&quot;data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/2wCEAAoHBwgHBgoICAgLCg0LDhgYFw0NGhcOFh0OFx8ZGCIVIiEaHysjHR0oHRUWJTUlKC0vMjIyGSI4PTcwPCsxMi8BCgsLDg0OHBANGi8dGigvLy8vNS8vLy8vNTUvLy8vLy8vLy8vLy8vLy8vLy8vLy8vLy8vLy8vLy8vLy8vLy8vL//AABEIABAAGAMBEQACEQEDEQH/xAAYAAACAwAAAAAAAAAAAAAAAAAFBgECBP/EAB4QAAAHAAMBAAAAAAAAAAAAAAABAgMEBUEREyES/8QAGQEAAgMBAAAAAAAAAAAAAAAAAwQAAgUB/8QAGREAAwADAAAAAAAAAAAAAAAAAAECAxES/9oADAMBAAIRAxEAPwBGg00p5tR8YAbDxhZgi1jybNSVFojYwsLLuweqw9HNg6wMc4aH2I6uSwC6NCJQGh/blqszLRXoZUrREmKb1iZCdFKhH//Z&quot;); background-size: cover; opacity: 0; transition: opacity 500ms 500ms; position: absolute; left: -5%; top: -5%; width: 110%; height: 110%;">
                                    </div>
                                    <picture><!----><!----><img
                                            src="https://www.datocms-assets.com/128965/1723009899-foto-noticias-min.jpg?ar64=NTU4OjM3MQ&amp;auto=format&amp;fit=crop"
                                            style="opacity: 1; transition: opacity 500ms 500ms; position: absolute; left: 0px; top: 0px; width: 100%; height: 100%;">
                                    </picture><noscript>
                                        <picture><img
                                                src="https://www.datocms-assets.com/128965/1723009899-foto-noticias-min.jpg?ar64=NTU4OjM3MQ&amp;auto=format&amp;fit=crop"
                                                style="position: absolute; left: 0px; top: 0px; width: 100%; height: 100%; "
                                                loading="lazy" /></picture>
                                    </noscript>
                                </div>
                            </figure>
                        </a></div>
                    <div data-v-bab4aeae="" class="news-banner-list-item__date body5">23 de julio de 2024</div><a
                        data-v-bab4aeae=""
                        href="#"
                        rel="noopener noreferrer" target="_blank" class="news-banner-list-item__title title2">El gran
                        evento
                        de lanzamiento de Zeekr México da inicio a la comercialización de nuestros autos</a>
                </li>
                <li data-v-bab4aeae="" class="news-banner-list-item">
                    <div data-v-bab4aeae="" class="news-banner-list-item__image"><a data-v-bab4aeae=""
                            href="#"
                            rel="noopener noreferrer" target="_blank" class="news-banner-list-item__title title2">
                            <figure data-v-bab4aeae="" class="image">
                                <div data-v-bab4aeae="" style="display: block; overflow: hidden; position: relative;"><img
                                        style="display: block; width: 100%;"
                                        src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0MzI2IiBoZWlnaHQ9IjI4NzYiPjwvc3ZnPg=="
                                        role="presentation">
                                    <div aria-hidden="true"
                                        style="background-image: url(&quot;data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/2wCEAAoHBwgHBgoICAgLFhUVFRUQDQ4NDh4SDhEYFxUZGBYTFhUaHysjGh0oHRUiJDUlKC0vMjIyHSI4PTcwPCsxMi8BCgsLDg0OEBAFEC8dFhwvLy8vLy8vLy8vLy8vLy8vLy8vLy8vLy8vLy8vLy8vLy8vLy8vLy8vLy8vLy8vLy8vL//AABEIABAAGAMBIgACEQEDEQH/xAAXAAEBAQEAAAAAAAAAAAAAAAAFAAQC/8QAHRAAAQQCAwAAAAAAAAAAAAAAAwABAgQFMhESMf/EABcBAAMBAAAAAAAAAAAAAAAAAAECAwD/xAAXEQADAQAAAAAAAAAAAAAAAAAAERMB/9oADAMBAAIRAxEAPwDRUvBB667LbAeWzIeWNNLyTqhjDxbns6lLBmJFNWi2zKQ0sZZKTjs6kY4Zn//Z&quot;); background-size: cover; opacity: 0; transition: opacity 500ms 500ms; position: absolute; left: -5%; top: -5%; width: 110%; height: 110%;">
                                    </div>
                                    <picture><!----><!----><img
                                            src="https://www.datocms-assets.com/128965/1717125977-zeekr_launch_mx_lunave-1151-min.jpg?ar64=NTU4OjM3MQ&amp;auto=format&amp;fit=crop"
                                            style="opacity: 1; transition: opacity 500ms 500ms; position: absolute; left: 0px; top: 0px; width: 100%; height: 100%;">
                                    </picture><noscript>
                                        <picture><img
                                                src="https://www.datocms-assets.com/128965/1717125977-zeekr_launch_mx_lunave-1151-min.jpg?ar64=NTU4OjM3MQ&amp;auto=format&amp;fit=crop"
                                                style="position: absolute; left: 0px; top: 0px; width: 100%; height: 100%; "
                                                loading="lazy" /></picture>
                                    </noscript>
                                </div>
                            </figure>
                        </a></div>
                    <div data-v-bab4aeae="" class="news-banner-list-item__date body5">31 de mayo de 2024</div><a
                        data-v-bab4aeae="" href="#"
                        rel="noopener noreferrer" target="_blank" class="news-banner-list-item__title title2">Evento de
                        prueba
                        de manejo por la prensa mexicana</a>
                </li>
            </ul>
        </div>
    </section> --}}
@endsection


@section('js')
    {{-- [CWV] jQuery 3.3.1 duplicado eliminado: el layout ya carga jQuery 3.6 --}}
    <script src="{{ URL::asset('assets/js/barner/popper.min.js') }}"></script>
    <script src="{{ URL::asset('assets/js/barner/owl.carousel.min.js') }}"></script>
    {{-- [CWV] ScrollReveal 3.3.6 duplicado eliminado: el layout carga la 4.x y es la que usa main.js --}}
@endsection
