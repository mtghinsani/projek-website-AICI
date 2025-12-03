<?php
require '../backend/function.php';
$image = query("SELECT * FROM tim WHERE jabatan != 'Tutor' ORDER BY id_tim ASC");
$image_tutor = query("SELECT * FROM tim WHERE jabatan = 'Tutor' ORDER BY id_tim ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Center Indonesia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script type="text/javascript" src="https://unpkg.com/default-passive-events"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="style3.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>
        .facilities-section {
    padding: 50px 0;
}

.f_container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;   
}

.facilities-left {
    width: 50%;
}

.facilities-right {
    width: 35%;
}

.section-title {
    font-size: 24px;
    font-weight: bold;
    margin-bottom: 20px;
}

.facilities-left p {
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

    <!-- Header -->
    <section class="facilities-section" style="background-color: #E2EFF4; padding: 50px 200px 50px 200px;">
        <div class="f_container">
            <div class="facilities-left">
                <h2 class="section-title" style="color: #4d4d4d;">Artificial Intelligence Center Indonesia</h2>
                <p style="color: #4d4d4d;">Artificial Intelligence Center Indonesia (AICI) adalah pusat inovasi dan riset dalam bidang kecerdasan buatan di Indonesia. Bergabunglah bersama kami untuk merasakan pengalaman belajar yang menyenangkan dan membangun masa depan yang cerah.</p>
            </div>
            <div class="facilities-right">  
                <div id="logoCarousel" class="carousel slide" data-ride="carousel" style="border: solid; border-color: white; border-width:5px; border-radius:15px; width: 360px; height: 250px;">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="../assets/images/hero1.jpg" style="width: 351px; height: 241px; border-radius: 10px 10px 10px 10px;">
                        </div>
                        <div class="carousel-item">
                            <img src="../assets/images/800-Robot-AlphaMini.jpg" style="width: 351px; height: 241px; border-radius: 10px 10px 10px 10px;">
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
    <!-- end header -->

    <!-- Content -->
    <div class="f-container">
        <!-- Konten Kedua -->
        <div class="card" style="width: 100%; background-color: #065471; border-radius:0px; padding: 30px 60px; padding-top: 40px;">
            <div class="card-body">
                    <!-- Visi -->
                    <div class="col-md-12 mb-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <div class="text-center" style="background-color:#FFBA35; height: 35px;">
                                    <h5 class="card-title" style="color:white; padding-top: 5px">Visi</h5>
                                </div>
                                <p class="card-text" style="font-weight: 500; padding-top: 7px;">Menjadi pusat pembelajaran, penelitian, dan konsultansi bidang artificial intelligence pertama dan terkemuka di Indonesia untuk membangun sumber daya manusia yang berkualitas dan unggul dalam bidang artificial intelligence.</p>
                            </div>
                        </div>
                    </div>
                    <!-- Misi -->
                    <div class="col-md-12 mb-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <div class="text-center" style="background-color:#FFBA35; height: 35px;">
                                    <h5 class="card-title" style="color:white; padding-top: 5px">Misi</h5>
                                </div>
                                <ul style="text-align: left; font-weight: 500; padding-top: 7px;">
                                    <li>Melaksanakan pembelajaran bidang artificial intelligence untuk siswa tingkat SD/MI sampai tingkat Perguruan Tinggi.</li>
                                    <li>Melaksanakan pelatihan bidang artificial intelligence untuk guru dari tingkat SD/MI sampai tingkat SMA/MA.</li>
                                    <li>Melaksanakan konsultansi untuk pengembangan bidang artificial intelligence di Indonesia.</li>
                                    <li>Melaksanakan penelitian bidang artificial intelligence untuk menghasilkan produk yang berguna untuk kemajuan bangsa Indonesia.</li>
                                    <li>Menghasilkan Sumber Daya Manusia yang unggul dan kompetitif dalam bidang artificial intelligence.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="f-container my-5" style="padding: 0px 51px;">
        <!-- Konten Pertama -->
        <div class="card mx-auto" style="width: 90%; padding: 0px 25px 10px 25px;">
            <div class="card-body">
                <h5 class="card-title text-center" style="padding-bottom: 10px;" >Operational Team</h5>
                 <!-- Swiper -->
                <div class="swiper mySwiper">
                    <div class="swiper-wrapper">  
                        <?php foreach($image as $img) {?>
                        <div class="swiper-slide">
                            <div class="card text-center">
                                <img src="assets/images/<?php echo $img['image']?>" class="card-img-top img-fluid" alt="Person 1" style="width: 250px; height: 220px;">
                                <div class="card-body">
                                    <h6 class="card-title"><?php echo $img["nama"]; ?></h6>
                                    <p class="card-text"><?php echo $img["jabatan"]; ?></p>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <!-- TUTOR -->
    <div class="f-container my-5" style="padding: 0px 51px;">
        <!-- Konten Pertama -->
        <div class="card mx-auto" style="width: 90%; padding: 0px 25px 10px 25px;">
            <div class="card-body">
                <h5 class="card-title text-center" style="padding-bottom: 10px;">Tutor</h5>
                 <!-- Swiper -->
                <div class="swiper mySwiper">
                    <div class="swiper-wrapper">  
                        <?php foreach($image_tutor as $imgt) {?>
                        <div class="swiper-slide">
                            <div class="card text-center">
                                <img src="assets/images/<?php echo $imgt['image']?>" class="card-img-top img-fluid" alt="Person 1" style="width: 250px; height: 220px;">
                                <div class="card-body">
                                    <h6 class="card-title"><?php echo $imgt["nama"]; ?></h6>
                                    <p class="card-text"><?php echo $imgt["jabatan"]; ?></p>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--- END TUTOR -->

 <!-- Swiper JS -->
 <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!-- Initialize Swiper -->
<script>
  var swiper = new Swiper(".mySwiper", {
    slidesPerView: 4,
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
    </footer>
    <!--- end footer --> 

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>    