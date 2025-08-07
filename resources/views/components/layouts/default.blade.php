<!DOCTYPE html>
<html lang="ar" dir="rtl" data-theme="ghibli">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/js/app.js', 'resources/css/app.css'])
    <title>Quicker</title>
    @livewireStyles
</head>

<body class="mx-auto px-4 min-h-screen flex flex-col">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">

    {{ $slot }}
    @livewireScripts
</body>

</html>