<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-black text-white">
    <x-layout.nav />
    <main class="mx-auto max-w-7xl px-6 py-10">
        {{ $slot }}
    </main>
</body>

</html>
