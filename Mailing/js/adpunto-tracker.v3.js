var adpunto_cookie_alive_days = 7;

// var cookie_alive_days = new Date();
// cookie_alive_days.setTime(cookie_alive_days.getTime() + (30 * 1000));


var initAdpuntoTracker = function(){
    // console.log("adp tracker v2 init");

    var url_string = window.location.href;
    var url = new URL(url_string);

    //Revisa si no tiene user id, sino lo genera
    adpuntoUtils.setRandomuserid();

    if(!url.searchParams.get('utm_campaign') && !url.searchParams.get('gclid') ){
        //return false;
    }

    // Fill suscriber cookies
    idx_suscriber = url.searchParams.get('adpmetrics_u');

    if(idx_suscriber!=null){
        adpmetrics_u = url.searchParams.get('adpmetrics_u');
        console.log(".-.-.-.-.-.");
        console.log(adpmetrics_u);
        adpuntoUtils.Cookies.set('adpmetrics_u', adpmetrics_u, { expires: adpunto_cookie_alive_days });
        adpuntoUtils.getSuscriberData(adpmetrics_u);
        adpuntoUtils.Cookies.set('url_completa', '', { expires: adpunto_cookie_alive_days });
    }

    // $(".suscriber_name").val(Cookies.get('suscriber_name'));
    // $(".suscriber_lastname").val(Cookies.get('suscriber_lastname'));
    // $(".suscriber_email").val(Cookies.get('suscriber_email'));

    url_completa = campaign_source = campaign_name = campaign_medium = campaign_term = campaign_content = referrer_path = geo = "";
    history = [];

    url_completa_exists = adpuntoUtils.Cookies.get('url_completa');

    if ( 
            ( url_completa_exists == null) 
            || 
            (url_completa_exists == '')
            ||
            ( typeof url.searchParams.get('utm_campaign') !== 'undefined' && url.searchParams.get('utm_campaign') != null )
        
    )   {

        campaign_agency = url.searchParams.get('utm_agency');
        campaign_source = url.searchParams.get('utm_source');
        campaign_medium = url.searchParams.get('utm_medium');
        campaign_name = url.searchParams.get('utm_campaign');
        campaign_term = url.searchParams.get('utm_term');
        campaign_content = url.searchParams.get('utm_content');
        referrer_path = document.referrer;
        url_completa = window.location.href;

        var gclid = url.searchParams.get('gclid');
        var fbclid = url.searchParams.get('fbclid');

        if(typeof gclid !== 'undefined' && gclid != undefined && gclid != ''){
            campaign_source = 'google';
            campaign_medium = 'cpc';
            campaign_name = '(not set)';
            referrer_path = '';
        }else if(typeof fbclid !== "udefined" && fbclid!=undefined && fbclid != ''){
            campaign_source = 'facebook';
            campaign_medium = 'cpc';
            campaign_name = '(not set)';
            referrer_path = '';
        }else if(referrer_path.search("google.com") != -1 && url.searchParams.get('utm_source') !== "google"){
            campaign_source = 'google';
            campaign_medium = 'organic';
            campaign_name = '(not set)';
            referrer_path = '';
        }

        campaign_source = (campaign_source == null ? '(direct)' : campaign_source);
        campaign_medium = (campaign_medium == null ? '(none)' : campaign_medium);
        campaign_name = (campaign_name == null ? '(not-set)' : campaign_name);
        campaign_term = (campaign_term == null ? '' : campaign_term);
        campaign_content = (campaign_content == null ? '' : campaign_content);


        if(campaign_medium=='referral'){
            campaign_source = adpuntoUtils.extractDomain(referrer_path);
        }

        history = [0];
        adpuntoUtils.Cookies.set('url_completa', url_completa, { expires: adpunto_cookie_alive_days });
        adpuntoUtils.Cookies.set('campaign_source', campaign_source, { expires: adpunto_cookie_alive_days });
        adpuntoUtils.Cookies.set('campaign_name', campaign_name, { expires: adpunto_cookie_alive_days });
        adpuntoUtils.Cookies.set('campaign_medium', campaign_medium, { expires: adpunto_cookie_alive_days });
        adpuntoUtils.Cookies.set('campaign_term', campaign_term, { expires: adpunto_cookie_alive_days });
        adpuntoUtils.Cookies.set('campaign_content', campaign_content, { expires: adpunto_cookie_alive_days });
        adpuntoUtils.Cookies.set('referrer_path', referrer_path, { expires: adpunto_cookie_alive_days });
        adpuntoUtils.Cookies.set('url_completa', url_completa, { expires: adpunto_cookie_alive_days });
        adpuntoUtils.Cookies.set('geo', geo, { expires: adpunto_cookie_alive_days });
        adpuntoUtils.Cookies.set('history', JSON.stringify(history), { expires: adpunto_cookie_alive_days });
        adpuntoUtils.Cookies.set('campaign_agency', campaign_agency, { expires: adpunto_cookie_alive_days });
    }



    //  Obtiene info del Server

    // jQuery.ajax({
    //     url: "//adpdev.com/adp/mx/seguimiento/server.php",
    //     type: 'GET',
    //     cache: false,
    //     beforeSend: function() { },
    //     success: function(data, status, xhr) {
    //         // console.log("SERVER RESPONSE DEBUG:");
    //         // console.log(data);

    //         if (data.meta.status != "ok") {
    //             // Error al intentar enviar
    //             console.log("Error [5fg6h89j]");
    //         } else {
    //             // Envío exitoso
    //             ip = data.dataset.server.REMOTE_ADDR;
    //             device = data.dataset.server.HTTP_USER_AGENT;
    //             Cookies.set('ip', ip, { expires: cookie_alive_days });
    //             Cookies.set('device', device, { expires: cookie_alive_days });

    //             // Record this page history
    //             //console.log(Cookies.get('history'));
    //             history_json = JSON.parse(Cookies.get('history'));
    //             history_arr = Object.keys(history_json).map(function(k) { return history_json[k]; });
    //             this_url = {
    //                             "date_time": data.dataset.date_time,
    //                             "page": window.location.href
    //                         };

    //             history_arr.push(this_url);
    //             try {
    //                 Cookies.set('history', JSON.stringify(history_arr), { expires: cookie_alive_days });
    //             }
    //             catch(err) {
    //                 console.log(err.message);
    //             }

    //         }

    //     }
    // });

    var url = "//adpdev.com/adp/mx/seguimiento/server.php";
    //var server = adpuntoUtils.Ajax.get(url,null,adpuntoUtils.setServerDataCookies);
}

var adpuntoUtils = {
    
    Cookies : {
        set(name,value,days) {
            var expires = "";
            if( typeof days === "object" &&
                typeof days.expires !== "undefined"
            ){
                days = days.expires;
            }
            if (days) {
                var date = new Date();
                date.setTime(date.getTime() + (days*24*60*60*1000));
                expires = "; expires=" + date.toUTCString();
            }
            document.cookie = name + "=" + (value || "")  + expires + "; path=/";
        },
        get(name) {
            var nameEQ = name + "=";
            var ca = document.cookie.split(';');
            for(var i=0;i < ca.length;i++) {
                var c = ca[i];
                while (c.charAt(0)==' ') c = c.substring(1,c.length);
                if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length,c.length);
            }
            return null;
        },
        erase(name) {   
            document.cookie = name +'=; Path=/; Expires=Thu, 01 Jan 1970 00:00:01 GMT;';
        }
    },
    Ajax : {
        x() {
            if (typeof XMLHttpRequest !== 'undefined') {
                return new XMLHttpRequest();
            }
            var versions = [
                "MSXML2.XmlHttp.6.0",
                "MSXML2.XmlHttp.5.0",
                "MSXML2.XmlHttp.4.0",
                "MSXML2.XmlHttp.3.0",
                "MSXML2.XmlHttp.2.0",
                "Microsoft.XmlHttp"
            ];

            var xhr;
            for (var i = 0; i < versions.length; i++) {
                try {
                    xhr = new ActiveXObject(versions[i]);
                    break;
                } catch (e) {
                }
            }
            return xhr;
        },

        send(url, callback, method, data, async) {
            if (async === undefined) {
                async = true;
            }
            var x = adpuntoUtils.Ajax.x();
            x.open(method, url, async);
            x.onreadystatechange = function () {
                if (x.readyState == 4) {
                    callback(x.responseText)
                }
            };
            if (method == 'POST') {
                x.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
            }
            x.send(data)
        },

        get(url, data, callback, async) {
            var query = [];
            for (var key in data) {
                query.push(encodeURIComponent(key) + '=' + encodeURIComponent(data[key]));
            }
            adpuntoUtils.Ajax.send(url + (query.length ? '?' + query.join('&') : ''), callback, 'GET', null, async)
        },

        post(url, data, callback, async) {
            var query = [];
            for (var key in data) {
                query.push(encodeURIComponent(key) + '=' + encodeURIComponent(data[key]));
            }
            adpuntoUtils.Ajax.send(url, callback, 'POST', query.join('&'), async)
        }
    },
    /**
     *  Obtiene el dominio de una URL
     *  @param string url
     *  @return string domain
     */
    extractDomain(url) {
        var domain;
        //find & remove protocol (http, ftp, etc.) and get domain
        if (url.indexOf("://") > -1) {
            domain = url.split('/')[2];
        }
        else {
            domain = url.split('/')[0];
        }
        //find & remove port number
        domain = domain.split(':')[0];
        return domain;
    },
    /**
     * Obtiene y graba cookies del suscriber
     * @param string idx
     */
    getSuscriberData(idx){

        /*var email = "";
         $.ajax({
             url: '//adpdev.com/adp/mx/email-metrics/api.php?action=findx-suscriber&idx='+idx,
             type: 'GET',
             cache: false,
             async: false,
             success: function(data, status, xhr) {
                 Cookies.set('suscriber_email', data.dataset.email, { expires: cookie_alive_days });
                 $(".suscriber_email").val(data.dataset.email);
                 if(data.dataset.name=="" || data.dataset.name==null){
                     Cookies.set('suscriber_name', "", { expires: cookie_alive_days });
                     Cookies.set('suscriber_lastname', data.dataset.lastname, { expires: cookie_alive_days });
                     $(".suscriber_name").val(data.dataset.name);
                     $(".suscriber_lastname").val(data.dataset.lastname);
                 }else{
                     Cookies.set('suscriber_name', data.dataset.name, { expires: cookie_alive_days });
                     Cookies.set('suscriber_lastname', data.dataset.lastname, { expires: cookie_alive_days });
                     $(".suscriber_name").val(data.dataset.name);
                     $(".suscriber_lastname").val(data.dataset.lastname);
                 }
             }
         });*/

        var url = "//buzon.carta.cx/api/leads/findx";
        var data = {idx:idx};
        var $adpunto_userid = adpuntoUtils.Cookies.get("adpunto_userid");
        if( typeof $adpunto_userid !== "undefined" && $adpunto_userid != "" && $adpunto_userid !=null && $adpunto_userid != idx){
            data.randomUserid = $adpunto_userid;
        }
        var suscriber = adpuntoUtils.Ajax.post(url,data,adpuntoUtils.setSuscriberDataCookies);
        console.log(suscriber);
    },
    setSuscriberDataCookies(response){
        var data = JSON.parse(response);
        if( typeof data !== "undefined" &&
            typeof data.response !== "undefined" &&
            typeof data.response.lead !== "undefined"
        ){
            var lead = data.response.lead;
            //$(".suscriber_email").val(data.dataset.email);
            if( typeof lead.email === "undefined" || lead.email == "" || lead.email==null){
                adpuntoUtils.Cookies.erase('suscriber_email');
            }else{
                adpuntoUtils.Cookies.set('suscriber_email', lead.email, { expires: adpunto_cookie_alive_days });
            }
            if( typeof lead.name === "undefined" || lead.name=="" || lead.name==null){
                adpuntoUtils.Cookies.set('suscriber_name', "", { expires: adpunto_cookie_alive_days });
            }else{
                adpuntoUtils.Cookies.set('suscriber_name', lead.name, { expires: adpunto_cookie_alive_days });
            }
            if( typeof lead.lastname === "undefined" || lead.lastname == "" || lead.lastname==null){
                adpuntoUtils.Cookies.erase('suscriber_lastname');
            }else{
                adpuntoUtils.Cookies.set('suscriber_lastname', lead.lastname, { expires: adpunto_cookie_alive_days });
            }
            if( typeof lead.idx !== "undefined" && lead.idx != "" && lead.idx != null){
                adpuntoUtils.Cookies.set('adpunto_userid', lead.idx, { expires: 90 });
            }
        }else{
            console.log("Error, contactar a emilio@adpunto.mx");
        }
    },
    setRandomuserid(){
        var $adpunto_userid = adpuntoUtils.Cookies.get("adpunto_userid");
        //Verifico que no tenga un random user id válido o un idx en adpunto_userid
        if( typeof $adpunto_userid === "undefined" || $adpunto_userid == "" || $adpunto_userid==null){
            adpuntoUtils.Cookies.set('adpunto_userid', btoa(+ new Date() + "##$##" +  Math.floor(Math.random() * 1000) ), 90 );
        }
    },
    setServerDataCookies(response){
        var data = JSON.parse(response);
        //console.log("setServerDataCookies");
        if (data.meta.status != "ok") {
             // Error al intentar enviar
             console.log("Error [5fg6h89jServer]");
        } else {
            // Envío exitoso
            var ip = data.dataset.server.REMOTE_ADDR;
            var device = data.dataset.server.HTTP_USER_AGENT;
            //Cookies.set('ip', ip, { expires: cookie_alive_days });
            adpuntoUtils.Cookies.set('ip', ip, { expires: adpunto_cookie_alive_days });
            //Cookies.set('device', device, { expires: cookie_alive_days });
            adpuntoUtils.Cookies.set('device', device, { expires: adpunto_cookie_alive_days });

            // Record this page history
            //console.log(Cookies.get('history'));
            var history_json = {};
            //console.log(adpuntoUtils.Cookies.get('history') );
            if(typeof adpuntoUtils.Cookies.get('history') !== "undefined" && adpuntoUtils.Cookies.get('history') !== null ){
                history_json = adpuntoUtils.Cookies.get('history');
                history_json = history_json.replace(/%22/g, '"' );
                history_json = history_json.replace(/%2C/g, ',' );
                try {
                     //console.log(history_json);
                    history_json = JSON.parse(history_json);
                } catch(e) {
                    console.log(e)
                }
            }
            
            var history_arr = Object.keys(history_json).map(function(k) { return history_json[k]; });
            this_url = {
                "date_time": data.dataset.date_time,
                "page": window.location.href
            };

            history_arr.push(this_url);
            try {
                //Cookies.set('history', JSON.stringify(history_arr), { expires: cookie_alive_days });
                adpuntoUtils.Cookies.set('history', JSON.stringify(history_arr), { expires: adpunto_cookie_alive_days });
            }
            catch(err) {
                console.log(err.message);
            }

        }
    }
}

try {
  initAdpuntoTracker();
} catch (error) {
  console.error(error);
}
