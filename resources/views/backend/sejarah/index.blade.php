@extends('backend.layouts')

@section('title', 'Sejarah')

@section('content')

<x-admin.page-header 
    title="Sejarah" 
    description="Kelola konten sejarah pesantren"
/>

<div class="grid grid-cols-1 gap-6">
    @foreach($tipeLabels as $tipe => $label)
        @php $sejarah = $sejarahs->get($tipe); @endphp
        <div class="rounded-2xl border border-gray-100 shadow-sm bg-white p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-lg font-semibold text-gray-800">{{ $label }}</h2>
                    <p class="text-sm text-gray-500 mt-0.5">Konten {{ strtolower($label) }}</p>
                </div>
                @if($sejarah)
                    <a href="{{ route('admin.sejarah.edit', $sejarah) }}" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium transition-colors">
                        <x-lucide-pencil class="w-4 h-4" />
                        Edit
                    </a>
                @else
                    <a href="{{ route('admin.sejarah.create', ['tipe' => $tipe]) }}" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium transition-colors">
                        <x-lucide-plus class="w-4 h-4" />
                        Buat
                    </a>
                @endif
            </div>
            @if($sejarah)
                <div class="space-y-3">
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold mb-1">Judul</p>
                        <p class="text-sm text-gray-700">{{ $sejarah->judul }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold mb-1">Konten</p>
                        <p class="text-sm text-gray-600">{{ Str::limit(strip_tags($sejarah->konten), 150) }}</p>
                    </div>
                    @if($sejarah->images->count() > 0)
                        <div>
                            <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold mb-2">Gambar ({{ $sejarah->images->count() }})</p>
                            <div class="flex gap-2">
                                @foreach($sejarah->images->take(4) as $image)
                                    <img src="{{ $image->url }}" alt="" class="w-16 h-10 object-cover rounded-lg">
                                @endforeach
                                @if($sejarah->images->count() > 4)
                                    <div class="w-16 h-10 rounded-lg bg-gray-100 flex items-center justify-center text-xs text-gray-400 font-medium">
                                        +{{ $sejarah->images->count() - 4 }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            @else
                <p class="text-sm text-gray-400">Konten {{ strtolower($label) }} belum dibuat.</p>
            @endif
        </div>
    @endforeach
</div>

@endsection
