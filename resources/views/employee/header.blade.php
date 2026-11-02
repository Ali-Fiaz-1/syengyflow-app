<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>synergyflow - Employee Portal Header</title>

    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@2.8.2" defer></script>

    <style>
        /* Custom CSS Variables for easier theming */
        :root {
            --header-bg-light: #ffffff;
            --header-bg-dark: #1f2937; /* Gray 800 */
            --text-color-light: #1f2937; /* Gray 800 */
            --text-color-dark: #e5e7eb; /* Gray 200 */
            --icon-color-light: #6b7280; /* Gray 500 */
            --icon-color-dark: #9ca3af; /* Gray 400 */
            --accent-blue: #3b82f6; /* Blue 500 */
            --notification-bg: #ef4444; /* Red 500 */
            --notification-text: #ffffff;
            --dropdown-bg-light: #ffffff;
            --dropdown-bg-dark: #374151; /* Gray 700 */
            --dropdown-border-light: #e5e7eb; /* Gray 200 */
            --dropdown-border-dark: #4b5563; /* Gray 600 */
            --hover-bg-light: #f3f4f6; /* Gray 100 */
            --hover-bg-dark: #4b5563; /* Gray 600 */
        }

        /* Dark Mode styles using a class on body */
        body.dark-mode {
            --header-bg-light: var(--header-bg-dark);
            --text-color-light: var(--text-color-dark);
            --icon-color-light: var(--icon-color-dark);
            --dropdown-bg-light: var(--dropdown-bg-dark);
            --dropdown-border-light: var(--dropdown-border-dark);
            --hover-bg-light: var(--hover-bg-dark);
        }

        body {
            font-family: 'Inter', sans-serif; 
            background-color: #f9fafb; 
            color: var(--text-color-light);
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        /* Header styling */
        .amazing-header {
            background-color: var(--header-bg-light);
            transition: background-color 0.3s ease;
            height: 64px; 
            display: flex;
            align-items: center;
            justify-content: space-between; 
            padding: 0 1.5rem; 
            border-bottom: 1px solid var(--dropdown-border-light); 
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05); 
        }

        /* Notification Badge */
        .notification-badge {
            position: absolute;
            top: -5px; 
            right: -5px; 
            background-color: var(--notification-bg);
            color: var(--notification-text);
            border-radius: 9999px; 
            width: 18px; 
            height: 18px;
            font-size: 0.7rem; 
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            box-shadow: 0 0 0 2px var(--header-bg-light); 
            z-index: 10; /* Ensure badge is over the background ring */
        }
        body.dark-mode .notification-badge {
             box-shadow: 0 0 0 2px var(--header-bg-dark);
        }

        /* Dropdown Styling */
        .amazing-dropdown {
            background-color: var(--dropdown-bg-light);
            border: 1px solid var(--dropdown-border-light);
            border-radius: 0.75rem; 
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1), 0 0 0 1px rgba(0, 0, 0, 0.05); 
            overflow: hidden; 
            transition: all 0.2s ease-out; 
            z-index: 50;
        }
        .amazing-dropdown a, .amazing-dropdown button {
            color: var(--text-color-light);
            transition: background-color 0.2s ease, color 0.2s ease;
        }
        .amazing-dropdown a:hover, .amazing-dropdown button:hover {
            background-color: var(--hover-bg-light);
        }
    </style>
    <script>
        // Simple dark mode toggle script
        function toggleTheme() {
            document.body.classList.toggle('dark-mode');
            localStorage.setItem('theme', document.body.classList.contains('dark-mode') ? 'dark' : 'light');
        }

        // Apply theme on load
        if (localStorage.getItem('theme') === 'dark' || (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches && !localStorage.getItem('theme'))) {
            document.body.classList.add('dark-mode');
        }

        // Mock function for unread count
        function updateUnreadCount() {
            // In a real application, you'd fetch this from your backend
            const unreadCount = 3; // Example count
            const badge = document.getElementById('notification-count');
            if (badge) {
                badge.textContent = unreadCount > 0 ? unreadCount : '';
                badge.style.display = unreadCount > 0 ? 'flex' : 'none';
            }
        }

        document.addEventListener('DOMContentLoaded', updateUnreadCount);
    </script>
</head>

<body class="min-h-screen">

    <header class="amazing-header  w-full fixed top-0 left-0 z-40">
        
        <div class="flex items-center space-x-4">
            <a  class="flex items-center h-full">
                <img src="{{ asset('ocentr.png') }}" alt="Antigravity Logo" class="h-8 md:h-12 w-auto">
                
        </div>

        <div class="flex items-center space-x-4 md:space-x-6 relative">
            
        

           

            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" class="flex items-center p-1.5 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors group">
                    {{-- Assuming Auth::user() is available in Laravel blade context --}}
                    <img src="{{ Auth::user()->employeeDetail ? asset('storage/' . Auth::user()->employeeDetail->employee_image_path) : 'https://www.gravatar.com/avatar/?d=mp&s=128' }}" 
                         alt="User Profile" 
                         class="w-8 h-8 rounded-full object-cover border-2 border-transparent group-hover:border-blue-500 transition-colors">
                    <span class="ml-2 font-medium  text-black hidden md:block">{{ Auth::user()->name ?? 'Guest User' }}</span>
                    <i class="fas fa-chevron-down ml-2 text-xs text-gray-500 dark:text-gray-400 hidden md:block"></i>
                </button>

                <div x-show="open" @click.away="open = false"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95"
                     class="amazing-dropdown absolute right-0 mt-3 w-56 transform origin-top-right">
                    <div class="py-1 divide-y divide-dropdown-border-light dark:divide-gray-600">
                        <a href="{{ route('employee.details.view') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
                            <i class="fas fa-user-circle mr-3 w-4 text-center text-blue-500"></i>Your Profile
                        </a>
                        <a href="{{ route('targets.my') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
                            <i class="fas fa-bullseye mr-3 w-4 text-center text-green-500"></i>Monthly Targets
                        </a>
                        <a href="{{ route('salesman-tasks.my-tasks') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
                            <i class="fas fa-tasks mr-3 w-4 text-center text-yellow-500"></i>Daily Tasks
                        </a>
                        <a href="{{ route('evaluations.my') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
                            <i class="fas fa-star mr-3 w-4 text-center text-purple-500"></i>My Evaluations
                        </a>
                        <a href="{{ route('designation_skills.my_designation') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
                            <i class="fas fa-briefcase mr-3 w-4 text-center text-red-500"></i>Position Skills
                        </a>
                        <a href="{{ route('attendances.my') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
                            <i class="fas fa-calendar-check mr-3 w-4 text-center text-indigo-500"></i>My Attendance
                        </a>
                        <div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-gray-600">
                                    <i class="fas fa-sign-out-alt mr-3 w-4 text-center"></i>Sign Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    
  

</body>
</html>