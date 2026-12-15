<?php

namespace App\Http\Controllers;

use App\Models\SpmiDocument;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SpmiDocumentController extends Controller
{
    public function index(Request $request): View
    {
        $query = SpmiDocument::with('uploader')->orderByDesc('effective_year')->orderBy('code');

        if ($request->filled('category')) {
            $query->where('category', $request->string('category'));
        }
        if ($request->filled('year')) {
            $query->where('effective_year', $request->integer('year'));
        }
        if ($request->filled('q')) {
            $term = '%'.$request->string('q').'%';
            $query->where(fn ($q) => $q->where('title', 'like', $term)->orWhere('code', 'like', $term));
        }

        $documents = $query->get();
        $counts = SpmiDocument::selectRaw('category, count(*) as total')->groupBy('category')->pluck('total', 'category');
        $years = SpmiDocument::select('effective_year')->distinct()->orderByDesc('effective_year')->pluck('effective_year');

        return view('p1_penetapan.documents.index', compact('documents', 'counts', 'years'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:spmi_documents,code'],
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', 'in:kebijakan,manual,standar,formulir'],
            'version' => ['required', 'string', 'max:20'],
            'effective_year' => ['required', 'integer', 'min:2020', 'max:2100'],
            'status' => ['required', 'in:berlaku,kedaluwarsa'],
            'storage_type' => ['required', 'in:file,link'],
            'file' => ['required_if:storage_type,file', 'nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx', 'max:10240'],
            'external_url' => ['required_if:storage_type,link', 'nullable', 'url:http,https', 'max:500'],
            'description' => ['nullable', 'string'],
        ]);

        $filePath = null;
        if ($validated['storage_type'] === 'file' && $request->hasFile('file')) {
            $filePath = $request->file('file')->store('spmi_docs', 'local');
        }

        $doc = SpmiDocument::create([
            'code' => strtoupper(trim($validated['code'])),
            'title' => $validated['title'],
            'category' => $validated['category'],
            'version' => $validated['version'],
            'effective_year' => $validated['effective_year'],
            'status' => $validated['status'],
            'storage_type' => $validated['storage_type'],
            'file_path' => $filePath,
            'external_url' => $validated['storage_type'] === 'link' ? $validated['external_url'] : null,
            'description' => $validated['description'] ?? null,
            'uploaded_by' => $request->user()->id,
        ]);

        ActivityLogger::log('spmi_document.created', $doc);

        return back()->with('success', 'Dokumen wajib SPMI berhasil ditambahkan.');
    }

    public function destroy(SpmiDocument $spmiDocument): RedirectResponse
    {
        if ($spmiDocument->file_path && Storage::disk('local')->exists($spmiDocument->file_path)) {
            Storage::disk('local')->delete($spmiDocument->file_path);
        }

        ActivityLogger::log('spmi_document.deleted', $spmiDocument, ['code' => $spmiDocument->code]);
        $spmiDocument->delete();

        return back()->with('success', 'Dokumen SPMI berhasil dihapus.');
    }

    public function download(SpmiDocument $spmiDocument): StreamedResponse|RedirectResponse
    {
        if ($spmiDocument->storage_type === 'link' && $spmiDocument->external_url) {
            return redirect()->away($spmiDocument->external_url);
        }

        if (! $spmiDocument->file_path || ! Storage::disk('local')->exists($spmiDocument->file_path)) {
            return back()->with('error', 'Berkas dokumen tidak ditemukan di penyimpanan server.');
        }

        return Storage::disk('local')->download(
            $spmiDocument->file_path,
            $spmiDocument->code.'_v'.$spmiDocument->version.'.'.pathinfo($spmiDocument->file_path, PATHINFO_EXTENSION)
        );
    }
}
