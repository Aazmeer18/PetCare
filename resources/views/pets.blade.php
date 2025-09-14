@extends('dashboard.owner')

@section('content')

    <h1>🐾 My Pets</h1>

    <!-- Add Pet Form -->
    <div class="form-container">
        <h2>Add New Pet</h2>
        <form action="{{ route('pets.store') }}" method="POST">
            @csrf
            <label>Name:</label>
            <input type="text" name="name" required>

            <label>Species:</label>
            <input type="text" name="species">

            <label>Breed:</label>
            <input type="text" name="breed">

            <label>Age:</label>
            <input type="number" name="age">

            <label>Gender:</label>
            <select name="gender">
                <option value="unknown">Unknown</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
            </select>

            <label>Medical History:</label>
            <textarea name="medical_history"></textarea>

            <button type="submit">+ Add Pet</button>
        </form>
    </div>

    <!-- Pet List -->
    <div class="table-container">
        <h2>My Pets List</h2>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Species</th>
                    <th>Breed</th>
                    <th>Age</th>
                    <th>Gender</th>
                    <th>Medical History</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pets as $pet)
                <tr>
                    <td>{{ $pet->name }}</td>
                    <td>{{ $pet->species }}</td>
                    <td>{{ $pet->breed }}</td>
                    <td>{{ $pet->age }}</td>
                    <td>{{ ucfirst($pet->gender) }}</td>
                    <td>{{ $pet->medical_history }}</td>
                    <td class="actions">
                        <!-- Edit Button -->
                        <a href="{{ url('pets/'.$pet->id.'/edit') }}" class="edit-link">✏️ Edit</a>

                        <!-- Delete Button -->
                        <form action="{{ route('pets.destroy', $pet->id) }}" method="POST" onsubmit="return confirm('Delete this pet?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete-btn">🗑 Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">No pets added yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection
