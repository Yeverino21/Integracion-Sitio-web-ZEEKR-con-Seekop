<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr">

<head>
    <!-- [CWV] Terceros diferidos: gtag.js (GA4), GTM y Meta Pixel se descargan en la primera
         interaccion o 5 s despues de load. Las llamadas de abajo quedan en cola. -->
    <script>
        (function (w, d) {
            var done = false;
            function add(src) { var s = d.createElement('script'); s.async = true; s.src = src; d.head.appendChild(s); }
            function load() {
                if (done) { return; }
                done = true;
                add('https://www.googletagmanager.com/gtag/js?id=G-4RSVFW3VW3');
                add('https://www.googletagmanager.com/gtm.js?id=GTM-MLVWDNML');
                add('https://connect.facebook.net/en_US/fbevents.js');
            }
            ['scroll', 'pointerdown', 'touchstart', 'keydown', 'mousemove'].forEach(function (ev) {
                w.addEventListener(ev, load, { once: true, passive: true });
            });
            w.addEventListener('load', function () { setTimeout(load, 5000); });
        })(window, document);
    </script>
    <!-- Google tag (gtag.js) -->
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());

        gtag('config', 'G-4RSVFW3VW3');
    </script>
    <meta charset="utf-8">
    <!-- Google Tag Manager (gtm.js lo descarga el cargador diferido) -->
    <script>
        window.dataLayer.push({ 'gtm.start': new Date().getTime(), event: 'gtm.js' });
    </script>
    <!-- End Google Tag Manager -->
    <!-- Meta Pixel Code (fbevents.js lo descarga el cargador diferido) -->
    <script>
        !function (f) {
            if (f.fbq) return; var n = f.fbq = function () {
                n.callMethod ?
                n.callMethod.apply(n, arguments) : n.queue.push(arguments)
            };
            if (!f._fbq) f._fbq = n; n.push = n; n.loaded = !0; n.version = '2.0';
            n.queue = [];
        }(window);
        fbq('init', '976393137859693');
        fbq('track', 'PageView');
    </script>
    <noscript>
        <img height="1" width="1" style="display:none"
            src="https://www.facebook.com/tr?id=976393137859693&ev=PageView&noscript=1" /></noscript>
    <title>Configurador ZEEKR, Personaliza tu Auto Eléctrico Premium - ZEEKR Interlomas</title>
    <meta name="description"
        content="Configura tu ZEEKR en Interlomas: elige modelo, versión, color y acabados de tu auto eléctrico premium. Personalízalo a tu estilo." />
    <meta name="keywords"
        content="configurador Zeekr,personalizar auto eléctrico Zeekr,configurar Zeekr Interlomas,configurador autos eléctricos premium,configurar Zeekr 001 / Zeekr X / Zeekr 7X,personalización Zeekr México,configurador SUV eléctrica Zeekr,configurador Zeekr en línea,autos eléctricos configurador online,personalización de lujo Zeekr,diseño a medida autos eléctricos,configurar tu auto eléctrico en México,movilidad premium personalizada" />
    <meta name="author" content="www.grupolecumberri.com.com" />
    <link rel="canonical" href="https://zeekrinterlomas.com/configurador-zeekr" />

    <meta property="og:title" content="ZEEKR Interlomas | Configurador ZEEKR, Personaliza tu Auto Eléctrico Premium">
    <meta property="og:description"
        content="Configura tu ZEEKR en Interlomas: elige modelo, versión, color y acabados de tu auto eléctrico premium. Personalízalo a tu estilo.">
    <meta property="og:image" content="https://zeekrinterlomas.com/assets/images/ZeekrInterlomasB.png">
    <meta property="og:url" content="https://zeekrinterlomas.com/">
    <meta property="og:type" content="website">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="ZEEKR Interlomas | Configurador ZEEKR, Personaliza tu Auto Eléctrico Premium">
    <meta name="twitter:description"
        content="Configura tu ZEEKR en Interlomas: elige modelo, versión, color y acabados de tu auto eléctrico premium. Personalízalo a tu estilo.">
    <meta name="twitter:image" content="https://zeekrinterlomas.com/assets/images/ZeekrInterlomasB.png">

    <link rel="icon" href="{{ URL::asset('favicon.png') }}">
    <link rel="preload" href="{{ URL::asset('assets/fonts/notosansarabic-bold.ttf') }}" as="font" type="font/ttf"
        crossorigin="anonymous">
    <link rel="preload" href="{{ URL::asset('assets/fonts/notosansarabic-medium.ttf') }}" as="font" type="font/ttf"
        crossorigin="anonymous">
    <link rel="preload" href="{{ URL::asset('assets/fonts/notosansarabic-regular.ttf') }}" as="font" type="font/ttf"
        crossorigin="anonymous">

    <style>
        .anticon {
            display: inline-block;
            color: inherit;
            font-style: normal;
            line-height: 0;
            text-align: center;
            text-transform: none;
            vertical-align: -0.125em;
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .anticon>* {
            line-height: 1;
        }

        .anticon svg {
            display: inline-block;
        }

        .anticon::before {
            display: none;
        }

        .anticon .anticon-icon {
            display: block;
        }

        .anticon[tabindex] {
            cursor: pointer;
        }

        .anticon-spin::before,
        .anticon-spin {
            display: inline-block;
            -webkit-animation: loadingCircle 1s infinite linear;
            animation: loadingCircle 1s infinite linear;
        }

        @-webkit-keyframes loadingCircle {
            100% {
                -webkit-transform: rotate(360deg);
                transform: rotate(360deg);
            }
        }

        @keyframes loadingCircle {
            100% {
                -webkit-transform: rotate(360deg);
                transform: rotate(360deg);
            }
        }
    </style>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ZEEKR</title>

    <link rel="stylesheet" href="{{ URL::asset('assets/css/configurador/entry.Da7qhl78.css')}}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/configurador/index.DbyzNYqe.css')}}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/configurador/index.B9o8nw3I.css')}}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/configurador/index.BgyC-ysK.css')}}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/configurador/index.vqzCtlbx.css')}}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/configurador/zeekrCheckbox.DQXm6Q1o.css')}}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/configurador/zeekrModal.DROKSgHv.css')}}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/configurador/index.DmQN-LZn.css')}}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/configurador/configurador.css')}}">
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>


</head>

<body class="">
    <div id="__nuxt">
        <div><!--[-->
        <div data-v-3d1505bc="" class="poster">
            <div data-v-3d1505bc="" class="flex-warp">
                <div data-v-3d1505bc="" class="hiddenMobile left flex-con">
                    <div data-v-504ab8a9="" data-v-3d1505bc="" class="orderNav">
                        <div data-v-504ab8a9="" class="nab_box hiddenMobile">
                            <div data-v-504ab8a9="" class="nav_all flex-warp">
                                <a href="{{ route('home') }}">
                                    <img src="{{ URL::asset('assets/images/ZeekrInterlomas.png') }}" class="logo img-black" height="60px" alt="Logo Zeekr">
                                </a> 
                                {{-- <svg data-v-504ab8a9=""
                                    class="svg-icon icon-black nav_logo nav_logo">
                                    <use xlink:href="#icon-black"></use>
                                </svg> --}}
                                <div data-v-504ab8a9="" class="flex-con"></div>
                            </div>
                        </div>
                        <div data-v-504ab8a9="" class="hiddenPc"></div>
                    </div>
                    <div data-v-ba7836aa="" data-v-3d1505bc="" class="imgBaneer">
                        <div data-v-ba7836aa="" class="hiddenMobile">
                            <div data-v-ba7836aa="">
                                <svg data-v-ba7836aa=""
                                    class="svg-icon icon-arrow-left banner_left fadein_add banner_left fadein_add">
                                    <use xlink:href="#icon-arrow-left"></use>
                                </svg>
                                <div data-v-ba7836aa="" class="imgBaneer_box">
                                    <div data-v-ba7836aa="" class="van-image fadeout banner_img">
                                        <img alt="" class="van-image__img" id="mainImage"
                                        data-src="" 
                                        src="" lazy="loaded" style="object-fit: contain;">
                                    </div>                                    
                                </div>
                                <svg data-v-ba7836aa="" class="svg-icon icon-arrow-right banner_right fadein_add banner_right fadein_add" width="64px" height="64px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <use id="SVGRepo_iconCarrier"> 
                                        <path d="M5 12H19M19 12L13 6M19 12L13 18" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </g>
                                </svg>
                                <svg data-v-ba7836aa="" class="svg-icon icon-arrow-right banner_right fadein_add banner_right fadein_add"><use xlink:href="#icon-arrow-right"></use></svg>
                            </div>
                            <div data-v-ba7836aa="" class="imgBaneer_box_small">                                
                                {{-- Se cargan las imagenes del slider para PC --}}
                            </div>
                            <span></span>
                        </div>
                        <div data-v-ba7836aa="" class="hiddenPc"></div>
                    </div>
                </div>
                <div data-v-3d1505bc="" class="hiddenMobile" id="menu_iconos">
                    <div data-v-9b16c9e7="" data-v-3d1505bc="" class="menu">
                        <img data-v-9b16c9e7="" id="img_close_open"
                            src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAJAAAACQCAYAAADnRuK4AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAGVSURBVHgB7dzNTcMwGIBhN5miN0aI2gXYAEaASWAMbjACjMACvTNBu0WppVYKaf7s9IDk57k4+s6v4ov1hQAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAwM00TfMQyFaFgm02m5e6rj9P53sgSx0KFeNZrVav8ft0Nuv1+m6/338FkhQZULy2qqp6a89ElKfIgA6Hw0+MJUbTnosoXbFXWIxERMsVG1AkouWKDigS0TLFBxSJKJ+AzkSUR0AtIkonoA4RpRFQDxHNJ6ABIppHQCNENE1AE0Q0TkAziGiYgGYSUT8BJRDRNQElEtFfRT9pZblVIEl8P3362zx158fj8WO32z2HwggogXiuCWgm8fQT0AziGSagCeIZJ6AR4pkmoAHimUdAPcQzn4A6xJNGQC3iSSegM/HkEVAQzxLFBySeZYoOSDzLFRuQeG6jyIDigqm42q47F0+6khdMxVeE95eZePKUvGDq+xKReMi23W4fAwAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA/8Ivvvol5uxtsroAAAAASUVORK5CYII="
                            alt="" class="img">
                        <div data-v-9b16c9e7="" class="child"></div>
                        <div data-v-9b16c9e7="" class="conent">
                            <div data-v-ed5c8183="" data-v-9b16c9e7="" class="tooltip-container" >
                                <div data-v-9b16c9e7="" class="one select" id="vehiculo"><img data-v-9b16c9e7="" id="vehiculo_active"
                                        src="data:image/png;base64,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"
                                        alt="" class="one_img">
                                        <img data-v-9b16c9e7="" id="vehiculo_active2"
                                        src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHUSURBVHgB1ZRPMgNBFMa/N5OUiE2KYGmUYEYWcoQ4AW4wToATiBNgaRVOgJ0dllZmISYqwVhLqSwUqiTdukOi5c8kIanit5g/PW++r/v1ew38ZwzDiBD6gGmaRgl6Wj5r6DHTlrVaIv0ChCTAT3u2gtqsK8ICzlP57NVmTwxm4vF5XuaHnMhQxeXjr1MkU8IYnJo4w3ZVXPKrFcTMuQ0Qpb5G6DDvXi6rMQH8kGkznuYEu/rOAa/88rRSH9e1gaztwGA4LQSXVHEGlvQ8r1gfr8uLrIBIdPxgODriPRYK977iA+ETkZakOk6M27dZ97zZP3psdnaRaYFjsRsmSLOHo6N4LDyctRTXKPHtg6yY66tdtECDFkiKe+RrOpSaMufSUlANDIaGthrEAUetmKYGeTezThx76iAR2XoofDFpWRPyPWbFt9QN/QwqlsGW0IZamdZXxSdF4pUGsht+ZGwtd+3uoFMDH5NmnIqVL3QQ972Tc9nMSn26miFSY6NDGo6Ktiaiau5ct2UptzXwM5ENVXp9bpt3Fb3VB9ELRyPRMUPsUkJxWLvL587RBb6n6VsouC5uzoc2vJtsZh9d4mvgOU6xNBBcqJhwpNAvjEQiUm26P8c7rL+vwcaJMTQAAAAASUVORK5CYII="
                                        alt="" class="one_nike">
                                    </div>
                                <div data-v-ed5c8183="" class="tooltip" style="display: none;">ZEEKR Vehículo</div>
                            </div>
                            <div data-v-ed5c8183="" data-v-9b16c9e7="" class="tooltip-container" >
                                <div data-v-9b16c9e7="" class="one" id="saber_mas">
                                    <img data-v-9b16c9e7="" id="saber_mas_active"
                                        src="data:image/png;base64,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"
                                        alt="" class="one_img">
                                        <img data-v-9b16c9e7="" id="saber_mas_active2" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHuSURBVHgB1ZS/T9tAFMffO9tBrWlLfihZGFpMFaVRvbYLUyYGdpQVmPMHZGJgh4UpE0t2JhaYycJgOXGIhIPEZAh4QJ7APu6AhJOxQwJBgs9g3T3ffb/3nt4dwGcml8upCO+ApmlZUKYqfDxxg/licYkGUEYENQj8ugwTYnBqCn+ZOHBxu92uTySDfD7/64ZIVYKY5fO+OB+/OQNeEp/CGnmc+7fBbrfzIP5mA61QXGYlKT9F8LDbsWrimlcbzOULFVbr0iBAwblWyFZ43dgGvLe/JdMVIPhfFKeKVHUMw4s0GHQA0vqJZZnDxNVUegMQ58T4LdLaqWGcR+2Rfv7+848oyjoSnEXEUjKToW6vZ8aJk5A475iuZe1BDESWkfet2g8gkjKvLxcUF6ozqdWwOKXU7rdjHNJV7+JoJpXJsgwGm/k48eXrQurH94brut58obCChCyKG5GCRxW56jqON9SAf9zLXuOZCcI0SHIpmc7MhsU5fkB37JZ5BC8g9QcxJglxLpzftNvNbRgBIk7sY2sr8IP9lzZRmWzCiEjhQFQmIvfvTLPZgBEhUcHYTNiF8hKJXRgDKe5HVCaUXagz0+zAGJBhP6enlBrv9Qd1cE5arQMYk6EGBntbVNbr3ISdvg7vha7rqqbrWfiI3AEhJL9Alv6sgAAAAABJRU5ErkJggg==" alt="" class="one_nike">
                                    </div>
                                <div data-v-ed5c8183="" class="tooltip" style="display: none;">ZEEKR Saber más</div>
                            </div>
                            <div data-v-ed5c8183="" data-v-9b16c9e7="" class="tooltip-container" id="div_accesorios">
                                <div data-v-9b16c9e7="" class="one" id="accesorios">
                                    <img data-v-9b16c9e7="" id="accesorios_active"
                                        src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEcAAABACAYAAABItWqnAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAOVSURBVHgB7ZvRcdpAEIb/PURmkpeog6iD4AqCK4hTQfCjjTFWBeAKBAbbj5AKQioI6YBUAKkgfvBTJuiyd4aMTY6zkUQkPPfNYONjkPCn02p3dQCOtdDySRRFPkqlAxAF2E3GYaMxRoZoOSwmEOUXX/lpgF2G0G7W6+fICKF/euU2dl2MQqId9XpVZISWI4je49kgDpARYvHbxzOBBF4jI7y1r0j5nXd1gyIj6A1/zgBbYq2cGPIsbJyMUWCifn8oQAG2hIBjLU6OBSfHgpNjIbUcVXbo0iMD9LaurwMUhFRyupfXLS47fqpHp385SCOpe3X1UXjlqZjH027/cqpKGuRMYjmcph9Axu3l31yk1eB5Z0iAFhHLIRe9S7lBqVweIGfSzJyKYWNVJMHzgtUhCaoiZ7INyCSSpu6m0zH37Dy5HClnhtEgWdwhU7E4Q84kl1Mujw2jPo/XsOmHIHq3OkaECXImsZzw6GjGs+fHvxuk1iazR13xYOglzeP4C3ImVcyJQUPDsK+6ik+5FGsx9654fyGacctzhJxJF5B//+rAHDgrWtDFRc30NjWzOv2ryCgGuiOQWaszDR5SEIbhDec7h4LEZ8PLgRClASd0LcnNbyljPgWFTyTfkr5MS/NGiSZh/XiIApD6Uq6nv4TtSAcqQWSBLUFoki1/4dMpFvQBBSGTPKfZqLcfEfQ4d2L2daAvCJklgUoQB+gQSZI3iW/xq5d7RRKjyDRDDk+OO3FJ7PF/+wlPkaSkyHifxVbDw8PC9atTBWQTi6NfiwYDH7e3VSFEVTfB5aKoJDmLwQleqTQq2kxZJXM5SxYzYbR47CSuE2jBybHg5FhwcixsLSA/Bt+tPONsmTPmbFd3kESNS5YaEsJFzUTG8254ejrMRY4qSLm1EaGA8MGqENeEfPD8XE4rLkibKDh88Jp5xZwKik/gArKF3ALyKgQZzqXcqG/MbRB1n+zhqjRVr8HcRFu/c6qYYmBh5Cgxm64G5aCpAvuDMSkwDesbbqfX0x39VdxpZcHJseDkWHByLDg5FpwcC06OBSfHgpNjwcmx4ORYcHIsODkWnBwLTo4FJ8eCk2PBybHg5FjQjVO+Q2hYvSgncktL7M3rAjffH9/drNz7MsmSmYRxdb1tSz4ZbhdZGuxUIfxPEuzP/IaA5QfIgOVpVeyvSOfDjZbDpnP/nkHR4Ds1Iy1nXqJDtdQVjjvYxVyI8z99Lwb0Af4GfQAAAABJRU5ErkJggg=="
                                        alt="" class="one_img">
                                        <img data-v-9b16c9e7="" id="accesorios_active2" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHuSURBVHgB1ZS/T9tAFMffO9tBrWlLfihZGFpMFaVRvbYLUyYGdpQVmPMHZGJgh4UpE0t2JhaYycJgOXGIhIPEZAh4QJ7APu6AhJOxQwJBgs9g3T3ffb/3nt4dwGcml8upCO+ApmlZUKYqfDxxg/licYkGUEYENQj8ugwTYnBqCn+ZOHBxu92uTySDfD7/64ZIVYKY5fO+OB+/OQNeEp/CGnmc+7fBbrfzIP5mA61QXGYlKT9F8LDbsWrimlcbzOULFVbr0iBAwblWyFZ43dgGvLe/JdMVIPhfFKeKVHUMw4s0GHQA0vqJZZnDxNVUegMQ58T4LdLaqWGcR+2Rfv7+848oyjoSnEXEUjKToW6vZ8aJk5A475iuZe1BDESWkfet2g8gkjKvLxcUF6ozqdWwOKXU7rdjHNJV7+JoJpXJsgwGm/k48eXrQurH94brut58obCChCyKG5GCRxW56jqON9SAf9zLXuOZCcI0SHIpmc7MhsU5fkB37JZ5BC8g9QcxJglxLpzftNvNbRgBIk7sY2sr8IP9lzZRmWzCiEjhQFQmIvfvTLPZgBEhUcHYTNiF8hKJXRgDKe5HVCaUXagz0+zAGJBhP6enlBrv9Qd1cE5arQMYk6EGBntbVNbr3ISdvg7vha7rqqbrWfiI3AEhJL9Alv6sgAAAAABJRU5ErkJggg==" alt="" class="one_nike">
                                    </div>
                                <div data-v-ed5c8183="" class="tooltip" style="display: none;">ZEEKR Accesorios</div>
                            </div>
                            <div data-v-ed5c8183="" data-v-9b16c9e7="" class="tooltip-container" >
                                <div data-v-9b16c9e7="" class="one" id="cargador">
                                    <img data-v-9b16c9e7="" id="cargador_active"
                                        src="data:image/png;base64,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"
                                        alt="" class="one_img">
                                        <img data-v-9b16c9e7="" id="cargador_active2" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHuSURBVHgB1ZS/T9tAFMffO9tBrWlLfihZGFpMFaVRvbYLUyYGdpQVmPMHZGJgh4UpE0t2JhaYycJgOXGIhIPEZAh4QJ7APu6AhJOxQwJBgs9g3T3ffb/3nt4dwGcml8upCO+ApmlZUKYqfDxxg/licYkGUEYENQj8ugwTYnBqCn+ZOHBxu92uTySDfD7/64ZIVYKY5fO+OB+/OQNeEp/CGnmc+7fBbrfzIP5mA61QXGYlKT9F8LDbsWrimlcbzOULFVbr0iBAwblWyFZ43dgGvLe/JdMVIPhfFKeKVHUMw4s0GHQA0vqJZZnDxNVUegMQ58T4LdLaqWGcR+2Rfv7+848oyjoSnEXEUjKToW6vZ8aJk5A475iuZe1BDESWkfet2g8gkjKvLxcUF6ozqdWwOKXU7rdjHNJV7+JoJpXJsgwGm/k48eXrQurH94brut58obCChCyKG5GCRxW56jqON9SAf9zLXuOZCcI0SHIpmc7MhsU5fkB37JZ5BC8g9QcxJglxLpzftNvNbRgBIk7sY2sr8IP9lzZRmWzCiEjhQFQmIvfvTLPZgBEhUcHYTNiF8hKJXRgDKe5HVCaUXagz0+zAGJBhP6enlBrv9Qd1cE5arQMYk6EGBntbVNbr3ISdvg7vha7rqqbrWfiI3AEhJL9Alv6sgAAAAABJRU5ErkJggg==" alt="" class="one_nike">
                                    </div>
                                <div data-v-ed5c8183="" class="tooltip" style="display: none;">ZEEKR Charging</div>
                            </div>
                            <div data-v-ed5c8183="" data-v-9b16c9e7="" class="tooltip-container" >
                                <div data-v-9b16c9e7="" class="one" id="oferta">
                                    <img data-v-9b16c9e7="" id="ofertar_active"
                                        src="assets/images/configurador/offer-svgrepo-degrad.png"
                                        alt="" class="one_img">
                                        <img data-v-9b16c9e7="" id="oferta_active2" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHuSURBVHgB1ZS/T9tAFMffO9tBrWlLfihZGFpMFaVRvbYLUyYGdpQVmPMHZGJgh4UpE0t2JhaYycJgOXGIhIPEZAh4QJ7APu6AhJOxQwJBgs9g3T3ffb/3nt4dwGcml8upCO+ApmlZUKYqfDxxg/licYkGUEYENQj8ugwTYnBqCn+ZOHBxu92uTySDfD7/64ZIVYKY5fO+OB+/OQNeEp/CGnmc+7fBbrfzIP5mA61QXGYlKT9F8LDbsWrimlcbzOULFVbr0iBAwblWyFZ43dgGvLe/JdMVIPhfFKeKVHUMw4s0GHQA0vqJZZnDxNVUegMQ58T4LdLaqWGcR+2Rfv7+848oyjoSnEXEUjKToW6vZ8aJk5A475iuZe1BDESWkfet2g8gkjKvLxcUF6ozqdWwOKXU7rdjHNJV7+JoJpXJsgwGm/k48eXrQurH94brut58obCChCyKG5GCRxW56jqON9SAf9zLXuOZCcI0SHIpmc7MhsU5fkB37JZ5BC8g9QcxJglxLpzftNvNbRgBIk7sY2sr8IP9lzZRmWzCiEjhQFQmIvfvTLPZgBEhUcHYTNiF8hKJXRgDKe5HVCaUXagz0+zAGJBhP6enlBrv9Qd1cE5arQMYk6EGBntbVNbr3ISdvg7vha7rqqbrWfiI3AEhJL9Alv6sgAAAAABJRU5ErkJggg==" alt="" class="one_nike">
                                    </div>
                                <div data-v-ed5c8183="" class="tooltip" style="display: none;">Ofertas Comerciales</div>
                            </div>
                        </div>
                        <div data-v-9b16c9e7="" class="child"></div>
                        <div data-v-9b16c9e7="" style="height: 63px;"></div>
                    </div>
                </div>
                <div data-v-3d1505bc="" class="hiddenPc" id="hiddenPc_mobile">
                    <div data-v-5bbe8d1d="" data-v-3d1505bc="" class="nav_all">
                        <div data-v-5bbe8d1d="" class="flex-warp">
                            {{-- <svg data-v-5bbe8d1d="" class="svg-icon icon-black local_img_logo local_img_logo">
                                <use xlink:href="#icon-black"></use>
                            </svg> --}}
                            <a href="{{ route('home') }}">
                                <img src="{{ URL::asset('assets/images/ZeekrInterlomas.png') }}" class="logo img-black" height="60px" alt="Logo Zeekr">
                            </a> 
                            <div data-v-5bbe8d1d="" class="flex-con"></div>
                            <div data-v-5bbe8d1d="" role="separator" class="van-divider van-divider--hairline"
                                style="margin: 0px;"></div>
                            <div data-v-5bbe8d1d=""  class="change_language" id="btn_cambiar_modelo_mobile"> 
                                <svg data-v-5bbe8d1d="" class="svg-icon icon-change change_language_img change_language_img">
                                    <use xlink:href="#icon-change"></use>
                                </svg><span data-v-5bbe8d1d="">Cambiar modelo</span>
                            </div>
                            
                        </div>
                    </div>
                    <div data-v-5816e8b0="" class="swipe_all">
                        <div data-v-5816e8b0="" class="van-swipe">
                            <div class="van-swipe__track">
                                {{-- Se cargan las imagenes del carrousel para movil --}}
                            </div>
                            <div class="van-swipe__indicators">
                                <i class="van-swipe__indicator van-swipe__indicator--active"></i>
                                <i class="van-swipe__indicator"></i>
                                <i class="van-swipe__indicator"></i>
                                <i class="van-swipe__indicator"></i>
                                <i class="van-swipe__indicator"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div data-v-102b94e1="" data-v-dbc22dc5="" class="van-tabs van-tabs--line">
                        <div class="van-tabs__wrap">
                            <div role="tablist" class="van-tabs__nav van-tabs__nav--line" aria-orientation="horizontal" style="background: rgb(245, 245, 245);">
                                <div id="van-tabs-1-0" role="tab" class="van-tab van-tab--line van-tab--active" tabindex="0" aria-selected="true" aria-controls="van-tab-1">
                                    <span class="van-tab__text van-tab__text--ellipsis">
                                        <div data-v-102b94e1="" class="is_select"><img data-v-102b94e1=""
                                                src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHUSURBVHgB1ZRPMgNBFMa/N5OUiE2KYGmUYEYWcoQ4AW4wToATiBNgaRVOgJ0dllZmISYqwVhLqSwUqiTdukOi5c8kIanit5g/PW++r/v1ew38ZwzDiBD6gGmaRgl6Wj5r6DHTlrVaIv0ChCTAT3u2gtqsK8ICzlP57NVmTwxm4vF5XuaHnMhQxeXjr1MkU8IYnJo4w3ZVXPKrFcTMuQ0Qpb5G6DDvXi6rMQH8kGkznuYEu/rOAa/88rRSH9e1gaztwGA4LQSXVHEGlvQ8r1gfr8uLrIBIdPxgODriPRYK977iA+ETkZakOk6M27dZ97zZP3psdnaRaYFjsRsmSLOHo6N4LDyctRTXKPHtg6yY66tdtECDFkiKe+RrOpSaMufSUlANDIaGthrEAUetmKYGeTezThx76iAR2XoofDFpWRPyPWbFt9QN/QwqlsGW0IZamdZXxSdF4pUGsht+ZGwtd+3uoFMDH5NmnIqVL3QQ972Tc9nMSn26miFSY6NDGo6Ktiaiau5ct2UptzXwM5ENVXp9bpt3Fb3VB9ELRyPRMUPsUkJxWLvL587RBb6n6VsouC5uzoc2vJtsZh9d4mvgOU6xNBBcqJhwpNAvjEQiUm26P8c7rL+vwcaJMTQAAAAASUVORK5CYII="
                                                alt="" class="select_nike"> Vehículo</div>
                                    </span>
                                </div>
                                <div id="van-tabs-1-1" role="tab" class="van-tab van-tab--line" tabindex="-1" aria-selected="false" aria-controls="van-tab-2">
                                    <span class="van-tab__text van-tab__text--ellipsis">
                                        <div data-v-102b94e1="" class=""> Saber más</div>
                                    </span>
                                </div>
                                <div id="van-tabs-1-2" role="tab" class="van-tab van-tab--line" tabindex="-1" aria-selected="false" aria-controls="van-tab-3">
                                    <span class="van-tab__text van-tab__text--ellipsis">
                                        <div data-v-102b94e1="" class=""> Accesorios</div>
                                    </span>
                                </div>
                                <div id="van-tabs-1-3" role="tab" class="van-tab van-tab--line" tabindex="-1" aria-selected="false" aria-controls="van-tab-4">
                                    <span class="van-tab__text van-tab__text--ellipsis">
                                        <div data-v-102b94e1="" class=""> Chargador</div>
                                    </span>
                                </div>
                                <div id="van-tabs-1-4" role="tab" class="van-tab van-tab--line" tabindex="-1" aria-selected="false" aria-controls="van-tab-5">
                                    <span class="van-tab__text van-tab__text--ellipsis">
                                        <div data-v-102b94e1="" class=""> Oferta</div>
                                    </span>
                                </div>
                                <div class="van-tabs__line"
                                    style="">
                                </div>                                
                            </div>
                        </div>
                        <div class="van-tabs__content"></div>
                    </div>
                </div>
                <style>
                    .boton-negro {
                        background-color: #24292b;       /* Fondo negro */
                        color: white;                  /* Letras blancas */
                        padding: 15px 20px;            /* Padding: 10px arriba y abajo, 20px a los lados */
                        border: none;                  /* Sin borde */
                        border-radius: 5px;            /* Bordes redondeados */
                        font-size: 16px;               /* Tamaño de la fuente */
                        font-weight: bold;             /* Texto en negrita */
                        cursor: pointer;              /* Cursor tipo puntero al pasar sobre el botón */
                        transition: background-color 0.3s; /* Efecto de transición en el fondo al pasar el ratón */
                        font-family: "ZeekrHeadline";
                    }

                    .boton-negro:hover {
                        background-color: #333;        /* Color de fondo más oscuro al hacer hover */
                    }
                </style>
                <div data-v-6432cedd="" data-v-3d1505bc="" class="right" id="content_right">
                    <div data-v-6432cedd="" class="right_conent" style="width: 358px;">
                        <div data-v-6432cedd="" class="nav_right hiddenMobile">
                            <button class="boton-negro" id="btn_cambiar_modelo">Cambiar modelo</button>
                        </div>
                        <div data-v-65cbcc4c="" data-v-3d1505bc="" class="content" id="paso1" >
                            <div data-v-4330eecd="" class="step1_all" id="step1">
                                <div data-v-4330eecd="" class="title_color change_en title11" id="model-title">ZEEKR 001</div>
                                <div data-v-4330eecd="" class="describe change_en" id="model-description">El ZEEKR 001 está sujeto a disponibilidad en ambas versiones.</div>
                                <div data-v-4330eecd="" class="pdf" id="version-comparison">
                                    <span data-v-4330eecd="" class="pdf1">Versión</span>
                                    {{-- <span data-v-4330eecd="" class="pdf2">
                                        <span data-v-4330eecd="" class="pdf_name">Comparar la versión</span>
                                    </span> --}}
                                </div>
                                <div data-v-4330eecd="" class="two flex_warp" id="specifications">
                                    <div data-v-4330eecd="" class="two_all flex_con" id="range">
                                        <div data-v-4330eecd="" class="two_title title2">580<span data-v-4330eecd="" class="title22 jianju">km</span></div>
                                        <div data-v-4330eecd="" class="two_describe">de autonomía</div>
                                    </div>
                                    <div data-v-4330eecd="" class="line"></div>
                                    <div data-v-4330eecd="" class="two_all flex_con" id="acceleration">
                                        <div data-v-4330eecd="" class="two_title title2">3.8<span data-v-4330eecd="" class="title22 jianju">s</span></div>
                                        <div data-v-4330eecd="" class="two_describe">0-100 km/h</div>
                                    </div>
                                    <div data-v-4330eecd="" class="line"></div>
                                    <div data-v-4330eecd="" class="two_all flex_con" id="power">
                                        <div data-v-4330eecd="" class="two_title title2">536<span data-v-4330eecd="" class="title22 jianju">HP</span></div>
                                        <div data-v-4330eecd="" class="two_describe">Potencia máxima</div>
                                    </div>
                                </div>
                            
                                <!-- Desktop View (hiddenPc) -->
                                <div data-v-4330eecd="" class="hiddenPc" id="desktop-versions">
                                    <div data-v-4330eecd="" class="three">
                                        <div data-v-4330eecd="" class="three_one _g-button-model three_one_active" _g-value="Sport RWD" id="desktop-sport-rwd">
                                            <div data-v-4330eecd="" class="three_left flex_warp">
                                                <div data-v-4330eecd="" class="three_left_title change_en flex_con">Sport RWD</div>
                                            </div>
                                            <div data-v-4330eecd="" class="three_right2" id="desktop-sport-rwd-price">1,129,000 MXN</div>
                                            <div data-v-4330eecd="" class="three_left_describe change_en" id="desktop-sport-rwd-desc">Acceso a la tecnología Zeekr</div>
                                        </div>
                                        <div data-v-4330eecd="" class="three_one _g-button-model" _g-value="Flagship AWD" id="desktop-flagship-awd">
                                            <div data-v-4330eecd="" class="three_left flex_warp">
                                                <div data-v-4330eecd="" class="three_left_title change_en flex_con">Flagship AWD</div>
                                            </div>
                                            <div data-v-4330eecd="" class="three_right2" id="desktop-flagship-awd-price">1,259,000 MXN</div>
                                            <div data-v-4330eecd="" class="three_left_describe change_en" id="desktop-flagship-awd-desc">Libera el poder de manejo Zeekr</div>
                                        </div>
                                        <div data-v-4330eecd="" class="three_one _g-button-model" _g-value="Flagship AWD-2027" id="desktop-flagship-awd-2027">
                                            <div data-v-4330eecd="" class="three_left flex_warp">
                                                <div data-v-4330eecd="" class="three_left_title change_en flex_con">Flagship AWD</div>
                                            </div>
                                            <div data-v-4330eecd="" class="three_right2" id="desktop-flagship-awd-price-2027">1,259,000 MXN</div>
                                            <div data-v-4330eecd="" class="three_left_describe change_en" id="desktop-flagship-awd-desc-2027">Libera el poder de manejo Zeekr</div>
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- Mobile View (hiddenMobile) -->
                                <div data-v-4330eecd="" class="hiddenMobile" id="mobile-versions">
                                    <div data-v-4330eecd="" class="three">
                                        <div data-v-4330eecd="" class="three_one _g-button-model three_one_active" _g-value="Sport RWD" id="mobile-sport-rwd">
                                            <div data-v-4330eecd="" class="three_left flex_warp">
                                                <div data-v-4330eecd="" class="three_left_title change_en flex_con">Sport RWD</div>
                                                <div data-v-4330eecd="" class="three_right" id="mobile-sport-rwd-price">1,129,000 MXN</div>
                                            </div>
                                            <div data-v-4330eecd="" class="three_left_describe change_en" id="mobile-sport-rwd-desc">Acceso a la tecnología Zeekr</div>
                                        </div>
                                        <div data-v-4330eecd="" class="three_one _g-button-model" _g-value="Flagship AWD" id="mobile-flagship-awd">
                                            <div data-v-4330eecd="" class="three_left flex_warp">
                                                <div data-v-4330eecd="" class="three_left_title change_en flex_con">Flagship AWD</div>
                                                <div data-v-4330eecd="" class="three_right" id="mobile-flagship-awd-price">1,259,000 MXN</div>
                                            </div>
                                            <div data-v-4330eecd="" class="three_left_describe change_en" id="mobile-flagship-awd-desc">Libera el poder de manejo Zeekr</div>
                                        </div>
                                        <!--<div data-v-4330eecd="" class="three_one _g-button-model" _g-value="Flagship AWD-2027" id="mobile-flagship-awd-2027">-->
                                        <!--    <div data-v-4330eecd="" class="three_left flex_warp">-->
                                        <!--        <div data-v-4330eecd="" class="three_left_title change_en flex_con">Flagship AWD</div>-->
                                        <!--        <div data-v-4330eecd="" class="three_right" id="mobile-flagship-awd-price-2027">1,259,000 MXN</div>-->
                                        <!--    </div>-->
                                        <!--    <div data-v-4330eecd="" class="three_left_describe change_en" id="mobile-flagship-awd-desc-2027">Libera el poder de manejo Zeekr</div>-->
                                        <!--</div>-->
                                    </div>
                                </div>
                            </div>
                            
                            
                            <div data-v-65cbcc4c="" class="interval-color hiddenMobile"></div>
                            <div data-v-84b24796="" class="step2_all">
                                <div data-v-84b24796="" class="title title11 change_en">
                                    <div data-v-84b24796="">Exterior</div>
                                </div>
                                <div data-v-84b24796="" class="title_all">
                                    <div data-v-84b24796="" class="title_name change_en color">
                                        <span data-v-84b24796="">Phantom Black</span>
                                    </div>
                                    <div data-v-84b24796="" class="title_describe change_en"><span
                                            data-v-84b24796="">Incluido</span></div>
                                </div>
                                <div data-v-84b24796="" class="product-option-1 c3" >
                                    {{-- aqui se cargan los circulos de los colores --}}
                                </div>
                                <div data-v-84b24796="" class="hiddenPc"></div>
                            </div>
                            <section data-v-2dec56ab="" data-v-84b24796=""></section>
                            <section data-v-7c9fd416="" data-v-84b24796=""></section>
                            <div data-v-65cbcc4c="" class="interval-color hiddenMobile"></div>
                            <div data-v-84b24796="" class="step2_all">
                                <div data-v-84b24796="" class="title title11 change_en">
                                    <div data-v-84b24796="" id="rin_titulo">Rines de aluminio</div>
                                </div>
                                <div data-v-84b24796="" class="title_all">
                                    <div data-v-84b24796="" class="title_name change_en">
                                        <span data-v-84b24796="" id="descrip_rin">Rin de aleación forjada de 22" con calipers blancos</span>
                                    </div>
                                    <div data-v-84b24796="" class="title_describe change_en">
                                        <span data-v-84b24796="">Incluido</span>
                                    </div>
                                </div>
                                <div data-v-84b24796="" class="product-option-2">
                                    <div data-v-84b24796="" class="img _g-button-Z001H017 img_active" fit="contain" _g-value="Rin de aleación forjada de 22&quot; con calipers blancos">
                                        <div data-v-84b24796="" class="van-image van-image--round img_img">
                                            <img alt="" class="van-image__img"
                                                data-src=""
                                                src=""
                                                lazy="loaded" style="object-fit: contain;">
                                        </div>
                                    </div>
                                </div>
                                <div data-v-84b24796="" class="hiddenPc"></div>
                            </div>
                            <section data-v-2dec56ab="" data-v-84b24796=""></section>
                            <section data-v-7c9fd416="" data-v-84b24796=""></section>
                            <div data-v-65cbcc4c="" class="interval-color hiddenMobile"></div>
                            <div data-v-84b24796="" class="step2_all" id="div_color_techo">
                                <div data-v-84b24796="" class="title title11 change_en">
                                    <div data-v-84b24796="">Color del techo</div>
                                </div>
                                <div data-v-84b24796="" class="title_all">
                                    <div data-v-84b24796="" class="title_name change_en" id="color_techo">
                                        <span data-v-84b24796="">Body Colour</span>
                                    </div>
                                    <div data-v-84b24796="" class="title_describe change_en">
                                        <span data-v-84b24796="">Incluido</span>
                                    </div>
                                </div>
                                <div data-v-84b24796="" class="product-option-3">
                                    <div data-v-84b24796="" class="img _g-button-Z001S001 img_active" fit="contain" _g-value="Body Colour">
                                        <div data-v-84b24796="" class="van-image van-image--round img_img">
                                            <img alt="" class="van-image__img"
                                                data-src=""
                                                src=""
                                                lazy="loaded" style="object-fit: contain;">
                                        </div>
                                    </div>
                                </div>
                                <div data-v-84b24796="" class="hiddenPc"></div>
                            </div>
                            <section data-v-2dec56ab="" data-v-84b24796=""></section>
                            <section data-v-7c9fd416="" data-v-84b24796=""></section>
                            <div data-v-65cbcc4c="" class="interval-color hiddenMobile"></div>
                            <div data-v-84b24796="" class="step2_all">
                                <div data-v-84b24796="" class="title title11 change_en">
                                    <div data-v-84b24796="">Interior</div>
                                </div>
                                <div data-v-84b24796="" class="title_all">
                                    <div data-v-84b24796="" class="title_name change_en" id="color_interior"><span data-v-84b24796="">Charcoal Black &amp; Stone Grey</span></div>
                                    <div data-v-84b24796="" class="title_describe change_en">
                                        <span data-v-84b24796="">Incluido</span>
                                    </div>
                                </div>
                                <div data-v-84b24796="" class="product-option-4" id="div_colores_interiores" style="display: block;">
                                    {{-- aqui carga las imagenes de los colores --}}
                                </div>                                
                                <div data-v-84b24796="" class="hiddenPc"></div>
                            </div>
                            <section data-v-2dec56ab="" data-v-84b24796=""></section>
                            <section data-v-7c9fd416="" data-v-84b24796=""></section>
                            <div data-v-65cbcc4c="" role="separator" class="van-divider van-divider--hairline hiddenPc">
                            </div>
                            <div data-v-65cbcc4c="" class="interval-color hiddenMobile"></div>
                            <div data-v-65cbcc4c="" class="disclaimer">
                                {{-- <div data-v-65cbcc4c="" class="disclaimer-title">Se aplican los términos y condiciones de la
                                    garantía ZEEKR.</div> --}}
                                <div data-v-65cbcc4c="">La disponibilidad de modelos, opciones,
                                    especificaciones y colores de vehículos puede variar de un mercado a otro y ZEEKR Interlomas se reserva
                                    el derecho de realizar cambios sin previo aviso. Es posible que los vehículos se muestren
                                    con equipos opcionales que no están disponibles en todos los mercados. Las imágenes y los
                                    vídeos tienen únicamente fines ilustrativos. Este sitio web se rige por los Términos de uso
                                    de ZEEKR Interlomas.</div>
                            </div>
                        </div>



                        <div data-v-65cbcc4c="" data-v-dbc22dc5="" class="content" id="paso2" style="display: none">
                            <div data-v-cfdf3679="" class="step3_all">
                                <div data-v-cfdf3679="" class="title title11 change_en flex_warp">
                                    <div data-v-cfdf3679="" class="flex_con new_right">Saber más</div>
                                    <div data-v-cfdf3679="" class="open-popup-btn show_more">
                                        <span data-v-cfdf3679="" class="show_name">Saber más</span>
                                    </div>
                                </div>
                                <div data-v-cfdf3679="" class="three">
                                    <div data-v-cfdf3679="" class="van-checkbox-group">
                                        <div data-v-cfdf3679="" class="three_one flex_warp _g-checkbox-Saber más three_one_active"
                                            _g-value="Premium connected gratis por 3 años">
                                            <div data-v-cfdf3679="" class="van-image van-image--round img"
                                                style="overflow: hidden; border-radius: 2px;"><img alt="" class="van-image__img"
                                                    data-src="assets/images/configurador/accesorios/saber_mas.webp"
                                                    src="assets/images/configurador/accesorios/saber_mas.webp"
                                                    lazy="loaded" style="object-fit: cover;"></div>
                                            <div data-v-cfdf3679="" class="three_left flex_con">
                                                <div data-v-cfdf3679="" class="three_left_title change_en">Premium connected gratis por 3 años
                                                </div>
                                                <div data-v-cfdf3679="" class="three_left_describe">Incluido</div>
                                            </div>
                                            <div data-v-cfdf3679="" role="checkbox" class="van-checkbox" tabindex="0" aria-checked="true">
                                                <div class="van-checkbox__icon van-checkbox__icon--square van-checkbox__icon--checked"><img
                                                        data-v-cfdf3679="" class="img-icon img-icon-disable"
                                                        src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEgAAABICAMAAABiM0N1AAAARVBMVEUkKSsAAAAjKCsjKColKCojKSskKSskKCokKSsgIDAkKiwgICAkKCglKSogMDAjKywkKCwjKSojJykgKCggKDAoKCgoKDAG0C7oAAAAF3RSTlP/AF9gYJDPgOAQgBBAoBCQQJ+QICAgIPk+5fAAAADjSURBVHic7djZDoJADIXhFh0EWQS3939UO2wBnJjYngtN+t/zZcIsFyWW6mtB6vL+Fg2BqqBXxkIZoSq3OrKqUiDzemKB6YFwiGpqMFAgwB+KGbbd87w/6nAGOcwQSRyINDgAaXI4c8edD52OIIc5KSmcpKRyEtLX/zmbPthJiv1KSqp9T0jK8/Mmqc/hTjKc541kuhcryXi/Fsl8T2fJft83kundWEnG92eRrO/YLJmdSQI4gwRxRAI5nuf9YKBZRC7TEUg9dRjoTnxBODKI4hY1GuPWvKZxWCc9G8OqitBF4wUfuAQS/nPpiwAAAABJRU5ErkJggg=="
                                                        alt=""></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="popup-overlay"></div>
                            <div role="dialog" tabindex="0" class="van-popup van-popup--center" style="z-index: 2005;">
                                <div class="pounpBox">
                                    <div class="swiper-container">
                                        <div class="swiper-wrapper">
                                            <!-- Slide 1 -->
                                            <div class="swiper-slide">
                                                <div class="care_one flex-wrap">
                                                    <div class="van-image img">
                                                        <img alt="Imagen 1" class="van-image__img" src="assets/images/configurador/accesorios/saber_mas1.webp" style="object-fit: cover;">
                                                    </div>
                                                    <div class="care_one_right">
                                                        <div class="title">Entretenimiento y transmisión incluidos</div>
                                                        <div class="message">En Zeekr Connected se cuenta con acceso a las mejores aplicaciones de streaming y entretenimiento, tu Zeekr se convierte en más que un vehículo: es tu centro de entretenimiento personal. Olvídese de su teléfono y disfrute de su música, podcasts o programas favoritos, utilizando su automóvil para acceder directamente a sus proveedores favoritos.</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Slide 2 -->
                                            <div class="swiper-slide">
                                                <div class="care_one flex-wrap">
                                                    <div class="van-image img">
                                                        <img alt="Imagen 2" class="van-image__img" src="assets/images/configurador/accesorios/saber_mas2.webp" style="object-fit: cover;">
                                                    </div>
                                                    <div class="care_one_right">
                                                        <div class="title">Servicios conectados premium</div>
                                                        <div class="message">Experimente el lujo digital a través de Zeekr Connected Smart EV Mobility: navegación inteligente en línea que incluye las estaciones de carga disponibles. Asistente inteligente con control por voz: pídale a Zeekr que te ayude con todos tus problemas de movilidad. Entretenimiento y transmisión: deje su teléfono y disfrute de música y videos en tu auto. Productividad mientras viaja: convierta su automóvil en una oficina móvil</div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="swiper-slide">
                                                <div class="care_one flex-wrap">
                                                    <div class="van-image img">
                                                        <img alt="Imagen 2" class="van-image__img" src="assets/images/configurador/accesorios/saber_mas3.png" style="object-fit: cover;">
                                                    </div>
                                                    <div class="care_one_right">
                                                        <div class="title">Productividad sobre la marcha</div>
                                                        <div class="message">Incluido en Zeekr Connected Convierta su cabina en su oficina móvil gracias a la perfecta integración de su calendario y aplicaciones de conferencias. Manténgase al tanto de su horario de trabajo, administre citas y únase a reuniones sin salir de su vehículo. Amplifica la productividad y le permite convertir su vehículo eléctrico en una oficina móvil que satisface sus necesidades profesionales.</div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="swiper-slide">
                                                <div class="care_one flex-wrap">
                                                    <div class="van-image img">
                                                        <img alt="Imagen 2" class="van-image__img" src="assets/images/configurador/accesorios/saber_mas4.webp" style="object-fit: cover;">
                                                    </div>
                                                    <div class="care_one_right">
                                                        <div class="title">Asistente inteligente</div>
                                                        <div class="message">Incluido en Zeekr Connected Convierte tu vehículo en tu asistente personal.  Nuestro Asistente inteligente con control por voz brinda lujo digital a su vehículo eléctrico y ofrece interacciones de voz para una experiencia de conducción más segura y conectada. Nuestro Asistente inteligente le ofrece acceso instantáneo a información sin esfuerzo, esto incluye varias funciones del vehículo y asistencia confiable, manteniendo su atención en la carretera mientras disfruta de la comodidad de las funciones controladas por voz. Los comandos también pueden ayudarte a controlar las ventanas, establecer el volumen de navegación por voz, entre otras funciones, básicamente cubre las funciones más utilizadas en el automóvil y más.</div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="swiper-slide">
                                                <div class="care_one flex-wrap">
                                                    <div class="van-image img">
                                                        <img alt="Imagen 2" class="van-image__img" src="assets/images/configurador/accesorios/saber_mas4.webp" style="object-fit: cover;">
                                                    </div>
                                                    <div class="care_one_right">
                                                        <div class="title">Movilidad inteligente para vehículos eléctricos</div>
                                                        <div class="message">Incluido en Zeekr Connected: </div>
                                                        <div class="message">Nuestras soluciones de movilidad inteligente para vehículos eléctricos le proporcionan navegación fluida, planificación de carga sin esfuerzo y transparencia de costos. Nos esforzamos por ofrecerle la mejor experiencia con vehículos eléctricos, sugerir la ruta óptima con estaciones de carga, minimizando el tiempo de carga, eliminando la ansiedad por el alcance mientras conduce, mostrando cómodamente el rango de la batería y predecir el nivel de carga hacia el destino. </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="swiper-slide">
                                                <div class="care_one flex-wrap">
                                                    <div class="van-image img">
                                                        <img alt="Imagen 2" class="van-image__img" src="assets/images/configurador/accesorios/saber_mas5.webp" style="object-fit: cover;">
                                                    </div>
                                                    <div class="care_one_right">
                                                        <div class="title">Conectividad estándar</div>
                                                        <div class="message">Todos nuestros vehículos están equipados con Zeekr Connected para mejorar su experiencia diaria: La aplicación ZEEKR Connected le permite verificar y controlar el estado de su automóvil de forma remota. Navegación a bordo: no se quede sin indicaciones de manejo con nuestras actualizaciones de software de navegación a través de OTA (Overthe Air)y mantenga su automóvil actualizado.</div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <!-- Paginación -->
                                        <div class="swiper-pagination"></div>
                                        <!-- Navegación -->
                                        <div class="swiper-button-next"></div>
                                        <div class="swiper-button-prev"></div>
                                    </div>
                                </div>
                                <!-- Botón de cerrar con el icono -->
                                <div class="close-btn">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24">
                                        <path d="M19.707 4.293a1 1 0 0 0-1.414 0L12 10.586 5.707 4.293a1 1 0 0 0-1.414 1.414L10.586 12l-6.293 6.293a1 1 0 0 0 1.414 1.414L12 13.414l6.293 6.293a1 1 0 0 0 1.414-1.414L13.414 12l6.293-6.293a1 1 0 0 0 0-1.414z"/>
                                    </svg>
                                </div>
                            </div>
                            
                        </div>


                        <div data-v-65cbcc4c="" data-v-dbc22dc5="" class="content" style="display: none" id="paso3">
                            <div data-v-cfdf3679="" class="step3_all">
                                <div data-v-cfdf3679="" class="title title11 change_en flex_warp">
                                    <div data-v-cfdf3679="" class="flex_con new_right">Accesorios</div>
                                </div>
                                <div data-v-cfdf3679="" class="three">
                                    <div data-v-cfdf3679="" class="van-checkbox-group">
                                        <div data-v-cfdf3679="" class="three_one flex_warp _g-checkbox-Accesorios three_one_active"
                                            _g-value="Adaptador CA Tipo 2 a Tipo 1">
                                            <div data-v-cfdf3679="" class="van-image van-image--round img"
                                                style="overflow: hidden; border-radius: 2px;"><img alt="" class="van-image__img"
                                                    data-src="assets/images/configurador/accesorios/adaptador.png"
                                                    src="assets/images/configurador/accesorios/adaptador.png"
                                                    lazy="loaded" style="object-fit: cover;"></div>
                                            <div data-v-cfdf3679="" class="three_left flex_con">
                                                <div data-v-cfdf3679="" class="three_left_title change_en">Adaptador CA Tipo 2 a Tipo 1</div>
                                                <div data-v-cfdf3679="" class="three_left_describe">Incluido</div>
                                            </div>
                                            <div data-v-cfdf3679="" role="checkbox" class="van-checkbox" tabindex="0" aria-checked="true">
                                                <div class="van-checkbox__icon van-checkbox__icon--square van-checkbox__icon--checked"><img
                                                        data-v-cfdf3679="" class="img-icon img-icon-disable"
                                                        src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEgAAABICAMAAABiM0N1AAAARVBMVEUkKSsAAAAjKCsjKColKCojKSskKSskKCokKSsgIDAkKiwgICAkKCglKSogMDAjKywkKCwjKSojJykgKCggKDAoKCgoKDAG0C7oAAAAF3RSTlP/AF9gYJDPgOAQgBBAoBCQQJ+QICAgIPk+5fAAAADjSURBVHic7djZDoJADIXhFh0EWQS3939UO2wBnJjYngtN+t/zZcIsFyWW6mtB6vL+Fg2BqqBXxkIZoSq3OrKqUiDzemKB6YFwiGpqMFAgwB+KGbbd87w/6nAGOcwQSRyINDgAaXI4c8edD52OIIc5KSmcpKRyEtLX/zmbPthJiv1KSqp9T0jK8/Mmqc/hTjKc541kuhcryXi/Fsl8T2fJft83kundWEnG92eRrO/YLJmdSQI4gwRxRAI5nuf9YKBZRC7TEUg9dRjoTnxBODKI4hY1GuPWvKZxWCc9G8OqitBF4wUfuAQS/nPpiwAAAABJRU5ErkJggg=="
                                                        alt=""></div>
                                            </div>
                                        </div>
                                        <div data-v-cfdf3679="" class="three_one flex_warp _g-checkbox-Accesorios three_one_active"
                                            _g-value="Tapetes Zeekr">
                                            <div data-v-cfdf3679="" class="van-image van-image--round img"
                                                style="overflow: hidden; border-radius: 2px;"><img alt="" class="van-image__img"
                                                    data-src="assets/images/configurador/accesorios/tapetes.jpg"
                                                    src="assets/images/configurador/accesorios/tapetes.jpg"
                                                    lazy="loaded" style="object-fit: cover;"></div>
                                            <div data-v-cfdf3679="" class="three_left flex_con">
                                                <div data-v-cfdf3679="" class="three_left_title change_en">Tapetes Zeekr</div>
                                                <div data-v-cfdf3679="" class="three_left_describe">Incluido</div>
                                            </div>
                                            <div data-v-cfdf3679="" role="checkbox" class="van-checkbox" tabindex="0" aria-checked="true">
                                                <div class="van-checkbox__icon van-checkbox__icon--square van-checkbox__icon--checked"><img
                                                        data-v-cfdf3679="" class="img-icon img-icon-disable"
                                                        src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEgAAABICAMAAABiM0N1AAAARVBMVEUkKSsAAAAjKCsjKColKCojKSskKSskKCokKSsgIDAkKiwgICAkKCglKSogMDAjKywkKCwjKSojJykgKCggKDAoKCgoKDAG0C7oAAAAF3RSTlP/AF9gYJDPgOAQgBBAoBCQQJ+QICAgIPk+5fAAAADjSURBVHic7djZDoJADIXhFh0EWQS3939UO2wBnJjYngtN+t/zZcIsFyWW6mtB6vL+Fg2BqqBXxkIZoSq3OrKqUiDzemKB6YFwiGpqMFAgwB+KGbbd87w/6nAGOcwQSRyINDgAaXI4c8edD52OIIc5KSmcpKRyEtLX/zmbPthJiv1KSqp9T0jK8/Mmqc/hTjKc541kuhcryXi/Fsl8T2fJft83kundWEnG92eRrO/YLJmdSQI4gwRxRAI5nuf9YKBZRC7TEUg9dRjoTnxBODKI4hY1GuPWvKZxWCc9G8OqitBF4wUfuAQS/nPpiwAAAABJRU5ErkJggg=="
                                                        alt=""></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <section data-v-2dec56ab="" data-v-cfdf3679=""></section>
                            <section data-v-7c9fd416="" data-v-cfdf3679=""></section>
                        </div>

                        <div data-v-65cbcc4c="" data-v-dbc22dc5="" class="content" id="paso4" style="display: none">
                            <div data-v-cfdf3679="" class="step3_all">
                                <div data-v-cfdf3679="" class="title title11 change_en flex_warp">
                                    <div data-v-cfdf3679="" class="flex_con new_right">Carga</div>
                                </div>
                                <div data-v-65cbcc4c="" class="subtitle4">Tu Zeekr incluye lo mejor para la carga de tu vehículo en tu
                                    domicilio.</div>
                                <div data-v-cfdf3679="" class="three">
                                    <div data-v-cfdf3679="" class="van-checkbox-group">
                                        <div data-v-cfdf3679="" class="three_one flex_warp _g-checkbox-Carga three_one_active"
                                            _g-value="Wallbox de hasta 7.4 KW">
                                            <div data-v-cfdf3679="" class="van-image van-image--round img"
                                                style="overflow: hidden; border-radius: 2px;"><img alt="" class="van-image__img"
                                                    data-src="assets/images/configurador/accesorios/Wallbox.jpg"
                                                    src="assets/images/configurador/accesorios/Wallbox.jpg"
                                                    lazy="loaded" style="object-fit: cover;"></div>
                                            <div data-v-cfdf3679="" class="three_left flex_con">
                                                <div data-v-cfdf3679="" class="three_left_title change_en">Wallbox de hasta 7.4 KW</div>
                                                <div data-v-cfdf3679="" class="three_left_describe">Incluido</div>
                                            </div>
                                            <div data-v-cfdf3679="" role="checkbox" class="van-checkbox" tabindex="0" aria-checked="true">
                                                <div class="van-checkbox__icon van-checkbox__icon--square van-checkbox__icon--checked"><img
                                                        data-v-cfdf3679="" class="img-icon img-icon-disable"
                                                        src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEgAAABICAMAAABiM0N1AAAARVBMVEUkKSsAAAAjKCsjKColKCojKSskKSskKCokKSsgIDAkKiwgICAkKCglKSogMDAjKywkKCwjKSojJykgKCggKDAoKCgoKDAG0C7oAAAAF3RSTlP/AF9gYJDPgOAQgBBAoBCQQJ+QICAgIPk+5fAAAADjSURBVHic7djZDoJADIXhFh0EWQS3939UO2wBnJjYngtN+t/zZcIsFyWW6mtB6vL+Fg2BqqBXxkIZoSq3OrKqUiDzemKB6YFwiGpqMFAgwB+KGbbd87w/6nAGOcwQSRyINDgAaXI4c8edD52OIIc5KSmcpKRyEtLX/zmbPthJiv1KSqp9T0jK8/Mmqc/hTjKc541kuhcryXi/Fsl8T2fJft83kundWEnG92eRrO/YLJmdSQI4gwRxRAI5nuf9YKBZRC7TEUg9dRjoTnxBODKI4hY1GuPWvKZxWCc9G8OqitBF4wUfuAQS/nPpiwAAAABJRU5ErkJggg=="
                                                        alt="">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <section data-v-2dec56ab="" data-v-cfdf3679=""></section>
                            <section data-v-7c9fd416="" data-v-cfdf3679=""></section>
                        </div>

                        <div data-v-65cbcc4c="" data-v-dbc22dc5="" class="content" id="paso5" style="display: none">
                            <div data-v-cfdf3679="" class="step3_all" id="div_ofertas">
                                {{-- aqui se cargan las ofertas --}}
                            </div>
                            <section data-v-2dec56ab="" data-v-cfdf3679=""></section>
                            <section data-v-7c9fd416="" data-v-cfdf3679=""></section>
                        </div>


                        {{-- pasos --}}
                    </div>
                </div>
                <div data-v-6432cedd="" data-v-3d1505bc="" id="div_formulario" class="right" style="display: none;">
                    <div data-v-6432cedd="" class="right_conent" style="width: 418px;">
                        <div data-v-6432cedd="" class="nav_right hiddenMobile">
                            <div data-v-6432cedd="" class="change_car">
                                {{-- <svg data-v-6432cedd="" class="svg-icon icon-change change_img change_img">
                                    <use xlink:href="#icon-change"></use>
                                </svg><span data-v-6432cedd="">
                                    Modificar configuración</span> --}}
                                <button class="boton-negro" >Modificar configuración</button>
                            </div>                                
                        </div>
                        <style>
                            .error{
                                color: red;
                            }
                            .input-error {
                                border: 2px solid red;
                            }

                            input.valid {
                                border: 1px solid green;
                            }
                            .btn-inhabilitado {
                                background-color: #ccc;         
                                color: #666;                    
                                padding: 20px;                  
                                border: 2px solid #999;         
                                border-radius: 5px;             
                                text-align: center;             
                                font-size: 16px;                
                                pointer-events: none;           
                                cursor: not-allowed;            
                                opacity: 0.6;                   
                            }
                            
                            .btn-inhabilitado:hover {
                                cursor: not-allowed;             
                            }
                        </style>
                        <section data-v-199a121f="" data-v-3d1505bc="">
                            <form id="contacto" name="contacto" javascript:void(0)" method="POST">
                                @csrf
                                <div data-v-199a121f="" class="bgGary">
                                    <div data-v-199a121f="" class="content">
                                        <div data-v-199a121f="" class="nav_right hiddenPc">
                                            <div data-v-199a121f="" class="change_car">
                                                <svg data-v-199a121f="" class="svg-icon icon-change change_img change_img">
                                                    <use xlink:href="#icon-change"></use>
                                                </svg><span data-v-199a121f="">Modificar configuración </span>
                                            </div>
                                        </div>
                                        <div data-v-199a121f="" class="configDetail">
                                            <div data-v-199a121f="" class="purchase-container">
                                                <div data-v-199a121f="" class="title h6 purchase">Cuenta</div>
                                            </div>
                                            <div data-v-199a121f="" class="formWrap">
                                                <div data-v-199a121f="" class="form">          
                                                    <div data-v-4422e1e8="" data-v-199a121f="" class="input-wrapper nameWrap h5form" aria-labelledby="userFirstName" aria-label="userFirstName">
                                                        <input data-v-4422e1e8="" name="firstName" id="firstName" type="text" class="ant-input input-item"  required>
                                                        <label data-v-4422e1e8="" class="label-placeholder required">Nombre</label>
                                                        <span data-v-4422e1e8="" class="suffix"></span>
                                                    </div>
                                                    <label id="firstName-error" class="error" for="firstName"></label>
                                                    <div data-v-4422e1e8="" data-v-199a121f="" class="input-wrapper nameWrap h5form" aria-labelledby="userFirstName" aria-label="userFirstName">
                                                        <input data-v-4422e1e8="" name="lastName" id="lastName" type="text" class="ant-input input-item"  required>
                                                        <label data-v-4422e1e8="" class="label-placeholder required">Apellido</label>
                                                        <span data-v-4422e1e8="" class="suffix"></span>
                                                    </div>   
                                                    <label id="lastName-error" class="error" for="lastName"></label>                                                     
                                                    <div data-v-4422e1e8="" data-v-199a121f="" class="input-wrapper nameWrap h5form" aria-labelledby="userEmail" aria-label="userEmail">
                                                        <input data-v-4422e1e8="" name="email" id="email" type="text" class="ant-input input-item" spellcheck="false" aria-labelledby="userEmail" aria-label="userEmail" required>
                                                        <label data-v-4422e1e8="" class="label-placeholder required">Correo electrónico</label>
                                                        <span data-v-4422e1e8="" class="suffix"></span>
                                                    </div>
                                                    <label id="email-error" class="error" for="email"></label>
                                                    <div data-v-4422e1e8="" data-v-199a121f="" class="input-wrapper h5form" aria-labelledby="userPhone" aria-label="userPhone">
                                                        <input data-v-4422e1e8="" name="P_telefono" id="P_telefono" maxlength="20" type="text" class="ant-input input-item" spellcheck="false" aria-labelledby="userPhone" aria-label="userPhone" required>
                                                        <label data-v-4422e1e8="" class="label-placeholder required">Número de Teléfono Celular</label>
                                                        <span data-v-4422e1e8="" class="suffix"></span>
                                                    </div>
                                                    <label id="P_telefono-error" class="error" for="P_telefono"></label>
                                                </div>
                                                <div data-v-199a121f="" class="boxWrap">
                                                    <div data-v-06a7e719="" data-v-199a121f="" role="checkbox" class="van-checkbox" tabindex="0" aria-checked="false">
                                                        <div class="van-checkbox__icon van-checkbox__icon--square" style="font-size: 18px;">
                                                            <input data-v-06a7e719="" type="checkbox" id="Privacy" name="Privacy" class="van-checkbox__icon--square" aria-hidden="true">
                                                            <svg data-v-06a7e719="" class="svg-icon icon-check" style="width: 18px; height: 18px;">
                                                                <use xlink:href="#icon-check"></use>
                                                        </div>
                                                    </div>
                                                    <div data-v-199a121f="" class="texto">
                                                        <span data-v-199a121f="">Al enviar la configuración, acepta nuestra:</span>
                                                        <span data-v-199a121f="" class="underline"><a target="_blank" href="{{ route('aviso-de-privacidad.index') }}">política de privacidad</a></span>
                                                    </div>
                                                </div>
                                                <label id="Privacy-error" class="error" for="Privacy"></label>
                                                <div data-v-199a121f="" class="disclaimer">
                                                    {{-- <div data-v-199a121f="" class="disclaimer_new">Por la presente doy permiso a
                                                        ZEEKR Interlomas para que también utilice mis datos para comunicaciones comerciales.
                                                    </div> --}}
                                                </div>
                                                <div id="loadingMessage" style="display: none;">
                                                    <span>Procesando información...</span>
                                                    <div id="loadingIcon" style="display: inline-block;">
                                                        <img src="assets/images/configurador/Loading_icon.gif" alt="Cargando" width="50" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div data-v-199a121f="" class="foot_all">
                                    <button data-v-199a121f="" class="ant-btn ant-btn-link btn" type="submit" id="submit" type="submit">
                                        <span data-v-199a121f="" class="btn-span">Enviar</span>
                                    </button>
                                </div>
                                <div id="error-message" style="color: red; margin-top: 10px;"></div>
                                <input hidden name="modelo" id="modelo" >
                                <input hidden name="version" id="version" >
                                <input hidden name="colorint" id="colorint" >
                                <input hidden name="colorext" id="colorext" >
                                <input hidden name="rines" id="rines" >
                                <input hidden name="connect" id="connect" value="Premium connected" >
                                <input hidden name="accesorios" id="accesorios" value="Adaptador CA Tipo 2 a Tipo 1; Tapetes Zeekr" >
                                <input hidden name="cargador" id="cargador" value="Wallbox de hasta 7.4 KW" >
                                <input hidden name="input_oferta" id="input_oferta"  >
                                <input hidden name="input_monto_auto" id="input_monto_auto"  >
                                <input hidden name="oferta_comercial" id="oferta_comercial"  >
                                <input hidden name="oferta_comercial_descrip" id="oferta_comercial_descrip"  >
                                <input hidden name="oferta_comercial_descrip2" id="oferta_comercial_descrip2"  >
                            </form>
                        </section>
                    </div>
                </div>
            </div>
            <div data-v-e63a36a0="" data-v-3d1505bc="" class="foot_all" id="foot_all_precio" style="--1337a004: 411px;">
                <div data-v-e63a36a0="" class="fixWrap">
                    <div data-v-e63a36a0="" class="center-wrap">
                        <div data-v-e63a36a0="">
                            <div data-v-e63a36a0="" class="flex-warp">
                                <div data-v-e63a36a0="" class="money">
                                    <span data-v-e63a36a0="" class="num">
                                        1,199,300</span>
                                    <span data-v-e63a36a0="">MXN</span>
                                </div>
                                <div data-v-e63a36a0=""><svg data-v-e63a36a0="" class="svg-icon icon-arrowTop svg-box svg-box">
                                        <use xlink:href="#icon-arrowTop"></use>
                                    </svg>
                                </div>
                            </div>
                            <div data-v-e63a36a0="" class="text">Flagship AWD</div>
                        </div>
                        <div data-v-e63a36a0="" class="btn" id="btn-step1" >Continuar </div>
                        <div data-v-e63a36a0="" class="btn" id="btn-step2" style="display: none">Continuar </div>
                        <div data-v-e63a36a0="" class="btn" id="btn-step3" style="display: none">Continuar </div>
                        <div data-v-e63a36a0="" class="btn" id="btn-step4" style="display: none">Continuar </div>
                        <div data-v-e63a36a0="" class="btn" id="btn-step5" style="display: none">Continuar </div>
                    </div>
                </div>
            </div>
        </div>

        {{--ant-drawer ant-drawer-right no-mask  --}}
        <div tabindex="-1" class="ant-drawer ant-drawer-right ant-drawer-open no-mask  " id="modal_model" style="width: 471px;">
            <div class="ant-drawer-content-wrapper" id="modal_model1" style="">
                <div class="ant-drawer-content">
                    <div class="ant-drawer-wrapper-body">
                        <div class="ant-drawer-body" style="padding: 24px;">
                            <div data-v-df39d596="" data-v-3d1505bc="" class="change-model"><svg data-v-df39d596=""
                                    class="svg-icon icon-close close-model close-model">
                                    <use xlink:href="#icon-close"></use>
                                </svg>
                                <div data-v-df39d596="" class="content">
                                    <div data-v-df39d596="" class="title">Seleccionar modelo </div>
                                    <div data-v-df39d596="" class="img-wrap">
                                        <div data-v-df39d596="" class="border-white">
                                            <div data-v-df39d596="" class="desc">
                                                <div data-v-df39d596="" class="desc-title">ZEEKR 001</div>
                                            </div><img data-v-df39d596="" class="img-icon"
                                                src="{{ URL::asset('assets/images/configurador/modelos/model-001.webp') }}" style="aspect-ratio: auto 794 / 528" alt="ZEEKR 001">{{-- [CWV] local WebP 27 KB (antes 111 KB externo) y proporcion reservada --}}
                                        </div>
                                    </div>
                                    <div data-v-df39d596="" class="img-wrap">
                                        <div data-v-df39d596="" class="border-white">
                                            <div data-v-df39d596="" class="desc">
                                                <div data-v-df39d596="" class="desc-title">ZEEKR X</div>
                                            </div><img data-v-df39d596="" class="img-icon"
                                                src="{{ URL::asset('assets/images/configurador/modelos/model-x.webp') }}" style="aspect-ratio: auto 754 / 501" alt="ZEEKR X">{{-- [CWV] local WebP 23 KB (antes 153 KB externo) --}}
                                        </div>
                                    </div>
                                    <div data-v-df39d596="" class="img-wrap">
                                        <div data-v-df39d596="" class="border-white">
                                            <div data-v-df39d596="" class="desc">
                                                <div data-v-df39d596="" class="desc-title">ZEEKR 7X</div>
                                            </div><img data-v-df39d596="" class="img-icon"
                                                src="{{ URL::asset('assets/images/configurador/modelos/model-7x.webp') }}" style="aspect-ratio: auto 834 / 469" alt="ZEEKR 7X">{{-- [CWV] local WebP 29 KB (antes 724 KB externo, 5419 px de ancho) --}}
                                        </div>
                                    </div>
                                </div>
                                <div data-v-df39d596="" id="btn-footer" class="footer" style="width: 420px;">
                                    <button data-v-df39d596="" id="select_model" disabled name="select_model" class="ant-btn ant-btn-lg continue-btn disabled-btn" type="button">
                                        <span>Continuar</span>
                                    </button>                                    
                                </div> 
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div >
            <div tabindex="-1" class="ant-drawer ant-drawer-right hiddenMobile">
                 {{-- class="ant-drawer ant-drawer-right ant-drawer-open hiddenMobile" --}}
                <div class="ant-drawer-mask"></div>
                <div class="ant-drawer-content-wrapper" style="">
                    {{-- width: 1002px; --}}
                    <div class="ant-drawer-content">
                        <div class="ant-drawer-wrapper-body">
                            <div class="ant-drawer-body">
                                <div data-v-af435671="" data-v-4330eecd="" class="difference-table">
                                    {{-- <svg viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                        <g id="SVGRepo_iconCarrier">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M10.9393 12L6.9696 15.9697L8.03026 17.0304L12 13.0607L15.9697 17.0304L17.0304 15.9697L13.0607 12L17.0303 8.03039L15.9696 6.96973L12 10.9393L8.03038 6.96973L6.96972 8.03039L10.9393 12Z" fill="#000000"></path>
                                        </g>
                                    </svg> --}}
                                    
                                    <svg data-v-af435671=""
                                        class="svg-icon icon-close close-difference close-difference">
                                        <use xlink:href="#icon-close">X</use>
                                    </svg>
                                    <div data-v-af435671="" class="pdf"><span data-v-af435671="" class="title">Especificaciones
                                            de la versión</span><span data-v-af435671="" class="pdf2"><svg data-v-af435671=""
                                                class="svg-icon icon-pdf pdf_img pdf_img">
                                                <use xlink:href="#icon-pdf"></use>
                                            </svg><span data-v-af435671="" class="pdf_name">Descargar documento</span></span>
                                    </div>
                                    <div data-v-af435671="" class="table-wrap hiddenMobile">
                                        <div data-v-af435671="" class="table-header">
                                            <div data-v-af435671="" class="table-header-item"></div>
                                            <div data-v-af435671="" class="table-header-item"><span
                                                    data-v-af435671="">Flagship</span><br data-v-af435671=""><span
                                                    data-v-af435671="">AWD</span></div>
                                            <div data-v-af435671="" class="table-header-item"><span
                                                    data-v-af435671="">Premium</span><br data-v-af435671=""><span
                                                    data-v-af435671="">RWD</span></div>
                                        </div>
                                        <div data-v-af435671="" class="table-content">
                                            <div data-v-af435671="" class="table-item table-item-bg">
                                                <div data-v-af435671="" class="table-item-content title-first"><span
                                                        data-v-af435671="">Aceleración</span></div>
                                                <div data-v-af435671="" class="table-item-content"><span
                                                        data-v-af435671="">3.8s</span></div>
                                                <div data-v-af435671="" class="table-item-content"><span
                                                        data-v-af435671="">5.6s</span></div>
                                            </div>
                                            <div data-v-af435671="" class="table-item">
                                                <div data-v-af435671="" class="table-item-content title-first"><span
                                                        data-v-af435671="">Motor</span></div>
                                                <div data-v-af435671="" class="table-item-content"><span
                                                        data-v-af435671="">Doble</span></div>
                                                <div data-v-af435671="" class="table-item-content"><span
                                                        data-v-af435671="">Sencillo</span></div>
                                            </div>
                                            <div data-v-af435671="" class="table-item table-item-bg">
                                                <div data-v-af435671="" class="table-item-content title-first"><span
                                                        data-v-af435671="">Tracción</span></div>
                                                <div data-v-af435671="" class="table-item-content"><span data-v-af435671="">All
                                                        Wheel Drive</span></div>
                                                <div data-v-af435671="" class="table-item-content"><span data-v-af435671="">Rear
                                                        Wheel Drive</span></div>
                                            </div>
                                            <div data-v-af435671="" class="table-item">
                                                <div data-v-af435671="" class="table-item-content title-first"><span
                                                        data-v-af435671="">Rango (en Km)</span></div>
                                                <div data-v-af435671="" class="table-item-content"><span data-v-af435671="">420
                                                        (WLTP)</span></div>
                                                <div data-v-af435671="" class="table-item-content"><span data-v-af435671="">440
                                                        (WLTP)</span></div>
                                            </div>
                                            <div data-v-af435671="" class="table-item table-item-bg">
                                                <div data-v-af435671="" class="table-item-content title-first"><span
                                                        data-v-af435671="">Potencia (HP)</span></div>
                                                <div data-v-af435671="" class="table-item-content"><span
                                                        data-v-af435671="">428</span></div>
                                                <div data-v-af435671="" class="table-item-content"><span
                                                        data-v-af435671="">268</span></div>
                                            </div>
                                            <div data-v-af435671="" class="table-item">
                                                <div data-v-af435671="" class="table-item-content title-first"><span
                                                        data-v-af435671="">Rines</span></div>
                                                <div data-v-af435671="" class="table-item-content"><span
                                                        data-v-af435671="">Aluminio 20</span></div>
                                                <div data-v-af435671="" class="table-item-content"><span
                                                        data-v-af435671="">Aluminio 19</span></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div data-v-af435671="" class="table-wrap hiddenPc">
                                        <div data-v-af435671="" class="swiper swiper-initialized swiper-horizontal mySwiper">
                                            <div class="swiper-wrapper" style="cursor: grab; transition-duration: 0ms;">
                                                <div data-v-af435671="" class="swiper-slide">
                                                    <div data-v-af435671="" class="swiper-item other-swiper">
                                                        <div data-v-af435671="" class="title">Flagship<br data-v-af435671="">AWD
                                                        </div>
                                                        <div data-v-af435671="" class="item">
                                                            <div data-v-af435671="" class="item-title">Aceleración</div>
                                                            <div data-v-af435671="" class="item-content"><span
                                                                    data-v-af435671="">3.8s</span></div>
                                                        </div>
                                                        <div data-v-af435671="" class="item">
                                                            <div data-v-af435671="" class="item-title">Motor</div>
                                                            <div data-v-af435671="" class="item-content"><span
                                                                    data-v-af435671="">Doble</span></div>
                                                        </div>
                                                        <div data-v-af435671="" class="item">
                                                            <div data-v-af435671="" class="item-title">Tracción</div>
                                                            <div data-v-af435671="" class="item-content"><span
                                                                    data-v-af435671="">All Wheel Drive</span></div>
                                                        </div>
                                                        <div data-v-af435671="" class="item">
                                                            <div data-v-af435671="" class="item-title">Rango (en Km)</div>
                                                            <div data-v-af435671="" class="item-content"><span
                                                                    data-v-af435671="">420 (WLTP)</span></div>
                                                        </div>
                                                        <div data-v-af435671="" class="item">
                                                            <div data-v-af435671="" class="item-title">Potencia (HP)</div>
                                                            <div data-v-af435671="" class="item-content"><span
                                                                    data-v-af435671="">428</span></div>
                                                        </div>
                                                        <div data-v-af435671="" class="item">
                                                            <div data-v-af435671="" class="item-title">Rines</div>
                                                            <div data-v-af435671="" class="item-content"><span
                                                                    data-v-af435671="">Aluminio 20</span></div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div data-v-af435671="" class="swiper-slide">
                                                    <div data-v-af435671="" class="swiper-item other-swiper">
                                                        <div data-v-af435671="" class="title">Premium<br data-v-af435671="">RWD
                                                        </div>
                                                        <div data-v-af435671="" class="item">
                                                            <div data-v-af435671="" class="item-title">Aceleración</div>
                                                            <div data-v-af435671="" class="item-content"><span
                                                                    data-v-af435671="">5.6s</span></div>
                                                        </div>
                                                        <div data-v-af435671="" class="item">
                                                            <div data-v-af435671="" class="item-title">Motor</div>
                                                            <div data-v-af435671="" class="item-content"><span
                                                                    data-v-af435671="">Sencillo</span></div>
                                                        </div>
                                                        <div data-v-af435671="" class="item">
                                                            <div data-v-af435671="" class="item-title">Tracción</div>
                                                            <div data-v-af435671="" class="item-content"><span
                                                                    data-v-af435671="">Rear Wheel Drive</span></div>
                                                        </div>
                                                        <div data-v-af435671="" class="item">
                                                            <div data-v-af435671="" class="item-title">Rango (en Km)</div>
                                                            <div data-v-af435671="" class="item-content"><span
                                                                    data-v-af435671="">440 (WLTP)</span></div>
                                                        </div>
                                                        <div data-v-af435671="" class="item">
                                                            <div data-v-af435671="" class="item-title">Potencia (HP)</div>
                                                            <div data-v-af435671="" class="item-content"><span
                                                                    data-v-af435671="">268</span></div>
                                                        </div>
                                                        <div data-v-af435671="" class="item">
                                                            <div data-v-af435671="" class="item-title">Rines</div>
                                                            <div data-v-af435671="" class="item-content"><span
                                                                    data-v-af435671="">Aluminio 19</span></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="ant-drawer-footer"
                                style="height: 88px; display: flex; align-items: center; text-align: center; padding: 24px;">
                                <div data-v-4330eecd="" style="size: 14px; color: rgb(36, 41, 43);"><span data-v-4330eecd="">*
                                        Los tiempos de carga indicados de 29 minutos para Zeekr X y 30 minutos para Zeekr 001 se
                                        basan en el uso de un cargador de 300 kW/hr. Este tipo de cargador no está disponible en
                                        México, por lo que los tiempos de carga pueden variar significativamente con los
                                        cargadores disponibles en esta región, para más información sobre los tiempos de carga
                                        pregunta en tu distribuidor ZEEKR Interlomas.</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="assets/js/configurador.js"></script>

    <script>        
    



    </script>
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <script>
    $(document).ready(function() {
        // Inicializa el slider Swiper
        var swiper = new Swiper('.swiper-container', {
            loop: true, // Hace que el slider se repita en bucle
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
        });

        // Mostrar el popup y la capa de fondo
        $('.open-popup-btn').click(function() {
            $('.popup-overlay').fadeIn();  // Muestra la capa de fondo
            $('.van-popup').fadeIn();  // Muestra el popup
        });

        // Cerrar el popup y ocultar la capa de fondo
        $('.close-btn').click(function() {
            $('.popup-overlay').fadeOut();  // Oculta la capa de fondo
            $('.van-popup').fadeOut();  // Oculta el popup
        });

        // También podemos hacer que si se hace clic en la capa de fondo, el popup se cierre
        $('.popup-overlay').click(function() {
            $(this).fadeOut();  // Oculta la capa de fondo
            $('.van-popup').fadeOut();  // Oculta el popup
        });

    });

    

    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script>
        if ($("#contacto").length > 0) {
            $("#contacto").validate({
                ignore: [], // this ensures hidden fields are not ignored
                rules: {
                  firstName:{
                        required:true
                    },
                    lastName: {
                        required: true
                    },
                    email: {
                        required: true,
                        maxlength: 50,
                        email: true,
                    },
                    P_telefono: {
                        required: true,
                        number: true,
                        minlength: 10,
                        maxlength: 10,                
                    },                
                    Privacy: {
                        required: true
                    }
                },
                messages: {
                  firstName:{
                        required: "Ingrese su nombre por favor."
                    },
                    lastName : {
                        required: "Ingrese sus apellidos por favor."
                    },
                    email: {
                        required: "Ingrese un correo electrónico por favor.",
                        email: "Ingrese un correo electrónico válido por favor.",
                        maxlength: "El nombre del correo electrónico debe ser menor o igual a 50 caracteres.",
                    },
                    P_telefono: {
                        required: "Ingrese su teléfono celular por favor.",
                        number: "Ingresa un numero de telefóno valido",
                        minlength: "Ingresa los 10 digitos",
                        maxlength: "Ingresa maximo 10 digitos",   
                    },                    
                    Privacy: {
                        required: "Acepta las politicas de privacidad por favor."
                    },
                    errorElement: 'span'
                },
                errorPlacement: function(error, element) {
                    $("#error-message").html(error); // Muestra el error dentro del div
                },
                submitHandler: function(form) {
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });
                    
                    //$('#error-message').html('Enviando tu solicitud por favor espera... ');
                    $('#loadingMessage').show();
                    $("#submit").attr("disabled", true);
                    $('#submit').attr("cursor", "not-allowed");
                    $.ajax({
                        url: "{{ url('/send-configurador') }}",
                        type: "POST",
                        data: $('#contacto').serialize(),
                        success: function(response) {
                            //$('#submit').html('Enviar');
                            $("#submit").attr("disabled", false);
                            $('#submit').attr("cursor", "");
                            $('#error-message').html('');
                            $("#sendmessage").addClass("show");
                            document.getElementById("contacto").reset();
                            $('#loadingMessage').hide();
                            Toastify({
                                text: "Hemos recibido correctamente tus datos y solicitud de información. En breve uno de nuestros Asesores se pondrá a tus órdenes para brindarte la información que has solicitado.",
                                offset: {
                                    x: 50, // horizontal axis - can be a number or a string indicating unity. eg: '2em'
                                    y: 10 // vertical axis - can be a number or a string indicating unity. eg: '2em'
                                },
                                duration: 19000
                            }).showToast();
                            setTimeout(function() {
                                window.location.href = '{{ route('configurador.index') }}';  // Redirige a la nueva página
                            }, 10000);  // 5000 milisegundos = 5 segundos
                        }
                    });
                }
            });
        }
    </script>
</body>
</html>