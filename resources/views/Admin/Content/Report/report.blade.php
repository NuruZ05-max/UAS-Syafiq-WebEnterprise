@extends('layouts.app')

@section('title', 'Report Insomnia - Sleepy Panda')

@section('styles')
<style>
    /* Stats Cards */
    .stats-row {
        display: flex;
        gap: 20px;
        margin-bottom: 25px;
    }
    
    .stat-card {
        background: #252a3e;
        border: 1px solid #343a50;
        border-radius: 12px;
        padding: 20px 25px;
        flex: 1;
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .stat-icon {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .stat-icon svg {
        width: 35px;
        height: 35px;
        stroke: #8b92a8;
        stroke-width: 1.5;
        fill: none;
    }
    
    .stat-icon.insomnia svg {
        stroke: #e57373;
    }
    
    .stat-info .stat-label {
        font-size: 0.75rem;
        color: #8b92a8;
        margin-bottom: 3px;
    }
    
    .stat-info .stat-value {
        font-size: 1.8rem;
        font-weight: 700;
        color: #fff;
        line-height: 1;
    }
    
    /* View Selector */
    .content-header {
        display: flex;
        justify-content: center;
        margin-bottom: 20px;
    }
    
    .view-dropdown {
        background: #252a3e;
        border: 1px solid #343a50;
        border-radius: 8px;
        padding: 10px 25px;
        color: #fff;
        font-size: 1.1rem;
        font-weight: 500;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 10px;
        position: relative;
    }
    
    .view-dropdown i {
        font-size: 0.8rem;
    }
    
    .dropdown-options {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: #252a3e;
        border: 1px solid #343a50;
        border-radius: 8px;
        margin-top: 5px;
        display: none;
        z-index: 100;
    }
    
    .dropdown-options.show {
        display: block;
    }
    
    .dropdown-option {
        padding: 10px 20px;
        color: #8b92a8;
        cursor: pointer;
    }
    
    .dropdown-option:hover {
        background: #343a50;
        color: #fff;
    }
    
    .dropdown-option.active {
        background: #5865f2;
        color: #fff;
    }
    
    /* Main Content Layout */
    .main-row {
        display: flex;
        gap: 20px;
    }
    
    .chart-section {
        flex: 2;
    }
    
    .alert-section {
        flex: 1;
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
        padding: 8px 15px;
        color: #fff;
        font-size: 0.8rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .chart-label {
        font-size: 1rem;
        color: #fff;
        margin-bottom: 15px;
    }
    
    .chart-container-report {
        height: 350px;
        position: relative;
    }
    
    /* Alert Card */
    .alert-card {
        background: #252a3e;
        border: 1px solid #343a50;
        border-radius: 12px;
        padding: 20px;
    }
    
    .alert-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #fff;
        text-align: center;
        margin-bottom: 20px;
    }
    
    .alert-list {
        display: flex;
        flex-direction: column;
        gap: 15px;
        max-height: 450px;
        overflow-y: auto;
    }
    
    .alert-item {
        background: #1a1d2e;
        border: 1px solid #343a50;
        border-radius: 10px;
        padding: 15px;
    }
    
    .alert-item-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    
    .alert-date {
        font-size: 0.8rem;
        color: #fff;
        font-weight: 500;
    }
    
    .alert-time-ago {
        font-size: 0.7rem;
        color: #8b92a8;
    }
    
    .alert-item-content {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 10px;
    }
    
    .alert-icon {
        width: 35px;
        height: 35px;
        background: rgba(229, 115, 115, 0.2);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .alert-icon i {
        color: #e57373;
        font-size: 1rem;
    }
    
    .user-info-alert {
        flex: 1;
    }
    
    .user-id {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.8rem;
        color: #fff;
    }
    
    .user-id .emoji {
        font-size: 1rem;
    }
    
    .duration-info {
        text-align: right;
    }
    
    .duration-label {
        font-size: 0.65rem;
        color: #e57373;
    }
    
    .duration-value {
        font-size: 0.8rem;
        color: #e57373;
        font-weight: 500;
    }
    
    .alert-footer {
        font-size: 0.7rem;
        color: #8b92a8;
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-0">
    
    <!-- Stats Cards -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>
            <div class="stat-info">
                <div class="stat-label">Total Users</div>
                <div class="stat-value" id="totalUsersValue">4500</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon insomnia">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                </svg>
            </div>
            <div class="stat-info">
                <div class="stat-label" style="color: #e57373;">Insomnia Cases</div>
                <div class="stat-value" style="color: #e57373;" id="insomniaCasesValue">900</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="12" r="10"/>
                    <polyline points="12 6 12 12 16 14"/>
                </svg>
            </div>
            <div class="stat-info">
                <div class="stat-label">Time to Sleep</div>
                <div class="stat-value" id="timeToSleepValue">90 min</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="12" r="10"/>
                    <polyline points="12 6 12 12 16 14"/>
                </svg>
            </div>
            <div class="stat-info">
                <div class="stat-label">Avarage Sleep Time</div>
                <div class="stat-value" id="avgSleepTimeValue">5.2 h</div>
            </div>
        </div>
    </div>
    
    <!-- View Selector -->
    <div class="content-header">
        <div class="view-dropdown" id="viewDropdownBtn">
            <span id="currentViewText">Weekly</span>
            <i class="fas fa-chevron-down"></i>
            <div class="dropdown-options" id="dropdownOptions">
                <div class="dropdown-option" data-view="daily">Daily</div>
                <div class="dropdown-option active" data-view="weekly">Weekly</div>
                <div class="dropdown-option" data-view="monthly">Monthly</div>
            </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-row">
        <!-- Chart Section -->
        <div class="chart-section">
            <div class="chart-card">
                <div class="chart-header">
                    <div class="date-selector">
                        <span id="dateSelectorText">12 Agustus - 18 Agustus 2023</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
                <div class="chart-label">Users</div>
                <div class="chart-container-report">
                    <canvas id="reportChart"></canvas>
                </div>
            </div>
        </div>
        
        <!-- Alert Section -->
        <div class="alert-section">
            <div class="alert-card">
                <h3 class="alert-title">Alert Insomnia Terbaru</h3>
                <div class="alert-list" id="alertList">
                    <!-- Alert items populated by JS -->
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Alert Data for each view
    const weeklyAlerts = [
        { date: '15 Agustus 2023', timeAgo: '15 menit yang lalu', userId: '#12388', emoji: '😊', duration: '1 Jam 35 Menit', noSleep: '36 jam terakhir' },
        { date: '14 Agustus 2023', timeAgo: '1 hari yang lalu', userId: '#16902', emoji: '😊', duration: '1 Jam 20 Menit', noSleep: '20 jam terakhir' },
        { date: '13 Agustus 2023', timeAgo: '2 hari yang lalu', userId: '#12402', emoji: '😊', duration: '95 Menit', noSleep: '27 jam terakhir' },
        { date: '12 Agustus 2023', timeAgo: '3 hari yang lalu', userId: '#12455', emoji: '😊', duration: '1 Jam 1 Menit', noSleep: '38 jam terakhir' }
    ];
    
    const dailyAlerts = [
        { date: '13 Agustus 2023', timeAgo: '30 menit yang lalu', userId: '#12145', emoji: '😊', duration: '1 Jam 30 Menit', noSleep: '29 jam terakhir' },
        { date: '13 Agustus 2023', timeAgo: '2 jam yang lalu', userId: '#17308', emoji: '😐', duration: '1 Jam 15 Menit', noSleep: '34 jam terakhir' },
        { date: '13 Agustus 2023', timeAgo: '3 jam yang lalu', userId: '#18432', emoji: '😊', duration: '1 Jam 25 Menit', noSleep: '32 jam terakhir' },
        { date: '13 Agustus 2023', timeAgo: '5 jam yang lalu', userId: '#28173', emoji: '😊', duration: '1 Jam 40 Menit', noSleep: '36 jam terakhir' }
    ];
    
    const monthlyAlerts = [
        { date: '10 September 2023', timeAgo: '30 menit yang lalu', userId: '#12145', emoji: '😊', duration: '1 Jam 30 Menit', noSleep: '29 jam terakhir' },
        { date: '24 Agustus 2023', timeAgo: '17 hari yang lalu', userId: '#17308', emoji: '😐', duration: '1 Jam 15 Menit', noSleep: '34 jam terakhir' },
        { date: '13 Juli 2023', timeAgo: '57 hari yang lalu', userId: '#18432', emoji: '😊', duration: '1 Jam 25 Menit', noSleep: '32 jam terakhir' },
        { date: '20 Juni 2023', timeAgo: '80 hari yang lalu', userId: '#28173', emoji: '😊', duration: '1 Jam 40 Menit', noSleep: '36 jam terakhir' }
    ];
    
    // View data configurations
    const viewConfigs = {
        daily: {
            totalUsers: '5500',
            insomniaCases: '700',
            timeToSleep: '110 min',
            avgSleepTime: '5.5 h',
            dateText: '13 Agustus 2023',
            alerts: dailyAlerts
        },
        weekly: {
            totalUsers: '4500',
            insomniaCases: '900',
            timeToSleep: '90 min',
            avgSleepTime: '5.2 h',
            dateText: '12 Agustus - 18 Agustus 2023',
            alerts: weeklyAlerts
        },
        monthly: {
            totalUsers: '3800',
            insomniaCases: '800',
            timeToSleep: '140 min',
            avgSleepTime: '5.0 h',
            dateText: 'Agustus 2023',
            alerts: monthlyAlerts
        }
    };
    
    function renderAlerts(alerts) {
        const alertList = document.getElementById('alertList');
        alertList.innerHTML = alerts.map(alert => `
            <div class="alert-item">
                <div class="alert-item-header">
                    <span class="alert-date">${alert.date}</span>
                    <span class="alert-time-ago">${alert.timeAgo}</span>
                </div>
                <div class="alert-item-content">
                    <div class="alert-icon">
                        <i class="fas fa-bell"></i>
                    </div>
                    <div class="user-info-alert">
                        <div class="user-id">
                            <span class="emoji">${alert.emoji}</span>
                            User ID ${alert.userId}
                        </div>
                    </div>
                    <div class="duration-info">
                        <div class="duration-label">Avarage Durasi<br>tidur</div>
                        <div class="duration-value">${alert.duration}</div>
                    </div>
                </div>
                <div class="alert-footer">Tidak Tidur selama ${alert.noSleep}</div>
            </div>
        `).join('');
    }
    
    function updateView(view) {
        const config = viewConfigs[view];
        document.getElementById('totalUsersValue').textContent = config.totalUsers;
        document.getElementById('insomniaCasesValue').textContent = config.insomniaCases;
        document.getElementById('timeToSleepValue').textContent = config.timeToSleep;
        document.getElementById('avgSleepTimeValue').textContent = config.avgSleepTime;
        document.getElementById('dateSelectorText').textContent = config.dateText;
        renderAlerts(config.alerts);
    }
    
    // Initial render
    renderAlerts(weeklyAlerts);
    
    // View Dropdown Toggle
    const viewDropdownBtn = document.getElementById('viewDropdownBtn');
    const dropdownOptions = document.getElementById('dropdownOptions');
    const currentViewText = document.getElementById('currentViewText');
    const options = document.querySelectorAll('.dropdown-option');
    
    viewDropdownBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        dropdownOptions.classList.toggle('show');
    });
    
    document.addEventListener('click', function() {
        dropdownOptions.classList.remove('show');
    });
    
    options.forEach(option => {
        option.addEventListener('click', function(e) {
            e.stopPropagation();
            const view = this.dataset.view;
            
            options.forEach(o => o.classList.remove('active'));
            this.classList.add('active');
            currentViewText.textContent = this.textContent;
            
            updateView(view);
            dropdownOptions.classList.remove('show');
        });
    });
    
    // Chart
    const ctx = document.getElementById('reportChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['22:00', '23:00', '00:00', '01:00', '02:00', '03:00'],
            datasets: [{
                label: 'Users',
                data: [100, 10, 1000, 2100, 2000, 100],
                backgroundColor: '#c75b7a',
                borderRadius: 4,
                barThickness: 50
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
                    type: 'logarithmic',
                    min: 1,
                    ticks: { 
                        color: '#6b7280',
                        font: { size: 11 },
                        callback: function(value) {
                            if (value === 1) return '0';
                            if (value === 10) return '10';
                            if (value === 100) return '100';
                            if (value === 1000) return '1000';
                            if (value === 2000) return '2000';
                            if (value === 2500) return '2500';
                            return '';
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
</script>
@endpush
