CREATE TABLE categorias (
  id int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  categoria text NOT NULL,
  fecha timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
);

--
-- Volcado de datos para la tabla categorias
--

INSERT INTO categorias (id, categoria, fecha) VALUES
(1, 'Equipos Electromecánicos', '2017-12-21 20:53:29'),
(2, 'Taladros', '2017-12-21 20:53:29'),
(3, 'Andamios', '2017-12-21 20:53:29'),
(4, 'Generadores de energía', '2017-12-21 20:53:29'),
(5, 'Equipos para construcción', '2017-12-21 20:53:29'),
(6, 'Martillos mecánicos', '2017-12-21 23:06:40');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla clientes
--

CREATE TABLE clientes (
  id int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nombre text NOT NULL,
  documento int(11) NOT NULL,
  email text NOT NULL,
  telefono text NOT NULL,
  direccion text NOT NULL,
  fecha_nacimiento date NOT NULL,
  fecha_edicion datetime NOT NULL,
  fecha_registro timestamp NOT NULL DEFAULT 
  current_timestamp() ON UPDATE current_timestamp()
);

--
-- Volcado de datos para la tabla clientes
--

INSERT INTO clientes (id, nombre, documento, email, telefono, direccion, fecha_nacimiento, fecha_edicion, fecha_registro) VALUES
(3, 'Juan Villegas', 2147483647, 'juan@hotmail.com', '(300) 341-2345', 'Calle 23 # 45 - 56', '1980-11-02', '2022-08-08 21:48:51', '2022-08-10 02:50:05'),
(4, 'Pedro Pérez', 2147483647, 'pedro@gmail.com', '(399) 876-5432', 'Calle 34 N33 -56', '1970-08-07', '2022-08-08 20:47:37', '2022-08-09 01:47:37'),
(5, 'Miguel Murillo', 325235235, 'miguel@hotmail.com', '(254) 545-3446', 'calle 34 # 34 - 23', '1976-03-04', '2022-08-09 01:47:37', '2017-12-23 23:25:51');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla productos
--

CREATE TABLE productos (
  id int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  id_categoria int(11) NOT NULL,
  codigo text NOT NULL,
  descripcion text NOT NULL,
  imagen text NOT NULL,
  stock int(11) NOT NULL,
  precio_compra float NOT NULL,
  precio_venta float NOT NULL,
  ventas int(11) NOT NULL,
  fecha timestamp NOT NULL DEFAULT current_timestamp() 
  ON UPDATE current_timestamp(),
  FOREIGN KEY(id_categoria) REFERENCES categorias(id)
);

--
-- Volcado de datos para la tabla productos
--

INSERT INTO productos (id, id_categoria, codigo, descripcion, imagen, stock, precio_compra, precio_venta, ventas, fecha) VALUES
(1, 1, '101', 'Aspiradora Industrial ', 'view/img/productos/101/105.png', 11, 1000, 1200, 4, '2022-08-10 02:49:59'),
(2, 1, '102', 'Plato Flotante para Allanadora', 'view/img/productos/102/940.jpg', 6, 4500, 6300, 3, '2022-08-09 01:47:37'),
(3, 1, '103', 'Compresor de Aire para pintura', 'view/img/productos/103/763.jpg', 15, 3000, 4200, 5, '2022-08-10 02:49:59'),
(4, 1, '104', 'Cortadora de Adobe sin Disco ', 'view/img/productos/104/957.jpg', 16, 4000, 5600, 7, '2022-08-10 02:49:59'),
(5, 1, '105', 'Cortadora de Piso sin Disco ', 'view/img/productos/105/630.jpg', 14, 1540, 2156, 10, '2022-08-09 01:48:51'),
(6, 1, '106', 'Disco Punta Diamante ', 'view/img/productos/106/635.jpg', 17, 1100, 1540, 4, '2022-08-06 05:25:27'),
(7, 1, '107', 'Extractor de Aire ', 'view/img/productos/107/848.jpg', 13, 1540, 2156, 8, '2022-08-09 04:21:10'),
(8, 1, '108', 'Guadañadora ', 'view/img/productos/108/163.jpg', 17, 1540, 2156, 3, '2022-08-06 05:55:53'),
(9, 1, '109', 'Hidrolavadora Eléctrica ', 'view/img/productos/109/769.jpg', 18, 2600, 3640, 2, '2022-08-06 05:24:34'),
(10, 1, '110', 'Hidrolavadora Gasolina', 'view/img/productos/110/582.jpg', 20, 2210, 3094, 0, '2017-12-23 23:27:27'),
(11, 1, '111', 'Motobomba a Gasolina', 'view/img/productos/default/anonymous.png', 20, 2860, 4004, 0, '2017-12-21 21:56:28'),
(12, 1, '112', 'Motobomba El?ctrica', 'view/img/productos/default/anonymous.png', 20, 2400, 3360, 0, '2017-12-21 21:56:28'),
(13, 1, '113', 'Sierra Circular ', 'view/img/productos/default/anonymous.png', 20, 1100, 1540, 0, '2017-12-21 21:56:28'),
(14, 1, '114', 'Disco de tugsteno para Sierra circular', 'view/img/productos/default/anonymous.png', 20, 4500, 6300, 0, '2017-12-21 21:56:28'),
(15, 1, '115', 'Soldador Electrico ', 'view/img/productos/default/anonymous.png', 20, 1980, 2772, 0, '2017-12-21 21:56:28'),
(16, 1, '116', 'Careta para Soldador', 'view/img/productos/default/anonymous.png', 20, 4200, 5880, 0, '2017-12-21 21:56:28'),
(17, 1, '117', 'Torre de iluminacion ', 'view/img/productos/default/anonymous.png', 20, 1800, 2520, 0, '2017-12-21 21:56:28'),
(18, 2, '201', 'Martillo Demoledor de Piso 110V', 'view/img/productos/default/anonymous.png', 20, 5600, 7840, 0, '2017-12-21 21:56:28'),
(19, 2, '202', 'Muela o cincel martillo demoledor piso', 'view/img/productos/default/anonymous.png', 20, 9600, 13440, 0, '2017-12-21 21:56:28'),
(20, 2, '203', 'Taladro Demoledor de muro 110V', 'view/img/productos/default/anonymous.png', 20, 3850, 5390, 0, '2017-12-21 21:56:28'),
(21, 2, '204', 'Muela o cincel martillo demoledor muro', 'view/img/productos/default/anonymous.png', 20, 9600, 13440, 0, '2017-12-21 21:56:28'),
(22, 2, '205', 'Taladro Percutor de 1/2 Madera y Metal', 'view/img/productos/default/anonymous.png', 20, 8000, 11200, 0, '2017-12-21 22:28:24'),
(23, 2, '206', 'Taladro Percutor SDS Plus 110V', 'view/img/productos/default/anonymous.png', 20, 3900, 5460, 0, '2017-12-21 21:56:28'),
(24, 2, '207', 'Taladro Percutor SDS Max 110V (Mineria)', 'view/img/productos/default/anonymous.png', 20, 4600, 6440, 0, '2017-12-21 21:56:28'),
(25, 3, '301', 'Andamio colgante', 'view/img/productos/default/anonymous.png', 20, 1440, 2016, 0, '2017-12-21 21:56:28'),
(26, 3, '302', 'Distanciador andamio colgante', 'view/img/productos/default/anonymous.png', 20, 1600, 2240, 0, '2017-12-21 21:56:28'),
(27, 3, '303', 'Marco andamio modular ', 'view/img/productos/default/anonymous.png', 20, 900, 1260, 0, '2017-12-21 21:56:28'),
(28, 3, '304', 'Marco andamio tijera', 'view/img/productos/default/anonymous.png', 20, 100, 140, 0, '2017-12-21 21:56:28'),
(29, 3, '305', 'Tijera para andamio', 'view/img/productos/default/anonymous.png', 20, 162, 226, 0, '2017-12-21 21:56:28'),
(30, 3, '306', 'Escalera interna para andamio', 'view/img/productos/default/anonymous.png', 20, 270, 378, 0, '2017-12-21 21:56:28'),
(31, 3, '307', 'Pasamanos de seguridad', 'view/img/productos/default/anonymous.png', 20, 75, 105, 0, '2017-12-21 21:56:28'),
(32, 3, '308', 'Rueda giratoria para andamio', 'view/img/productos/default/anonymous.png', 20, 168, 235, 0, '2017-12-21 21:56:28'),
(33, 3, '309', 'Arnes de seguridad', 'view/img/productos/default/anonymous.png', 20, 1750, 2450, 0, '2017-12-21 21:56:28'),
(34, 3, '310', 'Eslinga para arnes', 'view/img/productos/default/anonymous.png', 20, 175, 245, 0, '2017-12-21 21:56:28'),
(35, 3, '311', 'Plataforma Met?lica', 'view/img/productos/default/anonymous.png', 20, 420, 588, 0, '2017-12-21 21:56:28'),
(36, 4, '401', 'Planta Electrica Diesel 6 Kva', 'view/img/productos/default/anonymous.png', 20, 3500, 4900, 0, '2017-12-21 21:56:28'),
(37, 4, '402', 'Planta Electrica Diesel 10 Kva', 'view/img/productos/default/anonymous.png', 20, 3550, 4970, 0, '2017-12-21 21:56:28'),
(38, 4, '403', 'Planta Electrica Diesel 20 Kva', 'view/img/productos/default/anonymous.png', 20, 3600, 5040, 0, '2017-12-21 21:56:28'),
(39, 4, '404', 'Planta Electrica Diesel 30 Kva', 'view/img/productos/default/anonymous.png', 20, 3650, 5110, 0, '2017-12-21 21:56:28'),
(40, 4, '405', 'Planta Electrica Diesel 60 Kva', 'view/img/productos/default/anonymous.png', 20, 3700, 5180, 0, '2017-12-21 21:56:28'),
(41, 4, '406', 'Planta Electrica Diesel 75 Kva', 'view/img/productos/default/anonymous.png', 20, 3750, 5250, 0, '2017-12-21 21:56:28'),
(42, 4, '407', 'Planta Electrica Diesel 100 Kva', 'view/img/productos/default/anonymous.png', 20, 3800, 5320, 0, '2017-12-21 21:56:28'),
(43, 4, '408', 'Planta Electrica Diesel 120 Kva', 'view/img/productos/default/anonymous.png', 20, 3850, 5390, 0, '2017-12-21 21:56:28'),
(44, 5, '501', 'Escalera de Tijera Aluminio ', 'view/img/productos/default/anonymous.png', 20, 350, 490, 0, '2017-12-21 21:56:28'),
(45, 5, '502', 'Extension Electrica ', 'view/img/productos/default/anonymous.png', 20, 370, 518, 0, '2017-12-21 21:56:28'),
(46, 5, '503', 'Gato tensor', 'view/img/productos/default/anonymous.png', 20, 380, 532, 0, '2017-12-21 21:56:28'),
(47, 5, '504', 'Lamina Cubre Brecha ', 'view/img/productos/default/anonymous.png', 20, 380, 532, 0, '2017-12-21 21:56:28'),
(48, 5, '505', 'Llave de Tubo', 'view/img/productos/default/anonymous.png', 20, 480, 672, 0, '2017-12-21 21:56:28'),
(49, 5, '506', 'Manila por Metro', 'view/img/productos/default/anonymous.png', 20, 600, 840, 0, '2017-12-21 21:56:28'),
(50, 5, '507', 'Polea 2 canales', 'view/img/productos/default/anonymous.png', 20, 900, 1260, 0, '2017-12-21 21:56:28'),
(51, 5, '508', 'Tensor', 'view/img/productos/default/anonymous.png', 20, 100, 140, 0, '2017-12-21 21:56:28'),
(52, 5, '509', 'Bascula ', 'view/img/productos/default/anonymous.png', 20, 130, 182, 0, '2017-12-21 21:56:28'),
(53, 5, '510', 'Bomba Hidrostatica', 'view/img/productos/default/anonymous.png', 20, 770, 1078, 0, '2017-12-21 21:56:28'),
(54, 5, '511', 'Chapeta', 'view/img/productos/default/anonymous.png', 20, 660, 924, 0, '2017-12-21 21:56:28'),
(55, 5, '512', 'Cilindro muestra de concreto', 'view/img/productos/default/anonymous.png', 20, 400, 560, 0, '2017-12-21 21:56:28'),
(56, 5, '513', 'Cizalla de Palanca', 'view/img/productos/default/anonymous.png', 20, 450, 630, 0, '2017-12-21 21:56:28'),
(57, 5, '514', 'Cizalla de Tijera', 'view/img/productos/default/anonymous.png', 20, 580, 812, 0, '2017-12-21 21:56:28'),
(58, 5, '515', 'Coche llanta neumatica', 'view/img/productos/default/anonymous.png', 20, 420, 588, 0, '2017-12-21 21:56:28'),
(59, 5, '516', 'Cono slump', 'view/img/productos/default/anonymous.png', 20, 140, 196, 0, '2017-12-21 21:56:28'),
(60, 5, '517', 'Cortadora de Baldosin', 'view/img/productos/default/anonymous.png', 20, 930, 1302, 0, '2017-12-21 21:56:28');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla usuarios
--

CREATE TABLE usuarios (
  id int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nombre text NOT NULL,
  usuario text NOT NULL,
  password text NOT NULL,
  perfil text NOT NULL,
  foto text NOT NULL,
  estado int(11) NOT NULL,
  ultimo_login datetime NOT NULL,
  fecha_registro timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
);

--
-- Volcado de datos para la tabla usuarios
--

INSERT INTO usuarios (id, nombre, usuario, password, perfil, foto, estado, ultimo_login, fecha_registro) VALUES
(1, 'Administrador', 'admin', '$2a$07$asxx54ahjppf45sd87a5auXBm1Vr2M1NV5t/zNQtGHGpS5fFirrbG', 'Administrador', 'view/img/usuarios/admin/191.jpg', 1, '2022-08-09 17:12:46', '2022-08-09 22:12:46'),
(57, 'Juan Fernando Urrego', 'juan', '$2a$07$asxx54ahjppf45sd87a5auwRi.z6UsW7kVIpm0CUEuCpmsvT2sG6O', 'Vendedor', 'view/img/usuarios/juan/461.jpg', 1, '2017-12-21 12:07:24', '2017-12-21 17:07:24'),
(58, 'Julio Gómez', 'julio', '$2a$07$asxx54ahjppf45sd87a5auQhldmFjGsrgUipGlmQgDAcqevQZSAAC', 'Especial', 'view/img/usuarios/julio/100.png', 1, '2017-12-21 12:07:39', '2017-12-21 17:07:39'),
(59, 'Ana Gonzalez', 'ana', '$2a$07$asxx54ahjppf45sd87a5auLd2AxYsA/2BbmGKNk2kMChC3oj7V0Ca', 'Vendedor', 'view/img/usuarios/ana/260.png', 1, '2017-12-23 15:28:37', '2017-12-23 20:28:37');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla ventas
--

CREATE TABLE ventas (
  id int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  codigo int(11) NOT NULL,
  id_cliente int(11) NOT NULL,
  id_vendedor int(11) NOT NULL,
  impuesto float NOT NULL,
  neto float NOT NULL,
  total float NOT NULL,
  metodo_pago text NOT NULL,
  fecha timestamp NOT NULL,
  FOREIGN KEY(id_cliente) REFERENCES clientes(id),
  FOREIGN KEY(id_vendedor) REFERENCES usuarios(id)
);

--
-- Volcado de datos para la tabla ventas
--

INSERT INTO ventas (id, codigo, id_cliente, id_vendedor, impuesto, neto, total, metodo_pago, fecha) VALUES
(17, 10001, 3, 1, 3648, 19200, 22848, 'Efectivo', '2017-12-24 01:11:04'),
(18, 10002, 3, 1, 36.96, 3696, 3732.96, 'Efectivo', '2022-08-06 04:02:38'),
(19, 10003, 4, 1, 73.92, 3696, 3769.92, 'Efectivo', '2022-08-06 04:13:50'),
(29, 10004, 3, 1, 294, 9800, 10094, 'Efectivo', '2022-08-06 05:37:54'),
(30, 10005, 3, 1, 1008.28, 7756, 8764.28, 'Efectivo', '2022-08-06 05:45:20'),
(32, 10006, 3, 1, 826.28, 6356, 7182.28, 'Efectivo', '2022-08-09 01:48:51');

--
-- Índices para tablas volcadas
--
-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla detalleventa
--

CREATE TABLE detalleventa (
  id_venta int(11) NOT NULL,
  id_producto int(11) NOT NULL,
  cantidad_venta int(11) NOT NULL,
  precio_venta float NOT NULL,
  PRIMARY KEY(id_venta,id_producto),
  FOREIGN KEY(id_venta) REFERENCES ventas(id),
  FOREIGN KEY(id_producto) REFERENCES productos(id)
);

--
-- Volcado de datos para la tabla detalleventa
--

INSERT INTO detalleventa (id_venta, id_producto, cantidad_venta, precio_venta) VALUES
(30, 7, 1, 2156),
(30, 8, 1, 2156),
(32, 3, 1, 4200),
(32, 5, 1, 2156);
