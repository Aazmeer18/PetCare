@extends('dashboard.owner')

@section('content')
        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <div class="header">
                <div class="welcome">
                    <h2>Hello👋</h2>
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
                    <!-- Pets Management -->
<div class="appointments">
    <div class="section-header">
        <h3 class="section-title">My Pets</h3>
        <a href="{{ route('pets.create') }}" class="view-all">+ Add Pet</a>
    </div>
    <ul class="appointment-list">
        @forelse($pets as $pet)
            <li class="appointment-item">
                <div class="pet-avatar">{{ substr($pet->name, 0, 1) }}</div>
                <div class="appointment-info">
                    <div class="pet-name">{{ $pet->name }} ({{ $pet->species }})</div>
                    <div class="appointment-time">Age: {{ $pet->age ?? 'N/A' }}</div>
                    <div class="appointment-time">Breed: {{ $pet->breed ?? 'N/A' }}</div>
                </div>
                <a href="{{ route('pets.edit', $pet->id) }}" class="appointment-type">✏️ Edit</a>
                <form action="{{ route('pets.destroy', $pet->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="appointment-type" style="background:#FF6B6B; color:white; border:none;">🗑 Delete</button>
                </form>
            </li>
        @empty
            <li class="appointment-item">
                <div class="appointment-info">
                    <div class="pet-name">No pets added yet.</div>
                </div>
            </li>
        @endforelse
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
@endsection
