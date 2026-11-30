@extends('backend.layouts')
@section('title', 'Edit OSTDAQU')
@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Edit OSTDAQU</h1>
    </div>
    <a href="{{ route('admin.organisasi-santri.ostdaqu.index') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">
        <x-lucide-arrow-left class="w-4 h-4" />
        Kembali
    </a>
</div>

<div class="rounded-2xl border border-gray-100 shadow-sm bg-white p-6">
    <form action="{{ route('admin.organisasi-santri.ostdaqu.update', $ostdaqu) }}" method="POST">
        @include('backend.organisasi-santri.ostdaqu._form')
    </form>
</div>
@endsection
