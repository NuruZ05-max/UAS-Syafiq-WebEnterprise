@extends('layouts.app')

@section('title', 'Dashboard - Sleepy Panda')

@section('styles')
<style>
    .chart-card {
        background: #252a3e;
        border: 1px solid #343a50;
        border-radius: 12px;
    }
    
    .chart-card .card-body {
        padding: 20px;
    }
    
    .chart-title {
        font-size: 1rem;
        font-weight: 600;
        color: #fff;
        margin-bottom: 15px;
    }
    
    .chart-legend {
        display: flex;
        gap: 15px;
        position: absolute;
        right: 20px;
        top: 20px;
    }
    
    .legend-item {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.75rem;
        color: #8b92a8;
    }
    
    .legend-color {
        width: 10px;
        height: 10px;
        border-radius: 50%;
    }
    
    .legend-color.female {
        background: #e91e63;
    }
    
    .legend-color.male {
        background: #5b6fd8;
    }
    
    .chart-container {
        position: relative;
        height: 180px;
    }
    
    .chart-container-large {
        position: relative;
        height: 280px;
    }
    
    /* Stats Cards */
    .stats-card {
        background: #252a3e;
        border: 1px solid #343a50;
        border-radius: 12px;
    }
    
    .stats-card .card-body {
        padding: 20px 25px;
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .stats-icon {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .stats-icon svg {
        width: 38px;
        height: 38px;
        stroke: #6b7280;
        stroke-width: 1.5;
        fill: none;
    }
    
    .stats-info .stats-label {
        font-size: 0.8rem;
        color: #8b92a8;
        margin-bottom: 3px;
    }
    
    .stats-info .stats-value {
        font-size: 1.8rem;
        font-weight: 700;
        color: #fff;
        line-height: 1;
    }
    
    /* Sleep Time Card */
    .sleep-time-card {
        background: #252a3e;
        border: 1px solid #343a50;
        border-radius: 12px;
    }
    
    .sleep-time-card .card-body {
        padding: 25px;
    }
    
    .sleep-time-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 15px;
    }
    
    .sleep-time-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #fff;
    }
    
    .sleep-legend {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    
    .sleep-legend .legend-item {
        font-size: 0.8rem;
    }
</style>
@endsection

@section('content')

<div class="container-fluid px-0">
    
    <!-- Charts Section -->
    <div class="row g-4 mb-4">
        <!-- Daily Report -->
        <div class="col-lg-4">
            <div class="card chart-card position-relative">
                <div class="card-body">
                    <h5 class="chart-title">Daily Report</h5>
                    <div class="chart-legend">
                        <span class="legend-item">
                            <span class="legend-color female"></span> Female
                        </span>
                        <span class="legend-item">
                            <span class="legend-color male"></span> Male
                        </span>
                    </div>
                    <div class="chart-container">
                        <canvas id="dailyChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Weekly Report -->
        <div class="col-lg-4">
            <div class="card chart-card position-relative">
                <div class="card-body">
                    <h5 class="chart-title">Weekly Report</h5>
                    <div class="chart-legend">
                        <span class="legend-item">
                            <span class="legend-color female"></span> Female
                        </span>
                        <span class="legend-item">
                            <span class="legend-color male"></span> Male
                        </span>
                    </div>
                    <div class="chart-container">
                        <canvas id="weeklyChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Monthly Report -->
        <div class="col-lg-4">
            <div class="card chart-card position-relative">
                <div class="card-body">
                    <h5 class="chart-title">Monthly Report</h5>
                    <div class="chart-legend">
                        <span class="legend-item">
                            <span class="legend-color female"></span> Female
                        </span>
                        <span class="legend-item">
                            <span class="legend-color male"></span> Male
                        </span>
                    </div>
                    <div class="chart-container">
                        <canvas id="monthlyChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Stats Cards Section -->
    <div class="row g-4 mb-4">
        <!-- Total Users -->
        <div class="col-lg-3 col-md-6">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="stats-icon">
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>
                    <div class="stats-info">
                        <div class="stats-label">Total Users</div>
                        <div class="stats-value">4500</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Female Users -->
        <div class="col-lg-3 col-md-6">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="stats-icon">
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                        </svg>
                    </div>
                    <div class="stats-info">
                        <div class="stats-label">Female Users</div>
                        <div class="stats-value">2000</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Male Users -->
        <div class="col-lg-3 col-md-6">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="stats-icon">
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                        </svg>
                    </div>
                    <div class="stats-info">
                        <div class="stats-label">Male Users</div>
                        <div class="stats-value">2500</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Average Time -->
        <div class="col-lg-3 col-md-6">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="stats-icon">
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12 6 12 12 16 14"/>
                        </svg>
                    </div>
                    <div class="stats-info">
                        <div class="stats-label">Avarage Time</div>
                        <div class="stats-value">154.25</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Average Users Sleep Time Chart -->
    <div class="row">
        <div class="col-12">
            <div class="card sleep-time-card">
                <div class="card-body">
                    <div class="sleep-time-header">
                        <h5 class="sleep-time-title">Average Users Sleep Time</h5>
                        <div class="sleep-legend">
                            <span class="legend-item">
                                <span class="legend-color female"></span> Female
                            </span>
                            <span class="legend-item">
                                <span class="legend-color male"></span> Male
                            </span>
                        </div>
                    </div>
                    <div class="chart-container-large">
                        <canvas id="sleepTimeChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Chart.js Configuration
    const chartColors = {
        female: '#e91e63',
        male: '#5b6fd8'
    };

    const chartOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                max: 2500,
                ticks: { 
                    color: '#6b7280',
                    font: { size: 10 },
                    stepSize: 500
                },
                grid: { 
                    color: 'rgba(107, 114, 128, 0.15)',
                    drawBorder: false
                }
            },
            x: {
                ticks: { 
                    color: '#6b7280',
                    font: { size: 10 }
                },
                grid: { 
                    display: false 
                }
            }
        }
    };

    // Daily Chart
    const dailyCtx = document.getElementById('dailyChart').getContext('2d');
    new Chart(dailyCtx, {
        type: 'bar',
        data: {
            labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
            datasets: [{
                label: 'Female',
                data: [2000, 1800, 2200, 2400, 1500, 500, 800],
                backgroundColor: chartColors.female,
                borderRadius: 4,
                barThickness: 12
            }, {
                label: 'Male',
                data: [1900, 2100, 1900, 2200, 1600, 100, 300],
                backgroundColor: chartColors.male,
                borderRadius: 4,
                barThickness: 12
            }]
        },
        options: chartOptions
    });

    // Weekly Chart
    const weeklyCtx = document.getElementById('weeklyChart').getContext('2d');
    new Chart(weeklyCtx, {
        type: 'bar',
        data: {
            labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
            datasets: [{
                label: 'Female',
                data: [1800, 2200, 1600, 2500],
                backgroundColor: chartColors.female,
                borderRadius: 4,
                barThickness: 18
            }, {
                label: 'Male',
                data: [2000, 1900, 2100, 2400],
                backgroundColor: chartColors.male,
                borderRadius: 4,
                barThickness: 18
            }]
        },
        options: chartOptions
    });

    // Monthly Chart
    const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
    new Chart(monthlyCtx, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt'],
            datasets: [{
                label: 'Female',
                data: [1800, 2200, 1900, 2100, 1700, 2300, 2000, 1800, 2100, 1900],
                backgroundColor: chartColors.female,
                borderRadius: 4,
                barThickness: 10
            }, {
                label: 'Male',
                data: [2000, 1900, 2100, 1800, 2000, 2200, 1900, 2100, 1800, 2000],
                backgroundColor: chartColors.male,
                borderRadius: 4,
                barThickness: 10
            }]
        },
        options: chartOptions
    });

    // Sleep Time Chart (Line Chart)
    const sleepTimeCtx = document.getElementById('sleepTimeChart').getContext('2d');
    new Chart(sleepTimeCtx, {
        type: 'line',
        data: {
            labels: ['Jan 01', 'Jan 02', 'Jan 03', 'Jan 04', 'Jan 05', 'Jan 06'],
            datasets: [{
                label: 'Female',
                data: [3, 2, 4, 2.5, 3, 5],
                borderColor: chartColors.female,
                backgroundColor: 'transparent',
                tension: 0,
                fill: false,
                pointRadius: 4,
                pointBackgroundColor: chartColors.female,
                pointBorderColor: chartColors.female,
                pointHoverRadius: 6,
                borderWidth: 2
            }, {
                label: 'Male',
                data: [2, 4, 3, 5, 4, 6],
                borderColor: chartColors.male,
                backgroundColor: 'transparent',
                tension: 0,
                fill: false,
                pointRadius: 4,
                pointBackgroundColor: chartColors.male,
                pointBorderColor: chartColors.male,
                pointHoverRadius: 6,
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
                    max: 8,
                    ticks: { 
                        color: '#6b7280',
                        stepSize: 2,
                        font: { size: 10 }
                    },
                    grid: { 
                        color: 'rgba(107, 114, 128, 0.15)',
                        drawBorder: false
                    },
                    title: {
                        display: true,
                        text: 'Time (h)',
                        color: '#6b7280',
                        font: { size: 10 }
                    }
                },
                x: {
                    ticks: { 
                        color: '#6b7280',
                        font: { size: 10 }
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