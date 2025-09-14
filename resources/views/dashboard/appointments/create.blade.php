<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Appointment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">➕ Request New Appointment</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Correct route names with dashboard prefix -->
    <form action="{{ route('dashboard.appointments.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="pet_id" class="form-label">Select Pet</label>
            <select class="form-select" name="pet_id" id="pet_id" required>
                <option value="">Select Pet</option>
                @foreach($pets as $pet)
                    <option value="{{ $pet->id }}">{{ $pet->name }} ({{ $pet->species }})</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="vet_id" class="form-label">Select Vet (Optional)</label>
            <select class="form-select" name="vet_id" id="vet_id">
                <option value="">Auto-assign</option>
                @foreach($vets as $vet)
                    <option value="{{ $vet->id }}">{{ $vet->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="condition" class="form-label">Pet Condition / Reason</label>
            <textarea class="form-control" name="condition" id="condition" rows="3" required>{{ old('condition') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="appointment_time" class="form-label">Preferred Appointment Time</label>
            <input type="datetime-local" class="form-control" name="appointment_time" id="appointment_time" value="{{ old('appointment_time') }}" required>
        </div>

        <button type="submit" class="btn btn-success">Request Appointment</button>
        <a href="{{ route('dashboard.appointments.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
</body>
</html>
