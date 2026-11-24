@extends('layouts.master')

@section('title', $noticia[0]->titulo)
@section('description','Descubre las últimas noticias de ZEEKR: lanzamientos, innovación tecnológica y movilidad eléctrica premium en México.')
@section('keywords','noticias Zeekr,Zeekr México novedades,autos eléctricos Zeekr,lanzamientos Zeekr,movilidad eléctrica México,innovación Zeekr,tendencias autos eléctricos,Zeekr Interlomas noticias,autos eléctricos de lujo,nuevas tecnologías Zeekr,industria automotriz eléctrica,coches eléctricos precios,zeekr x,carro electrico,coches electricos,cargadores para vehiculos electricos,coches 100 electricos,vehiculos electricos')
@section('url-canocical', url()->full())

@section('og_title', $noticia[0]->titulo)
@section('og_description', 'Descubre las últimas noticias de ZEEKR: lanzamientos, innovación tecnológica y movilidad eléctrica premium en México.')

@section('twitter_title', $noticia[0]->titulo)
@section('twitter_description', 'Descubre las últimas noticias de ZEEKR: lanzamientos, innovación tecnológica y movilidad eléctrica premium en México.')




@section('title', content: $noticia[0]->titulo)
@section('ogtitle', $noticia[0]->titulo)

@section('styles')

@endsection

@section('content')
<section class="home">
    <section class="cta" id="cta-anchor" index="5" __typename="CtaRecord" data-v-0e67c588="">
        <br>
        <div class="cta-content header-container" data-v-0e67c588="" style="margin-top: 50px;">
            <div class="cta-content-description body2" data-v-0e67c588="" style="text-align: center; ">
                <h1 style="font-size: 40px">Noticias</h1>
            </div>                        
        </div>
    </section>
</section>

<div class="container-fluid container mt-4">
    <div class="row">
        @foreach ($noticia as $value)
            <h2 class="article-detail-title h2">{{ $value->titulo }}</h2>
            
            <div class="article-detail-date h5">{{ \Carbon\Carbon::parse($value->fecha)->translatedFormat('l, d \d\e F \d\e Y') }}</div>
            <div class="article-image">
                <figure class="image">
                    <div style="display: block; overflow: hidden; position: relative;">
                        <img src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAwIiBoZWlnaHQ9IjU2MyI+PC9zdmc+"
                            role="presentation" style="display: block; width: 100%;">                    
                        <picture>
                            <img src="{{ URL::asset('assets/images/noticias') }}/{{ $value->slug }}/{{ $value->foto }}"
                                style="opacity: 1; transition: opacity 500ms 500ms; position: absolute; left: 0px; top: 0px; width: 100%; height: 100%;">
                        </picture>
                        <noscript>
                            <picture><img src="{{ URL::asset('assets/images/noticias') }}/{{ $value->slug }}/{{ $value->foto }}"
                                    style="position: absolute; left: 0px; top: 0px; width: 100%; height: 100%; "
                                    loading="lazy" /></picture>
                        </noscript>
                    </div>
                </figure>
            </div>

            <div style=" height: 70px; width: 150px;"></div>        
            {!! $value->contenido !!}

        @endforeach


        

        
        

        {{-- @foreach ($noticias as $noticia)
            <div class="col-12 col-md-6 col-lg-4 mb-4">
                <div class="card">
                    <img src="{{ URL::asset('assets/images/noticias') }}/{{ $noticia->slug }}/{{ $noticia->foto }}" class="card-img-top" alt="Post 1">
                    <div class="card-body">
                        <h5 class="card-title">{{ $noticia->titulo }}</h5>
                        <p class="text-muted">{{ \Carbon\Carbon::parse($noticia->fecha)->translatedFormat('l, d \d\e F \d\e Y') }}</p>
                        <a class="model-content-link button-link" >
                            <button data-v-0e67c588="" class="ant-btn control-button body5 light" type="button" onclick="">
                                <span>Leer más</span>
                            </button>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach --}}
    </div>
</div>
@endsection


@section('js')

@endsection