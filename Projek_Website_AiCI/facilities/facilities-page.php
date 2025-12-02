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
    <link rel="stylesheet" href="style5.css">
    <style>
        .header-left{
            width: 52%;
        }

        .header-right{
            width: 48%;
            padding-right: 40px;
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
    <header class="facilities-header" style="background-color: #065471; padding: 20px 200px 20px 200px;">
        <div class="container">
            <div class="header-left">
                <img src="images/hero_fasilitas.png" alt="Facility Logo" style="width: 400px; height:100%;">
            </div>
            <div class="header-right">
                <h2 class="section-title" style="color: white; padding-bottom: 10px; padding-top:55px;">Fasilitas Yang Disediakan</h2>
                <p class="description" style="color: white;">Fasilitas Utama Yang Mendukung Proses Pembelajaran Artificial Intelligence Berupa Ruangan, Modul, Media Kit, Serta Robot.</p>
            </div>
        </div>
    </header>
    <!-- end header -->

    <!-- Galeri -->
    <section class="gallery-section" style="padding: 70px 100px;">
        <div class="container" style="background-color: #edf2f6; padding: 20px;">
            <div class="row">
                <!-- Galeri 1 -->
                <div class="col-md-6 text-center mx-auto" style="padding-bottom: 15px;">
                    <div class="text-center mx-auto" style="background-color: #f4b941; width:200px; border-radius:30px; padding:10px; margin:25px; margin-bottom:30px;">
                        <h3 class="facility-title" style="color: white;">Ruangan</h3>
                    </div>
                    <div class="card text-center mx-auto border-0" style="width: 100%; background-color: #edf2f6">
                        <div id="carousel1" class="carousel slide text-center mx-auto" data-ride="carousel" style="border: solid; border-color: white; border-width:5px; border-radius:15px; width: 460px; height: 250px;">
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <img src="images/ruangan1.JPG" style="width: 450px; height: 240px; border-radius: 10px 10px 10px 10px;" alt="Fasilitas 1">
                                </div>
                                <div class="carousel-item">
                                    <img src="images/ruangan2.JPG" style="width: 450px; height: 240px; border-radius: 10px 10px 10px 10px;" alt="Fasilitas 2">
                                </div>
                                <div class="carousel-item">
                                    <img src="images/ruangan3.JPG" style="width: 450px; height: 240px; border-radius: 10px 10px 10px 10px;" alt="Fasilitas 3">
                                </div>
                            </div>
                            <a class="carousel-control-prev" href="#carousel1" role="button" data-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="sr-only">Previous</span>
                            </a>
                            <a class="carousel-control-next" href="#carousel1" role="button" data-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="sr-only">Next</span>
                            </a>
                        </div>
                        <div class="card-body" style="background-color: #edf2f6;">
                            <p class="facility-description">Laboratorium AI yang tersedia sebanyak 6 lab masing-masing 2 lab untuk SD/ MI, 1 lab untuk SMP/ MTs, 1 lab untuk SMA/ MA, 1 lab untuk SMK, serta 1 lab berupa exhibition room untuk tingkat Perguruan Tinggi. 
                                Seluruh laboratorium AI dilengkapi dengan koneksi internet, AC, dan fasilitas penunjang pembelajaran lainnya.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Galeri 2 -->
                <div class="col-md-6 text-center mx-auto" style="padding-bottom: 15px;">
                    <div class="text-center mx-auto" style="background-color: #f4b941; width:200px; border-radius:30px; padding:10px; margin:25px; margin-bottom:30px;">
                        <h3 class="facility-title" style="color: white;">Modul</h3>
                    </div>
                    <div class="card text-center mx-auto border-0" style="width: 100%; background-color: #edf2f6">
                        <div id="carousel2" class="carousel slide text-center mx-auto" data-ride="carousel"  style="border: solid; border-color: white; border-width:5px; border-radius:15px; width: 250px; height: 250px;">
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <img src="images/Ai Future Town.jpg" style="width: 240px; height: 240px; border-radius: 10px 10px 10px 10px;" alt="Fasilitas 1">
                                </div>
                                <div class="carousel-item">
                                    <img src="images/AI Magic World.jpg" style="width: 240px; height: 240px; border-radius: 10px 10px 10px 10px;" alt="Fasilitas 2">
                                </div>
                                <div class="carousel-item">
                                    <img src="images/Ai Smart Life.jpg" style="width: 240px; height: 240px; border-radius: 10px 10px 10px 10px;" alt="Fasilitas 3">
                                </div>
                                <div class="carousel-item">
                                    <img src="images/Ai Super Designer.jpg" style="width: 240px; height: 240px; border-radius: 10px 10px 10px 10px;" alt="Fasilitas 4">
                                </div>
                                <div class="carousel-item">
                                    <img src="images/Ai Super Engineer.jpg" style="width: 240px; height: 240px; border-radius: 10px 10px 10px 10px;" alt="Fasilitas 5">
                                </div>
                                <div class="carousel-item">
                                    <img src="images/Ai Transformation Workshop.jpg" style="width: 240px; height: 240px; border-radius: 10px 10px 10px 10px;" alt="Fasilitas 6">
                                </div>
                                <div class="carousel-item">
                                    <img src="images/Ai Zootopia.jpg" style="width: 240px; height: 240px;" alt="Fasilitas 7">
                                </div>
                            </div>
                            <a class="carousel-control-prev" href="#carousel2" role="button" data-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="sr-only">Previous</span>
                            </a>
                            <a class="carousel-control-next" href="#carousel2" role="button" data-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="sr-only">Next</span>
                            </a>
                        </div>
                        <div class="card-body" style="background-color: #edf2f6;">
                            <p class="facility-description">Science, Technology, Engineering, Art, and Math (STEAM) menjadi komponen penting untuk dikembangkan pada peserta didik dan menjadi landasan untuk modul pembelajaran.
                                Modul yang disediakan lengkap dan berjenjang tersedia untuk berbagai tingkatan sekolah formal dari SD/ MI, SMP/ MTs, SMA/ MA/ SMK
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Galeri 3 -->
                <div class="col-md-6 text-center mx-auto" style="padding-bottom: 15px;">
                    <div class="text-center mx-auto" style="background-color: #f4b941; width:200px; border-radius:30px; padding:10px; margin:25px; margin-bottom:30px;">
                        <h3 class="facility-title" style="color: white;">Media Kit</h3>
                    </div>
                    <div class="card text-center mx-auto border-0" style="width: 100%; background-color: #edf2f6;">
                        <div id="carousel3" class="carousel slide text-center mx-auto" data-ride="carousel"  style="border: solid; border-color: white; border-width:5px; border-radius:15px; width: 360px; height: 250px;">
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <img src="images/kit1.jpg" style="width: 350px; height: 240px; border-radius: 10px 10px 10px 10px;" alt="Fasilitas 1">
                                </div>
                                <div class="carousel-item">
                                    <img src="images/kit2.jpg" style="width: 350px; height: 240px; border-radius: 10px 10px 10px 10px;" alt="Fasilitas 2">
                                </div>
                                <div class="carousel-item">
                                    <img src="images/kit3.jpg" style="width: 350px; height: 240px; border-radius: 10px 10px 10px 10px;" alt="Fasilitas 3">
                                </div>
                                <div class="carousel-item">
                                    <img src="images/kit4.jpg" style="width: 350px; height: 240px; border-radius: 10px 10px 10px 10px;" alt="Fasilitas 4">
                                </div>
                            </div>
                            <a class="carousel-control-prev" href="#carousel3" role="button" data-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="sr-only">Previous</span>
                            </a>
                            <a class="carousel-control-next" href="#carousel3" role="button" data-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="sr-only">Next</span>
                            </a>
                        </div>
                        <div class="card-body" style="background-color: #edf2f6;">
                            <p class="facility-description">Media pembelajaran berupa kit disesuaikan dengan modul masing-masing tingkatan sekolah.
                                Membantu menumbuhkan Kreatifitas dan Design Thinking serta mampu melatih saraf motorik peserta didik .
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Galeri 4 -->
                <div class="col-md-6 text-center mx-auto" style="padding-bottom: 15px;">
                    <div class="text-center mx-auto" style="background-color: #f4b941; width:200px; border-radius:30px; padding:10px; margin:25px; margin-bottom:30px;">
                        <h3 class="facility-title" style="color: white;">Robot</h3>
                    </div>
                    <div class="card text-center mx-auto border-0" style="width: 100%; background-color: #edf2f6">
                        <div id="carousel4" class="carousel slide text-center mx-auto" data-ride="carousel"  style="border: solid; border-color: white; border-width:5px; border-radius:15px; width: 360px; height: 250px;">
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <img src="images/robot1.JPG" style="width: 350px; height: 240px; border-radius: 10px 10px 10px 10px;" alt="Fasilitas 1">
                                </div>
                                <div class="carousel-item">
                                    <img src="images/robot2.JPG" style="width: 350px; height: 240px; border-radius: 10px 10px 10px 10px;" alt="Fasilitas 2">
                                </div>
                                <div class="carousel-item">
                                    <img src="images/robot3.JPG" style="width: 350px; height: 240px; border-radius: 10px 10px 10px 10px;" alt="Fasilitas 3">
                                </div>
                            </div>
                            <a class="carousel-control-prev" href="#carousel4" role="button" data-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="sr-only">Previous</span>
                            </a>
                            <a class="carousel-control-next" href="#carousel4" role="button" data-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="sr-only">Next</span>
                            </a>
                        </div>
                        <div class="card-body" style="background-color: #edf2f6;">
                            <p class="facility-description">Selain kit, AiCI juga melengkapi media pembelajaran dengan beberapa jenis humanoid robot yang memungkinkan peserta berinteraksi secara langsung.</p>
                        </div>
                    </div>
                </div>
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
</body>
</html>