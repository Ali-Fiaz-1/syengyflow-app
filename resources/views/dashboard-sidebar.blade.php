<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - synergyflow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary: #1e40af;
            --primary-dark: #1e3a8a;
            --primary-light: #3b82f6;
            --secondary: #64748b;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #06b6d4;
            --dark: #1e293b;
            --light: #f8fafc;
            --sidebar-bg: #0f172a;
            --sidebar-text: #e2e8f0;
            --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
            color: #334155;
            line-height: 1.6;
            overflow-x: hidden;
        }

   

        /* ========== SIDEBAR ========== */
        .sidebar {
            width: 280px;
            background: var(--sidebar-bg);
            color: var(--sidebar-text);
            transition: var(--transition);
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
            box-shadow: 4px 0 10px rgba(0, 0, 0, 0.1);
                scrollbar-width: none; /* Firefox */
    -ms-overflow-style: none; /* IE and Edge */
}

.sidebar::-webkit-scrollbar {
    display: none; /* Chrome, Safari */
}
        

        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid #334155;
            text-align: center;
            background: rgba(15, 23, 42, 0.95);
        }

        .company-logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }

        .company-logo i {
            color: var(--primary-light);
        }

        .sidebar-nav {
            padding: 1rem 0;
        }

        .nav-section {
            margin-bottom: 1.5rem;
        }

        .nav-title {
            font-size: 0.75rem;
            font-weight: 600;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 0 1.5rem;
            margin-bottom: 0.75rem;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.875rem 1.5rem;
            color: #cbd5e1;
            text-decoration: none;
            transition: var(--transition);
            border-left: 3px solid transparent;
            font-weight: 500;
        }

        .nav-item:hover {
            background: rgba(30, 64, 175, 0.2);
            color: white;
            border-left-color: var(--primary-light);
            padding-left: 1.75rem;
        }

        .nav-item.active {
            background: rgba(30, 64, 175, 0.3);
            color: white;
            border-left-color: var(--primary-light);
        }

        .nav-item i {
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }

        /* ========== MAIN CONTENT ========== */
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 2rem;
            transition: var(--transition);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .header-title {
            font-size: 1.875rem;
            font-weight: 800;
            color: var(--dark);
            margin: 0;
            background: linear-gradient(90deg, var(--primary), var(--primary-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 1rem;
            background: white;
            padding: 0.75rem 1.25rem;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1.1rem;
        }

      
        /* ========== MOBILE RESPONSIVE ========== */
        .mobile-menu-btn {
            display: none;
            background: white;
            border: none;
            font-size: 1.5rem;
            color: var(--dark);
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 8px;
            box-shadow: var(--card-shadow);
        }

        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.mobile-open {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .mobile-menu-btn {
                display: block;
            }
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 1.5rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .department-stats {
                grid-template-columns: 1fr;
            }

            .actions-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container" x-data="{ mobileMenuOpen: false }">
        <!-- Sidebar -->
        <div class="sidebar" :class="{ 'mobile-open': mobileMenuOpen }">
            <div id="imageissue" class="sidebar-header imageissue">
                       <a href="{{ url('/') }}" class="inline-block">
<img src="{{ asset('ocentr.png') }}" alt="Antigravity Logo" class="w-[100px] h-auto hover:opacity-90 transition duration-300"></a>
            </div>

            <nav class="sidebar-nav">
                <!-- Main Section -->
                <div class="nav-section">
                    <div class="nav-title">Main</div>
                    @can('dashboard-view')
                    <a href="{{ route('all-routes') }}" class="nav-item active">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                    @endcan
                    <a href="{{ route('attendance.dashboard-daily') }}" class="nav-item">
                        <i class="fas fa-calendar-check"></i> Daily Attendance Logs
                    </a>
                   
                </div>

                <!-- Department Management -->
                <div class="nav-section">
                    <div class="nav-title">  Finacial Managment </div>

                    @can('purchase-department-list')
                    <a href="{{ route('purchase-orders.departments') }}" class="nav-item">
                        <i class="fas fa-shopping-cart"></i> PO Department
                    </a>
                    @endcan
                     @can('purchase-list')
                    <a href="{{ route('purchase-orders.index') }}" class="nav-item">
                        <i class="fas fa-shopping-cart"></i> Purchase Orders Book
                    </a>
                    @endcan
                     @can('purchase-create')
                    <a href="{{ route('purchase-orders.create') }}" class="nav-item">
                        <i class="fas fa-plus-square"></i> Create Purchase Orders
                    </a>
                    @endcan
                    
                    
                     @can('invoice-department-list')
                    <a href="{{ route('invoices.departments') }}" class="nav-item">
                        <i class="fas fa-file-invoice"></i> Invoice Department
                    </a>
                    @endcan
                     @can('invoice-list')
                    <a href="{{ route('invoices.index') }}" class="nav-item">
                        <i class="fas fa-file-invoice"></i> Invoices Book
                    </a>
                    @endcan
                    
                     @can('invoice-create')
                    <a href="{{ route('invoices.create') }}" class="nav-item">
                        <i class="fas fa-file-invoice"></i> Invoice Create
                    </a>
                    @endcan
                     @can('expense-department-list')
                    <a href="{{ route('expenses.departments') }}" class="nav-item">
                        <i class="fas fa-receipt"></i> Expense Department
                    </a>
                    @endcan
                     @can('expense-create')
                    <a href="{{ route('expenses.create') }}" class="nav-item">
                        <i class="fas fa-plus-square"></i> Create Expense
                    </a>
                    @endcan
                     @can('employee-list')
                    <a href="{{ route('patty-cash.index') }}" class="nav-item">
                        <i class="fas fa-file-invoice-dollar"></i> Patty Cash
                    </a>
                    @endcan
                 
                        @can('employee-list')
                    <a href="{{ route('patty-cash.create') }}" class="nav-item">
                        <i class="fas fa-file-invoice-dollar"></i> New Patty Cash
                    </a>
                    @endcan
                    
                </div>

                <!-- Employee Management -->
                <div class="nav-section">
                    <div class="nav-title"> HR Managment</div>
                    @can('employee-list')
                    <a href="{{ route('employee.index') }}" class="nav-item">
                        <i class="fas fa-file-invoice-dollar"></i> Employee Bio Data
                    </a>
                    @endcan
                    
                     <a href="{{ route('leave.dashboard') }}" class="nav-item">
                        <i class="fas fa-shopping-cart"></i> leave Dashboard
                    </a>
                   
                     @can('attendance-list')
                    <a href="{{ route('attendances.index') }}" class="nav-item">
                        <i class="fas fa-clipboard-list"></i> All Attendance Reports
                    </a>
                    @endcan
                   
                    @can('attendance-create')
                    <a href="{{ route('attendances.create') }}" class="nav-item">
                        <i class="fas fa-plus-square"></i> Create Attendance
                    </a>
                    @endcan

                    <!-- Daily Biometric Clock-in/out & Registration -->
                    <a href="{{ route('attendance.biometric') }}" class="nav-item">
                        <i class="fas fa-camera"></i> Daily Biometric Clock
                    </a>
                    <a href="{{ route('attendance.register-biometric') }}" class="nav-item">
                        <i class="fas fa-user-plus"></i> Register Face Embedding
                    </a>
                    
                    @can('slip-list')
                    <a href="{{ route('salary-slips.users') }}" class="nav-item">
                        <i class="fas fa-id-card"></i> Employees Salary Slips
                    </a>
                    @endcan
                    @can('slip-create')
                    <a href="{{ route('create') }}" class="nav-item">
                        <i class="fas fa-file-invoice-dollar"></i> Create Salary Slips
                    </a>
                    @endcan
                <div class="nav-title">Project Managment</div>

                    @can('performance-list')
                    <a href="{{ route('performance.index') }}" class="nav-item">
                        <i class="fas fa-chart-line"></i> Overall Performance
                    </a>
                    @endcan
                    
                    <a href="{{ route('designation_skills.index') }}" class="nav-item">
                        <i class="fas fa-lightbulb"></i> Skill Knowledge
                    </a>
                    @can('skill-create')
                    <a href="{{ route('designation_skills.create') }}" class="nav-item">
                        <i class="fas fa-plus-circle"></i> Create Skill Knowledge
                    </a>
                    @endcan
                  
                   
                    @can('target-list')
                    <a href="{{ route('targets.index') }}" class="nav-item">
                        <i class="fas fa-bullseye"></i> All Targets
                    </a>
                    @endcan
                    @can('target-create')
                    <a href="{{ route('targets.create') }}" class="nav-item">
                        <i class="fas fa-plus-circle"></i> Create Target
                    </a>
                    @endcan
                    <a href="{{ route('salesman-tasks.index') }}" class="nav-item">
                        <i class="fas fa-tasks"></i> All Salesman Tasks
                    </a>
                    
                    @can('task-create')
                    <a href="{{ route('salesman-tasks.create') }}" class="nav-item">
                        <i class="fas fa-plus-square"></i> Create Salesman Task
                    </a>
                    @endcan
                    @can('evaluation-list')
                    <a href="{{ route('evaluations.index') }}" class="nav-item">
                        <i class="fas fa-check-circle"></i> All Evaluations
                    </a>
                    @endcan
                    @can('evaluation-create')
                    <a href="{{ route('evaluations.create') }}" class="nav-item">
                        <i class="fas fa-plus-square"></i> Create Evaluations
                    </a>
                    @endcan
                   
                </div>

                <div class="nav-section">
                    @can('fund-list')
                    <a href="{{ route('patty-cash.index') }}" class="nav-item">
                        <i class="fas fa-users"></i> Funds Book
                    </a>
                    @endcan
                   
                  
                   
                   
                   
                   
                </div>

                <!-- User Management -->
                <div class="nav-section">
                    <div class="nav-title">User Management</div>
                    @can('user-list')
                    <a href="{{ route('users.index') }}" class="nav-item">
                        <i class="fas fa-user-cog"></i> Users Login Book
                    </a>
                    @endcan
                    @can('user-create')
                    <a href="{{ route('users.create') }}" class="nav-item">
                        <i class="fas fa-user-plus"></i> User Login Create
                    </a>
                    @endcan
                    @can('role-list')
                    <a href="{{ route('roles.index') }}" class="nav-item">
                        <i class="fas fa-shield-alt"></i> Manage Roles User
                    </a>
                    @endcan
                    @can('role-create')
                    <a href="{{ route('roles.create') }}" class="nav-item">
                        <i class="fas fa-user-plus"></i> Add Roles User
                    </a>
                    @endcan
                </div>
                <div class="nav-section">
                    <div class="nav-title">Policy And Fun</div>
                    @can('snake-play')
            <a href="{{ route('snake.game') }}" class="nav-item">
                <div class="nav-icon"><i class="fas fa-gamepad"></i></div>
                <div class="nav-text">Game</div>
            </a>
            @endcan
              @can('snake-view-leaderboard')
            <a href="{{ route('snake.leaderboard') }}" class="nav-item">
                <div class="nav-icon"><i class="fas fa-gamepad"></i></div>
                <div class="nav-text">Game Leaderboard</div>
            </a>
            @endcan
                            </div>

            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <div class="header">
                <div class="d-flex align-items-center gap-3">
                    <button class="mobile-menu-btn" @click="mobileMenuOpen = !mobileMenuOpen">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1 class="header-title">Admin Dashboard</h1>
                </div>
                <div class="user-menu">
                    <div class="user-avatar">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <div style="font-weight: 700; color: var(--dark);">{{ Auth::user()->name }}</div>
                        <div style="font-size: 0.875rem; color: var(--secondary);">Administrator</div>
                    </div>
                </div>
            </div>

           
  <main class="flex-1  p-6 transition-all duration-300">
        @yield('content')
    </main>

            <!-- Financial Overview Table -->
           
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const sidebar = document.querySelector('.sidebar');
            const mobileBtn = document.querySelector('.mobile-menu-btn');
            
            if (!sidebar.contains(event.target) && !mobileBtn.contains(event.target)) {
                Alpine.store('mobileMenuOpen', false);
            }
        });

        // Add animation to stat cards on scroll
        document.addEventListener('DOMContentLoaded', function() {
            const statCards = document.querySelectorAll('.stat-card');
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, { threshold: 0.1 });
            
            statCards.forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                observer.observe(card);
            });
        });
    </script>
    @include('chatbot')
</body>
</html>