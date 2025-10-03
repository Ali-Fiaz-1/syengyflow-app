<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Portal Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js" defer></script>
    <style>
        :root {
            --primary-dark: #0f172a;
            --primary-blue: #1e40af;
            --secondary-blue: #3b82f6;
            --accent-blue: #60a5fa;
            --text-light: #f8fafc;
            --text-gray: #94a3b8;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f1f5f9;
        }
        
        .sidebar {
            background: linear-gradient(180deg, var(--primary-dark) 0%, var(--primary-blue) 100%);
            transition: all 0.3s;
        }
        
        .sidebar-item {
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }
        
        .sidebar-item:hover {
            background-color: rgba(255, 255, 255, 0.1);
            border-left: 3px solid var(--accent-blue);
        }
        
        .sidebar-item.active {
            background-color: rgba(255, 255, 255, 0.15);
            border-left: 3px solid var(--accent-blue);
        }
        
        .card {
            background: white;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
        
        .policy-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: #ef4444;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body class="flex h-screen">
    <!-- Mobile Sidebar Overlay -->
    <div id="mobile-sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden md:hidden">
        <div class="fixed inset-y-0 left-0 w-64 bg-gray-900 text-white z-50 transform transition-transform duration-300 ease-in-out">
            <!-- Mobile sidebar content -->
            <div class="p-4 flex items-center justify-between border-b border-gray-700">
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('storage/company_logo.png') }}" alt="Company Logo" class="h-10 w-10 rounded-full object-cover">
                    <span class="text-xl font-bold">Ocentra Group</span>
                </div>
                <button id="close-mobile-sidebar" class="text-gray-400 hover:text-white">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <!-- Mobile sidebar navigation -->
            <div class="py-4 overflow-y-auto h-full">
                <nav x-data="{ openInvoice: false, openExpense: false }">
                    <ul class="space-y-1 px-2">
                     
                        <li>
                            <a href="{{route('salary-slips.index')}}" class="sidebar-item flex items-center px-4 py-3 text-gray-300 hover:text-white rounded-md">
                                <i class="fas fa-file-invoice-dollar mr-3"></i>
                                <span>Salary Slip</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{route('policy')}}" class="sidebar-item flex items-center px-4 py-3 text-gray-300 hover:text-white rounded-md">
                                <i class="fas fa-book mr-3"></i>
                                <span>Company Policies</span>
                            </a>
                        </li>

                        <!-- Invoice Dropdown -->
                        <li>
                            <button @click="openInvoice = !openInvoice" class="w-full flex items-center justify-between px-4 py-3 text-gray-300 hover:text-white rounded-md focus:outline-none">
                                <div class="flex items-center">
                                    <i class="fas fa-file-invoice mr-3"></i>
                                    <span>Invoice</span>
                                </div>
                                <i :class="openInvoice ? 'fas fa-chevron-up' : 'fas fa-chevron-down'"></i>
                            </button>
                            <ul x-show="openInvoice" x-transition class="ml-8 mt-1 space-y-1">
                                <li>
                                    <a href="{{route('invoices.create')}}" class="block px-4 py-2 text-sm text-gray-300 hover:text-white rounded-md">Create Invoice</a>
                                </li>
                             <li>
    <a href="{{ route('invoices.myHistory') }}" 
       class="block px-4 py-2 text-sm text-gray-300 hover:text-white rounded-md">
       View Invoices
    </a>
</li>
                            </ul>
                        </li>

                        <!-- Expense Dropdown -->
                        <li>
                            <button @click="openExpense = !openExpense" class="w-full flex items-center justify-between px-4 py-3 text-gray-300 hover:text-white rounded-md focus:outline-none">
                                <div class="flex items-center">
                                    <i class="fas fa-receipt mr-3"></i>
                                    <span>Expense</span>
                                </div>
                                <i :class="openExpense ? 'fas fa-chevron-up' : 'fas fa-chevron-down'"></i>
                            </button>
                            <ul x-show="openExpense" x-transition class="ml-8 mt-1 space-y-1">
                                <li>
                                    <a href="{{route('expenses.create')}}" class="block px-4 py-2 text-sm text-gray-300 hover:text-white rounded-md">Create Expense</a>
                                </li>
                                <li>
                                    <a href="{{route('expenses.index')}}" class="block px-4 py-2 text-sm text-gray-300 hover:text-white rounded-md">View Expenses</a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
    
    <!-- Sidebar -->
    <div class="sidebar w-[30%] h-screen flex-shrink-0 text-white hidden md:flex flex-col bg-gray-900 sticky top-0">
        <!-- Company Logo and Name -->
        <div class="p-4 flex items-center justify-center border-b border-gray-700">
            <div class="flex items-center space-x-3">
                <img src="{{ asset('storage/company_logo.png') }}" alt="Company Logo" class="h-10 w-10 rounded-full object-cover">
                <span class="text-xl font-bold">Ocentra Group</span>
            </div>
        </div>
        
        <!-- User Profile -->
        <div class="p-4 flex items-center space-x-3 border-b border-gray-700">
            <div class="relative">
                <img src="{{ Auth::user()->employeeDetail ? asset('storage/' . Auth::user()->employeeDetail->employee_image_path) : asset('images/default-user.png') }}" 
                     alt="User Image" class="h-12 w-12 rounded-full object-cover border-2 border-blue-400">
                <div class="absolute bottom-0 right-0 h-3 w-3 bg-green-500 rounded-full border-2 border-gray-700"></div>
            </div>
            <div>
                <div class="font-medium">{{ Auth::user()->name }}</div>
                <div class="text-xs text-gray-300">{{ Auth::user()->employeeDetail ? Auth::user()->employeeDetail->department : 'Employee' }}</div>
            </div>
        </div>
        
        <!-- Navigation with Dropdown -->
        <div class="flex-1 overflow-y-auto py-4">
            <nav x-data="{ openInvoice: false, openExpense: false }">
                <ul class="space-y-1 px-2">
                    <li>
                        <a href="{{ route('employee.details.form') }}" class="sidebar-item flex items-center px-4 py-3 text-gray-300 hover:text-white rounded-md">
                            <i class="fas fa-id-card mr-3"></i>
                            <span>View Profile</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{route('salary-slips.index')}}" class="sidebar-item flex items-center px-4 py-3 text-gray-300 hover:text-white rounded-md">
                            <i class="fas fa-file-invoice-dollar mr-3"></i>
                            <span>Salary Slip</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{route('policy')}}" class="sidebar-item flex items-center px-4 py-3 text-gray-300 hover:text-white rounded-md">
                            <i class="fas fa-book mr-3"></i>
                            <span>Company Policies</span>
                        </a>
                    </li>

                    <!-- Invoice Dropdown -->
                    <li>
                        <button @click="openInvoice = !openInvoice" class="w-full flex items-center justify-between px-4 py-3 text-gray-300 hover:text-white rounded-md focus:outline-none">
                            <div class="flex items-center">
                                <i class="fas fa-file-invoice mr-3"></i>
                                <span>Invoice</span>
                            </div>
                            <i :class="openInvoice ? 'fas fa-chevron-up' : 'fas fa-chevron-down'"></i>
                        </button>
                        <ul x-show="openInvoice" x-transition class="ml-8 mt-1 space-y-1">
                            <li>
                                <a href="{{route('invoices.create')}}" class="block px-4 py-2 text-sm text-gray-300 hover:text-white rounded-md">Create Invoice</a>
                            </li>
                          <li>
    <a href="{{ route('invoices.myHistory') }}" 
       class="block px-4 py-2 text-sm text-gray-300 hover:text-white rounded-md">
       View Invoices
    </a>
</li>
                        </ul>
                    </li>

                    <!-- Expense Dropdown -->
                    <li>
                        <button @click="openExpense = !openExpense" class="w-full flex items-center justify-between px-4 py-3 text-gray-300 hover:text-white rounded-md focus:outline-none">
                            <div class="flex items-center">
                                <i class="fas fa-receipt mr-3"></i>
                                <span>Expense</span>
                            </div>
                            <i :class="openExpense ? 'fas fa-chevron-up' : 'fas fa-chevron-down'"></i>
                        </button>
                        <ul x-show="openExpense" x-transition class="ml-8 mt-1 space-y-1">
                            <li>
                                <a href="{{route('expenses.create')}}" class="block px-4 py-2 text-sm text-gray-300 hover:text-white rounded-md">Create Expense</a>
                            </li>
                            <li>
                                <a href="{{route('expenses.index')}}" class="block px-4 py-2 text-sm text-gray-300 hover:text-white rounded-md">View Expenses</a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </nav>
        </div>

        <!-- Footer -->
        <div class="p-4 border-t border-gray-600 text-center text-xs text-gray-400">
            <p>© 2025 Ocentra Group</p>
            <p class="mt-1">Employee Portal v2.0</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Header -->
        <header class="bg-white shadow-sm z-10">
            <div class="flex items-center justify-between px-6 py-4">
                <!-- Mobile menu button -->
                <button id="open-mobile-sidebar" class="md:hidden text-gray-500 hover:text-gray-700">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                
                <!-- Page title -->
                <h1 class="text-2xl font-bold text-gray-800">Company Policies</h1>
                
                <!-- Right side: Notification and User dropdown -->
                <div class="flex items-center space-x-4">
                    <!-- Notification icon -->
                    <div class="relative">
                        <button id="notification-button" class="text-gray-500 hover:text-gray-700 focus:outline-none">
                            <i class="fas fa-bell text-xl"></i>
                            <span class="notification-badge">3</span>
                        </button>
                        
                        <!-- Notification dropdown -->
                        <div id="notification-dropdown" class="hidden absolute right-0 mt-2 w-80 bg-white rounded-md shadow-lg py-1 z-50">
                            <div class="px-4 py-2 border-b border-gray-200">
                                <h3 class="text-lg font-medium text-gray-800">Notifications</h3>
                            </div>
                            <div class="max-h-60 overflow-y-auto">
                                <a href="#" class="block px-4 py-3 text-sm text-gray-700 hover:bg-gray-100 border-b border-gray-100">
                                    <div class="flex justify-between">
                                        <span class="font-medium">New Policy Update</span>
                                        <span class="text-xs text-gray-500">10 min ago</span>
                                    </div>
                                    <p class="mt-1 text-gray-600">HR has updated the remote work policy.</p>
                                </a>
                                <a href="#" class="block px-4 py-3 text-sm text-gray-700 hover:bg-gray-100 border-b border-gray-100">
                                    <div class="flex justify-between">
                                        <span class="font-medium">Payroll Reminder</span>
                                        <span class="text-xs text-gray-500">1 hour ago</span>
                                    </div>
                                    <p class="mt-1 text-gray-600">Salary slips for this month are now available.</p>
                                </a>
                                <a href="#" class="block px-4 py-3 text-sm text-gray-700 hover:bg-gray-100">
                                    <div class="flex justify-between">
                                        <span class="font-medium">Team Meeting</span>
                                        <span class="text-xs text-gray-500">2 hours ago</span>
                                    </div>
                                    <p class="mt-1 text-gray-600">Monthly team meeting scheduled for Friday.</p>
                                </a>
                            </div>
                            <div class="px-4 py-2 border-t border-gray-200">
                                <a href="#" class="block text-center text-sm text-blue-600 hover:text-blue-800 font-medium">
                                    View All Notifications
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- User dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" id="user-menu-button" class="flex items-center text-sm rounded-full focus:outline-none">
                            <span class="ml-2 text-gray-700 font-medium hidden md:block">{{ Auth::user()->name }}</span>
                            <i class="fas fa-chevron-down ml-1 text-gray-500 text-xs"></i>
                        </button>
                        
                        <!-- Dropdown menu -->
                        <div x-show="open" @click.away="open = false" id="user-menu" class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 focus:outline-none z-50">
                            <div class="py-1">
                                <a href="{{ route('employee.details.form') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-user mr-2"></i>Your Profile
                                </a>
                                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-cog mr-2"></i>Settings
                                </a>
                                <div class="border-t border-gray-100"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-sign-out-alt mr-2"></i>Sign out
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto p-6 bg-gray-50">
            <!-- Company Policies Content -->
            <div class="max-w-4xl mx-auto">
                <!-- Policy Header -->
                <div class="policy-section rounded-lg p-8 mb-8 text-center">
                    <h1 class="text-4xl font-bold mb-4">Company Policies</h1>
                    <p class="text-xl opacity-90">Guidelines and procedures for our workplace</p>
                </div>
                
                <!-- Policy Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                   
                    
                    <!-- Attendance Policy -->
                    <div class="card rounded-lg overflow-hidden">
                        <div class="bg-green-600 p-4 text-white">
                            <h3 class="text-xl font-bold flex items-center">
                                <i class="fas fa-calendar-check mr-2"></i> Attendance Policy
                            </h3>
                        </div>
                        <div class="p-6">
                            <p class="text-gray-600 mb-4">Guidelines regarding work hours, punctuality, and attendance reporting.</p>
                            <ul class="list-disc pl-5 text-gray-600 space-y-2">
                                <li>Standard work hours: 9:00 AM - 5:00 PM</li>
                                <li>Flexible scheduling options available</li>
                                <li>Procedure for requesting time off</li>
                                <li>Remote work guidelines</li>
                            </ul>
                            <div class="mt-4">
                                <a href="#" class="text-green-600 hover:text-green-800 font-medium flex items-center">
                                    Read Full Policy <i class="fas fa-arrow-right ml-1 text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Leave Policy -->
                    <div class="card rounded-lg overflow-hidden">
                        <div class="bg-purple-600 p-4 text-white">
                            <h3 class="text-xl font-bold flex items-center">
                                <i class="fas fa-umbrella-beach mr-2"></i> Leave Policy
                            </h3>
                        </div>
                        <div class="p-6">
                            <p class="text-gray-600 mb-4">Information about various types of leave and the procedure for requesting them.</p>
                            <ul class="list-disc pl-5 text-gray-600 space-y-2">
                                <li>Annual leave: 20 days per year</li>
                                <li>Sick leave: 10 days per year</li>
                                <li>Maternity/Paternity leave provisions</li>
                                <li>Emergency leave procedures</li>
                            </ul>
                            <div class="mt-4">
                                <a href="#" class="text-purple-600 hover:text-purple-800 font-medium flex items-center">
                                    Read Full Policy <i class="fas fa-arrow-right ml-1 text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                   
                </div>
                
                <!-- Additional Policies Section -->
                <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">Additional Policies</h2>
                    <div class="space-y-4">
                        <div class="border-l-4 border-blue-500 pl-4 py-2">
                            <h3 class="font-semibold text-gray-800">Dress Code Policy</h3>
                            <p class="text-gray-600">Guidelines for appropriate workplace attire.</p>
                        </div>
                        <div class="border-l-4 border-green-500 pl-4 py-2">
                            <h3 class="font-semibold text-gray-800">Expense Reimbursement Policy</h3>
                            <p class="text-gray-600">Procedures for submitting and approving business expenses.</p>
                        </div>
                        <div class="border-l-4 border-purple-500 pl-4 py-2">
                            <h3 class="font-semibold text-gray-800">Performance Review Policy</h3>
                            <p class="text-gray-600">Process for employee evaluations and feedback.</p>
                        </div>
                        <div class="border-l-4 border-yellow-500 pl-4 py-2">
                            <h3 class="font-semibold text-gray-800">Health and Safety Policy</h3>
                            <p class="text-gray-600">Workplace safety guidelines and emergency procedures.</p>
                        </div>
                    </div>
                </div>
                
                <!-- Policy Update Section -->
                <div class="bg-blue-50 rounded-lg p-6 border border-blue-200">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <i class="fas fa-info-circle text-blue-500 text-xl mt-1"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-medium text-blue-800">Policy Updates</h3>
                            <p class="mt-1 text-blue-700">
                                Our company policies are reviewed annually. The most recent update was on <span class="font-semibold">March 15, 2025</span>. 
                                Please ensure you're familiar with the latest versions of all policies.
                            </p>
                            <div class="mt-3">
                                <a href="#" class="inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-800">
                                    View Policy Change Log
                                    <i class="fas fa-chevron-right ml-1 text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Mobile sidebar toggle
        document.getElementById('open-mobile-sidebar').addEventListener('click', function() {
            document.getElementById('mobile-sidebar-overlay').classList.remove('hidden');
        });
        
        document.getElementById('close-mobile-sidebar').addEventListener('click', function() {
            document.getElementById('mobile-sidebar-overlay').classList.add('hidden');
        });
        
        document.getElementById('mobile-sidebar-overlay').addEventListener('click', function() {
            this.classList.add('hidden');
        });
        
        // Notification dropdown toggle
        document.getElementById('notification-button').addEventListener('click', function() {
            const dropdown = document.getElementById('notification-dropdown');
            dropdown.classList.toggle('hidden');
        });
        
        // Close dropdowns when clicking outside
        document.addEventListener('click', function(event) {
            const userMenu = document.getElementById('user-menu');
            const userMenuButton = document.getElementById('user-menu-button');
            const notificationDropdown = document.getElementById('notification-dropdown');
            const notificationButton = document.getElementById('notification-button');
            
            if (userMenu && !userMenu.contains(event.target) && !userMenuButton.contains(event.target)) {
                // User dropdown will be closed by Alpine.js
            }
            
            if (notificationDropdown && !notificationDropdown.contains(event.target) && !notificationButton.contains(event.target)) {
                notificationDropdown.classList.add('hidden');
            }
        });
    </script>
</body>
</html> 