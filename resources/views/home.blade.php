<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>E-Izin</title>
  <meta name="description" content="E-Izin adalah sistem pencatatan izin keluar dan masuk siswa di sekolah.">
  <meta name="keywords" content="e-izin, izin siswa, perizinan sekolah">

  <!-- Favicons -->
  <link href="{{ asset('assets/img/logo-sma.png') }}" rel="icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&family=Poppins:wght@300;400;500;600;700&family=Raleway:wght@300;400;500;600;700&display=swap"
    rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('landing/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('landing/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('landing/assets/vendor/aos/aos.css') }}" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="{{ asset('landing/assets/css/main.css') }}" rel="stylesheet">

  <style>
    /* Tombol masuk di navbar */
    .header .navmenu a.btn-login {
      background: var(--accent-color);
      color: var(--contrast-color);
      border-radius: 6px;
      padding: 8px 22px;
      margin-left: 10px;
    }

    .header .navmenu a.btn-login:hover {
      opacity: .9;
      color: var(--contrast-color);
    }

    .header .logo img {
      max-height: 38px;
      margin-right: 8px;
    }

    /* Sembunyikan gambar hero di tampilan mobile */
    @media (max-width: 991px) {
      .hero .hero-img {
        display: none !important;
      }
    }
  </style>
</head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

      <a href="/" class="logo d-flex align-items-center">
        <img src="{{ asset('assets/img/logo-sma.png') }}" alt="Logo E-Izin">
        <h1 class="sitename">E-Izin</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="#hero" class="active">Beranda</a></li>
          <li><a href="#about">Tentang</a></li>
          <li><a href="#features">Fitur</a></li>
          <li><a href="#details">Alur</a></li>
          <li><a href="#contact">Kontak</a></li>
          <li><a href="/login" class="btn-login">Masuk</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

    </div>
  </header>

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section dark-background">
      <img src="{{ asset('landing/assets/img/hero-bg-2.jpg') }}" alt="" class="hero-bg">

      <div class="container">
        <div class="row gy-4 justify-content-between">
          <div class="col-lg-4 order-lg-last hero-img" data-aos="zoom-out" data-aos-delay="100">
            <!-- Ganti dengan tangkapan layar dashboard E-Izin jika sudah ada -->
            <img src="{{ asset('landing/assets/img/hero-image.png') }}" class="img-fluid animated" alt="Tampilan E-Izin">
          </div>

          <div class="col-lg-6 d-flex flex-column justify-content-center" data-aos="fade-in">
            <h1>Pencatatan izin keluar dan masuk siswa dengan <span>E-Izin</span></h1>
            <p>Dari pengajuan, persetujuan, sampai siswa kembali ke sekolah, semuanya tercatat dalam satu sistem.</p>
            <div class="d-flex">
              <a href="/login" class="btn-get-started">Masuk</a>
              <a href="#features" class="btn-watch-video d-flex align-items-center"><i
                  class="bi bi-arrow-down-circle"></i><span>Lihat Fitur</span></a>
            </div>
          </div>

        </div>
      </div>

      <svg class="hero-waves" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
        viewBox="0 24 150 28 " preserveAspectRatio="none">
        <defs>
          <path id="wave-path" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z"></path>
        </defs>
        <g class="wave1">
          <use xlink:href="#wave-path" x="50" y="3"></use>
        </g>
        <g class="wave2">
          <use xlink:href="#wave-path" x="50" y="0"></use>
        </g>
        <g class="wave3">
          <use xlink:href="#wave-path" x="50" y="9"></use>
        </g>
      </svg>

    </section><!-- /Hero Section -->

    <!-- About Section -->
    <section id="about" class="about section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row align-items-xl-center gy-5">

          <div class="col-xl-5 content">
            <h3>Tentang E-Izin</h3>
            <h2>Izin siswa tidak lagi dicatat manual</h2>
            <p>E-Izin dibuat untuk membantu sekolah mencatat izin keluar dan masuk siswa dengan lebih tertib. Siswa
              mengajukan izin, guru menyetujui, dan waktu keluar serta kembali tercatat lewat pemindaian. Data tersimpan
              rapi dan mudah dicek kapan saja.</p>
            <a href="/login" class="read-more"><span>Masuk ke E-Izin</span><i class="bi bi-arrow-right"></i></a>
          </div>

          <div class="col-xl-7">
            <div class="row gy-4 icon-boxes">

              <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="icon-box">
                  <i class="bi bi-pencil-square"></i>
                  <h3>Pengajuan Online</h3>
                  <p>Siswa mengajukan izin dari akunnya, lengkap dengan alasan dan waktu pengajuan.</p>
                </div>
              </div> <!-- End Icon Box -->

              <div class="col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="icon-box">
                  <i class="bi bi-check2-square"></i>
                  <h3>Persetujuan Guru</h3>
                  <p>Pengajuan yang menunggu persetujuan terkumpul di satu tempat dan mudah ditindaklanjuti.</p>
                </div>
              </div> <!-- End Icon Box -->

              <div class="col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="icon-box">
                  <i class="bi bi-qr-code-scan"></i>
                  <h3>Pemindaian QR</h3>
                  <p>Keluar dan masuk siswa dicatat lewat pemindaian sehingga data waktu lebih akurat.</p>
                </div>
              </div> <!-- End Icon Box -->

              <div class="col-md-6" data-aos="fade-up" data-aos-delay="500">
                <div class="icon-box">
                  <i class="bi bi-person-exclamation"></i>
                  <h3>Pantauan Siswa</h3>
                  <p>Daftar siswa yang belum kembali ke sekolah bisa dilihat kapan saja di dashboard.</p>
                </div>
              </div> <!-- End Icon Box -->

            </div>
          </div>

        </div>
      </div>

    </section><!-- /About Section -->

    <!-- Features Section -->
    <section id="features" class="features section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Fitur</h2>
        <div><span>Fitur</span> <span class="description-title">E-Izin</span></div>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-3 col-md-4" data-aos="fade-up" data-aos-delay="100">
            <div class="features-item">
              <i class="bi bi-box-arrow-in-right" style="color: #0f4c97;"></i>
              <h3>Izin Masuk</h3>
            </div>
          </div><!-- End Feature Item -->

          <div class="col-lg-3 col-md-4" data-aos="fade-up" data-aos-delay="200">
            <div class="features-item">
              <i class="bi bi-box-arrow-right" style="color: #0f4c97;"></i>
              <h3>Izin Keluar</h3>
            </div>
          </div><!-- End Feature Item -->

          <div class="col-lg-3 col-md-4" data-aos="fade-up" data-aos-delay="600">
            <div class="features-item">
              <i class="bi bi-bar-chart-line" style="color: #0f4c97;"></i>
              <h3>Ringkasan Bulanan</h3>
            </div>
          </div><!-- End Feature Item -->

          <div class="col-lg-3 col-md-4" data-aos="fade-up" data-aos-delay="400">
            <div class="features-item">
              <i class="bi bi-qr-code-scan" style="color: #0f4c97;"></i>
              <h3>Scan QR Izin</h3>
            </div>
          </div><!-- End Feature Item -->


        </div>

      </div>

    </section><!-- /Features Section -->

    <!-- Details Section -->
    <section id="details" class="details section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Alur</h2>
        <div><span>Cara Kerja</span> <span class="description-title">E-Izin</span></div>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4 align-items-center features-item">
          <div class="col-md-5 d-flex align-items-center" data-aos="zoom-out" data-aos-delay="100">
            <!-- Ganti dengan tangkapan layar halaman pengajuan izin -->
            <img src="{{ asset('landing/assets/img/details-1.png') }}" class="img-fluid" alt="">
          </div>
          <div class="col-md-7" data-aos="fade-up" data-aos-delay="100">
            <h3>Alur izin keluar siswa</h3>
            <p class="fst-italic">
              Setiap izin melewati tahapan yang sama sehingga mudah ditelusuri.
            </p>
            <ul>
              <li><i class="bi bi-check"></i><span> Siswa mengajukan izin dan menuliskan alasannya.</span></li>
              <li><i class="bi bi-check"></i> <span>Guru meninjau dan menyetujui pengajuan.</span></li>
              <li><i class="bi bi-check"></i> <span>Waktu keluar tercatat otomatis setelah QR Code dipindai.</span></li>
              </li>
            </ul>
          </div>
        </div><!-- Features Item -->

        <div class="row gy-4 align-items-center features-item">

        </div><!-- Features Item -->

      </div>

    </section><!-- /Details Section -->



    <!-- Contact Section -->
    <section id="contact" class="contact section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Kontak</h2>
        <div><span>Hubungi</span> <span class="description-title">Sekolah</span></div>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade" data-aos-delay="100">

        <div class="row gy-4 justify-content-center">

          <div class="col-lg-4">
            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
              <i class="bi bi-geo-alt flex-shrink-0"></i>
              <div>
                <h3>Alamat</h3>
                <p>Jl. Ir. H. Juanda, Desa Jomin Barat, Kecamatan Kotabaru, Kabupaten Karawang, Jawa Barat</p>
              </div>
            </div><!-- End Info Item -->
          </div>

          <div class="col-lg-4">
            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
              <i class="bi bi-telephone flex-shrink-0"></i>
              <div>
                <h3>Telepon</h3>
                <p>085283712725</p>
              </div>
            </div><!-- End Info Item -->
          </div>

          <div class="col-lg-4">
            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
              <i class="bi bi-envelope flex-shrink-0"></i>
              <div>
                <h3>Email</h3>
                <p>smapgricikampekchannel@gmail.com</p>
              </div>
            </div><!-- End Info Item -->
          </div>

        </div>

      </div>

    </section><!-- /Contact Section -->

  </main>

  <footer id="footer" class="footer dark-background">

    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-5 col-md-12 footer-about">
          <a href="/" class="logo d-flex align-items-center">
            <span class="sitename">E-Izin</span>
          </a>
          <p class="mt-3">Sistem pencatatan izin keluar dan masuk siswa SMA PGRI Cikampek.</p>
        </div>

        <div class="col-lg-3 col-md-6 footer-links">
          <h4>Tautan</h4>
          <ul>
            <li><a href="#hero">Beranda</a></li>
            <li><a href="#features">Fitur</a></li>
            <li><a href="/login">Masuk</a></li>
          </ul>
        </div>

        <div class="col-lg-4 col-md-6 footer-contact">
          <h4>Kontak</h4>
          <p>Jl. Ir. H. Juanda, Desa Jomin Barat, Kecamatan Kotabaru, Kabupaten Karawang, Jawa Barat</p>
          <p class="mt-2"><strong>Telepon:</strong> <span>085283712725</span></p>
          <p><strong>Email:</strong> <span>smapgricikampekchannel@gmail.com</span></p>
        </div>
      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>© <span>{{ date('Y') }}</span> <strong class="px-1 sitename">E-Izin</strong> <span>Hak cipta dilindungi.</span>
      </p>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
      class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="{{ asset('landing/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('landing/assets/vendor/aos/aos.js') }}"></script>

  <!-- Main JS File -->
  <script src="{{ asset('landing/assets/js/main.js') }}"></script>

</body>

</html>