<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pet</title>
    <style>
        body { font-family: Arial, sans-serif; margin:20px; background:#f9f9f9; }
        h1 { color:#333; }
        .form-container {
            background: #fff;
            padding:20px;
            border-radius:8px;
            margin:auto;
            width:500px;
            box-shadow:0 2px 5px rgba(0,0,0,0.1);
        }
        label { display:block; margin-top:10px; font-weight:bold; }
        input, textarea, select {
            width:100%; padding:8px; margin-top:5px; border:1px solid #ccc; border-radius:5px;
        }
        button {
            margin-top:15px; padding:10px 15px;
            background:#4ECDC4; color:#fff; border:none; border-radius:5px;
            cursor:pointer;
        }
        button:hover { background:#38b2ac; }
        .back-link { display:inline-block; margin-top:10px; text-decoration:none; color:#2196F3; }
    </style>
</head>
<body>
    <h1>✏️ Edit Pet</h1>

    <div class="form-container">
        <form action="{{ route('pets.update', $pet->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label>Name:</label>
            <input type="text" name="name" value="{{ $pet->name }}" required>

            <label>Species:</label>
            <input type="text" name="species" value="{{ $pet->species }}">

            <label>Breed:</label>
            <input type="text" name="breed" value="{{ $pet->breed }}">

            <label>Age:</label>
            <input type="number" name="age" value="{{ $pet->age }}">

            <label>Gender:</label>
            <select name="gender">
                <option value="unknown" {{ $pet->gender == 'unknown' ? 'selected' : '' }}>Unknown</option>
                <option value="male" {{ $pet->gender == 'male' ? 'selected' : '' }}>Male</option>
                <option value="female" {{ $pet->gender == 'female' ? 'selected' : '' }}>Female</option>
            </select>

            <label>Medical History:</label>
            <textarea name="medical_history">{{ $pet->medical_history }}</textarea>

            <button type="submit">💾 Update Pet</button>
        </form>

        <a href="{{ route('pets.index') }}" class="back-link">⬅ Back to My Pets</a>
    </div>
</body>
</html>
