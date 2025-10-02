<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bs.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Website SMKN 4 Tasikmalaya</title>
</head>
<body>
    
<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-primary my-4 shadow-lg">
  <div class="container">
    <a class="navbar-brand" href="#">
      <img src="https://lh6.googleusercontent.com/proxy/J0uUgN9rljxwFf9UmlAP1z5COJfb0t5Y5DMSdr5AhvayemVcRVMF8PAbUOEM-4nwGnCZsNm6Vy4X2ppOnx0SKyU" alt="Logo" width="50" height="50">
    </a>
    <a class="navbar-brand text-white fw-bold" href="#">SMKN 4 Tasikmalaya</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active text-white" href="/">Beranda</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white" href="/profil">Profil Sekolah</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white" href="/eskul">Ekstrakurikuler</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white" href="/galeri">Galeri</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<!-- END NAVBAR -->


<div class="container">

    <!-- SECTION BERITA -->
    <div class="row my-5">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-warning text-center fw-bold">
                    ESKTRAKURIKULER SMKN 4 TASIKMALAYA
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        @foreach($data as $eskul)
        <div class="col-md-4 my-3">
            <div class="card h-100 shadow-sm">
                <img src="{{ $eskul->gambar }}" class="card-img-top img-fluid" alt="{{ $eskul->nama_eskul }}">
                <div class="card-body text-center">
                    <a href="#" class="fw-bold text-decoration-none">{{ $eskul->nama_eskul }}</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <!-- END SECTION BERITA -->


    <!-- SECTION FOOTER -->
    <footer class="row bg-secondary text-white mt-5 p-4">
        <div class="col-md-3">
            <h6 class="fw-bold">Alamat</h6>
            SMKN 4 Tasikmalaya <br>
            Jl. Depok, Sukamenak, Kec. Purbaratu, <br>
            Kab. Tasikmalaya, Jawa Barat 46196
        </div>

        <div class="col-md-3">
            <h6 class="fw-bold">Peta Google Maps</h6>
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.2131636314607!2d108.2519044390814!3d-7.329939972119659!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f59eeb6bda36f%3A0xa9e724a275da6c2d!2sSMK%20Negeri%204%20Tasikmalaya!5e0!3m2!1sid!2sid!4v1755591478885!5m2!1sid!2sid" 
            width="200" height="150" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>

        <div class="col-md-3">
            <h6 class="fw-bold">Media Sosial</h6>
            <p>
                <i class="bi bi-tiktok"></i> TikTok <br>
                <i class="bi bi-facebook"></i> Facebook <br>
                <i class="bi bi-instagram"></i> Instagram <br>
                <i class="bi bi-youtube"></i> YouTube
            </p>
        </div>

        <div class="col-md-3">
            <h6 class="fw-bold">Link Eksternal</h6>
            <p>-</p>
        </div>

        <div class="col-12 text-center mt-3">
            &copy; 2025. All rights reserved. Zall
        </div>
    </footer>
    <!-- END FOOTER -->

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
