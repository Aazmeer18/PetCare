<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Health Record</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h2 class="mb-0">Add Health Record for {{ $pet->name }}</h2>
        </div>
        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('pets.health.store', $pet->id) }}" method="POST">
                @csrf

                <!-- Title -->
                <div class="mb-3">
                    <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" id="title" class="form-control"
                           value="{{ old('title') }}" required>
                </div>

                <!-- Record Type -->
                <div class="mb-3">
                    <label for="record_type" class="form-label">Record Type <span class="text-danger">*</span></label>
                    <select name="record_type" id="record_type" class="form-select" required>
                        <option value="">-- Select Type --</option>
                        <option value="vaccination" {{ old('record_type') == 'vaccination' ? 'selected' : '' }}>Vaccination</option>
                        <option value="allergy" {{ old('record_type') == 'allergy' ? 'selected' : '' }}>Allergy</option>
                        <option value="illness" {{ old('record_type') == 'illness' ? 'selected' : '' }}>Illness</option>
                        <option value="treatment" {{ old('record_type') == 'treatment' ? 'selected' : '' }}>Treatment</option>
                    </select>
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" id="description" rows="4" class="form-control">{{ old('description') }}</textarea>
                </div>

                <!-- Date -->
                <div class="mb-3">
                    <label for="date" class="form-label">Date <span class="text-danger">*</span></label>
                    <input type="date" name="date" id="date" class="form-control"
                           value="{{ old('date') }}" required>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('pets.health.index', $pet->id) }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save Record</button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
