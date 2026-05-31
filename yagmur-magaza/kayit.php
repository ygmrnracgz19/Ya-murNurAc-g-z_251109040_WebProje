<?php

include("icindekiler/baglan.php");

// Hocam burada kullanıcı kayıt sistemi yaptım

if($_POST){

$isim = $_POST["isim"];

$email = $_POST["email"];

$sifre = $_POST["sifre"];

// Hocam burada şifreyi güvenli saklamak için hash kullandım

$sifreli = password_hash($sifre,PASSWORD_DEFAULT);

// Hocam burada SQL injection olmaması için prepared statement kullandım

$sorgu = $baglan->prepare("INSERT INTO 251109040_kullanicilar(isim,email,sifre) VALUES(?,?,?)");

$ekle = $sorgu->execute([$isim,$email,$sifreli]);

if($ekle){

$mesaj = "Kayıt başarılı";

}
else{

$mesaj = "Kayıt başarısız";

}

}

?>

<!DOCTYPE html>

<html lang="tr">

<head>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Kayıt Ol</title>

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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

<h2>Kayıt Ol</h2>

<?php

if(isset($mesaj)){

echo "<p>$mesaj</p>";

}

?>

<form method="POST">

<input type="text" name="isim" placeholder="Ad Soyad" required>

<input type="email" name="email" placeholder="E-Mail" required>

<input type="password" name="sifre" placeholder="Şifre" required>

<button class="y-buton">Kayıt Ol</button>

</form>

</div>

</section>
<script src="js/main.js"></script>
</body>

</html>