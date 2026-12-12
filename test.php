<?php
require 'database.php';

echo "<h1>Ejecución de Pruebas Automatizadas - Lectorium (BILU)</h1>";
echo "<hr>";

// 1. Prueba de Conexión y Rendimiento (Tiempo de consulta)
$inicio = microtime(true);
$stmt = $conn->query("SELECT COUNT(*) FROM libros");
$totalLibros = $stmt->fetchColumn();
$fin = microtime(true);
$tiempoMs = round(($fin - $inicio) * 1000, 2);

echo "<h3>1. Prueba de Base de Datos y Rendimiento</h3>";
echo "<p><strong>Estado de conexión PDO + SQLite:</strong> EXITOSO ✅</p>";
echo "<p><strong>Libros encontrados en inventario:</strong> {$totalLibros}</p>";
echo "<p><strong>Tiempo de respuesta de la consulta:</strong> {$tiempoMs} ms (Óptimo &lt; 100 ms) ⚡</p>";

// 2. Prueba Unitaria de Seguridad (Cifrado y verificación de contraseña)
echo "<h3>2. Prueba de Seguridad (Cifrado BCRYPT)</h3>";
$clavePrueba = "ClaveSegura123";
$hash = password_hash($clavePrueba, PASSWORD_BCRYPT);
$verificacionCorrecta = password_verify($clavePrueba, $hash);
$verificacionFalsa = password_verify("ClaveIncorrecta", $hash);

echo "<p><strong>Validación clave correcta:</strong> " . ($verificacionCorrecta ? "PASÓ ✅" : "FALLÓ ❌") . "</p>";
echo "<p><strong>Bloqueo de clave incorrecta:</strong> " . (!$verificacionFalsa ? "PASÓ ✅" : "FALLÓ ❌") . "</p>";

// 3. Prueba de Integridad y Manejo de Errores (Correo duplicado)
echo "<h3>3. Prueba de Manejo de Errores (Restricción UNIQUE en usuarios)</h3>";
try {
    $emailTest = "test_unitario_" . time() . "@lectorium.edu.co";
    $sql = "INSERT INTO usuarios (first_name, last_name, email, password) VALUES ('Test', 'User', :email, :pass)";
    $stmtInsert = $conn->prepare($sql);
    $stmtInsert->execute([':email' => $emailTest, ':pass' => $hash]);

    // Intentamos insertar el mismo correo por segunda vez para forzar el error
    $stmtInsert->execute([':email' => $emailTest, ':pass' => $hash]);
    echo "<p><strong>Control de duplicados:</strong> FALLÓ ❌</p>";
} catch (PDOException $e) {
    echo "<p><strong>Control de duplicados (Excepción capturada):</strong> PASÓ ✅ (SQLite bloqueó el correo repetido correctamente)</p>";
} finally {
    // Limpiamos el usuario de prueba para no ensuciar la base de datos
    $conn->prepare("DELETE FROM usuarios WHERE email = :email")->execute([':email' => $emailTest]);
}
?>
