<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah | Aplikasi SiProduk</title>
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
                <a href="/beranda" class="list-group-item list-group-item-action" aria-current="true">
                    <i class="bi bi-house-fill me-3"></i> Beranda
                </a>
                <div class="accordion accordion-flush" id="accordionFlushExample">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed list-group-item-action" type="button"
                                data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="true"
                                aria-controls="panelsStayOpen-collapseOne">
                                <i class="bi bi-box-seam me-3"></i>Dashboard
                            </button>
                        </h2>
                        <div id="flush-collapseOne" class="accordion-collapse collapse show"
                            data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body">
                                <a href="/dashboard" class="list-group-item list-group-item-action active"><i
                                        class="bi bi-table me-3"></i>Data Produk</a>
                            </div>
                        </div>
                    </div>
                </div>
                <a href="/tentang" class="list-group-item list-group-item-action"><i
                        class="bi bi-info-circle me-3"></i>Tentang</a>
            </div>
        </div>
    </div>
    <div class="container my-3">
        <h1>Dashboard</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/beranda">Beranda</a></li>
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/dashboard">Data Produk</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tambah Produk</li>
            </ol>
        </nav>
        <hr>
        <div class="card border-primary">
            <h5 class="card-header bg-primary text-white">Tambah Produk</h5>
            <div class="card-body">
                <form method="POST" action="/dashboard/store" class="row g-3 needs-validation" novalidate>
                    @csrf
                    <div class="col-md-4">
                        <label for="validationCustom01" class="form-label">Nama Produk</label>
                        <input type="text" name="nama" class="form-control" placeholder="Masukkan Nama Produk"
                            id="validationCustom01" required>
                        <div class="invalid-feedback">
                            Mohon Masukkan Nama Produk
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label for="validationCustom02" class="form-label">Harga</label>
                        <input type="number" name="harga" class="form-control" placeholder="Masukkan Harga Produk"
                            id="validationCustom02" required>
                        <div class="invalid-feedback">
                            Mohon Masukkan Harga
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label for="validationCustom02" class="form-label">Persediaan</label>
                        <input type="number" name="stok" class="form-control" placeholder="Masukkan Persediaan Produk"
                            id="validationCustom02" required>
                        <div class="invalid-feedback">
                            Mohon Masukkan Persediaan
                        </div>
                    </div>
                    <div class="col-md-12">
                        <label for="validationCustom03" class="form-label">Deskripsi Produk</label>
                        <textarea type="text" name="deskripsi" class="form-control"
                            placeholder="Masukkan Deskripsi Produk" id="validationCustom03" rows="3"
                            required></textarea>
                        <div class="invalid-feedback">
                            Mohon Masukkan Deskripsi Produk
                        </div>
                    </div>
                    <div class="col-12  d-grid gap-2">
                        <button class="btn btn-primary" type="submit" onclick="berhasil()">Tambah</button>
                    </div>
                </form>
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function berhasil() {
            Swal.fire({
                title: "Data Berhasil Ditambah",
                icon: "success",
                draggable: true
            });
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <script>
        // Example starter JavaScript for disabling form submissions if there are invalid fields
        (() => {
            'use strict'

            // Fetch all the forms we want to apply custom Bootstrap validation styles to
            const forms = document.querySelectorAll('.needs-validation')

            // Loop over them and prevent submission
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }

                    form.classList.add('was-validated')
                }, false)
            })
        })()
    </script>
</body>

</html>