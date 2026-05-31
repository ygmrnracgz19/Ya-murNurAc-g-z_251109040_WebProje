<?php

include("../icindekiler/baglan.php");

// Hocam burada API üzerinden ürün silme işlemi yaptım

if(isset($_GET["id"])){

$id = $_GET["id"];

$sorgu = $baglan->prepare("DELETE FROM 251109040_urunler WHERE id=?");

$sorgu->execute([$id]);

echo "Ürün silindi";

}

?>