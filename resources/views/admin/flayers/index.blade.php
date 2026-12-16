@extends('layouts.admin')

@section('title', 'Flayer / Tabloid')
@section('page_title', 'Kelola Flayer & Tabloid PDF')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-zinc-200 pb-5">
        <div>
            <h1 class="text-xl font-bold tracking-tight text-zinc-900">Flayer &amp; Tabloid Digital</h1>
            <p class="text-xs text-zinc-500 mt-1">Unggah file PDF untuk dipublikasikan ke pengunjung sebagai tabloid interaktif yang dapat dibalik (page-flip).</p>
        </div>

        <div class="flex items-center gap-2.5 shrink-0">
            <a href="{{ route('flayers.index') }}" target="_blank" class="inline-flex items-center gap-1.5 rounded-lg border border-zinc-200 bg-white px-3.5 py-2 text-xs font-semibold text-zinc-700 shadow-2xs hover:bg-zinc-50 transition-colors">
                <svg class="h-3.5 w-3.5 text-zinc-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                <span>Lihat Halaman Publik</span>
            </a>
            <a href="{{ route('admin.flayers.create') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-zinc-900 px-3.5 py-2 text-xs font-semibold text-white shadow-xs hover:bg-zinc-800 transition-colors">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                <span>Unggah Flayer PDF</span>
            </a>
        </div>
    </div>

    <!-- Flayers List -->
    @if ($flayers->isEmpty())
        <div class="rounded-2xl border border-dashed border-zinc-300 bg-white p-12 text-center">
            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-zinc-100 text-zinc-500">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            </div>
            <h2 class="mt-4 text-sm font-semibold text-zinc-900">Belum ada flayer PDF</h2>
            <p class="mt-1 text-xs text-zinc-500">Unggah edisi flayer atau tabloid pertama Anda untuk ditampilkan ke pengunjung.</p>
            <a href="{{ route('admin.flayers.create') }}" class="mt-5 inline-flex items-center gap-1.5 rounded-lg bg-zinc-900 px-4 py-2 text-xs font-semibold text-white shadow-xs hover:bg-zinc-800">
                Unggah Flayer Sekarang
            </a>
        </div>
    @else
        <div class="overflow-hidden rounded-xl border border-zinc-200 bg-white shadow-2xs">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 text-left text-xs">
                    <thead class="bg-zinc-50/80 text-[11px] font-semibold uppercase tracking-wider text-zinc-500">
                        <tr>
                            <th class="px-5 py-3.5">Judul Flayer</th>
                            <th class="px-5 py-3.5">Ukuran PDF</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Diperbarui</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        @foreach ($flayers as $flayer)
                            <tr class="hover:bg-zinc-50/60 transition-colors">
                                <td class="px-5 py-4">
                                    <div class="font-semibold text-zinc-900">{{ $flayer->title }}</div>
                                    @if ($flayer->description)
                                        <div class="text-[11px] text-zinc-500 mt-0.5 line-clamp-1">{{ $flayer->description }}</div>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-zinc-600 font-mono text-[11px]">
                                    {{ number_format(max($flayer->pdf_size, 1024) / 1024, 0) }} KB
                                </td>
                                <td class="px-5 py-4">
                                    <form action="{{ route('admin.flayers.toggle', $flayer) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[11px] font-semibold ring-1 ring-inset transition-colors cursor-pointer {{ $flayer->is_published ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20 hover:bg-emerald-100' : 'bg-zinc-100 text-zinc-600 ring-zinc-500/20 hover:bg-zinc-200' }}" title="Klik untuk ubah status">
                                            <span class="h-1.5 w-1.5 rounded-full {{ $flayer->is_published ? 'bg-emerald-500' : 'bg-zinc-400' }}"></span>
                                            {{ $flayer->is_published ? 'Published' : 'Draft' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-5 py-4 text-zinc-500">
                                    {{ $flayer->updated_at->format('d M Y, H:i') }}
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        @if ($flayer->is_published)
                                            <a href="{{ route('flayers.show', $flayer->slug) }}" target="_blank" class="inline-flex items-center rounded-lg border border-zinc-200 bg-white px-2.5 py-1.5 text-[11px] font-semibold text-zinc-700 hover:bg-zinc-50">
                                                Buka Tabloid
                                            </a>
                                        @endif
                                        <a href="{{ route('admin.flayers.edit', $flayer) }}" class="inline-flex items-center rounded-lg border border-zinc-200 bg-white px-2.5 py-1.5 text-[11px] font-semibold text-zinc-700 hover:bg-zinc-50">
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.flayers.destroy', $flayer) }}" method="POST" onsubmit="return confirm('Hapus flayer ini beserta file PDF-nya?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center rounded-lg border border-red-200 bg-white px-2.5 py-1.5 text-[11px] font-semibold text-red-600 hover:bg-red-50 cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

</div>
@endsection
