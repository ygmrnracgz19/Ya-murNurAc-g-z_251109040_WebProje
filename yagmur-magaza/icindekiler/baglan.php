<?php

// Hocam burada PDO kullandım çünkü veritabanı bağlantısını daha güvenli yapmak istedim

$host = "localhost";
$veritabani = "yagmur_magaza";
$kullanici = "root";
$sifre = "";

// Hocam burada try catch kullanarak hata kontrolü sağladım

try{

$baglan = new PDO("mysql:host=$host;dbname=$veritabani;charset=utf8",$kullanici,$sifre);

$baglan->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

}

catch(PDOException $hata){

die("Veritabanı bağlantısı başarısız");

}

?>