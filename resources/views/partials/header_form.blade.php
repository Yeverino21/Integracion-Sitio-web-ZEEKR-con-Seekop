<div class="click-closed"></div>
<div id="menu-hover-area"></div>
<!--/ Nav Star /-->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" defer></script>{{-- [CWV] defer: bloqueaba el pintado de toda la pagina; solo se usa por data-bs-* --}}
<style>
    .nav-link {
        color: white !important;
    }

    /* Ajustes de mega menu */
    .nav-item.dropdown.position-static .dropdown-menu {
        top: 100%;
        left: 0;
        right: 0;
    }

    /* Botón derecha escritorio */
    .navbar .btn {
        font-weight: 600;
        padding: 0.5rem 1rem;
    }

    /* Imagenes dentro del MegaMenu */
    .dropdown-menu img {
        max-width: 100%;
        height: auto;
    }

    @media (max-width: 991px) {
        .navbar-collapse .d-flex {
            flex-direction: column;
        }

        .navbar-nav.mx-auto {
            margin: 0 !important;
        }

        .navbar-nav.ms-auto {
            margin-top: 1rem;
        }
    }


    #menu-hover-area {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 30px; /* Altura de la zona sensible */
  z-index: 9999;
  background: transparent; /* invisible */
}
#header {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  transition: top 0.3s ease;
  z-index: 10000;
}

</style>

{{-- <nav class="navbar navbar-default navbar-trans navbar-expand-lg fixed-top" style="background-color: black"
    id="header"> --}}
    {{-- <div class="container"> --}}
        <header id="header">
        <nav class="navbar navbar-expand-md navbar-light bg-light shadow-sm position-relative navbar-default navbar-trans"
            style="background-color: black" id="header">
            <div class="container-fluid">
                {{-- <button class="navbar-toggler collapsed" type="button" data-toggle="collapse"
                    data-target="#navbarDefault" aria-controls="navbarDefault" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span></span>
                    <span></span>
                    <span></span>
                </button> --}}
                <!-- Botón hamburguesa -->
                <button class="navbar-toggler collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#navbarDefault">
                    <span class="navbar-toggler-icon"></span>
                    <span class="navbar-toggler-icon"></span>
                    <span class="navbar-toggler-icon"></span>
                </button>
                <a class="navbar-brand text-brand" href="#">
                    <img src="{{ URL::asset('assets/images/ZeekrInterlomas.png') }}" class="logo img-black"
                        height="60px" alt="Logo Zeekr"></a>
                <br>
                <div class="collapse navbar-collapse" id="navbarDefault">
                    <div class="d-flex w-100 justify-content-between align-items-center">
                        <!-- Menú central -->
                        <ul class="navbar-nav mx-auto">
                            <!--<li-->
                            <!--    class="nav-item dropdown position-static {{ Request::is('Modelos/*') ? 'active' : '' }}">-->
                            <!--    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Modelos</a>-->
                            <!--    <div class="dropdown-menu w-100 p-4">-->
                            <!--        <div class="container">-->
                            <!--            <div class="row row-cols-1 row-cols-md-3 g-3">-->
                            <!--                <div class="col text-center">-->
                            <!--                    <a href="{{ route('Modelos.Zeekr-X') }}" class="text-decoration-none text-dark d-block">-->
                            <!--                        <img src="https://www.datocms-assets.com/143653/1753847505-zeekr_x.png" -->
                            <!--                            class="img-fluid rounded mb-2" alt="Zeekr X">-->
                            <!--                        <span>Zeekr X</span>-->
                            <!--                    </a>-->
                            <!--                </div>-->
                            <!--                <div class="col text-center">-->
                            <!--                    <a href="{{ route('Modelos.Zeekr-001') }}" class="text-decoration-none text-dark d-block">-->
                            <!--                        <img src="https://www.datocms-assets.com/143653/1753847505-zeekr_001.png" -->
                            <!--                            class="img-fluid rounded mb-2" alt="Zeekr 001">-->
                            <!--                        <span>Zeekr 001</span>-->
                            <!--                    </a>-->
                            <!--                </div>-->
                            <!--                <div class="col text-center">-->
                            <!--                    <a href="{{ route('Modelos.Zeekr-7X') }}" class="text-decoration-none text-dark d-block">-->
                            <!--                        <img src="https://www.datocms-assets.com/143653/1753847505-zeekr_7x.png" -->
                            <!--                            class="img-fluid rounded mb-2" alt="Zeekr 7X">-->
                            <!--                        <span>Zeekr 7X</span>-->
                            <!--                    </a>-->
                            <!--                </div>-->
                            <!--            </div>-->
                            <!--        </div>-->
                            <!--    </div>-->


                            <!--</li>-->

                            <!--<li class="nav-item"><a class="nav-link  {{ Request::is('promociones') ? 'active' : '' }}"-->
                            <!--        href="{{ route('promociones.index') }}">Promociones</a></li>-->
                            <!--<li class="nav-item"><a class="nav-link  {{ Request::is('Servicio') ? 'active' : '' }}"-->
                            <!--        href="{{ route('servicio.index') }}">Servicio</a></li>-->
                            <!--<li class="nav-item"><a class="nav-link  {{ Request::is('noticias') ? 'active' : '' }}"-->
                            <!--        href="{{ route('noticias.index') }}">Noticias</a></li>-->
                            <!--<li class="nav-item"><a class="nav-link  {{ Request::is('Nosotros') ? 'active' : '' }}"-->
                            <!--        href="{{ route('nosotros.index') }}">Nosotros</a></li>-->
                            <!--<li class="nav-item"><a class="nav-link  {{ Request::is('contacto') ? 'active' : '' }}"-->
                            <!--        href="{{ route('contacto.index') }}">Contacto</a></li>-->
                        </ul>

                        <!-- Opciones derecha (escritorio) -->
                        <!--<div class="d-none d-lg-flex align-items-centeralign-items-center">-->
                        <!--    <a class="nav-link fw-semibold text-primary"-->
                        <!--        style="padding-right: 20px; color: white !important;" href="{{ route('noticias.por-que-elegir-zeekr') }}">¿Por qué elegir-->
                        <!--        Zeekr?</a>-->
                        <!--    <a class="btn btn-primary rounded-pill ms-3" href="{{ route('prueba-de-manejo.index') }}"-->
                        <!--        style="background-color: #ed8733 !important; border-color: #ed8733 !important;">Agenda-->
                        <!--        Prueba de Manejo</a>-->
                        <!--</div>-->

                        <!-- Opciones móvil dentro del collapse -->
                        <!--<ul class="navbar-nav d-lg-none mt-3 align-items-center">-->
                        <!--    <li class="nav-item"><a class="nav-link fw-semibold text-primary" href="{{ route('noticias.por-que-elegir-zeekr') }}">¿Por qué elegir-->
                        <!--            Zeekr?</a></li>-->
                        <!--    <li class="nav-item"><a class="btn btn-primary rounded-pill mt-2 w-100"-->
                        <!--            style="background-color: #ed8733 !important; border-color: #ed8733 !important;"-->
                        <!--            href="{{ route('prueba-de-manejo.index') }}">Agenda Prueba de Manejo</a></li>-->
                        <!--</ul>-->

                    </div>
                </div>

            </div>
        </nav>
        </header>

        <script>
            let lastScrollTop = 0;
const header = document.getElementById('header');
const hoverArea = document.getElementById('menu-hover-area');

window.addEventListener('scroll', function () {
  let currentScroll = window.scrollY;

  if (currentScroll > lastScrollTop && currentScroll > 100) {
    // Ocultar al bajar
    header.style.top = '-130px';
  } else {
    // Mostrar al subir
    header.style.top = '0';
  }

  lastScrollTop = currentScroll;
});

// Mostrar el menú al pasar el mouse por la zona superior
hoverArea.addEventListener('mouseenter', function () {
  header.style.top = '0';
});

        </script>