@extends('layout.default')

@php
    $isEdit = $user->exists;
    $action = $isEdit ? route('admin.users.update', $user) : route('admin.users.store');
@endphp

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>{{ $title }}</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ $action }}" method="POST">
                @csrf
                @if($isEdit)
                    @method('PUT')
                @endif
                <div class="card" style="max-width:640px;">
                    <div class="card-header"><h3 class="card-title">Informasi Pengguna</h3></div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Nama <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                        </div>

                        <div class="form-group">
                            <label>Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                        </div>

                        <div class="form-group">
                            <label>Telepon</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                        </div>

                        <div class="form-group">
                            <label>Level</label>
                            <select name="level_id" class="form-control" required>
                                @foreach($levels as $level)
                                    <option value="{{ $level->id }}" @selected(old('level_id', $user->level_id ?? 1) == $level->id)>
                                        {{ $level->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Password {{ $isEdit ? '(kosongkan jika tidak diubah)' : '' }}</label>
                            <input type="password" name="password" class="form-control" {{ $isEdit ? '' : 'required' }}>
                        </div>

                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" @checked(old('is_active', $user->is_active ?? true))>
                            <label class="custom-control-label" for="is_active">Akun aktif</label>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save mr-1"></i> Simpan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>
@endsection
