<?php

include("../icindekiler/baglan.php");

// Hocam burada REST API üzerinden ürünleri JSON formatında listeledim

header("Content-Type:application/json");

$sorgu = $baglan->query("SELECT * FROM 251109040_urunler");

$urunler = $sorgu->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($urunler);

?>