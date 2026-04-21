<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>معرض النصر للسيارات</title>

    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --primary-gold: #c5a059;
            --dark-overlay: rgba(0, 0, 0, 0.7);
        }

        body {
          
            background: radial-gradient(circle at top, #1a1a1a 0%, #080808 100%);
            color: #ffffff;
            font-family: 'Cairo', sans-serif;
            min-height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
        }

        /* هيدر هادئ وراقي */
        .custom-header {
            background: #ffffff;
            border-radius: 15px;
            margin-top: 25px;
            padding: 12px 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        .header-brand h5 {
            color: #1a1a1a;
            font-weight: 800;
            margin: 0;
        }

   
        .car-card {
            background: #111111;
            border: 1px solid #222;
            border-radius: 20px;
            height: 100%;
            transition: 0.3s;
            display: flex;
            flex-direction: column;
        }

        .car-card:hover {
            border-color: var(--primary-gold);
            transform: translateY(-5px);
        }

        .price-tag {
            background: var(--primary-gold);
            color: #000;
            font-weight: 800;
            font-size: 1.4rem;
            padding: 10px;
            border-radius: 12px;
            text-align: center;
            margin-top: auto; 
        }

        .footer-bg {
            background: #050505;
            border-top: 1px solid #222;
            padding: 50px 0 20px;
            margin-top: auto; 
        }
    </style>
</head>

<body>

<header class="container">
    <div class="custom-header">
        <div class="row align-items-center">
            <div class="col-6 d-flex align-items-center">
                <img src="{{ asset('images/Car_Logo.jpg') }}" alt="Logo" width="50" height="50" class="rounded-circle border ">
                <div class="ms-3 header-brand">
                    <h5>معرض النصر للسيارات</h5>
                </div>
            </div>
            <div class="col-6 text-start">
                <span class="text-muted small">
                    <i class="bi bi-geo-alt-fill text-danger me-1"></i> الرياض، المملكة العربية السعودية
                </span>
            </div>
        </div>
    </div>
</header>

<main class="container my-5">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="car-card p-3">
                <img src="{{ asset('images/Car.jpg') }}" class="rounded-4 mb-3" style="height: 200px; object-fit: cover;">
                <h5 class="fw-bold mb-2">مرسيدس 2026</h5>
                <p class="text-secondary small mb-4">محرك اقتصادي , شاشة ذكية, كاميرا خلفية</p>
                
                <div class="price-tag">
                    150,000 ريال
                </div>
            </div>
        </div>
        
        @yield('content')
    </div>
</main>

<footer class="footer-bg">
    <div class="container">
        <div class="row text-center text-md-start">
            <div class="col-md-5 mb-4">
                <h5 class="fw-bold mb-3" style="color: var(--primary-gold);">عن المعرض</h5>
                <p class="text-secondary small">نحن وجهتكم الأولى لامتلاك أفخم السيارات في الرياض، نجمع بين الجودة العالية والأسعار التي تناسب تطلعاتكم.</p>
            </div>
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold mb-3" style="color: var(--primary-gold);">روابط سريعة</h5>
                <div class="d-flex flex-column gap-2 small text-secondary">
                    <span><i class="bi bi-telephone me-2"></i> 0551234567</span>
                    <span><i class="bi bi-envelope me-2"></i> info@alnasser.com</span>
                </div>
            </div>
            <div class="col-md-3 text-center">
                <h5 class="fw-bold mb-3" style="color: var(--primary-gold);">تابعنا</h5>
                <div class="d-flex justify-content-center gap-3 fs-4">
                    <i class="bi bi-instagram"></i>
                    <i class="bi bi-twitter-x"></i>
                    <i class="bi bi-tiktok"></i>
                </div>
            </div>
        </div>
        <hr style="border-color: #585858;">
        <p class="text-center text-muted small mt-4 mb-0">© 2026 معرض النصر للسيارات - جميع الحقوق محفوظة</p>
    </div>
</footer>

</body>
</html>