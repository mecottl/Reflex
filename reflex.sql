-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 07-12-2025 a las 23:04:52
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `proyecto`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `articulos`
--

CREATE TABLE `articulos` (
  `id` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `resumen` text NOT NULL,
  `contenido` text NOT NULL,
  `imagen` varchar(255) NOT NULL,
  `fecha` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `articulos`
--

INSERT INTO `articulos` (`id`, `titulo`, `resumen`, `contenido`, `imagen`, `fecha`) VALUES
(1, 'Guía definitiva para limpiar espejos', 'Olvídate de las marcas y pelusas. Te enseñamos el secreto de los profesionales para un brillo perfecto.', 'Para limpiar tu espejo sin dejar rastros, evita los limpiadores multiusos comunes. La mejor mezcla es una parte de vinagre blanco por cuatro de agua tibia. <br><br>Usa siempre un paño de microfibra (nunca papel de cocina, que deja residuos). Realiza movimientos en forma de \"S\" desde arriba hacia abajo, nunca en círculos, para evitar marcas de secado. Si el espejo tiene luz LED, asegúrate de que esté apagado y frío antes de empezar.', 'uploads/guia1.png', '2025-12-05'),
(2, 'Espejos y Feng Shui: Dónde colocarlos', 'La energía de tu hogar puede cambiar drásticamente según la ubicación de tus espejos. Descubre los puntos clave.', 'Según el Feng Shui, los espejos duplican lo que reflejan. Por eso, es excelente colocarlos frente a una mesa de comedor (duplica la abundancia) o una vista hermosa del jardín. <br><br>Sin embargo, evita colocarlos justo frente a la puerta de entrada (la energía rebota y se va) o frente a la cama (puede interferir con el descanso y provocar insomnio). Un espejo en el pasillo largo ayuda a que la energía fluya más suavemente.', 'uploads/guia2.png', '2025-11-28'),
(3, 'Iluminación ideal para tu tocador', '¿Luz cálida o fría? Aprende a elegir la temperatura de color correcta para maquillarte sin errores.', 'El error más común es usar luz amarilla (cálida) en el baño. Esto oculta imperfecciones que luego se ven a la luz del día. <br><br>Lo ideal para maquillarse o afeitarse es una luz neutra, alrededor de los 4000K a 4500K. Esta luz imita la luz natural del día y ofrece la reproducción de color más fiel. Nuestros espejos LED \"Reflex Pro\" vienen configurados exactamente en este rango para garantizar resultados profesionales.', 'uploads/guia3.png', '2025-11-15'),
(4, 'Trucos para ampliar espacios pequeños', '¿Tu habitación se siente encerrada? Descubre cómo duplicar visualmente los metros cuadrados de tu hogar usando reflejos estratégicos.', 'El espejo es la \"ventana mágica\" del diseño de interiores. Si tienes una sala pequeña o un pasillo estrecho, la regla de oro es colocar un espejo de gran formato justo enfrente de una ventana.<br><br>Esto no solo rebota la luz natural iluminando los rincones oscuros, sino que engaña al ojo humano creando una sensación de profundidad inmediata. Para pasillos, evita ponerlos al final (hace que parezca un túnel infinito); mejor colócalos en las paredes laterales para \"ensanchar\" el camino.', 'uploads/guia4.png', '2025-10-20'),
(5, 'Tendencia: ¿Por qué elegir espejos redondos?', 'Las líneas curvas han llegado para quedarse. Aprende a suavizar la rigidez de tus muebles con formas orgánicas y circulares.', 'La mayoría de nuestros muebles (mesas, sofás, armarios, televisores) son rectangulares y con esquinas duras. Agregar un espejo redondo o con forma de \"cápsula\" rompe esa monotonía y aporta dinamismo y modernidad.<br><br>Son ideales para colocar sobre consolas en el recibidor o lavabos cuadrados, creando un contraste geométrico muy agradable a la vista. Además, en la psicología del diseño, las formas curvas se asocian con la calma y la fluidez.', 'uploads/guia5.png', '2025-10-05');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `categoria` varchar(255) NOT NULL,
  `descripcion` text NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `imagen` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `categoria`, `descripcion`, `precio`, `imagen`) VALUES
(4, 'Espejo Infinity LED', 'Baño', 'Espejo con efecto de profundidad infinita y luz LED perimetral. Ideal para baños modernos que buscan un toque futurista. Cuenta con sistema anti-vaho y sensor táctil.', 3500.00, 'uploads/espejo_infinity.png'),
(5, 'Espejo Sol Dorado', 'Sala', 'Pieza central decorativa con marco de metal acabado en pan de oro. Su diseño radial ilumina cualquier sala de estar o recibidor, aportando calidez y lujo.', 1200.50, 'uploads/espejo_sol.png'),
(6, 'Camerino Hollywood Pro', 'Recamara', 'El sueño de todo maquillista. Espejo de gran formato con 12 bombillas LED regulables en intensidad y temperatura. Incluye enchufe lateral para secadora o plancha.', 4800.00, 'uploads/espejo_hollywood.png'),
(7, 'Espejo Minimalista de Pie', 'Sala', 'Marco ultra delgado en aluminio negro mate. Altura de 1.80m perfecta para vestidores. Su soporte trasero permite inclinarlo o puede colgarse en la pared.', 2900.00, 'uploads/espejo_pie_negro.png'),
(8, 'Espejo Orgánico \"River\"', 'Sala', 'Forma irregular inspirada en las piedras de río. Sin marco, con bordes pulidos de seguridad. Perfecto para composiciones de pared estilo nórdico.', 1850.00, 'uploads/espejo_organico.png'),
(9, 'Espejo Arch Gold', 'Sala', 'Elegante forma de arco superior con marco dorado envejecido. Aporta amplitud visual y un toque clásico renovado a dormitorios y pasillos.', 3200.00, 'uploads/espejo_arch.png'),
(10, 'Smart Mirror Touch', 'Baño', 'Espejo inteligente con pantalla integrada para hora y temperatura. Conexión Bluetooth para música y tres tipos de iluminación ambiental.', 4100.00, 'uploads/espejo_smart.png'),
(11, 'Espejo Ventana Industrial', 'Sala', 'Diseño tipo ventanal con cuarterones de hierro forjado negro. Aporta un estilo loft industrial instantáneo a cualquier espacio amplio.', 2500.00, 'uploads/espejo_ventana.png'),
(12, 'Camerino Portátil', 'Recamara', 'Versión compacta de espejo con luces para tocadores pequeños. Base giratoria 360 grados y aumento 5x en una de sus caras.', 1500.00, 'uploads/espejo_makeup_mini.png'),
(13, 'Espejo Ovalado Retroiluminado', 'Baño', 'Diseño ovalado suave con luz trasera (backlight) que crea un halo acogedor en la pared. Resistente a la humedad y corrosión.', 2800.00, 'uploads/espejo_oval_led.jpg'),
(14, 'Espejo Eclipse', 'Comedor', 'Transforma tus cenas en experiencias inolvidables. Este espejo prescinde de marcos pesados para centrarse en lo esencial: la luz y el reflejo.', 3500.00, 'uploads/espejo_comedor.png');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `email`, `password`) VALUES
(1, 'gerardomecott@outlook.com', 'Fantastico1'),
(2, 'admin@admin.com', '123');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `articulos`
--
ALTER TABLE `articulos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `articulos`
--
ALTER TABLE `articulos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
