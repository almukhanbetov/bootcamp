<!-- resources/views/live-calls/index.blade.php -->
<!doctype html>
<html lang="en" class="h-full">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://meet.jit.si/external_api.js"></script>
    <title>Live Calls</title>
    <!-- Tailwind should already be compiled by Vite in your layout. This is standalone HTML. -->
</head>

<body class="h-full bg-zinc-950 text-zinc-100 min-h-screen flex flex-col">
    <!-- Top Header -->
    @include('includes.header')
    <div class="mx-auto max-w-7xl px-4 py-6 flex-1">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            <!-- Sidebar -->
            @include('includes.aside')
            <!-- Main Content -->
            <main class="lg:col-span-9 space-y-6">
                <!-- Top quick actions -->
                @yield('content')
                <!-- Note / footer -->

            </main>
        </div>

    </div>
    @include('includes.footer')


    <script src="https://meet.jit.si/external_api.js"></script>
</body>

</html>
