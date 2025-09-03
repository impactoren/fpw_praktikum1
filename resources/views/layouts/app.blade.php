<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #ffe6f2;
            text-align: center;
            margin: 0;
            padding: 0;
        }
        header {
            background: #ff80bf;
            padding: 15px;
        }
        header a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
            font-weight: bold;
        }
        header a:hover {
            text-decoration: underline;
        }
        h1 {
            margin-top: 40px;
            color: #cc0066;
        }
        img {
            max-width: 250px;
            margin-top: 20px;
            border-radius: 10px;
        }
        button {
            margin-top: 20px;
            padding: 10px 20px;
            background: #ff4da6;
            border: none;
            border-radius: 10px;
            color: white;
            cursor: pointer;
        }
        button:hover {
            background: #e60073;
        }
        footer {
            margin-top: 50px;
            padding: 15px;
            background: #ffb3d9;
            color: #660033;
        }
    </style>
</head>
<body>
    <header>
        <a href="/">Home</a> | 
        <a href="/laravel">Laravel</a>
    </header>

    <div class="content">
        @yield('content')
    </div>

    <footer>
        <p>Praktikum 1 Framework Web 💖 | Engy</p>
    </footer>

    @yield('script')
</body>
</html>
