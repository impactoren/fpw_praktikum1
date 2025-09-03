@extends('layouts.app')

@section('title', 'Laravel - Praktikum 1')

@section('content')
    <div style="text-align:center; margin-top:20px;">
        <img src="{{ asset('images/laravel.jpg') }}" alt="Engynurr" 
             style="max-width:120px; display:block; margin:0 auto; margin-bottom:20px; border-radius:50%;">
    </div>

    <div id="laravelCard" style="background:#ffe6f2; border-radius:15px; padding:25px; 
                max-width:800px; margin:0 auto; box-shadow:0 4px 10px rgba(0,0,0,0.1); 
                text-align:justify; transition:background 0.5s;">
        <h1 style="color:#cc0066; text-align:center;">Apa itu Laravel?</h1>
        <p>
            <b>Laravel</b> adalah framework aplikasi web berbasis PHP yang dirancang untuk mempermudah developer membangun aplikasi modern.
        </p>

        <h2 style="color:#cc0066; margin-top:20px;">Fitur Utama Laravel</h2>
        <ul style="text-align:justify; line-height:1.8;">
            <li><b>MVC(Model View Controller</b> — membuat kode lebih rapih dan terstuktur.</li>
            <li><b>Sintaks elegan & ekspresif</b> — mudah dibaca dan di pelihara.</li>
            <li><b>Routing Sederhana</b> — memetakan URL ke fungsi/aksi dengan mudah.</li>
            <li><b>ORM Eloquent</b> — interaksi dengan database tanpa query SQL mentah.</li>
            <li><b>Fitur bawaan lengkap</b> — autentifikasi, middleware, Blade template, API, queue, dan testing.</li>
            <li><b>Ekosistem Luas</b> — banyak package tersedia untuk berbagai kebutuhan.</li>
            <li><b>Komunitas besar</b> — dokumentasi dan dukungan komunitas melimpah.</li>
            
        </ul>

        <h2 style="color:#cc0066; margin-top:20px;">Kelebihan Laravel</h2>
        <p>
            Singkatnya, Laravel adalah alat bantu yang mempercepat dan mempermudah pembuatan aplikasi web dengan PHP, sehingga hasilnya lebih rapih, aman,dan modern.
        </p>
    </div>

    <div style="text-align:center; margin-top:20px;">
        <button onclick="showLaravelMessage()" 
                style="background:#ff80bf; border:none; padding:10px 20px; 
                       border-radius:10px; color:white; font-weight:bold; cursor:pointer; margin-right:10px;">
            Klik Aku 💖
        </button>
        <button onclick="toggleLaravelColor()" 
                style="background:#cc0066; border:none; padding:10px 20px; 
                       border-radius:10px; color:white; font-weight:bold; cursor:pointer;">
            Ganti Warna 🎨
        </button>
    </div>

    <script>
        function showLaravelMessage() {
            alert("Hai! 🚀 Kamu lagi di halaman Laravel.");
        }

        function toggleLaravelColor() {
            let card = document.getElementById("laravelCard");
            if (card.style.background === "rgb(255, 230, 242)") {
                card.style.background = "#ffb3d9"; 
            } else {
                card.style.background = "#ffe6f2"; 
            }
        }
    </script>
@endsection
