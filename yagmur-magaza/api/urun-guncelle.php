<?php

include("../icindekiler/baglan.php");

// Hocam burada ürün güncelleme işlemi yaptım

if($_POST){

$id = $_POST["id"];

$urun_adi = $_POST["urun_adi"];

$urun_fiyat = $_POST["urun_fiyat"];

// Hocam burada ürün bilgilerini güncelledim

$sorgu = $baglan->prepare("UPDATE 251109040_urunler SET urun_adi=?, urun_fiyat=? WHERE id=?");

$guncelle = $sorgu->execute([$urun_adi,$urun_fiyat,$id]);

if($guncelle){

echo "Ürün güncellendi";

}
else{

echo "Hata oluştu";

}

}

?>