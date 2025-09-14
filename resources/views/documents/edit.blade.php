<!-- resources/views/documents/edit.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Edit Document</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('documents.update', $document->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Pet Dropdown -->
        <div class="mb-3">
            <label for="pet_id" class="form-label">Select Pet</label>
            <select class="form-select" id="pet_id" name="pet_id" required>
                @foreach($pets as $pet)
                    <option value="{{ $pet->id }}"
                        {{ old('pet_id', $document->pet_id) == $pet->id ? 'selected' : '' }}>
                        {{ $pet->name }} ({{ $pet->species }})
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Document Name -->
        <div class="mb-3">
            <label for="name" class="form-label">Document Name</label>
            <input type="text" class="form-control" id="name" name="name"
                   value="{{ old('name', $document->name) }}" required>
        </div>

        <!-- Document Type -->
        <div class="mb-3">
            <label for="type" class="form-label">Document Type</label>
            <select class="form-select" id="type" name="type" required>
                <option value="PDF" {{ old('type', $document->type) == 'PDF' ? 'selected' : '' }}>PDF</option>
                <option value="Word" {{ old('type', $document->type) == 'Word' ? 'selected' : '' }}>Word</option>
                <option value="Excel" {{ old('type', $document->type) == 'Excel' ? 'selected' : '' }}>Excel</option>
            </select>
        </div>

        <!-- Category -->
        <div class="mb-3">
            <label for="category" class="form-label">Document Category</label>
            <input type="text" class="form-control" id="category" name="category"
                   value="{{ old('category', $document->category) }}" required>
        </div>

        <!-- Description -->
        <div class="mb-3">
            <label for="description" class="form-label">Description (Optional)</label>
            <textarea class="form-control" id="description" name="description">{{ old('description', $document->description) }}</textarea>
        </div>

        <!-- File Upload -->
        <div class="mb-3">
            <label for="file_path" class="form-label">Upload New Document (Optional)</label>
            <input type="file" class="form-control" id="file_path" name="file_path">
            @if($document->file_path)
                <small class="text-muted">Current file: {{ $document->file_path }}</small>
            @endif
        </div>

        <button type="submit" class="btn btn-success">Update Document</button>
        <a href="{{ route('documents.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
