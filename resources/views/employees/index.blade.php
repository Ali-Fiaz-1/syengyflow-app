@extends('dashboard-sidebar')

@section('title', 'Employee Dashboard - syergyflow ')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Departments - syergyflow </title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --primary: #1e40af;
            --primary-dark: #1e3a8a;
            --secondary: #64748b;
            --success: #059669;
            --bg: #f8fafc;
            --card-bg: #ffffff;
            --border: #e2e8f0;
            --text: #1e293b;
            --text-light: #64748b;
        }

        body {
            background: var(--bg);
            font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
            min-height: 100vh;
        }

        .departments-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-header {
            margin-bottom: 30px;
            text-align: center;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .section-subtitle {
            color: var(--text-light);
            font-size: 1.1rem;
            margin: 0;
        }

        .departments-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
            margin-top: 40px;
        }

        .department-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 30px 25px;
            text-align: center;
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
            position: relative;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .department-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--primary);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .department-card:hover {
            border-color: var(--primary);
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        .department-card:hover::before {
            transform: scaleX(1);
        }

        .department-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 1.8rem;
            transition: all 0.3s ease;
        }

        .department-card:hover .department-icon {
            transform: scale(1.1);
        }

        .department-card h4 {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--text);
            margin: 0 0 12px 0;
            transition: color 0.3s ease;
        }

        .department-card:hover h4 {
            color: var(--primary);
        }

        .department-stats {
            color: var(--text-light);
            font-size: 0.95rem;
            margin: 0 0 20px 0;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .department-stats i {
            color: var(--success);
        }

        .department-actions {
            margin-top: 15px;
            opacity: 0;
            transform: translateY(10px);
            transition: all 0.3s ease;
        }

        .department-card:hover .department-actions {
            opacity: 1;
            transform: translateY(0);
        }

        .view-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s ease;
        }
      .stat-icon {
            width: 50px;
            height: 50px;
            background: #1e40af;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            color: white;
            font-size: 1.3rem;
        }
        .view-btn:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
        }

        /* Department-specific colors */
        .department-card.hr .department-icon {
            background: linear-gradient(135deg, #ec4899, #be185d);
        }

        .department-card.hr::before {
            background: #ec4899;
        }

        .department-card.it .department-icon {
            background: linear-gradient(135deg, #06b6d4, #0891b2);
        }

        .department-card.it::before {
            background: #06b6d4;
        }

        .department-card.finance .department-icon {
            background: linear-gradient(135deg, #10b981, #059669);
        }

        .department-card.finance::before {
            background: #10b981;
        }

        .department-card.marketing .department-icon {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }

        .department-card.marketing::before {
            background: #f59e0b;
        }

        .department-card.operations .department-icon {
            background: linear-gradient(135deg, #8b5cf6, #7c3aed);
        }

        .department-card.operations::before {
            background: #8b5cf6;
        }

        .department-card.sales .department-icon {
            background: linear-gradient(135deg, #ef4444, #dc2626);
        }

        .department-card.sales::before {
            background: #ef4444;
        }

        /* Stats Overview */
        .stats-overview {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 20px;
            text-align: center;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 5px;
        }

        .stat-label {
            color: var(--text-light);
            font-size: 0.9rem;
            font-weight: 500;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .departments-grid {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 20px;
            }
            
            .section-title {
                font-size: 1.6rem;
            }
            
            .department-card {
                padding: 25px 20px;
            }
            
            .department-icon {
                width: 60px;
                height: 60px;
                font-size: 1.5rem;
            }
        }

        @media (max-width: 480px) {
            .departments-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-overview {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="departments-container">
        <!-- Header -->
        <div class="section-header">
            <h1 class="section-title">
                <i class="fas fa-sitemap"></i>
                Departments Overview
            </h1>
            <p class="section-subtitle">Manage and navigate through company departments</p>
        </div>

        <!-- Stats Overview -->
        <div class="stats-overview">
            <div class="stat-card">
                  <div class="stat-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="stat-number">{{ $employees->count() }}</div>
                <div class="stat-label">Total Departments</div>
            </div>
            <div class="stat-card">
                  <div class="stat-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="stat-number">
                    {{ $employees->sum(function($dept) { return $dept->count(); }) }}
                </div>
                <div class="stat-label">Total Employees</div>
            </div>
            
            <div class="stat-card">
                  <div class="stat-icon">
                    <i class="fas fa-building"></i>
                </div>
                <div class="stat-label">syergyflow </div>
            </div>
        </div>

        <!-- Departments Grid -->
        <div class="departments-grid">
            @foreach($employees as $department => $deptEmployees)
                @php
                    $deptClass = strtolower(str_replace(' ', '-', $department));
                    $deptClass = preg_replace('/[^a-z0-9-]/', '', $deptClass);
                @endphp
                
                <a href="{{ route('employees.byDepartment', $department) }}" class="department-card {{ $deptClass }}">
                    <div class="department-icon">
                        @if(str_contains(strtolower($department), 'hr'))
                            <i class="fas fa-users"></i>
                        @elseif(str_contains(strtolower($department), 'it'))
                            <i class="fas fa-laptop-code"></i>
                        @elseif(str_contains(strtolower($department), 'finance'))
                            <i class="fas fa-chart-line"></i>
                        @elseif(str_contains(strtolower($department), 'market'))
                            <i class="fas fa-bullhorn"></i>
                        @elseif(str_contains(strtolower($department), 'operation'))
                            <i class="fas fa-cogs"></i>
                        @elseif(str_contains(strtolower($department), 'sale'))
                            <i class="fas fa-handshake"></i>
                        @else
                            <i class="fas fa-building"></i>
                        @endif
                    </div>
                    
                    <h4>{{ $department }}</h4>
                    
                    <p class="department-stats">
                        <i class="fas fa-users"></i>
                        {{ $deptEmployees->count() }} employees
                    </p>
                    
                    <div class="department-actions">
                        <span class="view-btn">
                            <i class="fas fa-arrow-right"></i>
                            View Department
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    <script>
        // Add interactive functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Add click animation to department cards
            const departmentCards = document.querySelectorAll('.department-card');
            
            departmentCards.forEach(card => {
                card.addEventListener('click', function(e) {
                    // Add ripple effect
                    const ripple = document.createElement('span');
                    const rect = this.getBoundingClientRect();
                    const size = Math.max(rect.width, rect.height);
                    const x = e.clientX - rect.left - size / 2;
                    const y = e.clientY - rect.top - size / 2;
                    
                    ripple.style.cssText = `
                        position: absolute;
                        border-radius: 50%;
                        background: rgba(255, 255, 255, 0.6);
                        transform: scale(0);
                        animation: ripple 0.6s linear;
                        width: ${size}px;
                        height: ${size}px;
                        left: ${x}px;
                        top: ${y}px;
                    `;
                    
                    this.appendChild(ripple);
                    
                    setTimeout(() => {
                        ripple.remove();
                    }, 600);
                });
            });

            // Add staggered animation on load
            departmentCards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
            });
        });

        // Add CSS for ripple animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes ripple {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
            
            .department-card {
                animation: fadeInUp 0.6s ease-out both;
            }
            
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(20px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>

@endsection