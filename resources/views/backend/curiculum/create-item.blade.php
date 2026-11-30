@extends('backend.layouts')

@section('title', 'Tambah kurikulum')

@section('content')

    <section class="content-header">
        <div class="container-fluid">

            <div class="row mb-2">

                <div class="col-sm-6">
                    <h1>Tambah Kurikulum</h1>
                </div>

                <div class="col-sm-6 text-right">

                    <a href="{{ route('admin.curiculum-section.index') }}"
                       class="btn btn-secondary">

                        <i class="fas fa-arrow-left"></i>
                        Kembali

                    </a>

                </div>

            </div>

        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="card shadow-sm">

                <div class="card-header">

                    <h3 class="card-title mb-0">
                        Form Tambah Kurikulum
                    </h3>

                </div>

                <form action="{{ route('admin.curiculum-item.store') }}"
                      method="POST">

                    @csrf

                    <div class="card-body">

                        {{-- Ikon --}}
                        <div class="form-group">
                            <label>
                                Ikon <span class="text-danger">*</span>
                            </label>

                            @include('backend.partials.icon-picker')
                        </div>

                        {{-- Title --}}
                        <div class="form-group">

                            <label>
                                Judul <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                name="title"
                                class="form-control @error('title') is-invalid @enderror"
                                value="{{ old('title') }}"
                                placeholder="Contoh: Kurikulum Tahfidz"
                            >

                            @error('title')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>

                        {{-- Description --}}
                        <div class="form-group">

                            <label>
                                Deskripsi <span class="text-danger">*</span>
                            </label>

                            <textarea
                                name="description"
                                rows="5"
                                class="form-control @error('description') is-invalid @enderror"
                                placeholder="Jelaskan singkat tentang kurikulum ini"
                            >{{ old('description') }}</textarea>

                            @error('description')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>

                        {{-- Status --}}
                        <div class="form-group">

                            <div class="custom-control custom-switch">

                                <input
                                    type="checkbox"
                                    class="custom-control-input"
                                    id="is_active"
                                    name="is_active"
                                    value="1"
                                    {{ (old() ? old('is_active') : true) ? 'checked' : '' }}
                                >

                                <label class="custom-control-label" for="is_active">
                                    Tampilkan di website
                                </label>

                            </div>

                        </div>

                    </div>

                    <div class="card-footer text-right">

                        <button type="submit"
                                class="btn btn-primary">

                            <i class="fas fa-save"></i>
                            Simpan

                        </button>

                    </div>

                </form>

            </div>

        </div>
    </section>

@endsection