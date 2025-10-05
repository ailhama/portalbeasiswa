<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Beasiswa Kampus</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 font-sans">
    {{-- Navbar --}}
    <nav class="bg-slate-900 text-white px-6 py-4 shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            {{-- Logo --}}
            <div class="flex items-center space-x-2">
                <div class="bg-blue-600 p-2 rounded-md">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 14l6.16-3.422A12.083 12.083 0 0118 20.944M12 14L5.84 10.578A12.083 12.083 0 006 20.944" />
                    </svg>
                </div>
                <h1 class="text-lg font-bold">Beasiswa Kampus</h1>
            </div>

        </div>
    </nav>

    {{-- Konten Halaman --}}
    <main>
        @yield('content')
    </main>
</body>

</html>
