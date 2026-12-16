<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Flayer;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class FlayerController extends Controller
{
    /**
     * Display a listing of all flayers.
     */
    public function index(): View
    {
        $flayers = Flayer::latest()->get();

        return view('admin.flayers.index', compact('flayers'));
    }

    /**
     * Show the form for creating a new flayer.
     */
    public function create(): View
    {
        return view('admin.flayers.form', [
            'flayer' => new Flayer(['is_published' => true]),
        ]);
    }

    /**
     * Store a newly uploaded PDF flayer.
     */
    public function store(Request $request): RedirectResponse
    {
        if ($request->hasFile('pdf_file') && ! $request->file('pdf_file')->isValid()) {
            $failedFile = $request->file('pdf_file');

            return back()
                ->withInput($request->except('pdf_file'))
                ->withErrors(['pdf_file' => 'Upload PDF gagal: '.$failedFile->getErrorMessage()]);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:1000'],
            'pdf_file' => ['required', 'file', 'mimes:pdf', 'max:20480'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $uploaded = $this->storePdf($request->file('pdf_file'));
        $isPublished = $request->boolean('is_published');

        Flayer::create([
            'title' => $validated['title'],
            'slug' => $this->uniqueSlug($validated['title']),
            'description' => $validated['description'] ?? null,
            'pdf_path' => $uploaded['path'],
            'pdf_size' => $uploaded['size'],
            'is_published' => $isPublished,
            'published_at' => $isPublished ? now() : null,
        ]);

        return redirect()->route('admin.flayers.index')
            ->with('status', 'Flayer PDF berhasil diunggah.');
    }

    /**
     * Show the form for editing an existing flayer.
     */
    public function edit(Flayer $flayer): View
    {
        return view('admin.flayers.form', compact('flayer'));
    }

    /**
     * Update the specified flayer.
     */
    public function update(Request $request, Flayer $flayer): RedirectResponse
    {
        if ($request->hasFile('pdf_file') && ! $request->file('pdf_file')->isValid()) {
            $failedFile = $request->file('pdf_file');

            return back()
                ->withInput($request->except('pdf_file'))
                ->withErrors(['pdf_file' => 'Upload PDF gagal: '.$failedFile->getErrorMessage()]);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:1000'],
            'pdf_file' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $pdfPath = $flayer->pdf_path;
        $pdfSize = $flayer->pdf_size;

        if ($request->hasFile('pdf_file')) {
            $this->deletePdfFile($flayer->pdf_path);
            $uploaded = $this->storePdf($request->file('pdf_file'));
            $pdfPath = $uploaded['path'];
            $pdfSize = $uploaded['size'];
        }

        $isPublished = $request->boolean('is_published');

        $flayer->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'pdf_path' => $pdfPath,
            'pdf_size' => $pdfSize,
            'is_published' => $isPublished,
            'published_at' => $isPublished ? ($flayer->published_at ?? now()) : null,
        ]);

        return redirect()->route('admin.flayers.index')
            ->with('status', 'Flayer berhasil diperbarui.');
    }

    /**
     * Toggle publish state for a flayer.
     */
    public function toggle(Flayer $flayer): RedirectResponse
    {
        $next = ! $flayer->is_published;

        $flayer->update([
            'is_published' => $next,
            'published_at' => $next ? ($flayer->published_at ?? now()) : null,
        ]);

        return redirect()->route('admin.flayers.index')
            ->with('status', $next ? 'Flayer berhasil dipublikasikan.' : 'Flayer diubah menjadi Draft.');
    }

    /**
     * Delete the specified flayer and its PDF file.
     */
    public function destroy(Flayer $flayer): RedirectResponse
    {
        $this->deletePdfFile($flayer->pdf_path);
        $flayer->delete();

        return redirect()->route('admin.flayers.index')
            ->with('status', 'Flayer berhasil dihapus.');
    }

    /**
     * Move uploaded PDF into public/flayers/ and return metadata.
     *
     * @return array{path: string, size: int}
     */
    protected function storePdf(UploadedFile $file): array
    {
        $dir = public_path('flayers');
        if (! File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $size = (int) $file->getSize();
        $filename = 'flayer_'.date('Ymd_His').'_'.Str::random(6).'.pdf';
        $file->move($dir, $filename);

        return [
            'path' => 'flayers/'.$filename,
            'size' => $size,
        ];
    }

    protected function deletePdfFile(?string $relativePath): void
    {
        if (! $relativePath) {
            return;
        }

        $full = public_path(ltrim(str_replace('public/', '', $relativePath), '/'));
        if (File::exists($full)) {
            File::delete($full);
        }
    }

    protected function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'flayer';
        $slug = $base;
        $i = 2;

        while (Flayer::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i;
            $i++;
        }

        return $slug;
    }
}
