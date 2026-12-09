CREATE TABLE productos (
    IdProducto INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    Producto VARCHAR(100) NOT NULL,
    Descripcion VARCHAR(255) NOT NULL,
    PrecioCompra DECIMAL(10, 2) NOT NULL,
    PrecioVenta DECIMAL(10, 2) NOT NULL,
    Existencia INT NOT NULL,
    CHECK (PrecioCompra > 0),
    CHECK (PrecioVenta >= PrecioCompra),
    CHECK (Existencia >= 0)
);