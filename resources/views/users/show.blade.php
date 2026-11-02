<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Details - {{ $user->name }} | syergyflow </title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background: #f8fafc;
            font-family: 'Inter', sans-serif;
        }
        
        .dashboard-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }
        
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1rem;
            background: white;
            color: #374151;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.875rem;
            margin-bottom: 1.5rem;
            transition: all 0.2s;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }
        
        .back-btn:hover {
            background: #f9fafb;
            border-color: #9ca3af;
            transform: translateX(-2px);
        }
        
        .main-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }
        
        .card-header {
            background: linear-gradient(135deg, #1e40af, #1e3a8a);
            color: white;
            padding: 1.5rem 2rem;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .card-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .card-body {
            padding: 2rem;
        }
        
        .user-profile {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid #f1f5f9;
        }
        
        .user-avatar {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #1e40af, #1e3a8a);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 2rem;
            box-shadow: 0 4px 6px rgba(30, 64, 175, 0.2);
        }
        
        .user-info h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e293b;
            margin: 0 0 0.25rem 0;
        }
        
        .user-info p {
            color: #6b7280;
            margin: 0;
            font-size: 0.95rem;
        }
        
        .details-grid {
            display: grid;
            gap: 1.5rem;
        }
        
        .detail-item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            padding: 1rem;
            background: #f8fafc;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }
        
        .detail-icon {
            width: 40px;
            height: 40px;
            background: #1e40af;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1rem;
            flex-shrink: 0;
        }
        
        .detail-content {
            flex: 1;
        }
        
        .detail-label {
            font-weight: 600;
            color: #374151;
            font-size: 0.875rem;
            margin-bottom: 0.25rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        
        .detail-value {
            color: #1e293b;
            font-size: 1rem;
            margin: 0;
        }
        
        .roles-container {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }
        
        .role-badge {
            background: linear-gradient(135deg, #059669, #047857);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
        }
        
        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e5e7eb;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #1e40af, #1e3a8a);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(30, 64, 175, 0.3);
        }
        
        .btn-secondary {
            background: #6b7280;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #4b5563;
            transform: translateY(-1px);
        }
        
        .empty-role {
            color: #9ca3af;
            font-style: italic;
        }
        
        @media (max-width: 640px) {
            .user-profile {
                flex-direction: column;
                text-align: center;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
   <div class="dashboard-container">
    <!-- Back Button -->
    <a href="{{ route('users.index') }}" class="back-btn">
        <i class="fas fa-arrow-left"></i>
        Back to Users
    </a>

    <!-- Main Card -->
    <div class="main-card">
        <div class="card-header">
            <h1 class="card-title">
                <i class="fas fa-user-circle"></i>
                User Details
            </h1>
        </div>

        <div class="card-body">
            <!-- User Profile Header -->
            <div class="user-profile">
                <div class="user-avatar">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div class="user-info">
                    <h2>{{ $user->name }}</h2>
                    <p>{{ $user->email }}</p>
                </div>
            </div>

            <!-- User Details -->
            <div class="details-grid">
                <!-- User ID -->
                <div class="detail-item">
                    <div class="detail-icon">
                        <i class="fas fa-id-card"></i>
                    </div>
                    <div class="detail-content">
                        <div class="detail-label">User ID</div>
                        <p class="detail-value">{{ $user->id }}</p>
                    </div>
                </div>

                <!-- Full Name -->
                <div class="detail-item">
                    <div class="detail-icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="detail-content">
                        <div class="detail-label">Full Name</div>
                        <p class="detail-value">{{ $user->name }}</p>
                    </div>
                </div>

                <!-- Email Address -->
                <div class="detail-item">
                    <div class="detail-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="detail-content">
                        <div class="detail-label">Email Address</div>
                        <p class="detail-value">{{ $user->email }}</p>
                    </div>
                </div>

                <!-- Phone Number -->
                <div class="detail-item">
                    <div class="detail-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="detail-content">
                        <div class="detail-label">Phone Number</div>
                        <p class="detail-value">
                            @if($user->phone)
                                {{ $user->phone }}
                            @else
                                <span class="empty-role">Not provided</span>
                            @endif
                        </p>
                    </div>
                </div>

                <!-- 🆕 Employee ID -->
                <div class="detail-item">
                    <div class="detail-icon">
                        <i class="fas fa-id-badge"></i>
                    </div>
                    <div class="detail-content">
                        <div class="detail-label">Employee ID</div>
                        <p class="detail-value">
                            {{ $user->employee_id ?? 'Not assigned' }}
                        </p>
                    </div>
                </div>

                <!-- 🆕 Division -->
                <div class="detail-item">
                    <div class="detail-icon">
                        <i class="fas fa-building"></i>
                    </div>
                    <div class="detail-content">
                        <div class="detail-label">Division</div>
                        <p class="detail-value">
                            {{ $user->division ?? 'Not assigned' }}
                        </p>
                    </div>
                </div>

                <!-- 🆕 Department -->
                <div class="detail-item">
                    <div class="detail-icon">
                        <i class="fas fa-sitemap"></i>
                    </div>
                    <div class="detail-content">
                        <div class="detail-label">Department</div>
                        <p class="detail-value">
                            {{ $user->department ?? 'Not assigned' }}
                        </p>
                    </div>
                </div>

                <!-- 🆕 Designation -->
                <div class="detail-item">
                    <div class="detail-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <div class="detail-content">
                        <div class="detail-label">Designation</div>
                        <p class="detail-value">
                            {{ $user->designation ?? 'Not assigned' }}
                        </p>
                    </div>
                </div>

                <!-- 🆕 Basic Salary -->
                <div class="detail-item">
                    <div class="detail-icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="detail-content">
                        <div class="detail-label">Basic Salary</div>
                        <p class="detail-value">
                            {{ $user->basic_salary ? number_format($user->basic_salary, 2) . ' PKR' : 'Not set' }}
                        </p>
                    </div>
                </div>

                <!-- 🆕 Mobile Allowance -->
                <div class="detail-item">
                    <div class="detail-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <div class="detail-content">
                        <div class="detail-label">Mobile Allowance</div>
                        <p class="detail-value">
                            {{ $user->mobile_allowance ? number_format($user->mobile_allowance, 2) . ' PKR' : 'Not set' }}
                        </p>
                    </div>
                </div>

                <!-- User Roles -->
                <div class="detail-item">
                    <div class="detail-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div class="detail-content">
                        <div class="detail-label">User Roles</div>
                        <div class="roles-container">
                            @forelse($user->getRoleNames() as $role)
                                <span class="role-badge">
                                    <i class="fas fa-user-shield"></i> {{ $role }}
                                </span>
                            @empty
                                <span class="empty-role">No roles assigned</span>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="action-buttons">
                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-primary">
                    <i class="fas fa-edit"></i> Edit User
                </a>
                <a href="{{ route('users.index') }}" class="btn btn-secondary">
                    <i class="fas fa-users"></i> Back to Users List
                </a>
            </div>
        </div>
    </div>
</div>


    <script>
        // Add subtle animations
        document.addEventListener('DOMContentLoaded', function() {
            const detailItems = document.querySelectorAll('.detail-item');
            
            detailItems.forEach((item, index) => {
                item.style.animationDelay = `${index * 0.1}s`;
                item.classList.add('animate-fade-in');
            });
        });

        // Add CSS animation
        const style = document.createElement('style');
        style.textContent = `
            .animate-fade-in {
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