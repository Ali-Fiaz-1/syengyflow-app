<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>syergyflow  - Expense Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
 <style>
        :root {
            --primary: #3498db;
            --primary-dark: #2980b9;
            --secondary: #6c757d;
            --light: #f8f9fa;
            --dark: #343a40;
            --success: #28a745;
            --border-radius: 10px;
            --box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }
        
        body {
            
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            padding: 20px 0;
            color: var(--dark);
        }
        
        .card {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            overflow: hidden;
            transition: var(--transition);
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            font-weight: 600;
            font-size: 1.25rem;
            padding: 1.25rem 1.5rem;
            border-bottom: none;
            text-align: center;
        }
        
        .card-body {
            padding: 2rem;
        }
        
        .profile-image-container {
            position: relative;
            display: inline-block;
            margin-bottom: 1.5rem;
        }
        
        .profile-image {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: var(--transition);
        }
        
        .profile-image:hover {
            transform: scale(1.03);
        }
        
        .image-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 8px;
            text-align: center;
            font-size: 0.85rem;
            border-bottom-left-radius: 90px;
            border-bottom-right-radius: 90px;
        }
        
        .form-label {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.75rem;
        }
        
        .file-input-container {
            position: relative;
            margin-bottom: 1.5rem;
        }
        
        .file-input {
            width: 100%;
            height: 50px;
            opacity: 0;
            position: absolute;
            top: 0;
            left: 0;
            z-index: 2;
            cursor: pointer;
        }
        
        .file-input-label {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.75rem 1rem;
            background-color: white;
            border: 2px dashed #ced4da;
            border-radius: var(--border-radius);
            color: #6c757d;
            transition: var(--transition);
            height: 50px;
        }
        
        .file-input-label:hover {
            border-color: var(--primary);
            color: var(--primary);
        }
        
        .file-input-label i {
            font-size: 1.25rem;
        }
        
        .file-name {
            font-size: 0.9rem;
            color: var(--dark);
            margin-top: 0.5rem;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            padding: 0.75rem 2rem;
            font-weight: 600;
            border-radius: 50px;
            transition: var(--transition);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
        }
        
        .btn-secondary {
            background: white;
            color: var(--secondary);
            border: 2px solid var(--secondary);
            padding: 0.75rem 2rem;
            font-weight: 600;
            border-radius: 50px;
            transition: var(--transition);
        }
        
        .btn-secondary:hover {
            background: var(--light);
            transform: translateY(-2px);
        }
        
        .action-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        
        .requirements {
            background-color: #f8f9fa;
            border-left: 4px solid var(--primary);
            padding: 1rem;
            border-radius: 0 var(--border-radius) var(--border-radius) 0;
            margin-top: 1.5rem;
            font-size: 0.9rem;
        }
        
        .requirements h6 {
            color: var(--dark);
            margin-bottom: 0.5rem;
        }
        
        .requirements ul {
            margin-bottom: 0;
            padding-left: 1.2rem;
        }
        
        .requirements li {
            margin-bottom: 0.25rem;
        }
        
        @media (max-width: 768px) {
            .card-body {
                padding: 1.5rem;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn-primary, .btn-secondary {
                width: 100%;
            }
        }
        
        .form-control-file {
            padding: 0.75rem;
            border: 1px solid #ced4da;
            border-radius: var(--border-radius);
            transition: var(--transition);
        }
        
        .form-control-file:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }
        
        .is-invalid {
            border-color: #dc3545 !important;
        }
        
        .invalid-feedback {
            display: block;
            width: 100%;
            margin-top: 0.25rem;
            font-size: 0.875rem;
            color: #dc3545;
        }
    </style>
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


   ===============================
     MAIN CONTENT AREA
  =============================== */
 .main-content {
  flex: 1;
  padding: 2rem;
  background: #f8fafc;
  overflow-y: auto;
  margin: 0 auto;
  max-width: 100%;
    padding: 1.5rem;
  }


</style>
</head>
<body>
    <!-- Alert Container for displaying messages -->
   
@extends('employeeheader')
@section('title', 'Employee Dashboard - syergyflow ')

@section('content')
<div class="layout">
   
      <!-- ✅ Empty main area for your future content -->
      <main class="">
        <!-- Add your page content here -->
          <!-- Your invoice card and all form content -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-camera me-2"></i>Update Employee Image
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('employee.image.update') }}" enctype="multipart/form-data" id="imageForm">
                            @csrf

                            <!-- Current Image Display -->
                            <div class="form-group row">
                                <div class="col-md-12 text-center mb-4">
                                    <div class="profile-image-container">
                                        <img src="{{ asset('storage/' . $employeeDetail->employee_image_path) }}" 
                                             alt="Current Employee Image" 
                                             class="profile-image"
                                             id="currentImage">
                                        <div class="image-overlay">
                                            Current Profile Image
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- File Input -->
                            <div class="form-group row">
                                <label for="employee_image" class="col-md-4 col-form-label text-md-right form-label">New Image</label>
                                <div class="col-md-6">
                                    <div class="file-input-container">
                                        <input id="employee_image" 
                                               type="file" 
                                               class="form-control-file file-input @error('employee_image') is-invalid @enderror" 
                                               name="employee_image" 
                                               accept="image/*"
                                               required>
                                        <div class="file-input-label">
                                            <span id="file-label-text">Choose an image file</span>
                                            <i class="fas fa-cloud-upload-alt"></i>
                                        </div>
                                    </div>
                                    <div class="file-name" id="file-name"></div>
                                    
                                    @error('employee_image')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="form-group row mb-0 flex justify-content-center">
                                <div class="col-md-6 flex offset-md-4">
                                    <div class="action-buttons">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Update Image
                                        </button>
                                      
                                    </div>
                                </div>
                            </div>
                        </form>
                        
                        <!-- Requirements -->
                        <div class="requirements mt-4">
                            <h6><i class="fas fa-info-circle me-2"></i>Image Requirements</h6>
                            <ul>
                                <li>File format: JPG, PNG, or GIF</li>
                                <li>Maximum file size: 5MB</li>
                                <li>Recommended dimensions: 500x500 pixels</li>
                                <li>Image should be clear and professional</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
      </main>

 
    </div>
@endsection


    <!-- Overlay for mobile -->
    <div class="sidebar-overlay"></div>
  </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

 <script>
        document.addEventListener('DOMContentLoaded', function() {
            const fileInput = document.getElementById('employee_image');
            const fileName = document.getElementById('file-name');
            const fileLabelText = document.getElementById('file-label-text');
            
            // File input change event
            fileInput.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    const file = this.files[0];
                    fileName.textContent = `Selected: ${file.name}`;
                    fileLabelText.textContent = 'Change file';
                    
                    // Remove invalid styling if file is selected
                    if (fileInput.classList.contains('is-invalid')) {
                        fileInput.classList.remove('is-invalid');
                    }
                } else {
                    fileName.textContent = '';
                    fileLabelText.textContent = 'Choose an image file';
                }
            });
            
            // Form submission validation
            const form = document.getElementById('imageForm');
            form.addEventListener('submit', function(e) {
                if (!fileInput.files || !fileInput.files[0]) {
                    e.preventDefault();
                    fileInput.classList.add('is-invalid');
                    fileLabelText.textContent = 'Please select a file';
                    fileLabelText.style.color = '#dc3545';
                }
            });
        });
    </script>


</body>
</html>

