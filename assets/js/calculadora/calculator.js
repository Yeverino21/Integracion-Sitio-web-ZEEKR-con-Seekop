setTimeout(function() {
  $(document).ready(function () {

    const showCalculator = (event) => {
      const tempSliderValue = event.target;
      const progress = (tempSliderValue.value / tempSliderValue.max) * 100;
      const select = document.getElementById('modeloSelect');
      const option   = select.options[select.selectedIndex];
      const autonomia = parseInt(option.dataset.autonomia, 10);
      const bateria = parseInt(option.dataset.bateria, 10);
      const PreciokWh = parseFloat(option.dataset.preciokwh, 10);
      const ConsumokWh100km =  (bateria/autonomia) * 100;
      const Costopor100km = ConsumokWh100km * PreciokWh;
      const Costoporkm = Costopor100km /100;
      const Costomensual = Costoporkm * (tempSliderValue.value * 30);

      const Costoporkmgasolina = parseFloat(option.dataset.preciogas, 10) / parseFloat(option.dataset.rendimiento, 10);
      const Costomensualgasolina = Costoporkmgasolina * (tempSliderValue.value * 30);
      const AhorromensualEVvsgasolina = Costomensualgasolina - Costomensual;
      
      const Ahorroa5anios = AhorromensualEVvsgasolina * 60;
      const Ahorroanual= AhorromensualEVvsgasolina * 12;

      tempSliderValue.style.background = `linear-gradient(to right, #ed8733 ${progress}%, transparent ${progress}%),repeating-linear-gradient(to left, #ed8733 0, #ed8733 1px, transparent 0, transparent 5px)`;
      txtKMSelected.text(rangeElem.val().toString().replace(/\B(?=(\d{3})+(?!\d))/g, ','));
      let bulletPosition = (tempSliderValue.value /tempSliderValue.max);
      let rangeWidth = parseFloat(tempSliderValue.clientWidth);
      let widthVal = rangeWidth - (rangeWidth * 0.06);
      txtKMSelected.css('left', (bulletPosition * widthVal) - 7 + 'px');
      updateValues(Costoporkmgasolina, Costoporkm, autonomia, Ahorroanual);
    };

    const updateValues = (Costoporkmgasolina, Costoporkm, autonomia, Ahorroanual) => {
      let days,
        perMonth,
        gas,
        electric;
      const costoGas = Costoporkmgasolina;
      const costoElect = Costoporkm;
      const kmMensuales = txtKMSelected.text() * 30;
      days = Math.round( autonomia/txtKMSelected.text());
      perMonth = Math.round(kmMensuales/autonomia);
      gas = Number((kmMensuales * costoGas)).toFixed(2);
      gas =gas.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
      electric = Number((kmMensuales * costoElect)).toFixed(2);
      electric = electric.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
      const formatoMXN = new Intl.NumberFormat('es-MX', {
        style: 'currency',
        currency: 'MXN',
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
      }).format(Ahorroanual);
      $('.days').text(days);
      $('.per-month').text(perMonth);
      $('.gas').text(gas);
      $('.ahorro').text(formatoMXN);
      $('.electric').text(electric);
      txtKMSelected.text(txtKMSelected.text() + ' km');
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
    };

    let rangeElem = $('.range-line'),
      txtKMSelected = $('.calculator-km-selected');

    rangeElem.on('input', (e) => {
      showCalculator(e);
    });

    $( window ).on( "resize", function() {
      rangeElem.trigger('input')
    } );

  });
}, 1000);