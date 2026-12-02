// Galería de Secuencia de Ambientes Inspiradores MOBEL
// Utiliza exclusivamente las imágenes de la carpeta images/galeria/

const MOBEL_GALLERY_SEQUENCE = {
  salas: [
    {
      id: "seq-sala-1",
      title: "Salón MOBEL de Elegancia Cálida",
      categoryName: "Salas de Estar",
      desc: "Composición contemporánea con acentos cálidos, iluminación cenital integrada y texturas nobles.",
      image: "images/galeria/Salón MOBEL de elegancia cálida.png",
      palette: ["#C5A059", "#4A453F", "#E5DDCF", "#1D1D1F"],
      hotspots: [
        { x: 48, y: 64, name: "Sala Living Royal Elegance", price: "$2,190", cat: "sofas" },
        { x: 74, y: 55, name: "Lámpara Colgante Cilindro Latón", price: "$280", cat: "accesorios" }
      ]
    },
    {
      id: "seq-sala-2",
      title: "Elegancia Moderna en MOBEL",
      categoryName: "Salas de Estar",
      desc: "Líneas puras, sofás modulares de alto gramaje y mesas auxiliares en ebanistería fina.",
      image: "images/galeria/Elegancia moderna en MOBEL.png",
      palette: ["#303030", "#D6C7B2", "#A69279", "#FAF8F5"],
      hotspots: [
        { x: 50, y: 60, name: "Sala Modular Escandinava", price: "$1,890", cat: "sofas" },
        { x: 25, y: 56, name: "Sitial Lounge Nogal", price: "$520", cat: "accesorios" }
      ]
    },
    {
      id: "seq-sala-3",
      title: "Showroom MOBEL: Concepto Abierto",
      categoryName: "Salas de Estar",
      desc: "Integración perfecta de área de estar y lectura con materiales sustentables certificados.",
      image: "images/galeria/Showroom MOBEL en tonos cálidos.png",
      palette: ["#BFA888", "#232323", "#F2EDE4", "#C5A059"],
      hotspots: [
        { x: 42, y: 62, name: "Sofá Cama Multiconfort Studio", price: "$1,120", cat: "sofas" },
        { x: 80, y: 58, name: "Aparador Mesón Nogal 180cm", price: "$890", cat: "accesorios" }
      ]
    }
  ],
  comedores: [
    {
      id: "seq-comedor-1",
      title: "Comedor MOBEL en Tonos Cálidos",
      categoryName: "Comedores Principales",
      desc: "Mesa con tablero biselado en roble natural combinada con sillas anatómicas de alta resistencia.",
      image: "images/galeria/Comedor MOBEL en tonos cálidos.png",
      palette: ["#5A3E2B", "#C5A059", "#D8CEBE", "#262626"],
      hotspots: [
        { x: 50, y: 60, name: "Comedor Gala Elegante 8 Puestos", price: "$2,480", cat: "comedores" },
        { x: 26, y: 62, name: "Silla Gala Tapizada", price: "$190", cat: "comedores" }
      ]
    },
    {
      id: "seq-comedor-2",
      title: "Comedor Moderno con Identidad MOBEL",
      categoryName: "Comedores Principales",
      desc: "Líneas escultóricas que celebran la arquitectura interior con confort ergonómico superior.",
      image: "images/galeria/Comedor moderno con identidad MOBEL.png",
      palette: ["#362B28", "#EFE9DF", "#1B1B1D", "#C5A059"],
      hotspots: [
        { x: 52, y: 58, name: "Comedor Redondo Monolítico Gran Formato", price: "$2,150", cat: "comedores" }
      ]
    },
    {
      id: "seq-comedor-3",
      title: "Comedor Contemporáneo Signature MOBEL",
      categoryName: "Comedores Principales",
      desc: "Fusión de estética moderna y funcionalidad para compartir momentos memorables alrededor de la mesa.",
      image: "images/galeria/Comedor moderno con logo MOBEL.png",
      palette: ["#443831", "#BFA980", "#282A2E", "#FAF8F5"],
      hotspots: [
        { x: 48, y: 62, name: "Comedor Familiar Convivio", price: "$1,450", cat: "comedores" }
      ]
    }
  ],
  camas: [
    {
      id: "seq-cama-1",
      title: "Dormitorio Moderno con Diseño MOBEL",
      categoryName: "Dormitorios",
      desc: "Santuario de descanso con cabecero acolchado de paneles geométricos y veladores integrados.",
      image: "images/galeria/Dormitorio moderno con diseño MOBEL.png",
      palette: ["#B5A898", "#4A433D", "#F7F5F0", "#C5A059"],
      hotspots: [
        { x: 50, y: 60, name: "Cama Master Imperial Acolchonada Velvet", price: "$1,850", cat: "camas" },
        { x: 80, y: 65, name: "Veladores Flotantes Roble", price: "$280", cat: "camas" }
      ]
    },
    {
      id: "seq-cama-2",
      title: "Suite Minimalista Zen",
      categoryName: "Dormitorios",
      desc: "Maderas claras secadas al horno combinadas con textiles suaves que garantizan relajación absoluta.",
      image: "images/portada/Dormitorio MOBEL con diseño y confort.png",
      palette: ["#C5B8A5", "#2B2824", "#EDE7DF", "#3E3B36"],
      hotspots: [
        { x: 52, y: 58, name: "Cama Suite Minimalista Roble", price: "$1,690", cat: "camas" }
      ]
    }
  ],
  detalles: [
    {
      id: "seq-det-1",
      title: "Showroom MOBEL en Tonos Cálidos",
      categoryName: "Sitiales & Credenzas",
      desc: "Colección exclusiva de aparadores, credenzas y butacas creadas para transformar esquinas y recibidores.",
      image: "images/galeria/Showroom MOBEL en tonos cálidos.png",
      palette: ["#825C38", "#2E2116", "#C5A059", "#F2EEE9"],
      hotspots: [
        { x: 52, y: 58, name: "Aparador & Credenza Buffet Mesón 180cm", price: "$890", cat: "accesorios" }
      ]
    },
    {
      id: "seq-det-2",
      title: "Sitial Teal Signature MOBEL",
      categoryName: "Sitiales & Credenzas",
      desc: "Acento cromático emblemático con base angular contemporánea y tapizado sedoso de alta durabilidad.",
      image: "images/accesorios/Sillón Teal MOBEL en Sala Moderna.png",
      palette: ["#0C5D66", "#173B45", "#C5A059", "#EDE6DB"],
      hotspots: [
        { x: 50, y: 62, name: "Sillón Teal Signature MOBEL", price: "$480", cat: "accesorios" }
      ]
    }
  ]
};
