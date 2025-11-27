<?php
/**
 * Script de prueba para verificar que los archivos CSV se están guardando correctamente
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html>\n";
echo "<html lang='es'>\n";
echo "<head>\n";
echo "    <meta charset='UTF-8'>\n";
echo "    <meta name='viewport' content='width=device-width, initial-scale=1.0'>\n";
echo "    <title>Prueba de Guardado CSV</title>\n";
echo "    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>\n";
echo "</head>\n";
echo "<body class='bg-light'>\n";
echo "<div class='container my-5'>\n";
echo "    <div class='card shadow'>\n";
echo "        <div class='card-header bg-primary text-white'>\n";
echo "            <h2 class='mb-0'>🔍 Prueba de Guardado de Archivos CSV</h2>\n";
echo "        </div>\n";
echo "        <div class='card-body'>\n";

// Obtener rutas
$ruta_base = dirname(__DIR__);
$carpeta_data = $ruta_base . DIRECTORY_SEPARATOR . 'data';
$archivo_boletos = $carpeta_data . DIRECTORY_SEPARATOR . 'boletos.csv';
$archivo_usuarios = $carpeta_data . DIRECTORY_SEPARATOR . 'usuarios.csv';
$archivo_log = $carpeta_data . DIRECTORY_SEPARATOR . 'compras_log.txt';

echo "<h4>📁 Información de Rutas</h4>\n";
echo "<table class='table table-bordered'>\n";
echo "<tr><th>Descripción</th><th>Ruta</th><th>Estado</th></tr>\n";
echo "<tr><td>Ruta Base</td><td><code>" . htmlspecialchars($ruta_base) . "</code></td><td>-</td></tr>\n";
echo "<tr><td>Carpeta Data</td><td><code>" . htmlspecialchars($carpeta_data) . "</code></td><td>" . (is_dir($carpeta_data) ? "✅ Existe" : "❌ No existe") . "</td></tr>\n";
echo "<tr><td>Archivo Boletos</td><td><code>" . htmlspecialchars($archivo_boletos) . "</code></td><td>" . (file_exists($archivo_boletos) ? "✅ Existe" : "❌ No existe") . "</td></tr>\n";
echo "<tr><td>Archivo Usuarios</td><td><code>" . htmlspecialchars($archivo_usuarios) . "</code></td><td>" . (file_exists($archivo_usuarios) ? "✅ Existe" : "❌ No existe") . "</td></tr>\n";
echo "</table>\n";

echo "<h4>🔐 Verificación de Permisos</h4>\n";
echo "<table class='table table-bordered'>\n";
echo "<tr><th>Elemento</th><th>Lectura</th><th>Escritura</th><th>Permisos (octal)</th></tr>\n";

if (is_dir($carpeta_data)) {
    $perms = substr(sprintf('%o', fileperms($carpeta_data)), -4);
    echo "<tr><td>Carpeta Data</td>";
    echo "<td>" . (is_readable($carpeta_data) ? "✅ Sí" : "❌ No") . "</td>";
    echo "<td>" . (is_writable($carpeta_data) ? "✅ Sí" : "❌ No") . "</td>";
    echo "<td><code>" . $perms . "</code></td></tr>\n";
}

if (file_exists($archivo_boletos)) {
    $perms = substr(sprintf('%o', fileperms($archivo_boletos)), -4);
    echo "<tr><td>Archivo Boletos</td>";
    echo "<td>" . (is_readable($archivo_boletos) ? "✅ Sí" : "❌ No") . "</td>";
    echo "<td>" . (is_writable($archivo_boletos) ? "✅ Sí" : "❌ No") . "</td>";
    echo "<td><code>" . $perms . "</code></td></tr>\n";
}

if (file_exists($archivo_usuarios)) {
    $perms = substr(sprintf('%o', fileperms($archivo_usuarios)), -4);
    echo "<tr><td>Archivo Usuarios</td>";
    echo "<td>" . (is_readable($archivo_usuarios) ? "✅ Sí" : "❌ No") . "</td>";
    echo "<td>" . (is_writable($archivo_usuarios) ? "✅ Sí" : "❌ No") . "</td>";
    echo "<td><code>" . $perms . "</code></td></tr>\n";
}

echo "</table>\n";

// Intentar escribir un archivo de prueba
echo "<h4>✍️ Prueba de Escritura</h4>\n";
$archivo_prueba = $carpeta_data . DIRECTORY_SEPARATOR . 'test_escritura.txt';
$contenido_prueba = "Prueba de escritura - " . date('Y-m-d H:i:s');

if (@file_put_contents($archivo_prueba, $contenido_prueba)) {
    echo "<div class='alert alert-success'>✅ Se pudo escribir el archivo de prueba correctamente</div>\n";
    echo "<p><strong>Archivo:</strong> <code>" . htmlspecialchars($archivo_prueba) . "</code></p>\n";
    echo "<p><strong>Contenido:</strong> " . htmlspecialchars($contenido_prueba) . "</p>\n";
    
    // Limpiar archivo de prueba
    @unlink($archivo_prueba);
} else {
    echo "<div class='alert alert-danger'>❌ NO se pudo escribir el archivo de prueba</div>\n";
    echo "<p><strong>Posibles causas:</strong></p>\n";
    echo "<ul>\n";
    echo "    <li>Permisos insuficientes en la carpeta data</li>\n";
    echo "    <li>El usuario de Apache/PHP no tiene acceso de escritura</li>\n";
    echo "    <li>SELinux o políticas de seguridad bloqueando la escritura</li>\n";
    echo "</ul>\n";
}

// Mostrar contenido de los archivos CSV
echo "<h4>📄 Contenido de Archivos CSV</h4>\n";

if (file_exists($archivo_boletos)) {
    echo "<h5>Boletos.csv</h5>\n";
    echo "<div class='table-responsive'>\n";
    echo "<table class='table table-sm table-striped'>\n";
    
    $fp = fopen($archivo_boletos, 'r');
    $primera_linea = true;
    while (($data = fgetcsv($fp)) !== FALSE) {
        if ($primera_linea) {
            echo "<thead><tr>";
            foreach ($data as $col) {
                echo "<th>" . htmlspecialchars($col) . "</th>";
            }
            echo "</tr></thead><tbody>";
            $primera_linea = false;
        } else {
            echo "<tr>";
            foreach ($data as $col) {
                echo "<td>" . htmlspecialchars($col) . "</td>";
            }
            echo "</tr>";
        }
    }
    echo "</tbody></table>\n";
    echo "</div>\n";
    fclose($fp);
} else {
    echo "<div class='alert alert-warning'>⚠️ El archivo boletos.csv no existe</div>\n";
}

if (file_exists($archivo_usuarios)) {
    echo "<h5>Usuarios.csv</h5>\n";
    echo "<div class='table-responsive'>\n";
    echo "<table class='table table-sm table-striped'>\n";
    
    $fp = fopen($archivo_usuarios, 'r');
    $primera_linea = true;
    while (($data = fgetcsv($fp)) !== FALSE) {
        if ($primera_linea) {
            echo "<thead><tr>";
            foreach ($data as $col) {
                echo "<th>" . htmlspecialchars($col) . "</th>";
            }
            echo "</tr></thead><tbody>";
            $primera_linea = false;
        } else {
            echo "<tr>";
            foreach ($data as $col) {
                echo "<td>" . htmlspecialchars($col) . "</td>";
            }
            echo "</tr>";
        }
    }
    echo "</tbody></table>\n";
    echo "</div>\n";
    fclose($fp);
} else {
    echo "<div class='alert alert-warning'>⚠️ El archivo usuarios.csv no existe</div>\n";
}

// Mostrar log de compras si existe
if (file_exists($archivo_log)) {
    echo "<h5>Log de Compras</h5>\n";
    echo "<pre class='bg-dark text-light p-3 rounded'>" . htmlspecialchars(file_get_contents($archivo_log)) . "</pre>\n";
}

echo "            <hr>\n";
echo "            <div class='text-center'>\n";
echo "                <a href='index.php' class='btn btn-primary'>🏠 Volver al Inicio</a>\n";
echo "                <a href='pages/seleccionar_asiento.php?viaje=V01' class='btn btn-success'>🎫 Probar Compra</a>\n";
echo "                <a href='pages/registro.php' class='btn btn-warning'>👤 Probar Registro</a>\n";
echo "            </div>\n";
echo "        </div>\n";
echo "    </div>\n";
echo "</div>\n";
echo "</body>\n";
echo "</html>\n";
?>
