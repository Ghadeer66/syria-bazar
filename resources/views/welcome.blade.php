<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="locale" content="{{ app()->getLocale() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <title>Bazar - Online Store</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased font-sans">
    <div id="app"></div>
    <script>
        window.translations = @json(trans('app'));
    </script>
</body>

</html>