var modelName ='';



const ofertas = [
    {
        "modelo": "ZEEKR X",
        "versiones": [
            {
             "version": "Flagship AWD",
             "promocion": {
                 "description": "Descubre nuestras ofertas comerciales y estrena un Zeekr en Zeekr Interlomas.",
                 "imageUrl": "https://www.datocms-assets.com/143653/1728633104-1717726231-1.jpg?auto=format",
                 "oferta": "Bono de $80,000 MXN en pago de contado*. Modelo 2026",
                 "condiciones": "Aplican restricciones. Consulta términos y condiciones en el sitio web de Zeekr Interlomas. \n Promoción válida únicamente del 1 al 30 de Septiembre de 2026.",
                 "descuento": "80000"
             }
            }
        ]
    },
    {
        "modelo": "ZEEKR 001",
        "versiones": [
            {
             "version": "Sport RWD",
             "promocion": {
                 "description": "Descubre nuestras ofertas comerciales y estrena un Zeekr en Zeekr Interlomas.",
                 "imageUrl": "https://www.datocms-assets.com/143653/1728633104-1717726231-1.jpg?auto=format",
                 "oferta": "Bono de $70,000 MXN en pago de contado* Modelo 2026",
                 "condiciones": "Aplican restricciones. Consulta términos y condiciones en el sitio web de Zeekr Interlomas. \n Promoción válida únicamente del 1 al 30 de Septiembre de 2026.",
                 "descuento": "70000"
             }
            },
            {
             "version": "Flagship AWD",
             "promocion": {
                 "description": "Descubre nuestras ofertas comerciales y estrena un Zeekr en Zeekr Interlomas.",
                 "imageUrl": "https://www.datocms-assets.com/143653/1728633104-1717726231-1.jpg?auto=format",
                 "oferta": "Bono de $150,000 MXN en pago de contado*. Modelo 2025",
                 "condiciones": "Aplican restricciones. Consulta términos y condiciones en el sitio web de Zeekr Interlomas. \n Promoción válida únicamente del 1 al 30 de Septiembre de 2026",
                 "descuento": "150000"
             }
            }
        ]
    },
    {
        "modelo": "ZEEKR 7X",
        "versiones": [
            // {
            //  "version": "Flagship",
            //  "promocion": {
            //      "description": "Descubre nuestras ofertas comerciales y estrena un Zeekr en Zeekr Interlomas.",
            //      "imageUrl": "https://www.datocms-assets.com/143653/1728633104-1717726231-1.jpg?auto=format",
            //      "oferta": "Bono de $120,000 MXN en pago de contado*. Modelo 2025",
            //      "condiciones": "Aplican restricciones. Consulta términos y condiciones en el sitio web de Zeekr Interlomas. \n Promoción válida únicamente del 1 al 30 de Junio de 2026",
            //      "descuento": "120000"
            //  }
            // }
        ]
    }
];


const imagesByColor =  [
    {
      "modelo": "ZEEKR 001",
      "versiones": [
        {
          "version": "Sport RWD",
          "colores": {
            // Colores exteriores
            'Phantom Black': {
                // Colores interiores disponibles para este exterior
                'Charcoal Black & Stone Grey': [
                    { "src": "assets/images/configurador/001/sport_rwd/Phantom_Black/1.webp", "selected": false },
                    { "src": "assets/images/configurador/001/sport_rwd/Phantom_Black/2.webp", "selected": false },
                    { "src": "assets/images/configurador/001/sport_rwd/Phantom_Black/3.webp", "selected": false },
                    { "src": "assets/images/configurador/001/sport_rwd/Phantom_Black/4.webp","selected": true },
                    { "src": "assets/images/configurador/001/sport_rwd/Phantom_Black/5.webp", "selected": false }
                ],
                'Midnight Blue & Polar White': [
                    { "src":"assets/images/configurador/001/sport_rwd/Phantom_Black/1.webp", "selected": false },
                    {"src":"assets/images/configurador/001/sport_rwd/Phantom_Black/2.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Phantom_Black/3.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Phantom_Black/6.webp","selected": true},
                    { "src": "assets/images/configurador/001/sport_rwd/Phantom_Black/5.webp", "selected": false }
                ],
                'Grey & Orange': [
                    { "src":"assets/images/configurador/001/sport_rwd/Phantom_Black/1.webp", "selected": false },
                    {"src":"assets/images/configurador/001/sport_rwd/Phantom_Black/2.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Phantom_Black/3.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Phantom_Black/7.webp","selected": true}
                ]
            },
            'Tech Grey': {
                'Charcoal Black & Stone Grey': [
                    {"src":"assets/images/configurador/001/sport_rwd/Tech_Grey/1.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Tech_Grey/2.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Tech_Grey/3.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Tech_Grey/4.webp","selected": true},
                    {"src":"assets/images/configurador/001/sport_rwd/Tech_Grey/5.webp","selected": false},
                ],
                'Midnight Blue & Polar White': [
                    {"src":"assets/images/configurador/001/sport_rwd/Tech_Grey/1.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Tech_Grey/2.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Tech_Grey/3.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Tech_Grey/6.webp","selected": true},
                ],
                'Grey & Orange': [
                    {"src":"assets/images/configurador/001/sport_rwd/Tech_Grey/1.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Tech_Grey/2.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Tech_Grey/3.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Tech_Grey/7.webp","selected": true},
                ]
            },
            'Crystal White': {
                'Charcoal Black & Stone Grey': [
                    {"src":"assets/images/configurador/001/sport_rwd/Crystal_White/1.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Crystal_White/2.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Crystal_White/3.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Crystal_White/4.webp","selected": true},
                    {"src":"assets/images/configurador/001/sport_rwd/Crystal_White/5.webp","selected": false},
                ],                
                'Midnight Blue & Polar White': [
                    {"src":"assets/images/configurador/001/sport_rwd/Crystal_White/1.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Crystal_White/2.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Crystal_White/3.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Crystal_White/6.webp","selected": true},
                ],
                'Grey & Orange': [
                    {"src":"assets/images/configurador/001/sport_rwd/Crystal_White/1.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Crystal_White/2.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Crystal_White/3.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Crystal_White/7.webp","selected": true},
                ]
            },
            'Victory Blue': {
                'Charcoal Black & Stone Grey': [
                    {"src":"assets/images/configurador/001/sport_rwd/Victory_Blue/1.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Victory_Blue/2.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Victory_Blue/3.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Victory_Blue/4.webp","selected": true},
                    {"src":"assets/images/configurador/001/sport_rwd/Victory_Blue/5.webp","selected": false},
                ],
                'Midnight Blue & Polar White': [
                    {"src":"assets/images/configurador/001/sport_rwd/Victory_Blue/1.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Victory_Blue/2.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Victory_Blue/3.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Victory_Blue/6.webp","selected": true},
                ],
                'Grey & Orange': [
                    {"src":"assets/images/configurador/001/sport_rwd/Victory_Blue/1.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Victory_Blue/2.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Victory_Blue/3.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Victory_Blue/7.webp","selected": true},
                ]
            },
            'Shooting Green': {
                'Charcoal Black & Stone Grey': [
                    {"src":"assets/images/configurador/001/sport_rwd/Shooting_Green/1.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Shooting_Green/2.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Shooting_Green/3.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Shooting_Green/4.webp","selected": true},
                    {"src":"assets/images/configurador/001/sport_rwd/Shooting_Green/5.webp","selected": false},
                ],
                'Midnight Blue & Polar White': [
                    {"src":"assets/images/configurador/001/sport_rwd/Shooting_Green/1.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Shooting_Green/2.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Shooting_Green/3.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Shooting_Green/5.webp","selected": true},
                ],
                'Grey & Orange': [
                    {"src":"assets/images/configurador/001/sport_rwd/Shooting_Green/1.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Shooting_Green/2.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Shooting_Green/3.webp","selected": false},
                    {"src":"assets/images/configurador/001/sport_rwd/Shooting_Green/7.webp","selected": true},
                ]
            }            
          }
        },
        {
          "version": "Flagship AWD",
          "colores": {
            // Colores exteriores
            'Phantom Black': {
                // Colores interiores disponibles para este exterior
                'Charcoal Black & Stone Grey': [
                    {"src":"assets/images/configurador/001/flagship_awd/Phantom_Black/1.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Phantom_Black/2.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Phantom_Black/3.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Phantom_Black/4.webp","selected": true},
                    {"src":"assets/images/configurador/001/flagship_awd/Phantom_Black/5.webp","selected": false},
                ],
                'Midnight Blue & Polar White': [
                    {"src":"assets/images/configurador/001/flagship_awd/Phantom_Black/1.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Phantom_Black/2.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Phantom_Black/3.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Phantom_Black/6.webp","selected": true},
                    {"src":"assets/images/configurador/001/flagship_awd/Phantom_Black/5.webp","selected": false},
                ],
                'Grey & Orange': [
                    {"src":"assets/images/configurador/001/flagship_awd/Phantom_Black/1.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Phantom_Black/2.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Phantom_Black/3.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Phantom_Black/7.webp","selected": true},
                    {"src":"assets/images/configurador/001/flagship_awd/Phantom_Black/5.webp","selected": false},
                ]
            },
            'Tech Grey': {
                'Charcoal Black & Stone Grey': [
                    {"src":"assets/images/configurador/001/flagship_awd/Tech_Grey/1.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Tech_Grey/2.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Tech_Grey/3.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Tech_Grey/4.webp","selected": true},
                    {"src":"assets/images/configurador/001/flagship_awd/Tech_Grey/5.webp","selected": false},
                ],
                'Midnight Blue & Polar White': [
                    {"src":"assets/images/configurador/001/flagship_awd/Tech_Grey/1.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Tech_Grey/2.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Tech_Grey/3.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Tech_Grey/6.webp","selected": true},
                    {"src":"assets/images/configurador/001/flagship_awd/Tech_Grey/5.webp","selected": false},
                ],
                'Grey & Orange': [
                    {"src":"assets/images/configurador/001/flagship_awd/Tech_Grey/1.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Tech_Grey/2.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Tech_Grey/3.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Tech_Grey/7.webp","selected": true},
                    {"src":"assets/images/configurador/001/flagship_awd/Tech_Grey/5.webp","selected": false},
                ]
            },
            'Crystal White': {
                'Charcoal Black & Stone Grey': [
                    {"src":"assets/images/configurador/001/flagship_awd/Crystal_White/1.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Crystal_White/2.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Crystal_White/3.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Crystal_White/4.webp","selected": true},
                    {"src":"assets/images/configurador/001/flagship_awd/Crystal_White/5.webp","selected": false},
                ],                
                'Midnight Blue & Polar White': [
                    {"src":"assets/images/configurador/001/flagship_awd/Crystal_White/1.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Crystal_White/2.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Crystal_White/3.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Crystal_White/6.webp","selected": true},
                    {"src":"assets/images/configurador/001/flagship_awd/Crystal_White/5.webp","selected": false},
                ],
                'Grey & Orange': [
                    {"src":"assets/images/configurador/001/flagship_awd/Crystal_White/1.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Crystal_White/2.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Crystal_White/3.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Crystal_White/7.webp","selected": true},
                    {"src":"assets/images/configurador/001/flagship_awd/Crystal_White/5.webp","selected": false},
                ]
            },
            'Victory Blue': {
                'Charcoal Black & Stone Grey': [
                    {"src":"assets/images/configurador/001/flagship_awd/Victory_Blue/1.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Victory_Blue/2.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Victory_Blue/3.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Victory_Blue/4.webp","selected": true},
                    {"src":"assets/images/configurador/001/flagship_awd/Victory_Blue/5.webp","selected": false},
                ],
                'Midnight Blue & Polar White': [
                    {"src":"assets/images/configurador/001/flagship_awd/Victory_Blue/1.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Victory_Blue/2.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Victory_Blue/3.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Victory_Blue/6.webp","selected": true},
                    {"src":"assets/images/configurador/001/flagship_awd/Victory_Blue/5.webp","selected": false},
                ],
                'Grey & Orange': [
                    {"src":"assets/images/configurador/001/flagship_awd/Victory_Blue/1.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Victory_Blue/2.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Victory_Blue/3.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Victory_Blue/7.webp","selected": true},
                    {"src":"assets/images/configurador/001/flagship_awd/Victory_Blue/5.webp","selected": false},
                ]
            },              
            'Yuguang Orange': {
                'Charcoal Black & Stone Grey': [
                    {"src":"assets/images/configurador/001/flagship_awd/Yuguang_Orange/1.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Yuguang_Orange/2.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Yuguang_Orange/3.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Yuguang_Orange/4.webp","selected": true},
                    {"src":"assets/images/configurador/001/flagship_awd/Yuguang_Orange/5.webp","selected": false},
                ],
                'Midnight Blue & Polar White': [
                    {"src":"assets/images/configurador/001/flagship_awd/Yuguang_Orange/1.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Yuguang_Orange/2.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Yuguang_Orange/3.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Yuguang_Orange/6.webp","selected": true},
                    {"src":"assets/images/configurador/001/flagship_awd/Yuguang_Orange/5.webp","selected": false},
                ],
                'Grey & Orange': [
                    {"src":"assets/images/configurador/001/flagship_awd/Victory_Blue/1.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Victory_Blue/2.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Victory_Blue/3.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Victory_Blue/7.webp","selected": true},
                    {"src":"assets/images/configurador/001/flagship_awd/Victory_Blue/5.webp","selected": false},
                ]
            },
            'Shooting Green': {
                'Charcoal Black & Stone Grey': [
                    {"src":"assets/images/configurador/001/flagship_awd/Shooting_Green/1.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Shooting_Green/2.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Shooting_Green/3.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Shooting_Green/4.webp","selected": true},
                    {"src":"assets/images/configurador/001/flagship_awd/Shooting_Green/5.webp","selected": false},
                ],
                'Midnight Blue & Polar White': [
                    {"src":"assets/images/configurador/001/flagship_awd/Shooting_Green/1.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Shooting_Green/2.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Shooting_Green/3.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Shooting_Green/6.webp","selected": true},
                    {"src":"assets/images/configurador/001/flagship_awd/Shooting_Green/5.webp","selected": false},
                ],
                'Grey & Orange': [
                    {"src":"assets/images/configurador/001/flagship_awd/Shooting_Green/1.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Shooting_Green/2.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Shooting_Green/3.webp","selected": false},
                    {"src":"assets/images/configurador/001/flagship_awd/Shooting_Green/7.webp","selected": true},
                    {"src":"assets/images/configurador/001/flagship_awd/Shooting_Green/5.webp","selected": false},
                ]
            }
          }
        }
      ]
    },
    {
      "modelo": "ZEEKR X",
      "versiones": [
        {
          "version": "Premium RWD",
          "colores": {
            // Colores exteriores
            'Mist Grey': {
                // Colores interiores disponibles para este exterior
                'Charcoal Black & Stone Grey': [
                    {"src":"assets/images/configurador/x/premium_rwd/Mist_Grey/1.webp","selected": false},
                    {"src":"assets/images/configurador/x/premium_rwd/Mist_Grey/2.webp","selected": false},
                    {"src":"assets/images/configurador/x/premium_rwd/Mist_Grey/3.webp","selected": false},
                    {"src":"assets/images/configurador/x/premium_rwd/Mist_Grey/4.jpg","selected": true},
                    {"src":"assets/images/configurador/x/premium_rwd/Mist_Grey/5.webp","selected": false},
                ],
                'Midnight Blue & Polar White': [
                    {"src":"assets/images/configurador/x/premium_rwd/Mist_Grey/1.webp","selected": false},
                    {"src":"assets/images/configurador/x/premium_rwd/Mist_Grey/2.webp","selected": false},
                    {"src":"assets/images/configurador/x/premium_rwd/Mist_Grey/3.webp","selected": false},
                    {"src":"assets/images/configurador/x/premium_rwd/Mist_Grey/6.webp","selected": true},
                    {"src":"assets/images/configurador/x/premium_rwd/Mist_Grey/7.webp","selected": false},
                ]
            },
            'Crystal White': {
                'Charcoal Black & Stone Grey': [
                    {"src":"assets/images/configurador/x/premium_rwd/Crystal_White/1.webp","selected": false},
                    {"src":"assets/images/configurador/x/premium_rwd/Crystal_White/2.webp","selected": false},
                    {"src":"assets/images/configurador/x/premium_rwd/Crystal_White/3.webp","selected": false},
                    {"src":"assets/images/configurador/x/premium_rwd/Crystal_White/4.jpg","selected": true},
                    {"src":"assets/images/configurador/x/premium_rwd/Crystal_White/5.webp","selected": false},
                ],
                'Midnight Blue & Polar White': [
                    {"src":"assets/images/configurador/x/premium_rwd/Crystal_White/1.webp","selected": false},
                    {"src":"assets/images/configurador/x/premium_rwd/Crystal_White/2.webp","selected": false},
                    {"src":"assets/images/configurador/x/premium_rwd/Crystal_White/3.webp","selected": false},
                    {"src":"assets/images/configurador/x/premium_rwd/Crystal_White/5.webp","selected": true},
                    {"src":"assets/images/configurador/x/premium_rwd/Crystal_White/6.webp","selected": false},
                ]
            },
            'Palace Beige': {
                'Charcoal Black & Stone Grey': [
                    {"src":"assets/images/configurador/x/premium_rwd/Palace_Beige/1.webp","selected": false},
                    {"src":"assets/images/configurador/x/premium_rwd/Palace_Beige/2.webp","selected": false},
                    {"src":"assets/images/configurador/x/premium_rwd/Palace_Beige/3.webp","selected": false},
                    {"src":"assets/images/configurador/x/premium_rwd/Palace_Beige/4.jpg","selected": true},
                    {"src":"assets/images/configurador/x/premium_rwd/Palace_Beige/5.webp","selected": false},
                ],                
                'Midnight Blue & Polar White': [
                    {"src":"assets/images/configurador/x/premium_rwd/Palace_Beige/1.webp","selected": false},
                    {"src":"assets/images/configurador/x/premium_rwd/Palace_Beige/2.webp","selected": false},
                    {"src":"assets/images/configurador/x/premium_rwd/Palace_Beige/3.webp","selected": false},
                    {"src":"assets/images/configurador/x/premium_rwd/Palace_Beige/6.webp","selected": true},
                    {"src":"assets/images/configurador/x/premium_rwd/Palace_Beige/7.webp","selected": false},
                ]
            },
            'Pine Green': {
                'Charcoal Black & Stone Grey': [
                    {"src":"assets/images/configurador/x/premium_rwd/Pine_Green/1.webp","selected": false},
                    {"src":"assets/images/configurador/x/premium_rwd/Pine_Green/2.webp","selected": false},
                    {"src":"assets/images/configurador/x/premium_rwd/Pine_Green/3.webp","selected": false},
                    {"src":"assets/images/configurador/x/premium_rwd/Pine_Green/4.jpg","selected": true},
                    {"src":"assets/images/configurador/x/premium_rwd/Pine_Green/5.webp","selected": false},
                ],
                'Midnight Blue & Polar White': [
                    {"src":"assets/images/configurador/x/premium_rwd/Pine_Green/1.webp","selected": false},
                    {"src":"assets/images/configurador/x/premium_rwd/Pine_Green/2.webp","selected": false},
                    {"src":"assets/images/configurador/x/premium_rwd/Pine_Green/3.webp","selected": false},
                    {"src":"assets/images/configurador/x/premium_rwd/Pine_Green/6.webp","selected": true},
                    {"src":"assets/images/configurador/x/premium_rwd/Pine_Green/7.webp","selected": false},
                ]
            }        
          }
        },
        {
          "version": "Flagship AWD",
          "colores": {
            // Colores exteriores
            'Mist Grey': {
                // Colores interiores disponibles para este exterior
                'Charcoal Black & Stone Grey': [
                    {"src":"assets/images/configurador/x/flagship_awd/Mist_Grey/1.webp","selected": false},
                    {"src":"assets/images/configurador/x/flagship_awd/Mist_Grey/2.webp","selected": false},
                    {"src":"assets/images/configurador/x/flagship_awd/Mist_Grey/3.webp","selected": false},
                    {"src":"assets/images/configurador/x/flagship_awd/Mist_Grey/4.jpg","selected": true},
                    {"src":"assets/images/configurador/x/flagship_awd/Mist_Grey/5.webp","selected": false},
                ],
                'Midnight Blue & Polar White': [
                    {"src":"assets/images/configurador/x/flagship_awd/Mist_Grey/1.webp","selected": false},
                    {"src":"assets/images/configurador/x/flagship_awd/Mist_Grey/2.webp","selected": false},
                    {"src":"assets/images/configurador/x/flagship_awd/Mist_Grey/3.webp","selected": false},
                    {"src":"assets/images/configurador/x/flagship_awd/Mist_Grey/6.webp","selected": true},
                    {"src":"assets/images/configurador/x/flagship_awd/Mist_Grey/7.webp","selected": false},
                ]
            },
            'Crystal White': {
                'Charcoal Black & Stone Grey': [
                    {"src":"assets/images/configurador/x/flagship_awd/Crystal_White/1.webp","selected": false},
                    {"src":"assets/images/configurador/x/flagship_awd/Crystal_White/2.webp","selected": false},
                    {"src":"assets/images/configurador/x/flagship_awd/Crystal_White/3.webp","selected": false},
                    {"src":"assets/images/configurador/x/flagship_awd/Crystal_White/4.jpg","selected": true},
                    {"src":"assets/images/configurador/x/flagship_awd/Crystal_White/5.webp","selected": false},
                ],
                'Midnight Blue & Polar White': [
                    {"src":"assets/images/configurador/x/flagship_awd/Crystal_White/1.webp","selected": false},
                    {"src":"assets/images/configurador/x/flagship_awd/Crystal_White/2.webp","selected": false},
                    {"src":"assets/images/configurador/x/flagship_awd/Crystal_White/3.webp","selected": false},
                    {"src":"assets/images/configurador/x/flagship_awd/Crystal_White/6.webp","selected": true},
                    {"src":"assets/images/configurador/x/flagship_awd/Crystal_White/7.webp","selected": false},
                ]
            },
            'Palace Beige': {
                'Charcoal Black & Stone Grey': [
                    {"src":"assets/images/configurador/x/flagship_awd/Palace_Beige/1.webp","selected": false},
                    {"src":"assets/images/configurador/x/flagship_awd/Palace_Beige/2.webp","selected": false},
                    {"src":"assets/images/configurador/x/flagship_awd/Palace_Beige/3.webp","selected": false},
                    {"src":"assets/images/configurador/x/flagship_awd/Palace_Beige/4.jpg","selected": true},
                    {"src":"assets/images/configurador/x/flagship_awd/Palace_Beige/5.webp","selected": false},
                ],                
                'Midnight Blue & Polar White': [
                    {"src":"assets/images/configurador/x/flagship_awd/Palace_Beige/1.webp","selected": false},
                    {"src":"assets/images/configurador/x/flagship_awd/Palace_Beige/2.webp","selected": false},
                    {"src":"assets/images/configurador/x/flagship_awd/Palace_Beige/3.webp","selected": false},
                    {"src":"assets/images/configurador/x/flagship_awd/Palace_Beige/6.webp","selected": true},
                    {"src":"assets/images/configurador/x/flagship_awd/Palace_Beige/7.webp","selected": false},
                ]
            },
            'Pine Green': {
                'Charcoal Black & Stone Grey': [
                    {"src":"assets/images/configurador/x/flagship_awd/Pine_Green/1.webp","selected": false},
                    {"src":"assets/images/configurador/x/flagship_awd/Pine_Green/2.webp","selected": false},
                    {"src":"assets/images/configurador/x/flagship_awd/Pine_Green/3.webp","selected": false},
                    {"src":"assets/images/configurador/x/flagship_awd/Pine_Green/4.jpg","selected": true},
                    {"src":"assets/images/configurador/x/flagship_awd/Pine_Green/5.webp","selected": false},
                ],
                'Midnight Blue & Polar White': [
                    {"src":"assets/images/configurador/x/flagship_awd/Pine_Green/1.webp","selected": false},
                    {"src":"assets/images/configurador/x/flagship_awd/Pine_Green/2.webp","selected": false},
                    {"src":"assets/images/configurador/x/flagship_awd/Pine_Green/3.webp","selected": false},
                    {"src":"assets/images/configurador/x/flagship_awd/Pine_Green/6.webp","selected": true},
                    {"src":"assets/images/configurador/x/flagship_awd/Pine_Green/7.webp","selected": false},
                ]
            },
            'Onyx Black': {
                'Charcoal Black & Stone Grey': [
                    {"src":"assets/images/configurador/x/flagship_awd/Onyx_Black/1.webp","selected": false},
                    {"src":"assets/images/configurador/x/flagship_awd/Onyx_Black/2.webp","selected": false},
                    {"src":"assets/images/configurador/x/flagship_awd/Onyx_Black/3.webp","selected": false},
                    {"src":"assets/images/configurador/x/flagship_awd/Onyx_Black/4.jpg","selected": true},
                    {"src":"assets/images/configurador/x/flagship_awd/Onyx_Black/5.webp","selected": false},
                ],
                'Midnight Blue & Polar White': [
                    {"src":"assets/images/configurador/x/flagship_awd/Onyx_Black/1.webp","selected": false},
                    {"src":"assets/images/configurador/x/flagship_awd/Onyx_Black/2.webp","selected": false},
                    {"src":"assets/images/configurador/x/flagship_awd/Onyx_Black/3.webp","selected": false},
                    {"src":"assets/images/configurador/x/flagship_awd/Onyx_Black/6.webp","selected": true},
                    {"src":"assets/images/configurador/x/flagship_awd/Onyx_Black/7.webp","selected": false},
                ]
            }
          }
        }
      ]
    },
    {
        "modelo": "ZEEKR 7X",
        "versiones": [
            // {
            //     "version": "AWD Flagship",
            //     "colores": {
            //         'Onyx Black':{
            //             'Black PU': [
            //                 {"src":"assets/images/configurador/7x/awd_flagship/Onyx_Black/1.webp","selected": false},
            //                 {"src":"assets/images/configurador/7x/awd_flagship/Onyx_Black/2.webp","selected": false},
            //                 {"src":"assets/images/configurador/7x/awd_flagship/Onyx_Black/3.webp","selected": true},
            //             ],
            //             'Black & Grey PU': [
            //                 {"src":"assets/images/configurador/7x/awd_flagship/Onyx_Black/1.webp","selected": false},
            //                 {"src":"assets/images/configurador/7x/awd_flagship/Onyx_Black/2.webp","selected": false},
            //                 {"src":"assets/images/configurador/7x/awd_flagship/Onyx_Black/4.webp","selected": true},
            //             ],
            //         },
            //         'Forest Green':{
            //             'Black PU': [
            //                 {"src":"assets/images/configurador/7x/awd_flagship/Forest_Green/1.webp","selected": false},
            //                 {"src":"assets/images/configurador/7x/awd_flagship/Forest_Green/2.webp","selected": false},
            //                 {"src":"assets/images/configurador/7x/awd_flagship/Forest_Green/3.webp","selected": true},
            //             ],
            //             'Black & Grey PU': [
            //                 {"src":"assets/images/configurador/7x/awd_flagship/Forest_Green/1.webp","selected": false},
            //                 {"src":"assets/images/configurador/7x/awd_flagship/Forest_Green/2.webp","selected": false},
            //                 {"src":"assets/images/configurador/7x/awd_flagship/Forest_Green/4.webp","selected": true},
            //             ]
            //         },
            //         'Tech Grey':{
            //             'Black PU': [
            //                 {"src":"assets/images/configurador/7x/awd_flagship/Tech_Grey/1.webp","selected": false},
            //                 {"src":"assets/images/configurador/7x/awd_flagship/Tech_Grey/2.webp","selected": false},
            //                 {"src":"assets/images/configurador/7x/awd_flagship/Tech_Grey/3.webp","selected": true},
            //             ],
            //             'Black & Grey PU': [
            //                 {"src":"assets/images/configurador/7x/awd_flagship/Tech_Grey/1.webp","selected": false},
            //                 {"src":"assets/images/configurador/7x/awd_flagship/Tech_Grey/2.webp","selected": false},
            //                 {"src":"assets/images/configurador/7x/awd_flagship/Tech_Grey/4.webp","selected": true},
            //             ]
            //         },
            //         'Crystal White':{
            //             'Black PU': [
            //                 {"src":"assets/images/configurador/7x/awd_flagship/Crystal_White/1.webp","selected": false},
            //                 {"src":"assets/images/configurador/7x/awd_flagship/Crystal_White/2.webp","selected": true},
            //             ],
            //             'Black & Grey PU': [
            //                 {"src":"assets/images/configurador/7x/awd_flagship/Crystal_White/1.webp","selected": false},
            //                 {"src":"assets/images/configurador/7x/awd_flagship/Crystal_White/3.webp","selected": true},
            //             ]
            //         },
            //         'Brook Blue/ Silver Roof':{
            //             'Black PU': [
            //                 {"src":"assets/images/configurador/7x/awd_flagship/Brook_Blue_Silver_Roof/1.webp","selected": false},
            //                 {"src":"assets/images/configurador/7x/awd_flagship/Brook_Blue_Silver_Roof/2.webp","selected": false},
            //                 {"src":"assets/images/configurador/7x/awd_flagship/Brook_Blue_Silver_Roof/3.webp","selected": true},
            //             ],
            //             'Black & Grey PU': [
            //                 {"src":"assets/images/configurador/7x/awd_flagship/Brook_Blue_Silver_Roof/1.webp","selected": false},
            //                 {"src":"assets/images/configurador/7x/awd_flagship/Brook_Blue_Silver_Roof/2.webp","selected": false},
            //                 {"src":"assets/images/configurador/7x/awd_flagship/Brook_Blue_Silver_Roof/4.webp","selected": true},
            //             ]
            //         }
            //     }
            // },
            {
                "version": "Sport RWD",
                "colores": {
                    'Onyx Black':{
                        'Black PU': [
                            {"src":"assets/images/configurador/7x/rdw_premium/Onyx_Black/1.webp","selected": false},
                            {"src":"assets/images/configurador/7x/rdw_premium/Onyx_Black/2.webp","selected": false},
                            {"src":"assets/images/configurador/7x/rdw_premium/Onyx_Black/3.webp","selected": false},
                            {"src":"assets/images/configurador/7x/rdw_premium/Onyx_Black/4.webp","selected": true},
                        ],
                        'Black & Grey PU': [
                            {"src":"assets/images/configurador/7x/rdw_premium/Onyx_Black/1.webp","selected": false},
                            {"src":"assets/images/configurador/7x/rdw_premium/Onyx_Black/2.webp","selected": false},
                            {"src":"assets/images/configurador/7x/rdw_premium/Onyx_Black/3.webp","selected": false},
                            {"src":"assets/images/configurador/7x/rdw_premium/Onyx_Black/5.webp","selected": true},
                        ],
                    },
                    'Forest Green':{
                        'Black PU': [
                            {"src":"assets/images/configurador/7x/rdw_premium/Forest_Green/1.webp","selected": false},
                            {"src":"assets/images/configurador/7x/rdw_premium/Forest_Green/2.webp","selected": false},
                            {"src":"assets/images/configurador/7x/rdw_premium/Forest_Green/3.webp","selected": false},
                            {"src":"assets/images/configurador/7x/rdw_premium/Forest_Green/4.webp","selected": true},
                        ],
                        'Black & Grey PU': [
                            {"src":"assets/images/configurador/7x/rdw_premium/Forest_Green/1.webp","selected": false},
                            {"src":"assets/images/configurador/7x/rdw_premium/Forest_Green/2.webp","selected": false},
                            {"src":"assets/images/configurador/7x/rdw_premium/Forest_Green/3.webp","selected": false},
                            {"src":"assets/images/configurador/7x/rdw_premium/Forest_Green/5.webp","selected": true},
                        ]
                    },
                    'Tech Grey':{
                        'Black PU': [
                            {"src":"assets/images/configurador/7x/rdw_premium/Tech_Grey/1.webp","selected": false},
                            {"src":"assets/images/configurador/7x/rdw_premium/Tech_Grey/2.webp","selected": false},
                            {"src":"assets/images/configurador/7x/rdw_premium/Tech_Grey/3.webp","selected": false},
                            {"src":"assets/images/configurador/7x/rdw_premium/Tech_Grey/4.webp","selected": true},
                        ],
                        'Black & Grey PU': [
                            {"src":"assets/images/configurador/7x/rdw_premium/Tech_Grey/1.webp","selected": false},
                            {"src":"assets/images/configurador/7x/rdw_premium/Tech_Grey/2.webp","selected": false},
                            {"src":"assets/images/configurador/7x/rdw_premium/Tech_Grey/3.webp","selected": false},
                            {"src":"assets/images/configurador/7x/rdw_premium/Tech_Grey/5.webp","selected": true},
                        ]
                    },
                    'Crystal White':{
                        'Black PU': [
                            {"src":"assets/images/configurador/7x/rdw_premium/Crystal_White/1.webp","selected": false},
                            {"src":"assets/images/configurador/7x/rdw_premium/Crystal_White/2.webp","selected": false},
                            {"src":"assets/images/configurador/7x/rdw_premium/Crystal_White/3.webp","selected": false},
                            {"src":"assets/images/configurador/7x/rdw_premium/Crystal_White/4.webp","selected": true},
                        ],
                        'Black & Grey PU': [
                            {"src":"assets/images/configurador/7x/rdw_premium/Crystal_White/1.webp","selected": false},
                            {"src":"assets/images/configurador/7x/rdw_premium/Crystal_White/2.webp","selected": false},
                            {"src":"assets/images/configurador/7x/rdw_premium/Crystal_White/3.webp","selected": false},
                            {"src":"assets/images/configurador/7x/rdw_premium/Crystal_White/5.webp","selected": true},
                        ]
                    }
                }
            },
            {
                "version": "Flagship AWD",
                "colores": {
                    'Onyx Black':{
                        'Black PU': [
                            {"src":"assets/images/configurador/7x/awd_flagship/Onyx_Black/1.webp","selected": false},
                            {"src":"assets/images/configurador/7x/awd_flagship/Onyx_Black/2.webp","selected": false},
                            {"src":"assets/images/configurador/7x/awd_flagship/Onyx_Black/3.webp","selected": true},
                        ],
                        'Black & Grey PU': [
                            {"src":"assets/images/configurador/7x/awd_flagship/Onyx_Black/1.webp","selected": false},
                            {"src":"assets/images/configurador/7x/awd_flagship/Onyx_Black/2.webp","selected": false},
                            {"src":"assets/images/configurador/7x/awd_flagship/Onyx_Black/4.webp","selected": true},
                        ],
                    },
                    'Forest Green':{
                        'Black PU': [
                            {"src":"assets/images/configurador/7x/awd_flagship/Forest_Green/1.webp","selected": false},
                            {"src":"assets/images/configurador/7x/awd_flagship/Forest_Green/2.webp","selected": false},
                            {"src":"assets/images/configurador/7x/awd_flagship/Forest_Green/3.webp","selected": true},
                        ],
                        'Black & Grey PU': [
                            {"src":"assets/images/configurador/7x/awd_flagship/Forest_Green/1.webp","selected": false},
                            {"src":"assets/images/configurador/7x/awd_flagship/Forest_Green/2.webp","selected": false},
                            {"src":"assets/images/configurador/7x/awd_flagship/Forest_Green/4.webp","selected": true},
                        ]
                    },
                    'Tech Grey':{
                        'Black PU': [
                            {"src":"assets/images/configurador/7x/awd_flagship/Tech_Grey/1.webp","selected": false},
                            {"src":"assets/images/configurador/7x/awd_flagship/Tech_Grey/2.webp","selected": false},
                            {"src":"assets/images/configurador/7x/awd_flagship/Tech_Grey/3.webp","selected": true},
                        ],
                        'Black & Grey PU': [
                            {"src":"assets/images/configurador/7x/awd_flagship/Tech_Grey/1.webp","selected": false},
                            {"src":"assets/images/configurador/7x/awd_flagship/Tech_Grey/2.webp","selected": false},
                            {"src":"assets/images/configurador/7x/awd_flagship/Tech_Grey/4.webp","selected": true},
                        ]
                    },
                    'Crystal White':{
                        'Black PU': [
                            {"src":"assets/images/configurador/7x/awd_flagship/Crystal_White/1.webp","selected": false},
                            {"src":"assets/images/configurador/7x/awd_flagship/Crystal_White/2.webp","selected": true},
                        ],
                        'Black & Grey PU': [
                            {"src":"assets/images/configurador/7x/awd_flagship/Crystal_White/1.webp","selected": false},
                            {"src":"assets/images/configurador/7x/awd_flagship/Crystal_White/3.webp","selected": true},
                        ]
                    },
                    'Brook Blue/ Silver Roof':{
                        'Black PU': [
                            {"src":"assets/images/configurador/7x/awd_flagship/Brook_Blue_Silver_Roof/1.webp","selected": false},
                            {"src":"assets/images/configurador/7x/awd_flagship/Brook_Blue_Silver_Roof/2.webp","selected": false},
                            {"src":"assets/images/configurador/7x/awd_flagship/Brook_Blue_Silver_Roof/3.webp","selected": true},
                        ],
                        'Black & Grey PU': [
                            {"src":"assets/images/configurador/7x/awd_flagship/Brook_Blue_Silver_Roof/1.webp","selected": false},
                            {"src":"assets/images/configurador/7x/awd_flagship/Brook_Blue_Silver_Roof/2.webp","selected": false},
                            {"src":"assets/images/configurador/7x/awd_flagship/Brook_Blue_Silver_Roof/4.webp","selected": true},
                        ]
                    }
                }
            }
        ]
    }
];  



var modelsColors = [
    {
        "modelo": "ZEEKR 001",
        "versiones": [
            {
                "version": "Sport RWD",
                "colores": [
                    { value: 'Phantom Black', image: 'assets/images/configurador/colores/exterior/Phantom_Black.webp' },
                    { value: 'Tech Grey', image: 'assets/images/configurador/colores/exterior/Tech_Grey.webp' },
                    { value: 'Crystal White', image: 'assets/images/configurador/colores/exterior/Crystal_White.webp' },
                    { value: 'Victory Blue', image: 'assets/images/configurador/colores/exterior/Victory_Blue.webp' },
                    { value: 'Shooting Green', image: 'assets/images/configurador/colores/exterior/Shooting_Green.webp' },
                ]
            },
            {
                "version": "Flagship AWD",
                "colores": [
                    { value: 'Phantom Black', image: 'assets/images/configurador/colores/exterior/Phantom_Black.webp' },
                    { value: 'Tech Grey', image: 'assets/images/configurador/colores/exterior/Tech_Grey.webp' },
                    { value: 'Crystal White', image: 'assets/images/configurador/colores/exterior/Crystal_White.webp' },
                    { value: 'Victory Blue', image: 'assets/images/configurador/colores/exterior/Victory_Blue.webp' },
                    { value: 'Yuguang Orange', image: 'assets/images/configurador/colores/exterior/Yuguang_Orange.webp' },
                    { value: 'Shooting Green', image: 'assets/images/configurador/colores/exterior/Shooting_Green.webp' },
                ]
            }
        ]
    },
    {
        "modelo": "ZEEKR X",
        "versiones": [
            {
                "version": "Premium RWD",
                "colores": [
                    { value: 'Mist Grey', image: 'assets/images/configurador/colores/exterior/Mist_Grey.webp' },
                    { value: 'Crystal White', image: 'assets/images/configurador/colores/exterior/Crystal_White.webp' },
                    { value: 'Palace Beige', image: 'assets/images/configurador/colores/exterior/Palace_Beige.webp' },
                    { value: 'Pine Green', image: 'assets/images/configurador/colores/exterior/Pine_Green.webp' },
                ]
            },
            {
                "version": "Flagship AWD",
                "colores": [
                    { value: 'Mist Grey', image: 'assets/images/configurador/colores/exterior/Mist_Grey.webp' },
                    { value: 'Crystal White', image: 'assets/images/configurador/colores/exterior/Crystal_White.webp' },
                    { value: 'Palace Beige', image: 'assets/images/configurador/colores/exterior/Palace_Beige.webp' },
                    { value: 'Pine Green', image: 'assets/images/configurador/colores/exterior/Pine_Green.webp' },
                    { value: 'Onyx Black', image: 'assets/images/configurador/colores/exterior/Onyx_Black.webp' },
                ]
            }
        ]
    },
    {
        "modelo": "ZEEKR 7X",
        "versiones": [
            // {
            //     "version": "AWD Flagship",
            //     "colores": [
            //         { value: 'Onyx Black', image: 'assets/images/configurador/colores/exterior/7x_Onyx_Black.webp' },
            //         { value: 'Forest Green', image: 'assets/images/configurador/colores/exterior/7x_Forest_Green.webp' },
            //         { value: 'Tech Grey', image: 'assets/images/configurador/colores/exterior/7x_Tech_Grey.webp' },
            //         { value: 'Crystal White', image: 'assets/images/configurador/colores/exterior/7x_Crystal_White.webp' },
            //         { value: 'Brook Blue/ Silver Roof', image: 'assets/images/configurador/colores/exterior/7x_Brook_Blue_Silver_Roof.webp' },
            //     ]
            // },
            {
                "version": "Sport RWD",
                "colores": [
                    { value: 'Onyx Black', image: 'assets/images/configurador/colores/exterior/7x_Onyx_Black.webp' },
                    { value: 'Forest Green', image: 'assets/images/configurador/colores/exterior/7x_Forest_Green.webp' },
                    { value: 'Tech Grey', image: 'assets/images/configurador/colores/exterior/7x_Tech_Grey.webp' },
                    { value: 'Crystal White', image: 'assets/images/configurador/colores/exterior/7x_Crystal_White.webp' },
                ]
            },
            {
                "version": "Flagship AWD",
                "colores": [
                    { value: 'Onyx Black', image: 'assets/images/configurador/colores/exterior/7x_Onyx_Black.webp' },
                    { value: 'Forest Green', image: 'assets/images/configurador/colores/exterior/7x_Forest_Green.webp' },
                    { value: 'Tech Grey', image: 'assets/images/configurador/colores/exterior/7x_Tech_Grey.webp' },
                    { value: 'Crystal White', image: 'assets/images/configurador/colores/exterior/7x_Crystal_White.webp' },
                    { value: 'Brook Blue/ Silver Roof', image: 'assets/images/configurador/colores/exterior/7x_Brook_Blue_Silver_Roof.webp' },
                ]
            },
        ]
    }
];


const modelsInfo = [
    {
        "modelo": "ZEEKR 001",
        "versiones": [
            {
                "version": "Sport RWD",
                "rines": [
                    { 
                        titulo: "Rines de aluminio",
                        description: "21\" Arc Phantom Alloy",
                        imageUrl: "assets/images/configurador/001/sport_rwd/accesorios/rines.png"
                    }
                ]
            },
            {
                "version": "Flagship AWD",
                "rines": [
                    {
                        titulo: "Rines de aluminio",
                        description: "Rin de aleación forjada de 22\" con calipers blancos",
                        imageUrl: "assets/images/configurador/001/flagship_awd/accesorios/rines.png"
                    }
                ]
            }
        ]
    },
    {
        "modelo": "ZEEKR X",
        "versiones": [
            {
                "version": "Premium RWD",
                "rines": [
                    { 
                        titulo: "Rines de aluminio",
                        description: "Brillance",
                        imageUrl: "assets/images/configurador/x/premium_rwd/accesorios/rines.png"
                    }
                ]
            },
            {
                "version": "Flagship AWD",
                "rines": [
                    { 
                        titulo: "Rines de 20\"",
                        description: "20\" Multi Spoke Forged Alloy with four piston calipers",
                        imageUrl: "assets/images/configurador/x/flagship_awd/accesorios/rines.png"
                    }
                ]
            }
        ]
    },
    {
        "modelo": "ZEEKR 7X",
        "versiones": [
            // {
            //     "version": "AWD Flagship",
            //     "rines": [
            //         {
            //             titulo: "Rines de aluminio",
            //             description: "Rin Forjado de 21\"",
            //             imageUrl: "assets/images/configurador/7x/awd_flagship/accesorios/rines.webp"
            //         }
            //     ]
            // },
            {
                "version": "Sport RWD",
                "rines": [
                    {
                        titulo: "Rines de aluminio",
                        description: "Rin Forjado de 20\"",
                        imageUrl: "assets/images/configurador/7x/rdw_premium/accesorios/rines.png"
                    }
                ]
            },
            {
                "version": "Flagship AWD",
                "rines": [
                    {
                        titulo: "Rines de aluminio",
                        description: "Rin Forjado de 21\"",
                        imageUrl: "assets/images/configurador/7x/awd_flagship/accesorios/rines.webp"
                    }
                ]
            }
        ]
    }
]


const colorInfo = [
    {
        "modelo": "ZEEKR 001",
        "versiones": [
            {
                "version": "Sport RWD",
                "Phantom Black": {
                    description: "Body Colour",
                    imageUrl: "assets/images/configurador/001/flagship_awd/accesorios/Body_Colour.png"
                },
                'Tech Grey':  {
                    description: "Contrasting Black Piano",
                    imageUrl: "assets/images/configurador/001/flagship_awd/accesorios/Contrasting_Black_Piano.png"
                },
                'Crystal White':  {
                    description: "Contrasting Black Piano",
                    imageUrl: "assets/images/configurador/001/flagship_awd/accesorios/Contrasting_Black_Piano.png"
                },
                'Electric Blue':  {
                    description: "Contrasting Black Piano",
                    imageUrl: "assets/images/configurador/001/flagship_awd/accesorios/Contrasting_Black_Piano.png"
                },
                'Extreme Blue':  {
                    description: "Contrasting Black Piano",
                    imageUrl: "assets/images/configurador/001/flagship_awd/accesorios/Contrasting_Black_Piano.png"
                }
            },
            {
                "version": "Flagship AWD",
                "Phantom Black": {
                    description: "Body Colour",
                    imageUrl: "assets/images/configurador/001/flagship_awd/accesorios/Body_Colour.png"
                },
                'Tech Grey':  {
                    description: "Contrasting Black Piano",
                    imageUrl: "assets/images/configurador/001/flagship_awd/accesorios/Contrasting_Black_Piano.png"
                },
                'Crystal White':  {
                    description: "Contrasting Black Piano",
                    imageUrl: "assets/images/configurador/001/flagship_awd/accesorios/Contrasting_Black_Piano.png"
                },
                'Victory Blue':  {
                    description: "Contrasting Black Piano",
                    imageUrl: "assets/images/configurador/001/flagship_awd/accesorios/Contrasting_Black_Piano.png"
                },
                'Yuguang Orange':  {
                    description: "Contrasting Black Piano",
                    imageUrl: "assets/images/configurador/001/flagship_awd/accesorios/Contrasting_Black_Piano.png"
                },
                'Shooting Green':  {
                    description: "Contrasting Black Piano",
                    imageUrl: "assets/images/configurador/001/flagship_awd/accesorios/Contrasting_Black_Piano.png"
                }
            }
        ]        
    }
]


const interiorColors = [
    {
        "modelo": "ZEEKR 001",
        "colores": [
            {
                "color": "Charcoal Black & Stone Grey",
                "imageUrl": "assets/images/configurador/colores/interior/Charcoal_Black__Stone_Grey.png"
            },
            {
                "color": "Midnight Blue & Polar White",
                "imageUrl": "assets/images/configurador/colores/interior/Midnight_Blue__Polar_White.png"
            },
            {
                "color": "Grey & Orange",
                "imageUrl": "assets/images/configurador/colores/interior/Grey_Orange.png"
            }
        ]
    },
    {
        "modelo": "ZEEKR X",
        "colores": [
            {
                "color": "Charcoal Black & Stone Grey",
                "imageUrl": "assets/images/configurador/colores/interior/Charcoal_Black_Stone_Grey.png"
            },
            {
                "color": "Midnight Blue & Polar White",
                "imageUrl": "assets/images/configurador/colores/interior/Midnight_Blue_Polar_White.png"
            }
        ]
    },
    {
        "modelo": "ZEEKR 7X",
        "colores": [
            {
                "color": "Black PU",
                "imageUrl": "assets/images/configurador/colores/interior/7x_Black_PU.webp"
            },
            {
                "color": "Black & Grey PU",
                "imageUrl": "assets/images/configurador/colores/interior/7x_Black_Grey_PU.webp"
            }
        ]
    }
];

 
    
    function accederAImagenesPorColor(modeloBuscado, versionBuscada, colorBuscado) {
        // Iteramos sobre los modelos
        for (let i = 0; i < imagesByColor.length; i++) {
            const modelo = imagesByColor[i];
            if (modelo.modelo === modeloBuscado) {
            // Iteramos sobre las versiones del modelo
            for (let j = 0; j < modelo.versiones.length; j++) {
                const version = modelo.versiones[j];
                if (version.version === versionBuscada) {
                // Verificamos si el color buscado está en los colores disponibles
                if (version.colores[colorBuscado]) {
                    // Accedemos a las imágenes de ese color
                    return version.colores[colorBuscado];
                }
                }
            }
            }
        }
        return null; // Si no se encuentra el modelo, versión o color
    } 
    
    function getColoresPorModeloYVersion(modelo, version) {
        // Recorre el array modelsColors para encontrar el modelo y versión
        for (let i = 0; i < modelsColors.length; i++) {
            const modeloActual = modelsColors[i];                                 
            // Verifica si el modelo coincide
            if (modeloActual.modelo === modelo) {                             
                // Recorre las versiones del modelo
                for (let j = 0; j < modeloActual.versiones.length; j++) {
                    const versionActual = modeloActual.versiones[j];                            
                    // Verifica si la versión coincide
                    if (versionActual.version === version) {
                        // Si encontramos la versión, retornamos los colores de esa versión
                        return versionActual.colores;
                    }
                }
            }
        }
        // Si no encontramos el modelo o la versión, devolvemos un mensaje indicando que no se encontró
        return null;
    }

    function getRines(modelo, version) {
        // Buscar el modelo en el array modelsInfo
        const model = modelsInfo.find(model => model.modelo === modelo);

        if (model) {
            // Buscar la versión dentro de las versiones del modelo
            const versionData = model.versiones.find(v => v.version === version);

            if (versionData) {
                // Si existe la versión, devolver los rines
                return versionData.rines;
            } else {
                console.log("Versión no encontrada");
                return null;
            }
        } else {
            console.log("Modelo no encontrado Rines");
            return null;
        }
    }

    function obtenerColorInfo(modelo, version, colorBuscado) {
        // Buscar el modelo en colorInfo
        const modeloInfo = colorInfo.find(item => item.modelo === modelo);
        
        if (modeloInfo) {
            // Buscar la versión correspondiente dentro del modelo
            const versionInfo = modeloInfo.versiones.find(item => item.version === version);
            
            if (versionInfo) {
                // Verificar si el color existe en la versión
                if (versionInfo[colorBuscado]) {
                    // Retornar la descripción y la URL de la imagen para el color buscado
                    return {
                        description: versionInfo[colorBuscado].description,
                        imageUrl: versionInfo[colorBuscado].imageUrl
                    };
                } else {
                    console.log('Color no encontrado en esta versión');
                    return null;
                }
            } else {
                console.log('Versión no encontrada');
                return null;
            }
        } else {
            console.log('Modelo no encontrado color');
            return null;
        }
    }

    // Función para llenar dinámicamente el HTML de un modelo específico
    function renderProductOptionsByModel(modelName) {
        const $container =  $('#div_colores_interiores');                
        // Limpiamos el contenedor antes de añadir nuevos elementos
        $container.empty();
        // Buscar el modelo específico en el array de interiorColors
        const model = interiorColors.find(item => item.modelo === modelName);                
        if (model) {                   
            var  modelHtml='';
            // Iteramos sobre los colores del modelo
            model.colores.forEach((color, index) => {
                const activeClass = index === 0 ? 'img_active' : '';
                modelHtml += `
                <div data-v-84b24796="" class="img _g-button-Z003PC018 ${activeClass}" fit="contain" _g-value="${color.color}">
                    <div data-v-84b24796="" class="van-image van-image--round img_img">
                        <img alt="${color.color}" class="van-image__img"
                            data-src="${color.imageUrl}"
                            src="${color.imageUrl}"
                            lazy="loading" style="object-fit: contain;">                                            
                    </div>
                </div>`;
            });
            
            $container.append(modelHtml);
            
        } else {
            $container.append("<p>Modelo no encontrado.</p>");
        }
    }

    function actualizarDatos(nuevoValor, nuevoTexto) {
        // Actualizar el valor de la cantidad usando jQuery
        $('.money .num').text(nuevoValor);                
        // Actualizar el texto de la descripción usando jQuery
        $('.text').text(nuevoTexto);
    }

    // Función para actualizar los datos de promoción en el HTML
    function actualizarOfertasPromocionales(modelo, version) {
        const oferta = ofertas.find(item => item.modelo === modelo); // Buscar el modelo
        let html = '';
        
        if (oferta) {
            const versionPromocion = oferta.versiones.find(v => v.version === version); // Buscar la versión
            if (versionPromocion && versionPromocion.promocion) {
                const promocion = versionPromocion.promocion;
                // Generar el HTML con los datos de la promoción
                $('#oferta_comercial_descrip').val('');
                $('#oferta_comercial_descrip').val(promocion.oferta);
                html = `
                <div data-v-cfdf3679="" class="step3_all" id="div_ofertas" style="display: block;">
                    <div data-v-cfdf3679="" class="title title11 change_en flex_warp">
                        <div data-v-cfdf3679="" class="flex_con new_right">Ofertas comerciales</div>
                    </div>
                    <div data-v-65cbcc4c="" class="subtitle4">
                        ${promocion.description}
                    </div>
                    <div data-v-cfdf3679="" class="three">
                        <div data-v-cfdf3679="" class="van-checkbox-group">
                            <div data-v-cfdf3679="" class="three_one flex_warp _g-checkbox-oferta" _g-value="${promocion.descuento}">
                                <div data-v-cfdf3679="" class="van-image van-image--round img" style="overflow: hidden; border-radius: 2px;">
                                    <img alt="" class="van-image__img" src="${promocion.imageUrl}" lazy="loaded" style="object-fit: cover;">
                                </div>
                                <div data-v-cfdf3679="" class="three_left flex_con">
                                    <div data-v-cfdf3679="" class="three_left_title change_en">${promocion.oferta}</div>
                                </div>
                                <div data-v-cfdf3679="" role="checkbox" class="van-checkbox" tabindex="0" aria-checked="true">
                                    <div class="van-checkbox__icon van-checkbox__icon--square van-checkbox__icon--checked"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div>${promocion.condiciones}</div>
                </div>`;
            } else {
                // Si no hay promoción para esa versión, mostrar un mensaje
                $('#oferta_comercial_descrip').val('');
                html = `
                <div data-v-cfdf3679="" class="step3_all" id="div_ofertas">
                    <div data-v-cfdf3679="" class="title title11 change_en flex_warp">
                        <div data-v-cfdf3679="" class="flex_con new_right">Ofertas comerciales</div>
                    </div>
                    <div data-v-65cbcc4c="" class="subtitle4">
                        No hay promoción disponibles para esta versión.
                    </div>
                </div>`;
            }
        } else {
            // Si no se encuentra el modelo, mostrar un mensaje
            $('#oferta_comercial_descrip').val('');
            html = `
                <div data-v-cfdf3679="" class="step3_all" id="div_ofertas">
                    <div data-v-cfdf3679="" class="title title11 change_en flex_warp">
                        <div data-v-cfdf3679="" class="flex_con new_right">Ofertas comerciales</div>
                    </div>
                    <div data-v-65cbcc4c="" class="subtitle4">
                        No hay promociones disponibles para este Modelo.
                    </div>
                </div>`;
        }
        // Asignar el HTML generado al contenedor #div_ofertas
        $('#div_ofertas').html(html);
    }

    
    $('.nav_right.hiddenMobile .change_car').on('click', function() {
        $('#content_right').show();
        $('#div_formulario').hide();
        $('#btn-step5').show();
        $('#foot_all_precio').show();
        $('#menu_iconos').show();
        console.log('click en el div regresa');
    });
    
    $('.nav_right.hiddenPc').on('click', '.change_car', function() {
        // Acción que deseas ejecutar cuando el div sea clickeado
        $('#content_right').show();
        $('#div_formulario').hide();
        $('#btn-step5').show();
        $('#foot_all_precio').show();
        $('#menu_iconos').show();
        $('#hiddenPc_mobile').show();
    });

    function updatePasos(tabIndex) {
        //console.log('Tab index:', tabIndex);  // Para depuración
        // Ocultar todos los pasos
        $('#paso1, #paso2, #paso3, #paso4, #paso5').hide();
        $('#btn-step1, #btn-step2, #btn-step3, #btn-step4, #btn-step5').hide();
        // Mostrar el paso correspondiente
        var modelName = $('.img-wrap.select-active .desc-title').text();
        if(modelName === "ZEEKR X"){
            if((tabIndex + 1) === 5){
                $('#btn-step5').addClass('btn-inhabilitado');  // Los índices de los tabs comienzan en 0, por lo que +1 para los pasos
            }
        }                
        $('#paso' + (tabIndex + 1)).show();  // Los índices de los tabs comienzan en 0, por lo que +1 para los pasos
        $('#btn-step' + (tabIndex + 1)).show();  // Los índices de los tabs comienzan en 0, por lo que +1 para los pasos
    }

    function updateTabLine() {
        var activeTab = $('.van-tab--active');  // Obtener el tab activo
        if (activeTab.length > 0) {
            // Obtener el ancho y la posición del tab activo
            var tabWidth = activeTab.outerWidth();
            var tabPosition = activeTab.position().left;
            console.log('Tab Width:', tabWidth, 'Tab Position:', tabPosition);
            // Actualizar el estilo de la línea de selección
            $('.van-tabs__line').css({
                'transform': 'translateX(' + tabPosition + 'px) translateX(-50%)',
                'width': tabWidth + 'px'
            });
        }
    }
    function limpiar(){
        $('#modelo').val('');
        $('#version').val('');
        $('#colorint').val('');
        $('#colorext').val('');
        $('#rines').val('');
        $('#input_oferta').val('');
        $('#input_monto_auto').val('');
        $('#oferta_comercial').val('');
        $('#oferta_comercial_descrip').val('');
        $('#oferta_comercial_descrip2').val('');

        $('#vehiculo').addClass('select');
        $('#saber_mas').removeClass('select');
        $('#accesorios').removeClass('select');
        $('#oferta').removeClass('select');
        $('#vehiculo_active').attr("src","data:image/png;base64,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")
        $('#vehiculo_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHUSURBVHgB1ZRPMgNBFMa/N5OUiE2KYGmUYEYWcoQ4AW4wToATiBNgaRVOgJ0dllZmISYqwVhLqSwUqiTdukOi5c8kIanit5g/PW++r/v1ew38ZwzDiBD6gGmaRgl6Wj5r6DHTlrVaIv0ChCTAT3u2gtqsK8ICzlP57NVmTwxm4vF5XuaHnMhQxeXjr1MkU8IYnJo4w3ZVXPKrFcTMuQ0Qpb5G6DDvXi6rMQH8kGkznuYEu/rOAa/88rRSH9e1gaztwGA4LQSXVHEGlvQ8r1gfr8uLrIBIdPxgODriPRYK977iA+ETkZakOk6M27dZ97zZP3psdnaRaYFjsRsmSLOHo6N4LDyctRTXKPHtg6yY66tdtECDFkiKe+RrOpSaMufSUlANDIaGthrEAUetmKYGeTezThx76iAR2XoofDFpWRPyPWbFt9QN/QwqlsGW0IZamdZXxSdF4pUGsht+ZGwtd+3uoFMDH5NmnIqVL3QQ972Tc9nMSn26miFSY6NDGo6Ktiaiau5ct2UptzXwM5ENVXp9bpt3Fb3VB9ELRyPRMUPsUkJxWLvL587RBb6n6VsouC5uzoc2vJtsZh9d4mvgOU6xNBBcqJhwpNAvjEQiUm26P8c7rL+vwcaJMTQAAAAASUVORK5CYII=")
        
        $('#saber_mas_active').attr("src","data:image/png;base64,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")
        $('#saber_mas_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHuSURBVHgB1ZS/T9tAFMffO9tBrWlLfihZGFpMFaVRvbYLUyYGdpQVmPMHZGJgh4UpE0t2JhaYycJgOXGIhIPEZAh4QJ7APu6AhJOxQwJBgs9g3T3ffb/3nt4dwGcml8upCO+ApmlZUKYqfDxxg/licYkGUEYENQj8ugwTYnBqCn+ZOHBxu92uTySDfD7/64ZIVYKY5fO+OB+/OQNeEp/CGnmc+7fBbrfzIP5mA61QXGYlKT9F8LDbsWrimlcbzOULFVbr0iBAwblWyFZ43dgGvLe/JdMVIPhfFKeKVHUMw4s0GHQA0vqJZZnDxNVUegMQ58T4LdLaqWGcR+2Rfv7+848oyjoSnEXEUjKToW6vZ8aJk5A475iuZe1BDESWkfet2g8gkjKvLxcUF6ozqdWwOKXU7rdjHNJV7+JoJpXJsgwGm/k48eXrQurH94brut58obCChCyKG5GCRxW56jqON9SAf9zLXuOZCcI0SHIpmc7MhsU5fkB37JZ5BC8g9QcxJglxLpzftNvNbRgBIk7sY2sr8IP9lzZRmWzCiEjhQFQmIvfvTLPZgBEhUcHYTNiF8hKJXRgDKe5HVCaUXagz0+zAGJBhP6enlBrv9Qd1cE5arQMYk6EGBntbVNbr3ISdvg7vha7rqqbrWfiI3AEhJL9Alv6sgAAAAABJRU5ErkJggg==")
        
        $('#accesorios_active').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEcAAABACAYAAABItWqnAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAOVSURBVHgB7ZvRcdpAEIb/PURmkpeog6iD4AqCK4hTQfCjjTFWBeAKBAbbj5AKQioI6YBUAKkgfvBTJuiyd4aMTY6zkUQkPPfNYONjkPCn02p3dQCOtdDySRRFPkqlAxAF2E3GYaMxRoZoOSwmEOUXX/lpgF2G0G7W6+fICKF/euU2dl2MQqId9XpVZISWI4je49kgDpARYvHbxzOBBF4jI7y1r0j5nXd1gyIj6A1/zgBbYq2cGPIsbJyMUWCifn8oQAG2hIBjLU6OBSfHgpNjIbUcVXbo0iMD9LaurwMUhFRyupfXLS47fqpHp385SCOpe3X1UXjlqZjH027/cqpKGuRMYjmcph9Axu3l31yk1eB5Z0iAFhHLIRe9S7lBqVweIGfSzJyKYWNVJMHzgtUhCaoiZ7INyCSSpu6m0zH37Dy5HClnhtEgWdwhU7E4Q84kl1Mujw2jPo/XsOmHIHq3OkaECXImsZzw6GjGs+fHvxuk1iazR13xYOglzeP4C3ImVcyJQUPDsK+6ik+5FGsx9654fyGacctzhJxJF5B//+rAHDgrWtDFRc30NjWzOv2ryCgGuiOQWaszDR5SEIbhDec7h4LEZ8PLgRClASd0LcnNbyljPgWFTyTfkr5MS/NGiSZh/XiIApD6Uq6nv4TtSAcqQWSBLUFoki1/4dMpFvQBBSGTPKfZqLcfEfQ4d2L2daAvCJklgUoQB+gQSZI3iW/xq5d7RRKjyDRDDk+OO3FJ7PF/+wlPkaSkyHifxVbDw8PC9atTBWQTi6NfiwYDH7e3VSFEVTfB5aKoJDmLwQleqTQq2kxZJXM5SxYzYbR47CSuE2jBybHg5FhwcixsLSA/Bt+tPONsmTPmbFd3kESNS5YaEsJFzUTG8254ejrMRY4qSLm1EaGA8MGqENeEfPD8XE4rLkibKDh88Jp5xZwKik/gArKF3ALyKgQZzqXcqG/MbRB1n+zhqjRVr8HcRFu/c6qYYmBh5Cgxm64G5aCpAvuDMSkwDesbbqfX0x39VdxpZcHJseDkWHByLDg5FpwcC06OBSfHgpNjwcmx4ORYcHIsODkWnBwLTo4FJ8eCk2PBybHg5FjQjVO+Q2hYvSgncktL7M3rAjffH9/drNz7MsmSmYRxdb1tSz4ZbhdZGuxUIfxPEuzP/IaA5QfIgOVpVeyvSOfDjZbDpnP/nkHR4Ds1Iy1nXqJDtdQVjjvYxVyI8z99Lwb0Af4GfQAAAABJRU5ErkJggg==")
        $('#accesorios_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHuSURBVHgB1ZS/T9tAFMffO9tBrWlLfihZGFpMFaVRvbYLUyYGdpQVmPMHZGJgh4UpE0t2JhaYycJgOXGIhIPEZAh4QJ7APu6AhJOxQwJBgs9g3T3ffb/3nt4dwGcml8upCO+ApmlZUKYqfDxxg/licYkGUEYENQj8ugwTYnBqCn+ZOHBxu92uTySDfD7/64ZIVYKY5fO+OB+/OQNeEp/CGnmc+7fBbrfzIP5mA61QXGYlKT9F8LDbsWrimlcbzOULFVbr0iBAwblWyFZ43dgGvLe/JdMVIPhfFKeKVHUMw4s0GHQA0vqJZZnDxNVUegMQ58T4LdLaqWGcR+2Rfv7+848oyjoSnEXEUjKToW6vZ8aJk5A475iuZe1BDESWkfet2g8gkjKvLxcUF6ozqdWwOKXU7rdjHNJV7+JoJpXJsgwGm/k48eXrQurH94brut58obCChCyKG5GCRxW56jqON9SAf9zLXuOZCcI0SHIpmc7MhsU5fkB37JZ5BC8g9QcxJglxLpzftNvNbRgBIk7sY2sr8IP9lzZRmWzCiEjhQFQmIvfvTLPZgBEhUcHYTNiF8hKJXRgDKe5HVCaUXagz0+zAGJBhP6enlBrv9Qd1cE5arQMYk6EGBntbVNbr3ISdvg7vha7rqqbrWfiI3AEhJL9Alv6sgAAAAABJRU5ErkJggg==")
        
        $('#cargador_active').attr("src","data:image/png;base64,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")
        $('#cargador_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHuSURBVHgB1ZS/T9tAFMffO9tBrWlLfihZGFpMFaVRvbYLUyYGdpQVmPMHZGJgh4UpE0t2JhaYycJgOXGIhIPEZAh4QJ7APu6AhJOxQwJBgs9g3T3ffb/3nt4dwGcml8upCO+ApmlZUKYqfDxxg/licYkGUEYENQj8ugwTYnBqCn+ZOHBxu92uTySDfD7/64ZIVYKY5fO+OB+/OQNeEp/CGnmc+7fBbrfzIP5mA61QXGYlKT9F8LDbsWrimlcbzOULFVbr0iBAwblWyFZ43dgGvLe/JdMVIPhfFKeKVHUMw4s0GHQA0vqJZZnDxNVUegMQ58T4LdLaqWGcR+2Rfv7+848oyjoSnEXEUjKToW6vZ8aJk5A475iuZe1BDESWkfet2g8gkjKvLxcUF6ozqdWwOKXU7rdjHNJV7+JoJpXJsgwGm/k48eXrQurH94brut58obCChCyKG5GCRxW56jqON9SAf9zLXuOZCcI0SHIpmc7MhsU5fkB37JZ5BC8g9QcxJglxLpzftNvNbRgBIk7sY2sr8IP9lzZRmWzCiEjhQFQmIvfvTLPZgBEhUcHYTNiF8hKJXRgDKe5HVCaUXagz0+zAGJBhP6enlBrv9Qd1cE5arQMYk6EGBntbVNbr3ISdvg7vha7rqqbrWfiI3AEhJL9Alv6sgAAAAABJRU5ErkJggg==")

        $('#ofertar_active').attr("src","assets/images/configurador/offer-svgrepo-degrad.png")
        $('#ofertar_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHUSURBVHgB1ZRPMgNBFMa/N5OUiE2KYGmUYEYWcoQ4AW4wToATiBNgaRVOgJ0dllZmISYqwVhLqSwUqiTdukOi5c8kIanit5g/PW++r/v1ew38ZwzDiBD6gGmaRgl6Wj5r6DHTlrVaIv0ChCTAT3u2gtqsK8ICzlP57NVmTwxm4vF5XuaHnMhQxeXjr1MkU8IYnJo4w3ZVXPKrFcTMuQ0Qpb5G6DDvXi6rMQH8kGkznuYEu/rOAa/88rRSH9e1gaztwGA4LQSXVHEGlvQ8r1gfr8uLrIBIdPxgODriPRYK977iA+ETkZakOk6M27dZ97zZP3psdnaRaYFjsRsmSLOHo6N4LDyctRTXKPHtg6yY66tdtECDFkiKe+RrOpSaMufSUlANDIaGthrEAUetmKYGeTezThx76iAR2XoofDFpWRPyPWbFt9QN/QwqlsGW0IZamdZXxSdF4pUGsht+ZGwtd+3uoFMDH5NmnIqVL3QQ972Tc9nMSn26miFSY6NDGo6Ktiaiau5ct2UptzXwM5ENVXp9bpt3Fb3VB9ELRyPRMUPsUkJxWLvL587RBb6n6VsouC5uzoc2vJtsZh9d4mvgOU6xNBBcqJhwpNAvjEQiUm26P8c7rL+vwcaJMTQAAAAASUVORK5CYII=")

        $('#paso1').show();
        $('#paso2').hide();
        $('#paso3').hide();
        $('#paso4').hide();
        $('#paso5').hide();
        $('#btn-step1').show();
        $('#btn-step2').hide();
        $('#btn-step3').hide();
        $('#btn-step4').hide();
        $('#btn-step5').hide();
    }

    $('#btn-step1').click(function() {                
        $('#saber_mas').addClass('select');
        $('#vehiculo').removeClass('select');
        $('#paso1').hide();
        $('#vehiculo_active').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEsAAAA5CAYAAAB+pNYgAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAVNSURBVHgB7ZtffuI2EMdH4k/btA8cwbkBOUHJCbo5wcLjlrDEJ1g4gSFA87jZEyQ5QcgJwp6g9AT1434IljrjGAK27Niyu5VTvp9PPgHJGPvHjDQzkgEOHPg3YFAAjuNYrFb7zCQ0gbEGGIoEOZdPTx3btpegQW6xSCheq9/jSwvKwVI8rU51BOOQl2ptAOURirAq6AWgQS6xnMvLNmfsPZQMCazlTKcXkBFtNyyh+4Vx0R1PsrhjFXSJcT/G4NYTYgwGwYG/Q7Poh5ob+GPf4P8TSImWZfnuxytRv2dsKTg7tT98WIJBoBc0eP2HR5DSCvcJKYZ2rzdIc56tWM7VlQXfvrloli689sW1+iMorEow6Njd7jUYiDOZtDjj96o+FOwUBZsnfh7veyvWaPrHPQPZkgALfLuQT6uhyp/xOAePiwyO6H7XH7vdDhiMM5kNOINPiq5lMH7tGQqNy1CtX+C9/YZCWZHZEBub+NdG6/lzNJ06+182aamEIvfzOB+C4di97gCejSEMBdVbEcmKyChIAxS3zwIviliW4kQLCuLoRRndLwwNN9wTdB+RTIPcEdbrRTDLN8P9aeKsJgZxN7z+I80mVriT3K8sQhE0+QhgSi/AMe1znFB+P6SAgjiQYqDocsvgfmHs899HDNhc0WVBjFDEViz5809naIZnoPZpJei2Q9PChLR4FUaTkZvqYAkPpI0yzhpPZiNFEBc5Qb/XbUGJcWazNpeQnCdiHNYP4jClG6IIFzTDJZzCFVXehpJDYy1lHLEHoAb9nYA1dswSQn6J7WNgl9X9wnirVSfOMFCDu933SjdMitLR/ca+5b0hEqL7vWRbbVnV2ghUQlHu98vRAN4YfqqDRqDoauzWviJiUZ0nrkblJ8mdTroZpGSI9Wqgcke/9jWZDOj1nhv6Napq7VFVR8cwwf54fj6CN0xiss3gZM+y/OhVJRQlyW9cKILcUUhQR/cSbrZijWdXlEhakaNKkiQXRVKy/RLBS2USDQLkWZowwa+HGQ7N8mmOExVOmUxkbE6sOiTVqPwvrlYxj+LvgnpPA6fZ49eKh/8l4+nsb/znYs1uLqX4klTww9rXiIeymMQaPNbS/1KeaDZrciGj45svHszBQGjwhueyDFU824zxNopHVnSs9hzhhoMFraUwTBMWZHZRcGHAWBTXhuNxlkxEe90Qx7K7yMnQHcFQ8Np+DbfhsDOHDOgvsgoxV7RaJg70fi1dUafCYeYOMqAvlufdxrSb54qVSkvZvl7PIQPaYtGsp6o2VsBAV+SV6A8oxUPWmTvXXgdPyodwG+ZSzbTxzPcCbzIyXgnGbiEjOXfRKMetIP4yg52QYR+mrMEnkkusIKhTmLJJIURMyEDhT9YzQU5MDyGKCBm254K8GBxCFBUybMgv1m4IIeVX/NnG/kYLA2r0VA72V5nxmvxr25AxZNigvz/r5YJczBU7cHR0a2IVNRhX6e+5MrJeW7rJfm6x/AsqyfJ9YO1L0CS/G/6POIiVgYNYGTiIlYFCBniCqqcYcxmVE6p4be9oEoWI5a83SsD1RvMNFa/1WPfZnWLu7nlPfClgtfon0CS3WL5VleiRFFqsCNKgzBT1oFOp0LWufA86lcyqNuhaV74BPsaq0jyx8L2I2+wRWFemhxwSV6Rx5faaVm5jPtvAi7iJtGJtu9/rtcAgLvHepGKPv1+RiAEXYd+TBe62JVrWZuUWMiAABmAYnvSG+MO2wu1x24viKDYwohUTQ9xvF7qmmH3vmdjdRfMVcmKiVW0g64KcvFhWldNmNf3inaFWtaEA63L/AX++MTOb0zaeAAAAAElFTkSuQmCC");
        $('#vehiculo_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHuSURBVHgB1ZS/T9tAFMffO9tBrWlLfihZGFpMFaVRvbYLUyYGdpQVmPMHZGJgh4UpE0t2JhaYycJgOXGIhIPEZAh4QJ7APu6AhJOxQwJBgs9g3T3ffb/3nt4dwGcml8upCO+ApmlZUKYqfDxxg/licYkGUEYENQj8ugwTYnBqCn+ZOHBxu92uTySDfD7/64ZIVYKY5fO+OB+/OQNeEp/CGnmc+7fBbrfzIP5mA61QXGYlKT9F8LDbsWrimlcbzOULFVbr0iBAwblWyFZ43dgGvLe/JdMVIPhfFKeKVHUMw4s0GHQA0vqJZZnDxNVUegMQ58T4LdLaqWGcR+2Rfv7+848oyjoSnEXEUjKToW6vZ8aJk5A475iuZe1BDESWkfet2g8gkjKvLxcUF6ozqdWwOKXU7rdjHNJV7+JoJpXJsgwGm/k48eXrQurH94brut58obCChCyKG5GCRxW56jqON9SAf9zLXuOZCcI0SHIpmc7MhsU5fkB37JZ5BC8g9QcxJglxLpzftNvNbRgBIk7sY2sr8IP9lzZRmWzCiEjhQFQmIvfvTLPZgBEhUcHYTNiF8hKJXRgDKe5HVCaUXagz0+zAGJBhP6enlBrv9Qd1cE5arQMYk6EGBntbVNbr3ISdvg7vha7rqqbrWfiI3AEhJL9Alv6sgAAAAABJRU5ErkJggg==");    
        $('#saber_mas_active').attr("src","data:image/png;base64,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");
        $('#saber_mas_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHUSURBVHgB1ZRPMgNBFMa/N5OUiE2KYGmUYEYWcoQ4AW4wToATiBNgaRVOgJ0dllZmISYqwVhLqSwUqiTdukOi5c8kIanit5g/PW++r/v1ew38ZwzDiBD6gGmaRgl6Wj5r6DHTlrVaIv0ChCTAT3u2gtqsK8ICzlP57NVmTwxm4vF5XuaHnMhQxeXjr1MkU8IYnJo4w3ZVXPKrFcTMuQ0Qpb5G6DDvXi6rMQH8kGkznuYEu/rOAa/88rRSH9e1gaztwGA4LQSXVHEGlvQ8r1gfr8uLrIBIdPxgODriPRYK977iA+ETkZakOk6M27dZ97zZP3psdnaRaYFjsRsmSLOHo6N4LDyctRTXKPHtg6yY66tdtECDFkiKe+RrOpSaMufSUlANDIaGthrEAUetmKYGeTezThx76iAR2XoofDFpWRPyPWbFt9QN/QwqlsGW0IZamdZXxSdF4pUGsht+ZGwtd+3uoFMDH5NmnIqVL3QQ972Tc9nMSn26miFSY6NDGo6Ktiaiau5ct2UptzXwM5ENVXp9bpt3Fb3VB9ELRyPRMUPsUkJxWLvL587RBb6n6VsouC5uzoc2vJtsZh9d4mvgOU6xNBBcqJhwpNAvjEQiUm26P8c7rL+vwcaJMTQAAAAASUVORK5CYII=");
        $('#paso2').show();
        
        $('#btn-step1').hide();
        $('#btn-step2').show();
        var modelName = $('.img-wrap.select-active .desc-title').text();
        actualizarDatosTextoPorIndice(modelName);
        
    });

    $('#btn-step2').click(function() {
        $('#vehiculo').removeClass('select');
        $('#saber_mas').removeClass('select');
        $('#accesorios').addClass('select');
        $('#paso2').hide();
        $('#saber_mas_active').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAE4AAAA5CAYAAACYjR1kAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAbrSURBVHgB7VvtWdtIEJ5ZWVyOXJ4jFZxTwZkKYlcQroLAzwQCcQWYCoSDnfyMrwJIBTgVnFMBvg7892y0ezNry0HSrixbazkE3ufhAVYflt+dmZ15ZwXwiEeUCYQNIwiCHahUaqBUDT3vT1BQo+GdxGkjADVSCr8ByD7c3g6azeYQNoiNERdcXNQR8RSZKMSdZa9XAAMlwzaEYX8TJJZOXPDhw74Q3in9WQVHIBJ7ajI+K5PA0ohjCxMoAvqzBuvBUMrwrHl83IMSUApx552PAYJ6DyVgZn1kfM0RrBFrJY4DP/r+JQLWF56s1Dd6moGk2AVSxr80YlUgUiwUtHioKizGUE7GjXW67tqII9Kqwt+6hqxYpuCrRHUFT5/2mgcHuSwk6HZrQpH1oni5gMS1krcW4haShjigeNRsvnvXhwJoX3Rb9A1OIJ2+RFgbec6JY/ck0v4BG2kK2ifvDp3Fu+DTp6oI5SXYFx0mb9d1zBPgGhX/HMykjaSSDZekMZpv3gxPjg53aULOLKdUPX8rAMdwSpzO0RBfGw6NJEKjqGtmgSakZSOPVtr9oNNxOmHOXDUjrk1JOzwcQAmguHc+i3uQeo7J+IUrl3VncRW/BQYXpfztrCzSGBwKKP3pGw5xanQKjuCEOG1tBhdFhN7x0dE5lIzQwwPQwkDieQDfa1HBAdxY3NTa4kAchkKcwQbAC4YENH92peIk1jkhjqztZXJMsovSF4ANoXn09tzkslQvn4ADFCaOi3dIxjayNoprPdgwQlR/G4Z3Zs9cCA4sTuwlR2hB6MOPgPH4CgyxzvTMy6IwcQIh5aYhZQVQEO3up9N2t1toFeTUg0LGl+S46ZmXxUp5HJc5MJnUAb2aSOdMI8rkn0MBMGmgZAumT9g6OTxceZGZCaefk+OU0z0vktNV8p6ol3HP20chXmEo6yA884lKfoMCiJGm7wctsjxYmTzf70Mo0+NbW1VgCWtF5HJVLldExb+hmQsWaWsSxMoPkyItwpS8ldzWurJLWYUCyCSOE9vzTudaAAa5GyqohrACrKRFKEAe6Xb/GsYKJcJW4oi0GteeudTbu0iqtzmwkLQIRchLQohCxBljnCat4nPBnnVz7nV+lUoNaPaG81GOKUsgN2kRVoh5CsUNpUh/xAeVW+JmKgcLg+YbU3LLVQFsb1/llbttWJq0CEUXDAeIpSOL1Fuataaron1l0uIPlCtVoS4bhRxVTwwPJPU8KLbw5A/IdYfLqDgxi0P/F4ofxgYIq7d/uRIinZDGKGZ5nIPW5mGe1M52pzukX/08ze354sAuaul9OlVvM0mjMGDU0tgy6JjxGpcLBnkaueA+ed0N3zNLgvq+qpqkIQKR1nQlRC4iTQpshCBTqYMScMPHSiJvfk8OW2xQpsOauCwh0pXKkYe0LBlKa2xlk0cWyCkZ93KTB6YWV9kyinuuhEjdKClAWoQ85HFtmh6WVOizxJT44RDAOwiyURUKLpOWpxcHk1qgrc2VEDmZ9MDfYouuJT4kN2kR+FwSGRpCwnWqk0+Nbnj27Cp1zYJMQIsWUtapQjq17A6YWl4QzPuzYhYAU6YYSvkFHEHLO9RRh7tF9Qqkze9nsjzeHbD9a2OV3JLvxyFJjv/j/qxNEqveld2F3g1pwu1tHxwiRl4B0ub3u0teAdKSz6gb5pb+LMvu0UorLKY5XMc2qYi8oqTN7zcjzwVpdzFtbptl98jqKryFKnVYpVMCV5hNiLMvua6GkLydvKe49goSpSdZHcfqlvu9Iz8JtHeY411Vl6bGq1D8Do8gfxQ983ilLmKS0Hc46Xbfd+gwYBFBKXVBU7yputoqcN/BWl5qkLfWktmZ61AyR3iEFcJmjh6ik60C9x2kGKU9j7xULw4SMFWmKOo12JSBB4Z0gUDrwmxVlVemKzzf/wwPGMHFxZ7xAKnFmjgWKU0CorY6x1tA7xMQvRPDoJbY53lcqEJzfUY9VRe7e+4bWJ4y9CnmG4rmxGlp3KIMUJlx2f748TU8EEyFXWHcqR5plLHKQd6OWxaRcAek6q1BYf3hEDXijTsXyLCi2jhGnK7PFsnTne6NSWW97+CEnw3D2h5lKey37db8X+NN9PtSkN3JV2qkBPZVGEYdqOUVj+mbzrHraDHqUVyNhQWFcKWkLLznzoAdltX4zWyUai9jf8xIemL3rhJj3ALBqwbJybtCqmvri2b0IahgD4W38u5G+eTJC0gSrqgETEyn/hwsvovSCP4sBbpXYMG0PZqQr6yyUiQSWt4ZWCPMOeWGYH25JVOPY/KOj9426OIDa9xzDFtOWTr4lVB2T0tPOZeQqRsZ2vpUswwC9QseJU1UCvodWjgg+byepS7/D2TVfPTty5IPAAAAAElFTkSuQmCC");
        $('#saber_mas_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHuSURBVHgB1ZS/T9tAFMffO9tBrWlLfihZGFpMFaVRvbYLUyYGdpQVmPMHZGJgh4UpE0t2JhaYycJgOXGIhIPEZAh4QJ7APu6AhJOxQwJBgs9g3T3ffb/3nt4dwGcml8upCO+ApmlZUKYqfDxxg/licYkGUEYENQj8ugwTYnBqCn+ZOHBxu92uTySDfD7/64ZIVYKY5fO+OB+/OQNeEp/CGnmc+7fBbrfzIP5mA61QXGYlKT9F8LDbsWrimlcbzOULFVbr0iBAwblWyFZ43dgGvLe/JdMVIPhfFKeKVHUMw4s0GHQA0vqJZZnDxNVUegMQ58T4LdLaqWGcR+2Rfv7+848oyjoSnEXEUjKToW6vZ8aJk5A475iuZe1BDESWkfet2g8gkjKvLxcUF6ozqdWwOKXU7rdjHNJV7+JoJpXJsgwGm/k48eXrQurH94brut58obCChCyKG5GCRxW56jqON9SAf9zLXuOZCcI0SHIpmc7MhsU5fkB37JZ5BC8g9QcxJglxLpzftNvNbRgBIk7sY2sr8IP9lzZRmWzCiEjhQFQmIvfvTLPZgBEhUcHYTNiF8hKJXRgDKe5HVCaUXagz0+zAGJBhP6enlBrv9Qd1cE5arQMYk6EGBntbVNbr3ISdvg7vha7rqqbrWfiI3AEhJL9Alv6sgAAAAABJRU5ErkJggg==");
        $('#accesorios_active').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEcAAABACAYAAABItWqnAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAOiSURBVHgB7ZthUtpAFIDfC6Gt+qPcoJkBp0HsFE9QPEHtCYonUE8gnkB7AugJSk8g3iCdWsgPGOIJ6r9OW8Lr2wAzHQirJMtkcfabCcbNuMjH7tu3uwmAYSk4O3Ecp5B/sX1EfAobybjT9/0OKCSS47quE6J1TYAObDJEjb7fvQBFWOIlBGxsvBgBYqPkujVQRCSHLOs9PBEIrSNQhDWpEQrwVCB4CYqwl15B+MZ9+B40BgFfrXMAWS5nHJ6qjv6q2XUrLTbkwJqwwLAUI0eCkSPByJGQWo6YdogDFBDVxdk6aEIqOaW9/XN7a+enOIruXtNxqoklFd3KR3t7Z2hjblgs7w11kJRYTrH85kjMZWa/I2LdfvHnFBIg5naI0Jolo5y/ODbkmpAxieUghdWY4hokYAS2s/gGyepSidqAjJgodSfEuO6YeXaevOUABDHFTpK4Y9EobrIYQMYklpPjxaWY4oL9/HcdVgXx3XwRIXiQMYnl+L4f8I+7xRqt81VajxjxYteSaPwVMiZdzEFsxZQW7K2/148ZioWY/0e8GTzTDga9XhsyJpWc0TP7ioNPXOCs5njZlXOfetzfiWSvVK5cxomJIFK21JkGG1IQeN495zvHCOMv89dErsIvTU7ouHVAhwP4HREVEK23DwzT3sDvtkADUskRDHrf29w9LvjbPo+7PpVUj84RpXWJ7hRS/gNogpI8p9+9bfAnT9UVpmIOA98LQBOUJYGRIICzJTHoAegm/JU/0EmMQGmG3O/9uLLH+QPuPJ+5JT1CEt1wQnPY73VrQeBpt16dOubM40++/brIdXJbYY13xWo4WQSPch8OygEHZW9EYTuY5EraolzOjGlLaE+PjcSsBEowciQYORKMHAlrC8gPwXOrUx7FTtJs51JMmViu5brrkByPR9RPYgqTiZxdnpDyB7sk0JIqC26WXpcLmXQrsvAENEf8j9nEHIIqaI6YMJuALCGzgBzDGc+zVls3RhL7ZHN3pYn5mtWAVUASLflyvlgfORR6q94PtOtW6jS3REQEw4F/24EVKLn7QtBCuelWEowcCUaOBCNHgpEjwciRYORIMHIkGDkSjBwJRo4EI0eCkSPByJFg5EgwciQYORKMHAlGjoRoBZZ3CGP218jjBe/13FAUe8NkgvezeItn7slmAgqQMIBVwKiO6mIxLJNjmHQrzP4hDA25nz10n/lzBrrBWz7tSI5N+WPU4CkVXYhu+x3nL/4BV7QOJ5DncTYAAAAASUVORK5CYII=");
        $('#accesorios_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHUSURBVHgB1ZRPMgNBFMa/N5OUiE2KYGmUYEYWcoQ4AW4wToATiBNgaRVOgJ0dllZmISYqwVhLqSwUqiTdukOi5c8kIanit5g/PW++r/v1ew38ZwzDiBD6gGmaRgl6Wj5r6DHTlrVaIv0ChCTAT3u2gtqsK8ICzlP57NVmTwxm4vF5XuaHnMhQxeXjr1MkU8IYnJo4w3ZVXPKrFcTMuQ0Qpb5G6DDvXi6rMQH8kGkznuYEu/rOAa/88rRSH9e1gaztwGA4LQSXVHEGlvQ8r1gfr8uLrIBIdPxgODriPRYK977iA+ETkZakOk6M27dZ97zZP3psdnaRaYFjsRsmSLOHo6N4LDyctRTXKPHtg6yY66tdtECDFkiKe+RrOpSaMufSUlANDIaGthrEAUetmKYGeTezThx76iAR2XoofDFpWRPyPWbFt9QN/QwqlsGW0IZamdZXxSdF4pUGsht+ZGwtd+3uoFMDH5NmnIqVL3QQ972Tc9nMSn26miFSY6NDGo6Ktiaiau5ct2UptzXwM5ENVXp9bpt3Fb3VB9ELRyPRMUPsUkJxWLvL587RBb6n6VsouC5uzoc2vJtsZh9d4mvgOU6xNBBcqJhwpNAvjEQiUm26P8c7rL+vwcaJMTQAAAAASUVORK5CYII=");
        $('#paso3').show();
        $('#btn-step2').hide();
        $('#btn-step3').show();
        var modelName = $('.img-wrap.select-active .desc-title').text();
        if (modelName === "ZEEKR 7X") {
            $('#cargador').addClass('select');
            $('#accesorios').removeClass('select');
            $('#paso3').hide();
            $('#accesorios_active').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEcAAABACAYAAABItWqnAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAOVSURBVHgB7ZvRcdpAEIb/PURmkpeog6iD4AqCK4hTQfCjjTFWBeAKBAbbj5AKQioI6YBUAKkgfvBTJuiyd4aMTY6zkUQkPPfNYONjkPCn02p3dQCOtdDySRRFPkqlAxAF2E3GYaMxRoZoOSwmEOUXX/lpgF2G0G7W6+fICKF/euU2dl2MQqId9XpVZISWI4je49kgDpARYvHbxzOBBF4jI7y1r0j5nXd1gyIj6A1/zgBbYq2cGPIsbJyMUWCifn8oQAG2hIBjLU6OBSfHgpNjIbUcVXbo0iMD9LaurwMUhFRyupfXLS47fqpHp385SCOpe3X1UXjlqZjH027/cqpKGuRMYjmcph9Axu3l31yk1eB5Z0iAFhHLIRe9S7lBqVweIGfSzJyKYWNVJMHzgtUhCaoiZ7INyCSSpu6m0zH37Dy5HClnhtEgWdwhU7E4Q84kl1Mujw2jPo/XsOmHIHq3OkaECXImsZzw6GjGs+fHvxuk1iazR13xYOglzeP4C3ImVcyJQUPDsK+6ik+5FGsx9654fyGacctzhJxJF5B//+rAHDgrWtDFRc30NjWzOv2ryCgGuiOQWaszDR5SEIbhDec7h4LEZ8PLgRClASd0LcnNbyljPgWFTyTfkr5MS/NGiSZh/XiIApD6Uq6nv4TtSAcqQWSBLUFoki1/4dMpFvQBBSGTPKfZqLcfEfQ4d2L2daAvCJklgUoQB+gQSZI3iW/xq5d7RRKjyDRDDk+OO3FJ7PF/+wlPkaSkyHifxVbDw8PC9atTBWQTi6NfiwYDH7e3VSFEVTfB5aKoJDmLwQleqTQq2kxZJXM5SxYzYbR47CSuE2jBybHg5FhwcixsLSA/Bt+tPONsmTPmbFd3kESNS5YaEsJFzUTG8254ejrMRY4qSLm1EaGA8MGqENeEfPD8XE4rLkibKDh88Jp5xZwKik/gArKF3ALyKgQZzqXcqG/MbRB1n+zhqjRVr8HcRFu/c6qYYmBh5Cgxm64G5aCpAvuDMSkwDesbbqfX0x39VdxpZcHJseDkWHByLDg5FpwcC06OBSfHgpNjwcmx4ORYcHIsODkWnBwLTo4FJ8eCk2PBybHg5FjQjVO+Q2hYvSgncktL7M3rAjffH9/drNz7MsmSmYRxdb1tSz4ZbhdZGuxUIfxPEuzP/IaA5QfIgOVpVeyvSOfDjZbDpnP/nkHR4Ds1Iy1nXqJDtdQVjjvYxVyI8z99Lwb0Af4GfQAAAABJRU5ErkJggg==");
            $('#accesorios_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHuSURBVHgB1ZS/T9tAFMffO9tBrWlLfihZGFpMFaVRvbYLUyYGdpQVmPMHZGJgh4UpE0t2JhaYycJgOXGIhIPEZAh4QJ7APu6AhJOxQwJBgs9g3T3ffb/3nt4dwGcml8upCO+ApmlZUKYqfDxxg/licYkGUEYENQj8ugwTYnBqCn+ZOHBxu92uTySDfD7/64ZIVYKY5fO+OB+/OQNeEp/CGnmc+7fBbrfzIP5mA61QXGYlKT9F8LDbsWrimlcbzOULFVbr0iBAwblWyFZ43dgGvLe/JdMVIPhfFKeKVHUMw4s0GHQA0vqJZZnDxNVUegMQ58T4LdLaqWGcR+2Rfv7+848oyjoSnEXEUjKToW6vZ8aJk5A475iuZe1BDESWkfet2g8gkjKvLxcUF6ozqdWwOKXU7rdjHNJV7+JoJpXJsgwGm/k48eXrQurH94brut58obCChCyKG5GCRxW56jqON9SAf9zLXuOZCcI0SHIpmc7MhsU5fkB37JZ5BC8g9QcxJglxLpzftNvNbRgBIk7sY2sr8IP9lzZRmWzCiEjhQFQmIvfvTLPZgBEhUcHYTNiF8hKJXRgDKe5HVCaUXagz0+zAGJBhP6enlBrv9Qd1cE5arQMYk6EGBntbVNbr3ISdvg7vha7rqqbrWfiI3AEhJL9Alv6sgAAAAABJRU5ErkJggg==");
            $('#cargador_active').attr("src","data:image/png;base64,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");
            $('#cargador_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHUSURBVHgB1ZRPMgNBFMa/N5OUiE2KYGmUYEYWcoQ4AW4wToATiBNgaRVOgJ0dllZmISYqwVhLqSwUqiTdukOi5c8kIanit5g/PW++r/v1ew38ZwzDiBD6gGmaRgl6Wj5r6DHTlrVaIv0ChCTAT3u2gtqsK8ICzlP57NVmTwxm4vF5XuaHnMhQxeXjr1MkU8IYnJo4w3ZVXPKrFcTMuQ0Qpb5G6DDvXi6rMQH8kGkznuYEu/rOAa/88rRSH9e1gaztwGA4LQSXVHEGlvQ8r1gfr8uLrIBIdPxgODriPRYK977iA+ETkZakOk6M27dZ97zZP3psdnaRaYFjsRsmSLOHo6N4LDyctRTXKPHtg6yY66tdtECDFkiKe+RrOpSaMufSUlANDIaGthrEAUetmKYGeTezThx76iAR2XoofDFpWRPyPWbFt9QN/QwqlsGW0IZamdZXxSdF4pUGsht+ZGwtd+3uoFMDH5NmnIqVL3QQ972Tc9nMSn26miFSY6NDGo6Ktiaiau5ct2UptzXwM5ENVXp9bpt3Fb3VB9ELRyPRMUPsUkJxWLvL587RBb6n6VsouC5uzoc2vJtsZh9d4mvgOU6xNBBcqJhwpNAvjEQiUm26P8c7rL+vwcaJMTQAAAAASUVORK5CYII=");
            $('#paso4').show();
            $('#btn-step3').hide();
            $('#btn-step4').show();
        }    
        actualizarDatosTextoPorIndice(modelName);

    });

    $('#btn-step3').click(function() {

        $('#cargador').addClass('select');
        $('#accesorios').removeClass('select');
        $('#paso3').hide();
        $('#accesorios_active').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEcAAABACAYAAABItWqnAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAOVSURBVHgB7ZvRcdpAEIb/PURmkpeog6iD4AqCK4hTQfCjjTFWBeAKBAbbj5AKQioI6YBUAKkgfvBTJuiyd4aMTY6zkUQkPPfNYONjkPCn02p3dQCOtdDySRRFPkqlAxAF2E3GYaMxRoZoOSwmEOUXX/lpgF2G0G7W6+fICKF/euU2dl2MQqId9XpVZISWI4je49kgDpARYvHbxzOBBF4jI7y1r0j5nXd1gyIj6A1/zgBbYq2cGPIsbJyMUWCifn8oQAG2hIBjLU6OBSfHgpNjIbUcVXbo0iMD9LaurwMUhFRyupfXLS47fqpHp385SCOpe3X1UXjlqZjH027/cqpKGuRMYjmcph9Axu3l31yk1eB5Z0iAFhHLIRe9S7lBqVweIGfSzJyKYWNVJMHzgtUhCaoiZ7INyCSSpu6m0zH37Dy5HClnhtEgWdwhU7E4Q84kl1Mujw2jPo/XsOmHIHq3OkaECXImsZzw6GjGs+fHvxuk1iazR13xYOglzeP4C3ImVcyJQUPDsK+6ik+5FGsx9654fyGacctzhJxJF5B//+rAHDgrWtDFRc30NjWzOv2ryCgGuiOQWaszDR5SEIbhDec7h4LEZ8PLgRClASd0LcnNbyljPgWFTyTfkr5MS/NGiSZh/XiIApD6Uq6nv4TtSAcqQWSBLUFoki1/4dMpFvQBBSGTPKfZqLcfEfQ4d2L2daAvCJklgUoQB+gQSZI3iW/xq5d7RRKjyDRDDk+OO3FJ7PF/+wlPkaSkyHifxVbDw8PC9atTBWQTi6NfiwYDH7e3VSFEVTfB5aKoJDmLwQleqTQq2kxZJXM5SxYzYbR47CSuE2jBybHg5FhwcixsLSA/Bt+tPONsmTPmbFd3kESNS5YaEsJFzUTG8254ejrMRY4qSLm1EaGA8MGqENeEfPD8XE4rLkibKDh88Jp5xZwKik/gArKF3ALyKgQZzqXcqG/MbRB1n+zhqjRVr8HcRFu/c6qYYmBh5Cgxm64G5aCpAvuDMSkwDesbbqfX0x39VdxpZcHJseDkWHByLDg5FpwcC06OBSfHgpNjwcmx4ORYcHIsODkWnBwLTo4FJ8eCk2PBybHg5FjQjVO+Q2hYvSgncktL7M3rAjffH9/drNz7MsmSmYRxdb1tSz4ZbhdZGuxUIfxPEuzP/IaA5QfIgOVpVeyvSOfDjZbDpnP/nkHR4Ds1Iy1nXqJDtdQVjjvYxVyI8z99Lwb0Af4GfQAAAABJRU5ErkJggg==");
        $('#accesorios_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHuSURBVHgB1ZS/T9tAFMffO9tBrWlLfihZGFpMFaVRvbYLUyYGdpQVmPMHZGJgh4UpE0t2JhaYycJgOXGIhIPEZAh4QJ7APu6AhJOxQwJBgs9g3T3ffb/3nt4dwGcml8upCO+ApmlZUKYqfDxxg/licYkGUEYENQj8ugwTYnBqCn+ZOHBxu92uTySDfD7/64ZIVYKY5fO+OB+/OQNeEp/CGnmc+7fBbrfzIP5mA61QXGYlKT9F8LDbsWrimlcbzOULFVbr0iBAwblWyFZ43dgGvLe/JdMVIPhfFKeKVHUMw4s0GHQA0vqJZZnDxNVUegMQ58T4LdLaqWGcR+2Rfv7+848oyjoSnEXEUjKToW6vZ8aJk5A475iuZe1BDESWkfet2g8gkjKvLxcUF6ozqdWwOKXU7rdjHNJV7+JoJpXJsgwGm/k48eXrQurH94brut58obCChCyKG5GCRxW56jqON9SAf9zLXuOZCcI0SHIpmc7MhsU5fkB37JZ5BC8g9QcxJglxLpzftNvNbRgBIk7sY2sr8IP9lzZRmWzCiEjhQFQmIvfvTLPZgBEhUcHYTNiF8hKJXRgDKe5HVCaUXagz0+zAGJBhP6enlBrv9Qd1cE5arQMYk6EGBntbVNbr3ISdvg7vha7rqqbrWfiI3AEhJL9Alv6sgAAAAABJRU5ErkJggg==");
        $('#cargador_active').attr("src","data:image/png;base64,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");
        $('#cargador_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHUSURBVHgB1ZRPMgNBFMa/N5OUiE2KYGmUYEYWcoQ4AW4wToATiBNgaRVOgJ0dllZmISYqwVhLqSwUqiTdukOi5c8kIanit5g/PW++r/v1ew38ZwzDiBD6gGmaRgl6Wj5r6DHTlrVaIv0ChCTAT3u2gtqsK8ICzlP57NVmTwxm4vF5XuaHnMhQxeXjr1MkU8IYnJo4w3ZVXPKrFcTMuQ0Qpb5G6DDvXi6rMQH8kGkznuYEu/rOAa/88rRSH9e1gaztwGA4LQSXVHEGlvQ8r1gfr8uLrIBIdPxgODriPRYK977iA+ETkZakOk6M27dZ97zZP3psdnaRaYFjsRsmSLOHo6N4LDyctRTXKPHtg6yY66tdtECDFkiKe+RrOpSaMufSUlANDIaGthrEAUetmKYGeTezThx76iAR2XoofDFpWRPyPWbFt9QN/QwqlsGW0IZamdZXxSdF4pUGsht+ZGwtd+3uoFMDH5NmnIqVL3QQ972Tc9nMSn26miFSY6NDGo6Ktiaiau5ct2UptzXwM5ENVXp9bpt3Fb3VB9ELRyPRMUPsUkJxWLvL587RBb6n6VsouC5uzoc2vJtsZh9d4mvgOU6xNBBcqJhwpNAvjEQiUm26P8c7rL+vwcaJMTQAAAAASUVORK5CYII=");
        $('#paso4').show();
        $('#btn-step3').hide();
        $('#btn-step4').show();
    });

    $('#btn-step4').click(function() {
        $('#oferta').addClass('select');
        $('#cargador').removeClass('select');
        $('#paso4').hide();
        $('#ofertar_active').attr("src","assets/images/configurador/offer-svgrepo-com.png")
        $('#ofertar_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHuSURBVHgB1ZS/T9tAFMffO9tBrWlLfihZGFpMFaVRvbYLUyYGdpQVmPMHZGJgh4UpE0t2JhaYycJgOXGIhIPEZAh4QJ7APu6AhJOxQwJBgs9g3T3ffb/3nt4dwGcml8upCO+ApmlZUKYqfDxxg/licYkGUEYENQj8ugwTYnBqCn+ZOHBxu92uTySDfD7/64ZIVYKY5fO+OB+/OQNeEp/CGnmc+7fBbrfzIP5mA61QXGYlKT9F8LDbsWrimlcbzOULFVbr0iBAwblWyFZ43dgGvLe/JdMVIPhfFKeKVHUMw4s0GHQA0vqJZZnDxNVUegMQ58T4LdLaqWGcR+2Rfv7+848oyjoSnEXEUjKToW6vZ8aJk5A475iuZe1BDESWkfet2g8gkjKvLxcUF6ozqdWwOKXU7rdjHNJV7+JoJpXJsgwGm/k48eXrQurH94brut58obCChCyKG5GCRxW56jqON9SAf9zLXuOZCcI0SHIpmc7MhsU5fkB37JZ5BC8g9QcxJglxLpzftNvNbRgBIk7sY2sr8IP9lzZRmWzCiEjhQFQmIvfvTLPZgBEhUcHYTNiF8hKJXRgDKe5HVCaUXagz0+zAGJBhP6enlBrv9Qd1cE5arQMYk6EGBntbVNbr3ISdvg7vha7rqqbrWfiI3AEhJL9Alv6sgAAAAABJRU5ErkJggg==");
        $('#cargador_active').attr("src","data:image/png;base64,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");
        $('#cargador_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHuSURBVHgB1ZS/T9tAFMffO9tBrWlLfihZGFpMFaVRvbYLUyYGdpQVmPMHZGJgh4UpE0t2JhaYycJgOXGIhIPEZAh4QJ7APu6AhJOxQwJBgs9g3T3ffb/3nt4dwGcml8upCO+ApmlZUKYqfDxxg/licYkGUEYENQj8ugwTYnBqCn+ZOHBxu92uTySDfD7/64ZIVYKY5fO+OB+/OQNeEp/CGnmc+7fBbrfzIP5mA61QXGYlKT9F8LDbsWrimlcbzOULFVbr0iBAwblWyFZ43dgGvLe/JdMVIPhfFKeKVHUMw4s0GHQA0vqJZZnDxNVUegMQ58T4LdLaqWGcR+2Rfv7+848oyjoSnEXEUjKToW6vZ8aJk5A475iuZe1BDESWkfet2g8gkjKvLxcUF6ozqdWwOKXU7rdjHNJV7+JoJpXJsgwGm/k48eXrQurH94brut58obCChCyKG5GCRxW56jqON9SAf9zLXuOZCcI0SHIpmc7MhsU5fkB37JZ5BC8g9QcxJglxLpzftNvNbRgBIk7sY2sr8IP9lzZRmWzCiEjhQFQmIvfvTLPZgBEhUcHYTNiF8hKJXRgDKe5HVCaUXagz0+zAGJBhP6enlBrv9Qd1cE5arQMYk6EGBntbVNbr3ISdvg7vha7rqqbrWfiI3AEhJL9Alv6sgAAAAABJRU5ErkJggg==");
        $('#paso5').show();
        $('#btn-step4').hide();
        $('#btn-step5').show();
        var modelName = $('.img-wrap.select-active .desc-title').text();
        if ($('.three_one.flex_warp._g-checkbox-oferta').hasClass('three_one_active')) {
            if(modelName == "ZEEKR X") {
                $('#btn-step5').removeClass('btn-inhabilitado'); 
            }
        } else {            
            if(modelName == "ZEEKR X") {
                $('#btn-step5').addClass('btn-inhabilitado'); 
            }
        }  
    });

    $('#btn-step5').click(function() {
        $('#content_right').hide();
        $('#div_formulario').show();
        $('#btn-step4').hide();
        $('#foot_all_precio').hide();
        $('#menu_iconos').hide();
        $('#hiddenPc_mobile').hide();
    });

    $('#vehiculo').click(function(){
        $('#vehiculo').addClass('select');
        $('#saber_mas').removeClass('select');
        $('#accesorios').removeClass('select');
        $('#oferta').removeClass('select');
        $('#vehiculo_active').attr("src","data:image/png;base64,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")
        $('#vehiculo_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHUSURBVHgB1ZRPMgNBFMa/N5OUiE2KYGmUYEYWcoQ4AW4wToATiBNgaRVOgJ0dllZmISYqwVhLqSwUqiTdukOi5c8kIanit5g/PW++r/v1ew38ZwzDiBD6gGmaRgl6Wj5r6DHTlrVaIv0ChCTAT3u2gtqsK8ICzlP57NVmTwxm4vF5XuaHnMhQxeXjr1MkU8IYnJo4w3ZVXPKrFcTMuQ0Qpb5G6DDvXi6rMQH8kGkznuYEu/rOAa/88rRSH9e1gaztwGA4LQSXVHEGlvQ8r1gfr8uLrIBIdPxgODriPRYK977iA+ETkZakOk6M27dZ97zZP3psdnaRaYFjsRsmSLOHo6N4LDyctRTXKPHtg6yY66tdtECDFkiKe+RrOpSaMufSUlANDIaGthrEAUetmKYGeTezThx76iAR2XoofDFpWRPyPWbFt9QN/QwqlsGW0IZamdZXxSdF4pUGsht+ZGwtd+3uoFMDH5NmnIqVL3QQ972Tc9nMSn26miFSY6NDGo6Ktiaiau5ct2UptzXwM5ENVXp9bpt3Fb3VB9ELRyPRMUPsUkJxWLvL587RBb6n6VsouC5uzoc2vJtsZh9d4mvgOU6xNBBcqJhwpNAvjEQiUm26P8c7rL+vwcaJMTQAAAAASUVORK5CYII=")
        
        $('#saber_mas_active').attr("src","data:image/png;base64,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")
        $('#saber_mas_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHuSURBVHgB1ZS/T9tAFMffO9tBrWlLfihZGFpMFaVRvbYLUyYGdpQVmPMHZGJgh4UpE0t2JhaYycJgOXGIhIPEZAh4QJ7APu6AhJOxQwJBgs9g3T3ffb/3nt4dwGcml8upCO+ApmlZUKYqfDxxg/licYkGUEYENQj8ugwTYnBqCn+ZOHBxu92uTySDfD7/64ZIVYKY5fO+OB+/OQNeEp/CGnmc+7fBbrfzIP5mA61QXGYlKT9F8LDbsWrimlcbzOULFVbr0iBAwblWyFZ43dgGvLe/JdMVIPhfFKeKVHUMw4s0GHQA0vqJZZnDxNVUegMQ58T4LdLaqWGcR+2Rfv7+848oyjoSnEXEUjKToW6vZ8aJk5A475iuZe1BDESWkfet2g8gkjKvLxcUF6ozqdWwOKXU7rdjHNJV7+JoJpXJsgwGm/k48eXrQurH94brut58obCChCyKG5GCRxW56jqON9SAf9zLXuOZCcI0SHIpmc7MhsU5fkB37JZ5BC8g9QcxJglxLpzftNvNbRgBIk7sY2sr8IP9lzZRmWzCiEjhQFQmIvfvTLPZgBEhUcHYTNiF8hKJXRgDKe5HVCaUXagz0+zAGJBhP6enlBrv9Qd1cE5arQMYk6EGBntbVNbr3ISdvg7vha7rqqbrWfiI3AEhJL9Alv6sgAAAAABJRU5ErkJggg==")
        
        $('#accesorios_active').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEcAAABACAYAAABItWqnAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAOVSURBVHgB7ZvRcdpAEIb/PURmkpeog6iD4AqCK4hTQfCjjTFWBeAKBAbbj5AKQioI6YBUAKkgfvBTJuiyd4aMTY6zkUQkPPfNYONjkPCn02p3dQCOtdDySRRFPkqlAxAF2E3GYaMxRoZoOSwmEOUXX/lpgF2G0G7W6+fICKF/euU2dl2MQqId9XpVZISWI4je49kgDpARYvHbxzOBBF4jI7y1r0j5nXd1gyIj6A1/zgBbYq2cGPIsbJyMUWCifn8oQAG2hIBjLU6OBSfHgpNjIbUcVXbo0iMD9LaurwMUhFRyupfXLS47fqpHp385SCOpe3X1UXjlqZjH027/cqpKGuRMYjmcph9Axu3l31yk1eB5Z0iAFhHLIRe9S7lBqVweIGfSzJyKYWNVJMHzgtUhCaoiZ7INyCSSpu6m0zH37Dy5HClnhtEgWdwhU7E4Q84kl1Mujw2jPo/XsOmHIHq3OkaECXImsZzw6GjGs+fHvxuk1iazR13xYOglzeP4C3ImVcyJQUPDsK+6ik+5FGsx9654fyGacctzhJxJF5B//+rAHDgrWtDFRc30NjWzOv2ryCgGuiOQWaszDR5SEIbhDec7h4LEZ8PLgRClASd0LcnNbyljPgWFTyTfkr5MS/NGiSZh/XiIApD6Uq6nv4TtSAcqQWSBLUFoki1/4dMpFvQBBSGTPKfZqLcfEfQ4d2L2daAvCJklgUoQB+gQSZI3iW/xq5d7RRKjyDRDDk+OO3FJ7PF/+wlPkaSkyHifxVbDw8PC9atTBWQTi6NfiwYDH7e3VSFEVTfB5aKoJDmLwQleqTQq2kxZJXM5SxYzYbR47CSuE2jBybHg5FhwcixsLSA/Bt+tPONsmTPmbFd3kESNS5YaEsJFzUTG8254ejrMRY4qSLm1EaGA8MGqENeEfPD8XE4rLkibKDh88Jp5xZwKik/gArKF3ALyKgQZzqXcqG/MbRB1n+zhqjRVr8HcRFu/c6qYYmBh5Cgxm64G5aCpAvuDMSkwDesbbqfX0x39VdxpZcHJseDkWHByLDg5FpwcC06OBSfHgpNjwcmx4ORYcHIsODkWnBwLTo4FJ8eCk2PBybHg5FjQjVO+Q2hYvSgncktL7M3rAjffH9/drNz7MsmSmYRxdb1tSz4ZbhdZGuxUIfxPEuzP/IaA5QfIgOVpVeyvSOfDjZbDpnP/nkHR4Ds1Iy1nXqJDtdQVjjvYxVyI8z99Lwb0Af4GfQAAAABJRU5ErkJggg==")
        $('#accesorios_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHuSURBVHgB1ZS/T9tAFMffO9tBrWlLfihZGFpMFaVRvbYLUyYGdpQVmPMHZGJgh4UpE0t2JhaYycJgOXGIhIPEZAh4QJ7APu6AhJOxQwJBgs9g3T3ffb/3nt4dwGcml8upCO+ApmlZUKYqfDxxg/licYkGUEYENQj8ugwTYnBqCn+ZOHBxu92uTySDfD7/64ZIVYKY5fO+OB+/OQNeEp/CGnmc+7fBbrfzIP5mA61QXGYlKT9F8LDbsWrimlcbzOULFVbr0iBAwblWyFZ43dgGvLe/JdMVIPhfFKeKVHUMw4s0GHQA0vqJZZnDxNVUegMQ58T4LdLaqWGcR+2Rfv7+848oyjoSnEXEUjKToW6vZ8aJk5A475iuZe1BDESWkfet2g8gkjKvLxcUF6ozqdWwOKXU7rdjHNJV7+JoJpXJsgwGm/k48eXrQurH94brut58obCChCyKG5GCRxW56jqON9SAf9zLXuOZCcI0SHIpmc7MhsU5fkB37JZ5BC8g9QcxJglxLpzftNvNbRgBIk7sY2sr8IP9lzZRmWzCiEjhQFQmIvfvTLPZgBEhUcHYTNiF8hKJXRgDKe5HVCaUXagz0+zAGJBhP6enlBrv9Qd1cE5arQMYk6EGBntbVNbr3ISdvg7vha7rqqbrWfiI3AEhJL9Alv6sgAAAAABJRU5ErkJggg==")
        
        $('#cargador_active').attr("src","data:image/png;base64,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")
        $('#cargador_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHuSURBVHgB1ZS/T9tAFMffO9tBrWlLfihZGFpMFaVRvbYLUyYGdpQVmPMHZGJgh4UpE0t2JhaYycJgOXGIhIPEZAh4QJ7APu6AhJOxQwJBgs9g3T3ffb/3nt4dwGcml8upCO+ApmlZUKYqfDxxg/licYkGUEYENQj8ugwTYnBqCn+ZOHBxu92uTySDfD7/64ZIVYKY5fO+OB+/OQNeEp/CGnmc+7fBbrfzIP5mA61QXGYlKT9F8LDbsWrimlcbzOULFVbr0iBAwblWyFZ43dgGvLe/JdMVIPhfFKeKVHUMw4s0GHQA0vqJZZnDxNVUegMQ58T4LdLaqWGcR+2Rfv7+848oyjoSnEXEUjKToW6vZ8aJk5A475iuZe1BDESWkfet2g8gkjKvLxcUF6ozqdWwOKXU7rdjHNJV7+JoJpXJsgwGm/k48eXrQurH94brut58obCChCyKG5GCRxW56jqON9SAf9zLXuOZCcI0SHIpmc7MhsU5fkB37JZ5BC8g9QcxJglxLpzftNvNbRgBIk7sY2sr8IP9lzZRmWzCiEjhQFQmIvfvTLPZgBEhUcHYTNiF8hKJXRgDKe5HVCaUXagz0+zAGJBhP6enlBrv9Qd1cE5arQMYk6EGBntbVNbr3ISdvg7vha7rqqbrWfiI3AEhJL9Alv6sgAAAAABJRU5ErkJggg==")

        $('#ofertar_active').attr("src","assets/images/configurador/offer-svgrepo-degrad.png")
        $('#ofertar_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHUSURBVHgB1ZRPMgNBFMa/N5OUiE2KYGmUYEYWcoQ4AW4wToATiBNgaRVOgJ0dllZmISYqwVhLqSwUqiTdukOi5c8kIanit5g/PW++r/v1ew38ZwzDiBD6gGmaRgl6Wj5r6DHTlrVaIv0ChCTAT3u2gtqsK8ICzlP57NVmTwxm4vF5XuaHnMhQxeXjr1MkU8IYnJo4w3ZVXPKrFcTMuQ0Qpb5G6DDvXi6rMQH8kGkznuYEu/rOAa/88rRSH9e1gaztwGA4LQSXVHEGlvQ8r1gfr8uLrIBIdPxgODriPRYK977iA+ETkZakOk6M27dZ97zZP3psdnaRaYFjsRsmSLOHo6N4LDyctRTXKPHtg6yY66tdtECDFkiKe+RrOpSaMufSUlANDIaGthrEAUetmKYGeTezThx76iAR2XoofDFpWRPyPWbFt9QN/QwqlsGW0IZamdZXxSdF4pUGsht+ZGwtd+3uoFMDH5NmnIqVL3QQ972Tc9nMSn26miFSY6NDGo6Ktiaiau5ct2UptzXwM5ENVXp9bpt3Fb3VB9ELRyPRMUPsUkJxWLvL587RBb6n6VsouC5uzoc2vJtsZh9d4mvgOU6xNBBcqJhwpNAvjEQiUm26P8c7rL+vwcaJMTQAAAAASUVORK5CYII=")

        $('#paso1').show();
        $('#paso2').hide();
        $('#paso3').hide();
        $('#paso4').hide();
        $('#paso5').hide();
        $('#btn-step1').show();
        $('#btn-step2').hide();
        $('#btn-step3').hide();
        $('#btn-step4').hide();
        $('#btn-step5').hide();
        var modelName = $('.img-wrap.select-active .desc-title').text();        
        actualizarDatosTextoPorIndice(modelName);
    });

    $('#saber_mas').click(function(){
        $('#saber_mas').addClass('select');
        $('#vehiculo').removeClass('select');
        $('#cargador').removeClass('select');
        $('#accesorios').removeClass('select');
        $('#oferta').removeClass('select');
        $('#vehiculo_active').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEsAAAA5CAYAAAB+pNYgAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAVNSURBVHgB7ZtffuI2EMdH4k/btA8cwbkBOUHJCbo5wcLjlrDEJ1g4gSFA87jZEyQ5QcgJwp6g9AT1434IljrjGAK27Niyu5VTvp9PPgHJGPvHjDQzkgEOHPg3YFAAjuNYrFb7zCQ0gbEGGIoEOZdPTx3btpegQW6xSCheq9/jSwvKwVI8rU51BOOQl2ptAOURirAq6AWgQS6xnMvLNmfsPZQMCazlTKcXkBFtNyyh+4Vx0R1PsrhjFXSJcT/G4NYTYgwGwYG/Q7Poh5ob+GPf4P8TSImWZfnuxytRv2dsKTg7tT98WIJBoBc0eP2HR5DSCvcJKYZ2rzdIc56tWM7VlQXfvrloli689sW1+iMorEow6Njd7jUYiDOZtDjj96o+FOwUBZsnfh7veyvWaPrHPQPZkgALfLuQT6uhyp/xOAePiwyO6H7XH7vdDhiMM5kNOINPiq5lMH7tGQqNy1CtX+C9/YZCWZHZEBub+NdG6/lzNJ06+182aamEIvfzOB+C4di97gCejSEMBdVbEcmKyChIAxS3zwIviliW4kQLCuLoRRndLwwNN9wTdB+RTIPcEdbrRTDLN8P9aeKsJgZxN7z+I80mVriT3K8sQhE0+QhgSi/AMe1znFB+P6SAgjiQYqDocsvgfmHs899HDNhc0WVBjFDEViz5809naIZnoPZpJei2Q9PChLR4FUaTkZvqYAkPpI0yzhpPZiNFEBc5Qb/XbUGJcWazNpeQnCdiHNYP4jClG6IIFzTDJZzCFVXehpJDYy1lHLEHoAb9nYA1dswSQn6J7WNgl9X9wnirVSfOMFCDu933SjdMitLR/ca+5b0hEqL7vWRbbVnV2ghUQlHu98vRAN4YfqqDRqDoauzWviJiUZ0nrkblJ8mdTroZpGSI9Wqgcke/9jWZDOj1nhv6Napq7VFVR8cwwf54fj6CN0xiss3gZM+y/OhVJRQlyW9cKILcUUhQR/cSbrZijWdXlEhakaNKkiQXRVKy/RLBS2USDQLkWZowwa+HGQ7N8mmOExVOmUxkbE6sOiTVqPwvrlYxj+LvgnpPA6fZ49eKh/8l4+nsb/znYs1uLqX4klTww9rXiIeymMQaPNbS/1KeaDZrciGj45svHszBQGjwhueyDFU824zxNopHVnSs9hzhhoMFraUwTBMWZHZRcGHAWBTXhuNxlkxEe90Qx7K7yMnQHcFQ8Np+DbfhsDOHDOgvsgoxV7RaJg70fi1dUafCYeYOMqAvlufdxrSb54qVSkvZvl7PIQPaYtGsp6o2VsBAV+SV6A8oxUPWmTvXXgdPyodwG+ZSzbTxzPcCbzIyXgnGbiEjOXfRKMetIP4yg52QYR+mrMEnkkusIKhTmLJJIURMyEDhT9YzQU5MDyGKCBm254K8GBxCFBUybMgv1m4IIeVX/NnG/kYLA2r0VA72V5nxmvxr25AxZNigvz/r5YJczBU7cHR0a2IVNRhX6e+5MrJeW7rJfm6x/AsqyfJ9YO1L0CS/G/6POIiVgYNYGTiIlYFCBniCqqcYcxmVE6p4be9oEoWI5a83SsD1RvMNFa/1WPfZnWLu7nlPfClgtfon0CS3WL5VleiRFFqsCNKgzBT1oFOp0LWufA86lcyqNuhaV74BPsaq0jyx8L2I2+wRWFemhxwSV6Rx5faaVm5jPtvAi7iJtGJtu9/rtcAgLvHepGKPv1+RiAEXYd+TBe62JVrWZuUWMiAABmAYnvSG+MO2wu1x24viKDYwohUTQ9xvF7qmmH3vmdjdRfMVcmKiVW0g64KcvFhWldNmNf3inaFWtaEA63L/AX++MTOb0zaeAAAAAElFTkSuQmCC")
        $('#vehiculo_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHUSURBVHgB1ZRPMgNBFMa/N5OUiE2KYGmUYEYWcoQ4AW4wToATiBNgaRVOgJ0dllZmISYqwVhLqSwUqiTdukOi5c8kIanit5g/PW++r/v1ew38ZwzDiBD6gGmaRgl6Wj5r6DHTlrVaIv0ChCTAT3u2gtqsK8ICzlP57NVmTwxm4vF5XuaHnMhQxeXjr1MkU8IYnJo4w3ZVXPKrFcTMuQ0Qpb5G6DDvXi6rMQH8kGkznuYEu/rOAa/88rRSH9e1gaztwGA4LQSXVHEGlvQ8r1gfr8uLrIBIdPxgODriPRYK977iA+ETkZakOk6M27dZ97zZP3psdnaRaYFjsRsmSLOHo6N4LDyctRTXKPHtg6yY66tdtECDFkiKe+RrOpSaMufSUlANDIaGthrEAUetmKYGeTezThx76iAR2XoofDFpWRPyPWbFt9QN/QwqlsGW0IZamdZXxSdF4pUGsht+ZGwtd+3uoFMDH5NmnIqVL3QQ972Tc9nMSn26miFSY6NDGo6Ktiaiau5ct2UptzXwM5ENVXp9bpt3Fb3VB9ELRyPRMUPsUkJxWLvL587RBb6n6VsouC5uzoc2vJtsZh9d4mvgOU6xNBBcqJhwpNAvjEQiUm26P8c7rL+vwcaJMTQAAAAASUVORK5CYII=")

        $('#saber_mas_active').attr("src","data:image/png;base64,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")
        $('#saber_mas_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHUSURBVHgB1ZRPMgNBFMa/N5OUiE2KYGmUYEYWcoQ4AW4wToATiBNgaRVOgJ0dllZmISYqwVhLqSwUqiTdukOi5c8kIanit5g/PW++r/v1ew38ZwzDiBD6gGmaRgl6Wj5r6DHTlrVaIv0ChCTAT3u2gtqsK8ICzlP57NVmTwxm4vF5XuaHnMhQxeXjr1MkU8IYnJo4w3ZVXPKrFcTMuQ0Qpb5G6DDvXi6rMQH8kGkznuYEu/rOAa/88rRSH9e1gaztwGA4LQSXVHEGlvQ8r1gfr8uLrIBIdPxgODriPRYK977iA+ETkZakOk6M27dZ97zZP3psdnaRaYFjsRsmSLOHo6N4LDyctRTXKPHtg6yY66tdtECDFkiKe+RrOpSaMufSUlANDIaGthrEAUetmKYGeTezThx76iAR2XoofDFpWRPyPWbFt9QN/QwqlsGW0IZamdZXxSdF4pUGsht+ZGwtd+3uoFMDH5NmnIqVL3QQ972Tc9nMSn26miFSY6NDGo6Ktiaiau5ct2UptzXwM5ENVXp9bpt3Fb3VB9ELRyPRMUPsUkJxWLvL587RBb6n6VsouC5uzoc2vJtsZh9d4mvgOU6xNBBcqJhwpNAvjEQiUm26P8c7rL+vwcaJMTQAAAAASUVORK5CYII=")

        $('#accesorios_active').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEcAAABACAYAAABItWqnAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAOVSURBVHgB7ZvRcdpAEIb/PURmkpeog6iD4AqCK4hTQfCjjTFWBeAKBAbbj5AKQioI6YBUAKkgfvBTJuiyd4aMTY6zkUQkPPfNYONjkPCn02p3dQCOtdDySRRFPkqlAxAF2E3GYaMxRoZoOSwmEOUXX/lpgF2G0G7W6+fICKF/euU2dl2MQqId9XpVZISWI4je49kgDpARYvHbxzOBBF4jI7y1r0j5nXd1gyIj6A1/zgBbYq2cGPIsbJyMUWCifn8oQAG2hIBjLU6OBSfHgpNjIbUcVXbo0iMD9LaurwMUhFRyupfXLS47fqpHp385SCOpe3X1UXjlqZjH027/cqpKGuRMYjmcph9Axu3l31yk1eB5Z0iAFhHLIRe9S7lBqVweIGfSzJyKYWNVJMHzgtUhCaoiZ7INyCSSpu6m0zH37Dy5HClnhtEgWdwhU7E4Q84kl1Mujw2jPo/XsOmHIHq3OkaECXImsZzw6GjGs+fHvxuk1iazR13xYOglzeP4C3ImVcyJQUPDsK+6ik+5FGsx9654fyGacctzhJxJF5B//+rAHDgrWtDFRc30NjWzOv2ryCgGuiOQWaszDR5SEIbhDec7h4LEZ8PLgRClASd0LcnNbyljPgWFTyTfkr5MS/NGiSZh/XiIApD6Uq6nv4TtSAcqQWSBLUFoki1/4dMpFvQBBSGTPKfZqLcfEfQ4d2L2daAvCJklgUoQB+gQSZI3iW/xq5d7RRKjyDRDDk+OO3FJ7PF/+wlPkaSkyHifxVbDw8PC9atTBWQTi6NfiwYDH7e3VSFEVTfB5aKoJDmLwQleqTQq2kxZJXM5SxYzYbR47CSuE2jBybHg5FhwcixsLSA/Bt+tPONsmTPmbFd3kESNS5YaEsJFzUTG8254ejrMRY4qSLm1EaGA8MGqENeEfPD8XE4rLkibKDh88Jp5xZwKik/gArKF3ALyKgQZzqXcqG/MbRB1n+zhqjRVr8HcRFu/c6qYYmBh5Cgxm64G5aCpAvuDMSkwDesbbqfX0x39VdxpZcHJseDkWHByLDg5FpwcC06OBSfHgpNjwcmx4ORYcHIsODkWnBwLTo4FJ8eCk2PBybHg5FjQjVO+Q2hYvSgncktL7M3rAjffH9/drNz7MsmSmYRxdb1tSz4ZbhdZGuxUIfxPEuzP/IaA5QfIgOVpVeyvSOfDjZbDpnP/nkHR4Ds1Iy1nXqJDtdQVjjvYxVyI8z99Lwb0Af4GfQAAAABJRU5ErkJggg==")
        $('#accesorios_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHuSURBVHgB1ZS/T9tAFMffO9tBrWlLfihZGFpMFaVRvbYLUyYGdpQVmPMHZGJgh4UpE0t2JhaYycJgOXGIhIPEZAh4QJ7APu6AhJOxQwJBgs9g3T3ffb/3nt4dwGcml8upCO+ApmlZUKYqfDxxg/licYkGUEYENQj8ugwTYnBqCn+ZOHBxu92uTySDfD7/64ZIVYKY5fO+OB+/OQNeEp/CGnmc+7fBbrfzIP5mA61QXGYlKT9F8LDbsWrimlcbzOULFVbr0iBAwblWyFZ43dgGvLe/JdMVIPhfFKeKVHUMw4s0GHQA0vqJZZnDxNVUegMQ58T4LdLaqWGcR+2Rfv7+848oyjoSnEXEUjKToW6vZ8aJk5A475iuZe1BDESWkfet2g8gkjKvLxcUF6ozqdWwOKXU7rdjHNJV7+JoJpXJsgwGm/k48eXrQurH94brut58obCChCyKG5GCRxW56jqON9SAf9zLXuOZCcI0SHIpmc7MhsU5fkB37JZ5BC8g9QcxJglxLpzftNvNbRgBIk7sY2sr8IP9lzZRmWzCiEjhQFQmIvfvTLPZgBEhUcHYTNiF8hKJXRgDKe5HVCaUXagz0+zAGJBhP6enlBrv9Qd1cE5arQMYk6EGBntbVNbr3ISdvg7vha7rqqbrWfiI3AEhJL9Alv6sgAAAAABJRU5ErkJggg==")
        
        $('#cargador_active').attr("src","data:image/png;base64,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")
        $('#cargador_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHuSURBVHgB1ZS/T9tAFMffO9tBrWlLfihZGFpMFaVRvbYLUyYGdpQVmPMHZGJgh4UpE0t2JhaYycJgOXGIhIPEZAh4QJ7APu6AhJOxQwJBgs9g3T3ffb/3nt4dwGcml8upCO+ApmlZUKYqfDxxg/licYkGUEYENQj8ugwTYnBqCn+ZOHBxu92uTySDfD7/64ZIVYKY5fO+OB+/OQNeEp/CGnmc+7fBbrfzIP5mA61QXGYlKT9F8LDbsWrimlcbzOULFVbr0iBAwblWyFZ43dgGvLe/JdMVIPhfFKeKVHUMw4s0GHQA0vqJZZnDxNVUegMQ58T4LdLaqWGcR+2Rfv7+848oyjoSnEXEUjKToW6vZ8aJk5A475iuZe1BDESWkfet2g8gkjKvLxcUF6ozqdWwOKXU7rdjHNJV7+JoJpXJsgwGm/k48eXrQurH94brut58obCChCyKG5GCRxW56jqON9SAf9zLXuOZCcI0SHIpmc7MhsU5fkB37JZ5BC8g9QcxJglxLpzftNvNbRgBIk7sY2sr8IP9lzZRmWzCiEjhQFQmIvfvTLPZgBEhUcHYTNiF8hKJXRgDKe5HVCaUXagz0+zAGJBhP6enlBrv9Qd1cE5arQMYk6EGBntbVNbr3ISdvg7vha7rqqbrWfiI3AEhJL9Alv6sgAAAAABJRU5ErkJggg==")

        $('#ofertar_active').attr("src","assets/images/configurador/offer-svgrepo-degrad.png")
        $('#ofertar_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHUSURBVHgB1ZRPMgNBFMa/N5OUiE2KYGmUYEYWcoQ4AW4wToATiBNgaRVOgJ0dllZmISYqwVhLqSwUqiTdukOi5c8kIanit5g/PW++r/v1ew38ZwzDiBD6gGmaRgl6Wj5r6DHTlrVaIv0ChCTAT3u2gtqsK8ICzlP57NVmTwxm4vF5XuaHnMhQxeXjr1MkU8IYnJo4w3ZVXPKrFcTMuQ0Qpb5G6DDvXi6rMQH8kGkznuYEu/rOAa/88rRSH9e1gaztwGA4LQSXVHEGlvQ8r1gfr8uLrIBIdPxgODriPRYK977iA+ETkZakOk6M27dZ97zZP3psdnaRaYFjsRsmSLOHo6N4LDyctRTXKPHtg6yY66tdtECDFkiKe+RrOpSaMufSUlANDIaGthrEAUetmKYGeTezThx76iAR2XoofDFpWRPyPWbFt9QN/QwqlsGW0IZamdZXxSdF4pUGsht+ZGwtd+3uoFMDH5NmnIqVL3QQ972Tc9nMSn26miFSY6NDGo6Ktiaiau5ct2UptzXwM5ENVXp9bpt3Fb3VB9ELRyPRMUPsUkJxWLvL587RBb6n6VsouC5uzoc2vJtsZh9d4mvgOU6xNBBcqJhwpNAvjEQiUm26P8c7rL+vwcaJMTQAAAAASUVORK5CYII=")
        
        
        $('#paso2').show();
        $('#paso1').hide();
        $('#paso3').hide();
        $('#paso4').hide();
        $('#paso5').hide();
        $('#btn-step1').hide();
        $('#btn-step2').show();
        $('#btn-step3').hide();
        $('#btn-step4').hide();
        $('#btn-step5').hide();
        var modelName = $('.img-wrap.select-active .desc-title').text();        
        actualizarDatosTextoPorIndice(modelName);
    });

    $('#accesorios').click(function(){
        $('#accesorios').addClass('select');
        $('#vehiculo').removeClass('select');
        $('#saber_mas').removeClass('select');
        $('#cargador').removeClass('select');
        $('#oferta').removeClass('select');
        $('#vehiculo_active').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEsAAAA5CAYAAAB+pNYgAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAVNSURBVHgB7ZtffuI2EMdH4k/btA8cwbkBOUHJCbo5wcLjlrDEJ1g4gSFA87jZEyQ5QcgJwp6g9AT1434IljrjGAK27Niyu5VTvp9PPgHJGPvHjDQzkgEOHPg3YFAAjuNYrFb7zCQ0gbEGGIoEOZdPTx3btpegQW6xSCheq9/jSwvKwVI8rU51BOOQl2ptAOURirAq6AWgQS6xnMvLNmfsPZQMCazlTKcXkBFtNyyh+4Vx0R1PsrhjFXSJcT/G4NYTYgwGwYG/Q7Poh5ob+GPf4P8TSImWZfnuxytRv2dsKTg7tT98WIJBoBc0eP2HR5DSCvcJKYZ2rzdIc56tWM7VlQXfvrloli689sW1+iMorEow6Njd7jUYiDOZtDjj96o+FOwUBZsnfh7veyvWaPrHPQPZkgALfLuQT6uhyp/xOAePiwyO6H7XH7vdDhiMM5kNOINPiq5lMH7tGQqNy1CtX+C9/YZCWZHZEBub+NdG6/lzNJ06+182aamEIvfzOB+C4di97gCejSEMBdVbEcmKyChIAxS3zwIviliW4kQLCuLoRRndLwwNN9wTdB+RTIPcEdbrRTDLN8P9aeKsJgZxN7z+I80mVriT3K8sQhE0+QhgSi/AMe1znFB+P6SAgjiQYqDocsvgfmHs899HDNhc0WVBjFDEViz5809naIZnoPZpJei2Q9PChLR4FUaTkZvqYAkPpI0yzhpPZiNFEBc5Qb/XbUGJcWazNpeQnCdiHNYP4jClG6IIFzTDJZzCFVXehpJDYy1lHLEHoAb9nYA1dswSQn6J7WNgl9X9wnirVSfOMFCDu933SjdMitLR/ca+5b0hEqL7vWRbbVnV2ghUQlHu98vRAN4YfqqDRqDoauzWviJiUZ0nrkblJ8mdTroZpGSI9Wqgcke/9jWZDOj1nhv6Napq7VFVR8cwwf54fj6CN0xiss3gZM+y/OhVJRQlyW9cKILcUUhQR/cSbrZijWdXlEhakaNKkiQXRVKy/RLBS2USDQLkWZowwa+HGQ7N8mmOExVOmUxkbE6sOiTVqPwvrlYxj+LvgnpPA6fZ49eKh/8l4+nsb/znYs1uLqX4klTww9rXiIeymMQaPNbS/1KeaDZrciGj45svHszBQGjwhueyDFU824zxNopHVnSs9hzhhoMFraUwTBMWZHZRcGHAWBTXhuNxlkxEe90Qx7K7yMnQHcFQ8Np+DbfhsDOHDOgvsgoxV7RaJg70fi1dUafCYeYOMqAvlufdxrSb54qVSkvZvl7PIQPaYtGsp6o2VsBAV+SV6A8oxUPWmTvXXgdPyodwG+ZSzbTxzPcCbzIyXgnGbiEjOXfRKMetIP4yg52QYR+mrMEnkkusIKhTmLJJIURMyEDhT9YzQU5MDyGKCBm254K8GBxCFBUybMgv1m4IIeVX/NnG/kYLA2r0VA72V5nxmvxr25AxZNigvz/r5YJczBU7cHR0a2IVNRhX6e+5MrJeW7rJfm6x/AsqyfJ9YO1L0CS/G/6POIiVgYNYGTiIlYFCBniCqqcYcxmVE6p4be9oEoWI5a83SsD1RvMNFa/1WPfZnWLu7nlPfClgtfon0CS3WL5VleiRFFqsCNKgzBT1oFOp0LWufA86lcyqNuhaV74BPsaq0jyx8L2I2+wRWFemhxwSV6Rx5faaVm5jPtvAi7iJtGJtu9/rtcAgLvHepGKPv1+RiAEXYd+TBe62JVrWZuUWMiAABmAYnvSG+MO2wu1x24viKDYwohUTQ9xvF7qmmH3vmdjdRfMVcmKiVW0g64KcvFhWldNmNf3inaFWtaEA63L/AX++MTOb0zaeAAAAAElFTkSuQmCC")
        $('#vehiculo_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHUSURBVHgB1ZRPMgNBFMa/N5OUiE2KYGmUYEYWcoQ4AW4wToATiBNgaRVOgJ0dllZmISYqwVhLqSwUqiTdukOi5c8kIanit5g/PW++r/v1ew38ZwzDiBD6gGmaRgl6Wj5r6DHTlrVaIv0ChCTAT3u2gtqsK8ICzlP57NVmTwxm4vF5XuaHnMhQxeXjr1MkU8IYnJo4w3ZVXPKrFcTMuQ0Qpb5G6DDvXi6rMQH8kGkznuYEu/rOAa/88rRSH9e1gaztwGA4LQSXVHEGlvQ8r1gfr8uLrIBIdPxgODriPRYK977iA+ETkZakOk6M27dZ97zZP3psdnaRaYFjsRsmSLOHo6N4LDyctRTXKPHtg6yY66tdtECDFkiKe+RrOpSaMufSUlANDIaGthrEAUetmKYGeTezThx76iAR2XoofDFpWRPyPWbFt9QN/QwqlsGW0IZamdZXxSdF4pUGsht+ZGwtd+3uoFMDH5NmnIqVL3QQ972Tc9nMSn26miFSY6NDGo6Ktiaiau5ct2UptzXwM5ENVXp9bpt3Fb3VB9ELRyPRMUPsUkJxWLvL587RBb6n6VsouC5uzoc2vJtsZh9d4mvgOU6xNBBcqJhwpNAvjEQiUm26P8c7rL+vwcaJMTQAAAAASUVORK5CYII=")

        $('#saber_mas_active').attr("src","data:image/png;base64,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")
        $('#saber_mas_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHuSURBVHgB1ZS/T9tAFMffO9tBrWlLfihZGFpMFaVRvbYLUyYGdpQVmPMHZGJgh4UpE0t2JhaYycJgOXGIhIPEZAh4QJ7APu6AhJOxQwJBgs9g3T3ffb/3nt4dwGcml8upCO+ApmlZUKYqfDxxg/licYkGUEYENQj8ugwTYnBqCn+ZOHBxu92uTySDfD7/64ZIVYKY5fO+OB+/OQNeEp/CGnmc+7fBbrfzIP5mA61QXGYlKT9F8LDbsWrimlcbzOULFVbr0iBAwblWyFZ43dgGvLe/JdMVIPhfFKeKVHUMw4s0GHQA0vqJZZnDxNVUegMQ58T4LdLaqWGcR+2Rfv7+848oyjoSnEXEUjKToW6vZ8aJk5A475iuZe1BDESWkfet2g8gkjKvLxcUF6ozqdWwOKXU7rdjHNJV7+JoJpXJsgwGm/k48eXrQurH94brut58obCChCyKG5GCRxW56jqON9SAf9zLXuOZCcI0SHIpmc7MhsU5fkB37JZ5BC8g9QcxJglxLpzftNvNbRgBIk7sY2sr8IP9lzZRmWzCiEjhQFQmIvfvTLPZgBEhUcHYTNiF8hKJXRgDKe5HVCaUXagz0+zAGJBhP6enlBrv9Qd1cE5arQMYk6EGBntbVNbr3ISdvg7vha7rqqbrWfiI3AEhJL9Alv6sgAAAAABJRU5ErkJggg==")

        $('#accesorios_active').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEcAAABACAYAAABItWqnAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAOiSURBVHgB7ZthUtpAFIDfC6Gt+qPcoJkBp0HsFE9QPEHtCYonUE8gnkB7AugJSk8g3iCdWsgPGOIJ6r9OW8Lr2wAzHQirJMtkcfabCcbNuMjH7tu3uwmAYSk4O3Ecp5B/sX1EfAobybjT9/0OKCSS47quE6J1TYAObDJEjb7fvQBFWOIlBGxsvBgBYqPkujVQRCSHLOs9PBEIrSNQhDWpEQrwVCB4CYqwl15B+MZ9+B40BgFfrXMAWS5nHJ6qjv6q2XUrLTbkwJqwwLAUI0eCkSPByJGQWo6YdogDFBDVxdk6aEIqOaW9/XN7a+enOIruXtNxqoklFd3KR3t7Z2hjblgs7w11kJRYTrH85kjMZWa/I2LdfvHnFBIg5naI0Jolo5y/ODbkmpAxieUghdWY4hokYAS2s/gGyepSidqAjJgodSfEuO6YeXaevOUABDHFTpK4Y9EobrIYQMYklpPjxaWY4oL9/HcdVgXx3XwRIXiQMYnl+L4f8I+7xRqt81VajxjxYteSaPwVMiZdzEFsxZQW7K2/148ZioWY/0e8GTzTDga9XhsyJpWc0TP7ioNPXOCs5njZlXOfetzfiWSvVK5cxomJIFK21JkGG1IQeN495zvHCOMv89dErsIvTU7ouHVAhwP4HREVEK23DwzT3sDvtkADUskRDHrf29w9LvjbPo+7PpVUj84RpXWJ7hRS/gNogpI8p9+9bfAnT9UVpmIOA98LQBOUJYGRIICzJTHoAegm/JU/0EmMQGmG3O/9uLLH+QPuPJ+5JT1CEt1wQnPY73VrQeBpt16dOubM40++/brIdXJbYY13xWo4WQSPch8OygEHZW9EYTuY5EraolzOjGlLaE+PjcSsBEowciQYORKMHAlrC8gPwXOrUx7FTtJs51JMmViu5brrkByPR9RPYgqTiZxdnpDyB7sk0JIqC26WXpcLmXQrsvAENEf8j9nEHIIqaI6YMJuALCGzgBzDGc+zVls3RhL7ZHN3pYn5mtWAVUASLflyvlgfORR6q94PtOtW6jS3REQEw4F/24EVKLn7QtBCuelWEowcCUaOBCNHgpEjwciRYORIMHIkGDkSjBwJRo4EI0eCkSPByJFg5EgwciQYORKMHAlGjoRoBZZ3CGP218jjBe/13FAUe8NkgvezeItn7slmAgqQMIBVwKiO6mIxLJNjmHQrzP4hDA25nz10n/lzBrrBWz7tSI5N+WPU4CkVXYhu+x3nL/4BV7QOJ5DncTYAAAAASUVORK5CYII=")
        $('#accesorios_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHUSURBVHgB1ZRPMgNBFMa/N5OUiE2KYGmUYEYWcoQ4AW4wToATiBNgaRVOgJ0dllZmISYqwVhLqSwUqiTdukOi5c8kIanit5g/PW++r/v1ew38ZwzDiBD6gGmaRgl6Wj5r6DHTlrVaIv0ChCTAT3u2gtqsK8ICzlP57NVmTwxm4vF5XuaHnMhQxeXjr1MkU8IYnJo4w3ZVXPKrFcTMuQ0Qpb5G6DDvXi6rMQH8kGkznuYEu/rOAa/88rRSH9e1gaztwGA4LQSXVHEGlvQ8r1gfr8uLrIBIdPxgODriPRYK977iA+ETkZakOk6M27dZ97zZP3psdnaRaYFjsRsmSLOHo6N4LDyctRTXKPHtg6yY66tdtECDFkiKe+RrOpSaMufSUlANDIaGthrEAUetmKYGeTezThx76iAR2XoofDFpWRPyPWbFt9QN/QwqlsGW0IZamdZXxSdF4pUGsht+ZGwtd+3uoFMDH5NmnIqVL3QQ972Tc9nMSn26miFSY6NDGo6Ktiaiau5ct2UptzXwM5ENVXp9bpt3Fb3VB9ELRyPRMUPsUkJxWLvL587RBb6n6VsouC5uzoc2vJtsZh9d4mvgOU6xNBBcqJhwpNAvjEQiUm26P8c7rL+vwcaJMTQAAAAASUVORK5CYII=")
        
        $('#cargador_active').attr("src","data:image/png;base64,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")
        $('#cargador_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHuSURBVHgB1ZS/T9tAFMffO9tBrWlLfihZGFpMFaVRvbYLUyYGdpQVmPMHZGJgh4UpE0t2JhaYycJgOXGIhIPEZAh4QJ7APu6AhJOxQwJBgs9g3T3ffb/3nt4dwGcml8upCO+ApmlZUKYqfDxxg/licYkGUEYENQj8ugwTYnBqCn+ZOHBxu92uTySDfD7/64ZIVYKY5fO+OB+/OQNeEp/CGnmc+7fBbrfzIP5mA61QXGYlKT9F8LDbsWrimlcbzOULFVbr0iBAwblWyFZ43dgGvLe/JdMVIPhfFKeKVHUMw4s0GHQA0vqJZZnDxNVUegMQ58T4LdLaqWGcR+2Rfv7+848oyjoSnEXEUjKToW6vZ8aJk5A475iuZe1BDESWkfet2g8gkjKvLxcUF6ozqdWwOKXU7rdjHNJV7+JoJpXJsgwGm/k48eXrQurH94brut58obCChCyKG5GCRxW56jqON9SAf9zLXuOZCcI0SHIpmc7MhsU5fkB37JZ5BC8g9QcxJglxLpzftNvNbRgBIk7sY2sr8IP9lzZRmWzCiEjhQFQmIvfvTLPZgBEhUcHYTNiF8hKJXRgDKe5HVCaUXagz0+zAGJBhP6enlBrv9Qd1cE5arQMYk6EGBntbVNbr3ISdvg7vha7rqqbrWfiI3AEhJL9Alv6sgAAAAABJRU5ErkJggg==")
        
        $('#ofertar_active').attr("src","assets/images/configurador/offer-svgrepo-degrad.png")
        $('#ofertar_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHUSURBVHgB1ZRPMgNBFMa/N5OUiE2KYGmUYEYWcoQ4AW4wToATiBNgaRVOgJ0dllZmISYqwVhLqSwUqiTdukOi5c8kIanit5g/PW++r/v1ew38ZwzDiBD6gGmaRgl6Wj5r6DHTlrVaIv0ChCTAT3u2gtqsK8ICzlP57NVmTwxm4vF5XuaHnMhQxeXjr1MkU8IYnJo4w3ZVXPKrFcTMuQ0Qpb5G6DDvXi6rMQH8kGkznuYEu/rOAa/88rRSH9e1gaztwGA4LQSXVHEGlvQ8r1gfr8uLrIBIdPxgODriPRYK977iA+ETkZakOk6M27dZ97zZP3psdnaRaYFjsRsmSLOHo6N4LDyctRTXKPHtg6yY66tdtECDFkiKe+RrOpSaMufSUlANDIaGthrEAUetmKYGeTezThx76iAR2XoofDFpWRPyPWbFt9QN/QwqlsGW0IZamdZXxSdF4pUGsht+ZGwtd+3uoFMDH5NmnIqVL3QQ972Tc9nMSn26miFSY6NDGo6Ktiaiau5ct2UptzXwM5ENVXp9bpt3Fb3VB9ELRyPRMUPsUkJxWLvL587RBb6n6VsouC5uzoc2vJtsZh9d4mvgOU6xNBBcqJhwpNAvjEQiUm26P8c7rL+vwcaJMTQAAAAASUVORK5CYII=")

        $('#paso3').show();
        $('#paso1').hide();
        $('#paso2').hide();
        $('#paso4').hide();
        $('#paso5').hide();

        $('#btn-step1').hide();
        $('#btn-step2').hide();
        $('#btn-step3').show();
        $('#btn-step4').hide();
        $('#btn-step5').hide();
    });

    $('#cargador').click(function(){
        $('#cargador').addClass('select');
        $('#vehiculo').removeClass('select');
        $('#saber_mas').removeClass('select');
        $('#accesorios').removeClass('select');
        $('#oferta').removeClass('select');
        $('#vehiculo_active').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEsAAAA5CAYAAAB+pNYgAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAVNSURBVHgB7ZtffuI2EMdH4k/btA8cwbkBOUHJCbo5wcLjlrDEJ1g4gSFA87jZEyQ5QcgJwp6g9AT1434IljrjGAK27Niyu5VTvp9PPgHJGPvHjDQzkgEOHPg3YFAAjuNYrFb7zCQ0gbEGGIoEOZdPTx3btpegQW6xSCheq9/jSwvKwVI8rU51BOOQl2ptAOURirAq6AWgQS6xnMvLNmfsPZQMCazlTKcXkBFtNyyh+4Vx0R1PsrhjFXSJcT/G4NYTYgwGwYG/Q7Poh5ob+GPf4P8TSImWZfnuxytRv2dsKTg7tT98WIJBoBc0eP2HR5DSCvcJKYZ2rzdIc56tWM7VlQXfvrloli689sW1+iMorEow6Njd7jUYiDOZtDjj96o+FOwUBZsnfh7veyvWaPrHPQPZkgALfLuQT6uhyp/xOAePiwyO6H7XH7vdDhiMM5kNOINPiq5lMH7tGQqNy1CtX+C9/YZCWZHZEBub+NdG6/lzNJ06+182aamEIvfzOB+C4di97gCejSEMBdVbEcmKyChIAxS3zwIviliW4kQLCuLoRRndLwwNN9wTdB+RTIPcEdbrRTDLN8P9aeKsJgZxN7z+I80mVriT3K8sQhE0+QhgSi/AMe1znFB+P6SAgjiQYqDocsvgfmHs899HDNhc0WVBjFDEViz5809naIZnoPZpJei2Q9PChLR4FUaTkZvqYAkPpI0yzhpPZiNFEBc5Qb/XbUGJcWazNpeQnCdiHNYP4jClG6IIFzTDJZzCFVXehpJDYy1lHLEHoAb9nYA1dswSQn6J7WNgl9X9wnirVSfOMFCDu933SjdMitLR/ca+5b0hEqL7vWRbbVnV2ghUQlHu98vRAN4YfqqDRqDoauzWviJiUZ0nrkblJ8mdTroZpGSI9Wqgcke/9jWZDOj1nhv6Napq7VFVR8cwwf54fj6CN0xiss3gZM+y/OhVJRQlyW9cKILcUUhQR/cSbrZijWdXlEhakaNKkiQXRVKy/RLBS2USDQLkWZowwa+HGQ7N8mmOExVOmUxkbE6sOiTVqPwvrlYxj+LvgnpPA6fZ49eKh/8l4+nsb/znYs1uLqX4klTww9rXiIeymMQaPNbS/1KeaDZrciGj45svHszBQGjwhueyDFU824zxNopHVnSs9hzhhoMFraUwTBMWZHZRcGHAWBTXhuNxlkxEe90Qx7K7yMnQHcFQ8Np+DbfhsDOHDOgvsgoxV7RaJg70fi1dUafCYeYOMqAvlufdxrSb54qVSkvZvl7PIQPaYtGsp6o2VsBAV+SV6A8oxUPWmTvXXgdPyodwG+ZSzbTxzPcCbzIyXgnGbiEjOXfRKMetIP4yg52QYR+mrMEnkkusIKhTmLJJIURMyEDhT9YzQU5MDyGKCBm254K8GBxCFBUybMgv1m4IIeVX/NnG/kYLA2r0VA72V5nxmvxr25AxZNigvz/r5YJczBU7cHR0a2IVNRhX6e+5MrJeW7rJfm6x/AsqyfJ9YO1L0CS/G/6POIiVgYNYGTiIlYFCBniCqqcYcxmVE6p4be9oEoWI5a83SsD1RvMNFa/1WPfZnWLu7nlPfClgtfon0CS3WL5VleiRFFqsCNKgzBT1oFOp0LWufA86lcyqNuhaV74BPsaq0jyx8L2I2+wRWFemhxwSV6Rx5faaVm5jPtvAi7iJtGJtu9/rtcAgLvHepGKPv1+RiAEXYd+TBe62JVrWZuUWMiAABmAYnvSG+MO2wu1x24viKDYwohUTQ9xvF7qmmH3vmdjdRfMVcmKiVW0g64KcvFhWldNmNf3inaFWtaEA63L/AX++MTOb0zaeAAAAAElFTkSuQmCC")
        $('#vehiculo_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHUSURBVHgB1ZRPMgNBFMa/N5OUiE2KYGmUYEYWcoQ4AW4wToATiBNgaRVOgJ0dllZmISYqwVhLqSwUqiTdukOi5c8kIanit5g/PW++r/v1ew38ZwzDiBD6gGmaRgl6Wj5r6DHTlrVaIv0ChCTAT3u2gtqsK8ICzlP57NVmTwxm4vF5XuaHnMhQxeXjr1MkU8IYnJo4w3ZVXPKrFcTMuQ0Qpb5G6DDvXi6rMQH8kGkznuYEu/rOAa/88rRSH9e1gaztwGA4LQSXVHEGlvQ8r1gfr8uLrIBIdPxgODriPRYK977iA+ETkZakOk6M27dZ97zZP3psdnaRaYFjsRsmSLOHo6N4LDyctRTXKPHtg6yY66tdtECDFkiKe+RrOpSaMufSUlANDIaGthrEAUetmKYGeTezThx76iAR2XoofDFpWRPyPWbFt9QN/QwqlsGW0IZamdZXxSdF4pUGsht+ZGwtd+3uoFMDH5NmnIqVL3QQ972Tc9nMSn26miFSY6NDGo6Ktiaiau5ct2UptzXwM5ENVXp9bpt3Fb3VB9ELRyPRMUPsUkJxWLvL587RBb6n6VsouC5uzoc2vJtsZh9d4mvgOU6xNBBcqJhwpNAvjEQiUm26P8c7rL+vwcaJMTQAAAAASUVORK5CYII=")

        $('#saber_mas_active').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAE4AAAA5CAYAAACYjR1kAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAbrSURBVHgB7VvtWdtIEJ5ZWVyOXJ4jFZxTwZkKYlcQroLAzwQCcQWYCoSDnfyMrwJIBTgVnFMBvg7892y0ezNry0HSrixbazkE3ufhAVYflt+dmZ15ZwXwiEeUCYQNIwiCHahUaqBUDT3vT1BQo+GdxGkjADVSCr8ByD7c3g6azeYQNoiNERdcXNQR8RSZKMSdZa9XAAMlwzaEYX8TJJZOXPDhw74Q3in9WQVHIBJ7ajI+K5PA0ohjCxMoAvqzBuvBUMrwrHl83IMSUApx552PAYJ6DyVgZn1kfM0RrBFrJY4DP/r+JQLWF56s1Dd6moGk2AVSxr80YlUgUiwUtHioKizGUE7GjXW67tqII9Kqwt+6hqxYpuCrRHUFT5/2mgcHuSwk6HZrQpH1oni5gMS1krcW4haShjigeNRsvnvXhwJoX3Rb9A1OIJ2+RFgbec6JY/ck0v4BG2kK2ifvDp3Fu+DTp6oI5SXYFx0mb9d1zBPgGhX/HMykjaSSDZekMZpv3gxPjg53aULOLKdUPX8rAMdwSpzO0RBfGw6NJEKjqGtmgSakZSOPVtr9oNNxOmHOXDUjrk1JOzwcQAmguHc+i3uQeo7J+IUrl3VncRW/BQYXpfztrCzSGBwKKP3pGw5xanQKjuCEOG1tBhdFhN7x0dE5lIzQwwPQwkDieQDfa1HBAdxY3NTa4kAchkKcwQbAC4YENH92peIk1jkhjqztZXJMsovSF4ANoXn09tzkslQvn4ADFCaOi3dIxjayNoprPdgwQlR/G4Z3Zs9cCA4sTuwlR2hB6MOPgPH4CgyxzvTMy6IwcQIh5aYhZQVQEO3up9N2t1toFeTUg0LGl+S46ZmXxUp5HJc5MJnUAb2aSOdMI8rkn0MBMGmgZAumT9g6OTxceZGZCaefk+OU0z0vktNV8p6ol3HP20chXmEo6yA884lKfoMCiJGm7wctsjxYmTzf70Mo0+NbW1VgCWtF5HJVLldExb+hmQsWaWsSxMoPkyItwpS8ldzWurJLWYUCyCSOE9vzTudaAAa5GyqohrACrKRFKEAe6Xb/GsYKJcJW4oi0GteeudTbu0iqtzmwkLQIRchLQohCxBljnCat4nPBnnVz7nV+lUoNaPaG81GOKUsgN2kRVoh5CsUNpUh/xAeVW+JmKgcLg+YbU3LLVQFsb1/llbttWJq0CEUXDAeIpSOL1Fuataaron1l0uIPlCtVoS4bhRxVTwwPJPU8KLbw5A/IdYfLqDgxi0P/F4ofxgYIq7d/uRIinZDGKGZ5nIPW5mGe1M52pzukX/08ze354sAuaul9OlVvM0mjMGDU0tgy6JjxGpcLBnkaueA+ed0N3zNLgvq+qpqkIQKR1nQlRC4iTQpshCBTqYMScMPHSiJvfk8OW2xQpsOauCwh0pXKkYe0LBlKa2xlk0cWyCkZ93KTB6YWV9kyinuuhEjdKClAWoQ85HFtmh6WVOizxJT44RDAOwiyURUKLpOWpxcHk1qgrc2VEDmZ9MDfYouuJT4kN2kR+FwSGRpCwnWqk0+Nbnj27Cp1zYJMQIsWUtapQjq17A6YWl4QzPuzYhYAU6YYSvkFHEHLO9RRh7tF9Qqkze9nsjzeHbD9a2OV3JLvxyFJjv/j/qxNEqveld2F3g1pwu1tHxwiRl4B0ub3u0teAdKSz6gb5pb+LMvu0UorLKY5XMc2qYi8oqTN7zcjzwVpdzFtbptl98jqKryFKnVYpVMCV5hNiLMvua6GkLydvKe49goSpSdZHcfqlvu9Iz8JtHeY411Vl6bGq1D8Do8gfxQ983ilLmKS0Hc46Xbfd+gwYBFBKXVBU7yputoqcN/BWl5qkLfWktmZ61AyR3iEFcJmjh6ik60C9x2kGKU9j7xULw4SMFWmKOo12JSBB4Z0gUDrwmxVlVemKzzf/wwPGMHFxZ7xAKnFmjgWKU0CorY6x1tA7xMQvRPDoJbY53lcqEJzfUY9VRe7e+4bWJ4y9CnmG4rmxGlp3KIMUJlx2f748TU8EEyFXWHcqR5plLHKQd6OWxaRcAek6q1BYf3hEDXijTsXyLCi2jhGnK7PFsnTne6NSWW97+CEnw3D2h5lKey37db8X+NN9PtSkN3JV2qkBPZVGEYdqOUVj+mbzrHraDHqUVyNhQWFcKWkLLznzoAdltX4zWyUai9jf8xIemL3rhJj3ALBqwbJybtCqmvri2b0IahgD4W38u5G+eTJC0gSrqgETEyn/hwsvovSCP4sBbpXYMG0PZqQr6yyUiQSWt4ZWCPMOeWGYH25JVOPY/KOj9426OIDa9xzDFtOWTr4lVB2T0tPOZeQqRsZ2vpUswwC9QseJU1UCvodWjgg+byepS7/D2TVfPTty5IPAAAAAElFTkSuQmCC")
        $('#saber_mas_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHuSURBVHgB1ZS/T9tAFMffO9tBrWlLfihZGFpMFaVRvbYLUyYGdpQVmPMHZGJgh4UpE0t2JhaYycJgOXGIhIPEZAh4QJ7APu6AhJOxQwJBgs9g3T3ffb/3nt4dwGcml8upCO+ApmlZUKYqfDxxg/licYkGUEYENQj8ugwTYnBqCn+ZOHBxu92uTySDfD7/64ZIVYKY5fO+OB+/OQNeEp/CGnmc+7fBbrfzIP5mA61QXGYlKT9F8LDbsWrimlcbzOULFVbr0iBAwblWyFZ43dgGvLe/JdMVIPhfFKeKVHUMw4s0GHQA0vqJZZnDxNVUegMQ58T4LdLaqWGcR+2Rfv7+848oyjoSnEXEUjKToW6vZ8aJk5A475iuZe1BDESWkfet2g8gkjKvLxcUF6ozqdWwOKXU7rdjHNJV7+JoJpXJsgwGm/k48eXrQurH94brut58obCChCyKG5GCRxW56jqON9SAf9zLXuOZCcI0SHIpmc7MhsU5fkB37JZ5BC8g9QcxJglxLpzftNvNbRgBIk7sY2sr8IP9lzZRmWzCiEjhQFQmIvfvTLPZgBEhUcHYTNiF8hKJXRgDKe5HVCaUXagz0+zAGJBhP6enlBrv9Qd1cE5arQMYk6EGBntbVNbr3ISdvg7vha7rqqbrWfiI3AEhJL9Alv6sgAAAAABJRU5ErkJggg==")

        $('#accesorios_active').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEcAAABACAYAAABItWqnAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAOVSURBVHgB7ZvRcdpAEIb/PURmkpeog6iD4AqCK4hTQfCjjTFWBeAKBAbbj5AKQioI6YBUAKkgfvBTJuiyd4aMTY6zkUQkPPfNYONjkPCn02p3dQCOtdDySRRFPkqlAxAF2E3GYaMxRoZoOSwmEOUXX/lpgF2G0G7W6+fICKF/euU2dl2MQqId9XpVZISWI4je49kgDpARYvHbxzOBBF4jI7y1r0j5nXd1gyIj6A1/zgBbYq2cGPIsbJyMUWCifn8oQAG2hIBjLU6OBSfHgpNjIbUcVXbo0iMD9LaurwMUhFRyupfXLS47fqpHp385SCOpe3X1UXjlqZjH027/cqpKGuRMYjmcph9Axu3l31yk1eB5Z0iAFhHLIRe9S7lBqVweIGfSzJyKYWNVJMHzgtUhCaoiZ7INyCSSpu6m0zH37Dy5HClnhtEgWdwhU7E4Q84kl1Mujw2jPo/XsOmHIHq3OkaECXImsZzw6GjGs+fHvxuk1iazR13xYOglzeP4C3ImVcyJQUPDsK+6ik+5FGsx9654fyGacctzhJxJF5B//+rAHDgrWtDFRc30NjWzOv2ryCgGuiOQWaszDR5SEIbhDec7h4LEZ8PLgRClASd0LcnNbyljPgWFTyTfkr5MS/NGiSZh/XiIApD6Uq6nv4TtSAcqQWSBLUFoki1/4dMpFvQBBSGTPKfZqLcfEfQ4d2L2daAvCJklgUoQB+gQSZI3iW/xq5d7RRKjyDRDDk+OO3FJ7PF/+wlPkaSkyHifxVbDw8PC9atTBWQTi6NfiwYDH7e3VSFEVTfB5aKoJDmLwQleqTQq2kxZJXM5SxYzYbR47CSuE2jBybHg5FhwcixsLSA/Bt+tPONsmTPmbFd3kESNS5YaEsJFzUTG8254ejrMRY4qSLm1EaGA8MGqENeEfPD8XE4rLkibKDh88Jp5xZwKik/gArKF3ALyKgQZzqXcqG/MbRB1n+zhqjRVr8HcRFu/c6qYYmBh5Cgxm64G5aCpAvuDMSkwDesbbqfX0x39VdxpZcHJseDkWHByLDg5FpwcC06OBSfHgpNjwcmx4ORYcHIsODkWnBwLTo4FJ8eCk2PBybHg5FjQjVO+Q2hYvSgncktL7M3rAjffH9/drNz7MsmSmYRxdb1tSz4ZbhdZGuxUIfxPEuzP/IaA5QfIgOVpVeyvSOfDjZbDpnP/nkHR4Ds1Iy1nXqJDtdQVjjvYxVyI8z99Lwb0Af4GfQAAAABJRU5ErkJggg==")
        $('#accesorios_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHuSURBVHgB1ZS/T9tAFMffO9tBrWlLfihZGFpMFaVRvbYLUyYGdpQVmPMHZGJgh4UpE0t2JhaYycJgOXGIhIPEZAh4QJ7APu6AhJOxQwJBgs9g3T3ffb/3nt4dwGcml8upCO+ApmlZUKYqfDxxg/licYkGUEYENQj8ugwTYnBqCn+ZOHBxu92uTySDfD7/64ZIVYKY5fO+OB+/OQNeEp/CGnmc+7fBbrfzIP5mA61QXGYlKT9F8LDbsWrimlcbzOULFVbr0iBAwblWyFZ43dgGvLe/JdMVIPhfFKeKVHUMw4s0GHQA0vqJZZnDxNVUegMQ58T4LdLaqWGcR+2Rfv7+848oyjoSnEXEUjKToW6vZ8aJk5A475iuZe1BDESWkfet2g8gkjKvLxcUF6ozqdWwOKXU7rdjHNJV7+JoJpXJsgwGm/k48eXrQurH94brut58obCChCyKG5GCRxW56jqON9SAf9zLXuOZCcI0SHIpmc7MhsU5fkB37JZ5BC8g9QcxJglxLpzftNvNbRgBIk7sY2sr8IP9lzZRmWzCiEjhQFQmIvfvTLPZgBEhUcHYTNiF8hKJXRgDKe5HVCaUXagz0+zAGJBhP6enlBrv9Qd1cE5arQMYk6EGBntbVNbr3ISdvg7vha7rqqbrWfiI3AEhJL9Alv6sgAAAAABJRU5ErkJggg==")

        $('#ofertar_active').attr("src","assets/images/configurador/offer-svgrepo-degrad.png")
        $('#ofertar_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHUSURBVHgB1ZRPMgNBFMa/N5OUiE2KYGmUYEYWcoQ4AW4wToATiBNgaRVOgJ0dllZmISYqwVhLqSwUqiTdukOi5c8kIanit5g/PW++r/v1ew38ZwzDiBD6gGmaRgl6Wj5r6DHTlrVaIv0ChCTAT3u2gtqsK8ICzlP57NVmTwxm4vF5XuaHnMhQxeXjr1MkU8IYnJo4w3ZVXPKrFcTMuQ0Qpb5G6DDvXi6rMQH8kGkznuYEu/rOAa/88rRSH9e1gaztwGA4LQSXVHEGlvQ8r1gfr8uLrIBIdPxgODriPRYK977iA+ETkZakOk6M27dZ97zZP3psdnaRaYFjsRsmSLOHo6N4LDyctRTXKPHtg6yY66tdtECDFkiKe+RrOpSaMufSUlANDIaGthrEAUetmKYGeTezThx76iAR2XoofDFpWRPyPWbFt9QN/QwqlsGW0IZamdZXxSdF4pUGsht+ZGwtd+3uoFMDH5NmnIqVL3QQ972Tc9nMSn26miFSY6NDGo6Ktiaiau5ct2UptzXwM5ENVXp9bpt3Fb3VB9ELRyPRMUPsUkJxWLvL587RBb6n6VsouC5uzoc2vJtsZh9d4mvgOU6xNBBcqJhwpNAvjEQiUm26P8c7rL+vwcaJMTQAAAAASUVORK5CYII=")

        
        $('#cargador_active').attr("src","data:image/png;base64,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")
        $('#cargador_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHUSURBVHgB1ZRPMgNBFMa/N5OUiE2KYGmUYEYWcoQ4AW4wToATiBNgaRVOgJ0dllZmISYqwVhLqSwUqiTdukOi5c8kIanit5g/PW++r/v1ew38ZwzDiBD6gGmaRgl6Wj5r6DHTlrVaIv0ChCTAT3u2gtqsK8ICzlP57NVmTwxm4vF5XuaHnMhQxeXjr1MkU8IYnJo4w3ZVXPKrFcTMuQ0Qpb5G6DDvXi6rMQH8kGkznuYEu/rOAa/88rRSH9e1gaztwGA4LQSXVHEGlvQ8r1gfr8uLrIBIdPxgODriPRYK977iA+ETkZakOk6M27dZ97zZP3psdnaRaYFjsRsmSLOHo6N4LDyctRTXKPHtg6yY66tdtECDFkiKe+RrOpSaMufSUlANDIaGthrEAUetmKYGeTezThx76iAR2XoofDFpWRPyPWbFt9QN/QwqlsGW0IZamdZXxSdF4pUGsht+ZGwtd+3uoFMDH5NmnIqVL3QQ972Tc9nMSn26miFSY6NDGo6Ktiaiau5ct2UptzXwM5ENVXp9bpt3Fb3VB9ELRyPRMUPsUkJxWLvL587RBb6n6VsouC5uzoc2vJtsZh9d4mvgOU6xNBBcqJhwpNAvjEQiUm26P8c7rL+vwcaJMTQAAAAASUVORK5CYII=")
        $('#paso4').show();
        $('#paso1').hide();
        $('#paso2').hide();
        $('#paso3').hide();
        $('#paso5').hide();

        $('#btn-step1').hide();
        $('#btn-step2').hide();
        $('#btn-step3').hide();
        $('#btn-step4').show();
        $('#btn-step5').hide();
    });

    $('#oferta').click(function() {
        $('#cargador').removeClass('select');
        $('#vehiculo').removeClass('select');
        $('#saber_mas').removeClass('select');
        $('#accesorios').removeClass('select');
        $('#oferta').addClass('select');
        $('#vehiculo_active').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEsAAAA5CAYAAAB+pNYgAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAVNSURBVHgB7ZtffuI2EMdH4k/btA8cwbkBOUHJCbo5wcLjlrDEJ1g4gSFA87jZEyQ5QcgJwp6g9AT1434IljrjGAK27Niyu5VTvp9PPgHJGPvHjDQzkgEOHPg3YFAAjuNYrFb7zCQ0gbEGGIoEOZdPTx3btpegQW6xSCheq9/jSwvKwVI8rU51BOOQl2ptAOURirAq6AWgQS6xnMvLNmfsPZQMCazlTKcXkBFtNyyh+4Vx0R1PsrhjFXSJcT/G4NYTYgwGwYG/Q7Poh5ob+GPf4P8TSImWZfnuxytRv2dsKTg7tT98WIJBoBc0eP2HR5DSCvcJKYZ2rzdIc56tWM7VlQXfvrloli689sW1+iMorEow6Njd7jUYiDOZtDjj96o+FOwUBZsnfh7veyvWaPrHPQPZkgALfLuQT6uhyp/xOAePiwyO6H7XH7vdDhiMM5kNOINPiq5lMH7tGQqNy1CtX+C9/YZCWZHZEBub+NdG6/lzNJ06+182aamEIvfzOB+C4di97gCejSEMBdVbEcmKyChIAxS3zwIviliW4kQLCuLoRRndLwwNN9wTdB+RTIPcEdbrRTDLN8P9aeKsJgZxN7z+I80mVriT3K8sQhE0+QhgSi/AMe1znFB+P6SAgjiQYqDocsvgfmHs899HDNhc0WVBjFDEViz5809naIZnoPZpJei2Q9PChLR4FUaTkZvqYAkPpI0yzhpPZiNFEBc5Qb/XbUGJcWazNpeQnCdiHNYP4jClG6IIFzTDJZzCFVXehpJDYy1lHLEHoAb9nYA1dswSQn6J7WNgl9X9wnirVSfOMFCDu933SjdMitLR/ca+5b0hEqL7vWRbbVnV2ghUQlHu98vRAN4YfqqDRqDoauzWviJiUZ0nrkblJ8mdTroZpGSI9Wqgcke/9jWZDOj1nhv6Napq7VFVR8cwwf54fj6CN0xiss3gZM+y/OhVJRQlyW9cKILcUUhQR/cSbrZijWdXlEhakaNKkiQXRVKy/RLBS2USDQLkWZowwa+HGQ7N8mmOExVOmUxkbE6sOiTVqPwvrlYxj+LvgnpPA6fZ49eKh/8l4+nsb/znYs1uLqX4klTww9rXiIeymMQaPNbS/1KeaDZrciGj45svHszBQGjwhueyDFU824zxNopHVnSs9hzhhoMFraUwTBMWZHZRcGHAWBTXhuNxlkxEe90Qx7K7yMnQHcFQ8Np+DbfhsDOHDOgvsgoxV7RaJg70fi1dUafCYeYOMqAvlufdxrSb54qVSkvZvl7PIQPaYtGsp6o2VsBAV+SV6A8oxUPWmTvXXgdPyodwG+ZSzbTxzPcCbzIyXgnGbiEjOXfRKMetIP4yg52QYR+mrMEnkkusIKhTmLJJIURMyEDhT9YzQU5MDyGKCBm254K8GBxCFBUybMgv1m4IIeVX/NnG/kYLA2r0VA72V5nxmvxr25AxZNigvz/r5YJczBU7cHR0a2IVNRhX6e+5MrJeW7rJfm6x/AsqyfJ9YO1L0CS/G/6POIiVgYNYGTiIlYFCBniCqqcYcxmVE6p4be9oEoWI5a83SsD1RvMNFa/1WPfZnWLu7nlPfClgtfon0CS3WL5VleiRFFqsCNKgzBT1oFOp0LWufA86lcyqNuhaV74BPsaq0jyx8L2I2+wRWFemhxwSV6Rx5faaVm5jPtvAi7iJtGJtu9/rtcAgLvHepGKPv1+RiAEXYd+TBe62JVrWZuUWMiAABmAYnvSG+MO2wu1x24viKDYwohUTQ9xvF7qmmH3vmdjdRfMVcmKiVW0g64KcvFhWldNmNf3inaFWtaEA63L/AX++MTOb0zaeAAAAAElFTkSuQmCC");
        $('#vehiculo_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHUSURBVHgB1ZRPMgNBFMa/N5OUiE2KYGmUYEYWcoQ4AW4wToATiBNgaRVOgJ0dllZmISYqwVhLqSwUqiTdukOi5c8kIanit5g/PW++r/v1ew38ZwzDiBD6gGmaRgl6Wj5r6DHTlrVaIv0ChCTAT3u2gtqsK8ICzlP57NVmTwxm4vF5XuaHnMhQxeXjr1MkU8IYnJo4w3ZVXPKrFcTMuQ0Qpb5G6DDvXi6rMQH8kGkznuYEu/rOAa/88rRSH9e1gaztwGA4LQSXVHEGlvQ8r1gfr8uLrIBIdPxgODriPRYK977iA+ETkZakOk6M27dZ97zZP3psdnaRaYFjsRsmSLOHo6N4LDyctRTXKPHtg6yY66tdtECDFkiKe+RrOpSaMufSUlANDIaGthrEAUetmKYGeTezThx76iAR2XoofDFpWRPyPWbFt9QN/QwqlsGW0IZamdZXxSdF4pUGsht+ZGwtd+3uoFMDH5NmnIqVL3QQ972Tc9nMSn26miFSY6NDGo6Ktiaiau5ct2UptzXwM5ENVXp9bpt3Fb3VB9ELRyPRMUPsUkJxWLvL587RBb6n6VsouC5uzoc2vJtsZh9d4mvgOU6xNBBcqJhwpNAvjEQiUm26P8c7rL+vwcaJMTQAAAAASUVORK5CYII=");
        $('#saber_mas_active').attr("src","data:image/png;base64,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");
        $('#saber_mas_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHuSURBVHgB1ZS/T9tAFMffO9tBrWlLfihZGFpMFaVRvbYLUyYGdpQVmPMHZGJgh4UpE0t2JhaYycJgOXGIhIPEZAh4QJ7APu6AhJOxQwJBgs9g3T3ffb/3nt4dwGcml8upCO+ApmlZUKYqfDxxg/licYkGUEYENQj8ugwTYnBqCn+ZOHBxu92uTySDfD7/64ZIVYKY5fO+OB+/OQNeEp/CGnmc+7fBbrfzIP5mA61QXGYlKT9F8LDbsWrimlcbzOULFVbr0iBAwblWyFZ43dgGvLe/JdMVIPhfFKeKVHUMw4s0GHQA0vqJZZnDxNVUegMQ58T4LdLaqWGcR+2Rfv7+848oyjoSnEXEUjKToW6vZ8aJk5A475iuZe1BDESWkfet2g8gkjKvLxcUF6ozqdWwOKXU7rdjHNJV7+JoJpXJsgwGm/k48eXrQurH94brut58obCChCyKG5GCRxW56jqON9SAf9zLXuOZCcI0SHIpmc7MhsU5fkB37JZ5BC8g9QcxJglxLpzftNvNbRgBIk7sY2sr8IP9lzZRmWzCiEjhQFQmIvfvTLPZgBEhUcHYTNiF8hKJXRgDKe5HVCaUXagz0+zAGJBhP6enlBrv9Qd1cE5arQMYk6EGBntbVNbr3ISdvg7vha7rqqbrWfiI3AEhJL9Alv6sgAAAAABJRU5ErkJggg==");
        $('#accesorios_active').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEcAAABACAYAAABItWqnAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAOVSURBVHgB7ZvRcdpAEIb/PURmkpeog6iD4AqCK4hTQfCjjTFWBeAKBAbbj5AKQioI6YBUAKkgfvBTJuiyd4aMTY6zkUQkPPfNYONjkPCn02p3dQCOtdDySRRFPkqlAxAF2E3GYaMxRoZoOSwmEOUXX/lpgF2G0G7W6+fICKF/euU2dl2MQqId9XpVZISWI4je49kgDpARYvHbxzOBBF4jI7y1r0j5nXd1gyIj6A1/zgBbYq2cGPIsbJyMUWCifn8oQAG2hIBjLU6OBSfHgpNjIbUcVXbo0iMD9LaurwMUhFRyupfXLS47fqpHp385SCOpe3X1UXjlqZjH027/cqpKGuRMYjmcph9Axu3l31yk1eB5Z0iAFhHLIRe9S7lBqVweIGfSzJyKYWNVJMHzgtUhCaoiZ7INyCSSpu6m0zH37Dy5HClnhtEgWdwhU7E4Q84kl1Mujw2jPo/XsOmHIHq3OkaECXImsZzw6GjGs+fHvxuk1iazR13xYOglzeP4C3ImVcyJQUPDsK+6ik+5FGsx9654fyGacctzhJxJF5B//+rAHDgrWtDFRc30NjWzOv2ryCgGuiOQWaszDR5SEIbhDec7h4LEZ8PLgRClASd0LcnNbyljPgWFTyTfkr5MS/NGiSZh/XiIApD6Uq6nv4TtSAcqQWSBLUFoki1/4dMpFvQBBSGTPKfZqLcfEfQ4d2L2daAvCJklgUoQB+gQSZI3iW/xq5d7RRKjyDRDDk+OO3FJ7PF/+wlPkaSkyHifxVbDw8PC9atTBWQTi6NfiwYDH7e3VSFEVTfB5aKoJDmLwQleqTQq2kxZJXM5SxYzYbR47CSuE2jBybHg5FhwcixsLSA/Bt+tPONsmTPmbFd3kESNS5YaEsJFzUTG8254ejrMRY4qSLm1EaGA8MGqENeEfPD8XE4rLkibKDh88Jp5xZwKik/gArKF3ALyKgQZzqXcqG/MbRB1n+zhqjRVr8HcRFu/c6qYYmBh5Cgxm64G5aCpAvuDMSkwDesbbqfX0x39VdxpZcHJseDkWHByLDg5FpwcC06OBSfHgpNjwcmx4ORYcHIsODkWnBwLTo4FJ8eCk2PBybHg5FjQjVO+Q2hYvSgncktL7M3rAjffH9/drNz7MsmSmYRxdb1tSz4ZbhdZGuxUIfxPEuzP/IaA5QfIgOVpVeyvSOfDjZbDpnP/nkHR4Ds1Iy1nXqJDtdQVjjvYxVyI8z99Lwb0Af4GfQAAAABJRU5ErkJggg==");
        $('#accesorios_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHuSURBVHgB1ZS/T9tAFMffO9tBrWlLfihZGFpMFaVRvbYLUyYGdpQVmPMHZGJgh4UpE0t2JhaYycJgOXGIhIPEZAh4QJ7APu6AhJOxQwJBgs9g3T3ffb/3nt4dwGcml8upCO+ApmlZUKYqfDxxg/licYkGUEYENQj8ugwTYnBqCn+ZOHBxu92uTySDfD7/64ZIVYKY5fO+OB+/OQNeEp/CGnmc+7fBbrfzIP5mA61QXGYlKT9F8LDbsWrimlcbzOULFVbr0iBAwblWyFZ43dgGvLe/JdMVIPhfFKeKVHUMw4s0GHQA0vqJZZnDxNVUegMQ58T4LdLaqWGcR+2Rfv7+848oyjoSnEXEUjKToW6vZ8aJk5A475iuZe1BDESWkfet2g8gkjKvLxcUF6ozqdWwOKXU7rdjHNJV7+JoJpXJsgwGm/k48eXrQurH94brut58obCChCyKG5GCRxW56jqON9SAf9zLXuOZCcI0SHIpmc7MhsU5fkB37JZ5BC8g9QcxJglxLpzftNvNbRgBIk7sY2sr8IP9lzZRmWzCiEjhQFQmIvfvTLPZgBEhUcHYTNiF8hKJXRgDKe5HVCaUXagz0+zAGJBhP6enlBrv9Qd1cE5arQMYk6EGBntbVNbr3ISdvg7vha7rqqbrWfiI3AEhJL9Alv6sgAAAAABJRU5ErkJggg==");    
        $('#cargador_active').attr("src","data:image/png;base64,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");
        $('#cargador_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHuSURBVHgB1ZS/T9tAFMffO9tBrWlLfihZGFpMFaVRvbYLUyYGdpQVmPMHZGJgh4UpE0t2JhaYycJgOXGIhIPEZAh4QJ7APu6AhJOxQwJBgs9g3T3ffb/3nt4dwGcml8upCO+ApmlZUKYqfDxxg/licYkGUEYENQj8ugwTYnBqCn+ZOHBxu92uTySDfD7/64ZIVYKY5fO+OB+/OQNeEp/CGnmc+7fBbrfzIP5mA61QXGYlKT9F8LDbsWrimlcbzOULFVbr0iBAwblWyFZ43dgGvLe/JdMVIPhfFKeKVHUMw4s0GHQA0vqJZZnDxNVUegMQ58T4LdLaqWGcR+2Rfv7+848oyjoSnEXEUjKToW6vZ8aJk5A475iuZe1BDESWkfet2g8gkjKvLxcUF6ozqdWwOKXU7rdjHNJV7+JoJpXJsgwGm/k48eXrQurH94brut58obCChCyKG5GCRxW56jqON9SAf9zLXuOZCcI0SHIpmc7MhsU5fkB37JZ5BC8g9QcxJglxLpzftNvNbRgBIk7sY2sr8IP9lzZRmWzCiEjhQFQmIvfvTLPZgBEhUcHYTNiF8hKJXRgDKe5HVCaUXagz0+zAGJBhP6enlBrv9Qd1cE5arQMYk6EGBntbVNbr3ISdvg7vha7rqqbrWfiI3AEhJL9Alv6sgAAAAABJRU5ErkJggg==");
        $('#ofertar_active').attr("src","assets/images/configurador/offer-svgrepo-com.png");
        $('#ofertar_active2').attr("src","data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHuSURBVHgB1ZS/T9tAFMffO9tBrWlLfihZGFpMFaVRvbYLUyYGdpQVmPMHZGJgh4UpE0t2JhaYycJgOXGIhIPEZAh4QJ7APu6AhJOxQwJBgs9g3T3ffb/3nt4dwGcml8upCO+ApmlZUKYqfDxxg/licYkGUEYENQj8ugwTYnBqCn+ZOHBxu92uTySDfD7/64ZIVYKY5fO+OB+/OQNeEp/CGnmc+7fBbrfzIP5mA61QXGYlKT9F8LDbsWrimlcbzOULFVbr0iBAwblWyFZ43dgGvLe/JdMVIPhfFKeKVHUMw4s0GHQA0vqJZZnDxNVUegMQ58T4LdLaqWGcR+2Rfv7+848oyjoSnEXEUjKToW6vZ8aJk5A475iuZe1BDESWkfet2g8gkjKvLxcUF6ozqdWwOKXU7rdjHNJV7+JoJpXJsgwGm/k48eXrQurH94brut58obCChCyKG5GCRxW56jqON9SAf9zLXuOZCcI0SHIpmc7MhsU5fkB37JZ5BC8g9QcxJglxLpzftNvNbRgBIk7sY2sr8IP9lzZRmWzCiEjhQFQmIvfvTLPZgBEhUcHYTNiF8hKJXRgDKe5HVCaUXagz0+zAGJBhP6enlBrv9Qd1cE5arQMYk6EGBntbVNbr3ISdvg7vha7rqqbrWfiI3AEhJL9Alv6sgAAAAABJRU5ErkJggg==");
        $('#paso1').hide();
        $('#paso2').hide();
        $('#paso3').hide();
        $('#paso4').hide();
        $('#paso5').show();
        $('#btn-step1').hide();
        $('#btn-step2').hide();
        $('#btn-step3').hide();
        $('#btn-step4').hide();
        $('#btn-step5').show();
        var modelName = $('.img-wrap.select-active .desc-title').text();
        if ($('.three_one.flex_warp._g-checkbox-oferta').hasClass('three_one_active')) {
            if(modelName == "ZEEKR X") {
                $('#btn-step5').removeClass('btn-inhabilitado'); 
            }
        } else {            
            if(modelName == "ZEEKR X") {
                $('#btn-step5').addClass('btn-inhabilitado'); 
            }
        }        
    });  

    $('.van-tab').on('click', function() {
        // Eliminar la clase 'van-tab--active' de todos los tabs
        $('.van-tab').removeClass('van-tab--active');
        // Establecer 'aria-selected' a 'false' en todos los tabs
        $('.van-tab').attr('aria-selected', 'false');
        // Establecer 'tabindex' a '-1' en todos los tabs
        $('.van-tab').attr('tabindex', '-1');                
        // Agregar la clase 'van-tab--active' al tab que fue clickeado
        $(this).addClass('van-tab--active');
        // Establecer 'aria-selected' a 'true' en el tab clickeado
        $(this).attr('aria-selected', 'true');
        // Establecer 'tabindex' a '0' en el tab clickeado
        $(this).attr('tabindex', '0');
        // Obtener el índice del tab clickeado
        var tabIndex = $(this).index();
        // Actualizar la línea después de hacer clic
        updateTabLine();
        // Actualizar los pasos según el tab clickeado
        updatePasos(tabIndex);
    });

    $('#div_ofertas').on('click', '.three_one', function() {
         // Alternar la clase 'three_one_active'
        $(this).toggleClass('three_one_active');
        // Verificar si el elemento tiene la clase 'three_one_active'
        if ($(this).hasClass('three_one_active')){
            const montoauto = parseFloat($('.money .num').text().replace(',', '').replace(',', '').replace(',', ''));
            var version = $('.three_one_active').attr('_g-value');
            var descuento = parseFloat($(this).attr('_g-value'));
            const montoDescuento = montoauto - descuento;
            const montoDescuentoFormateado = montoDescuento.toLocaleString('es-MX');
            actualizarDatos(montoDescuentoFormateado, version);
            $('#input_oferta').val(descuento);
            $('#input_monto_auto').val(montoauto); 
            $('#oferta_comercial').val(true); 
            $('#oferta_comercial_descrip2').val($('#oferta_comercial_descrip').val());
            var modelName = $('.img-wrap.select-active .desc-title').text();
            if(modelName == "ZEEKR X") {
                $('#btn-step5').removeClass('btn-inhabilitado'); 
            }
            // Realiza cualquier acción cuando el elemento está activo
        } else {
            const montoauto = parseFloat($('.money .num').text().replace(',', '').replace(',', '').replace(',', ''));
            var version = $('.three_one_active').attr('_g-value');
            var descuento = parseFloat($(this).attr('_g-value'));
            const montoDescuento = montoauto + descuento;
            const montoDescuentoFormateado = montoDescuento.toLocaleString('es-MX');
            actualizarDatos(montoDescuentoFormateado, version);
            $('#input_oferta').val(descuento); 
            $('#input_monto_auto').val(montoauto); 
            $('#oferta_comercial').val(false); 
            $('#oferta_comercial_descrip2').val('');
            var modelName = $('.img-wrap.select-active .desc-title').text();
            if(modelName == "ZEEKR X") {
                $('#btn-step5').addClass('btn-inhabilitado'); 
            }
            // Realiza cualquier acción cuando el elemento NO está activo
        }
        //actualizarDatos(descuento, 'Descuento por compra de auto Zeekr');
        //$(this).toggleClass('three_one_active');
    });


































        $(document).ready(function () {                 
            
            updateTabLine();
            // Ajustar la línea cuando la ventana se redimensione
            $(window).resize(function() {
                updateTabLine();
            });

            

        var currentIndex = 0;
        var currentColor = 'Phantom Black'; // Color inicial por defecto
        var color_int = 'Charcoal Black & Stone Grey';
        var currentModel = 'ZEEKR 001';
        var currentVersion = 'Sport RWD';
        var imagesc = accederAImagenesPorColor(currentModel, currentVersion, currentColor);
        var images = imagesc[color_int];
        var colores = getColoresPorModeloYVersion(currentModel, currentVersion);
        updateColorcirculo(colores);        
        updateSlider();
        changeImageMovil(0);
        var modelsRines = getRines(currentModel, currentVersion);
        ChangueRines(modelsRines, currentModel);
        renderProductOptionsByModel(currentModel);
        actualizarOfertasPromocionales(currentModel, currentVersion);
        $('#modelo').val(currentModel);
        $('#version').val(currentVersion);
        $('#colorint').val(color_int);
        $('#colorext').val(currentColor);

        $('.img-wrap').click(function () {   
            $('.img-wrap').removeClass('select-active');
            $(this).addClass('select-active');
            $('.continue-btn').removeClass('disabled-btn');
            $('.continue-btn').removeAttr('disabled');           
        });
        

        
        $('.img-wrap').on('click', function() {
            
            limpiar();
            modelName = $(this).find('.desc-title').text().trim(); // Obtener el modelo clickeado
            if(modelName == 'ZEEKR 001'){
                currentVersion = 'Sport RWD';
                currentColor = 'Phantom Black';
                color_int = 'Charcoal Black & Stone Grey';
                updateData('620 km', '7.2 s', '268 HP');
                actualizarDatos('1,129,000', currentVersion);
                actualizarOfertasPromocionales(modelName, currentVersion);
                $('#modelo').val(modelName);
                $('#version').val(currentVersion);
                $('#colorint').val(color_int);
                $('#colorext').val(currentColor);
                $('.title_name.change_en.color span').text(currentColor);
                const montoauto = parseFloat($('.money .num').text().replace(',', '').replace(',', '').replace(',', ''));
                $('#input_monto_auto').val(montoauto); 
                $('#div_accesorios').show();
                $('#van-tabs-1-2').show();
                
            }else if(modelName == 'ZEEKR X'){
                currentVersion = 'Premium RWD';
                currentColor = 'Mist Grey';
                color_int = 'Charcoal Black & Stone Grey';
                updateData('440 km', '5.6 s', '268 HP');
                actualizarDatos('799,000', currentVersion);
                actualizarOfertasPromocionales(modelName, currentVersion);
                $('#modelo').val(modelName);
                $('#version').val(currentVersion);
                $('#colorint').val(color_int);
                $('#colorext').val(currentColor);
                $('.title_name.change_en.color span').text(currentColor);
                const montoauto = parseFloat($('.money .num').text().replace(',', '').replace(',', '').replace(',', ''));
                $('#input_monto_auto').val(montoauto); 
                $('#div_accesorios').show();
                $('#van-tabs-1-2').show();
            }else if(modelName == 'ZEEKR 7X'){
                currentVersion = 'Sport RWD';
                currentColor = 'Onyx Black';
                color_int = 'Black PU';
                updateData('543 km', '3.8 s', '637 HP');
                actualizarDatos('939,000', currentVersion);
                actualizarOfertasPromocionales(modelName, currentVersion);
                $('#modelo').val(modelName);
                $('#version').val(currentVersion);
                $('#colorint').val(color_int);
                $('#color_interior span').text(color_int);              
                $('#colorext').val(currentColor);
                $('.title_name.change_en.color span').text(currentColor);
                const montoauto = parseFloat($('.money .num').text().replace(',', '').replace(',', '').replace(',', ''));
                $('#input_monto_auto').val(montoauto); 
                $('#div_accesorios').hide();
                $('#van-tabs-1-2').hide();
            }
            imagesc = accederAImagenesPorColor(modelName, currentVersion, currentColor); 
            images = imagesc[color_int];

            changeImage(0, false);
            colores = getColoresPorModeloYVersion(modelName, currentVersion);
            updateColorcirculo(colores);
            updateSlider();
            changeImageMovil(0);
            renderProductOptionsByModel(modelName);

            var modelsRines = getRines(modelName, currentVersion);
            ChangueRines(modelsRines, modelName);

            var colorInfo = obtenerColorInfo(modelName, currentVersion, currentColor);
            LoadTecho(colorInfo, modelName);
            

            $('.three_one._g-button-model').removeClass('three_one_active');            
            // Agregar la clase 'three_one_active' al elemento clickeado
            // Agregar la clase 'three_one_active' al primer elemento en desktop-versions
            $('#desktop-versions .three_one._g-button-model').first().addClass('three_one_active');

            // Agregar la clase 'three_one_active' al primer elemento en mobile-versions
            $('#mobile-versions .three_one._g-button-model').first().addClass('three_one_active');
            //$('.three_one._g-button-model').first().addClass('three_one_active');
            
                // Limpiar los valores antes de llenarlos con la nueva información
                $('#model-title').text('');
                $('#model-description').text('');
                $('#range .two_title').text('');
                $('#acceleration .two_title').text('');
                $('#power .two_title').text('');
                $('#desktop-sport-rwd .three_left_title').text('');
                $('#desktop-flagship-awd .three_left_title').text('');
                $('#desktop-sport-rwd-price').text('');
                $('#desktop-flagship-awd-price').text('');
                $('#desktop-sport-rwd-desc').text('');
                $('#desktop-flagship-awd-desc').text('');
                $('#mobile-sport-rwd .three_left_title').text('');
                $('#mobile-flagship-awd .three_left_title').text('');
                $('#mobile-sport-rwd-price').text('');
                $('#mobile-flagship-awd-price').text('');
                $('#mobile-sport-rwd-desc').text('');
                $('#mobile-flagship-awd-desc').text('');
                
                // Cambiar los valores de acuerdo al modelo seleccionado
                if (modelName === 'ZEEKR 001') {                    
                    $('#desktop-flagship-awd').show();
                    $('#mobile-flagship-awd').show();
                    $('#mobile-flagship-awd-2027').hide();
                    // Valores para ZEEKR 001
                    $('#model-title').text('ZEEKR 001');
                    $('#model-description').text('El ZEEKR 001 está sujeto a disponibilidad en ambas versiones.');
                    $('#range .two_title').text('620 km');
                    $('#acceleration .two_title').text('7.2 s');
                    $('#power .two_title').text('268 HP');
                    
                    // Actualizar las versiones para ZEEKR 001
                    $('#desktop-sport-rwd .three_left_title').text('Sport RWD');
                    $('#desktop-flagship-awd .three_left_title').text('Flagship AWD');
                    $('#desktop-sport-rwd-price').text('1,129,000 MXN');
                    $('#desktop-flagship-awd-price').text('1,259,000 MXN');
                    $('#desktop-sport-rwd-desc').text('Acceso a la tecnología Zeekr');
                    $('#desktop-flagship-awd-desc').text('Libera el poder de manejo Zeekr');
                    $('#desktop-sport-rwd').attr('_g-value', 'Sport RWD');
                    $('#desktop-flagship-awd').attr('_g-value', 'Flagship AWD');
                    
                    $('#mobile-sport-rwd .three_left_title').text('Sport RWD');
                    $('#mobile-flagship-awd .three_left_title').text('Flagship AWD');
                    $('#mobile-sport-rwd-price').text('1,129,000 MXN');
                    $('#mobile-flagship-awd-price').text('1,259,000 MXN');
                    $('#mobile-sport-rwd-desc').text('Acceso a la tecnología Zeekr');
                    $('#mobile-flagship-awd-desc').text('Libera el poder de manejo Zeekr');
                    $('#mobile-sport-rwd').attr('_g-value', 'Sport RWD');
                    $('#mobile-flagship-awd').attr('_g-value', 'Flagship AWD');
                    
                } else if (modelName === 'ZEEKR X') {
                    $('#desktop-flagship-awd').show();
                    $('#mobile-flagship-awd').show();
                    $('#mobile-flagship-awd-2027').hide();
                    // Valores para ZEEKR X
                    $('#model-title').text('ZEEKR X');
                    $('#model-description').text('El ZEEKR X está sujeto a disponibilidad en ambas versiones.');
                    $('#range .two_title').text('440 km');
                    $('#acceleration .two_title').text('5.6 s');
                    $('#power .two_title').text('268 HP');
                    
                    // Actualizar las versiones para ZEEKR X
                    $('#desktop-sport-rwd .three_left_title').text('Premium RWD');
                    $('#desktop-flagship-awd .three_left_title').text('Flagship AWD');
                    $('#desktop-sport-rwd-price').text('799,000 MXN');
                    $('#desktop-flagship-awd-price').text('870,000 MXN');
                    $('#desktop-sport-rwd-desc').text('Acceso a la tecnología Zeekr');
                    $('#desktop-flagship-awd-desc').text('Libera el poder de manejo Zeekr');
                    $('#desktop-sport-rwd').attr('_g-value', 'Premium RWD');
                    $('#desktop-flagship-awd').attr('_g-value', 'Flagship AWD');

                    $('#mobile-sport-rwd .three_left_title').text('Premium RWD');
                    $('#mobile-flagship-awd .three_left_title').text('Flagship AWD');
                    $('#mobile-sport-rwd-price').text('799,000 MXN');
                    $('#mobile-flagship-awd-price').text('870,000 MXN');
                    $('#mobile-sport-rwd-desc').text('Acceso a la tecnología Zeekr');
                    $('#mobile-flagship-awd-desc').text('Libera el poder de manejo Zeekr');
                    $('#mobile-sport-rwd').attr('_g-value', 'Premium RWD');
                    $('#mobile-flagship-awd').attr('_g-value', 'Flagship AWD');
                
                }
                else if (modelName === 'ZEEKR 7X') {
                    $('#mobile-flagship-awd-2027').show();
                    $('#desktop-flagship-awd').show();
                    $('#mobile-flagship-awd').show();
                    $('#mobile-flagship-awd-2027').show();



                    $('#model-title').text('ZEEKR 7X');
                    $('#model-description').text('El ZEEKR 7X está sujeto a disponibilidad en ambas versiones.');
                    $('#range .two_title').text('543 km');
                    $('#acceleration .two_title').text('3.8 s');
                    $('#power .two_title').text('637 HP');

                    $('#desktop-sport-rwd .three_left_title').text('Sport RWD');
                    $('#desktop-flagship-awd .three_left_title').text('Flagship AWD');
                    //$('#desktop-flagship-awd-2027 .three_left_title').text('AWD Flagship');

                    $('#desktop-sport-rwd-price').text('939,000 MXN');
                    $('#desktop-flagship-awd-price').text('1,239,000 MXN');
                    //$('#desktop-flagship-awd-price-2027').text('1,129,000 MXN');

                    $('#desktop-sport-rwd-desc').text('Año / Modelo 2027');
                    $('#desktop-flagship-awd-desc').text('Año / Modelo 2027');
                    //$('#desktop-flagship-awd-desc-2027').text('Año / Modelo 2027');

                    $('#desktop-sport-rwd').attr('_g-value', 'Sport RWD');
                    $('#desktop-flagship-awd').attr('_g-value', 'Flagship AWD');
                    //$('#desktop-flagship-awd-2027').attr('_g-value', 'AWD Flagship-2027');



                    $('#mobile-sport-rwd .three_left_title').text('Sport RWD');
                    $('#mobile-flagship-awd .three_left_title').text('Flagship AWD');
                    //$('#mobile-flagship-awd-2027 .three_left_title').text('AWD Flagship');

                    $('#mobile-sport-rwd-price').text('939,000 MXN');
                    $('#mobile-flagship-awd-price').text('1,239,000 MXN');
                    //$('#mobile-flagship-awd-price-2027').text('1,129,000 MXN');

                    $('#mobile-sport-rwd-desc').text('Año / Modelo 2027');
                    $('#mobile-flagship-awd-desc').text('Año / Modelo 2027');
                    //$('#mobile-flagship-awd-desc-2027').text('Año / Modelo 2027');

                    $('#mobile-sport-rwd').attr('_g-value', 'Sport RWD');
                    $('#mobile-flagship-awd').attr('_g-value', 'Flagship AWD');
                    //$('#mobile-flagship-awd-2027').attr('_g-value', 'AWD Flagship-2027');
                }

        });
            
            
            $('#select_model').click(function () {    
                  
                $('#modal_model').removeClass('ant-drawer ant-drawer-right ant-drawer-open no-mask');
                $('#modal_model').addClass('ant-drawer ant-drawer-right no-mask');
                $('#modal_model').css('width', '');
                $('#modal_model1').css('transform', 'translateX(100%)');                
            });
            
            $('#btn_cambiar_modelo').click(function () {     
                $('#modal_model').removeClass('ant-drawer ant-drawer-right no-mask');
                $('#modal_model').addClass('ant-drawer ant-drawer-right ant-drawer-open no-mask');
                $('#modal_model').css('width', '471px');
                $('#modal_model1').removeAttr('style');
            });
        
            $('#btn_cambiar_modelo_mobile').click(function () {     
                $('#modal_model').removeClass('ant-drawer ant-drawer-right no-mask');
                $('#modal_model').addClass('ant-drawer ant-drawer-right ant-drawer-open no-mask');
                $('#modal_model').css('width', '471px');
                $('#modal_model1').removeAttr('style');
            });

             $('#img_close_open').click(function () {      
                 if($('#img_close_open').attr('class') == 'img'){   
                     $('#content_right').addClass('right_close');
                     $('#img_close_open').addClass('img_trans');
                     $('.foot_all').addClass('foot_close');
                 }else if($('#img_close_open').attr('class') == 'img img_trans'){
                     $('#content_right').removeClass('right_close');
                     $('#img_close_open').removeClass('img_trans');
                     $('.foot_all').removeClass('foot_close');
                 }
             });


            // Detectar clic en el texto "Comparar la versión"
            $('.pdf_name').on('click', function() {
                 // Primero, asegurarnos de que la clase "hiddenMobile" está removida antes de la transición
                // Asegurarse de que el panel se abre al hacer clic
                $('.ant-drawer.ant-drawer-right').removeClass('hiddenMobile').addClass('ant-drawer-open');                
                // Modificar el estilo del panel después de un pequeño retraso
                setTimeout(function() {
                    $('.ant-drawer-content-wrapper').css('width', '1002px');                    
                    // Evitar el desplazamiento de la página
                    $('body').addClass('van-overflow-hidden ant-scrolling-effect').css({
                        'touch-action': 'none',
                        'overflow': 'hidden'
                    });
                }, 100); // Retraso de 100ms para asegurar que la animación inicie correctamente
            });

            $('.close-difference').click(function() {
                // Quitar la clase 'ant-drawer-open' y 'hiddenMobile' de 'ant-drawer'
                $('.ant-drawer.ant-drawer-right').removeClass('ant-drawer-open hiddenMobile');
                // Restablecer el ancho de 'ant-drawer-content-wrapper'
                $('.ant-drawer-content-wrapper').css('width', '');

                // Eliminar las clases y estilos del 'body'
                $('body').removeClass('van-overflow-hidden ant-scrolling-effect').css({
                    'touch-action': '',
                    'overflow': ''
                });
            });

            
            // Escucha cuando el usuario hace clic en la imagen de abrir/cerrar
            $("#img_close_open").click(function() {
                // Alterna la clase 'menu--hidden' para mostrar/ocultar el menú
                $(".menu").toggleClass("menu--hidden");
                // Cambia la imagen según el estado
                if ($(".menu").hasClass("menu--hidden")) {
                    $("#img_close_open").attr("src", "data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAJAAAACQCAYAAADnRuK4AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAGVSURBVHgB7dzNTcMwGIBhN5miN0aI2gXYAEaASWAMbjACjMACvTNBu0WppVYKaf7s9IDk57k4+s6v4ov1hQAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAwM00TfMQyFaFgm02m5e6rj9P53sgSx0KFeNZrVav8ft0Nuv1+m6/338FkhQZULy2qqp6a89ElKfIgA6Hw0+MJUbTnosoXbFXWIxERMsVG1AkouWKDigS0TLFBxSJKJ+AzkSUR0AtIkonoA4RpRFQDxHNJ6ABIppHQCNENE1AE0Q0TkAziGiYgGYSUT8BJRDRNQElEtFfRT9pZblVIEl8P3362zx158fj8WO32z2HwggogXiuCWgm8fQT0AziGSagCeIZJ6AR4pkmoAHimUdAPcQzn4A6xJNGQC3iSSegM/HkEVAQzxLFBySeZYoOSDzLFRuQeG6jyIDigqm42q47F0+6khdMxVeE95eZePKUvGDq+xKReMi23W4fAwAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA/8Ivvvol5uxtsroAAAAASUVORK5CYII="); // Imagen para abrir
                } else {
                    $("#img_close_open").attr("src", "data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAJAAAACQCAYAAADnRuK4AAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAGVSURBVHgB7dzNTcMwGIBhN5miN0aI2gXYAEaASWAMbjACjMACvTNBu0WppVYKaf7s9IDk57k4+s6v4ov1hQAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAwM00TfMQyFaFgm02m5e6rj9P53sgSx0KFeNZrVav8ft0Nuv1+m6/338FkhQZULy2qqp6a89ElKfIgA6Hw0+MJUbTnosoXbFXWIxERMsVG1AkouWKDigS0TLFBxSJKJ+AzkSUR0AtIkonoA4RpRFQDxHNJ6ABIppHQCNENE1AE0Q0TkAziGiYgGYSUT8BJRDRNQElEtFfRT9pZblVIEl8P3362zx158fj8WO32z2HwggogXiuCWgm8fQT0AziGSagCeIZJ6AR4pkmoAHimUdAPcQzn4A6xJNGQC3iSSegM/HkEVAQzxLFBySeZYoOSDzLFRuQeG6jyIDigqm42q47F0+6khdMxVeE95eZePKUvGDq+xKReMi23W4fAwAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA/8Ivvvol5uxtsroAAAAASUVORK5CYII="); // Imagen para cerrar
                }
            });
            
        
        //Al hacer clic cambiar el color del interior 
        $(document).on('click', '.product-option-4 .img', function() {
            // Obtener el valor del _g-value del color seleccionado
            var selectedColor = $(this).attr('_g-value');
            
            // Actualizar el texto de #color_interior con el valor seleccionado
            $('#color_interior span').text(selectedColor);
            // Marcar la imagen seleccionada como activa
            $('.product-option-4 .img').removeClass('img_active');

            $(this).addClass('img_active');
            currentColor = $('.product-option-1 .img.img_active').attr('_g-value');   
            color_int = $('.product-option-4 .img.img_active').attr('_g-value');   
            currentModel = $('#model-title').text();
            currentVersion =  $('.three_one_active').attr('_g-value');
            imagesc = accederAImagenesPorColor(currentModel, currentVersion, currentColor); 
            images = imagesc[color_int];
            updateSlider();
            for (let index = 0; index < images.length; index++) {
                if(images[index].selected){
                    changeImageMovil(index);
                }           
            }
            
            changeImage(0, true);
            $('#modelo').val(currentModel);
            $('#version').val(currentVersion);
            $('#colorint').val(color_int);
            $('#colorext').val(currentColor);
        });

        
        function updateData(autonomy, speed, power) {
            // Actualizar la autonomía
            $('.two_title.title2').first().text(autonomy);            
            // Actualizar el tiempo de 0-100 km/h
            $('.two_title.title2').eq(1).text(speed);            
            // Actualizar la potencia máxima
            $('.two_title.title2').last().text(power);
        }

        function updateColorcirculo(colors) {  
            if (colors) {
                // Limpiar el contenedor antes de agregar nuevos colores
                $('.product-option-1').empty();

                colors.forEach(function(color, index) {
                    var colorHtml = `
                        <div data-v-84b24796="" class="img _g-button-${color.value.replace(/\s+/g, '')}" fit="contain" _g-value="${color.value}">
                            <div data-v-84b24796="" class="van-image van-image--round img_img">
                                <img alt="${color.value}" class="van-image__img" 
                                    data-src="${color.image}" 
                                    src="${color.image}" 
                                    lazy="loaded" 
                                    style="object-fit: contain;">
                            </div>
                        </div>
                    `;
                    // Agregar el HTML del color a la sección de colores
                    $('.product-option-1').append(colorHtml);
                });

                // Activar el primer color con 'img_active'
                $('.product-option-1 .img').first().addClass('img_active');
            }
        }


        var selectedModelo = $('.three_one._g-button-model').attr('_g-value');
        // Función para manejar el clic en los modelos para cambiar de modelo
        // Para cuando se hace clic en un elemento dentro de #desktop-versions
        $('#desktop-versions .three_one').click(function() {
            // Eliminar la clase 'three_one_active' de todos los elementos
            $('#desktop-versions .three_one').removeClass('three_one_active');            
            // Agregar la clase 'three_one_active' al elemento clicado
            $(this).addClass('three_one_active');            
            // Obtener el valor del atributo '_g-value' del elemento clicado
            var selectedValue = $(this).attr('_g-value');            
            // Mostrar el valor en consola o usarlo según sea necesario
        });

        // Para cuando se hace clic en un elemento dentro de #mobile-versions
        $(document).on('click', '#mobile-versions .three_one', function() {
        //$('#mobile-versions .three_one').click(function() {
            // Eliminar la clase 'three_one_active' de todos los elementos
            $('#mobile-versions .three_one').removeClass('three_one_active');            
            // Agregar la clase 'three_one_active' al elemento clicado
            $(this).addClass('three_one_active');            
            // Obtener el valor del atributo '_g-value' del elemento clicado
            var selectedValue = $(this).attr('_g-value');            
            // Mostrar el valor en consola o usarlo según sea necesario
        });


        $(document).on('click', '.three_one._g-button-model', function() {
            currentModel = $('#model-title').text();
            // Eliminar la clase 'three_one_active' de todos los elementos
            // Obtener el _g-value del elemento activo en desktop-versions
            $('.three_one._g-button-model').removeClass('three_one_active');            
            // Agregar la clase 'three_one_active' al elemento clickeado
            $(this).addClass('three_one_active');            
            // Obtener el valor del modelo seleccionado
            var selectedModel = $(this).attr('_g-value');  
            // Actualizar los datos en la sección hiddenPc y hiddenMobile
            if(currentModel === 'ZEEKR 001'){
                actualizarOfertasPromocionales(currentModel, selectedModel);
                if (selectedModel === 'Sport RWD') {
                    // Actualizar los datos para 'Sport RWD'
                    actualizarDatos('1,129,000', 'Sport RWD');
                    updateData('620 km', '7.2 s', '268 HP');
                    const montoauto = parseFloat($('.money .num').text().replace(',', '').replace(',', '').replace(',', ''));
                    $('#input_monto_auto').val(montoauto); 
                    
                } else if (selectedModel === 'Flagship AWD') {
                    // Actualizar los datos para 'Flagship AWD'
                    actualizarDatos('1,259,000', 'Flagship AWD');
                    updateData('580 km', '3.8 s', '536 HP'); // Cambia estos valores según lo que desees
                    const montoauto = parseFloat($('.money .num').text().replace(',', '').replace(',', '').replace(',', ''));
                    $('#input_monto_auto').val(montoauto); 
                }
            }
            else if(currentModel === 'ZEEKR X'){
                actualizarOfertasPromocionales(currentModel, selectedModel);
                if (selectedModel === 'Premium RWD') {
                    // Actualizar los datos para 'Sport RWD'
                    actualizarDatos('799,000', 'Premium RWD');
                    updateData('440 km', '5.6 s', '268 HP');
                    const montoauto = parseFloat($('.money .num').text().replace(',', '').replace(',', '').replace(',', ''));
                    $('#input_monto_auto').val(montoauto); 
                } else if (selectedModel === 'Flagship AWD') {
                    actualizarDatos('870,000', 'Flagship AWD');
                    // Actualizar los datos para 'Flagship AWD'
                    updateData('420 km', '3.8 s', '428 HP'); // Cambia estos valores según lo que desees
                    const montoauto = parseFloat($('.money .num').text().replace(',', '').replace(',', '').replace(',', ''));
                    $('#input_monto_auto').val(montoauto); 
                }
            }
            else if(currentModel === 'ZEEKR 7X'){
                actualizarOfertasPromocionales(currentModel, selectedModel);
                //console.log(selectedModel);
                if (selectedModel === 'Sport RWD') {
                    // Actualizar los datos para 'Sport RWD'
                    actualizarDatos('939,000', 'Sport RWD');
                    updateData('543 km', '3.8 s', '637 HP');
                    const montoauto = parseFloat($('.money .num').text().replace(',', '').replace(',', '').replace(',', ''));
                    $('#input_monto_auto').val(montoauto); 
                } else if (selectedModel === 'Flagship AWD') {
                    // Actualizar los datos para 'Flagship AWD'
                    actualizarDatos('1,239,000', 'Flagship AWD');
                    updateData('615 km', '6.0 s', '416 HP');
                    const montoauto = parseFloat($('.money .num').text().replace(',', '').replace(',', '').replace(',', ''));
                    $('#input_monto_auto').val(montoauto); 
                } 
                // else if (selectedModel === 'AWD Flagship-2027') {
                //     // Actualizar los datos para 'Flagship AWD'
                //     actualizarDatos('1,129,000', 'AWD Flagship 2027');
                //     updateData('543 km', '3.8 s', '637 HP');
                //     const montoauto = parseFloat($('.money .num').text().replace(',', '').replace(',', '').replace(',', ''));
                //     $('#input_monto_auto').val(montoauto); 
                // }
                
            }            
            
            // Limpiar la sección de colores antes de agregar nuevos
            $('.product-option-1').empty();
            
            // Obtener los colores del modelo seleccionado desde el array
            colores = getColoresPorModeloYVersion(currentModel, selectedModel);
            updateColorcirculo(colores);

            currentModel = $('#model-title').text();
            currentColor = $('.product-option-1 .img.img_active').attr('_g-value');
            $('.title_name.change_en.color span').text(currentColor);       
            color_int = $('.product-option-4 .img.img_active').attr('_g-value');     
            currentVersion =  $('.three_one_active').attr('_g-value');
            imagesc = accederAImagenesPorColor(currentModel, currentVersion, currentColor); 
            images = imagesc[color_int];
            changeImage(0, false);

            //Actualiza el Movil
            updateSlider();
            // Actualizar la imagen principal y los indicadores
            changeImageMovil(0);
            // Marcar la miniatura activa
            $('.product-option-1 .img').removeClass('img_active');
            $('.product-option-1 .img').first().addClass('img_active');

            // Actualizar la sección step2_all según el modelo seleccionado
            var modelsRines = getRines(currentModel, currentVersion);
            ChangueRines(modelsRines, currentModel);
            $('#modelo').val(currentModel);
            $('#version').val(currentVersion);
            $('#colorint').val(color_int);
            $('#colorext').val(currentColor);
        });

        function ChangueRines(modelsInfo){
            // Limpiar la sección de rines antes de agregar nuevos
            if (modelsInfo) {
                var modelInfo = modelsInfo;
                // Actualizar la descripción del rin
                $('#descrip_rin').text(modelInfo[0].description);
                $('#rines').val(modelInfo[0].description);
                $('#rin_titulo').text(modelInfo[0].titulo);                
                // Actualizar la imagen con las nuevas rutas
                $('.step2_all .product-option-2 .img img').attr({
                    'src': modelInfo[0].imageUrl,
                    'data-src': modelInfo[0].imageUrl
                });
            }
        }


        // Función para cambiar la imagen principal y las miniaturas
        function changeImage(index, band) {
            // Cambiar la imagen principal
            if(band){
                for (let index = 0; index < images.length; index++) {
                    if(images[index].selected){
                        $('#mainImage').attr('src', images[index].src);
                    }                
                }
            }else{
                $('#mainImage').attr('src', images[index].src);
            }                                
            // Limpiar el contenedor de miniaturas
            $('.imgBaneer_box_small').empty();            
            // Iterar sobre el array de imágenes y generar las miniaturas
            images.forEach(function(image, i) {                
                var slide = `
                    <div data-v-ba7836aa="" class="banner_img_small_black">
                        <div data-v-ba7836aa="" class="van-image banner_img_small" style="overflow: hidden; border-radius: 2px;">
                            <img alt="" class="van-image__img" data-src="${image.src}" src="${image.src}" lazy="loaded" style="object-fit: contain;">
                        </div>
                    </div>
                `;                
                // Agregar la miniatura al contenedor
                $('.imgBaneer_box_small').append(slide);
                if(!band){
                    // Marcar la miniatura activa
                    if (i === index) {
                        $('.imgBaneer_box_small .banner_img_small').eq(i).addClass('img_active'); // Marcar la miniatura activa
                    } else {
                        $('.imgBaneer_box_small .banner_img_small').eq(i).removeClass('img_active'); // Eliminar la clase activa de otras miniaturas
                    }
                }else{
                    // Marcar la miniatura activa                    
                    if (image.selected) {
                        $('.imgBaneer_box_small .banner_img_small').eq(i).addClass('img_active'); // Marcar la miniatura activa
                    } else {
                        $('.imgBaneer_box_small .banner_img_small').eq(i).removeClass('img_active'); // Eliminar la clase activa de otras miniaturas
                    }
                }                
            });
        }

        // Cambiar imágenes cuando se selecciona un color exterior
        //$('.product-option .img').on('click', function() {
        $(document).on('click', '.product-option-1 .img', function() {
            // Obtener el color seleccionado
            currentColor = $(this).attr('_g-value');
            // Cambiar el nombre del color en el título
            $('.title_name.change_en.color span').text(currentColor);
            color_int = $('.product-option-4 .img.img_active').attr('_g-value');   
            // Asignar las imágenes correspondientes al color seleccionado
            currentModel = $('#model-title').text();
            currentVersion =  $('.three_one_active').attr('_g-value');
            imagesc = accederAImagenesPorColor(currentModel, currentVersion, currentColor); 
            images = imagesc[color_int];
            //images = imagesByColor[currentColor][color_int];
            // Reiniciar el índice de imagen a 0 (primer imagen del color seleccionado)
            currentIndex = 0;
            // Cambiar la imagen principal y las miniaturas
            changeImage(currentIndex, false);
            // Marcar la miniatura activa
            $('.product-option-1 .img').removeClass('img_active');
            $(this).addClass('img_active');


            // Obtener el valor del color seleccionado (_g-value)
            var selectedColor = $(this).attr('_g-value');
            // Verificar si el color está en el array colorInfo
            var colorInfo = obtenerColorInfo(currentModel, currentVersion, selectedColor);
            LoadTecho(colorInfo, currentModel);
            // if (colorInfo[selectedColor]) {
            //     // Obtener la información del color seleccionado
            //     var colorDetails = colorInfo[selectedColor];

            //     // Actualizar el texto de la descripción del color en #color_techo
            //     $('#color_techo span').text(colorDetails.description);

            //     // Actualizar la imagen en .step2_all
            //     $('.step2_all .product-option-3 .img img').attr({
            //         'src': colorDetails.imageUrl,
            //         'data-src': colorDetails.imageUrl
            //     });

            //     // Marcar la imagen seleccionada como activa
            //     //$('.product-option-1 .img').removeClass('img_active');
            //     //#07c160$(this).addClass('img_active');
            // }


        });

        function LoadTecho(colorInfo, modelo){
            if(modelo == "ZEEKR 001"){
                $('#div_color_techo').show();            
                if (colorInfo) {
                    // Obtener la información del color seleccionado
                    var colorDetails = colorInfo;

                    // Actualizar el texto de la descripción del color en #color_techo
                    $('#color_techo span').text(colorDetails.description);

                    // Actualizar la imagen en .step2_all
                    $('.step2_all .product-option-3 .img img').attr({
                        'src': colorDetails.imageUrl,
                        'data-src': colorDetails.imageUrl
                    });

                    // Marcar la imagen seleccionada como activa
                    //$('.product-option-1 .img').removeClass('img_active');
                    //#07c160$(this).addClass('img_active');
                }
            }else{
                $('#div_color_techo').hide();            
            }
        }

        // Slider para PC
        $('.banner_left').click(function() {
            currentIndex--;
            if (currentIndex < 0) {
                currentIndex = images.length - 1;
            }
            changeImage(currentIndex, false);
        });

        $('.banner_right').click(function() {
            currentIndex++;
            if (currentIndex >= images.length) {
                currentIndex = 0;
            }
            changeImage(currentIndex, false);
        });

        //Cambio de imagen y miniatura cuando se hace clic en una miniatura
        $('.imgBaneer_box_small').on('click', '.banner_img_small', function() {
            var index = $(this).parent().index();  // Obtiene el índice del contenedor de la miniatura seleccionada             ;
            currentIndex = index;
            changeImage(currentIndex, false);  // Cambiar la imagen y la miniatura
        });

        // Slider para móvil (con swipe)
        //var startX = 0;
        //var endX = 0;
        //
        //$('.van-swipe').on('touchstart', function(event) {
        //    startX = event.originalEvent.touches[0].pageX;
        //});
        //
        //$('.van-swipe').on('touchend', function(event) {
        //    endX = event.originalEvent.changedTouches[0].pageX;
        //    if (startX - endX > 50) {
        //        currentIndex++;
        //        if (currentIndex >= images.length) {
        //            currentIndex = 0;
        //        }
        //        changeImage(currentIndex, false);
        //    } else if (endX - startX > 50) {
        //        currentIndex--;
        //        if (currentIndex < 0) {
        //            currentIndex = images.length - 1;
        //        }
        //        changeImage(currentIndex, false);
        //    }
        //});

        // Inicializar con la primera imagen del carousel
        changeImage(currentIndex, false);
    
        // Definimos las imágenes para cada color
        
        var currentIndex = 0;
        //var currentColor = 'Phantom Black'; // Color inicial por defecto
        color_int = $('.product-option-4 .img.img_active').attr('_g-value');
        currentVersion =  $('.three_one_active').attr('_g-value');
        imagesc = accederAImagenesPorColor(currentModel, currentVersion, currentColor); 
        var images = imagesc[color_int];
        //var images = imagesByColor[currentColor][color_int]; // Obtener las imágenes correspondientes al color
        // Función para actualizar el slider con las imágenes del color seleccionado
        function updateSlider() {
            // Vaciar el contenido actual de los items del slider
            $('.van-swipe__track').empty();   
    
            images.forEach(function(image) {
                var slide = `
                    <div data-v-5816e8b0="" class="van-swipe-item">
                        <div data-v-5816e8b0="" class="van-image banner_img_padd">
                            <img src="${image.src}" alt="" class="van-image__img" style="object-fit: contain;">
                        </div>
                    </div>
                `;
                $('.van-swipe__track').append(slide);
            });
            // Actualizar los indicadores de miniaturas
            var indicators = '';
            for (var i = 0; i < images.length; i++) {
                indicators += i === 0 ? '<i class="van-swipe__indicator van-swipe__indicator--active"></i>' : '<i class="van-swipe__indicator"></i>';
            }
            $('.van-swipe__indicators').html(indicators);
            // Actualizar la imagen principal
            $('#mainImage').attr('src', images[0]);
            // Cambiar el índice activo en los indicadores
            $('.van-swipe__indicators .van-swipe__indicator').removeClass('van-swipe__indicator--active');
            $('.van-swipe__indicators .van-swipe__indicator').eq(0).addClass('van-swipe__indicator--active');
        }

        // Cambiar la imagen principal y actualizar los indicadores
        function changeImageMovil(index) {            
            // Cambiar la imagen principal
            $('#mainImage').attr('src', images[index].src);

            // Cambiar el índice activo en los indicadores
            $('.van-swipe__indicators .van-swipe__indicator').removeClass('van-swipe__indicator--active');
            $('.van-swipe__indicators .van-swipe__indicator').eq(index).addClass('van-swipe__indicator--active');

            // Aplicar el efecto de transición en el track
            $('.van-swipe__track').css('transform', 'translateX(' + (-index * 100) + '%)');
        }

        // Detectar el gesto de deslizamiento (swipe)
        var startX = 0;
        var endX = 0;        
        $('.van-swipe').on('touchstart', function(event) {
            startX = event.originalEvent.touches[0].pageX;  // Guardar la posición inicial del dedo

        });        
        $('.van-swipe').on('touchend', function(event) {
            endX = event.originalEvent.changedTouches[0].pageX;  // Guardar la posición final del dedo
        
            // Calcular la diferencia en el movimiento horizontal
            if (startX - endX > 50) {  // Swipe hacia la izquierda (deslizar a la derecha en el carrusel)
                currentIndex++;
                if (currentIndex >= images.length) {
                    currentIndex = 0;  // Volver a la primera imagen
                }
                changeImageMovil(currentIndex);
            } else if (endX - startX > 50) {  // Swipe hacia la derecha (deslizar a la izquierda en el carrusel)
                currentIndex--;
                if (currentIndex < 0) {
                    currentIndex = images.length - 1;  // Volver a la última imagen
                }
                changeImageMovil(currentIndex);
            }
        });

        // Cambiar las imágenes cuando se selecciona un color exterior
        $(document).on('click', '.product-option-1 .img', function() {
        //$('.product-option-1 .img').on('click', function() {            
            currentColor = $(this).attr('_g-value');
            color_int = $('.product-option-4 .img.img_active').attr('_g-value');
            currentVersion =  $('.three_one_active').attr('_g-value');
            imagesc = accederAImagenesPorColor(currentModel, currentVersion, currentColor); 
            images = imagesc[color_int];
            //images = imagesByColor[currentColor][color_int]; // Cambiar las imágenes según el color
            // Actualizar el slider con las nuevas imágenes
            updateSlider();
            // Reiniciar el índice de la imagen al primer índice
            currentIndex = 0;
            // Actualizar la imagen principal y los indicadores
            changeImageMovil(currentIndex);
            // Marcar la miniatura activa
            $('.product-option-1 .img').removeClass('img_active');
            $(this).addClass('img_active');
            $('#colorint').val(color_int);
        });

        // Inicializar con la primera imagen
        //updateSlider();
        
});



function actualizarDatosTextoPorIndice(model) {

    if(model === 'ZEEKR 001' || model === 'ZEEKR X') {
        
        $("#paso2 .title11 .new_right").text("Saber más");
        $(".title11 .show_name").show();
        $("#paso2 .title11 .show_name").text("Saber más");
        $("#paso2 .three_left_title").text("Premium connected gratis por 3 años");
        $("paso2 .three_left_describe").text("Incluido");
    } else if(model === 'ZEEKR 7X') {
        $("#paso2 .title11 .new_right").text("ZEEKR Connected");
        $(".title11 .show_name").hide();
        $("#paso2 .three_left_title").text("Conexión estándar");
        $("#paso2 .three_left_describe").text("Incluido");
    }
    

}


