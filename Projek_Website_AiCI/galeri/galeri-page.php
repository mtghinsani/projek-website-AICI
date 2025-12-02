<?php
require '../backend/function.php';
$image = query("SELECT * FROM galeri ORDER BY id_galeri ASC");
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
    <link rel="stylesheet" href="style4.css">
    <style>
        .container {
            max-width: 1200px;
            margin: 0 auto;
            overflow: hidden; /* Menangani float */
        }
        .header-left {
            float: left;
            width: 50%;
            text-align: center;
        }

        .header-right {
            float: right;
            margin-top: 50px;
            width: 47%;
        }
    </style>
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

    <!-- header -->
    <header class="facilities-header" style="background-color: #065471; padding: 20px 200px 20px 200px;">
        <div class="container">
            <div class="header-left">
                <img src="../facilities/images/robot3-removebg-preview.png" alt="Facility Logo" style="width: 400px; height:100%;">
            </div>
            <div class="header-right">
                <h2 class="section-title" style="color: white; padding-bottom: 10px; padding-top:27px;">Galeri</h2>
                <p class="description" style="color: white;">Dokumentasi Beberapa Kegiatan Yang Pernah Dilakukan Di AiCI.</p>
            </div>
        </div>
    </header>
    <!-- end header -->

    <!-- Galeri -->
    <section class="gallery-section">
        <div class="container">
            <div class="row">
                <?php foreach($image as $img) {?>
                <!-- Galeri 1 -->
                <div class="col-md-4" style="padding-bottom: 15px;">
                    <div class="card text-center" style="width: 22.5rem;">
                        <img src="img/<?php echo $img['foto']?>" class="card-img-top" alt="..." style="width: 358px; height: 220px;">
                        <div class="card-body" style="background-color: #E2EFF4;">
                            <h6 class="card-title" style="margin-top: -10;"><?php echo $img["judul"]; ?></h6>
                            <p class="card-text" style="font-size: 13px; padding-top: -10;"><?php echo $img["deskripsi"]; ?></p>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>
    <!-- end galeri -->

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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>