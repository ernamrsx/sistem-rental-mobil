@extends('layouts.app')

@section('title', 'Rental Mobil | Modern Management System')

@section('content')

<!-- ================= HERO ================= -->

<section class="hero-section">

    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>

    <div class="container">

        <div class="row align-items-center gy-5">

            <!-- ================= LEFT ================= -->

            <div class="col-lg-6" data-aos="fade-right">

                <span class="hero-badge">

                    🚗 Digital Car Rental Platform

                </span>

                <h1 class="hero-title mt-4">

                    Kelola
                    <span>Bisnis Rental Mobil</span>
                    Dengan Lebih Modern

                </h1>

                <p class="hero-text mt-4">

                    Sistem berbasis web yang membantu pengelolaan armada,
                    transaksi penyewaan, pelanggan, dan laporan bisnis secara
                    cepat, aman, dan efisien dalam satu dashboard modern.

                </p>

                <div class="mt-5 d-flex flex-wrap gap-3">

                    <a href="{{ route('mobils.index') }}"
                        class="btn btn-success btn-lg">

                        <i class="bi bi-car-front-fill me-2"></i>

                        Kelola Armada

                    </a>

                    <a href="{{ route('transaksis.index') }}"
                        class="btn btn-outline-success btn-lg">

                        <i class="bi bi-receipt me-2"></i>

                        Transaksi

                    </a>

                </div>

                <div class="mt-5 d-flex align-items-center gap-2">

                    <i class="bi bi-star-fill text-warning"></i>
                    <i class="bi bi-star-fill text-warning"></i>
                    <i class="bi bi-star-fill text-warning"></i>
                    <i class="bi bi-star-fill text-warning"></i>
                    <i class="bi bi-star-fill text-warning"></i>

                    <small class="text-muted">

                        Dipercaya oleh ratusan pelanggan rental mobil

                    </small>

                </div>

            </div>

            <!-- ================= RIGHT ================= -->

            <div class="col-lg-6" data-aos="zoom-in">

                <div class="dashboard-preview">

                    <div class="dashboard-header">

                        Dashboard Overview

                    </div>

                    <div class="row g-3">

                        <div class="col-6">

                            <div class="mini-card">

                                <i class="bi bi-car-front-fill"></i>

                                <h3>156</h3>

                                <p>Total Armada</p>

                            </div>

                        </div>

                        <div class="col-6">

                            <div class="mini-card">

                                <i class="bi bi-person-fill"></i>

                                <h3>890</h3>

                                <p>Pelanggan</p>

                            </div>

                        </div>

                        <div class="col-6">

                            <div class="mini-card">

                                <i class="bi bi-receipt"></i>

                                <h3>1.250</h3>

                                <p>Transaksi</p>

                            </div>

                        </div>

                        <div class="col-6">

                            <div class="mini-card">

                                <i class="bi bi-graph-up-arrow"></i>

                                <h3>98%</h3>

                                <p>Kepuasan</p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- ================= STATISTIC ================= -->

<section class="py-120 bg-soft">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="section-title">

                Performa Bisnis Rental

            </h2>

            <div class="divider"></div>

            <p class="section-subtitle">

                Statistik yang menggambarkan perkembangan sistem rental mobil.

            </p>

        </div>

        <div class="row g-4">

            <div class="col-md-3" data-aos="fade-up">

                <div class="stat-card">

                    <div class="icon-circle">

                        <i class="bi bi-car-front-fill"></i>

                    </div>

                    <h2>156+</h2>

                    <p>Total Armada</p>

                </div>

            </div>

            <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">

                <div class="stat-card">

                    <div class="icon-circle">

                        <i class="bi bi-people-fill"></i>

                    </div>

                    <h2>890+</h2>

                    <p>Pelanggan</p>

                </div>

            </div>

            <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">

                <div class="stat-card">

                    <div class="icon-circle">

                        <i class="bi bi-receipt"></i>

                    </div>

                    <h2>1200+</h2>

                    <p>Transaksi</p>

                </div>

            </div>

            <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">

                <div class="stat-card">

                    <div class="icon-circle">

                        <i class="bi bi-award-fill"></i>

                    </div>

                    <h2>98%</h2>

                    <p>Kepuasan</p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- ================= FEATURE ================= -->

<section class="py-120">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="section-title">

                Mengapa Memilih Sistem Kami?

            </h2>

            <div class="divider"></div>

            <p class="section-subtitle">

                Solusi modern untuk membantu pengelolaan bisnis rental mobil
                secara lebih cepat, efisien, dan profesional.

            </p>

        </div>

        <div class="row g-4">

            <div class="col-lg-4" data-aos="zoom-in">

                <div class="feature-card">

                    <i class="bi bi-car-front-fill"></i>

                    <h4>Manajemen Armada</h4>

                    <p>

                        Kelola data kendaraan, status ketersediaan,
                        harga sewa, serta informasi kendaraan
                        dalam satu dashboard.

                    </p>

                </div>

            </div>

            <div class="col-lg-4" data-aos="zoom-in" data-aos-delay="150">

                <div class="feature-card">

                    <i class="bi bi-receipt-cutoff"></i>

                    <h4>Transaksi Cepat</h4>

                    <p>

                        Pencatatan penyewaan pelanggan lebih mudah,
                        cepat, dan mengurangi kesalahan administrasi.

                    </p>

                </div>

            </div>

            <div class="col-lg-4" data-aos="zoom-in" data-aos-delay="300">

                <div class="feature-card">

                    <i class="bi bi-graph-up-arrow"></i>

                    <h4>Laporan Bisnis</h4>

                    <p>

                        Pantau perkembangan bisnis rental melalui
                        data transaksi dan performa armada.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- ================= HOW IT WORKS ================= -->

<section class="bg-soft py-120">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="section-title">

                Cara Kerja Sistem

            </h2>

            <div class="divider"></div>

            <p class="section-subtitle">

                Hanya empat langkah sederhana untuk mengelola
                seluruh aktivitas rental mobil.

            </p>

        </div>

        <div class="row g-4">

            <div class="col-lg-3 col-md-6" data-aos="fade-up">

                <div class="step-card">

                    <div class="step-number">

                        1

                    </div>

                    <h4>

                        Tambah Armada

                    </h4>

                    <p>

                        Input seluruh data kendaraan beserta harga,
                        tahun, dan status ketersediaannya.

                    </p>

                </div>

            </div>

            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">

                <div class="step-card">

                    <div class="step-number">

                        2

                    </div>

                    <h4>

                        Kelola Pelanggan

                    </h4>

                    <p>

                        Catat informasi pelanggan yang melakukan
                        penyewaan kendaraan.

                    </p>

                </div>

            </div>

            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">

                <div class="step-card">

                    <div class="step-number">

                        3

                    </div>

                    <h4>

                        Proses Transaksi

                    </h4>

                    <p>

                        Simpan transaksi penyewaan lengkap
                        beserta durasi dan total pembayaran.

                    </p>

                </div>

            </div>

            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">

                <div class="step-card">

                    <div class="step-number">

                        4

                    </div>

                    <h4>

                        Lihat Laporan

                    </h4>

                    <p>

                        Pantau perkembangan bisnis melalui laporan
                        transaksi dan data armada.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- ================= WHY US ================= -->

<section class="py-120">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6" data-aos="fade-right">

                <h2 class="section-title">

                    Sistem Modern untuk Bisnis Rental Masa Kini

                </h2>

                <div class="divider"></div>

                <p class="mt-4">

                    Dibangun menggunakan Laravel dan Bootstrap sehingga
                    tampil cepat, responsif, mudah digunakan, dan cocok
                    untuk usaha rental mobil skala kecil maupun besar.

                </p>

                <ul class="list-modern mt-4">

                    <li>

                        <i class="bi bi-check-circle-fill"></i>

                        Dashboard modern dan mudah dipahami

                    </li>

                    <li>

                        <i class="bi bi-check-circle-fill"></i>

                        Pengelolaan armada lebih cepat

                    </li>

                    <li>

                        <i class="bi bi-check-circle-fill"></i>

                        Transaksi penyewaan lebih efisien

                    </li>

                    <li>

                        <i class="bi bi-check-circle-fill"></i>

                        Tampilan responsif untuk desktop dan mobile

                    </li>

                </ul>

            </div>

            <div class="col-lg-6 text-center mt-5 mt-lg-0" data-aos="fade-left">

                <div class="dashboard-preview">

                    <i class="bi bi-car-front-fill text-success"
                        style="font-size:80px;"></i>

                    <h3 class="mt-4">

                        Smart Rental Dashboard

                    </h3>

                    <p>

                        Solusi digital yang membantu pengelolaan
                        bisnis rental menjadi lebih profesional.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- ================= TESTIMONIAL ================= -->

<section class="bg-soft py-120">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="section-title">

                Apa Kata Pengguna?

            </h2>

            <div class="divider"></div>

            <p class="section-subtitle">

                Kepuasan pelanggan adalah prioritas utama kami.

            </p>

        </div>

        <div class="row g-4">

            <div class="col-lg-4" data-aos="fade-up">

                <div class="card p-4 h-100 text-center">

                    <img src="https://ui-avatars.com/api/?name=Andi&background=10B981&color=fff"
                        class="rounded-circle mx-auto mb-3"
                        width="80">

                    <h5>

                        Andi Saputra

                    </h5>

                    <small class="text-success">

                        Pemilik Rental

                    </small>

                    <p class="mt-3">

                        Sistem ini sangat membantu dalam mengelola
                        armada dan transaksi harian.

                    </p>

                </div>

            </div>

            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="150">

                <div class="card p-4 h-100 text-center">

                    <img src="https://ui-avatars.com/api/?name=Sinta&background=10B981&color=fff"
                        class="rounded-circle mx-auto mb-3"
                        width="80">

                    <h5>

                        Sinta Dewi

                    </h5>

                    <small class="text-success">

                        Admin

                    </small>

                    <p class="mt-3">

                        Tampilan dashboard sangat mudah dipahami
                        bahkan oleh pengguna baru.

                    </p>

                </div>

            </div>

            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">

                <div class="card p-4 h-100 text-center">

                    <img src="https://ui-avatars.com/api/?name=Rudi&background=10B981&color=fff"
                        class="rounded-circle mx-auto mb-3"
                        width="80">

                    <h5>

                        Rudi Hartono

                    </h5>

                    <small class="text-success">

                        Supervisor

                    </small>

                    <p class="mt-3">

                        Seluruh data transaksi menjadi lebih rapi
                        dan mudah dipantau.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- ================= CTA ================= -->

<section class="py-120">

    <div class="container">

        <div class="cta-box text-center" data-aos="zoom-in">

            <h2>

                Siap Mengembangkan Bisnis Rental Mobil Anda?

            </h2>

            <p class="mt-3">

                Kelola armada, pelanggan, transaksi,
                dan laporan dalam satu sistem yang modern,
                aman, dan mudah digunakan.

            </p>

            <div class="mt-4">

                <a href="{{ route('mobils.index') }}"
                    class="btn btn-light btn-lg rounded-pill px-5">

                    <i class="bi bi-car-front-fill me-2"></i>

                    Mulai Sekarang

                </a>

            </div>

        </div>

    </div>

</section>


<!-- ================= CONTACT ================= -->

<section class="bg-soft py-120">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="section-title">

                Hubungi Kami

            </h2>

            <div class="divider"></div>

            <p class="section-subtitle">

                Kami siap membantu kebutuhan bisnis rental mobil Anda.

            </p>

        </div>

        <div class="row text-center g-4">

            <div class="col-md-4">

                <div class="feature-card">

                    <i class="bi bi-envelope-fill"></i>

                    <h4>Email</h4>

                    <p>

                        rentalmobil@gmail.com

                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="feature-card">

                    <i class="bi bi-whatsapp"></i>

                    <h4>WhatsApp</h4>

                    <p>

                        +62 812-3456-7890

                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="feature-card">

                    <i class="bi bi-geo-alt-fill"></i>

                    <h4>Lokasi</h4>

                    <p>

                        Jakarta, Indonesia

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection