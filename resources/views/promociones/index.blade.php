@extends('layouts.master')
@section('title', 'Promociones Exclusivas en Autos Eléctricos ZEEKR México')
@section('description','Aprovecha promociones exclusivas en autos eléctricos premium ZEEKR en Interlomas. Descubre planes de financiamiento y beneficios únicos.')
@section('keywords','promociones Zeekr,ofertas autos eléctricos Zeekr,Zeekr Interlomas promociones,descuentos Zeekr México,planes de financiamiento Zeekr,promociones autos eléctricos premium,bonos especiales Zeekr,promociones Zeekr Interlomas,promociones autos eléctricos México,estrena Zeekr en Interlomas,prueba de manejo Zeekr con beneficios,planes exclusivos de autos eléctricos,movilidad premium con promociones,coches eléctricos precios,zeekr x,carro electrico,coches electricos,cargadores para vehiculos electricos,coches 100 electricos,vehiculos electricos')
@section('url-canocical', url()->full())

@section('og_title', 'Promociones Exclusivas en Autos Eléctricos ZEEKR México')
@section('og_description', 'Aprovecha promociones exclusivas en autos eléctricos premium ZEEKR en Interlomas. Descubre planes de financiamiento y beneficios únicos.')

@section('twitter_title', 'Promociones Exclusivas en Autos Eléctricos ZEEKR México')
@section('twitter_description', 'Aprovecha promociones exclusivas en autos eléctricos premium ZEEKR en Interlomas. Descubre planes de financiamiento y beneficios únicos.')


@section('styles')
<link href="{{ URL::asset('assets/css/bootstrap.min.css') }}" rel="stylesheet" />
<style>
    /* Contenedor principal de la galería */
   /* .image-gallery {*/
   /*     display: flex;*/
   /*     flex-direction: column;*/
   /*     align-items: center;*/
   /*     gap: 15px;*/
   /*     margin: 30px auto;*/
   /* }*/
    /* Título fuera del contenedor de imagen */
   /* .image-gallery h1 {*/
   /*     color: #ed8733;*/
   /*     font-family: "ZeekrHeadline";*/
   /*     font-size: 48px;*/
   /*     font-weight: 400;*/
   /*     line-height: 1.1*/
   /*     margin: 10px 0 5px;*/
   /*     text-align: center;*/
   /* }*/
    
   /* .image-gallery h2 {*/
   /*     color: #ed8733;*/
   /*     font-family: "ZeekrHeadline";*/
   /*     font-size: 35px;*/
   /*     font-weight: 400;*/
   /*     line-height: 1.1*/
   /*     margin: 10px 0 5px;*/
   /*     text-align: center;*/
   /* }*/
    /* Responsive: Pantallas medianas (tablets) */
   /* @media (max-width: 768px) {*/
   /*     .image-gallery h1 {*/
   /*         font-size: 36px;*/
   /*     }*/
   /* }*/
    /* Responsive: Pantallas pequeñas (móviles) */
   /* @media (max-width: 480px) {*/
   /*     .image-gallery h1 {*/
   /*         font-size: 28px;*/
   /*     }*/
   /* }*/
    /* Contenedor de la imagen */
   /* .image-card {*/
   /*     width: 90%;*/
   /*     max-width: 800px;*/
        height: 100%; /* O cualquier valor que necesites */
   /*     overflow: hidden;*/
   /*     border-radius: 10px;*/
   /*     box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);*/
   /* }*/
    /* Imagen */
   /* .image-card img {*/
   /*     width: 100%;*/
   /*     height: 100%;*/
   /*     object-fit: cover;*/
   /*     display: block;*/
   /* }*/
    /* Botón fuera del contenedor de imagen */
   /* .info-button {*/
   /*     background-color: #ed8733;*/
   /*     color: white;*/
   /*     border: none;*/
   /*     padding: 15px 30px;*/
   /*     font-size: 19px;*/
   /*     font-family: "ZeekrHeadline";*/
   /*     cursor: pointer;*/
   /*     border-radius: 5px;*/
   /*     transition: background-color 0.3s ease;*/
   /*     margin-bottom: 30px;*/
   /* }*/
   /* .info-button:hover {*/
   /*     background-color: #d97e2f;*/
   /*     color: white;*/
   /* }*/
    
    
   /*.promo-title {*/
   /*   font-family: "ZeekrHeadline", sans-serif;*/
   /*   color: #fff;*/
   /*   font-weight: 600;*/
   /*   font-size: 1.8rem;*/
   /*   line-height: 1.3;*/
   /*   text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.1);*/
   /*   margin-bottom: 0.5rem;*/
   /* }*/
    
   /* .promo-title:first-child {*/
   /*   font-size: 2.2rem;*/
   /*   font-weight: 700;*/
   /*   margin-top: 0;*/
   /* }*/
    
   /* .promo-title.asterisk {*/
   /*   font-size: 1.4rem;*/
   /*   font-weight: 400;*/
   /*   opacity: 0.9;*/
   /* }*/
 body {
      font-family: "ZeekrHeadline";
      background-color: #f2f1ed;
      display: flex;
      justify-content: center;
      padding: 40px 10px;
      margin: 0;
    }
   .promo-container {
    width: 100%;
    background-color: #f2f1ed;
    padding: 20px;
    border: 1px solid #eaeaea;
    box-shadow: 0 2px 5px rgba(0,0,0,.16), 0 2px 10px rgba(0,0,0,.12);
    border-radius: 5px;
}


    .promo-header {
      padding: 20px;
    }

    .promo-header h1 {
      font-size: 24px;
      font-weight: bold;
      margin: 0 0 10px;
      color: #000;
    }

    .promo-image img {
      width: 100%;
      height: auto;
      display: block;
    }

    .promo-details {
      padding: 20px;
      font-size: 16px;
      color: #000;
    }

    .promo-details p {
      margin: 10px 0;
      line-height: 1.4em;
    }

    .promo-button {
      margin: 20px auto;
    }

    .promo-button a {
      background-color: #ed8733;
      color: #fff;
      text-decoration: none;
      padding: 12px 30px;
      border-radius: 4px;
      font-size: 14px;
      font-weight: bold;
      display: inline-block;
      transition: background-color 0.3s ease;
    }

    .promo-button a:hover {
      background-color: #c00010;
    }

    @media (max-width: 600px) {
      .promo-header h1 {
        font-size: 20px;
      }

      .promo-details {
        font-size: 15px;
        padding: 15px;
      }

      .promo-button a {
        padding: 10px 25px;
        font-size: 13px;
      }
    }

.btn-danger{
    background-color: #ed8733 !important;
    border-color:#ed8733 !important;
}

.fw-bold {
  font-weight: 700; /* Bootstrap usa 700 como valor de 'bold' */
}

.legales {
  color: #9c9c9c;
  font-family: Arial, sans-serif;
  font-size: 10px;
  line-height: 24px;
  text-align: left;
  padding: 10px;
}
</style>
@endsection

@section('content')
<div id="__nuxt"><!--[-->
    <div>
        <section class="home"><!--[-->
            <section class="cta" id="cta-anchor" index="5" __typename="CtaRecord" data-v-0e67c588="">
                <br>
                <div class="cta-content header-container" data-v-0e67c588="" style="margin-top: 50px; margin-bottom: 100px;">
                    <div class="cta-content-description body2" data-v-0e67c588="" style="text-align: center; ">
                        <h1 style="font-size: 60px !important; color: black;">Promociones</h1>
                    </div>                        
                </div>
                <div class="container-fluid container mt-4">
                    <div class="row justify-content-center">
                       
                        
                        <div class="container my-4 d-flex justify-content-center">
                          <div class="promo-container p-4 border rounded shadow" style="max-width: 600px; background-color: #f2f1ed;">
                        
                             <!--Título -->
                            <div class="text-center mb-3">
                              <h2 class="fw-bold" style="font-size: 28px;">Zeekr X </h2>
                            </div>
                        
                             <!--Imagen -->
                            <div class="text-center mb-3">
                              <img src="{{ URL::asset('assets/images/promociones/zeekr-x.jpg')}}"
                                   alt="Zeekr X"
                                   class="img-fluid px-2">
                            </div>
                        
                             <!--Promoción -->
                            <div class="text-center mb-3" style="border: groove; padding: inherit; ">
                                <h2 style="text-align: left; font-weight: 600; padding-bottom: 10px;">Flagship 2026</h2>
                              <p style="font-size: 16px; text-align: justify" class="mb-0">
                                • Tasa <strong style="font-weight: 600;">0% hasta 36 meses</strong> o Bono de <strong style="font-weight: 600;">$80,000 MXN</strong>
                              </p>
                             
                              <br>
                              <a class="btn btn-danger px-4 py-2" 
                                 href="https://wa.me/5652042441?text=Hola, me interesa la promoción del Zeekr X Flagship 2026*"
                                 target="_blank">
                                 ME INTERESA
                              </a>
                            </div>
                        
                          </div>
                        </div>
                        
                        <div class="container my-4 d-flex justify-content-center">
                            <div class="promo-container p-4 border rounded shadow" style="max-width: 600px; background-color: #f2f1ed;">
                                 <!--Título -->
                                <div class="text-center mb-3">
                                  <h2 class="fw-bold" style="font-size: 28px;">Zeekr 001</h2>
                                </div>
                                 <!--Imagen -->
                                <div class="text-center mb-3">
                                  <img src="{{ URL::asset('assets/images/promociones/zeekr-001.jpg')}}" alt="Zeekr X" class="img-fluid px-2" loading="lazy">
                                </div>
                          
                                <div class="text-center mb-3" style="border: groove; padding: inherit; ">
                                    <h2 style="text-align: left; font-weight: 600; padding-bottom: 10px;">Sport 2026</h2>
                                    <p style="font-size: 16px; text-align: justify" class="mb-0">
                                        • Tasa <strong style="font-weight: 600;">0% hasta 24 meses</strong> o Bono de <strong style="font-weight: 600;">$70,000 MXN</strong>
                                    </p>
                                    
                                    <br>
                                    <a class="btn btn-danger px-4 py-2" href="https://wa.me/5652042441?text=Hola, me interesa la promoción del Zeekr 001 Sport 2026*" target="_blank">
                                         ME INTERESA
                                     </a>
                                </div>
                                
                                <div class="text-center mb-3" style="border: groove; padding: inherit; ">
                                    <h2 style="text-align: left; font-weight: 600; padding-bottom: 10px;">Flagship 2026</h2>
                                    <p style="font-size: 16px; text-align: justify" class="mb-0">
                                        • Tasa <strong style="font-weight: 600;">0% hasta 24 meses</strong> o Bono de <strong style="font-weight: 600;">$70,000 MXN</strong>
                                        
                                    </p>
                                  
                                    <br>
                                    <a class="btn btn-danger px-4 py-2" href="https://wa.me/5652042441?text=Hola, me interesa la promoción del Zeekr 001 Flagship 2026*" target="_blank">
                                         ME INTERESA
                                     </a>
                                </div>
                                
                            </div>
                        </div>
                        
                        <div class="container my-4 d-flex justify-content-center">
                         <div class="promo-container p-4 border rounded shadow" style="max-width: 600px; background-color: #f2f1ed;">
                                 <!--Título -->
                                <div class="text-center mb-3">
                                  <h2 class="fw-bold" style="font-size: 28px;">Zeekr 7X</h2>
                                </div>
                            
                                 <!--Imagen -->
                             <div class="text-center mb-3">
                            <img src="{{ URL::asset('assets/images/promociones/zeekr-7x.jpg')}}" alt="Zeekr X" class="img-fluid px-2" loading="lazy">
                             </div>
                            
                                 <!--Promoción -->


                             <div class="text-center mb-3" style="border: groove; padding: inherit; ">
                                    <h2 style="text-align: left; font-weight: 600; padding-bottom: 10px;">Sport 2027</h2>
                                    <p style="font-size: 16px; text-align: justify" class="mb-0">
                                        • Precio <strong style="font-weight: 600;">Especial</strong> <strong style="font-weight: 600;">$939,000 MXN</strong>
                                    </p>
                                    
                                    <br>
                                    <a class="btn btn-danger px-4 py-2" href="https://wa.me/5652042441?text=Hola, me interesa la promoción del Zeekr 7X Sport 2027*" target="_blank">
                                         ME INTERESA
                                     </a>
                                </div>
                                 
                            <div class="text-center mb-3" style="border: groove; padding: inherit; ">
                                    <h2 style="text-align: left; font-weight: 600; padding-bottom: 10px;">Flagship 2027</h2>
                                    <p style="font-size: 16px; text-align: justify" class="mb-0">
                                        • Precio <strong style="font-weight: 600;">Especial</strong> <strong style="font-weight: 600;">$1,239,000 MXN.</strong> 
                                    </p>
                                    <br>
                                      <a class="btn btn-danger px-4 py-2"
                                         href="https://wa.me/5652042441?text=Hola, me interesa la promoción del Zeekr 7X Flagship 2027*"
                                         target="_blank">
                                         ME INTERESA
                                      </a>
                                </div>
                                
                                
                           </div>
                        </div>

                        

                    

                        <div class="container my-4 d-flex justify-content-center">
                            <div class="p-4 border rounded shadow" style="max-width: 600px;background-color: #f2f1ed; border: 1px solid #eaeaea; box-shadow: 0 2px 5px rgba(0,0,0,.16), 0 2px 10px rgba(0,0,0,.12); border-top-left-radius: 5px; border-top-right-radius: 5px;">
                   
                                <table border="0" cellspacing="0" style="max-width: 600px;" cellpadding="0">
                                  <tbody>
                                    <tr>
                                      <td>
                                        <div class="legales" style="font-family:ZeekrHeadline; font-size:13px; line-height:24px; text-align:left; padding:10px;">
                                           <p class="fw-bold"> Promoción válida únicamente Noviembre de 2026. </p>
                                        </div>
                                      </td>
                                    </tr>
                                  </tbody>
                                </table>
                            </div>
                        </div>
                        
                    </div>
                </div>

               
                
            </section>
        </section>
    </div>
</div>
    
@endsection

@section('js')
@endsection