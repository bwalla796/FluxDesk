<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>FluxDesk</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-gray-50">
    <div class="max-w-6xl mx-auto p-6">
        <header class="mb-6 flex items-center justify-between">
            <h1 class="text-2xl font-semibold">FluxDesk</h1>
            <div class="text-sm text-gray-600">Logged in as {{ auth()->user()->email }}</div>
        </header>

        <main>
            {{ $slot }}
        </main>
    </div>

    @livewireScripts
    <script>
        // Simple toast hook; feel free to replace with Flux UI toast if desired.
        window.addEventListener('toast', (e) => {
            const { type, message } = e.detail;
            console.log(`[${type}] ${message}`);
        });
    </script>
</body>
</html>
