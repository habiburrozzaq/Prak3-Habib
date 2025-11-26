<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Profil</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div id="wrapper">

  <header></header>

  <nav>
    <ul>
      <li><a href="index.php">Beranda</a></li>
      <li><a href="artikel.php">Artikel</a></li>
      <li>
        <a href="#">Profil</a>
        <ul class="submenu">
          <li><a href="profil.php">Tentang Kami</a></li>
          <li><a href="profil.php#hubungi">Hubungi Kami</a></li>
        </ul>
      </li>
    </ul>
  </nav>

  <article style="width:900px;">

    <div id="single" style="width:900px;">
      <h2>Tentang Kami</h2>
      <p>
        Website ini dibuat sebagai latihan dalam praktikum Pemrograman Web 
        menggunakan struktur HTML semantik dan CSS. Tujuan utamanya adalah 
        memberikan contoh layout sederhana namun rapi menggunakan kolom artikel, sidebar, 
        dan navigasi dropdown.
      </p>
    </div>

    <div id="single" id="hubungi" style="width:900px;">
      <h2 id="hubungi">Hubungi Kami</h2>
	  Jl. Willem Iskandar, Pasar V, Medan Estate<br>
	  Tel: +62-61-6615683<br>
	  Email: humas@uinsu.ac.id
    </div>
  </article>
</div>
</body>
</html>
