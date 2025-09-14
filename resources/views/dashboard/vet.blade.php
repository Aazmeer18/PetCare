<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetCare Dashboard</title>
    <style>
        :root {
            --primary: #4ECDC4;
            --secondary: #FF6B6B;
            --accent: #FFE66D;
            --dark: #292F36;
            --light: #F7F7F7;
            --success: #4CAF50;
            --warning: #FF9800;
            --info: #2196F3;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            color: var(--dark);
            line-height: 1.6;
        }

        .dashboard {
            display: grid;
            grid-template-columns: 250px 1fr;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            background: linear-gradient(135deg, var(--primary), #2C9A92);
            color: white;
            padding: 20px;
            position: fixed;
            height: 100vh;
            width: 250px;
        }

        .logo {
            text-align: center;
            padding: 20px 0;
            margin-bottom: 30px;
        }

        .logo h1 {
            font-size: 1.8rem;
            font-weight: bold;
        }

        .nav-menu {
            list-style: none;
        }

        .nav-item {
            margin: 15px 0;
            padding: 12px 15px;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .nav-item:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .nav-item.active {
            background-color: rgba(255, 255, 255, 0.2);
            font-weight: bold;
        }

        /* Main Content */
        .main-content {
            grid-column: 2;
            padding: 20px;
            margin-left: 250px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .welcome h2 {
            color: var(--dark);
            margin-bottom: 5px;
        }

        .search-bar {
            display: flex;
            align-items: center;
            background: var(--light);
            padding: 10px 15px;
            border-radius: 20px;
            width: 300px;
        }

        .search-bar input {
            border: none;
            background: transparent;
            outline: none;
            width: 100%;
            padding: 5px;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            margin: 0 auto 15px;
            background: var(--light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary);
            margin-bottom: 5px;
        }

        .stat-label {
            color: #666;
            font-size: 0.9rem;
        }

        /* Main Grid Layout */
        .main-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
        }

        /* Upcoming Appointments */
        .appointments {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 1.3rem;
            font-weight: bold;
            color: var(--dark);
        }

        .view-all {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }

        .appointment-list {
            list-style: none;
        }

        .appointment-item {
            display: flex;
            align-items: center;
            padding: 15px;
            margin-bottom: 10px;
            background: var(--light);
            border-radius: 8px;
            transition: transform 0.2s ease;
        }

        .appointment-item:hover {
            transform: translateX(5px);
        }

        .pet-avatar {
            width: 40px;
            height: 40px;
            background: var(--primary);
            border-radius: 50%;
            margin-right: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }

        .appointment-info {
            flex: 1;
        }

        .pet-name {
            font-weight: bold;
            margin-bottom: 2px;
        }

        .appointment-time {
            color: #666;
            font-size: 0.9rem;
        }

        .appointment-type {
            background: var(--accent);
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        /* Pet Status */
        .pet-status {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .pet-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 15px;
        }

        .pet-card {
            text-align: center;
            padding: 15px;
            background: var(--light);
            border-radius: 8px;
            transition: transform 0.2s ease;
        }

        .pet-card:hover {
            transform: scale(1.05);
        }

        .pet-image {
            width: 60px;
            height: 60px;
            background: var(--primary);
            border-radius: 50%;
            margin: 0 auto 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }

        .health-status {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 0.8rem;
            margin-top: 5px;
        }

        .status-good {
            background: #E8F5E8;
            color: var(--success);
        }

        .status-warning {
            background: #FFF3E0;
            color: var(--warning);
        }

        /* Reminders */
        .reminders {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .reminder-list {
            list-style: none;
        }

        .reminder-item {
            display: flex;
            align-items: center;
            padding: 12px;
            margin-bottom: 10px;
            background: var(--light);
            border-radius: 8px;
        }

        .reminder-icon {
            width: 30px;
            height: 30px;
            background: var(--secondary);
            border-radius: 50%;
            margin-right: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .reminder-info {
            flex: 1;
        }

        .reminder-title {
            font-weight: bold;
            margin-bottom: 2px;
        }

        .reminder-time {
            color: #666;
            font-size: 0.8rem;
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .main-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .dashboard {
                grid-template-columns: 1fr;
            }

            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main-content {
                margin-left: 0;
                grid-column: 1;
            }

            .header {
                flex-direction: column;
                gap: 15px;
            }

            .search-bar {
                width: 100%;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .stat-card, .appointment-item, .pet-card, .reminder-item {
            animation: fadeIn 0.5s ease-out;
        }

        .stat-card:nth-child(2) { animation-delay: 0.1s; }
        .stat-card:nth-child(3) { animation-delay: 0.2s; }
        .stat-card:nth-child(4) { animation-delay: 0.3s; }
    </style>
</head>
<body>
    <div class="dashboard">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="logo">
                <h1>🐾 PetCare</h1>
            </div>
            <ul class="nav-menu">
                <li class="nav-item active">🏠 Dashboard</li>
                <li class="nav-item">🐶 My Pets</li>
                <li class="nav-item">📅 Appointments</li>
                <li class="nav-item">💊 Medications</li>
                <li class="nav-item">🍽️ Feeding</li>
                <li class="nav-item">⚙️ Settings</li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <div class="header">
                <div class="welcome">
                    <h2>Good morning, Sarah! 👋</h2>
                    <p>Here's what's happening with your pets today</p>
                </div>
                <div class="search-bar">
                    <span>🔍</span>
                    <input type="text" placeholder="Search pets, appointments...">
                </div>
            </div>

            <!-- Statistics Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">🐕</div>
                    <div class="stat-number">3</div>
                    <div class="stat-label">Total Pets</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">📅</div>
                    <div class="stat-number">2</div>
                    <div class="stat-label">Today's Appointments</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">💊</div>
                    <div class="stat-number">4</div>
                    <div class="stat-label">Pending Medications</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">✅</div>
                    <div class="stat-number">12</div>
                    <div class="stat-label">Completed Tasks</div>
                </div>
            </div>
            <!-- Main Grid -->
            <div class="main-grid">
                <!-- Left Column -->
                <div class="left-column">
                    <!-- Upcoming Appointments -->
                    <div class="appointments">
                        <div class="section-header">
                            <h3 class="section-title">Upcoming Appointments</h3>
                            <a href="#" class="view-all">View All</a>
                        </div>
                        <ul class="appointment-list">
                            <li class="appointment-item">
                                <div class="pet-avatar">M</div>
                                <div class="appointment-info">
                                    <div class="pet-name">Max</div>
                                    <div class="appointment-time">Today, 2:00 PM - Dr. Smith</div>
                                </div>
                                <span class="appointment-type">Vaccination</span>
                            </li>
                            <li class="appointment-item">
                                <div class="pet-avatar">B</div>
                                <div class="appointment-info">
                                    <div class="pet-name">Bella</div>
                                    <div class="appointment-time">Tomorrow, 10:30 AM - Dr. Johnson</div>
                                </div>
                                <span class="appointment-type">Checkup</span>
                            </li>
                            <li class="appointment-item">
                                <div class="pet-avatar">C</div>
                                <div class="appointment-info">
                                    <div class="pet-name">Charlie</div>
                                    <div class="appointment-time">June 15, 4:00 PM - Dr. Davis</div>
                                </div>
                                <span class="appointment-type">Grooming</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Pet Health Status -->
                    <div class="pet-status">
                        <div class="section-header">
                            <h3 class="section-title">Pet Health Status</h3>
                        </div>
                        <div class="pet-grid">
                            <div class="pet-card">
                                <div class="pet-image">M</div>
                                <div class="pet-name">Max</div>
                                <span class="health-status status-good">Healthy</span>
                            </div>
                            <div class="pet-card">
                                <div class="pet-image">B</div>
                                <div class="pet-name">Bella</div>
                                <span class="health-status status-warning">Due for shots</span>
                            </div>
                            <div class="pet-card">
                                <div class="pet-image">C</div>
                                <div class="pet-name">Charlie</div>
                                <span class="health-status status-good">Good</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="right-column">
                    <!-- Reminders -->
                    <div class="reminders">
                        <div class="section-header">
                            <h3 class="section-title">Reminders</h3>
                            <a href="#" class="view-all">View All</a>
                        </div>
                        <ul class="reminder-list">
                            <li class="reminder-item">
                                <div class="reminder-icon">💊</div>
                                <div class="reminder-info">
                                    <div class="reminder-title">Give Max his vitamins</div>
                                    <div class="reminder-time">Due in 2 hours</div>
                                </div>
                            </li>
                            <li class="reminder-item">
                                <div class="reminder-icon">🍽️</div>
                                <div class="reminder-info">
                                    <div class="reminder-title">Bella's special diet meal</div>
                                    <div class="reminder-time">Due at 6:00 PM</div>
                                </div>
                            </li>
                            <li class="reminder-item">
                                <div class="reminder-icon">🚶</div>
                                <div class="reminder-info">
                                    <div class="reminder-title">Evening walk for Charlie</div>
                                    <div class="reminder-time">Due at 7:30 PM</div>
                                </div>
                            </li>
                            <li class="reminder-item">
                                <div class="reminder-icon">🛁</div>
                                <div class="reminder-info">
                                    <div class="reminder-title">Monthly bath for all pets</div>
                                    <div class="reminder-time">Due this weekend</div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Simple interactivity
        document.querySelectorAll('.nav-item').forEach(item => {
            item.addEventListener('click', function() {
                document.querySelectorAll('.nav-item').forEach(i => i.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Update greeting based on time of day
        function updateGreeting() {
            const hour = new Date().getHours();
            const greeting = document.querySelector('.welcome h2');
            let timeGreeting = '';

            if (hour < 12) timeGreeting = 'Good morning';
            else if (hour < 18) timeGreeting = 'Good afternoon';
            else timeGreeting = 'Good evening';

            greeting.textContent = `${timeGreeting}, Sarah! 👋`;
        }

        updateGreeting();
    </script>
</body>
</html>

