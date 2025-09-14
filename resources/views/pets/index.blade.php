@extends('dashboard.owner')

@section('content')

<div style="width: 80vw;padding:20px;margin-left: 250px;">

    <h2 style="font-size:26px; font-weight:700; color:#2c3e50; margin-bottom:20px;">🐾 My Pets</h2>

    @if(session('success'))
        <div style="background:#d4edda; color:#155724; border:1px solid #c3e6cb; padding:12px; border-radius:6px; margin-bottom:20px;">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('pets.create') }}"
       style="display:inline-block; background:#3498db; color:#fff; padding:10px 16px; border-radius:6px; text-decoration:none; font-weight:600; transition:0.3s;">
        + Add New Pet
    </a>

    <div style="background:#fff; margin-top:20px; padding:20px; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.1);">
        @if($pets->count() > 0)
            <table style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr style="background:#2c3e50; color:#fff;">
                        <th style="padding:12px; border:1px solid #ddd;">Name</th>
                        <th style="padding:12px; border:1px solid #ddd;">Species</th>
                        <th style="padding:12px; border:1px solid #ddd;">Breed</th>
                        <th style="padding:12px; border:1px solid #ddd;">Age</th>
                        <th style="padding:12px; border:1px solid #ddd;">Gender</th>
                        <th style="padding:12px; border:1px solid #ddd;">Medical History</th>
                        <th style="padding:12px; border:1px solid #ddd;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($pets as $pet)
                    <tr style="background:#fff; transition:0.3s;"
                        onmouseover="this.style.background='#f4f6f7';"
                        onmouseout="this.style.background='#fff';">
                        <td style="padding:12px; border:1px solid #ddd;">{{ $pet->name }}</td>
                        <td style="padding:12px; border:1px solid #ddd;">{{ $pet->species ?? '-' }}</td>
                        <td style="padding:12px; border:1px solid #ddd;">{{ $pet->breed ?? '-' }}</td>
                        <td style="padding:12px; border:1px solid #ddd;">{{ $pet->age ?? '-' }}</td>
                        <td style="padding:12px; border:1px solid #ddd;">{{ ucfirst($pet->gender) ?? '-' }}</td>
                        <td style="padding:12px; border:1px solid #ddd;">{{ $pet->medical_history ?? '-' }}</td>
                        <td style="padding:12px; border:1px solid #ddd; white-space:nowrap;">
                            <a href="{{ route('pets.edit', $pet->id) }}"
                               style="background:#f39c12; color:#fff; padding:6px 12px; border-radius:4px; text-decoration:none; font-size:14px; margin-right:5px; transition:0.3s;"
                               onmouseover="this.style.background='#e67e22';"
                               onmouseout="this.style.background='#f39c12';">
                               ✏️ Edit
                            </a>
                            <form action="{{ route('pets.destroy', $pet->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        style="background:#e74c3c; color:#fff; padding:6px 12px; border:none; border-radius:4px; cursor:pointer; font-size:14px; transition:0.3s;"
                                        onmouseover="this.style.background='#c0392b';"
                                        onmouseout="this.style.background='#e74c3c';"
                                        onclick="return confirm('Are you sure?')">
                                    🗑 Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @else
            <p style="margin-top:20px; font-size:16px; color:#7f8c8d;">No pets found. Please add a pet.</p>
        @endif
    </div>

</div>

@endsection
