<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Salary Slips - syergyflow </title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

   <style>
/* ===== Global Styles ===== */
body {
  background: #f8fafc;
  font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
  margin: 0;
  padding: 0;
}

/* ===== Layout ===== */
.layout {
  display: flex;
  flex-direction: column;
  min-height: 100vh;
}

.content-wrapper {
  display: flex;
  justify-content: center; /* Centers main content between menu & profile */
  align-items: flex-start;
  flex: 1;
  min-height: 0;
  overflow: hidden;
  position: relative;
  gap: 2rem; /* Space between sidebar, content, and profile */
  padding-top: 4rem; /* Matches header height */
}

/* Sidebar */
.sidebar {
  width: 260px;
  flex-shrink: 0;
}

/* Main Content (centered) */
.main-content {
  flex: 1;
  max-width: 700px;
  padding: 2rem;
  background: #f8fafc;
  overflow-y: auto;
  margin: 0 auto;
}

/* Right Profile */


/* Header */
header {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  height: 64px;
  z-index: 40;
}

.header-content {
  max-width: 100%;
  margin: 0 auto;
  padding: 0 1rem;
}

/* Mobile Styles */
.mobile-menu-toggle {
  display: none;
}

@media (max-width: 1024px) {
  .content-wrapper {
    flex-direction: column;
    gap: 0;
    padding-top: 4rem;
  }

  .sidebar {
    position: fixed;
    left: -260px;
    top: 64px;
    z-index: 50;
    height: calc(100vh - 64px);
    transition: left 0.3s ease;
  }

  .sidebar.active {
    left: 0;
  }

  .mobile-menu-toggle {
    display: block;
  }

  .main-content {
    max-width: 100%;
    padding: 1.5rem;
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

  .right-profile {
    display: none;
  }
}

/* ===== Verification Form Styles ===== */
.verification-container {
  max-width: 670px;
  width: 100%;
}

.verification-card {
  background: white;
  border-radius: 12px;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1),
              0 2px 4px -1px rgba(0, 0, 0, 0.06);
  border: 1px solid #e2e8f0;
  overflow: hidden;
}

.card-header {
  background: #1e40af;
  color: white;
  padding: 2rem;
  text-align: center;
  border-bottom: 1px solid #e2e8f0;
}

.header-content {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 1rem;
  margin-bottom: 0.5rem;
}

.card-icon {
  width: 50px;
  height: 50px;
  background: rgba(255, 255, 255, 0.2);
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.5rem;
}

.card-title {
  font-size: 1.5rem;
  font-weight: 600;
  margin: 0;
}

.card-subtitle {
  opacity: 0.9;
  font-size: 0.95rem;
  margin: 0;
  color: #dbeafe;
}

.card-body {
  padding: 2rem;
}

.form-group {
  margin-bottom: 1.5rem;
}

.form-label {
  display: block;
  font-weight: 600;
  color: #374151;
  margin-bottom: 0.5rem;
  font-size: 0.9rem;
}

.form-input {
  width: 100%;
  padding: 0.875rem 1rem;
  border: 1px solid #d1d5db;
  border-radius: 8px;
  font-size: 0.95rem;
  transition: all 0.2s;
  background: white;
}

.form-input:focus {
  outline: none;
  border-color: #1e40af;
  box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.1);
}

.form-select {
  appearance: none;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%236b7280' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 1rem center;
  background-size: 16px 12px;
  padding-right: 2.5rem;
}

.verify-btn {
  width: 100%;
  padding: 1rem 2rem;
  background: #059669;
  color: white;
  border: none;
  border-radius: 8px;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
  margin-top: 0.5rem;
}

.verify-btn:hover {
  background: #047857;
}

.company-info {
  text-align: center;
  margin-bottom: 1.5rem;
  padding-bottom: 1.5rem;
  border-bottom: 1px solid #e5e7eb;
}

.company-name {
  font-size: 1.25rem;
  font-weight: 700;
  color: #1e40af;
  margin-bottom: 0.25rem;
}

.company-tagline {
  color: #6b7280;
  font-size: 0.9rem;
  margin: 0;
}

.required-field {
  color: #dc2626;
  margin-left: 2px;
}

.input-hint {
  font-size: 0.8rem;
  color: #6b7280;
  margin-top: 0.25rem;
}
</style>

</head>
<body>
  <div class="layout">
    <!-- Header -->
    <header class="bg-blue-900 text-white flex items-center">
      <div class="header-content flex items-center justify-between w-full h-16">
        <button class="mobile-menu-toggle lg:hidden text-white text-2xl mr-4">
          <i class="fas fa-bars"></i>
        </button>
        <div class="flex-1">
          @include('employee.header')
        </div>
      </div>
    </header>

    <div class="content-wrapper  pt-16"> <!-- Added padding-top for header height -->
      <!-- Sidebar -->
      <aside class="sidebar">
        @include('employee.menu')
      </aside>

      <!-- Overlay for mobile -->
      <div class="sidebar-overlay"></div>

      <!-- Main Content -->
      <main class="main-content">
       <div class="verification-container">
        <div class="verification-card">
         

            <!-- Card Header -->
            <div class="card-header">
                <div class="header-content">
                    <div class="card-icon">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div>
                        <h1 class="card-title">Identity Verification</h1>
                        <p class="card-subtitle">Please provide your employee details</p>
                    </div>
                </div>
            </div>

            <!-- Card Body -->
            <div class="card-body">
                <form method="POST" action="{{ route('verify.store') }}">
                    @csrf
                    <input type="hidden" name="redirect" value="{{ $redirect }}">

                    <!-- Name Field -->
                    <div class="form-group">
                        <label class="form-label">
                            Full Name <span class="required-field">*</span>
                        </label>
                        <input 
                            type="text" 
                            name="name" 
                            class="form-input" 
                            placeholder="Enter your full name as per records"
                            required
                        >
                        <div class="input-hint">Enter your complete legal name</div>
                    </div>

                    <!-- Employee ID Field -->
                    <div class="form-group">
                        <label class="form-label">
                            Employee ID <span class="required-field">*</span>
                        </label>
                        <input 
                            type="text" 
                            name="employee_id" 
                            class="form-input" 
                            placeholder="Enter your employee identification number"
                            required
                        >
                        <div class="input-hint">Your unique employee identification number</div>
                    </div>

                    <!-- Department Field -->
                    <div class="form-group">
                        <label class="form-label">
                            Department <span class="required-field">*</span>
                        </label>
                        <select name="department" class="form-input form-select" required>
                            <option value="">Select your department</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept }}">{{ $dept }}</option>
                            @endforeach
                        </select>
                        <div class="input-hint">Choose your current department</div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="verify-btn">
                        <i class="fas fa-shield-check"></i>
                        Verify & Continue
                    </button>
                </form>
            </div>
        </div>
    </div>
      </main>

      <!-- Right Profile -->
      <aside class="right-profile hidden lg:block">
  <div class="mt-2 sticky top-6">
    @include('employee.profile')
  </div>
</aside>

    </div>
  </div>

   <script>
        // Form validation
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const inputs = form.querySelectorAll('input, select');
            
            // Real-time validation
            inputs.forEach(input => {
                input.addEventListener('blur', function() {
                    if (this.value.trim() === '' && this.hasAttribute('required')) {
                        this.style.borderColor = '#dc2626';
                    } else {
                        this.style.borderColor = '#059669';
                    }
                });
                
                input.addEventListener('input', function() {
                    if (this.value.trim() !== '') {
                        this.style.borderColor = '#059669';
                    } else {
                        this.style.borderColor = '#d1d5db';
                    }
                });
            });
            
            // Form submission validation
            form.addEventListener('submit', function(e) {
                let isValid = true;
                const requiredFields = form.querySelectorAll('[required]');
                
                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        isValid = false;
                        field.style.borderColor = '#dc2626';
                        field.focus();
                    }
                });
                
                if (!isValid) {
                    e.preventDefault();
                    alert('Please fill in all required fields marked with *');
                }
            });
        });
    </script>
</body>
</html>