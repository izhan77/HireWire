<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HireWire</title>
    <meta name="description"
        content="Modern skill-based hiring platform with job-specific tests and instant evaluation results for data-driven talent acquisition.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="shortcut icon" href="favicon.svg" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
</head>

<body class="font-sans antialiased">

    {{-- Back Icon --}}
    <a href="{{ route('home') }}" class="absolute left-6 top-6 cursor-pointer">
        <x-icons.back />
    </a>

    {{ $slot }}
</body>

</html>
