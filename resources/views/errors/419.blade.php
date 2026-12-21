<!DOCTYPE html>
<html lang="en" class="bg-white text-[#1F1F1F]">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>419 — Session Expired</title>
        @vite(['resources/css/app.css'])
    </head>
    <body class="font-bn min-h-screen flex items-center justify-center bg-white px-4 text-center">
        <div class="max-w-md">
            <p class="text-sm font-medium text-[#0B57D0]">419</p>
            <h1 class="mt-2 text-2xl font-medium text-[#1F1F1F]">Session expired</h1>
            <p class="mt-2 text-sm text-[#5F6368]">Please refresh the page and try again.</p>
            <a href="{{ route('home') }}" class="mt-6 inline-flex rounded-full bg-[#0B57D0] px-6 py-2.5 text-sm font-medium text-white hover:bg-[#0842A0]">Return home</a>
        </div>
    </body>
</html>
