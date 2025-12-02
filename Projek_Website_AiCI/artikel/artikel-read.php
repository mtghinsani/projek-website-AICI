<?php
require '../backend/function.php';

$artikel = query("SELECT * FROM artikel ORDER BY id_artikel DESC LIMIT 2");
$artikel2 = query("SELECT * FROM artikel ORDER BY id_artikel ASC LIMIT 3");

$id_artikel = $_GET["id_artikel"];
if ($id_artikel > 0){
    $result = mysqli_query($conn,"SELECT * FROM artikel WHERE id_artikel = '$id_artikel'");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artikel Read</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="style.css">   
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" /> 
    <style>
        body {
            background-color: #E2EFF4;
        }

        .article-container {
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            background-color: white;
        }

        .article-image {
            margin-bottom: 20px;
        }

        .article-title {
            font-weight: bold;
            margin-bottom: 10px;
        }

        .article-date {
            font-size: 14px;
            color: #888;
            margin-bottom: 20px;
        }

        .article-subtitle {
            font-weight: 500;
            margin-bottom: 10px;
        }

        .article-content {
            margin-bottom: 20px;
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
    <div class="container" style="margin: 50px;">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Konten -->
                <div class="article-container">
                    <?php foreach($result as $row) {?>
                    <!-- Judul -->
                    <h5 class="article-title"><?php echo $row['judul']?></h5>
                    <!-- Tanggal -->
                    <p class="article-date"><?php echo $row['tgl']?>
                     <!-- Foto Artikel -->
                     <img src="img/<?php echo $row['foto']?>" alt="Foto Artikel" class="article-image img-fluid" style="padding-top: 30px;">
                    <!-- Isi -->
                    <p class="article-content"><?php echo $row['ulasan']?></p>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
    <hr>

    <!-- artikel -->
    <div class="container">
        <h3 class="card-title fw-bold text-center" style="padding: 15px 15px 20px 15px;">Explore Our Top Picks</h5>
        <div class="row">
            <?php foreach($artikel as $art) {?>
            <!-- Artikel 1 -->
            <div class="col-md-6 mb-4">
                <div class="card" style="height: 207px;">
                    <div class="row g-0">
                        <!-- Bagian Kiri (Foto Artikel) -->
                        <div class="col-md-5">
                            <img src="img/<?php echo $art['foto']?>" class="img-fluid rounded-start" alt="Artikel Image" style="height: 205.2px;">
                        </div>
                        <!-- Bagian Kanan (Judul dan Deskripsi Artikel) -->
                        <div class="col-md-7">
                            <div class="card-body">
                                <h6 class="card-title fw-bold"><?php echo $art["judul"]; ?></h6>
                                <p style="font-size: 10px; margin-top: -10px; color: grey;"><?php echo $art["tgl"]; ?></p>
                                <p class="card-text" style="font-size: 10px; margin-top: -10px; margin-bottom: -10px;"><?php echo $art["deskripsi"]; ?></p>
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
    <div class="container swiper mySwiper" style="padding: 15px 0px 20px 0px;">
        <!-- Baris Pertama -->
        <h3 class="card-title fw-bold" style="padding-bottom: 10px;">What's on AiCI?</h5>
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