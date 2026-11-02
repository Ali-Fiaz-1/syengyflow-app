<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Biometric Onboarding (Face Registration) - SynergyFlow</title>
    
    <!-- Google Fonts & Tailwind CSS -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .glow-button {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 0 15px rgba(59, 130, 246, 0.4);
        }
        .glow-button:hover {
            box-shadow: 0 0 25px rgba(59, 130, 246, 0.7);
        }
        .pulse-scanner {
            position: relative;
        }
        .pulse-scanner::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent, #3b82f6, transparent);
            animation: scanLine 2.5s linear infinite;
        }
        @keyframes scanLine {
            0% { top: 0%; }
            50% { top: 100%; }
            100% { top: 0%; }
        }
    </style>
</head>
<body class="min-h-screen text-slate-100 flex flex-col items-center justify-between p-4 md:p-8">

    <!-- Header -->
    <header class="w-full max-w-5xl flex items-center justify-between mb-6">
        <div class="flex items-center gap-3">
            <div class="bg-blue-600 p-2 rounded-xl text-white shadow-lg shadow-blue-500/30">
                <i class="fa-solid fa-user-gear text-2xl"></i>
            </div>
            <div>
                <h1 class="text-xl font-bold tracking-tight text-white">SynergyFlow</h1>
                <p class="text-xs text-slate-400">Employee Biometric Registration</p>
            </div>
        </div>
        <a href="/home" class="px-4 py-2 rounded-lg text-sm bg-slate-800 hover:bg-slate-700 text-slate-300 transition-all border border-slate-700">
            <i class="fa-solid fa-arrow-left mr-2"></i>Dashboard
        </a>
    </header>

    <!-- Main Container -->
    <main class="w-full max-w-5xl grid grid-cols-1 lg:grid-cols-12 gap-8 my-auto">
        
        <!-- Webcam Stream Panel -->
        <div class="lg:col-span-8 flex flex-col items-center">
            <div class="w-full glass-card rounded-2xl p-4 flex flex-col items-center relative overflow-hidden">
                <!-- Camera Feed Container -->
                <div class="relative w-full aspect-video rounded-xl overflow-hidden bg-slate-950 pulse-scanner border border-slate-800" id="videoWrapper">
                    <video id="webcam" autoplay playsinline class="w-full h-full object-cover scale-x-[-1]"></video>
                    
                    <!-- Overlay Grid Graphic -->
                    <div class="absolute inset-0 bg-[linear-gradient(rgba(18,24,38,0.1)_1px,transparent_1px),linear-gradient(90deg,rgba(18,24,38,0.1)_1px,transparent_1px)] bg-[size:20px_20px] pointer-events-none"></div>
                    
                    <!-- Face Bracket Corner Guides -->
                    <div class="absolute top-6 left-6 w-8 h-8 border-t-4 border-l-4 border-blue-500 rounded-tl-md"></div>
                    <div class="absolute top-6 right-6 w-8 h-8 border-t-4 border-r-4 border-blue-500 rounded-tr-md"></div>
                    <div class="absolute bottom-6 left-6 w-8 h-8 border-b-4 border-l-4 border-blue-500 rounded-bl-md"></div>
                    <div class="absolute bottom-6 right-6 w-8 h-8 border-b-4 border-r-4 border-blue-500 rounded-br-md"></div>

                    <!-- HUD Instructions -->
                    <div class="absolute top-4 left-1/2 -translate-x-1/2 bg-slate-900/80 backdrop-blur-md px-4 py-1.5 rounded-full text-xs font-medium border border-blue-500/20 text-blue-400 flex items-center gap-2 shadow-lg">
                        <span class="w-2 h-2 rounded-full bg-blue-500 animate-ping"></span>
                        ALIGN FACE • ENSURE GOOD LIGHTING
                    </div>
                </div>

                <!-- Hidden Canvas -->
                <canvas id="captureCanvas" width="640" height="480" class="hidden"></canvas>
            </div>
        </div>

        <!-- Registration Control Center -->
        <div class="lg:col-span-4 flex flex-col gap-6">
            
            <!-- User Info Panel -->
            <div class="glass-card rounded-2xl p-6 flex flex-col gap-4">
                <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-400">Authenticated User</h3>
                
                <div class="flex items-center gap-4 bg-slate-900/40 p-4 rounded-xl border border-slate-700/50">
                    <div class="w-12 h-12 rounded-full bg-blue-600/20 border border-blue-500/30 flex items-center justify-center text-blue-400 text-xl font-bold">
                        {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                    </div>
                    <div>
                        <h4 class="font-bold text-sm text-white">{{ Auth::user()->name ?? 'Unknown User' }}</h4>
                        <p class="text-xs text-slate-400">{{ Auth::user()->email ?? '' }}</p>
                    </div>
                </div>
            </div>

            <!-- Master Action Panel -->
            <div class="glass-card rounded-2xl p-6 flex flex-col gap-5">
                <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-400">Biometric Registration</h3>
                
                <!-- Action Button -->
                <button id="registerBtn" class="glow-button w-full bg-blue-600 hover:bg-blue-500 text-white font-semibold py-4 px-6 rounded-xl flex items-center justify-center gap-3 text-base shadow-lg shadow-blue-500/20 active:scale-[0.98] transition-all">
                    <i class="fa-solid fa-camera text-lg"></i>
                    Capture & Register Face Matrix Profile
                </button>

                <!-- Status Banner Box -->
                <div id="statusBanner" class="p-4 rounded-xl bg-slate-800/40 border border-slate-700 text-sm text-slate-300 flex items-start gap-3 transition-all duration-300">
                    <i class="fa-solid fa-circle-info text-blue-400 text-lg mt-0.5" id="statusIcon"></i>
                    <div id="statusText">
                        Position your face clearly within the guidelines and click the button to register your face matrix vector embedding into our database.
                    </div>
                </div>
            </div>
            
            <!-- Quick Link to Terminal -->
            <div class="glass-card rounded-2xl p-4 text-center">
                <p class="text-xs text-slate-400 mb-2">Back to attendance clock terminal?</p>
                <a href="/attendance/biometric" class="text-xs text-blue-400 hover:text-blue-300 font-semibold underline flex items-center justify-center gap-1">
                    <i class="fa-solid fa-face-smile"></i> Biometric Attendance Terminal
                </a>
            </div>

        </div>

    </main>

    <!-- Footer -->
    <footer class="w-full text-center text-xs text-slate-500 mt-6">
        &copy; 2026 SynergyFlow Systems Inc. All rights reserved. Secured Biometric Enrollment.
    </footer>

    <!-- Camera & Onboarding Javascript -->
    <script>
        const video = document.getElementById('webcam');
        const canvas = document.getElementById('captureCanvas');
        const registerBtn = document.getElementById('registerBtn');
        const statusBanner = document.getElementById('statusBanner');
        const statusText = document.getElementById('statusText');
        const statusIcon = document.getElementById('statusIcon');
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Start Camera stream
        async function startCamera() {
            try {
                const stream = await navigator.mediaDevices.getUserMedia({
                    video: { width: 640, height: 480, facingMode: "user" },
                    audio: false
                });
                video.srcObject = stream;
                updateStatus('info', 'Webcam stream loaded successfully. Ready to snap onboarding frame.');
            } catch (err) {
                console.error("Camera error: ", err);
                updateStatus('error', 'Unable to access your camera hardware. Please verify permissions.');
            }
        }

        // Helper to update Status Dashboard Banner
        function updateStatus(type, message) {
            statusBanner.className = "p-4 rounded-xl text-sm flex items-start gap-3 transition-all duration-300 border ";
            
            if (type === 'info') {
                statusBanner.classList.add('bg-slate-800/40', 'border-slate-700', 'text-slate-300');
                statusIcon.className = "fa-solid fa-circle-info text-blue-400 text-lg mt-0.5";
            } else if (type === 'success') {
                statusBanner.classList.add('bg-emerald-950/40', 'border-emerald-800/60', 'text-emerald-300');
                statusIcon.className = "fa-solid fa-circle-check text-emerald-400 text-lg mt-0.5";
            } else if (type === 'error') {
                statusBanner.classList.add('bg-rose-950/40', 'border-rose-800/60', 'text-rose-300');
                statusIcon.className = "fa-solid fa-triangle-exclamation text-rose-400 text-lg mt-0.5";
            } else if (type === 'loading') {
                statusBanner.classList.add('bg-blue-950/40', 'border-blue-800/60', 'text-blue-300');
                statusIcon.className = "fa-solid fa-circle-notch animate-spin text-blue-400 text-lg mt-0.5";
            }
            statusText.innerText = message;
        }

        // Click handler to register face
        registerBtn.addEventListener('click', async () => {
            const context = canvas.getContext('2d');
            
            // Draw mirrored image onto canvas matching video feed
            context.translate(canvas.width, 0);
            context.scale(-1, 1);
            context.drawImage(video, 0, 0, canvas.width, canvas.height);
            context.setTransform(1, 0, 0, 1, 0, 0); // reset transform

            const base64Data = canvas.toDataURL('image/jpeg');

            updateStatus('loading', 'Processing facial vector embedding generation via Python API...');
            registerBtn.disabled = true;

            try {
                const response = await fetch('/api/biometric-registration/save', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        image: base64Data
                    })
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    updateStatus('success', `Success! ${data.message} You are now enrolled for daily biometric face recognition attendance.`);
                } else {
                    updateStatus('error', data.error || 'Face registration failed. Please ensure face is clearly visible.');
                }
            } catch (err) {
                console.error("Registration error:", err);
                updateStatus('error', 'Connection to registration servers lost. Please check if Python microservice is running.');
            } finally {
                registerBtn.disabled = false;
            }
        });

        // Load camera instantly
        window.addEventListener('DOMContentLoaded', startCamera);
    </script>
</body>
</html>
