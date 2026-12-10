<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- [CWV] Cola de "document ready" mientras jQuery carga al final del body.
         Permite que los scripts del contenido usen $(document).ready(fn), $(fn) o
         jQuery(function($){...}) sin cargar jQuery de forma bloqueante en el <head>.
         Cuando el jQuery real carga, se ejecuta la cola (ver mas abajo). --}}
    <script>
      (function (w, d) {
        if (w.jQuery) { return; }
        var q = w.__jqReadyQueue = [];
        var shim = function (a) {
          if (typeof a === 'function') { q.push(a); return; }
          return { ready: function (f) { q.push(f); } };
        };
        w.$ = w.jQuery = shim;
      })(window, document);
    </script>
    {{-- [CWV] Preconnect: abre la conexion (DNS+TCP+TLS) a los dominios de recursos
         criticos mientras el navegador parsea el HTML. dns-prefetch solo resuelve el
         DNS de los scripts diferidos (se cargan al final de la pagina). --}}
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://code.jquery.com">
    <link rel="dns-prefetch" href="https://www.googletagmanager.com">
    <link rel="preconnect" href="https://www.datocms-assets.com">{{-- [CWV] imagen LCP de los modelos y fotos del menu --}}
    <link rel="dns-prefetch" href="https://connect.facebook.net">
    <link rel="dns-prefetch" href="https://cdn.respond.io">
    <link rel="dns-prefetch" href="https://unpkg.com">
    <link rel="dns-prefetch" href="https://www.google.com">
    <!-- [CWV] Terceros diferidos: gtag.js (GA4), GTM y Meta Pixel se descargan en la primera
         interaccion (scroll, toque, tecla, mouse) o 5 s despues de 'load', lo que pase antes.
         Las llamadas gtag()/dataLayer/fbq() de abajo quedan en cola y se envian al cargar. -->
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
        w.__loadThirdParty = load;
        ['scroll', 'pointerdown', 'touchstart', 'keydown', 'mousemove'].forEach(function (e) {
          w.addEventListener(e, load, { once: true, passive: true });
        });
        w.addEventListener('load', function () { setTimeout(load, 5000); });
      })(window, document);
    </script>
    <!-- Google tag (gtag.js) -->
    <script>
      window.dataLayer = window.dataLayer || []; 
      function gtag(){dataLayer.push(arguments);} 
      gtag('js', new Date()); 
      gtag('config', 'G-4RSVFW3VW3'); 
    </script> 
    
    <!-- Event snippet for Click a WhatsApp conversion page --> 
    <script> 
        gtag('event', 'conversion', { 'send_to': 'AW-16726835858/GN8vCPWC6NIaEJKF_ac-', 'value': 1.0, 'currency': 'MXN' }); 
    </script>    
  
  <!-- Google Tag Manager -->
  <script>
    // [CWV] Solo el evento de arranque; gtm.js lo descarga __loadThirdParty
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({ 'gtm.start': new Date().getTime(), event: 'gtm.js' });
  </script>
<!-- End Google Tag Manager -->
 <!-- Meta Pixel Code -->
<script>
    // [CWV] Cola de fbq (snippet oficial sin la descarga); fbevents.js lo descarga __loadThirdParty
    !function(f){if(f.fbq)return;var n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];}(window);
    fbq('init', '976393137859693');
    fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=976393137859693&ev=PageView&noscript=1"
/></noscript>
<script>
  // function gtag_report_conversion(url) {
  //     var callback = function () {
  //       if (typeof(url) != 'undefined') {
  //         window.location = url;
  //       }
  //     };

  //     gtag('event', 'conversion', {
  //         'send_to': 'AW-16726835858/OuIuCOeysZwaEJKF_ac-',
  //         'event_callback': callback
  //     });
  //     return false;
  //   }

  function gtag_report_conversion(url) {
    // [CWV] Redirige UNA sola vez: cuando Google Ads confirma la conversion o, si gtag.js
    // no carga (bloqueador de anuncios, red lenta), a los 1.5 s. Antes el boton se quedaba muerto.
    var redirigido = false;
    var callback = function () {
        if (redirigido) { return; }
        redirigido = true;
        if (typeof url !== 'undefined' && url) {
          window.location = url;
          //window.open(url, '_blank'); // Abrimos solo una vez
        }
    };

    if (typeof gtag !== 'undefined') {
        if (window.__loadThirdParty) { window.__loadThirdParty(); }
        gtag('event', 'conversion', {
            'send_to': 'AW-16726835858/OuIuCOeysZwaEJKF_ac-',
            'event_callback': callback,
            'event_timeout': 1500
        });
        setTimeout(callback, 1500);
    } else {
        console.warn("gtag no está definido, redirigiendo de inmediato...");
        callback();
    }
    return false; // Evita que el botón haga otra acción
  }





  </script>
<!-- End Meta Pixel Code -->
  <title>@yield('title') - ZEEKR Interlomas</title>
  <meta name="description" content="@yield('description')" />  
  <meta name="keywords" content="@yield('keywords')" />  
  <meta name="author" content="www.grupolecumberri.com.com" />
  <link rel="canonical" href="@yield('url-canocical')" />

  <meta property="og:title" content="ZEEKR Interlomas | @yield('og_title')">
  <meta property="og:description" content="@yield('og_description')">
  <meta property="og:image" content="https://zeekrinterlomas.com/assets/images/ZeekrInterlomasB.png">
  <meta property="og:url" content="https://zeekrinterlomas.com/">
  <meta property="og:type" content="website">

  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="ZEEKR Interlomas | @yield('twitter_title')">
  <meta name="twitter:description" content="@yield('twitter_description')">
  <meta name="twitter:image" content="https://zeekrinterlomas.com/assets/images/ZeekrInterlomasB.png">


  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="_token" content="{{csrf_token()}}" />

  <link rel="icon" href="{{ URL::asset('favicon.png') }}">
  @include('partials.styles')
  <link href="{{ URL::asset('assets/css/master.min.css') }}?v={{ filemtime(public_path('../assets/css/master.min.css')) }}" rel="stylesheet" /> {{-- [CWV] CSS principal externo y cacheable --}}
  {{-- [CWV] Precarga de fuentes Noto Sans Arabic eliminada: 520 KB que no se usan en texto latino --}}

  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  <style>
    @font-face {
      font-family: ZeekrHeadline;
      font-weight: normal;
      font-display: swap;
      src: url("{{ URL::asset('assets/fonts/ZeekrHeadline-Regular.woff2') }}") format("woff2"), url("{{ URL::asset('assets/fonts/ZeekrHeadline-Regular.ttf') }}") format("truetype");
    }

    @font-face {
      font-family: ZeekrHeadline;
      font-weight: 500;
      font-display: swap;
      src: url("{{ URL::asset('assets/fonts/ZeekrHeadline-Medium.woff2') }}") format("woff2"), url("{{ URL::asset('assets/fonts/ZeekrHeadline-Medium.ttf') }}") format("truetype");
    }

    @font-face {
      font-family: ZeekrText;
      font-weight: 400;
      font-display: swap;
      src: url("{{ URL::asset('assets/fonts/ZeekrText-Regular.woff2') }}") format("woff2"), url("{{ URL::asset('assets/fonts/ZeekrText-Regular.ttf') }}") format("truetype");
    }

    @font-face {
      font-family: ZeekrText;
      font-weight: 400;
      font-display: swap;
      src: url("{{ URL::asset('assets/fonts/ZeekrText-Regular.woff2') }}") format("woff2"), url("{{ URL::asset('assets/fonts/ZeekrText-Regular.ttf') }}") format("truetype");
    }

    @font-face {
      font-family: ZeekrText;
      font-weight: 500;
      font-display: swap;
      src: url("{{ URL::asset('assets/fonts/ZeekrText-Medium.woff2') }}") format("woff2"), url("{{ URL::asset('assets/fonts/ZeekrText-Medium.ttf') }}") format("truetype");
    }
  </style>
  <style>
    @font-face {
      font-family: "Noto Sans Arabic";
      font-weight: 700;
      font-display: swap;
      src: url("{{ URL::asset('assets/fonts/notosansarabic-bold.woff2') }}") format("woff2"), url("{{ URL::asset('assets/fonts/notosansarabic-bold.ttf') }}") format("truetype");
    }

    @font-face {
      font-family: "Noto Sans Arabic";
      font-weight: 500;
      font-display: swap;
      src: url("{{ URL::asset('assets/fonts/notosansarabic-medium.woff2') }}") format("woff2"), url("{{ URL::asset('assets/fonts/notosansarabic-medium.ttf') }}") format("truetype");
    }

    @font-face {
      font-family: "Noto Sans Arabic";
      font-weight: 400;
      font-display: swap;
      src: url("{{ URL::asset('assets/fonts/notosansarabic-regular.woff2') }}") format("woff2"), url("{{ URL::asset('assets/fonts/notosansarabic-regular.ttf') }}") format("truetype");
    }
  </style>
  
  @yield('styles')
  {{-- [CWV] Toastify diferido: no debe bloquear el render --}}
  <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css" media="print" onload="this.media='all'">
  <noscript><link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css"></noscript>
  <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js" defer></script>
</head>


<body style="" data-bs-no-jquery>{{-- [CWV] Bootstrap 5 va con defer: que no sobrescriba los plugins jQuery de Bootstrap 4 --}}
  <!-- Google Tag Manager (noscript) -->
  <noscript>
    <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MLVWDNML"  height="0" width="0" style="display:none;visibility:hidden"></iframe>
</noscript>
<!-- End Google Tag Manager (noscript) -->
  <div>
    <div>
      @include('partials.header')
      <section>
        @yield('content')        
        @include('partials.contacto')
        @include('partials.newsletter')
      </section>
      
      @include('partials.footer')
    </div>    
  </div>


  <div class="sticky-container">
  <!-- Botón principal (solo visible en móvil) -->
  <div class="sticky-toggle">
    <svg fill="#ffffff" width="32px" height="32px" viewBox="0 -3.19 54.13 54.13" id="Layer_1" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><title>cogs</title><path d="M59.77,37.11l-.41-1c1.4-3.17,1.31-3.27,1-3.54l-1.79-1.75-.18-.15h-.21c-.11,0-.44,0-3.16,1.23l-1-.4c-1.3-3.21-1.43-3.21-1.81-3.21H49.72c-.38,0-.52,0-1.73,3.22l-1,.4a17.37,17.37,0,0,0-3.21-1.17h-.24l-1.93,1.89c-.29.28-.39.37,1.09,3.49l-.41,1C39,38.4,39,38.52,39,38.91v2.48c0,.39,0,.52,3.29,1.7l.41,1c-1.4,3.17-1.31,3.26-1,3.54l1.8,1.75.17.15h.21c.11,0,.43,0,3.16-1.24l1,.41c1.3,3.21,1.43,3.21,1.81,3.21h2.53c.38,0,.52,0,1.73-3.22l1-.41a17,17,0,0,0,3.2,1.18h.24l1.95-1.9c.27-.28.37-.38-1.11-3.49l.41-1c3.29-1.27,3.29-1.41,3.29-1.79V38.81C63.07,38.42,63.07,38.28,59.77,37.11ZM51,44.22a4.12,4.12,0,1,1,4.2-4.12A4.16,4.16,0,0,1,51,44.22Z" transform="translate(-8.93 -4.12)"></path><path d="M36,22.79l-.53-1.27c1.83-4.14,1.71-4.26,1.35-4.62l-2.34-2.29-.23-.19H34c-.14,0-.57,0-4.13,1.61l-1.31-.53c-1.69-4.19-1.86-4.19-2.36-4.19h-3.3c-.49,0-.68,0-2.25,4.21l-1.31.53a21.5,21.5,0,0,0-4.19-1.53h-.31L12.33,17c-.38.36-.51.49,1.42,4.57l-.53,1.26c-4.29,1.66-4.29,1.82-4.29,2.32v3.24c0,.51,0,.69,4.3,2.23l.54,1.26c-1.83,4.13-1.71,4.26-1.36,4.61l2.34,2.29L15,39h.27c.14,0,.56,0,4.12-1.61l1.31.53c1.69,4.19,1.86,4.19,2.36,4.19h3.3c.51,0,.69,0,2.26-4.21l1.31-.53a21.5,21.5,0,0,0,4.19,1.53h.31L37,36.38c.36-.36.48-.49-1.44-4.55l.53-1.26c4.29-1.66,4.29-1.83,4.29-2.33V25C40.34,24.5,40.34,24.32,36,22.79ZM24.64,32.08a5.39,5.39,0,1,1,5.48-5.39A5.46,5.46,0,0,1,24.64,32.08Z" transform="translate(-8.93 -4.12)"></path><path d="M58,11.62l-.35-.83c1.2-2.71,1.12-2.79.89-3L57,6.28l-.15-.13h-.18A9.91,9.91,0,0,0,54,7.2l-.86-.34c-1.1-2.74-1.22-2.74-1.54-2.74H49.47c-.33,0-.45,0-1.48,2.75l-.85.34a14.14,14.14,0,0,0-2.74-1h-.2L42.56,7.83c-.25.24-.34.32.92,3l-.34.83c-2.8,1.08-2.8,1.18-2.8,1.51v2.12c0,.33,0,.45,2.8,1.45l.35.82c-1.19,2.71-1.11,2.79-.88,3l1.53,1.49.15.14h.18a10,10,0,0,0,2.69-1.06l.85.35c1.11,2.73,1.22,2.73,1.55,2.73h2.15c.33,0,.45,0,1.48-2.74l.85-.35a14.89,14.89,0,0,0,2.73,1H57l1.66-1.62c.23-.23.31-.32-.94-3L58,16.7c2.8-1.09,2.8-1.2,2.8-1.52V13.07C60.84,12.73,60.84,12.62,58,11.62Zm-7.44,6.06a3.52,3.52,0,1,1,3.58-3.51A3.56,3.56,0,0,1,50.59,17.68Z" transform="translate(-8.93 -4.12)"></path></g>
    </svg>
  </div>

  <!-- Lista de botones -->
  <ul class="sticky">
       <li>
        <a href="#">
            <svg fill="#ffffff" height="36" width="36" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512" xml:space="preserve" stroke="#ffffff" stroke-width="0.00512"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <g> <path d="M495.304,66.783h-16.696V16.696C478.609,7.473,471.136,0,461.913,0c-9.223,0-16.696,7.473-16.696,16.696v50.087h-33.391 V16.696C411.826,7.473,404.353,0,395.13,0s-16.696,7.473-16.696,16.696v50.087h-16.696c-9.223,0-16.696,7.473-16.696,16.696 v66.783c0,27.619,22.468,50.087,50.087,50.087h16.696V395.13c0,9.206-7.49,16.696-16.696,16.696s-16.696-7.49-16.696-16.696 V261.565c0-27.619-22.468-50.087-50.087-50.087h-27.826V61.217c0-27.619-22.468-50.087-50.087-50.087H50.087 C22.468,11.13,0,33.598,0,61.217v350.609h300.522V244.87h27.826c9.206,0,16.696,7.49,16.696,16.696V395.13 c0,27.619,22.468,50.087,50.087,50.087s50.087-22.468,50.087-50.087V200.348h16.696c27.619,0,50.087-22.468,50.087-50.087V83.478 C512,74.256,504.521,66.783,495.304,66.783z M198.587,302.424l-33.391,66.783c-4.145,8.276-14.153,11.582-22.402,7.467 c-8.244-4.125-11.587-14.152-7.467-22.402l21.31-42.62H116.87c-12.402,0-20.474-13.084-14.935-24.163l33.391-66.783 c9.883-19.702,39.742-4.835,29.87,14.935l-21.31,42.62h39.767C196.054,278.261,204.127,291.345,198.587,302.424z M233.739,161.391 c0,9.223-7.473,16.696-16.696,16.696H83.478c-9.223,0-16.696-7.473-16.696-16.696V94.609c0-9.223,7.473-16.696,16.696-16.696 h133.565c9.223,0,16.696,7.473,16.696,16.696V161.391z"></path> </g> </g> <g> <g> <path d="M0,445.217v50.087C0,504.527,7.473,512,16.696,512h267.13c9.223,0,16.696-7.473,16.696-16.696v-50.087H0z"></path> </g> </g> </g></svg>

            <p><a href="{{ route('configurador.calculadora') }}">Calculadora</a></p>
        </a>
    </li>
    <li>
      <a href="#">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" id="IconChangeColor" height="32"
              width="32">
              <path
                  d="M305.997,15.492C137.27,15.492,0,152.762,0,321.491c0,113.854,62.614,217.611,163.405,270.782l8.03,4.235h269.128
                  l8.03-4.235C549.388,539.1,612,435.342,612,321.491C612,152.762,474.728,15.492,305.997,15.492z M422.06,523.185h-56.683
                  l-12.685-90.79c8.402-1.506,16.92-3.39,25.621-5.717c4.457-1.193,8.147-4.325,10.048-8.531
                  c28.393-62.849,39.673-121.492,35.5-184.551c-0.434-6.506-4.914-12.034-11.188-13.8c-36.504-10.263-71.395-15.256-106.673-15.256
                  c-35.275,0-70.166,4.991-106.668,15.256c-6.276,1.766-10.756,7.292-11.19,13.8c-4.173,63.059,7.107,121.702,35.5,184.551
                  c1.901,4.211,5.592,7.341,10.053,8.531c8.699,2.327,17.214,4.21,25.613,5.713l-12.685,90.793h-56.68
                  c-50.277-28.956-87.083-74.878-104.794-128.357c30.705-4.391,61.43-7.865,92.167-10.425
                  c-11.724-35.065-18.387-69.522-20.248-104.762c-30.498,6.999-59.386,17.771-83.604,34.315
                  c3.993-124.822,106.763-225.14,232.538-225.14c125.788,0,228.57,100.337,232.545,225.177c-2.404-1.649-4.952-3.26-7.66-4.819
                  c-23.126-13.318-49.007-22.5-75.983-28.826c-1.913,34.98-8.561,69.203-20.201,104.023c30.738,2.552,61.469,6.016,92.177,10.399
                  C509.169,448.276,472.355,494.221,422.06,523.185z"
                  id="mainIconPathAttribute" fill="#ffffff" filter="url(#shadow)"></path>
              <filter id="shadow">
                  <feDropShadow id="shadowValue" stdDeviation=".5" dx="0" dy="0"
                      flood-color="black"></feDropShadow>
              </filter>
              <filter id="shadow">
                  <feDropShadow id="shadowValue" stdDeviation=".5" dx="0" dy="0"
                      flood-color="black"></feDropShadow>
              </filter>
          </svg>
        <p><a href="{{ route('prueba-de-manejo.index') }}">Agenda Prueba de Manejo</a></p>
      </a>
    </li>
    <li>
      <a href="#">
          <svg fill="#ffffff" viewBox="0 -15.43 122.88 122.88" version="1.1" id="Layer_1" height="32"
        width="32" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" style="enable-background:new 0 0 122.88 92.02" xml:space="preserve"><g id="SVGRepo_bgCarrier" stroke-width="0"></g>
          <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
          <g id="SVGRepo_iconCarrier"> <style type="text/css">  .st0{fill-rule:evenodd;clip-rule:evenodd;}  </style> <g> 
            <path class="st0" fill="#ffffff" d="M10.17,34.23c-10.98-5.58-9.72-11.8,1.31-11.15l2.47,4.63l5.09-15.83C21.04,5.65,24.37,0,30.9,0H96 c6.53,0,10.29,5.54,11.87,11.87l3.82,15.35l2.2-4.14c11.34-0.66,12.35,5.93,0.35,11.62l1.95,2.99c7.89,8.11,7.15,22.45,5.92,42.48 v8.14c0,2.04-1.67,3.71-3.71,3.71h-15.83c-2.04,0-3.71-1.67-3.71-3.71v-4.54H24.04v4.54c0,2.04-1.67,3.71-3.71,3.71H4.5 c-2.04,0-3.71-1.67-3.71-3.71V78.2c0-0.2,0.02-0.39,0.04-0.58C-0.37,62.25-2.06,42.15,10.17,34.23L10.17,34.23z M30.38,58.7 l-14.06-1.77c-3.32-0.37-4.21,1.03-3.08,3.89l1.52,3.69c0.49,0.95,1.14,1.64,1.9,2.12c0.89,0.55,1.96,0.82,3.15,0.87l12.54,0.1 c3.03-0.01,4.34-1.22,3.39-4C34.96,60.99,33.18,59.35,30.38,58.7L30.38,58.7z M54.38,52.79h14.4c0.85,0,1.55,0.7,1.55,1.55l0,0 c0,0.85-0.7,1.55-1.55,1.55h-14.4c-0.85,0-1.55-0.7-1.55-1.55l0,0C52.82,53.49,53.52,52.79,54.38,52.79L54.38,52.79z M89.96,73.15 h14.4c0.85,0,1.55,0.7,1.55,1.55l0,0c0,0.85-0.7,1.55-1.55,1.55h-14.4c-0.85,0-1.55-0.7-1.55-1.55l0,0 C88.41,73.85,89.1,73.15,89.96,73.15L89.96,73.15z M92.5,58.7l14.06-1.77c3.32-0.37,4.21,1.03,3.08,3.89l-1.52,3.69 c-0.49,0.95-1.14,1.64-1.9,2.12c-0.89,0.55-1.96,0.82-3.15,0.87l-12.54,0.1c-3.03-0.01-4.34-1.22-3.39-4 C87.92,60.99,89.7,59.35,92.5,58.7L92.5,58.7z M18.41,73.15h14.4c0.85,0,1.55,0.7,1.55,1.55l0,0c0,0.85-0.7,1.55-1.55,1.55h-14.4 c-0.85,0-1.55-0.7-1.55-1.55l0,0C16.86,73.85,17.56,73.15,18.41,73.15L18.41,73.15z M19.23,31.2h86.82l-3.83-15.92 c-1.05-4.85-4.07-9.05-9.05-9.05H33.06c-4.97,0-7.52,4.31-9.05,9.05L19.23,31.2v0.75V31.2L19.23,31.2z"></path> </g> </g>
          </svg>
        <p><a href="{{ route('configurador.index') }}">Configura tu ZEEKR</a></p>
      </a>
    </li>
    <li>
      <a href="#">
          <svg data-v-7b5f648c="" width="28" height="28" viewBox="0 0 28 28" fill="#ffffff" xmlns="http://www.w3.org/2000/svg">
            <path data-v-7b5f648c="" fill="#ffffff" d="M25.6667 25.6667H18.6667V17.0226L11.6667 10.027V2.33114H25.6667V25.6667ZM2.33333 25.6667V2.33114H9.33334V10.9994L16.3333 17.995V25.6776L2.33333 25.6667ZM28 0H0V28H28V0Z" fill="#232323">
              </path>
          </svg>
        <p><a href="{{ route('simulador.index') }}">Cotiza tu ZEEKR</a></p>
      </a>
    </li>
    <li>
      <a href="#">
      <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor"
            class="bi bi-tools" viewBox="0 0 16 16" id="IconChangeColor">
            <path
                d="M1 0 0 1l2.2 3.081a1 1 0 0 0 .815.419h.07a1 1 0 0 1 .708.293l2.675 2.675-2.617 2.654A3.003 3.003 0 0 0 0 13a3 3 0 1 0 5.878-.851l2.654-2.617.968.968-.305.914a1 1 0 0 0 .242 1.023l3.356 3.356a1 1 0 0 0 1.414 0l1.586-1.586a1 1 0 0 0 0-1.414l-3.356-3.356a1 1 0 0 0-1.023-.242L10.5 9.5l-.96-.96 2.68-2.643A3.005 3.005 0 0 0 16 3c0-.269-.035-.53-.102-.777l-2.14 2.141L12 4l-.364-1.757L13.777.102a3 3 0 0 0-3.675 3.68L7.462 6.46 4.793 3.793a1 1 0 0 1-.293-.707v-.071a1 1 0 0 0-.419-.814L1 0zm9.646 10.646a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708zM3 11l.471.242.529.026.287.445.445.287.026.529L5 13l-.242.471-.026.529-.445.287-.287.445-.529.026L3 15l-.471-.242L2 14.732l-.287-.445L1.268 14l-.026-.529L1 13l.242-.471.026-.529.445-.287.287-.445.529-.026L3 11z"
                id="mainIconPathAttribute" fill="#ffffff"></path>
        </svg>
        <p><a href="https://wa.me/5215652042441">Contactar a Servicio</a></p>
      </a>
    </li>
  </ul>
</div>


  {{-- <div class="sticky-container">
    <ul class="sticky">

      <li>
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" id="IconChangeColor" height="32"
              width="32">
              <path
                  d="M305.997,15.492C137.27,15.492,0,152.762,0,321.491c0,113.854,62.614,217.611,163.405,270.782l8.03,4.235h269.128
		l8.03-4.235C549.388,539.1,612,435.342,612,321.491C612,152.762,474.728,15.492,305.997,15.492z M422.06,523.185h-56.683
		l-12.685-90.79c8.402-1.506,16.92-3.39,25.621-5.717c4.457-1.193,8.147-4.325,10.048-8.531
		c28.393-62.849,39.673-121.492,35.5-184.551c-0.434-6.506-4.914-12.034-11.188-13.8c-36.504-10.263-71.395-15.256-106.673-15.256
		c-35.275,0-70.166,4.991-106.668,15.256c-6.276,1.766-10.756,7.292-11.19,13.8c-4.173,63.059,7.107,121.702,35.5,184.551
		c1.901,4.211,5.592,7.341,10.053,8.531c8.699,2.327,17.214,4.21,25.613,5.713l-12.685,90.793h-56.68
		c-50.277-28.956-87.083-74.878-104.794-128.357c30.705-4.391,61.43-7.865,92.167-10.425
		c-11.724-35.065-18.387-69.522-20.248-104.762c-30.498,6.999-59.386,17.771-83.604,34.315
		c3.993-124.822,106.763-225.14,232.538-225.14c125.788,0,228.57,100.337,232.545,225.177c-2.404-1.649-4.952-3.26-7.66-4.819
		c-23.126-13.318-49.007-22.5-75.983-28.826c-1.913,34.98-8.561,69.203-20.201,104.023c30.738,2.552,61.469,6.016,92.177,10.399
		C509.169,448.276,472.355,494.221,422.06,523.185z"
                  id="mainIconPathAttribute" fill="#ffffff" filter="url(#shadow)"></path>
              <filter id="shadow">
                  <feDropShadow id="shadowValue" stdDeviation=".5" dx="0" dy="0"
                      flood-color="black"></feDropShadow>
              </filter>
              <filter id="shadow">
                  <feDropShadow id="shadowValue" stdDeviation=".5" dx="0" dy="0"
                      flood-color="black"></feDropShadow>
              </filter>
          </svg>
          <p><a style="font-family: ZeekrHeadline" href="{{ route('prueba-de-manejo.index') }}" class="navigation-container-link">Agenda Prueba de Manejo</a></p>
      </li>
  
      <li>
        <svg fill="#000000" viewBox="0 -15.43 122.88 122.88" version="1.1" id="Layer_1" height="32"
        width="32" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" style="enable-background:new 0 0 122.88 92.02" xml:space="preserve"><g id="SVGRepo_bgCarrier" stroke-width="0"></g>
          <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
          <g id="SVGRepo_iconCarrier"> <style type="text/css">  .st0{fill-rule:evenodd;clip-rule:evenodd;}  </style> <g> 
            <path class="st0" fill="#ffffff" d="M10.17,34.23c-10.98-5.58-9.72-11.8,1.31-11.15l2.47,4.63l5.09-15.83C21.04,5.65,24.37,0,30.9,0H96 c6.53,0,10.29,5.54,11.87,11.87l3.82,15.35l2.2-4.14c11.34-0.66,12.35,5.93,0.35,11.62l1.95,2.99c7.89,8.11,7.15,22.45,5.92,42.48 v8.14c0,2.04-1.67,3.71-3.71,3.71h-15.83c-2.04,0-3.71-1.67-3.71-3.71v-4.54H24.04v4.54c0,2.04-1.67,3.71-3.71,3.71H4.5 c-2.04,0-3.71-1.67-3.71-3.71V78.2c0-0.2,0.02-0.39,0.04-0.58C-0.37,62.25-2.06,42.15,10.17,34.23L10.17,34.23z M30.38,58.7 l-14.06-1.77c-3.32-0.37-4.21,1.03-3.08,3.89l1.52,3.69c0.49,0.95,1.14,1.64,1.9,2.12c0.89,0.55,1.96,0.82,3.15,0.87l12.54,0.1 c3.03-0.01,4.34-1.22,3.39-4C34.96,60.99,33.18,59.35,30.38,58.7L30.38,58.7z M54.38,52.79h14.4c0.85,0,1.55,0.7,1.55,1.55l0,0 c0,0.85-0.7,1.55-1.55,1.55h-14.4c-0.85,0-1.55-0.7-1.55-1.55l0,0C52.82,53.49,53.52,52.79,54.38,52.79L54.38,52.79z M89.96,73.15 h14.4c0.85,0,1.55,0.7,1.55,1.55l0,0c0,0.85-0.7,1.55-1.55,1.55h-14.4c-0.85,0-1.55-0.7-1.55-1.55l0,0 C88.41,73.85,89.1,73.15,89.96,73.15L89.96,73.15z M92.5,58.7l14.06-1.77c3.32-0.37,4.21,1.03,3.08,3.89l-1.52,3.69 c-0.49,0.95-1.14,1.64-1.9,2.12c-0.89,0.55-1.96,0.82-3.15,0.87l-12.54,0.1c-3.03-0.01-4.34-1.22-3.39-4 C87.92,60.99,89.7,59.35,92.5,58.7L92.5,58.7z M18.41,73.15h14.4c0.85,0,1.55,0.7,1.55,1.55l0,0c0,0.85-0.7,1.55-1.55,1.55h-14.4 c-0.85,0-1.55-0.7-1.55-1.55l0,0C16.86,73.85,17.56,73.15,18.41,73.15L18.41,73.15z M19.23,31.2h86.82l-3.83-15.92 c-1.05-4.85-4.07-9.05-9.05-9.05H33.06c-4.97,0-7.52,4.31-9.05,9.05L19.23,31.2v0.75V31.2L19.23,31.2z"></path> </g> </g></svg>
          
          <p><a href="{{ route('configurador.index') }}">Configura tu ZEEKR</a></p>
  
      </li>
  
      <li>
        <svg data-v-7b5f648c="" width="28" height="28" viewBox="0 0 28 28" fill="#ffffff" xmlns="http://www.w3.org/2000/svg">
          <path data-v-7b5f648c="" fill="#ffffff" d="M25.6667 25.6667H18.6667V17.0226L11.6667 10.027V2.33114H25.6667V25.6667ZM2.33333 25.6667V2.33114H9.33334V10.9994L16.3333 17.995V25.6776L2.33333 25.6667ZM28 0H0V28H28V0Z" fill="#232323">
            </path></svg>
        
  
          <p><a href="{{ route('simulador.index') }}">Cotiza un ZEEKR</a></p>
  
      </li>
  
      <li>
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor"
            class="bi bi-tools" viewBox="0 0 16 16" id="IconChangeColor">
            <path
                d="M1 0 0 1l2.2 3.081a1 1 0 0 0 .815.419h.07a1 1 0 0 1 .708.293l2.675 2.675-2.617 2.654A3.003 3.003 0 0 0 0 13a3 3 0 1 0 5.878-.851l2.654-2.617.968.968-.305.914a1 1 0 0 0 .242 1.023l3.356 3.356a1 1 0 0 0 1.414 0l1.586-1.586a1 1 0 0 0 0-1.414l-3.356-3.356a1 1 0 0 0-1.023-.242L10.5 9.5l-.96-.96 2.68-2.643A3.005 3.005 0 0 0 16 3c0-.269-.035-.53-.102-.777l-2.14 2.141L12 4l-.364-1.757L13.777.102a3 3 0 0 0-3.675 3.68L7.462 6.46 4.793 3.793a1 1 0 0 1-.293-.707v-.071a1 1 0 0 0-.419-.814L1 0zm9.646 10.646a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708zM3 11l.471.242.529.026.287.445.445.287.026.529L5 13l-.242.471-.026.529-.445.287-.287.445-.529.026L3 15l-.471-.242L2 14.732l-.287-.445L1.268 14l-.026-.529L1 13l.242-.471.026-.529.445-.287.287-.445.529-.026L3 11z"
                id="mainIconPathAttribute" fill="#ffffff"></path>
        </svg>
      
  
          <p><a href="https://wa.me/5215652042441" target="_blank">Contactar a Servicio</a></p>
  
      </li>
    </ul>
  </div> --}}

<!-- POPUP -->
<div id="exitPopup" class="exit-popup">
  <div class="exit-popup-content">
    <span class="close-popup" onclick="closeExitPopup()">&times;</span>
    
      <h2 style="color:#ed8733; font-size:22px; font-weight:bold; margin-bottom:10px;">
      🔥 ¡No te vayas sin aprovechar este beneficio exclusivo!
    </h2>
    <br>
    <h3 class="fw-bold" style="font-size: 23px;">🚘 Estrena tu Zeekr X Flagship 2026 </h3>
    
    <img src="https://zeekrinterlomas.com/assets/images/promociones/zeekr-x.jpg" 
         alt="Zeekr X Flagship 2026" loading="lazy">
    <p>Tasa <strong style="font-weight: 600;">0%</strong> hasta <strong style="font-weight: 600;">36 meses</strong></p>
    <!--<p>Bono de <b>$150,000 MXN</b> en pago de contado*</p>-->
    
     <p style="color:#ff4d4f; font-weight:bold; margin-bottom:15px; font-size: 15px;">
      Promoción válida únicamente del 01 al 31 de Octubre de 2026.
    </p>

    <a href="https://wa.me/5215652042441?text=Hola quiero más información sobre Zeekr X Flagship 2026 Tasa 0% hasta 36 meses*"
       target="_blank"
       class="btn-whatsapp">💬 Me interesa</a>
    
    {{-- <button class="btn-close" onclick="closeExitPopup()">No me interesa</button> --}}
  </div>
</div>

<!-- CSS -->
<style>

.fw-bold {
  font-weight: 700; /* Bootstrap usa 700 como valor de 'bold' */
}

.exit-popup {
  display: none;
  position: fixed;
  top: 0; left: 0; right: 0; bottom: 0;
  background: rgba(0,0,0,0.6);
  z-index: 9999;
  justify-content: center;
  align-items: center;
}

.exit-popup-content {
  background: #fff;
  padding: 20px;
  border-radius: 15px;
  width: 90%;
  max-width: 450px;
  text-align: center;
  box-shadow: 0 6px 20px rgba(0,0,0,0.2);
  position: relative;
  animation: fadeIn 0.4s ease-in-out;
}

.exit-popup-content img {
  width: 100%;
  border-radius: 10px;
  margin: 15px 0;
}

.exit-popup-content h2 {
  font-size: 20px;
  margin: 25px;
}

.exit-popup-content p {
  font-size: 18px;
  margin-bottom: 20px;
}

.btn-whatsapp {
  display: inline-block;
  background: #ed8733;
  color: #fff;
  padding: 12px 20px;
  font-weight: bold;
  border-radius: 8px;
  text-decoration: none;
  transition: background 0.3s;
  margin-bottom: 10px;
}
.btn-whatsapp:hover {
  background: #121215;
  color: #fff
}

.btn-close {
  display: inline-block;
  background: #ccc;
  color: #333;
  padding: 10px 16px;
  border-radius: 8px;
  border: none;
  cursor: pointer;
  font-weight: bold;
}
.btn-close:hover {
  background: #bbb;
}

.close-popup {
  position: absolute;
  top: 10px; right: 20px;
  font-size: 24px;
  cursor: pointer;
}

.exit-popup-content {
  background: #fff;
  padding: 20px;
  border-radius: 15px;
  width: 90%;
  max-width: 450px;
  text-align: center;
  box-shadow: 0 6px 20px rgba(0,0,0,0.2);
  position: relative;
  animation: bounceIn 0.6s ease; /* Reemplazamos fadeIn por bounceIn */
}

@keyframes bounceIn {
  0% {
    opacity: 0;
    transform: scale(0.3);
  }
  50% {
    opacity: 1;
    transform: scale(1.1);
  }
  70% {
    transform: scale(0.9);
  }
  100% {
    transform: scale(1);
  }
}


</style>
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const toggle = document.querySelector(".sticky-toggle");
      const sticky = document.querySelector(".sticky");

      toggle.addEventListener("click", () => {
        sticky.classList.toggle("open");
      });
    });

  </script>
  <script type="text/javascript">
    window.addEventListener('scroll', function() {
    const header = document.getElementById('header');
    
    if (window.scrollY > 500) { // Cambia el valor para ajustar el punto de ocultación
        header.style.top = '-130px'; // Ajusta el valor según la altura del menú
    } else {
        header.style.top = '0';
    }
});
  </script>      
    
  
      @include('partials.scripts')
      <!-- jQuery (Debe ir primero) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
      {{-- [CWV] Ejecuta los "ready" que se encolaron antes de que cargara jQuery --}}
      (window.__jqReadyQueue || []).forEach(function (f) { jQuery(f); });
      window.__jqReadyQueue = [];
    </script>

      @yield('js')
     <script src="{{ URL::asset('assets/js/menu/bootstrap.min.js') }}"></script>
     <!-- ScrollReveal desde CDN -->
    <script src="https://unpkg.com/scrollreveal" defer></script>
      <script src="{{ URL::asset('assets/js/main.js') }}" defer></script>
      <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
      {{-- [CWV] reCAPTCHA (~400 KB de JS) bajo demanda: se descarga con la primera
           interaccion del usuario (scroll, toque, tecla, foco) en vez de en cada carga.
           Mientras tanto grecaptcha.ready(fn) queda en cola (patron documentado por Google
           via ___grecaptcha_cfg.fns) y se ejecuta al cargar, asi ningun envio falla.
           Si la vista ya incluye su propio api.js (contacto, prueba de manejo) no se hace nada. --}}
      <script>
        (function (w, d) {
          if (d.querySelector('script[src*="recaptcha/api.js"]')) { return; }
          var SRC = 'https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}';
          var loaded = false;
          var EVENTS = ['scroll', 'pointerdown', 'touchstart', 'keydown', 'focusin', 'mousemove'];
          function load() {
            if (loaded) { return; }
            loaded = true;
            EVENTS.forEach(function (e) { w.removeEventListener(e, load, true); });
            var s = d.createElement('script');
            s.src = SRC; s.async = true;
            d.head.appendChild(s);
          }
          if (typeof w.grecaptcha === 'undefined') {
            w.grecaptcha = {
              ready: function (cb) {
                var c = '___grecaptcha_cfg';
                w[c] = w[c] || {};
                (w[c].fns = w[c].fns || []).push(cb);
                load();
              }
            };
          }
          EVENTS.forEach(function (e) { w.addEventListener(e, load, { capture: true, passive: true }); });
        })(window, document);
      </script>
      <script>

        // Método extra para regex
        $.validator.addMethod("regex", function(value, element, regex) {
            return this.optional(element) || regex.test(value);
        }, "Formato inválido");
        
        
        $(document).ready(function() {
        
            if ($("#newsletter-form").length > 0) {
        
                $("#newsletter-form").validate({
        
                    rules: {
        
                        name: {
                            maxlength: 90
                        },
        
                        email: {
                            required: true,
                            email: true,
                            regex: /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/
                        },
        
                        telefono: {
                            required: true,
                            digits: true,
                            minlength: 10,
                            maxlength: 10
                        }
                    },
        
                    messages: {
        
                        name: {
                            maxlength:
                                "El nombre no debe exceder los 90 caracteres"
                        },
        
                        email: {
                            required:
                                "El correo es obligatorio",
        
                            email:
                                "Ingresa un correo válido (ej: usuario@dominio.com)",
        
                            regex:
                                "Formato de correo no válido"
                        },
        
                        telefono: {
                            required:
                                "El teléfono es obligatorio.",
        
                            digits:
                                "El teléfono debe contener solo números.",
        
                            minlength:
                                "El teléfono debe tener exactamente 10 dígitos.",
        
                            maxlength:
                                "El teléfono debe tener exactamente 10 dígitos."
                        }
                    },
        
                    errorElement: "div",
        
                    errorPlacement: function(error, element) {
        
                        error.addClass("text-danger mt-1");
        
                        error.insertAfter(element);
                    },
        
        
                    // =====================================================
                    // SUBMIT
                    // =====================================================
        
                    submitHandler: function(form) {
        
                        const btn = $("#btn_suscriptor");
                        const btnText = btn.find(".btn-text");
                        const spinner = btn.find(".btn-spinner");
        
        
                        // =================================================
                        // VALIDAR DISPONIBILIDAD DE reCAPTCHA
                        // =================================================
        
                        if (typeof grecaptcha === "undefined") {
        
                            mostrarAlerta(
                                'error',
                                'CAPTCHA no disponible',
                                'Espera unos segundos e intenta nuevamente.'
                            );
        
                            return false;
                        }
        
        
                        // =================================================
                        // DESHABILITAR BOTÓN
                        // =================================================
        
                        btn.prop("disabled", true);
        
                        btnText.text(
                            "Espera un momento, suscribiéndote..."
                        );
        
                        spinner.removeClass("d-none");
        
        
                        // =================================================
                        // EJECUTAR reCAPTCHA v3
                        // =================================================
        
                        grecaptcha.ready(function() {
        
                            grecaptcha.execute(
                                '{{ config("services.recaptcha.site_key") }}',
                                {
                                    action: 'contact'
                                }
                            )
                            .then(function(token) {
        
        
                                // =========================================
                                // DATOS DEL FORMULARIO
                                // =========================================
        
                                const formData = {
        
                                    name:
                                        $(form)
                                            .find("input[name='name']")
                                            .val(),
        
                                    email:
                                        $(form)
                                            .find("input[name='email']")
                                            .val(),
        
                                    telefono:
                                        $(form)
                                            .find("input[name='telefono']")
                                            .val(),
        
                                    // Token reCAPTCHA v3
                                    "g-recaptcha-response":
                                        token
                                };
        
        
                                // =========================================
                                // AJAX
                                // =========================================
        
                                $.ajax({
        
                                    url:
                                        '{{ route("enviar") }}',
        
                                    method:
                                        "POST",
        
                                    contentType:
                                        "application/json",
        
                                    headers: {
        
                                        "X-CSRF-TOKEN":
                                            $("meta[name='csrf-token']")
                                                .attr("content")
                                    },
        
                                    data:
                                        JSON.stringify(formData),
        
        
                                    // =====================================
                                    // SUCCESS
                                    // =====================================
        
                                    success: function(res) {
        
                                        btn.prop(
                                            "disabled",
                                            false
                                        );
        
                                        btnText.text(
                                            "Suscribirme"
                                        );
        
                                        spinner.addClass(
                                            "d-none"
                                        );
        
        
                                        $("#newsletter-form")[0]
                                            .reset();
        
        
                                        mostrarAlerta(
                                            'success',
                                            '¡Suscripción exitosa!',
                                            'Gracias por suscribirte'
                                        );
                                    },
        
        
                                    // =====================================
                                    // ERROR
                                    // =====================================
        
                                    error: function(xhr) {
        
                                        btn.prop(
                                            "disabled",
                                            false
                                        );
        
                                        btnText.text(
                                            "Suscribirme"
                                        );
        
                                        spinner.addClass(
                                            "d-none"
                                        );
        
        
                                        let mensaje =
                                            "Ocurrió un error. Intenta nuevamente.";
        
        
                                        // =================================
                                        // ERROR DE LARAVEL
                                        // =================================
        
                                        if (xhr.responseJSON) {
        
                                            if (
                                                xhr.responseJSON.message
                                            ) {
        
                                                mensaje =
                                                    xhr.responseJSON.message;
                                            }
        
        
                                            if (
                                                xhr.responseJSON.errors
                                            ) {
        
                                                const errores =
                                                    xhr.responseJSON.errors;
        
        
                                                if (
                                                    errores[
                                                        "g-recaptcha-response"
                                                    ]
                                                ) {
        
                                                    mensaje =
                                                        errores[
                                                            "g-recaptcha-response"
                                                        ][0];
                                                }
                                            }
                                        }
        
        
                                        mostrarAlerta(
                                            'error',
                                            'Oops...',
                                            mensaje
                                        );
                                    }
        
                                });
        
                            })
        
        
                            // =============================================
                            // ERROR reCAPTCHA
                            // =============================================
        
                            .catch(function(error) {
        
                                console.error(
                                    "Error reCAPTCHA v3:",
                                    error
                                );
        
        
                                btn.prop(
                                    "disabled",
                                    false
                                );
        
                                btnText.text(
                                    "Suscribirme"
                                );
        
                                spinner.addClass(
                                    "d-none"
                                );
        
        
                                mostrarAlerta(
                                    'error',
                                    'Error de seguridad',
                                    'No fue posible validar el reCAPTCHA. Intenta nuevamente.'
                                );
                            });
        
                        });
        
        
                        return false;
                    }
                });
            }
        });


        /**
         * Muestra una alerta moderna con SweetAlert2
         * @param {string} type - Tipo de alerta: 'success', 'error', 'warning', 'info', 'question'
         * @param {string} title - Título de la alerta
         * @param {string} message - Mensaje de la alerta
         * @param {number|null} timer - Tiempo en ms para auto-cerrar (opcional)
         * @param {string} confirmColor - Color del botón (opcional)
         */
        function mostrarAlerta(type, title, message, timer = null, confirmColor = '#ed8733') {
            Swal.fire({
                icon: type,
                title: title,
                text: message,
                confirmButtonColor: confirmColor,
                timer: timer
            });
        }


      </script>


<!-- JS -->
<script>
    // [CWV/LCP] Google deja de medir el LCP despues de la PRIMERA interaccion real
    // (click / pointerdown / keydown). Si el popup se abre solo, su imagen
    // (zeekr-x.jpg) se convierte en el elemento LCP y la metrica salta de 2.3s a 24s.
    // Bandera: el popup solo se puede mostrar si el usuario ya interactuo de verdad.
    // NOTA: 'mousemove' y 'scroll' NO cuentan como interaccion para LCP.
    var usuarioInteractuo = false;
    ["click", "pointerdown", "keydown"].forEach(function (evt) {
      document.addEventListener(evt, function () {
        usuarioInteractuo = true;
      }, { passive: true });
    });

    function showExitPopup() {
      // Sin interaccion real: no se muestra (se reprograma por si luego interactua)
      if (!usuarioInteractuo) {
        resetInactivityTimer();
        return;
      }
      if (!sessionStorage.getItem("popupShown")) {
        document.getElementById("exitPopup").style.display = "flex";
        sessionStorage.setItem("popupShown", "true");
      }
    }

    function closeExitPopup() {
      document.getElementById("exitPopup").style.display = "none";
    }

    // ✅ Desktop: detecta salida hacia la pestaña
    document.addEventListener("mouseleave", function(e) {
      if (e.clientY < 0) {
        showExitPopup();
      }
    });

    // ✅ Mobile: inactividad de 20s
    let inactivityTimer;
    function resetInactivityTimer() {
      clearTimeout(inactivityTimer);
      inactivityTimer = setTimeout(showExitPopup, 20000); // 20s
    }
    ["scroll","touchstart","mousemove","keydown"].forEach(evt => {
      document.addEventListener(evt, resetInactivityTimer);
    });
    resetInactivityTimer();
</script>



      <script>
          $(document).ready(function() {
              $('.floating-button').click(function() {
                  var target = $(this).data('target'); // Get the target section id from data-target
                  $('html, body').animate({
                      scrollTop: 0 // Animate the scroll to the target
                  }, 1800); // Duration of the animation in milliseconds (1200ms = 1.2 seconds)
              });
          });
      </script>
    @yield('modal')
    {{-- [CWV] Videos del hero. Antes se descargaban TODOS a la vez en DOMContentLoaded
         (incluidos los clones que crea owl-carousel con loop: ~14 MB en movil compitiendo
         con el LCP). Ahora:
           - Cada video tiene poster ligero (5-15 KB), asi el slide nunca queda en blanco.
           - Solo se descarga el video del slide VISIBLE, al terminar la carga de la pagina
             o como maximo 3.5 s despues de DOMContentLoaded (redes lentas).
           - Al cambiar de slide se descarga el del nuevo slide visible.
           - Videos fuera de un carrusel se cargan igual que antes. --}}
    <script>
        (function () {
            var started = false;
            function loadVideo(v) {
                var sources = v.querySelectorAll('source[data-src]');
                if (sources.length) {
                    sources.forEach(function (s) {
                        s.src = s.getAttribute('data-src');
                        s.removeAttribute('data-src');
                    });
                    try { v.load(); } catch (e) {}
                }
                try {
                    var p = v.play();
                    if (p && p.catch) { p.catch(function () {}); }
                } catch (e) {}
            }
            function loadActive(carousel) {
                carousel.querySelectorAll('.owl-item.active video').forEach(loadVideo);
            }
            function start() {
                if (started) { return; }
                started = true;
                // Videos fuera de carrusel: se descargan al acercarse a la pantalla (~800 px),
                // no al cargar la pagina (Zeekr X tenia ~10 MB de video muy abajo).
                var io = ('IntersectionObserver' in window) ? new IntersectionObserver(function (entries) {
                    entries.forEach(function (e) {
                        if (e.isIntersecting) { io.unobserve(e.target); loadVideo(e.target); }
                    });
                }, { rootMargin: '800px 0px' }) : null;
                document.querySelectorAll('video').forEach(function (v) {
                    if (v.closest('.owl-carousel')) { return; }
                    if (io && v.querySelector('source[data-src]')) { io.observe(v); } else { loadVideo(v); }
                });
                document.querySelectorAll('.owl-carousel').forEach(loadActive);
            }
            if (window.jQuery) {
                jQuery(document).on('initialized.owl.carousel translated.owl.carousel', '.owl-carousel', function () {
                    if (started) { loadActive(this); }
                });
            }
            window.addEventListener('load', start);
            function fallback() { setTimeout(start, 3500); }
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', fallback);
            } else {
                fallback();
            }
            // El widget de chat sigue diferido hasta 'load' para no competir con el LCP
            window.addEventListener('load', function () {
                var rio = document.getElementById('respondio__widget');
                if (rio && rio.getAttribute('data-src')) {
                    rio.src = rio.getAttribute('data-src');
                }
                // Galerias ocultas (.modal-swiper): sus fotos son lazy para no competir con el LCP;
                // se precargan ya cargada la pagina para que esten listas al abrir la galeria.
                setTimeout(function () {
                    document.querySelectorAll('.modal-swiper img[loading="lazy"]').forEach(function (img) {
                        img.loading = 'eager';
                    });
                }, 1500);
            });
        })();
    </script>
</body>
<!-- This site is converting visitors into subscribers and customers with https://respond.io --><script id="respondio__widget" data-src="https://cdn.respond.io/webchat/widget/widget.js?cId=663fc8ab8d47f8819394c32ac0f8ced"></script><!-- https://respond.io -->
</html>