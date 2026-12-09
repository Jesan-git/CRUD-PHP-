DROP TABLE IF EXISTS productos;

CREATE TABLE productos (
    IdProducto   INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    Producto     VARCHAR(100) NOT NULL,
    Descripcion  VARCHAR(255) NOT NULL,
    PrecioCompra DECIMAL(10, 2) NOT NULL,
    PrecioVenta  DECIMAL(10, 2) NOT NULL,
    Existencia   INT NOT NULL,
    CHECK (PrecioCompra > 0),
    CHECK (PrecioVenta >= PrecioCompra),
    CHECK (Existencia >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO productos (Producto, Descripcion, PrecioCompra, PrecioVenta, Existencia) VALUES
('Mouse inalámbrico', 'Mouse inalámbrico 2.4 GHz con receptor USB', 200.00, 350.00, 12),
('Mouse óptico', 'Mouse óptico con cable USB', 80.00, 150.00, 4),
('Mouse gamer', 'Mouse con iluminación RGB', 400.00, 650.00, 0),
('Teclado USB', 'Teclado estándar en español con cable USB', 150.00, 250.00, 15),
('Monitor 24 pulgadas', 'Monitor LED Full HD 24 pulgadas', 1800.00, 2500.00, 3),
('Memoria USB 64 GB', 'Memoria USB 3.0 de 64 GB', 90.00, 140.00, 30),
('Audífonos con micrófono', 'Audífonos de diadema con micrófono', 120.00, 220.00, 5),
('Cable HDMI 2 m', 'Cable HDMI de 2 metros', 35.00, 70.00, 25),
('Disco duro externo 1 TB', 'Disco duro portátil USB de 1 TB', 900.00, 1250.00, 2),
('Webcam HD', 'Cámara web 1080p con micrófono', 250.00, 400.00, 0);



