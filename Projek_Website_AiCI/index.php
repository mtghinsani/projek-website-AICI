<?php
require 'backend/function.php';
$artikel = query("SELECT * FROM artikel ORDER BY id_artikel DESC");
$artikel2 = query("SELECT * FROM artikel ORDER BY id_artikel ASC");

$image_tutor = query("SELECT * FROM tim WHERE jabatan = 'Tutor' ORDER BY id_tim ASC");

$mitra = query("SELECT * FROM mitra ORDER BY id_mitra ASC");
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
    <link rel="stylesheet" href="style1.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
   
    <style>
        .facilities-left {
            width: 50%;
        }

        .facilities-right {
            width: 35%;
        }

        .facilities-left2 {
            width: 50%;
        }

        .facilities-right2 {
            width: 45%;
        }
    </style>
</head>
<body>
    <!-- navbar -->
    <nav>
        <div class="left-menu">
            <ul>
                <li><a href="profil/profil-page.php">Profil</a></li>
                <li><a href="facilities/facilities-page.php">Facilities</a></li>
                <li><a href="galeri/galeri-page.php">Galeri</a></li>
            </ul>
        </div>
        <div class="logo">
            <img src="assets/images/logo_ai_ci_color_landscape_removebg_preview_1.png" alt="Logo AiCI" style="height:40px;">
        </div>
        <div class="right-menu">
            <ul>
                <li><a href="program/program-page.php">Program</a></li>
                <li><a href="artikel/artikel-page.php">Artikel</a></li>
                <li><a href="contact/contact-page.php">Contact</a></li>
            </ul>
        </div>
    </nav>
    <!-- end nav -->

    <!-- main section -->

    <!-- facilities section -->
    <section class="facilities-section" style="background: #065471; padding: 50px 200px 50px 200px;">
        <div class="f_container">
            <div class="facilities-left">
                <h2 class="section-title" style="color: white;">Artificial Intelligence Center Indonesia</h2>
                <p style="color: white;">Artificial Intelligence Center Indonesia (AICI) adalah pusat inovasi dan riset dalam bidang kecerdasan buatan di Indonesia. Bergabunglah bersama kami untuk merasakan pengalaman belajar yang menyenangkan dan membangun masa depan yang cerah.</p>
            </div>
            <div class="facilities-right">  
                <div id="logoCarousel" class="carousel slide" data-ride="carousel" style="border: solid; border-color: white; border-width:5px; border-radius:15px; width: 360px; height: 250px;">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="assets/images/hero1.jpg" style="width: 351px; height: 241px; border-radius: 10px 10px 10px 10px;;">
                        </div>
                        <div class="carousel-item">
                            <img src="assets/images/800-Robot-AlphaMini.jpg" style="width: 351px; height: 241px; border-radius: 10px 10px 10px 10px;;">
                        </div>
                        <!-- Tambahkan logo perusahaan lainnya di sini -->
                    </div>
                    <a class="carousel-control-prev" href="#logoCarousel" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="sr-only">Previous</span>
                    </a>

                    <a class="carousel-control-next" href="#logoCarousel" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="sr-only">Next</span>
                    </a> 
                </div>
            </div>
    </section>
    <!-- end section -->

    <!-- program section -->
    <section class="program-section" style="padding: 60px 70px 60px 70px;">
        <div class="container">
            <h2 class="section-title" style="padding-bottom: 20px;">Program Utama</h2>
            <div class="program-cards">
                <div class="program-card" style="background-color: #065471;">
                    <h3 style="color: white;">AI Day</h3>
                    <p style="color: white;">AI Day merupakan sebuah kegiatan yang dilaksanakan selama satu hari dengan tujuan untuk menumbuhkan minat, pengetahuan, dan keterampilan peserta didik dalam bidang artificial intelligence dengan cara yang...</p>
                </div>
                <div class="program-card">
                    <h3>AI Edu Fair</h3>
                    <p>Sebuah kegiatan yang dilaksanakan selama satu hari dengan tujuan untuk menumbuhkan rasa ingin tahu, pengetahuan, dan keterampilan peserta didik dalam bidang artificial intelligence. Selain itu, pada kegiatan ini...</p>
                </div>
                <div class="program-card"  style="background-color: #065471;">
                    <h3 style="color: white;">Preparing Artificial Intelligence (AI) Talents for...</h3>
                    <p style="color: white;">Merupakan program PT Artifisial Intelegensia Indonesia (AiCI) bekerjasama dengan Departemen Fisika FMIPA UI dan beberapa praktisi dalam lingkungan kerja start-up dan industri dalam bentuk Studi Independen...</p>
                </div>
            </div>
            <a href="program/program-page.php"><button class="detail-button" style="background-color: #ff0000;">Detail Program</button></a>
        </div>
    </section>
    <!-- end section -->

    <!-- section video --> 
    <section class="video-section" style="padding: 20px 200px 90px 200px;">
        <div class="video-container" style="background: #065471; padding: 10px;">
            <iframe width="560" height="450" src="https://www.youtube.com/embed/feSmPK-Xn0g?si=0-eC8wFNc5IlipUw" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </div>
    </section>
    <!-- end section -->

    <!-- facilities section -->
    <section class="facilities-section" style="background: #065471; padding: 50px 200px 50px 200px;">
        <div class="f_container">
            <div class="facilities-left2">
                <h2 class="section-title" style="color: white;">Fasilitas</h2>
                <p style="color: white;">Deskripsi tentang fasilitas yang disediakan. Deskripsi ini bisa cukup panjang untuk memberikan informasi yang jelas kepada pengunjung.</p>
                <a href="facilities/facilities-page.php"><button class="detail-button" style="background-color: #ff0000;">Selengkapnya</button></a>
            </div>
            <div class="facilities-right2">  
                <div id="logoCarousel2" class="carousel slide" data-ride="carousel" style="border: solid; border-color: white; border-width:5px; border-radius:15px; width: 320px; height: 320px;">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="assets/images/800-AI-Manual-Book.jpg" style="width: 310.9px; height: 310.9px; border-radius: 10px 10px 10px 10px;;">
                        </div>
                        <div class="carousel-item">
                            <img src="assets/images/800-Robot-AlphaMini.jpg" style="width: 310.9px; height: 310.9px; border-radius: 10px 10px 10px 10px;;">
                        </div>
                        <div class="carousel-item">
                            <img src="assets/images/Media-Kit-2.jpg" style="width: 310.9px; height: 310.9px; border-radius: 10px 10px 10px 10px;;">
                        </div>
                        <!-- Tambahkan logo perusahaan lainnya di sini -->
                    </div>
                    <a class="carousel-control-prev" href="#logoCarousel2" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="sr-only">Previous</span>
                    </a>

                    <a class="carousel-control-next" href="#logoCarousel2" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="sr-only">Next</span>
                    </a> 
                </div>
            </div>
    </section>
    <!-- end section -->


    <!-- artikel section -->
     <!-- konten -->
     <div class="container my-5 swiper mySwiper" style="padding: 20px 20px 0px 20px;">
        <!-- Baris Pertama -->
        <h2 class="section-title fw-bold text-center" style="padding-bottom: 20px;">Artikel</h2>
        <div class="row swiper-wrapper">
            <!-- Card 1 -->
            <?php foreach($artikel2 as $art2) {?>
            <div class="col-md-4 mb-4">
                <div class="card swiper-slide" style="height: 500px;">
                    <img src="artikel/img/<?php echo $art2['foto']?>" class="card-img-top" alt="Konten 1">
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
    <!-- end secntion -->

    <!-- mitra section -->
    <div style="background-color: #065471;">
        <div class="container " style="padding: 40px; padding-bottom:60px;">
            <!-- Konten Pertama -->
            <h2 class="section-title text-center" style="padding-bottom: 20px; color:white;">Mitra Kami</h2>
                <!-- Swiper -->
            <div class="swiper mySwiper">
                <div class="swiper-wrapper">  
                    <?php foreach($mitra as $mt) {?>
                    <div class="swiper-slide">
                        <div class="card text-center mx-auto d-block" style="border-radius: 10px;">
                            <img src="assets/images/<?php echo $mt['foto']?>" class="card-img-top img-fluid" alt="Person 1" style="width: 100px; height: 100px; border-radius: 10px; padding: 10px;">
                        </div>
                    </div>
                    <?php } ?>  
                </div>
            </div>
        </div>
    </div>
    

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- Initialize Swiper -->
    <script>
    var swiper = new Swiper(".mySwiper", {
        slidesPerView: 6,
        spaceBetween: 30,
        pagination: {
        el: ".swiper-pagination",
        clickable: true,
        },
    });
    </script>
    <!-- end section -->

    <!-- footer -->
    <footer>
        <div class="footer-left">
            <div class="logo">
                <img src="assets/images/aici.png" alt="Logo AiCI">
            </div>
            <p>Gd. Laboratorium Riset Multidisiplin Pertamina<br />FMIPA UI Lt. 4, Universitas Indonesia<br />Depok, Jawa Barat 16424</p>
        </div>
        <div class="footer-center">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.204306481957!2d106.82363607499167!3d-6.367600593622531!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69ed6f766ef0f9%3A0x1ed13c8f0c344b3d!2sArtificial%20Intelligence%20Center%20Indonesia%20(AiCI)!5e0!3m2!1sid!2sid!4v1714893818743!5m2!1sid!2sid" width="300" height="150" style="border:0; margin-top: 20px;" allowfullscreen="" loading="lazy"></iframe>
        </div>
        <div class="footer-right">
            <h5>Contact Us:</h5>
            <ul class="social-media" style="padding-top: 15px;">
                <li><a href="http://info@aici-umg.com/" target="_blank"><img src="assets/images/gmail-removebg-preview.png" alt="Email"></a></li>
                <li><a href="https://www.linkedin.com/company/artificial-intelligence-center-indonesia/about/" target="_blank"><img src="assets/images/linkedin-removebg-preview.png" alt="LinkedIn"></a></li>
                <li><a href="https://www.instagram.com/aici.official/" target="_blank"><img src="assets/images/instagram-removebg-preview.png" alt="Instagram"></a></li>
                <li><a href="https://wa.me/6282110103938" target="_blank"><img src="assets/images/whatsapp-removebg-preview.png" alt="WhatsApp"></a></li>
                <li><a href="tel:+6282110103938" target="_blank"><img src="assets/images/call-removebg-preview.png" alt="PhoneCall"></a></li>
            </ul>
        </div>
    </footer>
</body>
</html>
