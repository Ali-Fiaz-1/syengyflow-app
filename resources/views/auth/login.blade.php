@extends('layouts.app')

@section('content')
<div class="employee-portal">
    <!-- Dark/Light Mode Toggle -->
    <button class="theme-toggle" onclick="toggleTheme()">
        <i class="fas fa-moon"></i>
        <i class="fas fa-sun"></i>
    </button>

    <!-- Animated Gradient Background -->
    <div class="bg-gradient"></div>

    <!-- Main Content -->
    <div class="portal-container">
        <!-- Left Side - Company Info -->
        <div class="company-info">
        <div class="company-logo ">
               <div class="flex"> <img src="ocentr.png" alt="Ocentra Group Logo"></div>
            <div class="current-time">
                <div class="time" id="current-time">00:00:00</div>
                <div class="date" id="current-date">January 1, 2023</div>
            </div>
            </div>

            <!-- Current Time Display -->
         


           
            <!-- Company Policy Notice -->
            <div class="policy-notice">
                
            <h1>Ocentra Group Of Companies</h1>
                <div class="notice-header">
                    <i class="fas fa-exclamation-circle"></i>
                    <h3>Access Policy</h3>
                </div>
                <div class="notice-content">
                    <p>This portal is <strong>exclusively</strong> for Ocentra Group of Companies employees.</p>
                    <p>Only authorized personnel with HR-approved credentials may access this system.</p>
                    <p>Unauthorized access attempts will be logged and may result in legal action.</p>
                </div>
            </div>

           
        </div>

        <!-- Right Side - Login Form (Glass Card) -->
        <div class="login-card">
            <h2>Employee Login</h2>
            <p class="login-sub">Enter your credentials to continue</p>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Field -->
                <div class="input-group">
                    <i class="fas fa-envelope"></i>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        placeholder="your.email@ocentra.com" 
                        required 
                        autofocus 
                        class="@error('email') is-invalid @enderror"
                        value="{{ old('email') }}"
                    >
                </div>
                @error('email')
                    <div class="error-message">{{ $message }}</div>
                @enderror

                <!-- Password Field (Toggle Visibility) -->
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="••••••••" 
                        required 
                        class="@error('password') is-invalid @enderror"
                    >
                    <i class="fas fa-eye toggle-pwd" onclick="togglePassword()"></i>
                </div>
                @error('password')
                    <div class="error-message">{{ $message }}</div>
                @enderror

                <!-- Remember Me & Forgot Password -->
                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <span>Remember me</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot-pwd">Forgot password?</a>
                    @endif
                </div>

                <!-- Login Button -->
                <button type="submit" class="login-btn">
                    <i class="fas fa-sign-in-alt"></i> Sign In
                </button>

                <!-- HR Contact (for new employees) -->
                <div class="hr-contact">
                    <p>New employee? <a href="mailto:hr@ocentra.com">Contact HR</a> for access</p>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JavaScript for Interactive Elements -->
<script>
    // Toggle Password Visibility
    function togglePassword() {
        const pwdInput = document.getElementById('password');
        const eyeIcon = document.querySelector('.toggle-pwd');
        
        if (pwdInput.type === 'password') {
            pwdInput.type = 'text';
            eyeIcon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            pwdInput.type = 'password';
            eyeIcon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }

    // Dark/Light Mode Toggle
    function toggleTheme() {
        document.body.classList.toggle('dark-mode');
        localStorage.setItem('theme', document.body.classList.contains('dark-mode') ? 'dark' : 'light');
    }

    // Check for saved theme preference
    if (localStorage.getItem('theme') === 'dark') {
        document.body.classList.add('dark-mode');
    }

    // Update current time and date
    function updateDateTime() {
        const now = new Date();
        
        // Format time
        const time = now.toLocaleTimeString('en-US', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: true
        });
        
        // Format date
        const date = now.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
        
        // Format day
        const day = now.toLocaleDateString('en-US', {
            weekday: 'long'
        });
        
        document.getElementById('current-time').textContent = time;
        document.getElementById('current-date').textContent = date;
    }

    // Update time immediately and then every second
    updateDateTime();
    setInterval(updateDateTime, 1000);
</script>

<!-- CSS Styling -->
<style>
:root {
    --primary: #4361ee;
    --primary-dark: #3a56d4;
    --text: #2b2d42;
    --text-light: #8d99ae;
    --bg: #f8f9fa;
    --card-bg: rgba(255, 255, 255, 0.9);
    --border: #e9ecef;
    --error: #ef233c;
}

.dark-mode {
    --primary: #4cc9f0;
    --primary-dark: #4895ef;
    --text: #f8f9fa;
    --text-light: #adb5bd;
    --bg: #121212;
    --card-bg: rgba(30, 30, 30, 0.9);
    --border: #333;
}

/* Base Styles */
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: var(--bg);
    color: var(--text);
    transition: background 0.3s ease;
}

.employee-portal {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

/* Animated Gradient Background */
.bg-gradient {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(-45deg, #4361ee, #3a0ca3, #7209b7, #f72585);
    background-size: 400% 400%;
    animation: gradient 15s ease infinite;
    opacity: 0.1;
    z-index: -1;
}

@keyframes gradient {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* Theme Toggle Button */
.theme-toggle {
    position: fixed;
    top: 20px;
    right: 20px;
    background: var(--card-bg);
    border: none;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    z-index: 100;
    transition: all 0.3s ease;
}

.theme-toggle i {
    position: absolute;
    transition: opacity 0.3s ease;
}

.theme-toggle .fa-sun {
    opacity: 0;
}

.dark-mode .theme-toggle .fa-moon {
    opacity: 0;
}

.dark-mode .theme-toggle .fa-sun {
    opacity: 1;
}

/* Main Container */
.portal-container {
    display: flex;
    max-width: 1200px;
    width: 90%;
    background: var(--card-bg);
    border-radius: 16px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
}

/* Company Info Section */
.company-info {
    flex: 1;
    padding: 3rem;
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    display: flex;
    flex-direction: column;
}
.company-logo{
    display:flex;
    justify-content:space-between;
}
.company-logo img {
    max-width: 80px;
    margin-bottom: 2rem;
    background-color:white;
}

/* Current Time Styles */


.current-time .time {
    font-size: 20px;
    font-weight: 600;
    letter-spacing: 1px;
}

.current-time .date {
    font-size: 16PX;
    opacity: 0.9;
}

.current-time .day {
    font-size: 1.1rem;
    opacity: 0.8;
    font-weight: 500;
}

.company-info h1 {
    font-size: 2.5rem;
    margin: 1rem 0 0.5rem;
    text-align: center;
}

.subtitle {
    opacity: 0.9;
    margin-bottom: 2rem;
    text-align: center;
}

.features {
    margin: 2rem 0;
}

.feature {
    display: flex;
    align-items: center;
    margin-bottom: 1rem;
    padding: 0.8rem;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.feature:hover {
    background: rgba(255, 255, 255, 0.1);
}

.feature i {
    margin-right: 1rem;
    font-size: 1.2rem;
}

/* Policy Notice Styles */
.policy-notice {
    margin: 2rem 0;
    background: rgba(255, 255, 255, 0.1);
    border-left: 4px solid rgba(255, 255, 255, 0.3);
    padding: 1.2rem;
    border-radius: 0 8px 8px 0;
}

.notice-header {
    display: flex;
    align-items: center;
    margin-bottom: 0.8rem;
}

.notice-header i {
    font-size: 1.5rem;
    margin-right: 0.8rem;
    color: #ffcc00;
}

.notice-header h3 {
    margin: 0;
    font-size: 1.2rem;
}

.notice-content p {
    margin: 0.5rem 0;
    font-size: 0.95rem;
    line-height: 1.5;
}

.notice-content p strong {
    font-weight: 600;
}

.announcement {
    margin-top: auto;
    background: rgba(255, 255, 255, 0.1);
    padding: 1rem;
    border-radius: 8px;
    display: flex;
    align-items: center;
}

.announcement i {
    margin-right: 0.8rem;
    font-size: 1.2rem;
}

.announcement p {
    margin: 0;
    font-size: 0.9rem;
}

/* Login Card */
.login-card {
    flex: 1;
    padding: 3rem;
    max-width: 500px;
}

.login-card h2 {
    font-size: 2rem;
    margin-bottom: 0.5rem;
}

.login-sub {
    color: var(--text-light);
    margin-bottom: 2rem;
}

.input-group {
    position: relative;
    margin-bottom: 1.5rem;
}

.input-group i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-light);
}

.input-group input {
    width: 100%;
    padding: 12px 15px 12px 45px;
    border: 1px solid var(--border);
    border-radius: 8px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: transparent;
    color: var(--text);
}

.input-group input:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
    outline: none;
}

.toggle-pwd {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    color: var(--text-light);
}

.form-options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 1.5rem 0;
}

.remember-me {
    display: flex;
    align-items: center;
    cursor: pointer;
}

.remember-me input {
    margin-right: 8px;
}

.forgot-pwd {
    color: var(--primary);
    text-decoration: none;
    font-size: 0.9rem;
}

.forgot-pwd:hover {
    text-decoration: underline;
}

.login-btn {
    width: 100%;
    padding: 12px;
    background: var(--primary);
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.login-btn i {
    margin-right: 8px;
}

.login-btn:hover {
    background: var(--primary-dark);
    transform: translateY(-2px);
}

.hr-contact {
    margin-top: 1.5rem;
    text-align: center;
    font-size: 0.9rem;
    color: var(--text-light);
}

.hr-contact a {
    color: var(--primary);
    text-decoration: none;
}

.hr-contact a:hover {
    text-decoration: underline;
}

.error-message {
    color: var(--error);
    font-size: 0.9rem;
    margin-top: -1rem;
    margin-bottom: 1rem;
}

/* Responsive Design */
@media (max-width: 992px) {
    .portal-container {
        flex-direction: column;
    }
    
    .company-info, .login-card {
        padding: 2rem;
    }
}

@media (max-width: 576px) {
    .portal-container {
        width: 95%;
    }
    
    .form-options {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .forgot-pwd {
        margin-top: 0.5rem;
    }
    
    .current-time .time {
        font-size: 2rem;
    }
}
</style>
@endsection