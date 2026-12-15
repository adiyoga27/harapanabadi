<!doctype html>
<html lang="{{ config('app.locale') }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'POS') }}</title>
    <style>
        * { box-sizing: border-box; }
        html, body { height: 100%; margin: 0; }
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #243949;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%239C92AC' fill-opacity='0.12'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            color: #fff;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
        .box { text-align: center; padding: 24px; }
        .name {
            margin: 0 0 32px;
            font-size: 48px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        .btn {
            display: inline-block;
            padding: 14px 48px;
            border-radius: 8px;
            background: #fff;
            color: #243949;
            font-size: 18px;
            font-weight: 600;
            text-decoration: none;
            transition: background .15s;
        }
        .btn:hover, .btn:focus { background: #ccc; }
        @media (max-width: 600px) {
            .name { font-size: 32px; }
        }
    </style>
</head>
<body>
    <div class="box">
        <h1 class="name">{{ config('app.name', 'POS') }}</h1>
        @auth
            <a href="{{ url('/home') }}" class="btn">Masuk</a>
        @else
            <a href="{{ route('login') }}" class="btn">Masuk</a>
        @endauth
    </div>
</body>
</html>
