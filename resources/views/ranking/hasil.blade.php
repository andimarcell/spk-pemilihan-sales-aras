<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SPK Perankingan Sales of The Month</title>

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

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Nav Item - Pages Collapse Menu -->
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
                        <div class="col-xl-12 col-lg-12">
                            <div class="card shadow mb-2">
                                <!-- Card Body -->
                                <div class="card">
                                    <div class="card-body">
                                    @php
                                        $namaBulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                                    @endphp
                                        <h3>Hasil Perankingan Sales ({{ $namaBulan[$bulan] }} / {{ $tahun }})</h3>
                                        <p>Metode: <strong>ARAS</strong> (Bobot: Penjualan 25%, Absensi 25%, Pengetahuan Produk 25%, Kedisiplinan 25%)</p>

                                        <table class="table table-bordered table-striped"">
                                            <thead>
                                                <tr class="text-center">
                                                    <th>Ranking</th>
                                                    <th>Nama Sales</th>
                                                    <th>Total Penjualan</th>
                                                    <th>Absensi</th>
                                                    <th>Pengetahuan (%)</th>
                                                    <th>Kedisiplinan (%)</th>
                                                    <th>Skor ARAS (Ki)</th>
                                                    <th>Detail Perhitungan</th>
                                                </tr>
                                            </thead>
                                            <tbody class="text-center">
                                                @foreach($data as $index => $row)
                                                <tr>
                                                    <td class="fw-bold text-center" >#{{ $index + 1 }}</td>
                                                    <td>{{ $row['nama_sales'] }}</td>
                                                    <td>{{ number_format($row['nilai_totalpenjualan']) }}</td>
                                                    <td>{{ $row['nilai_absensi'] }}</td>
                                                    <td>{{ $row['nilai_pengetahuanproduk'] }}</td>
                                                    <td>{{ $row['nilai_kedisiplinan'] }}</td>
                                                    <td>{{ number_format($row['NilaiPreferensi'], 3) }}</td>
                                                    <td class="text-center">
                                                        <div class="btn btn-toolbar justify-content-center">
                                                                <button type="button" class="btn btn-secondary btn-sm mr-2" data-toggle="modal" data-target="#exampleModal-{{ $row['id'] }}">
                                                                    Detail
                                                                </button>
                                                        </div>
                                                    </td>
                                                    <div class="modal fade" id="exampleModal-{{ $row['id'] }}" tabindex="-1" role="dialog" aria-labelledby="exampleModal-{{ $row['id'] }}Label" aria-hidden="true">
                                                        <div class="modal-dialog" role="document">
                                                            <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="exampleModal-{{ $row['id'] }}Label">Info Detail</h5>
                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="row">
                                                                    <div class="col-12">
                                                                        <div class="row">
                                                                            <div class="col-6">
                                                                                <small>Nama</small>
                                                                                <p>{{ $row['nama_sales'] }}</p>
                                                                            </div>
                                                                            <div class="col-6">
                                                                                <small>Total Nilai Normalisasi</small>
                                                                                <p>{{ number_format($row['nilaitotalnormalisasi'], 3) }}</p>
                                                                            </div>
                                                                        </div>
                                                                        <h5 style="margin-top: 20px; text-align: center;">Nilai Normalisasi Setiap Kriteria</h5>
                                                                        <div class="row">                        
                                                                            <div class="col-6">
                                                                                <small>Normalisasi Penjualan</small>
                                                                                <p>{{ number_format($row['normalisasi_totalpenjualan'], 3) }}</p>
                                                                            </div>
                                                                            <div class="col-6">
                                                                                <small>Normalisasi Absensi</small>
                                                                                <p>{{ number_format($row['normalisasi_absensi'], 3) }}</p>
                                                                            </div>
                                                                            <div class="col-6">
                                                                                <small>Normalisasi Pengetahuan Produk</small>
                                                                                <p>{{ number_format($row['normalisasi_pengetahuanproduk'], 3) }}</p>
                                                                            </div>
                                                                            <div class="col-6">
                                                                                <small>Normalisasi Kedisiplinan</small>
                                                                                <p>{{ number_format($row['normalisasi_kedisiplinan'], 3) }}</p>
                                                                            </div>
                                                                        </div>
                                                                        <h5 style="margin-top: 20px; text-align: center;">Nilai Penentuan Perankingan</h5>
                                                                        <div class="row">                        
                                                                            <div class="col-6">
                                                                                <small>Hasil Alternatif Ideal (So)</small>
                                                                                <p>{{ number_format($hasilNilaiAlternatifIdeal, 3 )}}</p>
                                                                            </div>
                                                                            <div class="col-6">
                                                                                <small>Hasil Preferensi (Ki)</small>
                                                                                <p>{{ number_format($row['NilaiPreferensi'], 3) }}</p>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                            </div>
                                                            </div>
                                                            
                                                            </div>
                                                        </div>
                                                    </div>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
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
                        <span>SPK Perankingan Sales XX - 2026</span>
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