<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>synergyflow</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<style>
  /* ===============================
     ROOT VARIABLES
  =============================== */
  :root {
    --primary-color: #3498db;
    --secondary-color: #2c3e50;
    --accent-color: #e74c3c;
    --light-bg: #f8f9fa;
    --card-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  }

  /* ===============================
     BASE RESET
  =============================== */
  html, body {
    height: 100%;
    margin: 0;
    padding: 0;
    background: #f8fafc;
    font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, system-ui, -apple-system, sans-serif;
    color: var(--secondary-color);
  }

  /* ===============================
     LAYOUT STRUCTURE
  =============================== */
  .layout {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
  }

  /* Header (fixed top) */
  header {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    height: 64px;
    z-index: 40;
    background: transparent;
  }

  /* Main wrapper below header */
  .content-wrapper {
    display: flex;
    margin-top: 64px;
    width: 100%;
    box-sizing: border-box;
  }

  /* ===============================
     SIDEBAR (LEFT)
  =============================== */
  @media (max-width: 1024px) {
    .sidebar {
      position: fixed;
      left: -260px;
      top: 64px;
      z-index: 50;
      height: calc(100vh - 64px);
    }

    .sidebar.active {
      left: 0;
    }

    .mobile-menu-toggle {
      display: block;
    }

    .sidebar-overlay {
      display: none;
      position: fixed;
      top: 64px;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.5);
      z-index: 40;
    }

    .sidebar-overlay.active {
      display: block;
    }
  }

  /* ===============================
     RIGHT PROFILE (STICKY SIDEBAR)
  =============================== */
  .right-profile {
    display: none;
  }
  /* ===============================
    main content area
  =============================== */
    .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }
        
        .header-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
            margin-bottom: 2rem;
            padding: 2rem;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .page-title {
            font-size: 1.875rem;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        @media screen and (max-width:500px){
              .page-title {
            font-size: 18px;
           
        }
        }
        .page-subtitle {
            color: #64748b;
            font-size: 1.1rem;
            margin: 0.5rem 0 0 0;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
            text-align: center;
        }
        
        .stat-icon {
            width: 48px;
            height: 48px;
            background: #1e40af;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            color: white;
            font-size: 1.25rem;
        }
        
        .stat-number {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.25rem;
        }
        
        .stat-label {
            font-size: 0.875rem;
            color: #64748b;
            font-weight: 500;
        }
        
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 1.5rem;
        }
        
        .project-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
            overflow: hidden;
            text-decoration: none;
            color: inherit;
        }
        
        .project-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            border-color: #1e40af;
        }
        
        .project-header {
            background: linear-gradient(135deg, #1e40af, #1e3a8a);
            color: white;
            padding: 1.5rem;
            position: relative;
            overflow: hidden;
        }
        
        .project-header::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            transform: translate(30px, -30px);
        }
        
        .project-icon {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            margin-bottom: 1rem;
        }
        
        .project-name {
            font-size: 1.25rem;
            font-weight: 600;
            margin: 0 0 0.5rem 0;
        }
        
        .project-status {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255, 255, 255, 0.2);
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .project-body {
            padding: 1.5rem;
        }
        
        .project-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .invoice-count {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #64748b;
            font-size: 0.9rem;
        }
        
        .invoice-count i {
            color: #1e40af;
        }
        
        .last-updated {
            color: #94a3b8;
            font-size: 0.8rem;
        }
        
        .project-actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 6px;
            font-weight: 500;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
        }
        
        .btn-primary {
            background: #1e40af;
            color: white;
            flex: 1;
            justify-content: center;
        }
        
        .btn-primary:hover {
            background: #1e3a8a;
        }
        
        .empty-state {
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
            padding: 4rem 2rem;
            text-align: center;
        }
        
        .empty-icon {
            font-size: 4rem;
            color: #cbd5e1;
            margin-bottom: 1.5rem;
        }
        
        .empty-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
        }
        
        .empty-description {
            color: #6b7280;
            margin-bottom: 2rem;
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
        }
        
        .back-btn:hover {
            background: #f9fafb;
            border-color: #9ca3af;
        }
        
        @media (max-width: 768px) {
            .projects-grid {
                grid-template-columns: 1fr;
            }
            
            .header-content {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
  /* ===============================
     ANIMATIONS / ACCESSIBILITY
  =============================== */
  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .sr-only {
    position: absolute !important;
    width: 1px; height: 1px;
    padding: 0; margin: -1px;
    overflow: hidden; clip: rect(0,0,0,0);
    white-space: nowrap; border: 0;
  }

  /* ===============================
     RESPONSIVE FIXES
  =============================== */
  @media (max-width: 1024px) {
    .sidebar {
      left: -260px;
      position: fixed;
      top: 64px;
      height: calc(100vh - 64px);
    }
    .sidebar.active { left: 0; }
    .sidebar-overlay.active { display: block; }
  }

  @media (max-width: 640px) {
    .sidebar { width: 220px; left: -220px; }
    .sidebar.active { left: 0; }
  }
</style>

</head>
<body>
    @extends('employeeheader')

@section('title', 'Employee Dashboard - syergyflow ')

@section('content')

<div class="layout">


      
      <main class="flex-1 ">
        <!-- Add your page content here -->
          <div class="dashboard-container">
      

        <!-- Header -->
        <div class="header-card">
            <div class="header-content">
                <div>
                    <h1 class="page-title">
                        <i class="fas fa-file-invoice"></i>
                        My Invoice History
                    </h1>
                    <p class="page-subtitle">View and manage your project invoices</p>
                </div>
            </div>
        </div>

        

        @if($projects->count())
            <!-- Projects Grid -->
            <div class="projects-grid">
                @foreach($projects as $project)
                    <a href="{{ route('invoices.myProjectInvoices', $project->project_name) }}" class="project-card">
                        <div class="project-header">
                            <div class="project-icon">
                                <i class="fas fa-project-diagram"></i>
                            </div>
                            <h3 class="project-name">{{ $project->project_name }}</h3>
                            <span class="project-status">
                                <i class="fas fa-circle" style="font-size: 6px;"></i>
                                Active Project
                            </span>
                        </div>
                        <div class="project-body">
                            <div class="project-meta">
                             
                                <div class="last-updated">
                                    Updated recently
                                </div>
                            </div>
                            <div class="project-actions">
                                <span class="btn btn-primary">
                                    <i class="fas fa-eye"></i>
                                    View Invoices
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-file-invoice"></i>
                </div>
                <h3 class="empty-title">No Invoices Found</h3>
                <p class="empty-description">
                    You don't have any invoices in your history yet. Invoices will appear here once they are generated for your projects.
                </p>
                <a href="{{ route('invoices.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i>
                    Create Your First Invoice
                </a>
            </div>
        @endif
    </div>

    <script>
        // Add hover animations
        document.addEventListener('DOMContentLoaded', function() {
            const projectCards = document.querySelectorAll('.project-card');
            
            projectCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-4px)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });

            // Add loading animation
            const cards = document.querySelectorAll('.project-card');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
                card.classList.add('animate-fade-in');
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
      </main>

     
    </div>

  

  <!-- Sidebar Toggle Script -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const menuToggle = document.querySelector('.mobile-menu-toggle');
      const sidebar = document.querySelector('.sidebar');
      const overlay = document.querySelector('.sidebar-overlay');

      function toggleSidebar() {
        sidebar.classList.toggle('active');
        overlay.classList.toggle('active');
        document.body.style.overflow = sidebar.classList.contains('active') ? 'hidden' : '';
      }

      menuToggle.addEventListener('click', toggleSidebar);
      overlay.addEventListener('click', toggleSidebar);
    });
  </script>
    

@endsection
  
</body>
</html>




