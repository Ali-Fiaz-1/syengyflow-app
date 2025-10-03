@extends('layouts.app')

@section('content')
<div class="employee-details-portal">
    <!-- Dark/Light Mode Toggle -->
    <button class="theme-toggle" onclick="toggleTheme()">
        <i class="fas fa-moon"></i>
        <i class="fas fa-sun"></i>
    </button>

    <!-- Animated Gradient Background -->
    <div class="bg-gradient"></div>

    <!-- Main Content -->
    <div class="details-container">
        <div class="details-card">
            <!-- Header Section -->
            <div class="details-header">
                <div class="employee-badge">
                    <img src="{{ asset('storage/' . $employeeDetail->employee_image_path) }}" 
                         alt="Employee Image" 
                         class="profile-image">
                    <div class="badge-overlay">
                        <a href="{{ route('employee.image.edit') }}" class="edit-image-btn">
                            <i class="fas fa-camera"></i> Change Photo
                        </a>
                    </div>
                </div>
                <div class="employee-title">
                    <h1>{{ $employeeDetail->employee_name }}</h1>
                    <div class="department-tag">
                        <i class="fas fa-building"></i> {{ $employeeDetail->department }}
                    </div>
                    <div class="contact-info">
                        <i class="fas fa-phone"></i> {{ $employeeDetail->cell_number }}
                    </div>
                </div>
            </div>

            <!-- Main Content Sections -->
            <div class="details-content">
                <!-- Personal Information Section -->
                <div class="details-section">
                    <div class="section-header">
                        <i class="fas fa-user-circle"></i>
                        <h2>Personal Information</h2>
                    </div>
                    <div class="section-body">
                        <div class="document-grid">
                            <div class="document-card">
                                <div class="document-preview">
                                    <img src="{{ asset('storage/' . $employeeDetail->cnic_front_path) }}" 
                                         alt="CNIC Front" 
                                         class="document-image">
                                    <div class="document-overlay">CNIC Front</div>
                                </div>
                            </div>
                            <div class="document-card">
                                <div class="document-preview">
                                    <img src="{{ asset('storage/' . $employeeDetail->cnic_back_path) }}" 
                                         alt="CNIC Back" 
                                         class="document-image">
                                    <div class="document-overlay">CNIC Back</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Emergency Contact Section -->
                <div class="details-section">
                    <div class="section-header">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h2>Emergency Contact</h2>
                    </div>
                    <div class="section-body">
                        <div class="info-grid">
                            <div class="info-item">
                                <label>Contact Name</label>
                                <p>{{ $employeeDetail->emergency_contact_name }}</p>
                            </div>
                            <div class="info-item">
                                <label>Relationship</label>
                                <p>{{ $employeeDetail->emergency_relation }}</p>
                            </div>
                            <div class="info-item">
                                <label>Contact Number</label>
                                <p>{{ $employeeDetail->emergency_cell_number }}</p>
                            </div>
                        </div>
                        
                        <div class="document-grid">
                            <div class="document-card">
                                <div class="document-preview">
                                    <img src="{{ asset('storage/' . $employeeDetail->emergency_cnic_front_path) }}" 
                                         alt="Emergency CNIC Front" 
                                         class="document-image">
                                    <div class="document-overlay">Emergency CNIC Front</div>
                                </div>
                            </div>
                            <div class="document-card">
                                <div class="document-preview">
                                    <img src="{{ asset('storage/' . $employeeDetail->emergency_cnic_back_path) }}" 
                                         alt="Emergency CNIC Back" 
                                         class="document-image">
                                    <div class="document-overlay">Emergency CNIC Back</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bank Information Section -->
                <div class="details-section">
                    <div class="section-header">
                        <i class="fas fa-university"></i>
                        <h2>Bank Information</h2>
                    </div>
                    <div class="section-body">
                        <div class="info-grid bank-info">
                            <div class="info-item">
                                <label>Bank Name</label>
                                <p>{{ $employeeDetail->bank_name }}</p>
                            </div>
                            <div class="info-item">
                                <label>Account Title</label>
                                <p>{{ $employeeDetail->account_title }}</p>
                            </div>
                            <div class="info-item">
                                <label>Account Number</label>
                                <p>{{ $employeeDetail->account_number }}</p>
                            </div>
                            <div class="info-item">
                                <label>IBAN</label>
                                <p>{{ $employeeDetail->iban }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for Interactive Elements -->
<script>
    // Dark/Light Mode Toggle
    function toggleTheme() {
        document.body.classList.toggle('dark-mode');
        localStorage.setItem('theme', document.body.classList.contains('dark-mode') ? 'dark' : 'light');
    }

    // Check for saved theme preference
    if (localStorage.getItem('theme') === 'dark') {
        document.body.classList.add('dark-mode');
    }

    // Document image zoom on click
    document.querySelectorAll('.document-image').forEach(img => {
        img.addEventListener('click', function() {
            this.classList.toggle('zoomed');
        });
    });
</script>

<!-- CSS Styling -->
<style>
:root {
    --primary: #4361ee;
    --primary-dark: #3a56d4;
    --text: #2b2d42;
    --text-light: #8d99ae;
    --bg: #f8f9fa;
    --card-bg: rgba(255, 255, 255, 0.95);
    --border: #e9ecef;
    --error: #ef233c;
    --section-bg: rgba(67, 97, 238, 0.05);
}

.dark-mode {
    --primary: #4cc9f0;
    --primary-dark: #4895ef;
    --text: #f8f9fa;
    --text-light: #adb5bd;
    --bg: #121212;
    --card-bg: rgba(30, 30, 30, 0.95);
    --border: #333;
    --section-bg: rgba(76, 201, 240, 0.05);
}

/* Base Styles */
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: var(--bg);
    color: var(--text);
    transition: background 0.3s ease;
    line-height: 1.6;
}

.employee-details-portal {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
    padding: 2rem 0;
}

/* Animated Gradient Background */
.bg-gradient {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(-45deg, #4361ee, #3a0ca3, #7209b7, #f72585);
    background-size: 400% 400%;
    animation: gradient 15s ease infinite;
    opacity: 0.1;
    z-index: -1;
}

@keyframes gradient {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* Theme Toggle Button */
.theme-toggle {
    position: fixed;
    top: 20px;
    right: 20px;
    background: var(--card-bg);
    border: none;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    z-index: 100;
    transition: all 0.3s ease;
}

.theme-toggle i {
    position: absolute;
    transition: opacity 0.3s ease;
}

.theme-toggle .fa-sun {
    opacity: 0;
}

.dark-mode .theme-toggle .fa-moon {
    opacity: 0;
}

.dark-mode .theme-toggle .fa-sun {
    opacity: 1;
}

/* Details Container */
.details-container {
    width: 90%;
    max-width: 1200px;
}

.details-card {
    background: var(--card-bg);
    border-radius: 16px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
}

/* Header Section */
.details-header {
    display: flex;
    align-items: center;
    padding: 2rem;
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    position: relative;
}

.employee-badge {
    position: relative;
    margin-right: 2rem;
}

.profile-image {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid white;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}

.badge-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    text-align: center;
}

.edit-image-btn {
    background: rgba(255, 255, 255, 0.9);
    color: var(--primary-dark);
    padding: 0.3rem 0.8rem;
    border-radius: 20px;
    font-size: 0.8rem;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s ease;
}

.edit-image-btn:hover {
    background: white;
    transform: translateY(-2px);
}

.employee-title h1 {
    margin: 0;
    font-size: 1.8rem;
    font-weight: 600;
}

.department-tag {
    display: inline-block;
    background: rgba(255, 255, 255, 0.2);
    padding: 0.3rem 0.8rem;
    border-radius: 20px;
    margin: 0.5rem 0;
    font-size: 0.9rem;
}

.contact-info {
    font-size: 0.95rem;
    opacity: 0.9;
}

.contact-info i {
    margin-right: 0.5rem;
}

/* Details Content */
.details-content {
    padding: 2rem;
}

.details-section {
    margin-bottom: 2.5rem;
    background: var(--section-bg);
    border-radius: 12px;
    padding: 1.5rem;
    transition: transform 0.3s ease;
}

.details-section:hover {
    transform: translateY(-3px);
}

.section-header {
    display: flex;
    align-items: center;
    margin-bottom: 1.5rem;
    padding-bottom: 0.5rem;
    border-bottom: 1px solid var(--border);
}

.section-header i {
    font-size: 1.5rem;
    margin-right: 1rem;
    color: var(--primary);
}

.section-header h2 {
    font-size: 1.4rem;
    margin: 0;
}

/* Info Grid Layout */
.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-bottom: 1.5rem;
}

.info-item label {
    display: block;
    font-size: 0.85rem;
    color: var(--text-light);
    margin-bottom: 0.3rem;
}

.info-item p {
    margin: 0;
    font-size: 1rem;
    font-weight: 500;
}

.bank-info .info-item p {
    font-family: 'Courier New', monospace;
    background: rgba(0, 0, 0, 0.05);
    padding: 0.5rem;
    border-radius: 4px;
}

.dark-mode .bank-info .info-item p {
    background: rgba(255, 255, 255, 0.05);
}

/* Document Grid */
.document-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 1.5rem;
}

.document-card {
    position: relative;
    overflow: hidden;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.document-preview {
    position: relative;
    height: 180px;
    overflow: hidden;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.document-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
    cursor: pointer;
}

.document-image.zoomed {
    transform: scale(1.5);
    z-index: 100;
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) scale(2);
    max-width: 90vw;
    max-height: 90vh;
}

.document-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: rgba(0, 0, 0, 0.7);
    color: white;
    padding: 0.5rem;
    text-align: center;
    font-size: 0.9rem;
}

/* Responsive Design */
@media (max-width: 768px) {
    .details-header {
        flex-direction: column;
        text-align: center;
        padding: 1.5rem;
    }
    
    .employee-badge {
        margin-right: 0;
        margin-bottom: 1.5rem;
    }
    
    .details-content {
        padding: 1.5rem;
    }
    
    .info-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 576px) {
    .employee-details-portal {
        padding: 1rem 0;
    }
    
    .details-container {
        width: 95%;
    }
    
    .profile-image {
        width: 100px;
        height: 100px;
    }
    
    .employee-title h1 {
        font-size: 1.5rem;
    }
}
</style>
@endsection
<!-- Notification Icon -->

<script>
    // Function to update unread count
    function updateUnreadCount() {
        fetch('/messages/unread-count')
            .then(response => response.json())
            .then(data => {
                const badge = document.getElementById('unreadCount');
                badge.textContent = data.count;
                if (data.count > 0) {
                    badge.style.display = 'inline-block';
                } else {
                    badge.style.display = 'none';
                }
            });
    }

    // Update count on page load
    document.addEventListener('DOMContentLoaded', function() {
        updateUnreadCount();
        
        // Update count every 30 seconds (optional)
        setInterval(updateUnreadCount, 30000);
    });
</script>
<style>
    .notification-icon-container {
    position: relative;
    margin-right: 20px;
}

.notification-link {
    color: inherit;
    font-size: 1.2rem;
    position: relative;
}

.notification-badge {
    position: absolute;
    top: -5px;
    right: -10px;
    background: #ff4757;
    color: white;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.7rem;
    font-weight: bold;
}

/* Dark mode support */
@media (prefers-color-scheme: dark) {
    .notification-link {
        color: #f1f1f1;
    }
}
</style>