@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')


<style>
    body {
        background-color: #f8eef1;
    }

    /* Judul Dashboard */
    .dashboard-title {
        color: #0c2461;
        font-weight: 700;
    }

    /* Welcome Card */
    .welcome-card {
        background-color: #0c2461;
        color: white;
        border: none;
        border-radius: 18px;
        box-shadow: 0 5px 20px rgba(12, 36, 97, 0.12);
    }

    .welcome-card h2 {
        color: white;
        font-weight: 700;
    }

    .welcome-card p {
        color: #f1e5e9;
    }

    /* Buttons */
    .btn-pink,
    .btn-outline-pink {
        background-color: #b71540;
        color: white;
        border: 1px solid #b71540;
        border-radius: 8px;
        padding: 10px 20px;
        transition: 0.3s;
    }

    .btn-pink:hover,
    .btn-outline-pink:hover {
        background-color: #8f1033;
        border-color: #8f1033;
        color: white;
    }

    .btn-pink:focus,
    .btn-outline-pink:focus,
    .btn-pink:active,
    .btn-outline-pink:active {
        background-color: #8f1033 !important;
        border-color: #8f1033 !important;
        color: white !important;
        box-shadow: none !important;
    }
    
    /* Statistics Card */
    .stat-card {
        background-color: white;
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(12, 36, 97, 0.08);
        transition: 0.3s;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background-color: #f8eef1;
        color: #b71540;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
    }

    .stat-card h3 {
        color: #0c2461;
        margin-bottom: 0;
        font-weight: 700;
    }

    .stat-card h5 {
        color: #0c2461;
        margin-bottom: 0;
        font-weight: 700;
    }

    .stat-card p {
        color: #b71540;
        margin-bottom: 0;
        font-weight: 700;
    }

    /* Identity & Information Card */
    .identity-card,
    .info-card {
        border: none;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(12, 36, 97, 0.08);
    }

    .identity-header,
    .info-header {
        background-color: #0c2461;
        color: white;
        padding: 18px 24px;
    }

    .identity-body,
    .info-body {
        background-color: white;
    }

    /* Isi Identitas warna hitam */
    .identity-body th {
        color: #000000;
        width: 180px;
    }

    .identity-body td {
        color: #000000;
    }

    /* Isi Tentang warna hitam */
    .info-body {
        color: #000000;
        line-height: 1.8;
    }

    .info-body strong {
        color: #b71540;
    }

    /* Footer */
    .footer-text {
        color: #b71540;
        font-size: 13px;
    }

    /* Responsive */
    @media (max-width: 576px) {
        .welcome-card h2 {
            font-size: 23px;
        }

        .identity-body th {
            width: 120px;
        }
    }
</style>


<div class="container py-4">

    <!-- Judul Dashboard -->
    <div class="mb-4">
        <h3 class="dashboard-title">Dashboard</h3>

        <p class="text-muted mb-0">
            Halaman utama Bloom & Be
        </p>
    </div>


    <!-- Welcome Card -->
    <div class="card welcome-card mb-4">

        <div class="card-body p-4 p-md-5">

            <h2>Welcome to Bloom & Be</h2>

            <p class="mt-3 mb-4">
                Selamat datang di aplikasi Bloom & Be!
                Kelola produk pakaian dan kategori dengan mudah,
                praktis, dan terorganisir dalam satu aplikasi.
            </p>

            <a href="{{ route('products.index') }}"
               class="btn btn-outline-pink me-2 mb-2">
                Daftar Pakaian
            </a>

            <a href="{{ route('categories.index') }}"
               class="btn btn-outline-pink me-2 mb-2">
                Daftar Kategori
            </a>

        </div>
    </div>


    <!-- Statistik -->
    <div class="row g-3 mb-4">

        <!-- Total Produk -->
        <div class="col-md-6 col-lg-4">

            <div class="card stat-card h-100">

                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <p>Total Produk</p>

                            <h3>
                                {{ \App\Models\Product::count() }}
                            </h3>
                        </div>

                    </div>

                </div>
            </div>

        </div>


        <!-- Total Kategori -->
        <div class="col-md-6 col-lg-4">

            <div class="card stat-card h-100">

                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <p>Total Kategori</p>

                            <h3>
                                {{ \App\Models\Category::count() }}
                            </h3>
                        </div>

                    </div>

                </div>
            </div>

        </div>


        <!-- Nama Aplikasi -->
        <div class="col-md-6 col-lg-4">

            <div class="card stat-card h-100">

                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <p>Nama Aplikasi</p>

                            <h5 class="mt-2">
                                Bloom & Be
                            </h5>
                        </div>

                    </div>

                </div>
            </div>

        </div>

    </div>


    <!-- Identitas Mahasiswa -->
    <div class="card identity-card mb-4">

        <div class="identity-header">

            <h5 class="mb-0">
                Identitas Mahasiswa
            </h5>

        </div>

        <div class="card-body identity-body p-4">

            <table class="table table-borderless mb-0">

                <tr>
                    <th>Nama</th>
                    <td>: Grace Angelia Octhaviani</td>
                </tr>

                <tr>
                    <th>NIM</th>
                    <td>: 251011701007</td>
                </tr>

                <tr>
                    <th>Program Studi</th>
                    <td>: Sistem Informasi</td>
                </tr>

                <tr>
                    <th>Kelas</th>
                    <td>: 03SIFE007</td>
                </tr>

            </table>

        </div>

    </div>


    <!-- Tentang Aplikasi -->
    <div class="card info-card mb-4">

        <div class="info-header">

            <h5 class="mb-0">
                Tentang Bloom & Be
            </h5>

        </div>

        <div class="card-body info-body p-4">

            <p>
                <strong>Bloom & Be</strong> merupakan aplikasi
                manajemen data pakaian yang dibuat untuk membantu
                pengguna dalam mengelola informasi produk dan
                kategori pakaian.
            </p>

            <p class="mb-0">
                Melalui aplikasi ini, pengguna dapat melihat,
                menambahkan, mengubah, dan menghapus data produk
                maupun kategori secara lebih mudah dan terstruktur.
            </p>

        </div>

    </div>


    <!-- Footer -->
    <div class="text-center py-3">

        <p class="footer-text mb-0">
            © {{ date('Y') }} Bloom & Be
            | Fashion Management System
        </p>

    </div>

</div>

@endsection