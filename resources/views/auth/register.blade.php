<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Login - synergyflow</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap');

        :root {
            --color-purple-primary: #8a2be2;
            --color-purple-dark: #6a0dad;
            --color-dark-bg: #030018;
            --color-input-bg: #1a1a2e;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--color-dark-bg);
            color: #fff;
        }

        .login-glow {
            box-shadow: 0 0 100px rgba(138, 43, 226, 0.4); 
            border: 2px solid rgba(138, 43, 226, 0.7);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .login-glow:hover {
            transform: scale(1.01);
            box-shadow: 0 0 120px rgba(138, 43, 226, 0.6);
        }

        .input-group-tailwind input {
            padding-left: 3rem !important;
        }
        .input-group-tailwind .icon-left {
            left: 1rem;
        }

        .welcome-section::before {
            content: '';
            position: absolute;
            top: -10%;
            left: -10px;
            bottom: -10%;
            width: 20px;
            background: rgba(0, 0, 0, 0.3);
            transform: skewX(-10deg);
            z-index: 10;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 relative">

    <!--  Background -->
 <img src="{{ asset('login-bg.jpg') }}" 
     alt="Background" 
     class="absolute top-0 left-0 w-full h-full object-cover -z-20 opacity-70">

    <div class="absolute top-0 left-0 w-full h-full bg-black/50 -z-10"></div>

    <div class="login-container login-glow md:flex w-full max-w-5xl rounded-2xl shadow-2xl overflow-hidden bg-black/80 border-purple-800/50 relative z-10">

        <!-- Left: Login Form -->
        <div class="login-card w-full md:w-1/2 p-8 lg:p-14 flex flex-col justify-center bg-black/70">

            <h2 class="text-4xl font-extrabold mb-2 text-white">Employee Login</h2>
            <p class="text-gray-400 mb-8 text-lg">Enter your credentials to continue</p>

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <!-- Email -->
                <div class="input-group-tailwind relative">
                    <i class="fas fa-envelope absolute top-1/2 -translate-y-1/2 text-purple-400 icon-left text-lg"></i>
                    <input type="email" id="email" name="email" placeholder="your.email@syergyflow.com" required
                           class="w-full py-3 px-4 text-white placeholder-gray-500 bg-[--color-input-bg] rounded-lg border border-transparent focus:outline-none focus:ring-2 focus:ring-purple-600 transition duration-200">
                </div>

                <!-- Password -->
                <div class="input-group-tailwind relative">
                    <i class="fas fa-lock absolute top-1/2 -translate-y-1/2 text-purple-400 icon-left text-lg"></i>
                    <input type="password" id="password" name="password" placeholder="••••••••" required
                           class="w-full py-3 px-4 text-white placeholder-gray-500 bg-[--color-input-bg] rounded-lg border border-transparent focus:outline-none focus:ring-2 focus:ring-purple-600 transition duration-200">
                    <i id="togglePasswordIcon" 
                       class="fas fa-eye absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 hover:text-purple-400 cursor-pointer transition duration-200" 
                       onclick="togglePassword()"></i>
                </div>

                <!-- Form Options -->
                <div class="flex justify-between items-center text-sm">
                    <label class="flex items-center text-gray-400 hover:text-white transition duration-200 cursor-pointer">
                        <input type="checkbox" name="remember" class="h-4 w-4 text-purple-600 bg-gray-700 border-gray-600 rounded mr-2 focus:ring-purple-500 appearance-none checked:bg-purple-600 checked:border-transparent"> 
                        Remember me
                    </label>
                    <a href="#" class="text-purple-400 hover:text-purple-300 font-medium transition duration-200 underline-offset-4 hover:underline">Forgot password?</a>
                </div>

                <!-- Sign In -->
                <button type="submit" 
                        class="login-btn w-full py-4 mt-8 text-xl font-extrabold text-white rounded-xl 
                               bg-gradient-to-r from-purple-600 to-indigo-700 
                               hover:from-purple-700 hover:to-indigo-800 
                               flex items-center justify-center space-x-3 
                               shadow-xl shadow-purple-900/70 transform transition duration-300 hover:scale-[1.02] active:scale-95">
                    <i class="fas fa-sign-in-alt"></i> <span>Sign In</span>
                </button>

                <!-- HR Contact -->
                <div class="pt-6 text-center text-gray-400 text-sm">
                    New employee? 
                    <a href="mailto:itsalifiaz@gmail.com" class="text-purple-400 hover:text-purple-300 font-medium transition duration-200 underline-offset-4 hover:underline">Contact HR</a>
                </div>
            </form>
        </div>

        <!-- Right: Welcome Section -->
        <div class="welcome-section w-full md:w-1/2 relative bg-gradient-to-br from-purple-800 to-indigo-900 text-white text-center p-8 lg:p-14 flex-col justify-center items-center hidden md:flex"> 
                 <img src="{{ asset('ocentr.png') }}" alt="Antigravity Logo"
                     class="h-8 md:h-20 w-auto">
            <h1 class="text-4xl font-extrabold mb-4 uppercase tracking-wider drop-shadow-lg text-shadow-lg">WELCOME BACK!</h1>
            <p class="text-xl text-purple-200 max-w-xs">Your portal to future productivity awaits. Sign in now to continue your work.</p>
        </div>
        
    </div>

    <script>
        function togglePassword() {
            const passwordField = document.getElementById('password');
            const toggleIcon = document.getElementById('togglePasswordIcon');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>
