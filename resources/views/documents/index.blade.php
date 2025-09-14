@extends('dashboard.owner')

@section('content')

<div style="width: 80vw; padding:20px; margin-left: 250px;">

    <h2 style="font-size:26px; font-weight:700; color:#2c3e50; margin-bottom:20px;">📂 Documents List</h2>

    @if(session('success'))
        <div style="background:#d4edda; color:#155724; border:1px solid #c3e6cb; padding:12px; border-radius:6px; margin-bottom:20px;">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('documents.create') }}"
       style="display:inline-block; background:#3498db; color:#fff; padding:10px 16px; border-radius:6px; text-decoration:none; font-weight:600; transition:0.3s;">
        + Add Document
    </a>

    <div style="background:#fff; margin-top:20px; padding:20px; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.1);">
        @if($documents->count() > 0)
            <table style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr style="background:#2c3e50; color:#fff;">
                        <th style="padding:12px; border:1px solid #ddd;">#</th>
                        <th style="padding:12px; border:1px solid #ddd;">Document Name</th>
                        <th style="padding:12px; border:1px solid #ddd;">Type</th>
                        <th style="padding:12px; border:1px solid #ddd;">Category</th>
                        <th style="padding:12px; border:1px solid #ddd;">File</th>
                        <th style="padding:12px; border:1px solid #ddd;">Date Uploaded</th>
                        <th style="padding:12px; border:1px solid #ddd;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($documents as $doc)
                    <tr style="background:#fff; transition:0.3s;"
                        onmouseover="this.style.background='#f4f6f7';"
                        onmouseout="this.style.background='#fff';">
                        <td style="padding:12px; border:1px solid #ddd;">{{ $loop->iteration }}</td>
                        <td style="padding:12px; border:1px solid #ddd;">{{ $doc->name }}</td>
                        <td style="padding:12px; border:1px solid #ddd;">{{ $doc->type }}</td>
                        <td style="padding:12px; border:1px solid #ddd;">{{ $doc->category }}</td>
                        <td style="padding:12px; border:1px solid #ddd;">
                            @if($doc->file_path)
                                <a href="{{ asset('storage/'.$doc->file_path) }}" target="_blank"
                                   style="color:#3498db; text-decoration:none; font-weight:500;">
                                    {{ basename($doc->file_path) }}
                                </a>
                            @else
                                <span style="color:#7f8c8d;">No File</span>
                            @endif
                        </td>
                        <td style="padding:12px; border:1px solid #ddd;">{{ $doc->created_at->format('d M Y') }}</td>
                        <td style="padding:12px; border:1px solid #ddd; white-space:nowrap;">
                            <a href="{{ route('documents.edit', $doc->id) }}"
                               style="background:#f39c12; color:#fff; padding:6px 12px; border-radius:4px; text-decoration:none; font-size:14px; margin-right:5px; transition:0.3s;"
                               onmouseover="this.style.background='#e67e22';"
                               onmouseout="this.style.background='#f39c12';">
                               ✏️ Edit
                            </a>
                            <form action="{{ route('documents.destroy', $doc->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        style="background:#e74c3c; color:#fff; padding:6px 12px; border:none; border-radius:4px; cursor:pointer; font-size:14px; transition:0.3s;"
                                        onmouseover="this.style.background='#c0392b';"
                                        onmouseout="this.style.background='#e74c3c';"
                                        onclick="return confirm('Are you sure you want to delete this document?')">
                                    🗑 Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; padding:15px; color:#7f8c8d;">No documents found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        @else
            <p style="margin-top:20px; font-size:16px; color:#7f8c8d;">No documents found. Please add one.</p>
        @endif
    </div>

</div>

@endsection
