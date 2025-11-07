<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | Aplikasi SiProduk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.css" />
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
                                data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="true"
                                aria-controls="panelsStayOpen-collapseOne">
                                <i class="bi bi-box-seam me-3"></i>Dashboard
                            </button>
                        </h2>
                        <div id="flush-collapseOne" class="accordion-collapse collapse show"
                            data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body">
                                <a href="dashboard" class="list-group-item list-group-item-action active"><i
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
        <h1>Dashboard</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="beranda">Beranda</a></li>
                <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Data Produk</li>
            </ol>
        </nav>
        <hr>

        <div class="card border-primary">
            <h5 class="card-header bg-primary text-white d-flex justify-content-between w-100">
                <i class="bi bi-table"> Daftar Data Produk</i>
                <a href="/dashboard/tambah" class="btn btn-outline-light">
                    Tambah
                </a>
            </h5>
            <div class="card-body">
                <table id="myTable" class="display">
                    <thead>
                        <tr>
                            <th scope="col">No.</th>
                            <th scope="col">Nama Produk</th>
                            <th scope="col">Deskripsi</th>
                            <th scope="col">Harga</th>
                            <th scope="col">Persediaan</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($product as $key => $item)
                            <tr>
                                <th>{{ $key + 1 }}</th>
                                <td>{{ $item->nama_produk }}</td>
                                <td>{{ $item->deskripsi_produk }}</td>
                                <td>Rp. {{number_format($item->harga, 0, ",", ".")}}</td>
                                <td>{{$item->stok}}</td>
                                <td>
                                    <div class="d-grid gap-2 d-md-block">
                                        <a href="/dashboard/edit/{{$item->id}}" type="button" class="btn btn-warning"><i
                                                class="bi bi-pencil-square me-3"></i>Ubah</a>
                                        <a href="/dashboard/delete/{{$item->id}}" type="button" class="btn btn-danger"
                                            id="delete"><i class="bi bi-trash me-3"></i>Hapus</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <nav class="navbar bg-primary fixed-bottom" data-bs-theme="dark">
        <div class="container">
            <footer class="navbar-brand">
                Copyright &copy;SiProduk 2025
            </footer>
        </div>
    </nav>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.js"></script>
    <script>
        $(document).ready(function () {
            $('#myTable').DataTable();
        });

        $(function () {
            $(document).on('click', '#delete', function (params) {
                params.preventDefault(); //cegah submit otomatis
                var link = $(this).attr('href'); //artinya kita ngambil alamat url yang ada di attribute href dari element yang kita klik.
                Swal.fire({
                    title: "Apakah kamu yakin menghapus data ini?",
                    text: "Kamu akan kelihangan data ini",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Ya, Hapus Sekarang"
                }).then((result) => {//function yang akan berjalan ketika user membuat keputusan ya/tidak
                    if (result.isConfirmed) {//jika user confirm
                        Swal.fire({
                            title: "Dihapus!",
                            text: "Data anda berhasil dihapus",
                            icon: "success"
                        }).then(() => {
                            window.location.href = link; //buat pindah halaman/redirect ke URL yang ada di variabel link.
                        });
                    }
                });
            });
        });
    </script>
</body>

</html>