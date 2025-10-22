<?php
$data = file_get_contents('php://input');
$file = 'datos.json';
file_put_contents($file, $data, FILE_APPEND);
echo "Datos recibidos y guardados.";
?>