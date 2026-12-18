
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Task Manager' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="m-0 bg-gray-100 text-gray-900">

    <div class="min-h-screen flex flex-col md:flex-row">

        <x-navigation />

        <div class="flex-1 min-w-0">

            <header class="bg-white border-b border-gray-200 px-6 py-4">
                <h1 class="text-xl font-semibold">
                    Task Management System
                </h1>
            </header>

            <main class="p-4 md:p-6">
                {{ $slot }}
            </main>

        </div>
    </div>

    @stack("scripts")
</body>

</html>
