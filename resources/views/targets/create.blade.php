




<!DOCTYPE html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'syergyflow  Dashboard')</title>

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #3498db;
            --primary-dark: #2980b9;
            --secondary-color: #2c3e50;
            --success-color: #27ae60;
            --light-bg: #f8f9fa;
            --card-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            --border-radius: 10px;
        }
        
      
        
        .form-container {
            max-width: 1000px;
            margin: 0 auto;
        }
        
        .form-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            overflow: hidden;
            margin-bottom: 30px;
        }
        
        .form-header {
            background: linear-gradient(135deg, var(--secondary-color), #1a252f);
            color: white;
            padding: 20px 30px;
            position: relative;
        }
        
        .form-header h3 {
            margin: 0;
            font-weight: 600;
        }
        
        .form-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--success-color));
        }
        
        .form-body {
            padding: 30px;
        }
        
        .form-label {
            font-weight: 600;
            color: var(--secondary-color);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
        }
        
        .form-label i {
            margin-right: 8px;
            color: var(--primary-color);
        }
        
        .form-control, .form-select {
            border-radius: 8px;
            padding: 12px 15px;
            border: 1px solid #e1e5eb;
            transition: all 0.3s;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(52, 152, 219, 0.25);
        }
        
        .input-group {
            position: relative;
        }
        
        .input-group-text {
            background-color: #f8f9fa;
            border: 1px solid #e1e5eb;
            border-right: none;
            border-radius: 8px 0 0 8px;
        }
        
        .input-group .form-control {
            border-left: none;
            border-radius: 0 8px 8px 0;
        }
        
        .percentage-display {
            background-color: #f8f9fa;
            border: 1px solid #e1e5eb;
            border-radius: 8px;
            padding: 12px 15px;
            font-weight: 600;
            text-align: center;
            transition: all 0.3s;
        }
        
        .percentage-good {
            background-color: rgba(39, 174, 96, 0.1);
            color: var(--success-color);
            border-color: rgba(39, 174, 96, 0.3);
        }
        
        .percentage-average {
            background-color: rgba(243, 156, 18, 0.1);
            color: #f39c12;
            border-color: rgba(243, 156, 18, 0.3);
        }
        
        .percentage-poor {
            background-color: rgba(231, 76, 60, 0.1);
            color: #e74c3c;
            border-color: rgba(231, 76, 60, 0.3);
        }
        
        .progress-container {
            margin-top: 10px;
            display: none;
        }
        
        .progress {
            height: 8px;
            border-radius: 4px;
            background-color: #e9ecef;
            overflow: hidden;
        }
        
        .progress-bar {
            border-radius: 4px;
            transition: width 0.5s ease;
        }
        
        .btn-submit {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            border: none;
            border-radius: 8px;
            padding: 12px 30px;
            font-weight: 600;
            color: white;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
        }
        
        .form-section {
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eaeef2;
        }
        
        .form-section:last-child {
            border-bottom: none;
        }
        
        .section-title {
            font-size: 1.1rem;
            color: var(--secondary-color);
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid #eaeef2;
            display: flex;
            align-items: center;
        }
        
        .section-title i {
            margin-right: 10px;
            color: var(--primary-color);
        }
        
        .employee-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--primary-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 10px;
        }
        
        .employee-option {
            display: flex;
            align-items: center;
            padding: 8px 0;
        }
        
        @media (max-width: 768px) {
            .form-body {
                padding: 20px;
            }
            
            .form-header {
                padding: 15px 20px;
            }
        }
    </style>
</head>

@extends('dashboard-sidebar')

@section('title', 'Purchase Orders by Department')

@section('content')


 <div class="container form-container">
     <div class="form-card">
    <div class="form-header">
        <h3><i class="fas fa-bullseye me-2"></i>Assign Target to Employee</h3>
    </div>

    <div class="form-body">
        @include('ai-form-helper', ['formType' => 'target'])
        <form action="{{ route('targets.store') }}" method="POST">
            @csrf

            <!-- Employee Info -->
            <div class="form-section">
                <div class="section-title">
                    <i class="fas fa-user-circle"></i> Employee Information
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            <i class="fas fa-user-tie"></i> Select Employee *
                        </label>
                        <select name="employee_id" class="form-select" required>
                            <option value="">Select Employee</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            <i class="fas fa-building"></i> Division / Department *
                        </label>
                        <select name="division" class="form-select" required>
                            <option value="">Select Division</option>
                            <option value="OT">OT</option>
                            <option value="OTT">OTT</option>
                            <option value="OTC">OTC</option>
                            <option value="AT">AT</option>
                            <option value="OES">OES</option>
                            <option value="OG">OG</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Target Details -->
            <div class="form-section">
                <div class="section-title">
                    <i class="fas fa-chart-line"></i> Target Details
                </div>

                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label"><i class="fas fa-bullseye"></i> Total Target</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-hashtag"></i></span>
                            <input type="number" step="any" name="total_target" id="total_target" class="form-control" placeholder="e.g. 100000" required>
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label"><i class="fas fa-trophy"></i> Obtained Target</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-hashtag"></i></span>
                            <input type="number" step="any" name="obtain_target" id="obtain_target" class="form-control" placeholder="e.g. 75000" required>
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label"><i class="fas fa-ruler"></i> Unit</label>
                        <input type="text" name="unit" class="form-control" placeholder="PKR / USD / Student">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label"><i class="fas fa-percentage"></i> Achievement %</label>
                        <div id="percentage" class="percentage-display">0%</div>
                        <div class="progress-container mt-2" id="progressContainer">
                            <div class="progress">
                                <div id="progressBar" class="progress-bar bg-success" role="progressbar" style="width: 0%"></div>
                            </div>
                            <small class="text-muted mt-1 d-block text-center" id="progressText">0% Complete</small>
                        </div>
                    </div>
                </div>

                <!-- Start / End Dates -->
                <div class="row mt-3">
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><i class="fas fa-calendar-day"></i> Start Date *</label>
                        <input type="date" name="start_date" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><i class="fas fa-calendar-check"></i> End Date *</label>
                        <input type="date" name="end_date" class="form-control" required>
                    </div>
                </div>
            </div>

            <!-- Additional Info -->
            <div class="form-section">
                <div class="section-title">
                    <i class="fas fa-comment-dots"></i> Additional Information
                </div>

                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-sticky-note"></i> Comment / Remarks</label>
                    <textarea name="comment" class="form-control" rows="3" placeholder="Write comments or notes about this target assignment..."></textarea>
                </div>
            </div>

            <div class="d-flex justify-content-end mt-4">
                <button type="submit" class="btn btn-submit">
                    <i class="fas fa-save"></i> Save Target Assignment
                </button>
            </div>
        </form>
    </div>
</div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const totalTargetInput = document.getElementById('total_target');
            const obtainTargetInput = document.getElementById('obtain_target');
            const percentageDisplay = document.getElementById('percentage');
            const progressContainer = document.getElementById('progressContainer');
            const progressBar = document.getElementById('progressBar');
            const progressText = document.getElementById('progressText');
            
            // Calculate percentage when inputs change
            totalTargetInput.addEventListener('input', calculatePercentage);
            obtainTargetInput.addEventListener('input', calculatePercentage);
            
            function calculatePercentage() {
                const total = parseFloat(totalTargetInput.value);
                const obtain = parseFloat(obtainTargetInput.value);
                
                if (total > 0 && !isNaN(obtain)) {
                    const percent = (obtain / total) * 100;
                    const percentRounded = percent.toFixed(2);
                    
                    // Update percentage display
                    percentageDisplay.textContent = percentRounded + '%';
                    
                    // Update progress bar
                    progressBar.style.width = Math.min(percent, 100) + '%';
                    progressText.textContent = percentRounded + '% Complete';
                    
                    // Show progress container
                    progressContainer.style.display = 'block';
                    
                    // Set color based on percentage
                    if (percent >= 80) {
                        percentageDisplay.className = 'percentage-display percentage-good';
                        progressBar.className = 'progress-bar bg-success';
                    } else if (percent >= 50) {
                        percentageDisplay.className = 'percentage-display percentage-average';
                        progressBar.className = 'progress-bar bg-warning';
                    } else {
                        percentageDisplay.className = 'percentage-display percentage-poor';
                        progressBar.className = 'progress-bar bg-danger';
                    }
                } else {
                    percentageDisplay.textContent = '0%';
                    percentageDisplay.className = 'percentage-display';
                    progressContainer.style.display = 'none';
                }
            }
            
            // Initialize calculation on page load if values exist
            calculatePercentage();
        });
    </script>
@endsection




