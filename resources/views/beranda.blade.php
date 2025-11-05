<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Beranda | Aplikasi SiProduk</title>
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
                <a href="beranda" class="list-group-item list-group-item-action active" aria-current="true">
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
                <a href="tentang" class="list-group-item list-group-item-action"><i
                        class="bi bi-info-circle me-3"></i>Tentang</a>
            </div>
        </div>
    </div>
    <div class="container my-3">
        <h1>Beranda</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item active" aria-current="page">Beranda</li>
            </ol>
        </nav>
        <hr>
        <div class="container text-center">
            <div class="row">
                <div class="col-sm-4">
                    <img src="/assets/ofice.gif" class="img-fluid">
                </div>
                <div class="col-sm-8 text-start">
                    <h1>Aplikasi SiProduk</h1>
                    <p>
                        Aplikasi SiProduk memungkinkan Anda untuk mengelola data produk sembako dengan mudah,
                        termasuk pencatatan nama produk, deskripsi, jumlah stok, serta harga. Selain itu, aplikasi ini
                        juga membantu dalam pemantauan ketersediaan barang dan pengelolaan data produk secara efisien.
                    </p>
                    <div class="container text-center">
                        <div class="row">
                            <div class="col-sm">
                                <div class="card text-bg-primary mb-3">
                                    <div class="card-body text-start">
                                        <div class="row">
                                            <div class="col-2">
                                                <h1><i class="bi bi-box-seam me-3"></i></h1>
                                            </div>
                                            <div class="col-10">
                                                <h2 class="card-title">Total Produk</h2>
                                                <p class="card-text">{{ $totalProduk }} Produk</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="card text-bg-primary mb-3">
                                    <div class="card-body text-start">
                                        <div class="row">
                                            <div class="col-2">
                                                <h1><i class="bi bi-boxes me-3"></i></h1>
                                            </div>
                                            <div class="col-10">
                                                <h2 class="card-title">Produk Tersedia</h2>
                                                <p class="card-text">{{ $totalStok }} Persediaan</p>
                                            </div>
                                        </div>
                                    </div>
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