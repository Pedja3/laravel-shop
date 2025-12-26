<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >
    <title>{{ $title ?? 'Shop' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="min-h-screen bg-gray-100">
    <nav class="mb-6 bg-white p-4 shadow">
        <a
            href="{{ route('dashboard') }}"
            class="mr-4"
        >Dashboard</a>
        <a
            href="{{ route('products.index') }}"
            class="mr-4"
        >Products</a>
        <a href="{{ route('cart.index') }}">Cart</a>
    </nav>

    <main class="container mx-auto p-4">
        {{ $slot }}
    </main>

    @livewireScripts
</body>

</html>
