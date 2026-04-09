<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SimSMK') }}</title>

        <!-- Fonts: Inter for the clean e-Rapor feel -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- Tailwind CSS via CDN -->
        <script src="https://cdn.tailwindcss.com"></script>
        
        <script>
            tailwind.config = {
                darkMode: 'class',
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['Inter', 'sans-serif'],
                        },
                        colors: {
                            primary: {
                                50: '#f5f3ff',
                                100: '#ede9fe',
                                200: '#ddd6fe',
                                300: '#c4b5fd',
                                400: '#a78bfa',
                                500: '#8b5cf6',
                                600: '#7c3aed',
                                700: '#6d28d9',
                                800: '#5b21b6',
                                900: '#4c1d95',
                                950: '#2e1065',
                            },
                        }
                    }
                }
            }
        </script>

        <style>
            body {
                background-color: #fcfcfc;
            }
            .illustration-bg {
                background-color: #ffffff;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .login-container {
                display: flex;
                min-height: 100vh;
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased overflow-x-hidden">
        <div class="login-container">
            <div class="hidden lg:flex lg:w-3/5 relative overflow-hidden">
                <!-- Background Image -->
                <img src="{{ asset('cbt_student_bg.png') }}" 
                    alt="CBT Student Illustration" 
                    class="absolute inset-0 w-full h-full object-cover shadow-2xl">
                
                <!-- Overlay Gradient for Premium Feel -->
                <div class="absolute inset-0 bg-gradient-to-br from-primary-600/60 to-indigo-900/60 backdrop-blur-[1px]"></div>

                <!-- Branding in Illustration Area -->
                <div class="absolute bottom-12 left-12 text-white z-20">
                    <div class="bg-white/10 backdrop-blur-md p-6 rounded-3xl border border-white/20 max-w-sm shadow-xl">
                        <h2 class="text-2xl font-black mb-2">Platform CBT & Ujian Online</h2>
                        <p class="text-sm opacity-90 leading-relaxed font-medium">Sistem ujian terkomputerisasi yang modern, efisien, dan ramah pengguna untuk siswa dan guru pembimbing.</p>
                    </div>
                </div>
            </div>

            <!-- Right Side: Login Form -->
            <div class="w-full lg:w-2/5 flex flex-col justify-center items-center px-8 lg:px-16 bg-white shadow-[-20px_0_50px_rgba(0,0,0,0.02)] z-10">
                <div class="w-full max-w-md">
                    {{ $slot }}
                </div>
            </div>
        </div>
        <!-- Alpine.js -->
        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    </body>
</html>


