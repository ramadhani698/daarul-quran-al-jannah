@extends('backend.layouts')

@section('title', 'Pengaturan Profil')

@section('content')

<div class="flex items-center justify-between mb-8 pb-5 border-b border-gray-100">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Pengaturan Profil</h1>
        <p class="text-base text-gray-400 mt-1">Perbarui informasi akun dan password</p>
    </div>
</div>

<div class="space-y-6 max-w-2xl">
    <div class="rounded-2xl border border-gray-100 shadow-sm bg-white p-6">
        @include('profile.partials.update-profile-information-form')
    </div>

    <div class="rounded-2xl border border-gray-100 shadow-sm bg-white p-6">
        @include('profile.partials.update-password-form')
    </div>

    <div class="rounded-2xl border border-red-100 shadow-sm bg-white p-6">
        @include('profile.partials.delete-user-form')
    </div>
</div>

@endsection
