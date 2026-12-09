<?php
include_once "model/conexion.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php?msg=error");
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1]
]);

if ($id === null || $id === false) {
    header("Location: index.php?msg=error");
    exit;
}

/* Comprobar que existe */
$stmt = $conexion->prepare("SELECT IdProducto FROM productos WHERE IdProducto = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$existe = $stmt->get_result()->num_rows === 1;
$stmt->close();

if (!$existe) {
    header("Location: index.php?msg=error");
    exit;
}

/* Eliminar */
$stmt = $conexion->prepare("DELETE FROM productos WHERE IdProducto = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$borrado = $stmt->affected_rows === 1;
$stmt->close();
$conexion->close();

header("Location: index.php?msg=" . ($borrado ? "ok" : "error"));
exit;