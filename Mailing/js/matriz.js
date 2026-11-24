window.onload = function () {
    init();
};

function init() {

    //Temporal Chevrolet Aguascalientes
    const de_erratas = ["10164","10165","10172","12958","12959","12960","12961","12962","12963","12964","12965","12966","12967","12969","12908","12909","12913","12937","12938","12939","12940","12941","12942","12943","12944","12945","12946","12947","12948","12949","12950","12951","12952","12953"
];
    console.log(id_tipo_carta);
    if( de_erratas.includes(id_tipo_carta) ){ document.body.innerHTML = ""; }

    //////////////  ESTILOS    ////////////////
    //Se obtiene el DOM head para inyectar estilos
    var headers = document.getElementsByTagName("head"); 
    var randomCache = Math.floor(Math.random() * 10000000) + 1;
    //Estilos para attachments y citas
    var link_css_cartas = document.createElement("link");
    link_css_cartas.setAttribute("href", `https://zeekrinterlomas.com/Mailing/css/cartas.css?vrandom=`+randomCache);
    link_css_cartas.setAttribute("rel", "stylesheet");
    headers[0].appendChild(link_css_cartas);

    //Estilos de Bootrstrap
    var link_bootstrap = document.createElement("link");
    link_bootstrap.setAttribute("href", "https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css");
    link_bootstrap.setAttribute("rel", "stylesheet");
    link_bootstrap.setAttribute("integrity", "sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x"); 
    link_bootstrap.setAttribute("crossorigin", "anonymous");
    headers[0].appendChild(link_bootstrap); 


    ///////////////////// SCRIPTS /////////////////////
    //Script para agregar jQuery
    var script_jquery = document.createElement("script");
    script_jquery.setAttribute("src", "https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js");
    document.body.appendChild(script_jquery);
    ////////////////////////////////////////////

    //Script para agregar segunda librería jQuery
    var script_jquery2 = document.createElement("script");
    script_jquery2.setAttribute("src", "https://code.jquery.com/jquery-3.5.0.js"); 
    document.body.appendChild(script_jquery2);
    //////////////////////////////////////////// 

    //Script para Cookies e IP
    var script_tracker = document.createElement("script");
    script_tracker.type = "text/javascript";
    script_tracker.src = "js/adpunto-tracker.v3.js?vrandom="+randomCache;
    document.body.appendChild(script_tracker);

    var script_cdn_axios = document.createElement("script");
        script_cdn_axios.setAttribute("src", "https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.min.js");
        document.body.appendChild(script_cdn_axios);

    //integra el chat de whatsapp
    //Si el asesor no es 'buzón de seguimiento'
    // if(id_asesor != 3048){
    //     var chat_whatsapp = document.createElement("script");
    //         chat_whatsapp.setAttribute("src", `https://www.adpdev.com/adp/cartas/js/chat_whatsapp.js?v=${randomCache}`);  
    //         document.body.appendChild(chat_whatsapp);
    // }

    

    // setTimeout(() => {
        
    //     //Script para agregar bootstrap
    //     //////////////////////////////////////////// 
    //     var script_bootstrap = document.createElement("script");
    //     script_bootstrap.setAttribute("src", "https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.bundle.min.js");
    //     script_bootstrap.setAttribute("integrity", "sha384-gtEjrD/SeCtmISkJkNUaaKMoLD0//ElJ19smozuHV6z3Iehds+3Ulb9Bn9Plx0x4");
    //     script_bootstrap.setAttribute("crossorigin", "anonymous");
    //     document.body.appendChild(script_bootstrap);

    //     //HTML de Citas y Attachments en caso de que existan
    //     var script_cartas = document.createElement("script");
    //     script_cartas.setAttribute("src", "https://www.adpdev.com/adp/cartas/js/cartas.js?vrandom="+randomCache);  
    //     document.body.appendChild(script_cartas);
    //     ////////////////////////////////////////////
        
    //     //Script para la medición de videos
    //     // if(arreglo_validacion.includes(id_agencia)){
            
        
    //         var script_medicion = document.createElement("script");
    //         script_medicion.setAttribute("src", "https://www.adpdev.com/adp/cartas/js/medicionViews.js?vrandom="+randomCache);
    //         document.body.appendChild(script_medicion);
    //     // }

    //     //Script para medir los clicks en las cartas
    //     var script_medicion_clicks = document.createElement("script");
    //         script_medicion_clicks.setAttribute("src", "https://www.adpdev.com/adp/cartas/js/medicionClicks.js?vrandom="+randomCache);
    //         document.body.appendChild(script_medicion_clicks)
    // }, 2000); 


    
        

    // var script_fixes = document.createElement("script");
    // script_fixes.setAttribute("src", "https://www.adpdev.com/adp/cartas/js/fixes.js");
    // document.body.appendChild(script_fixes);
} 