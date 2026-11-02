<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>syergyflow  - Employee Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
      

      

        .header-left {
            display: flex;
            align-items: center;
            gap: 1rem;
            position:fixed;
        }

        .mobile-menu-btn {
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            display: none;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .logo-img {
          
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.25rem;
        }

        .logo-text {
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(to right, #ffffff, #dbeafe);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .notification-bell {
            position: relative;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 0.5rem;
            transition: background-color 0.2s;
        }

        .notification-bell:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .notification-dot {
            position: absolute;
            top: 0.25rem;
            right: 0.25rem;
            height: 0.5rem;
            width: 0.5rem;
            background-color: #ef4444;
            border-radius: 50%;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 0.75rem;
            transition: background-color 0.2s;
        }

        .user-profile:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .user-avatar {
            height: 2.5rem;
            width: 2.5rem;
            border-radius: 50%;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }

        .user-info {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 600;
            font-size: 0.9rem;
        }

        .user-role {
            font-size: 0.75rem;
            color: #cbd5e1;
        }

        /* Sidebar Styles */
 .sidebar {
    position: sticky;
    top: 0;
    background-attachment:fixed;
    width: 18rem;
    background: rgba(15, 23, 42, 0.95);
    color: white;
    height: 100vh;
    display: flex;
    flex-direction: column;
    flex-shrink: 0;
    
   

    /* Hide scrollbar but keep scroll */
    scrollbar-width: none; /* Firefox */
    -ms-overflow-style: none; /* IE and Edge */
}

.sidebar::-webkit-scrollbar {
    display: none; /* Chrome, Safari */
}



    

        .sidebar-footer {
            padding: 1.5rem;
            border-top: 1px solid #334155;
            text-align: center;
            font-size: 0.75rem;
            color: #64748b;
        }

        .nav-section {
            margin-bottom: 1.5rem;
        }

        .nav-title {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #94a3b8;
            padding: 0 1.5rem;
            margin-bottom: 0.75rem;
        }

        .nav-item {
            display: flex;
            align-items: center;
            padding: 0.75rem 1.5rem;
            color: #cbd5e1;
            text-decoration: none;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }

        .nav-item:hover {
            background-color: rgba(255, 255, 255, 0.05);
            color: white;
            border-left-color: #3b82f6;
        }

        .nav-item.active {
            background-color: rgba(59, 130, 246, 0.1);
            color: white;
            border-left-color: #3b82f6;
        }

        .nav-icon {
            width: 1.5rem;
            margin-right: 0.75rem;
            text-align: center;
        }

        .nav-text {
            flex: 1;
        }

        .nav-badge {
            background-color: #3b82f6;
            color: white;
            font-size: 0.7rem;
            padding: 0.15rem 0.5rem;
            border-radius: 1rem;
        }

        /* Main Content Styles */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .content-area {
            flex: 1;
            padding: 2rem;
            overflow-y: auto;
        }

        .page-header {
            margin-bottom: 2rem;
        }

        .page-title {
            font-size: 1.875rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }

        .page-subtitle {
            color: #64748b;
            font-size: 1rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 0.75rem;
            padding: 1.5rem;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .stat-title {
            font-size: 0.875rem;
            font-weight: 500;
            color: #64748b;
        }

        .stat-icon {
            height: 2.5rem;
            width: 2.5rem;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .stat-value {
            font-size: 1.875rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.25rem;
        }

        .stat-change {
            font-size: 0.875rem;
            display: flex;
            align-items: center;
        }

        .stat-change.positive {
            color: #10b981;
        }

        .stat-change.negative {
            color: #ef4444;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
        }

        .card {
            background: white;
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            overflow: hidden;
        }

        .card-header {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: between;
            align-items: center;
        }

        .card-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1e293b;
        }

        .card-content {
            padding: 1.5rem;
        }

        .task-list {
            list-style: none;
        }

        .task-item {
            display: flex;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .task-item:last-child {
            border-bottom: none;
        }

        .task-checkbox {
            margin-right: 1rem;
        }

        .task-details {
            flex: 1;
        }

        .task-name {
            font-weight: 500;
            margin-bottom: 0.25rem;
        }

        .task-meta {
            font-size: 0.875rem;
            color: #64748b;
        }

        .task-priority {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            border-radius: 1rem;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .priority-high {
            background-color: #fef2f2;
            color: #dc2626;
        }

        .priority-medium {
            background-color: #fffbeb;
            color: #d97706;
        }

        .priority-low {
            background-color: #f0fdf4;
            color: #16a34a;
        }

        .activity-item {
            display: flex;
            padding: 1rem 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            height: 2.5rem;
            width: 2.5rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            flex-shrink: 0;
        }

        .activity-details {
            flex: 1;
        }

        .activity-title {
            font-weight: 500;
            margin-bottom: 0.25rem;
        }

        .activity-meta {
            font-size: 0.875rem;
            color: #64748b;
        }

        /* Mobile Sidebar Overlay */
        .mobile-sidebar-overlay {
            position: fixed;
            inset: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 40;
            display: none;
        }

        .mobile-sidebar {
            position: fixed;
            inset: 0;
            right: auto;
            width: 18rem;
            background: linear-gradient(to bottom, #1e293b, #0f172a);
            z-index: 50;
            transform: translateX(-100%);
            transition: transform 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .mobile-sidebar.active {
            transform: translateX(0);
        }

        .mobile-sidebar-header {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #334155;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .close-sidebar {
            background: none;
            border: none;
            color: #94a3b8;
            font-size: 1.25rem;
            cursor: pointer;
        }

        /* Responsive Styles */
        @media (max-width: 1024px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }

            .mobile-menu-btn {
                display: block;
            }

            .header-right .user-info {
                display: none;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="app-container">
       
      <!-- Desktop Sidebar -->
<aside class="sidebar">
    <div class="sidebar-content">

        {{-- ========================= MAIN ========================= --}}
        <div class="nav-section">
            <div class="nav-title">Main</div>

            {{-- Dashboard --}}
            @can('all-routes')
            <a href="{{ route('all-routes') }}" class="nav-item">
                <div class="nav-icon"><i class="fas fa-home"></i></div>
                <div class="nav-text">Dashboard</div>
            </a>
            @endcan

            {{-- View Profile --}}
            @can('employee-details-view')
            <a href="{{ route('employee.details.view') }}" class="nav-item">
                <div class="nav-icon"><i class="fas fa-id-card"></i></div>
                <div class="nav-text">View Profile</div>
            </a>
            @endcan

            {{-- Salary Slip --}}
            @can('slip-list')
            <a href="{{ route('salary-slips.index') }}" class="nav-item">
                <div class="nav-icon"><i class="fas fa-file-invoice-dollar"></i></div>
                <div class="nav-text">Salary Slip</div>
            </a>
            @endcan
        </div>

        {{-- ========================= OPERATIONS ========================= --}}
        <div class="nav-section">
            <div class="nav-title">Operations</div>

            {{-- Create Invoice --}}
            @can('invoice-create')
            <a href="{{ route('invoices.create') }}" class="nav-item">
                <div class="nav-icon"><i class="fas fa-file-invoice"></i></div>
                <div class="nav-text">Create Invoice</div>
            </a>
            @endcan

            {{-- My Invoices --}}
            @can('invoice-list')
            <a href="{{ route('invoices.myHistory') }}" class="nav-item">
                <div class="nav-icon"><i class="fas fa-file-invoice"></i></div>
                <div class="nav-text">My Invoices</div>
                <div class="nav-badge">3</div>
            </a>
            @endcan

            {{-- Create Expense --}}
            @can('expense-create')
            <a href="{{ route('expenses.create') }}" class="nav-item">
                <div class="nav-icon"><i class="fas fa-receipt"></i></div>
                <div class="nav-text">Create Expenses</div>
            </a>
            @endcan

            {{-- Perfoamce employee  --}}
            @can('expense-list')
            <a href="{{ route('expenses.history') }}" class="nav-item">
                <div class="nav-icon"><i class="fas fa-receipt"></i></div>
                <div class="nav-text">My Expenses</div>
            </a>
            @endcan
 
            {{-- Purchase Orders --}}
            @can('purchase-list')
            <a href="{{ route('purchase-orders.create') }}" class="nav-item">
                <div class="nav-icon"><i class="fas fa-shopping-cart"></i></div>
                <div class="nav-text">Purchase Orders</div>
            </a>
            @endcan
        </div>

        {{-- ========================= RESOURCES ========================= --}}
        <div class="nav-section">
            <div class="nav-title">Resources</div>

            {{-- Company Policies --}}
            @can('dashboard-view')
            <a href="{{ route('policy') }}" class="nav-item">
                <div class="nav-icon"><i class="fas fa-book"></i></div>
                <div class="nav-text">Company Policies</div>
            </a>
            @endcan

            {{-- Holiday Calendar --}}
            @can('dashboard-summary')
            <a href="#" class="nav-item">
                <div class="nav-icon"><i class="fas fa-calendar-alt"></i></div>
                <div class="nav-text">Holiday Calendar</div>
            </a>
            @endcan

            {{-- Snake Game --}}
            @can('snake-play')
            <a href="{{ route('snake.game') }}" class="nav-item">
                <div class="nav-icon"><i class="fas fa-gamepad"></i></div>
                <div class="nav-text">Game</div>
            </a>
            @endcan
              @can('performance-best')
            <a href="{{ route('performance.best') }}" class="nav-item">
                <div class="nav-icon"><i class="fas fa-receipt"></i></div>
                <div class="nav-text">Best Employee</div>
            </a>
            @endcan
                @can('performance-best')
            <a href="{{ route('evaluation.employeecreate') }}" class="nav-item">
                <div class="nav-icon"><i class="fas fa-receipt"></i></div>
                <div class="nav-text"> create evaluations </div>
            </a>
            @endcan
            
                @can('leave-create')
            <a href="{{ route('leave.create') }}" class="nav-item">
                <div class="nav-icon"><i class="fas fa-receipt"></i></div>
                <div class="nav-text"> Leave Form </div>
            </a>
            @endcan
               @can('leave-create')
            <a href="{{ route('leave.my') }}" class="nav-item">
                <div class="nav-icon"><i class="fas fa-receipt"></i></div>
                <div class="nav-text"> My leave Dashboard </div>
            </a>
            @endcan
        </div>
    </div>

    <div class="sidebar-footer">
        <p>© 2025 syergyflow </p>
        <p>Employee Portal v2.0</p>
    </div>
</aside>

    <!-- Mobile Sidebar Overlay -->
    <div class="mobile-sidebar-overlay" id="mobileSidebarOverlay"></div>

    <!-- Mobile Sidebar -->
    <aside class="mobile-sidebar" id="mobileSidebar">
          <div class="sidebar-content">

        {{-- ========================= MAIN ========================= --}}
        <div class="nav-section">
            <div class="nav-title">Main</div>

            {{-- Dashboard --}}
            @can('all-routes')
            <a href="{{ route('all-routes') }}" class="nav-item">
                <div class="nav-icon"><i class="fas fa-home"></i></div>
                <div class="nav-text">Dashboard</div>
            </a>
            @endcan

            {{-- View Profile --}}
            @can('employee-details-view')
            <a href="{{ route('employee.details.view') }}" class="nav-item">
                <div class="nav-icon"><i class="fas fa-id-card"></i></div>
                <div class="nav-text">View Profile</div>
            </a>
            @endcan

            {{-- Salary Slip --}}
            @can('slip-list')
            <a href="{{ route('salary-slips.index') }}" class="nav-item">
                <div class="nav-icon"><i class="fas fa-file-invoice-dollar"></i></div>
                <div class="nav-text">Salary Slip</div>
            </a>
            @endcan
        </div>

        {{-- ========================= OPERATIONS ========================= --}}
        <div class="nav-section">
            <div class="nav-title">Operations</div>

            {{-- Create Invoice --}}
            @can('invoice-create')
            <a href="{{ route('invoices.create') }}" class="nav-item">
                <div class="nav-icon"><i class="fas fa-file-invoice"></i></div>
                <div class="nav-text">Create Invoice</div>
            </a>
            @endcan

            {{-- My Invoices --}}
            @can('invoice-list')
            <a href="{{ route('invoices.myHistory') }}" class="nav-item">
                <div class="nav-icon"><i class="fas fa-file-invoice"></i></div>
                <div class="nav-text">My Invoices</div>
                <div class="nav-badge">3</div>
            </a>
            @endcan

            {{-- Create Expense --}}
            @can('expense-create')
            <a href="{{ route('expenses.create') }}" class="nav-item">
                <div class="nav-icon"><i class="fas fa-receipt"></i></div>
                <div class="nav-text">Create Expenses</div>
            </a>
            @endcan

            {{-- My Expenses --}}
            @can('expense-list')
            <a href="{{ route('expenses.history') }}" class="nav-item">
                <div class="nav-icon"><i class="fas fa-receipt"></i></div>
                <div class="nav-text">My Expenses</div>
            </a>
            @endcan

            {{-- Purchase Orders --}}
            @can('purchase-list')
            <a href="{{ route('purchase-orders.create') }}" class="nav-item">
                <div class="nav-icon"><i class="fas fa-shopping-cart"></i></div>
                <div class="nav-text">Purchase Orders</div>
            </a>
            @endcan
        </div>

        {{-- ========================= RESOURCES ========================= --}}
        <div class="nav-section">
            <div class="nav-title">Resources</div>

            {{-- Company Policies --}}
            @can('dashboard-view')
            <a href="{{ route('policy') }}" class="nav-item">
                <div class="nav-icon"><i class="fas fa-book"></i></div>
                <div class="nav-text">Company Policies</div>
            </a>
            @endcan

            {{-- Holiday Calendar --}}
            @can('dashboard-summary')
            <a href="#" class="nav-item">
                <div class="nav-icon"><i class="fas fa-calendar-alt"></i></div>
                <div class="nav-text">Holiday Calendar</div>
            </a>
            @endcan

            {{-- Snake Game --}}
            @can('snake-play')
            <a href="{{ route('snake.game') }}" class="nav-item">
                <div class="nav-icon"><i class="fas fa-gamepad"></i></div>
                <div class="nav-text">Game</div>
            </a>
            @endcan
            
             @can('performance-best')
            <a href="{{ route('performance.best') }}" class="nav-item">
                <div class="nav-icon"><i class="fas fa-receipt"></i></div>
                <div class="nav-text">Best Employee</div>
            </a>
            @endcan
        </div>
    </div>

    <div class="sidebar-footer">
        <p>© 2025 syergyflow </p>
        <p>Employee Portal v2.0</p>
    </div>
    </aside>

    <script>
        // Mobile sidebar functionality
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileSidebar = document.getElementById('mobileSidebar');
        const mobileSidebarOverlay = document.getElementById('mobileSidebarOverlay');
        const closeSidebar = document.getElementById('closeSidebar');

        mobileMenuBtn.addEventListener('click', () => {
            mobileSidebar.classList.add('active');
            mobileSidebarOverlay.style.display = 'block';
        });

        closeSidebar.addEventListener('click', () => {
            mobileSidebar.classList.remove('active');
            mobileSidebarOverlay.style.display = 'none';
        });

        mobileSidebarOverlay.addEventListener('click', () => {
            mobileSidebar.classList.remove('active');
            mobileSidebarOverlay.style.display = 'none';
        });

        // Add active state to nav items
        document.querySelectorAll('.nav-item').forEach(item => {
            item.addEventListener('click', function() {
                document.querySelectorAll('.nav-item').forEach(nav => {
                    nav.classList.remove('active');
                });
                this.classList.add('active');
                
                // Close mobile sidebar after selection
                if (window.innerWidth < 768) {
                    mobileSidebar.classList.remove('active');
                    mobileSidebarOverlay.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>