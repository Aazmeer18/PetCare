@extends('dashboard.owner')

@section('content')

<div style="width: 80vw; padding:20px; margin-left: 250px;">

    <h2 style="font-size:26px; font-weight:700; color:#2c3e50; margin-bottom:20px;">📅 My Appointments</h2>

    @if(session('success'))
        <div style="background:#d4edda; color:#155724; border:1px solid #c3e6cb; padding:12px; border-radius:6px; margin-bottom:20px;">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('dashboard.appointments.create') }}"
       style="display:inline-block; background:#3498db; color:#fff; padding:10px 16px; border-radius:6px; text-decoration:none; font-weight:600; transition:0.3s;">
        + Request Appointment
    </a>

    <div style="background:#fff; margin-top:20px; padding:20px; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.1);">
        @if($appointments->count() > 0)
            <table style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr style="background:#2c3e50; color:#fff;">
                        <th style="padding:12px; border:1px solid #ddd;">Pet</th>
                        <th style="padding:12px; border:1px solid #ddd;">Condition</th>
                        <th style="padding:12px; border:1px solid #ddd;">Vet</th>
                        <th style="padding:12px; border:1px solid #ddd;">Appointment Time</th>
                        <th style="padding:12px; border:1px solid #ddd;">Status</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($appointments as $appointment)
                    <tr style="background:#fff; transition:0.3s;"
                        onmouseover="this.style.background='#f4f6f7';"
                        onmouseout="this.style.background='#fff';">
                        <td style="padding:12px; border:1px solid #ddd;">{{ $appointment->pet->name ?? 'N/A' }}</td>
                        <td style="padding:12px; border:1px solid #ddd;">{{ $appointment->condition }}</td>
                        <td style="padding:12px; border:1px solid #ddd;">{{ $appointment->vet->name ?? 'Not Assigned' }}</td>
                        <td style="padding:12px; border:1px solid #ddd;">{{ $appointment->appointment_time }}</td>
                        <td style="padding:12px; border:1px solid #ddd;">{{ ucfirst($appointment->status) }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @else
            <p style="margin-top:20px; font-size:16px; color:#7f8c8d;">No appointments found. Please request one.</p>
        @endif
    </div>

</div>

@endsection
