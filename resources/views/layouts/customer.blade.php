<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Motorbike Hanoi Station')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <img src="{{ asset('images/logo.jpg') }}" alt="Motorbike Hanoi Station Logo">
                </div>
                <nav class="nav-menu">
                    <ul>
                        <li><a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Trang chủ</a></li>
                        <li><a href="#">Giới thiệu</a></li>
                        <li><a href="#">Dịch vụ</a></li>
                        <li><a href="#">Liên hệ</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-left">
                    <h3 class="footer-title">DỊCH VỤ CHO THUÊ XE MÁY HÀ NỘI</h3>
                    <div class="footer-contact">
                        <p><strong>ADD:</strong> SỐ 12 NGÕ 62 TRẦN QUÝ CÁP, VĂN MIẾU, ĐỐNG ĐA, HÀ NỘI</p>
                        <p><strong>MOBILE:</strong> 0818609289</p>
                        <p><strong>WHATSAPP NUM:</strong> +84 832944720</p>
                        <p><strong>MAIL:</strong> STEVEHOANGVN@GMAIL.COM</p>
                    </div>
                </div>
                <div class="footer-right">
                    <div class="footer-social">
                        <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>


