<?php

session_start();

include("icindekiler/baglan.php");

// Hocam burada giriş yapmayan kullanıcıların admin paneline erişmesini engelledim

if(!isset($_SESSION["kullanici"])){

header("Location:giris.php");

exit();

}

// Hocam burada admin panelinden ürün ekleme işlemi yaptım

if(isset($_POST["urun_ekle"])){

$urun_adi = $_POST["urun_adi"];

$urun_fiyat = $_POST["urun_fiyat"];

$urun_gorsel = $_POST["urun_gorsel"];

// Hocam burada prepared statement kullanarak güvenli veri ekleme yaptım

$sorgu = $baglan->prepare("INSERT INTO 251109040_urunler(urun_adi,urun_fiyat,urun_gorsel) VALUES(?,?,?)");

$sorgu->execute([$urun_adi,$urun_fiyat,$urun_gorsel]);

}

// Hocam burada ürün silme işlemini yaptım

if(isset($_GET["sil"])){

$id = $_GET["sil"];

$sil = $baglan->prepare("DELETE FROM 251109040_urunler WHERE id=?");

$sil->execute([$id]);

}

// Hocam burada veritabanındaki ürünleri listeledim

$urunler = $baglan->query("SELECT * FROM 251109040_urunler ORDER BY id DESC");

?>

<!DOCTYPE html>

<html lang="tr">

<head>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Paneli</title>

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>

<header class="y-ust-menu">

<h2>Yağmur Mağaza Admin</h2>

<nav class="y-menu-alani">

<a href="index.php">Siteye Git</a>

<a href="cikis.php">Çıkış Yap</a>

</nav>

</header>

<section class="y-admin-ust">

<h1>Admin Paneli</h1>

<p>Ürün ekleme, listeleme ve silme işlemleri</p>

</section>

<section class="y-admin-alani">

<div class="y-admin-form">

<h2>Yeni Ürün Ekle</h2>

<form method="POST">

<input type="text" name="urun_adi" placeholder="Ürün Adı" required>

<input type="text" name="urun_fiyat" placeholder="Ürün Fiyatı" required>

<input type="text" name="urun_gorsel" placeholder="Görsel Adı (telefon.jpg)" required>

<button type="submit" name="urun_ekle" class="y-buton">

Ürün Ekle

</button>

</form>

</div>

<div class="y-admin-tablo">

<h2>Ürün Listesi</h2>

<table class="y-fiyat-tablosu">

<tr>

<th>ID</th>

<th>Ürün</th>

<th>Fiyat</th>

<th>Görsel</th>

<th>İşlem</th>

</tr>

<?php foreach($urunler as $urun){ ?>

<tr>

<td><?php echo $urun["id"]; ?></td>

<td><?php echo $urun["urun_adi"]; ?></td>

<td><?php echo $urun["urun_fiyat"]; ?> TL</td>

<td>

<img src="images/<?php echo $urun["urun_gorsel"]; ?>" width="80">

</td>

<td>

<a href="admin.php?sil=<?php echo $urun["id"]; ?>" class="y-sil-buton">

Sil

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</section>
<script src="js/main.js"></script>
</body>

</html>