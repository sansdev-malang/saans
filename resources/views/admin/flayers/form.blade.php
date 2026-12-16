@extends('layouts.admin')

@section('title', $flayer->exists ? 'Edit Flayer' : 'Unggah Flayer PDF')
@section('page_title', $flayer->exists ? 'Edit Flayer' : 'Unggah Flayer PDF')

@section('content')
<div class="space-y-6 max-w-3xl">

    <div class="flex items-center justify-between border-b border-zinc-200 pb-5">
        <div>
            <h1 class="text-xl font-bold tracking-tight text-zinc-900">
                {{ $flayer->exists ? 'Edit Flayer PDF' : 'Unggah Flayer PDF Baru' }}
            </h1>
            <p class="text-xs text-zinc-500 mt-1">File PDF akan ditampilkan ke pengunjung dalam bentuk tabloid interaktif yang dapat dibalik.</p>
        </div>
        <a href="{{ route('admin.flayers.index') }}" class="inline-flex items-center rounded-lg border border-zinc-200 bg-white px-3.5 py-2 text-xs font-semibold text-zinc-700 hover:bg-zinc-50">
            Kembali
        </a>
    </div>

    <form
        action="{{ $flayer->exists ? route('admin.flayers.update', $flayer) : route('admin.flayers.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="rounded-xl border border-zinc-200 bg-white p-6 shadow-2xs space-y-5"
    >
        @csrf
        @if ($flayer->exists)
            @method('PUT')
        @endif

        <div class="space-y-1.5">
            <label for="title" class="block text-xs font-semibold text-zinc-700">Judul Flayer / Edisi</label>
            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title', $flayer->title) }}"
                required
                placeholder="Contoh: Tabloid SAANS Edisi Semester Genap 2026"
                class="h-10 w-full rounded-lg border border-zinc-200 px-3.5 text-sm text-zinc-900 shadow-2xs focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950"
            >
        </div>

        <div class="space-y-1.5">
            <label for="description" class="block text-xs font-semibold text-zinc-700">Ringkasan / Deskripsi (Opsional)</label>
            <textarea
                id="description"
                name="description"
                rows="3"
                placeholder="Deskripsi singkat isi flayer atau edisi ini..."
                class="w-full rounded-lg border border-zinc-200 px-3.5 py-2 text-sm text-zinc-900 shadow-2xs focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950"
            >{{ old('description', $flayer->description) }}</textarea>
        </div>

        <div class="space-y-1.5">
            <label for="pdf_file" class="block text-xs font-semibold text-zinc-700">
                File PDF {{ $flayer->exists ? '(Kosongkan jika tidak ingin mengganti)' : '' }}
            </label>
            <input
                type="file"
                id="pdf_file"
                name="pdf_file"
                accept="application/pdf,.pdf"
                {{ $flayer->exists ? '' : 'required' }}
                class="block w-full text-xs text-zinc-600 file:mr-3 file:rounded-lg file:border file:border-zinc-200 file:bg-zinc-50 file:px-3.5 file:py-2 file:text-xs file:font-semibold file:text-zinc-700 hover:file:bg-zinc-100 cursor-pointer"
            >
            <p class="text-[11px] text-zinc-400">Format PDF (maks. 20 MB; sesuaikan batas upload PHP di server jika file besar).</p>
            @if ($flayer->exists && $flayer->pdf_path)
                <p class="text-[11px] text-zinc-600 pt-1">
                    File saat ini: <a href="{{ $flayer->pdfUrl() }}" target="_blank" class="font-semibold underline">{{ basename($flayer->pdf_path) }}</a>
                </p>
            @endif
        </div>

        <label for="is_published" class="flex items-start justify-between gap-4 rounded-xl border border-zinc-200/80 bg-zinc-50/70 p-4 cursor-pointer hover:bg-zinc-50 transition-colors">
            <div class="space-y-1">
                <span class="block text-sm font-semibold text-zinc-900">Publish ke Pengunjung</span>
                <span class="block text-xs text-zinc-500">Jika aktif, flayer ini langsung tampil di halaman publik `/flayer`.</span>
            </div>
            <div class="relative inline-flex items-center shrink-0 pt-0.5">
                <input type="hidden" name="is_published" value="0">
                <input
                    type="checkbox"
                    id="is_published"
                    name="is_published"
                    value="1"
                    {{ old('is_published', $flayer->is_published) ? 'checked' : '' }}
                    class="peer sr-only"
                >
                <div class="h-6 w-11 rounded-full bg-zinc-300 transition-colors peer-checked:bg-zinc-900 peer-focus:ring-2 peer-focus:ring-zinc-950 peer-focus:ring-offset-2 after:absolute after:left-0.5 after:top-1 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow-xs after:transition-transform peer-checked:after:translate-x-5"></div>
            </div>
        </label>

        <div class="flex items-center justify-end gap-3 pt-2 border-t border-zinc-100">
            <a href="{{ route('admin.flayers.index') }}" class="inline-flex items-center justify-center rounded-lg border border-zinc-200 bg-white px-4 py-2 text-xs font-semibold text-zinc-700 hover:bg-zinc-50">
                Batal
            </a>
            <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-zinc-900 px-5 py-2 text-xs font-semibold text-white shadow-xs hover:bg-zinc-800 cursor-pointer">
                {{ $flayer->exists ? 'Simpan Perubahan' : 'Unggah & Simpan' }}
            </button>
        </div>
    </form>

</div>
@endsection
