<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tentang | Aplikasi SiProduk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>
    <nav class="navbar bg-primary" data-bs-theme="dark">
        <div class="container">
            <div class="d-flex justify-content-between w-100">
                <span class="navbar-brand mb-0 h1">SiProduk</span>
                <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas"
                    data-bs-target="#offcanvasWithBothOptions" aria-controls="offcanvasWithBothOptions"><i
                        class="bi bi-list"></i></button>
            </div>
        </div>
    </nav>
    <div class="offcanvas bg-light offcanvas-start" data-bs-scroll="true" tabindex="-1" id="offcanvasWithBothOptions"
        aria-labelledby="offcanvasWithBothOptionsLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasWithBothOptionsLabel"><i class="bi bi-menu-button me-3"></i>Menu
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <div class="list-group">
                <a href="beranda" class="list-group-item list-group-item-action" aria-current="true">
                    <i class="bi bi-house-fill me-3"></i> Beranda
                </a>
                <div class="accordion accordion-flush" id="accordionFlushExample">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed list-group-item-action" type="button"
                                data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false"
                                aria-controls="flush-collapseOne">
                                <i class="bi bi-box-seam me-3"></i>Dashboard
                            </button>
                        </h2>
                        <div id="flush-collapseOne" class="accordion-collapse collapse"
                            data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body">
                                <a href="dashboard" class="list-group-item list-group-item-action"><i
                                        class="bi bi-table me-3"></i>Data Produk</a>
                            </div>
                        </div>
                    </div>
                </div>
                <a href="tentang" class="list-group-item list-group-item-action  active"><i
                        class="bi bi-info-circle me-3"></i>Tentang</a>
            </div>
        </div>
    </div>
    <div class="container my-4">
        <h1>Tentang</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="beranda">Beranda</a></li>
                <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tentang</li>
            </ol>
        </nav>
        <hr>
        <div class="text-start">
            <div class="card border-primary">
                <h5 class="card-header bg-primary text-white">Tentang Aplikasi</h5>
                <div class="card-body">
                    <p class="card-text">
                        <b>SiProduk</b> adalah aplikasi berbasis Laravel yang dirancang untuk memudahkan pengelolaan
                        data
                        produk sembako. Pengguna dapat menambah, mengedit, menghapus, dan mencari produk dengan cepat,
                        serta memantau stok dan harga secara efisien. Aplikasi ini memiliki tampilan yang sederhana,
                        responsif, dan mudah digunakan di berbagai perangkat.
                    </p>
                </div>
            </div>
            <div class="row my-3">
                <div class="col-sm-3">
                    <div class="card border-primary mb-3 h-100">
                        <div class="card-header"><b>Keunggulan Aplikasi</b></div>
                        <div class="card-body">
                            <ul>
                                <li>CRUD produk</li>
                                <li>Pencarian produk cepat</li>
                                <li>Tampilan responsif</li>
                                <li>Mudah digunakan untuk pemula</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="card border-primary mb-3 h-100">
                        <div class="card-header"><b>Hubungi Kami</b></div>
                        <div class="card-body">
                            <p class="card-text">
                                By: Andrian Eka Maulana Putra <br>
                                <i class="bi bi-whatsapp me-3"></i>+62 857 1234 5678<br>
                                <a href="#">
                                    <i class="bi bi-instagram me-3"></i>@andrian_648<br>
                                </a>
                                <i class="bi bi-tiktok me-3"></i>@secret<br>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="card border-primary mb-3 h-100">
                        <div class="card-header"><b>Alamat</b></div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-5">
                                    <iframe
                                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3950.1476791569257!2d112.31617577358587!3d-8.086417980850328!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7893ebbab3e161%3A0xa8678f8ba8253eb4!2sSMK%20PGRI%20Wlingi!5e0!3m2!1sid!2sid!4v1762001673277!5m2!1sid!2sid"
                                        width="200" height="120" style="border:0;" allowfullscreen="" loading="lazy"
                                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                                </div>
                                <div class="col-sm-7">
                                    <p class="card-text"><i class="bi bi-geo-alt me-3"></i>SMK PGRI Wlingi, Jl. Panglima
                                        Sudirman No.86, Beru, Kec. Wlingi,
                                        Kabupaten Blitar, Jawa Timur 66184</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <nav class="navbar fixed-bottom bg-primary" data-bs-theme="dark">
        <div class="container">
            <footer class="navbar-brand">
                Copyright &copy;SiProduk 2025
            </footer>
        </div>
    </nav>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>