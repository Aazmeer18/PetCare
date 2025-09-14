<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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
    <li class="nav-item active"> <a href="/ownerdashboard" style="color:white; text-decoration:none;">🏠 Dashboard</a></li>
    <li class="nav-item">
        <a href="{{ route('pets.index') }}" style="color:white; text-decoration:none;">🐶 Pets Profile</a>
    </li>
    <li class="nav-item">
        <a href="{{ route('dashboard.appointments.index') }}" style="color:white; text-decoration:none;">📅 Appointments</a>
    </li>
    <li class="nav-item">
        <a href="{{ route('documents.index') }}" style="color:white; text-decoration:none;">📂 Documents</a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="{{ route('products.index') }}">
            🛒 Products
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('cart.index') }}">
            🛍️ Cart
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('care.index') }}">
            🐾 Care Options
        </a>
    </li>
     <li class="nav-item">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    style="width:100%; background:var(--secondary); border:none; color:white; padding:12px 15px; border-radius:8px; cursor:pointer; font-weight:bold; text-align:left;">
                🚪 Logout
            </button>
        </form>
    </li>
</ul>

        </aside>

        @yield('content')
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

            greeting.textContent = `${timeGreeting}, 👋`;
        }

        updateGreeting();
    </script>
</body>
</html>
