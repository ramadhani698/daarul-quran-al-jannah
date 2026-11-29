@extends('backend.layouts')
@section('title', 'Edit Kurikulum')
@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Edit Kurikulum</h1>
        <p class="text-sm text-gray-500 mt-0.5">Perbarui item kurikulum</p>
    </div>
    <a href="{{ route('admin.info-akademik.kurikulum.index') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">
        <x-lucide-arrow-left class="w-4 h-4" />
        Kembali
    </a>
</div>

<div class="rounded-2xl border border-gray-100 shadow-sm bg-white p-6">
    <form action="{{ route('admin.info-akademik.kurikulum.update', $kurikulum) }}" method="POST">
        @include('backend.info-akademik.kurikulum._form')
    </form>
</div>
@endsection
