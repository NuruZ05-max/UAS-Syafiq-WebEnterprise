@extends('layouts.app')

@section('title', 'Jurnal Tidur Report - Sleepy Panda')

@section('styles')
<style>
    .page-title {
        text-align: center;
        font-size: 1.5rem;
        font-weight: 600;
        color: #fff;
        margin-bottom: 30px;
    }
    
    /* View Selector Dropdown */
    .view-selector-wrapper {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 20px;
    }
    
    .view-selector {
        background: #252a3e;
        border: 1px solid #343a50;
        border-radius: 8px;
        padding: 10px 20px;
        color: #fff;
        font-size: 1rem;
        font-weight: 500;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 150px;
        justify-content: space-between;
    }
    
    .view-selector:hover {
        border-color: #5865f2;
    }
    
    .view-selector i {
        font-size: 0.8rem;
    }
    
    .dropdown-menu-custom {
        background: #252a3e;
        border: 1px solid #343a50;
        border-radius: 8px;
        overflow: hidden;
        position: absolute;
        right: 0;
        top: 100%;
        margin-top: 5px;
        z-index: 100;
        display: none;
    }
    
    .dropdown-menu-custom.show {
        display: block;
    }
    
    .dropdown-item-custom {
        padding: 10px 20px;
        color: #8b92a8;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .dropdown-item-custom:hover {
        background: #343a50;
        color: #fff;
    }
    
    .dropdown-item-custom.active {
        background: #5865f2;
        color: #fff;
    }
    
    /* Stats Cards */
    .stats-panel {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    
    .journal-card {
        background: #252a3e;
        border: 1px solid #343a50;
        border-radius: 12px;
        padding: 20px;
    }
    
    .journal-card-header {
        text-align: center;
        font-size: 0.9rem;
        color: #8b92a8;
        margin-bottom: 20px;
    }
    
    .journal-stats {
        display: flex;
        justify-content: space-between;
        margin-bottom: 15px;
    }
    
    .journal-stat-item {
        display: flex;
        align-items: flex-start;
        gap: 8px;
    }
    
    .stat-icon {
        font-size: 1rem;
    }
    
    .stat-info {
        display: flex;
        flex-direction: column;
    }
    
    .stat-label {
        font-size: 0.7rem;
        color: #8b92a8;
    }
    
    .stat-value {
        font-size: 0.85rem;
        color: #fff;
        font-weight: 500;
    }
    
    .user-count {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 10px;
    }
    
    .user-emoji {
        font-size: 1.2rem;
    }
    
    .user-info .user-label {
        font-size: 0.7rem;
        color: #8b92a8;
    }
    
    .user-info .user-value {
        font-size: 1rem;
        color: #fff;
        font-weight: 600;
    }
    
    /* Chart Card */
    .chart-card {
        background: #252a3e;
        border: 1px solid #343a50;
        border-radius: 12px;
        padding: 20px;
        height: 100%;
    }
    
    .chart-header {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 15px;
    }
    
    .date-selector {
        background: #343a50;
        border: 1px solid #4a5060;
        border-radius: 6px;
        padding: 6px 12px;
        color: #fff;
        font-size: 0.8rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .chart-container-jurnal {
        height: 350px;
        position: relative;
    }
    
    /* Daily View specific */
    .daily-user-label {
        font-size: 1.1rem;
        color: #fff;
        margin-bottom: 10px;
        font-weight: 500;
    }
    
    /* View containers */
    .view-content {
        display: none;
    }
    
    .view-content.active {
        display: block;
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-0">
    <h1 class="page-title">Jurnal Tidur Report</h1>
    
    <!-- View Selector -->
    <div class="view-selector-wrapper">
        <div class="position-relative">
            <div class="view-selector" id="viewSelector">
                <span id="currentView">Weekly</span>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="dropdown-menu-custom" id="viewDropdown">
                <div class="dropdown-item-custom" data-view="daily">Daily</div>
                <div class="dropdown-item-custom active" data-view="weekly">Weekly</div>
                <div class="dropdown-item-custom" data-view="monthly">Monthly</div>
            </div>
        </div>
    </div>
    
    <!-- Weekly View -->
    <div class="view-content active" id="weeklyView">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="stats-panel">
                    <div class="journal-card">
                        <div class="journal-card-header">1 Jun - 7 Juni 2023</div>
                        <div class="journal-stats">
                            <div class="journal-stat-item">
                                <span class="stat-icon">😴</span>
                                <div class="stat-info">
                                    <span class="stat-label">Average<br>Durasi tidur</span>
                                    <span class="stat-value">8 jam 2 menit</span>
                                </div>
                            </div>
                            <div class="journal-stat-item">
                                <span class="stat-icon">⭐</span>
                                <div class="stat-info">
                                    <span class="stat-label">Total<br>Durasi tidur</span>
                                    <span class="stat-value">60 jam 51 menit</span>
                                </div>
                            </div>
                        </div>
                        <div class="user-count">
                            <span class="user-emoji">😊</span>
                            <div class="user-info">
                                <div class="user-label">User</div>
                                <div class="user-value">4000</div>
                            </div>
                        </div>
                        <div class="journal-stats mt-3">
                            <div class="journal-stat-item">
                                <span class="stat-icon">🌙</span>
                                <div class="stat-info">
                                    <span class="stat-label">Average<br>Mulai tidur</span>
                                    <span class="stat-value">21:08</span>
                                </div>
                            </div>
                            <div class="journal-stat-item">
                                <span class="stat-icon">☀️</span>
                                <div class="stat-info">
                                    <span class="stat-label">Average<br>Bangun tidur</span>
                                    <span class="stat-value">06:30</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="chart-card">
                    <div class="chart-header">
                        <div class="date-selector">
                            1 Juni - 7 Juni 2023 <i class="fas fa-chevron-down"></i>
                        </div>
                    </div>
                    <div class="chart-container-jurnal">
                        <canvas id="weeklyChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Monthly View -->
    <div class="view-content" id="monthlyView">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="stats-panel">
                    <!-- Juni 2023 Card -->
                    <div class="journal-card">
                        <div class="journal-card-header">Juni 2023</div>
                        <div class="journal-stats">
                            <div class="journal-stat-item">
                                <span class="stat-icon">😴</span>
                                <div class="stat-info">
                                    <span class="stat-label">Average<br>Durasi tidur</span>
                                    <span class="stat-value">8 jam 2 menit</span>
                                </div>
                            </div>
                            <div class="journal-stat-item">
                                <span class="stat-icon">⭐</span>
                                <div class="stat-info">
                                    <span class="stat-label">Total<br>Durasi tidur</span>
                                    <span class="stat-value">60 jam 51 menit</span>
                                </div>
                            </div>
                        </div>
                        <div class="user-count">
                            <span class="user-emoji">😊</span>
                            <div class="user-info">
                                <div class="user-label">User</div>
                                <div class="user-value">5000</div>
                            </div>
                        </div>
                        <div class="journal-stats mt-3">
                            <div class="journal-stat-item">
                                <span class="stat-icon">🌙</span>
                                <div class="stat-info">
                                    <span class="stat-label">Average<br>Mulai tidur</span>
                                    <span class="stat-value">21:58</span>
                                </div>
                            </div>
                            <div class="journal-stat-item">
                                <span class="stat-icon">☀️</span>
                                <div class="stat-info">
                                    <span class="stat-label">Average<br>Bangun tidur</span>
                                    <span class="stat-value">07:10</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Mei 2023 Card -->
                    <div class="journal-card">
                        <div class="journal-card-header">Mei 2023</div>
                        <div class="journal-stats">
                            <div class="journal-stat-item">
                                <span class="stat-icon">😴</span>
                                <div class="stat-info">
                                    <span class="stat-label">Average<br>Durasi tidur</span>
                                    <span class="stat-value">7 jam 35 menit</span>
                                </div>
                            </div>
                            <div class="journal-stat-item">
                                <span class="stat-icon">⭐</span>
                                <div class="stat-info">
                                    <span class="stat-label">Total<br>Durasi tidur</span>
                                    <span class="stat-value">63 jam 18 menit</span>
                                </div>
                            </div>
                        </div>
                        <div class="user-count">
                            <span class="user-emoji">😊</span>
                            <div class="user-info">
                                <div class="user-label">User</div>
                                <div class="user-value">8000</div>
                            </div>
                        </div>
                        <div class="journal-stats mt-3">
                            <div class="journal-stat-item">
                                <span class="stat-icon">🌙</span>
                                <div class="stat-info">
                                    <span class="stat-label">Average<br>Mulai tidur</span>
                                    <span class="stat-value">22:48</span>
                                </div>
                            </div>
                            <div class="journal-stat-item">
                                <span class="stat-icon">☀️</span>
                                <div class="stat-info">
                                    <span class="stat-label">Average<br>Bangun tidur</span>
                                    <span class="stat-value">06:40</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="chart-card">
                    <div class="chart-header">
                        <div class="date-selector">
                            Juni 2023 <i class="fas fa-chevron-down"></i>
                        </div>
                    </div>
                    <div class="chart-container-jurnal">
                        <canvas id="monthlyChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Daily View -->
    <div class="view-content" id="dailyView">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="stats-panel">
                    <!-- Day 1 Card -->
                    <div class="journal-card">
                        <div class="journal-card-header">12 Agustus 2023</div>
                        <div class="journal-stats">
                            <div class="journal-stat-item">
                                <span class="stat-icon">😊</span>
                                <div class="stat-info">
                                    <span class="stat-label">User</span>
                                    <span class="stat-value">1000</span>
                                </div>
                            </div>
                            <div class="journal-stat-item">
                                <span class="stat-icon">😴</span>
                                <div class="stat-info">
                                    <span class="stat-label">Avarage Durasi<br>tidur</span>
                                    <span class="stat-value">7 jam 2 menit</span>
                                </div>
                            </div>
                            <div class="journal-stat-item">
                                <span class="stat-icon">⭐</span>
                                <div class="stat-info">
                                    <span class="stat-label">Avarage Waktu<br>tidur</span>
                                    <span class="stat-value">21:30 - 06:10</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Day 2 Card -->
                    <div class="journal-card">
                        <div class="journal-card-header">12 Agustus 2023</div>
                        <div class="journal-stats">
                            <div class="journal-stat-item">
                                <span class="stat-icon">😊</span>
                                <div class="stat-info">
                                    <span class="stat-label">User</span>
                                    <span class="stat-value">1000</span>
                                </div>
                            </div>
                            <div class="journal-stat-item">
                                <span class="stat-icon">😴</span>
                                <div class="stat-info">
                                    <span class="stat-label">Avarage Durasi<br>tidur</span>
                                    <span class="stat-value">7 jam 2 menit</span>
                                </div>
                            </div>
                            <div class="journal-stat-item">
                                <span class="stat-icon">⭐</span>
                                <div class="stat-info">
                                    <span class="stat-label">Avarage Waktu<br>tidur</span>
                                    <span class="stat-value">21:30 - 06:10</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Day 3 Card -->
                    <div class="journal-card">
                        <div class="journal-card-header">12 Agustus 2023</div>
                        <div class="journal-stats">
                            <div class="journal-stat-item">
                                <span class="stat-icon">😊</span>
                                <div class="stat-info">
                                    <span class="stat-label">User</span>
                                    <span class="stat-value">1000</span>
                                </div>
                            </div>
                            <div class="journal-stat-item">
                                <span class="stat-icon">😴</span>
                                <div class="stat-info">
                                    <span class="stat-label">Avarage Durasi<br>tidur</span>
                                    <span class="stat-value">7 jam 2 menit</span>
                                </div>
                            </div>
                            <div class="journal-stat-item">
                                <span class="stat-icon">⭐</span>
                                <div class="stat-info">
                                    <span class="stat-label">Avarage Waktu<br>tidur</span>
                                    <span class="stat-value">21:30 - 06:10</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="chart-card">
                    <div class="chart-header">
                        <div class="date-selector">
                            12 Agustus 2023 <i class="fas fa-chevron-down"></i>
                        </div>
                    </div>
                    <div class="daily-user-label">Users</div>
                    <div class="chart-container-jurnal">
                        <canvas id="dailyChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // View Selector Functionality
    const viewSelector = document.getElementById('viewSelector');
    const viewDropdown = document.getElementById('viewDropdown');
    const currentViewText = document.getElementById('currentView');
    const dropdownItems = document.querySelectorAll('.dropdown-item-custom');
    
    viewSelector.addEventListener('click', function(e) {
        e.stopPropagation();
        viewDropdown.classList.toggle('show');
    });
    
    document.addEventListener('click', function() {
        viewDropdown.classList.remove('show');
    });
    
    dropdownItems.forEach(item => {
        item.addEventListener('click', function() {
            const view = this.dataset.view;
            const viewName = this.textContent;
            
            // Update dropdown
            dropdownItems.forEach(i => i.classList.remove('active'));
            this.classList.add('active');
            currentViewText.textContent = viewName;
            
            // Switch views
            document.querySelectorAll('.view-content').forEach(v => v.classList.remove('active'));
            document.getElementById(view + 'View').classList.add('active');
            
            viewDropdown.classList.remove('show');
        });
    });
    
    // Chart Colors
    const barColor = '#c75b7a';
    const lineColor = '#d4a44a';
    
    // Weekly Chart
    const weeklyCtx = document.getElementById('weeklyChart').getContext('2d');
    new Chart(weeklyCtx, {
        type: 'bar',
        data: {
            labels: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
            datasets: [{
                label: 'Hours',
                data: [5, 4, 5, 9, 7, 6, 7],
                backgroundColor: barColor,
                borderRadius: 4,
                barThickness: 40
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 10,
                    ticks: { 
                        color: '#6b7280',
                        font: { size: 11 },
                        callback: function(value) {
                            return value + 'j';
                        }
                    },
                    grid: { 
                        color: 'rgba(107, 114, 128, 0.15)',
                        drawBorder: false
                    }
                },
                x: {
                    ticks: { 
                        color: '#6b7280',
                        font: { size: 11 }
                    },
                    grid: { display: false }
                }
            }
        }
    });
    
    // Monthly Chart
    const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
    new Chart(monthlyCtx, {
        type: 'bar',
        data: {
            labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
            datasets: [{
                label: 'Hours',
                data: [4, 5, 7, 5],
                backgroundColor: barColor,
                borderRadius: 4,
                barThickness: 60
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 10,
                    ticks: { 
                        color: '#6b7280',
                        font: { size: 11 },
                        callback: function(value) {
                            return value + 'j';
                        }
                    },
                    grid: { 
                        color: 'rgba(107, 114, 128, 0.15)',
                        drawBorder: false
                    }
                },
                x: {
                    ticks: { 
                        color: '#6b7280',
                        font: { size: 11 }
                    },
                    grid: { display: false }
                }
            }
        }
    });
    
    // Daily Chart (Line Chart)
    const dailyCtx = document.getElementById('dailyChart').getContext('2d');
    new Chart(dailyCtx, {
        type: 'line',
        data: {
            labels: ['0j', '2j', '4j', '6j', '8j'],
            datasets: [{
                label: 'Users',
                data: [0, 100, 80, 50, 100, 2500],
                borderColor: lineColor,
                backgroundColor: 'transparent',
                tension: 0,
                fill: false,
                pointRadius: 5,
                pointBackgroundColor: lineColor,
                pointBorderColor: lineColor,
                pointHoverRadius: 7,
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { 
                        color: '#6b7280',
                        font: { size: 11 },
                        callback: function(value) {
                            if (value === 0) return '0';
                            if (value === 10) return '10';
                            if (value === 100) return '100';
                            if (value === 1000) return '1000';
                            if (value === 2000) return '2000';
                            if (value === 2500) return '2500';
                            return value;
                        }
                    },
                    grid: { 
                        color: 'rgba(107, 114, 128, 0.15)',
                        drawBorder: false
                    }
                },
                x: {
                    ticks: { 
                        color: '#6b7280',
                        font: { size: 11 }
                    },
                    grid: { 
                        color: 'rgba(107, 114, 128, 0.15)'
                    }
                }
            }
        }
    });
</script>
@endpush