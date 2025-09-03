@extends('layouts.app')

@section('title', 'Home - Praktikum 1')

@section('content')
    <div style="text-align:center; margin-top:20px;">
        <img src="{{ asset('images/framework.jpg') }}" alt="Engynurr" 
             style="max-width:120px; display:block; margin:0 auto; margin-bottom:20px; border-radius:50%;">
    </div>

    <div id="contentCard" style="background:#ffe6f2; border-radius:15px; padding:25px; 
                max-width:800px; margin:0 auto; box-shadow:0 4px 10px rgba(0,0,0,0.1); 
                text-align:justify; transition:background 0.5s;">
        <h1 style="color:#cc0066; text-align:center;">Framework Web</h1>
        <p>
            Framework web adalah <b>kerangka kerja</b> yang membantu developer membangun website atau aplikasi web 
            dengan lebih cepat, terstruktur, dan mudah dipelihara. 
            Ibaratnya seperti pondasi dan peralatan siap pakai, sehingga tidak perlu membuat semuanya dari nol.
        </p>

        <h2 style="color:#cc0066; margin-top:20px;">Manfaat Framework Web</h2>
        <ul style="text-align:justify; line-height:1.8;">
            <li><b>Mempercepat pengembangan</b> — sudah ada fitur dasar seperti routing, autentikasi, dan koneksi database.</li>
            <li><b>Kode lebih terstruktur</b> — mudah dibaca, dipahami, dan dipelihara.</li>
            <li><b>Keamanan lebih baik</b> — banyak framework melindungi dari SQL Injection, XSS, CSRF, dll.</li>
            <li><b>Mendukung kerja tim</b> — standar penulisan kode jelas sehingga memudahkan kolaborasi.</li>
        </ul>

        <h2 style="color:#cc0066; margin-top:20px;">Contoh Framework Web Populer</h2>
        <ul style="text-align:justify; line-height:1.8;">
            <li>Laravel (PHP)</li>
            <li>Django (Python)</li>
            <li>Express.js (Node.js)</li>
            <li>Spring Boot (Java)</li>
            <li>React.js (JavaScript – Frontend)</li>
        </ul>
    </div>

    <div style="text-align:center; margin-top:20px;">
        <button onclick="showMessage()" 
                style="background:#ff80bf; border:none; padding:10px 20px; 
                       border-radius:10px; color:white; font-weight:bold; cursor:pointer; margin-right:10px;">
            Klik Aku 💖
        </button>
        <button onclick="toggleColor()" 
                style="background:#cc0066; border:none; padding:10px 20px; 
                       border-radius:10px; color:white; font-weight:bold; cursor:pointer;">
            Ganti Warna 🎨
        </button>
    </div>

    <script>
        function showMessage() {
            alert("Hai! 🌸 Kamu lagi di halaman Framework");
        }

        function toggleColor() {
            let card = document.getElementById("contentCard");
            if (card.style.background === "rgb(255, 230, 242)") {
                card.style.background = "#ffb3d9"; 
            } else {
                card.style.background = "#ffe6f2"; 
            }
        }
    </script>
@endsection
