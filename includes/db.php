<?php
$conn = new mysqli("lhcp3350.webapps.net", "vl2tjdok_lemm", "Mackyver", "vl2tjdok_spacet");

if ($conn->connect_error) {
    die("Erro na ligação: " . $conn->connect_error);
}
?>