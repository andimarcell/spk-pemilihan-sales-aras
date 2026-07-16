<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SPK - Hasil Perankingan</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-laugh-wink"></i>
                </div>
                <div class="sidebar-brand-text mx-3">SPK Perankingan Sales</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <a class="nav-link" href="/">
                    <span>Halaman Utama</span></a>
            </li>
        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>
                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Content Row -->

                    <div class="row">

                        <!-- Area Chart -->
                        <div class="col-xl-12 col-lg-7">
                            <div class="card shadow mb-4">
                                <!-- Card Body -->
                                <div class="card-body">
                                    <div class="text-center mb-5">
        <h2 class="fw-bold">Sistem Perankingan Sales of The Month</h2>
        <h4 class="fw-bold">PT. Harapan Utama Cabang Karang Jati</h4>
        <hr>
    </div>

    <!-- ALERT NOTIFIKASI -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
             {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
             {{ session('error') }}
        </div>
    @endif

    <div class="row">
        
        <!-- KOLOM KIRI: INPUT DATA -->
        <div class="col-lg-5 mb-4">
            <div class="card shadow-sm">
                <div class="card-header card-header-custom">
                    <h5 class="mb-0"><i class="bi bi-person-plus-fill"></i> Input Data Sales</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('sales.simpan') }}" method="POST">
                        @csrf                    
                        <!-- Pilih Periode -->
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-bold">Bulan</label>
                                <select name="bulan" class="form-select" required>
                                    @php $bulanIndo = [1=>'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember']; @endphp
                                    @for($i=1; $i<=12; $i++)
                                    <option value="{{ $i }}" {{ date('n') == $i ? 'selected' : '' }}>{{ $bulanIndo[$i] }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-bold">Tahun</label>
                                <input type="number" name="tahun" class="form-control" value="{{ date('Y') }}" required>
                            </div>
                        </div>

                        <!-- Data Sales -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Sales</label>
                            <input type="text" name="nama_sales" class="form-control" placeholder="Contoh: Budi Santoso" required>
                        </div>

                        <hr class="my-3">

                        <!-- Kriteria Nilai -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Total Penjualan (Unit)</label>
                            <input type="number" name="nilai_totalpenjualan" class="form-control" placeholder="Angka saja" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Total Absensi (Hari)</label>
                            <input type="number" name="nilai_absensi" class="form-control" placeholder="Angka saja" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Nilai Tingkat Pengetahuan Produk (%)</label>
                            <div class="input-group">
                                <input type="number" step="0.1" name="nilai_pengetahuanproduk" class="form-control" min="0" max="100" placeholder="0-100" required>
                                <span class="input-group-text">%</span>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Nilai Tingkat Kedisiplinan (%)</label>
                            <div class="input-group">
                                <input type="number" step="0.1" name="nilai_kedisiplinan" class="form-control" min="0" max="100" placeholder="0-100" required>
                                <span class="input-group-text">%</span>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-save"></i> Simpan Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN: HITUNG RANKING -->
        <div class="col-lg-7 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="bi bi-trophy-fill"></i> Proses Perankingan</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">
                        Pilih periode (Bulan & Tahun) di bawah ini untuk melihat dan menghitung ranking sales berdasarkan metode <strong>ARAS</strong>. 
                        Perhitungan akan dilakukan secara terpisah per periode.
                    </p>

                    <!-- Form Hitung Ranking -->
                    <form action="{{ route('sales.hitung') }}" method="POST" class="bg-light p-4 rounded border">
                        @csrf
                        <div class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Pilih Bulan</label>
                                <select name="bulan" class="form-select" required>
                                    @php $bulanIndo = [1=>'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember']; @endphp
                                    @for($i=1; $i<=12; $i++)
                                    <option value="{{ $i }}">{{ $bulanIndo[$i] }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Pilih Tahun</label>
                                <input type="number" name="tahun" class="form-control" value="{{ date('Y') }}" required>
                            </div>
                            <div class="col-md-4">
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-success btn-lg">
                                        <i class="bi bi-calculator"></i> Hitung
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>

                    <div class="mt-5">
                        <h5 class="fw-bold">Info Metode ARAS</h5>
                        <ul class="text-muted small">
                            <li><strong>Konsep:</strong> Membandingkan setiap alternatif dengan solusi ideal positif.</li>
                            <li><strong>Kriteria yang digunakan:</strong> Total Penjualan (25%), Absensi (25%), Pengetahuan Produk (25%), Kedisiplinan (25%).</li>
                            <li><strong>Hasil:</strong> Nilai Preference Index (Ki) tertinggi adalah yang terbaik.</li>
                        </ul>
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
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>SPK Perankingan Sales 2026</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="js/demo/chart-area-demo.js"></script>
    <script src="js/demo/chart-pie-demo.js"></script>

</body>

</html>