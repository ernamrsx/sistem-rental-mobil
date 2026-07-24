<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Rental Mobil')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>



<body>

    <!-- ================= NAVBAR ================= -->
    <nav class="navbar navbar-expand-lg navbar-light custom-navbar fixed-top">
        <div class="container">

            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                <i class="bi bi-car-front-fill text-success"></i>
                Rental Mobil
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav mx-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">
                            Beranda
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('mobils.index') }}">
                            Armada
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('transaksis.index') }}">
                            Transaksi
                        </a>
                    </li>

                </ul>

                <div class="d-flex">

                    <a href="{{ route('mobils.index') }}"
                        class="btn btn-success rounded-pill px-4">

                        Dashboard

                    </a>

                </div>

            </div>

        </div>
    </nav>

    <!-- ================= CONTENT ================= -->

    <main class="main-content">

        <div class="container">

            @if(session('success'))

                <div class="alert alert-success mt-4">

                    {{ session('success') }}

                </div>

            @endif

        </div>

        @yield('content')

    </main>

    <!-- ================= FOOTER ================= -->

    <footer class="footer py-5">

        <div class="container">

            <div class="row">

                <div class="col-lg-6">

                    <h4 class="fw-bold">

                        <i class="bi bi-car-front-fill text-success"></i>

                        Rental Mobil

                    </h4>

                    <p class="text-muted mt-3">

                        Sistem manajemen rental mobil modern untuk membantu
                        pengelolaan armada, transaksi, pelanggan,
                        dan laporan bisnis secara lebih mudah.

                    </p>

                </div>

                <div class="col-lg-3">

                    <h5>Menu</h5>

                    <ul class="list-unstyled">

                        <li>
                            <a href="{{ route('home') }}">
                                Beranda
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('mobils.index') }}">
                                Armada
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('transaksis.index') }}">
                                Transaksi
                            </a>
                        </li>

                    </ul>

                </div>

                <div class="col-lg-3">

                    <h5>Kontak</h5>

                    <p class="text-muted">

                        rentalmobil@gmail.com

                    </p>

                    <div class="d-flex gap-3 fs-4">

                        <i class="bi bi-facebook"></i>
                        <i class="bi bi-instagram"></i>
                        <i class="bi bi-whatsapp"></i>

                    </div>

                </div>

            </div>

            <hr>

            <p class="text-center text-muted mb-0">

                © {{ date('Y') }} Rental Mobil.
                All Rights Reserved.

            </p>

        </div>

    </footer>

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- AOS -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

    <script>

        AOS.init({

            duration:900,

            once:true

        });

    </script>

    <script>
window.addEventListener("scroll", function () {

    const navbar = document.querySelector(".custom-navbar");

    if(window.scrollY > 50){

        navbar.classList.add("navbar-scrolled");

    }else{

        navbar.classList.remove("navbar-scrolled");

    }

});
</script>

</body>

</html>