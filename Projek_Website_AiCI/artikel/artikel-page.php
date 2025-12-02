<?php
require '../backend/function.php';
$artikel = query("SELECT * FROM artikel ORDER BY id_artikel DESC");
$artikel2 = query("SELECT * FROM artikel ORDER BY id_artikel ASC");
?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Center Indonesia</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="style.css">   
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" /> 
</head>
<body>
    <!-- navbar -->
    <nav>
        <div class="left-menu">
            <ul>
                <li><a href="../profil/profil-page.php">Profil</a></li>
                <li><a href="../facilities/facilities-page.php">Facilities</a></li>
                <li><a href="../galeri/galeri-page.php">Galeri</a></li>
            </ul>
        </div>
        <div class="logo">
        <a href="../index.php"><img src="../assets/images/logo_ai_ci_color_landscape_removebg_preview_1.png" alt="Logo AiCI" style="height:40px;"></a>
        </div>
        <div class="right-menu">
            <ul>
                <li><a href="../program/program-page.php">Program</a></li>
                <li><a href="../artikel/artikel-page.php">Artikel</a></li>
                <li><a href="../contact/contact-page.php">Contact</a></li>
            </ul>
        </div>
    </nav>
    <!-- end nav -->

    <!-- Search bar -->
    <div class="container" style="padding: 40px 0px 5px 0px;">
        <div class="row justify-content-end">
            <div class="col-md-4">
                <div class="input-group rounded">
                    <input type="search" class="form-control rounded" placeholder="Search" aria-label="Search"
                        aria-describedby="search-addon" />
                    <span class="input-group-text border-0" id="search-addon">
                        <i class="fas fa-search"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- artikel -->
    <div class="container">
        <h3 class="card-title fw-bold">AiCI's Blog</h5>
        <div class="row">
            <?php foreach($artikel as $art) {?>
            <!-- Artikel 1 -->
            <div class="col-md-12 mb-4">
                <div class="card">
                    <div class="row g-0">
                        <!-- Bagian Kiri (Foto Artikel) -->
                        <div class="col-md-4">
                            <img src="img/<?php echo $art['foto']?>" class="img-fluid rounded-start" alt="Artikel Image">
                        </div>
                        <!-- Bagian Kanan (Judul dan Deskripsi Artikel) -->
                        <div class="col-md-8">
                            <div class="card-body">
                                <h5 class="card-title fw-bold"><?php echo $art["judul"]; ?></h5>
                                <p style="font-size: 11px; margin-top: -5px; color: grey;"><?php echo $art["tgl"]; ?></p>
                                <p class="card-text" ><?php echo $art["deskripsi"]; ?></p>
                                <br>
                                <a href="artikel-read.php?id_artikel= <?php echo $art["id_artikel"] ;?>" class="card-link">Baca Selengkapnya  <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>   
    </div>
    <!-- end artikel -->

    <hr>

    <!-- konten -->
    <div class="container my-5 swiper mySwiper">
        <!-- Baris Pertama -->
        <h3 class="card-title fw-bold">What's on AiCI?</h5>
        <div class="row swiper-wrapper">
            <!-- Card 1 -->
            <?php foreach($artikel2 as $art2) {?>
            <div class="col-md-4 mb-4">
                <div class="card swiper-slide" style="height: 500px;">
                    <img src="img/<?php echo $art2['foto']?>" class="card-img-top" alt="Konten 1">
                    <div class="card-body">
                        <h5 class="card-title fw-bold"><?php echo $art2["judul"]; ?></h5>
                        <p class="card-text" style="font-size: 11px; margin-top: -5px; color: grey;"><?php echo $art2["tgl"]; ?></p>
                        <p class="card-text"><?php echo $art2["deskripsi"]; ?></p>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>   
    <!-- end konten -->

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- Initialize Swiper -->
    <script>
    var swiper = new Swiper(".mySwiper", {
        slidesPerView: 3,
        spaceBetween: 30,
        pagination: {
        el: ".swiper-pagination",
        clickable: true,
        },
    });
    </script>

    <!-- footer -->
    <footer>
        <div class="footer-left">
            <div class="logo">
                <img src="../assets/images/aici.png" alt="Logo AiCI">
            </div>
            <p>Gd. Laboratorium Riset Multidisiplin Pertamina<br />FMIPA UI Lt. 4, Universitas Indonesia<br />Depok, Jawa Barat 16424</p>
        </div>
        <div class="footer-center">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.204306481957!2d106.82363607499167!3d-6.367600593622531!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69ed6f766ef0f9%3A0x1ed13c8f0c344b3d!2sArtificial%20Intelligence%20Center%20Indonesia%20(AiCI)!5e0!3m2!1sid!2sid!4v1714893818743!5m2!1sid!2sid" width="300" height="150" style="border:0; margin-top: 20px;" allowfullscreen="" loading="lazy"></iframe>
        </div>
        <div class="footer-right">
            <h5>Contact Us:</h5>
            <ul class="social-media" style="padding-top: 15px;">
                <li><a href="http://info@aici-umg.com/" target="_blank"><img src="../assets/images/gmail-removebg-preview.png" alt="Email"></a></li>
                <li><a href="https://www.linkedin.com/company/artificial-intelligence-center-indonesia/about/" target="_blank"><img src="../assets/images/linkedin-removebg-preview.png" alt="LinkedIn"></a></li>
                <li><a href="https://www.instagram.com/aici.official/" target="_blank"><img src="../assets/images/instagram-removebg-preview.png" alt="Instagram"></a></li>
                <li><a href="https://wa.me/6282110103938" target="_blank"><img src="../assets/images/whatsapp-removebg-preview.png" alt="WhatsApp"></a></li>
                <li><a href="tel:+6282110103938" target="_blank"><img src="../assets/images/call-removebg-preview.png" alt="PhoneCall"></a></li>
            </ul>
        </div>
    </footer>
    <!--- end footer --> 

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>