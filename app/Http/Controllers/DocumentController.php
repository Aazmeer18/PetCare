<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DocumentController extends Controller
{
    // Sare documents show karna (sirf logged-in user ke pets ke)
    public function index()
    {
        $pets = Auth::user()->pets; // user->pets relationship required
        $documents = Document::whereIn('pet_id', $pets->pluck('id'))->get();

        return view('documents.index', compact('documents', 'pets'));
    }

    // Document upload form
    public function create()
    {
        $pets = Auth::user()->pets;
        return view('documents.create', compact('pets'));
    }

    // Document save karna
    public function store(Request $request)
    {
        $data = $request->validate([
            'pet_id'      => 'required|exists:pets,id',
            'name'        => 'required|string|max:255',
            'type'        => 'required|string|max:50',
            'category'    => 'required|string|max:255',
            'description' => 'nullable|string',
            'file_path'   => 'required|file|mimes:jpg,png,pdf,doc,docx|max:2048',
        ]);

        // File upload
        if ($request->hasFile('file_path')) {
            $file = $request->file('file_path');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->storeAs('documents', $filename, 'public');
            $data['file_path'] = $filename;
        }

        Document::create($data);

        return redirect()->route('documents.index')
                         ->with('success', 'Document uploaded successfully.');
    }

    // Edit document form
    public function edit(Document $document)
    {
        $pets = Auth::user()->pets;

        if (!$pets->pluck('id')->contains($document->pet_id)) {
            abort(403, 'Unauthorized access to document.');
        }

        return view('documents.edit', compact('document', 'pets'));
    }

    // Document update karna
    public function update(Request $request, Document $document)
    {
        $pets = Auth::user()->pets;

        if (!$pets->pluck('id')->contains($document->pet_id)) {
            abort(403, 'Unauthorized access to document.');
        }

        $data = $request->validate([
            'pet_id'      => 'required|exists:pets,id',
            'name'        => 'required|string|max:255',
            'type'        => 'required|string|max:50',
            'category'    => 'required|string|max:255',
            'description' => 'nullable|string',
            'file_path'   => 'nullable|file|mimes:jpg,png,pdf,doc,docx|max:2048',
        ]);

        if ($request->hasFile('file_path')) {
            $file = $request->file('file_path');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->storeAs('documents', $filename, 'public');
            $data['file_path'] = $filename;
        }

        $document->update($data);

        return redirect()->route('documents.index')
                         ->with('success', 'Document updated successfully.');
    }

    // Document delete karna
    public function destroy(Document $document)
    {
        $pets = Auth::user()->pets;

        if (!$pets->pluck('id')->contains($document->pet_id)) {
            abort(403, 'Unauthorized access to document.');
        }

        $document->delete();

        return redirect()->route('documents.index')
                         ->with('success', 'Document deleted successfully.');
    }
}
