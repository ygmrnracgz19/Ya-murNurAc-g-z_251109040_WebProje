<?php

include("../icindekiler/baglan.php");

// Hocam burada API üzerinden yeni ürün ekleme işlemi yaptım

if($_POST){

$urun_adi = $_POST["urun_adi"];

$urun_fiyat = $_POST["urun_fiyat"];

$urun_gorsel = $_POST["urun_gorsel"];

// Hocam burada prepared statement kullanarak güvenli veri ekledim

$sorgu = $baglan->prepare("INSERT INTO 251109040_urunler(urun_adi,urun_fiyat,urun_gorsel) VALUES(?,?,?)");

$ekle = $sorgu->execute([$urun_adi,$urun_fiyat,$urun_gorsel]);

if($ekle){

echo "Ürün eklendi";

}
else{

echo "Hata oluştu";

}

}

?>