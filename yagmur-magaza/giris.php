<?php

session_start();

include("icindekiler/baglan.php");

// Hocam burada kullanıcı giriş kontrolü yaptım

if($_POST){

$email = $_POST["email"];

$sifre = $_POST["sifre"];

// Hocam burada kullanıcıyı email bilgisine göre veritabanında arattım

$sorgu = $baglan->prepare("SELECT * FROM 251109040_kullanicilar WHERE email=?");

$sorgu->execute([$email]);

$kullanici = $sorgu->fetch(PDO::FETCH_ASSOC);

if($kullanici){

// Hocam burada girilen şifre ile veritabanındaki hashlenmiş şifreyi karşılaştırdım

if(password_verify($sifre,$kullanici["sifre"])){

$_SESSION["kullanici"] = $kullanici["id"];

header("Location:admin.php");

}
else{

$mesaj = "Şifre yanlış";

}

}
else{

$mesaj = "Kullanıcı bulunamadı";

}

}

?>

<!DOCTYPE html>

<html lang="tr">

<head>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Giriş Yap</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<header class="y-ust-menu">

<h2>Yağmur Mağaza</h2>

<nav class="y-menu-alani">

<a href="index.php">Anasayfa</a>

<a href="urunler.php">Ürünler</a>

<a href="iletisim.php">İletişim</a>

<a href="giris.php">Giriş</a>

<a href="kayit.php">Kayıt</a>

</nav>

</header>

<section class="y-giris-alani">

<div class="y-giris-kutusu">

<h2>Giriş Yap</h2>

<?php

if(isset($mesaj)){

echo "<p>$mesaj</p>";

}

?>

<form method="POST">

<input type="email" name="email" placeholder="E-Mail">

<input type="password" name="sifre" placeholder="Şifre">

<button class="y-buton">Giriş Yap</button>

</form>

</div>

</section>
<script src="js/main.js"></script>
</body>

</html>