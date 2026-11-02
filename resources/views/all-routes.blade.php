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

       

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

      
        

        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid #334155;
            text-align: center;
            background: rgba(15, 23, 42, 0.95);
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

        /* ========== STATS GRID ========== */
        

        .trend-up { color: var(--success); }
        .trend-down { color: var(--danger); }

        /* ========== QUICK ACTIONS ========== */
        .quick-actions {
            background: white;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            border: 1px solid #f1f5f9;
            padding: 1.75rem;
            margin-bottom: 2rem;
        }

        .section-title {
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .section-title i {
            color: var(--primary);
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1rem;
        }

        .action-btn {
            display: flex;
            align-items: center;
            gap: 0.875rem;
            padding: 1.25rem;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            text-decoration: none;
            color: #374151;
            transition: var(--transition);
            font-weight: 500;
        }

        .action-btn:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 15px -3px rgba(30, 64, 175, 0.3);
        }

        .action-btn i {
            font-size: 1.35rem;
        }

        /* ========== DEPARTMENT CARDS ========== */
        .department-stats {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .dept-stat-card {
            background: white;
            padding: 1.75rem;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            transition: var(--transition);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .dept-stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--primary-light));
        }

        .dept-stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .dept-icon {
            margin-bottom: 1rem;
        }

        .dept-icon i {
            font-size: 2.5rem;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .dept-name {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 0.25rem;
        }

        .dept-code {
            font-size: 0.875rem;
            color: #64748b;
            margin-bottom: 1rem;
        }

        .dept-count {
            display: inline-block;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            padding: 0.5rem 1.5rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.5rem;
            box-shadow: 0 4px 10px rgba(30, 64, 175, 0.3);
        }

        /* ========== FINANCIAL TABLE ========== */
        .financial-table-container {
            background: white;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .table-header {
            background: linear-gradient(90deg, var(--primary), var(--primary-light));
            color: white;
            padding: 1.5rem;
        }

        .table-header h4 {
            margin: 0;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .financial-table {
            width: 100%;
            border-collapse: collapse;
        }

        .financial-table thead {
            background: #f8fafc;
        }

        .financial-table th {
            padding: 1rem 1.25rem;
            text-align: left;
            font-weight: 700;
            color: var(--dark);
            border-bottom: 1px solid #e2e8f0;
        }

        .financial-table td {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid #f1f5f9;
        }

        .financial-table tbody tr {
            transition: var(--transition);
        }

        .financial-table tbody tr:hover {
            background: #f8fafc;
        }

        .profit-positive {
            color: var(--success);
            font-weight: 700;
        }

        .profit-negative {
            color: var(--danger);
            font-weight: 700;
        }
 .imageissue{
            display:none;
            
        }
        .badge-count {
            background: var(--primary-light);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.875rem;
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
   
@extends('dashboard-sidebar')

@section('title', 'Assign Knowledge of Skill - synergyflow Group')

@section('content')
        <!-- Main Content -->
            <!-- 🤖 AI Financial Executive Summary & Liquidity Warnings -->
            <div class="card mb-4 border-0 shadow-sm" style="border-radius: 16px; overflow: hidden; background: linear-gradient(135deg, #1f2937 0%, #111827 100%); color: white; border: 1px solid rgba(255, 255, 255, 0.08);">
                <div class="card-body p-4 sm:p-5">
                    <h4 class="card-title d-flex align-items-center gap-2 mb-3 font-semibold" style="color: #fbbf24; font-size: 1.4rem;">
                        <i class="fas fa-robot text-warning"></i> AI Financial Executive Summary
                    </h4>
                    <p class="card-text text-gray-300 mb-4" style="line-height: 1.7; font-size: 0.95rem; white-space: pre-line;">
                        {{ $financialSummary }}
                    </p>
                    
                    @if(count($liquidityAlerts) > 0)
                        <hr style="border-color: rgba(255,255,255,0.15); margin: 1.5rem 0;">
                        <h5 class="text-uppercase tracking-wider font-bold mb-3 flex items-center gap-2 text-danger animate-pulse" style="font-size: 0.85rem; color: #f87171;">
                            <i class="fas fa-exclamation-triangle"></i> Liquidity Burn Warnings
                        </h5>
                        <div class="space-y-3">
                            @foreach($liquidityAlerts as $alert)
                                <div class="p-3.5 rounded-xl border border-red-500/30 flex flex-col sm:flex-row justify-between gap-3 items-start sm:items-center" style="background: rgba(239, 68, 68, 0.15); margin-bottom: 12px;">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full flex items-center justify-center bg-red-500/20 text-red-300 font-bold border border-red-500/30">
                                            {{ $alert['code'] }}
                                        </div>
                                        <div>
                                            <div class="font-bold text-white">{{ $alert['name'] }} remaining balance: ₨ {{ number_format($alert['balance']) }}</div>
                                            <div class="text-xs text-gray-300">Daily Burn Velocity: ₨ {{ number_format($alert['burn_rate']) }}/day</div>
                                        </div>
                                    </div>
                                    <div class="text-end mt-2 sm:mt-0">
                                        <span class="badge bg-danger text-white text-uppercase px-3 py-1.5 font-bold" style="font-size: 0.75rem; border-radius: 8px;">
                                            {{ $alert['status'] }} depletion in {{ $alert['days_remaining'] }} days ({{ $alert['exhaustion_date'] }})
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <hr style="border-color: rgba(255,255,255,0.12); margin: 1.5rem 0;">
                        <p class="text-xs text-success mb-0 flex items-center gap-1.5 font-semibold">
                            <i class="fas fa-check-circle"></i> All department petty cash liquidities are projected to run safely through this month.
                        </p>
                    @endif
                </div>
            </div>

            <!-- 📄 Corporate Policy & Reading Auditing Section -->
            <div class="card mb-4 border-0 shadow-sm" style="border-radius: 16px; overflow: hidden; background: white; border: 1px solid #e2e8f0; margin-bottom: 24px;">
                <div class="card-header p-4" style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); color: white; display: flex; justify-content: space-between; align-items: center;">
                    <h4 style="margin: 0; font-size: 1.3rem; font-weight: 600; display: flex; align-items: center; gap: 8px; color: white;">
                        <i class="fas fa-user-shield"></i> Adaptive Policy Reading Compliance Audits
                    </h4>
                    <span class="badge {{ $complianceStats['variances'] > 0 ? 'bg-danger' : 'bg-success' }} text-white px-3 py-1.5 font-bold" style="font-size: 0.8rem; border-radius: 8px;">
                        {{ $complianceStats['variances'] }} Variances Flagged
                    </span>
                </div>
                <div class="card-body p-4">
                    <!-- Compliance Stats Grid -->
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 25px;">
                        <div style="background: #f8fafc; padding: 15px; border-radius: 12px; border-left: 4px solid #1e3a8a; text-align: center;">
                            <div style="color: #64748b; font-size: 0.85rem; font-weight: 600; text-transform: uppercase;">Total Audits Run</div>
                            <div style="font-size: 1.8rem; font-weight: 700; color: #1e293b; margin-top: 5px;">{{ $complianceStats['total'] }}</div>
                        </div>
                        <div style="background: #f8fafc; padding: 15px; border-radius: 12px; border-left: 4px solid #10b981; text-align: center;">
                            <div style="color: #64748b; font-size: 0.85rem; font-weight: 600; text-transform: uppercase;">Compliant Accesses</div>
                            <div style="font-size: 1.8rem; font-weight: 700; color: #10b981; margin-top: 5px;">{{ $complianceStats['compliant'] }}</div>
                        </div>
                        <div style="background: #fff8f8; padding: 15px; border-radius: 12px; border-left: 4px solid #ef4444; border: 1px solid #fee2e2; text-align: center;">
                            <div style="color: #b91c1c; font-size: 0.85rem; font-weight: 600; text-transform: uppercase;">Compliance Variances</div>
                            <div style="font-size: 1.8rem; font-weight: 700; color: #ef4444; margin-top: 5px;">{{ $complianceStats['variances'] }}</div>
                        </div>
                    </div>

                    <!-- Audit Trail Table -->
                    <div class="table-responsive">
                        <table class="financial-table" style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr style="background: #f1f5f9; text-align: left;">
                                    <th style="padding: 12px;">Employee</th>
                                    <th style="padding: 12px;">Policy Name</th>
                                    <th style="padding: 12px;">Dwell Time</th>
                                    <th style="padding: 12px;">Scroll Depth</th>
                                    <th style="padding: 12px;">Status</th>
                                    <th style="padding: 12px;">Variance Details</th>
                                    <th style="padding: 12px;">Timestamp</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($complianceVariances as $variance)
                                <tr style="border-bottom: 1px solid #e2e8f0; background: {{ $variance->status == 'variance' ? '#fff5f5' : 'transparent' }};">
                                    <td style="padding: 12px; font-weight: 600; color: #334155;">
                                        {{ $variance->user->employeeDetail->employee_name ?? $variance->user->name }}
                                        <div style="font-size: 0.75rem; color: #64748b; font-weight: 400;">
                                            {{ $variance->user->employeeDetail->department ?? 'N/A' }}
                                        </div>
                                    </td>
                                    <td style="padding: 12px; color: #475569;">{{ $variance->policy_name }}</td>
                                    <td style="padding: 12px; font-weight: 600; color: {{ $variance->time_spent_seconds >= 15 ? '#16a34a' : '#dc2626' }};">
                                        {{ $variance->time_spent_seconds }}s
                                    </td>
                                    <td style="padding: 12px; font-weight: 600; color: {{ $variance->scrolled_percentage >= 85 ? '#16a34a' : '#c2410c' }};">
                                        {{ $variance->scrolled_percentage }}%
                                    </td>
                                    <td style="padding: 12px;">
                                        @if($variance->status == 'variance')
                                            <span style="background: #fee2e2; color: #991b1b; padding: 4px 10px; border-radius: 6px; font-size: 0.75rem; font-weight: 700; border: 1px solid #fca5a5; display: inline-block;">
                                                ⚠️ VARIANCE
                                            </span>
                                        @else
                                            <span style="background: #dcfce7; color: #166534; padding: 4px 10px; border-radius: 6px; font-size: 0.75rem; font-weight: 700; border: 1px solid #86efac; display: inline-block;">
                                                ✔ COMPLIANT
                                            </span>
                                        @endif
                                    </td>
                                    <td style="padding: 12px; color: #b91c1c; font-size: 0.85rem; font-weight: 500; max-width: 250px;">
                                        {{ $variance->variance_reason ?? '-' }}
                                    </td>
                                    <td style="padding: 12px; text-align: left; color: #64748b; font-size: 0.8rem;">
                                        {{ $variance->created_at->format('M d, Y h:i A') }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" style="padding: 20px; text-align: center; color: #64748b;">
                                        No reading compliance audits logged.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="financial-table-container">
                <div class="table-header">
                    <h4><i class="fas fa-chart-pie"></i> Department Financial Overview</h4>
                </div>
                <div class="table-responsive">
                    <table class="financial-table">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Department</th>
                                <th>Employees</th>
                                <th>Purchase Orders (₨)</th>
                                <th>Expenses (₨)</th>
                                <th>Invoices (₨)</th>
                                <th>Profit / Loss (₨)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($deptStats as $dept)
                            <tr>
                                <td><strong>{{ $dept['code'] }}</strong></td>
                                <td>{{ $dept['name'] }}</td>
                                <td><span class="badge-count">{{ $dept['employees'] }}</span></td>
                                <td>{{ number_format($dept['poAmount']) }}</td>
                                <td>{{ number_format($dept['expenseAmount']) }}</td>
                                <td>{{ number_format($dept['invoiceAmount']) }}</td>
                                <td class="{{ $dept['profitLoss'] >= 0 ? 'profit-positive' : 'profit-negative' }}">
                                    {{ number_format($dept['profitLoss']) }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot style="background: #f8fafc; font-weight: 700;">
                            <tr>
                                   <td >OG</td>
                                <td >OyaGroup</td>
                                <td><span class="badge-count">{{ $totalEmployees }}</span></td>
                                <td>{{ number_format($totalPO) }}</td>
                                <td>{{ number_format($totalExpense) }}</td>
                                <td>{{ number_format($totalInvoice) }}</td>
                                <td class="{{ $totalProfitLoss >= 0 ? 'profit-positive' : 'profit-negative' }}">
                                    {{ number_format($totalProfitLoss) }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <!-- Quick Actions -->
            <div class="quick-actions">
                <h2 class="section-title">
                    <i class="fas fa-bolt"></i>
                    Quick Actions
                </h2>
                <div class="actions-grid">
                    <a href="{{ route('users.create') }}" class="action-btn">
                        <i class="fas fa-user-plus"></i>
                        <span>Add New User</span>
                    </a>
                    <a href="{{ route('patty-cash.create') }}" class="action-btn">
                        <i class="fas fa-user-tie"></i>
                        <span>Create Employee</span>
                    </a>
                    <a href="{{ route('invoices.create') }}" class="action-btn">
                        <i class="fas fa-file-invoice"></i>
                        <span>Create Invoice</span>
                    </a>
                    <a href="{{ route('expenses.create') }}" class="action-btn">
                        <i class="fas fa-receipt"></i>
                        <span>Add Expense</span>
                    </a>
                </div>
            </div>

            <!-- Department Employee Count -->
       <div class="quick-actions flex ">
  <div class="flex w-full bg-red-900">
      <h2 class="section-title">
        <i class="fas fa-building"></i>
        Total Employee All Department
       <span class="badge-count">{{ $totalEmployees }}</span>
    </h2>
   
  </div>
    <div class="department-stats">
        @foreach($departments as $code => $name)
        <div class="dept-stat-card">
            <div class="dept-icon">
                <i class="fas fa-building"></i>
            </div>
            <div class="dept-name">{{ $name }}</div>
            <div class="dept-code">Code: {{ $code }}</div>
            <div class="dept-count">{{ $employeeCounts[$code] ?? 0 }}</div>
        </div>
        @endforeach
    </div>

    
    <div class="totals-section mt-6">
      
       
    </div>
</div>

            <!-- Financial Overview Table -->
           
        </div>
    @endsection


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
    
</body>
</html>