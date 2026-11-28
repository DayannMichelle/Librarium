<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$dbPath = __DIR__ . '/database/librarium.sqlite';

if (!file_exists(dirname($dbPath))) {
    mkdir(dirname($dbPath), 0777, true);
}

try {
    $conn = new PDO("sqlite:" . $dbPath);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Crear las 3 tablas automáticamente si aún no existen
    $conn->exec("CREATE TABLE IF NOT EXISTS usuarios (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        first_name TEXT NOT NULL,
        last_name TEXT NOT NULL,
        email TEXT NOT NULL UNIQUE,
        password TEXT NOT NULL,
        phone TEXT,
        birthdate TEXT,
        gender TEXT
    )");

    $conn->exec("CREATE TABLE IF NOT EXISTS libros (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        titulo TEXT NOT NULL,
        autor TEXT NOT NULL,
        genero TEXT NOT NULL,
        numero_topografico TEXT NOT NULL
    )");

    $conn->exec("CREATE TABLE IF NOT EXISTS prestamos (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        libro_id INTEGER NOT NULL,
        estado TEXT NOT NULL DEFAULT 'prestado',
        fecha_prestamo TEXT DEFAULT CURRENT_TIMESTAMP,
        fecha_devolucion TEXT,
        FOREIGN KEY (user_id) REFERENCES usuarios(id),
        FOREIGN KEY (libro_id) REFERENCES libros(id)
    )");

} catch (PDOException $e) {
    die('Connection Failed: ' . $e->getMessage());
}
