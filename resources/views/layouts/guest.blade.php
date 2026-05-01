<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased bg-slate-100">
        <div class="min-h-screen grid lg:grid-cols-[1.1fr_0.9fr]">
            <section class="hidden lg:flex flex-col justify-between bg-sky-950 text-white p-10 xl:p-14">
                <div class="space-y-6">
                    <a href="/" class="inline-flex items-center gap-3">
                        <x-application-logo class="w-12 h-12 fill-current text-cyan-300" />
                        <div>
                            <p class="text-xs uppercase tracking-[0.3em] text-cyan-200">Travel Agency</p>
                            <h1 class="text-2xl font-semibold">Operations Portal</h1>
                        </div>
                    </a>

                    <div class="max-w-xl space-y-4 pt-8">
                        <p class="text-sm uppercase tracking-[0.28em] text-cyan-200">Welcome back</p>
                        <h2 class="text-4xl xl:text-5xl font-semibold leading-tight">Coordinate bookings, payments, and customer trips in one place.</h2>
                        <p class="text-base text-sky-100/90 max-w-lg">
                            Sign in to manage reservations, issue vouchers, and keep every traveler moving smoothly.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-4 max-w-2xl">
                    <div class="rounded-lg border border-white/10 bg-white/5 p-4">
                        <p class="text-sm text-cyan-100">Admin</p>
                        <p class="mt-2 text-sm text-sky-100/80">Manage agents, users, packages, and reports.</p>
                    </div>
                    <div class="rounded-lg border border-white/10 bg-white/5 p-4">
                        <p class="text-sm text-cyan-100">Agent</p>
                        <p class="mt-2 text-sm text-sky-100/80">Track bookings, payments, itineraries, and vouchers.</p>
                    </div>
                    <div class="rounded-lg border border-white/10 bg-white/5 p-4">
                        <p class="text-sm text-cyan-100">Customer</p>
                        <p class="mt-2 text-sm text-sky-100/80">Review reservations and travel details quickly.</p>
                    </div>
                </div>
            </section>

            <section class="flex items-center justify-center px-4 py-10 sm:px-6 lg:px-10">
                <div class="w-full max-w-md">
                    {{ $slot }}
                </div>
            </section>
        </div>
    </body>
</html>
