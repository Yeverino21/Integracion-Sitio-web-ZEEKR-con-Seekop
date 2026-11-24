{{-- <section data-v-0e67c588="" class="ctaa" id="ctaa-anchor" index="5" __typename="CtaRecord">
    <div data-v-0e67c588="" class="ctaa-content header-container">
        <div data-v-0e67c588="" class="ctaa-content-description body2">
            <pre data-v-0e67c588="">Suscríbete y recibe nuestras promociones exclusivas</pre>
        </div>
        <div data-v-0e67c588="" class="ctaa-content-body">
            <div data-v-0e67c588="" class="ctaa-content-body-folded">
                <div data-v-0e67c588="" class="ctaa-content-body-folded-control">
                    
                    
                </div>
            </div>
        </div>
    </div>
</section> --}}

<section class="ctaa" id="ctaa-anchor">
  <div class="ctaa-content header-container">
    <div class="ctaa-content-description body2">
      <h3 class="text-white mb-4">Únete al boletín y recibe nuestras promociones exclusivas</h3>
    </div>
    <div class="ctaa-content-body">
      <form id="newsletter-form" class="row g-2 justify-content-center">
        <!-- Nombre -->
        <div class="col-12 col-md-4">
          <input type="text" name="name" class="form-control" placeholder="Tu nombre (opcional)">
        </div>
        <!-- Nombre -->
        <div class="col-12 col-md-4">
          <input type="text" name="telefono" class="form-control" placeholder="Tu WhatsApp (10 dígitos)" pattern="\d{10}" title="Ingresa un número de WhatsApp válido de 10 dígitos">
        </div>
        <!-- Correo -->
        <div class="col-12 col-md-4">
          <input type="email" name="email" class="form-control" autocomplete="off" placeholder="Correo electrónico" required>
        </div>
        <!-- Botón -->        
        <div class="col-12 col-md-3" style="padding-top: 10px;">
          <button id="btn_suscriptor" type="submit" class="btn w-100 fw-bold" style="background-color:#ed8733; border-color:#ed8733; color:black; display:flex; align-items:center; justify-content:center;">
            <span class="btn-text">Suscribirme</span>
            <span class="btn-spinner d-none"></span>
        </button>

        </div>
      </form>
      
    <div id="form-message" class="mt-3 text-center"></div>
      {{-- <p class="form-note text-white mt-2 small">No compartiremos tu correo.</p> --}}
    </div>
  </div>
</section>
    

{{-- <section class="ctaa" id="ctaa-anchor">
  <div class="ctaa-content header-container">
    <div class="ctaa-content-description body2">
      <pre>Suscríbete y recibe nuestras promociones exclusivas</pre>
    </div>
    <div class="ctaa-content-body">
      <form id="newsletter-form" class="newsletter-form">
        <div class="row">
            <div class="col-sm-6">
                <input type="text" name="nombre" placeholder="Tu nombre (opcional)" class="form-input">
            </div>
        </div>
        
        <input type="email" name="email" placeholder="Correo electrónico" class="form-input" required>
        <button type="submit" class="form-button">Suscribirme</button>
        <p class="form-note">No compartiremos tu correo.</p>
      </form>
    </div>
  </div>
</section> --}}

<style>
/* Fondo y contenedor */
.ctaa {
  background: linear-gradient(1deg, #121215, #121215);
  padding: 40px 20px;
  border-radius: 1px;
  /* max-width: 500px;
  margin: 30px auto; */
  text-align: center;
  box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}

/* Título */
.ctaa-content-description pre {
  font-size: 1.4rem;
  color: #fff;
  margin-bottom: 20px;
  font-weight: bold;
  white-space: pre-wrap;
}

/* Formulario */
.newsletter-form {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

/* Inputs */
.form-input {
  padding: 12px 16px;
  border-radius: 8px;
  border: none;
  font-size: 1rem;
  outline: none;
  transition: 0.3s;
}

.form-input:focus {
  box-shadow: 0 0 0 3px rgba(255,255,255,0.5);
}

/* Botón */
.form-button {
  padding: 12px 20px;
  background-color: #ed8733 !important;
  color: #ff7e5f;
  font-weight: bold;
  font-size: 1rem;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  transition: 0.3s;
}

.form-button:hover {
  background-color: #ffe1d3;
  color: #ff4a1c;
}

/* Nota */
.form-note {
  font-size: 0.85rem;
  color: #fff;
  margin-top: -10px;
}
.error {
  font-size: 1rem;
  color: #ff4a1c;
  margin-top: 10px;
}

/* Spinner pequeño al lado del botón */
.btn-spinner {
    display: inline-block;
    width: 1rem;    /* tamaño del spinner */
    height: 1rem;
    border: 2px solid rgba(255, 255, 255, 0.3); /* borde semitransparente */
    border-top-color: #ffffff; /* color de la parte que gira */
    border-radius: 50%;
    animation: spin 0.75s linear infinite;
    vertical-align: middle;
    margin-left: 0.5rem; /* separación del texto */
}

/* Animación giratoria */
@keyframes spin {
    to { transform: rotate(360deg); }
}

</style>



