<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Admin Dashboard - synergyflow</title>

  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- AlpineJS -->
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <!-- Font Awesome -->
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<script type="text/javascript">
    // Load Alpine.js immediately without 'defer'
    document.write('<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"><\/script>');
</script>

<script>
  function dashboard(){
      return {
        mobileOpen: false,
        asideOpen: false,
        init(){
          if(window.innerWidth < 1024) this.mobileOpen = false;
          window.addEventListener('resize',()=>{ if(window.innerWidth >= 1024) this.mobileOpen = false; });
        },
        toggleMobile(){ this.mobileOpen = !this.mobileOpen },
        closeMobile(){ this.mobileOpen = false }
      }
    }
</script>
  <style>
  [x-cloak] {
            display: none !important;
        }
  module.exports = {
  theme: {
    extend: {
      fontFamily: {
        poppins: ['Poppins', 'sans-serif'],
      },
    },
  },
};
  body {
    font-family: 'Poppins', sans-serif;
  }
    ::-webkit-scrollbar{width:8px;height:8px}
    ::-webkit-scrollbar-thumb{background:#cbd5e1;border-radius:10px}
  </style>
</head>

<body class=" bg-gradient-to-r from-sky-200/30 via-blue-200/20 to-indigo-200/30
  text-slate-700 font-poppins min-h-screen ">
  <div x-data="dashboard()" x-init="init()" class="min-h-screen flex">

    <!-- ===== LEFT SIDEBAR ===== -->
 <aside 
    x-show="mobileOpen || window.innerWidth >= 1024" 
    @click.away="closeMobile()" 
    x-cloak 
    :class="(mobileOpen ? 'translate-x-0' : '-translate-x-full') + ' lg:translate-x-0'"
    class="fixed inset-y-0 left-0 font-poppins z-40 w-72 bg-gray-900 text-slate-100 transform transition-transform duration-300 ease-in-out shadow-xl overflow-y-auto">
      <div class="px-6 py-5 border-b border-slate-700/30 bg-[rgba(2,6,23,0.85)] sticky top-0 flex items-center justify-between">
        <div class="flex items-center gap-3">
         
          <div>
            <div class="text-lg font-semibold leading-tight">
            <a href="{{ url('/') }}" class="inline-block">
    <img src="{{ asset('ocentr.png') }}" alt="Antigravity Logo" class="w-[100px] h-auto hover:opacity-90 transition duration-300">
</a>



</div>
          
          </div>
        </div>
        <button @click="closeMobile()" class="lg:hidden text-white p-2 hover:bg-white/10 rounded-md"><i class="fa-solid fa-xmark"></i></button>
      </div>

      <nav class="px-4 py-6 space-y-6">
        <div>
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

             @can('expense-create')
            <a href="{{ route('my') }}" class="nav-item">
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
            <a href="{{ route('policy') }}" class="nav-item">
                <div class="nav-icon"><i class="fas fa-book"></i></div>
                <div class="nav-text">Company Policies</div>
            </a>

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
              @can('snake-view-leaderboard')
            <a href="{{ route('snake.leaderboard') }}" class="nav-item">
                <div class="nav-icon"><i class="fas fa-gamepad"></i></div>
                <div class="nav-text">Game Leaderboard</div>
            </a>
            @endcan
               
              @can('performance-best')
            <a href="{{ route('performance.best') }}" class="nav-item">
                <div class="nav-icon"><i class="fas fa-receipt"></i></div>
                <div class="nav-text">Best Employee</div>
            </a>
            @endcan
                @can('evaluation-create')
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
        <p>© 2025 synergyflow</p>
        <p>Employee Portal v2.0</p>
    </div>
</aside>
      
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
    
 }

   
.sidebar-content,
.sidebar,
aside.sidebar,
aside {
  overflow-y: auto !important;                
  -webkit-overflow-scrolling: touch !important; 
  scrollbar-width: none !important;          
  -ms-overflow-style: none !important;      
}


.sidebar-content::-webkit-scrollbar,
.sidebar::-webkit-scrollbar,
aside::-webkit-scrollbar {
  width: 0 !important;
  height: 0 !important;
  background: transparent !important;
}


.sidebar-content::-webkit-scrollbar-track,
.sidebar::-webkit-scrollbar-track,
aside::-webkit-scrollbar-track {
  background: transparent !important;
}

.sidebar-content::-webkit-scrollbar-thumb,
.sidebar::-webkit-scrollbar-thumb,
aside::-webkit-scrollbar-thumb {
  background: transparent !important;
  border: 0 !important;
}

div.sidebar-content,
div.sidebar,
aside[style] {
  scrollbar-width: none !important;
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
    <!-- ===== MAIN AREA ===== -->
    <div class="flex-1 min-h-screen lg:ml-72 relative">

      <!-- ===== HEADER ===== -->
      <header class="sticky top-0  z-30 bg-white/30 backdrop-blur-xl border-b border-white/40 shadow-[0_2px_12px_rgba(0,0,0,0.05)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 ">
          <div class="flex items-center justify-between h-16">

            <!-- LEFT SIDE -->
            <div class="   md:flex items-center gap-4">
              <!-- Mobile Menu -->
              <button @click="toggleMobile()" class="p-2 rounded-lg hover:bg-white/20 lg:hidden text-slate-700">
                <i :class="mobileOpen ? 'fa-solid fa-xmark' : 'fa-solid fa-bars'" class="text-lg"></i>
              </button>

              <div class="flex flex-col md:block hidden leading-tight">
              <a href="{{ route('home') }}" 
   class="block px-2 py-2  flex justify-center items-center text-black hover:bg-hover-bg-light">
<i class="fas fa-house text-blue-500 mr-3 w-4 text-center hidden md:inline-flex"></i>
<span class="hidden md:inline-flex">Home</span>
</a>
              </div>
            </div>

            <!-- RIGHT SIDE -->
            <div class="flex items-center gap-1 md:gap-5">

<div x-data="{ open:false }" class="relative">
@canany(['Team-Lead'])
<button @click="open = !open" class="inline-flex items-center gap-2 px-4 py-2 hover:bg-blue-50 text-black">
    <i class="fa-solid fa-user-tie text-blue-600 text-lg md:text-xl"></i>
    <span class="hidden md:block">Team Lead</span>
    <i class="fa-solid fa-angle-down hidden md:block text-blue-600 text-sm md:text-lg"></i>
</button>
@endcanany

               <div x-show="open" @click.away="open = false"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95"
                     class="amazing-dropdown absolute bg-black text-white right-[-130px] md:right-0 mt-3 w-56 transform origin-top-right">
                    <div class="py-1 divide-y divide-dropdown-border-light dark:divide-gray-600">
                       
                        <a href="{{ route('targets.teamleadcreate') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
            <i class="fas fa-bullseye mr-3 text-green-500"></i>Create Targets
                        </a>
                        <a href="{{ route('salesman-tasks.teamleadcreate') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
            <i class="fas fa-tasks mr-3 text-yellow-500"></i>Create Tasks
                        </a>
                       
                        <a href="{{ route('designation_skills.teamleadcreate') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
            <i class="fas fa-briefcase mr-3 text-red-500"></i>Create Designation
                        </a>
                        
                        <div>
                        <div>
    
</div>

                        </div>
                    </div>
                </div>
              </div>
<div x-data="{ open:false }" class="relative">
@canany(['Division-Team-Lead'])
<button @click="open = !open" class="inline-flex items-center gap-2 px-2 py-2 hover:bg-blue-50 text-black">
       <i class="fa-solid fa-people-group text-blue-600 text-lg md:text-xl ml-4"></i>
    <span class="hidden md:block">Division Team Lead</span>
    <i class="fa-solid fa-angle-down hidden md:block text-blue-600 text-sm md:text-lg"></i>
</button>
@endcanany


    <div x-show="open" @click.away="open = false"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="amazing-dropdown absolute bg-black text-white right-[-70px] md:right-0 mt-3 w-56 transform origin-top-right rounded-md shadow-lg z-50">

        <div class="py-1 divide-y divide-dropdown-border-light dark:divide-gray-600">

            <!-- Purchase Orders -->
            @can('purchaseorder-oes')
            <a href="{{ route('purchase-orders.oes') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
            <i class="fas fa-briefcase mr-3 text-red-500"></i>Purchase Order
            </a>
            @endcan
            @can('purchaseorder-ot')
            <a href="{{ route('purchase-orders.ot') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
            <i class="fas fa-briefcase mr-3 text-red-500"></i>Purchase Order
            </a>
            @endcan
            @can('purchaseorder-otr')
            <a href="{{ route('purchase-orders.otr') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
            <i class="fas fa-briefcase mr-3 text-red-500"></i>Purchase Order
            </a>
            @endcan
            @can('purchaseorder-ott')
            <a href="{{ route('purchase-orders.ott') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
            <i class="fas fa-briefcase mr-3 text-red-500"></i>Purchase Order
            </a>
            @endcan
            @can('purchaseorder-at')
            <a href="{{ route('purchase-orders.at') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
            <i class="fas fa-briefcase mr-3 text-red-500"></i>Purchase Order
            </a>
            @endcan

            <!-- Expenses -->
            @can('expense-oes')
            <a href="{{ route('expenses.oes') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
            <i class="fas fa-bullseye mr-3 text-green-500"></i>Expenses
            </a>
            @endcan
            @can('expense-ot')
            <a href="{{ route('expenses.ot') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
            <i class="fas fa-bullseye mr-3 text-green-500"></i>Expenses
            </a>
            @endcan
            @can('expense-otr')
            <a href="{{ route('expenses.otr') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
            <i class="fas fa-bullseye mr-3 text-green-500"></i>Expenses
            </a>
            @endcan
            @can('expense-ott')
            <a href="{{ route('expenses.ott') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
            <i class="fas fa-bullseye mr-3 text-green-500"></i>Expenses
            </a>
            @endcan
            @can('expense-at')
            <a href="{{ route('expenses.at') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
            <i class="fas fa-bullseye mr-3 text-green-500"></i>Expenses
            </a>
            @endcan
           
            <!-- Employees -->
            @can('employee-oes')
            <a href="{{ route('employees.oes') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
            <i class="fas fa-user mr-3 text-green-500"></i>Employee Bio
            </a>
            @endcan
            @can('employee-ot')
            <a href="{{ route('employees.ot') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
            <i class="fas fa-user mr-3 text-green-500"></i>Employee Bio
            </a>
            @endcan
            @can('employee-otr')
            <a href="{{ route('employees.otr') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
            <i class="fas fa-user mr-3 text-green-500"></i>Employee Bio
            </a>
            @endcan
            @can('employee-ott')
            <a href="{{ route('employees.ott') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
            <i class="fas fa-user mr-3 text-green-500"></i>Employee Bio
            </a>
            @endcan
            @can('employee-at')
            <a href="{{ route('employees.at') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
            <i class="fas fa-user mr-3 text-green-500"></i>Employee Bio
            </a>
            @endcan
@can('invoice-oes')
            <a href="{{ route('invoices.oes') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
            <i class="fas fa-bullseye mr-3 text-green-500"></i>Invoice
            </a>
            @endcan
            @can('invoice-at')
            <a href="{{ route('invoices.at') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
            <i class="fas fa-bullseye mr-3 text-green-500"></i>Invoice
            </a>
            @endcan
            @can('invoice-ot')
            <a href="{{ route('invoices.ot') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
            <i class="fas fa-bullseye mr-3 text-green-500"></i>Invoice
            </a>
            @endcan
            @can('invoice-ott')
            <a href="{{ route('invoices.ott') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
            <i class="fas fa-bullseye mr-3 text-green-500"></i>Invoice
            </a>
            @endcan
            @can('invoice-otr')
            <a href="{{ route('invoices.otr') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
            <i class="fas fa-bullseye mr-3 text-green-500"></i>Invoice
            </a>
            @endcan

            <!-- Salesman Users -->
            @can('salesman-oes-users')
            <a href="{{ route('users.oes') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
<i class="fas fa-clipboard-list mr-3 w-4 text-center text-yellow-500"></i> Task
            </a>
            @endcan
            @can('salesman-ot-users')
            <a href="{{ route('users.ot') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
<i class="fas fa-clipboard-list mr-3 w-4 text-center text-yellow-500"></i> Task
            </a>
            @endcan
            @can('salesman-otr-users')
            <a href="{{ route('users.otr') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
<i class="fas fa-clipboard-list mr-3 w-4 text-center text-yellow-500"></i> Task
            </a>
            @endcan
            @can('salesman-ott-users')
            <a href="{{ route('users.ott') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
<i class="fas fa-clipboard-list mr-3 w-4 text-center text-yellow-500"></i> Task
            </a>
            @endcan
            @can('salesman-at-users')
            <a href="{{ route('users.at') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
<i class="fas fa-clipboard-list mr-3 w-4 text-center text-yellow-500"></i> Task
            </a>
            @endcan
          

        </div>
    </div>
</div>

<div x-data="{ open:false }" class="relative">
            <button @click="open = !open" 
    class="inline-flex items-center gap-2 px-2 py-2  hover:bg-blue-50    text-black ">
      <i class="fa-solid fa-user-gear text-blue-600 text-lg md:text-xl ml-4"></i>
    <span class="hidden md:block">Employee Menu</span>
    <i class="fa-solid fa-angle-down hidden md:block text-blue-600 text-sm md:text-lg"></i>
</button>
               <div x-show="open" @click.away="open = false"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95"
                     class="amazing-dropdown absolute bg-black text-white right-0 mt-3 w-56 transform origin-top-right">
                    <div class="py-1 divide-y divide-dropdown-border-light dark:divide-gray-600">
                        <a href="{{ route('employee.details.view') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
    <i class="fas fa-user-circle mr-3 w-4 text-center text-blue-500"></i>Your Profile
</a>

<a href="{{ route('targets.my') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
    <i class="fas fa-bullseye mr-3 w-4 text-center text-green-500"></i>Monthly Targets
</a>

<a href="{{ route('salesman-tasks.my-tasks') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
    <i class="fas fa-clipboard-list mr-3 w-4 text-center text-yellow-500"></i>Daily Tasks
</a>

<a href="{{ route('evaluations.my') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
    <i class="fas fa-star mr-3 w-4 text-center text-purple-500"></i>My Evaluations
</a>

<a href="{{ route('designation_skills.my_designation') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
    <i class="fas fa-briefcase mr-3 w-4 text-center text-red-500"></i>My Designation
</a>

<a href="{{ route('attendances.my') }}" class="block px-4 py-2 text-sm text-text-color-light hover:bg-hover-bg-light">
    <i class="fas fa-calendar-check mr-3 w-4 text-center text-indigo-500"></i>My Attendance
</a>

                        <div>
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
              <!-- Pages Dropdown -->
             <button @click="asideOpen = true"
                class="flex items-center gap-0 md:gap-3 group transition-all hover:scale-[1.02]">
                <div class="relative">
                  <img src="{{ Auth::user()->employeeDetail ? asset('storage/' . Auth::user()->employeeDetail->employee_image_path) : asset('images/default-user.png') }}"
                      alt="Profile"
                      class="w-11 h-11 rounded-full object-cover border-2 border-blue-600 shadow-[0_2px_10px_rgba(0,0,0,0.15)] group-hover:shadow-[0_4px_16px_rgba(99,102,241,0.4)] transition">
                  <span class="absolute bottom-0 right-0 w-3 h-3 rounded-full bg-green-500 border-2 border-white"></span>
                </div>
                <div class="hidden sm:flex flex-col items-start leading-tight">
                  <span class="font-semibold text-slate-800">{{ Auth::user()->name }}</span>
                
                </div>
              </button>

              <!-- More Menu -->
              

              <!-- Profile Button -->
             
            </div>
          </div>
        </div>
      </header>


      <!-- ===== MAIN CONTENT ===== -->
      <main class="p-4 ">
        <div class=" text-slate-600 font-poppins text-xl  mt-10"> @yield('content')</div>
      </main>

      <!-- ===== PROFILE SLIDE PANEL ===== -->
    <!-- === MODERN PROFILE ASIDE (Glassmorphic, Auto Height) === -->
<aside 
  x-show="asideOpen" 
  x-transition 
  class="fixed right-6 top-20 z-40 w-80 md:w-96 bg-white/40 backdrop-blur-2xl border border-white/60 rounded-3xl shadow-[0_8px_32px_rgba(0,0,0,0.15)] overflow-hidden p-6 transition-all duration-500 ease-in-out"
  style="max-height: calc(100vh - 5rem);">
  
  <!-- PROFILE HEADER -->
  <div class="flex  items-start justify-between mb-6">
    <div class="flex-col md:flex items-center gap-4">
      <div class="relative group">
        <div class="p-[3px] bg-transparent md:bg-gradient-to-br from-indigo-600 to-sky-400 rounded-full transition-transform group-hover:scale-105">
          <img src="{{ Auth::user()->employeeDetail ? asset('storage/' . Auth::user()->employeeDetail->employee_image_path) : asset('images/default-user.png') }}"
               alt="Profile"
               class="w-20 h-20 rounded-full object-cover border-4 border-white shadow-md">
        </div>
        <span class="absolute bottom-1 right-1 w-4 h-4 bg-green-500 border-2 border-white rounded-full"></span>
      </div>
      <div>
        <div class="text-xl font-bold text-slate-800">{{ Auth::user()->name }}</div>
        <div class="text-sm text-indigo-500 font-medium">{{ Auth::user()->employeeDetail->department ?? 'General Employee' }}</div>
        <div class="text-xs text-slate-500">{{ Auth::user()->email }}</div>
      </div>
    </div>
    <button @click="asideOpen=false" class="p-2 rounded-full hover:bg-white/30 transition">
      <i class="fa-solid fa-xmark text-slate-700"></i>
    </button>
  </div>

  <!-- CONTACT INFO -->
  <div class="space-y-3 bg-white/70 p-5 rounded-2xl border border-white/70 shadow-inner">
    <h4 class="text-xs font-semibold uppercase text-slate-500 tracking-wider mb-2">Contact Info</h4>

    <div class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/90 transition">
      <i class="fa-solid fa-envelope text-lg text-indigo-500"></i>
      <span class="truncate text-slate-800">{{ Auth::user()->email }}</span>
    </div>

    <div class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/90 transition">
      <i class="fa-solid fa-location-dot text-lg text-indigo-500"></i>
      <span class="truncate text-slate-800">{{ Auth::user()->employeeDetail->address ?? 'Location not set' }}</span>
    </div>

    <div class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/90 transition">
      <i class="fa-solid fa-phone-volume text-lg text-indigo-500"></i>
      <span class="truncate text-slate-800">{{ Auth::user()->employeeDetail->cell_number ?? 'N/A' }}</span>
    </div>
  </div>

  <!-- ACTION BUTTONS -->
  <div class="mt-6 space-y-3">
    <a href="{{ route('employee.image.edit') }}"
      class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl bg-gradient-to-r from-indigo-600 to-sky-500 text-white font-medium shadow-md hover:shadow-lg hover:scale-[1.02] transition">
      <i class="fa-solid fa-camera"></i> Change Profile Photo
    </a>
    
    <div>
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit"
        class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl bg-red-500/90 hover:bg-red-600 text-white font-medium shadow-md hover:shadow-lg hover:scale-[1.02] transition">
        <i class="fa-solid fa-right-from-bracket"></i> Logout
    </button>
</form>

</div>


  
  </div>
</aside>


    </div>

    <!-- Overlay for mobile -->
    <div x-show="mobileOpen" @click="closeMobile()" x-transition class="fixed inset-0 bg-black/40 z-30 lg:hidden"></div>
  </div>

  <script>
    
  </script>
  @include('chatbot')
</body>
</html>
