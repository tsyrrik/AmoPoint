<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>AmoPoint test task</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-100 text-gray-900 antialiased">
        <main class="mx-auto max-w-4xl px-6 py-12">
            <section class="bg-white p-8 shadow sm:rounded-lg">
                <h1 class="text-2xl font-semibold">AmoPoint test task</h1>

                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <a class="rounded border border-gray-200 p-4 hover:border-gray-400" href="/api/weather-reports">
                        <span class="block text-sm text-gray-500">Part 1</span>
                        <span class="mt-1 block font-medium">Weather API</span>
                    </a>

                    <a class="rounded border border-gray-200 p-4 hover:border-gray-400" href="{{ route('admin.stats') }}">
                        <span class="block text-sm text-gray-500">Admin</span>
                        <span class="mt-1 block font-medium">Visit statistics</span>
                    </a>
                </div>

                <p class="mt-6 text-sm text-gray-600">
                    Admin login: <span class="font-mono">admin@example.com</span> /
                    <span class="font-mono">password</span>
                </p>
            </section>
        </main>
        <script src="/tracker.js"></script>
    </body>
</html>
