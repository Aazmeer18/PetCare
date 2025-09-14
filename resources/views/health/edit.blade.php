<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Health Record - {{ $pet->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Edit Health Record for {{ $pet->name }}</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('health.update', [$pet->id, $healthRecord->id]) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Record Type -->
        <div class="mb-3">
            <label for="record_type" class="form-label">Record Type</label>
            <select class="form-select" id="record_type" name="record_type" required>
                <option value="vaccination" {{ old('record_type', $healthRecord->record_type) == 'vaccination' ? 'selected' : '' }}>Vaccination</option>
                <option value="allergy" {{ old('record_type', $healthRecord->record_type) == 'allergy' ? 'selected' : '' }}>Allergy</option>
                <option value="illness" {{ old('record_type', $healthRecord->record_type) == 'illness' ? 'selected' : '' }}>Illness</option>
                <option value="treatment" {{ old('record_type', $healthRecord->record_type) == 'treatment' ? 'selected' : '' }}>Treatment</option>
            </select>
        </div>

        <!-- Notes -->
        <div class="mb-3">
            <label for="notes" class="form-label">Notes</label>
            <textarea class="form-control" id="notes" name="notes" rows="3">{{ old('notes', $healthRecord->notes) }}</textarea>
        </div>

        <!-- Date -->
        <div class="mb-3">
            <label for="date" class="form-label">Date</label>
            <input type="date" class="form-control" id="date" name="date"
                   value="{{ old('date', $healthRecord->date ? \Carbon\Carbon::parse($healthRecord->date)->format('Y-m-d') : '') }}" required>
        </div>

        <button type="submit" class="btn btn-success">Update Record</button>
        <a href="{{ route('health.index', $pet->id) }}" class="btn btn-secondary">Back</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
