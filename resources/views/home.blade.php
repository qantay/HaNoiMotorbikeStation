<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Motorbike Hanoi Station</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Header with Logo and Menu -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <img src="{{ asset('images/logo.jpg') }}" alt="Motorbike Hanoi Station Logo">
                </div>
                <nav class="nav-menu">
                    <ul>
                        <li><a href="#" class="active">Trang chủ</a></li>
                        <li><a href="#">Giới thiệu</a></li>
                        <li><a href="#">Dịch vụ</a></li>
                        <li><a href="#">Liên hệ</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <!-- Hero Banner/Slider Section -->
    <section class="hero-banner">
        <div class="container">
            <div class="banner-content">
                <h1 class="banner-title">MOTORBIKE HANOI STATION</h1>
                <p class="banner-subtitle">Welcome and hope y'all have a good trip in VietNam</p>
                <p class="banner-tagline">Happy trip - Happy life</p>
                <button class="btn-primary">BOOK NOW</button>
            </div>
        </div>
    </section>

    <!-- Green Slogan Section -->
    <section class="slogan-section">
        <div class="container">
            <h2 class="slogan-text">We do our best as we can for your trip</h2>
            <p class="slogan-subtext">Have a nice day !</p>
        </div>
    </section>

    <!-- Price Cards Section -->
    <section class="price-section">
        <div class="container">
            <div class="price-cards">
                <div class="price-card">
                    <div class="price-card-icon">
                        <img src="{{ asset('images/logo.jpg') }}" alt="Logo">
                    </div>
                    <div class="price-card-content">
                        <h3 class="price-card-title">RENT FOR DAY / THUÊ THEO NGÀY</h3>
                        <p class="price-amount">100.000 đ/ngày</p>
                        <button class="btn-rent">THUÊ NGAY / RENT NOW</button>
                    </div>
                </div>
                <div class="price-card">
                    <div class="price-card-icon">
                        <img src="{{ asset('images/logo.jpg') }}" alt="Logo">
                    </div>
                    <div class="price-card-content">
                        <h3 class="price-card-title">RENT FOR MONTH / THUÊ THEO THÁNG</h3>
                        <p class="price-amount">1.200.000 đ/tháng</p>
                        <button class="btn-rent">THUÊ NGAY / RENT NOW</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section">
        <div class="container">
            <h2 class="section-title">YOUR FEEDBACK IS IMPORTANT TO US</h2>
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="testimonial-image">
                        <img src="{{ asset('images/feedback-1.jpg') }}" alt="Customer Feedback 1">
                    </div>
                    <div class="testimonial-quote">"</div>
                    <p class="testimonial-text">"Amazing bike rental in Hanoi - Awesome service, owner is the sweetest. Easily the best bike rental service in Hanoi and all of Vietnam"</p>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-image">
                        <img src="{{ asset('images/feedback-2.jpg') }}" alt="Customer Feedback 2">
                    </div>
                    <div class="testimonial-quote">"</div>
                    <p class="testimonial-text">"Both the mother and her son are wonderful people are very easy to rent from. Highly recommend renting from them!"</p>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-image">
                        <img src="{{ asset('images/feedback-3.jpg') }}" alt="Customer Feedback 3">
                    </div>
                    <div class="testimonial-quote">"</div>
                    <p class="testimonial-text">"The owner is a super sweet lady and she was very easy to work with. I tried to give her an extra 200,000k when returning the motor bike because she helped a lot. But she refused to take it. Just really sincere."</p>
                </div>
            </div>
            <div class="testimonials-action">
                <button class="btn-read-more">Đọc thêm / Read more</button>
            </div>
        </div>
    </section>

    <!-- Footer Section -->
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
                    <div class="footer-input">
                        <input type="email" placeholder="Tìm hiểu thêm" class="footer-email-input">
                        <button class="btn-submit">Gửi</button>
                    </div>
                </div>
                <div class="footer-right">
                    <div class="footer-map">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3724.385494443916!2d105.83404287595294!3d21.01529148062228!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3135ab748a0c20f5%3A0x70b6d2e6d6b6e4e!2zMTIgTmdvIDYyIFRy4bqnbiBRdcO9IEPDgXAsIFbEg24gTmnwur9uLCDEkOG7kW5nIMSQYSwgSMOgIE7hu5lp!5e0!3m2!1svi!2svn!4v1709400000000!5m2!1svi!2svn" 
                            width="100%" 
                            height="100%" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                    <div class="footer-social">
                        <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>

