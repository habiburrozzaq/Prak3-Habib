<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Artikel</title>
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

  <article>
    <div id="single">
      <div id="t-images" style="background-image:url('assets/Gambar2.png')"></div>
      <h2>Belajar Web dengan HTML + CSS3</h2>
      <p>
        Artikel ini membahas dasar-dasar pembuatan halaman web modern 
        menggunakan HTML5 dan CSS3, termasuk struktur semantik dan layout responsif.
      </p>
      <div id="more"><a href="#">Baca selengkapnya</a></div>
    </div>

    <div id="single">
      <div id="t-images" style="background-image:url('assets/Gambar3.png')"></div>
      <h2>Mockup Web Menggunakan Word</h2>
      <p>
        Cara membuat desain awal (mockup) website hanya menggunakan Microsoft Word 
        sebelum diimplementasikan ke HTML & CSS.
      </p>
      <div id="more"><a href="#">Baca selengkapnya</a></div>
    </div>
  </article>
</div>
</body>
</html>