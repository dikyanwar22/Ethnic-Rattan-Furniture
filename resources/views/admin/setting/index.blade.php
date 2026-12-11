@extends('layout.default')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Pengaturan Website</h1>
                    <small class="text-muted">Semua konten dan gambar halaman publik dapat diubah dari sini.</small>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="card card-primary card-tabs">
                    <div class="card-header p-0 pt-1">
                        <ul class="nav nav-tabs" id="settingTabs" role="tablist">
                            @foreach($groups as $groupKey => $group)
                                <li class="nav-item">
                                    <a class="nav-link {{ $loop->first ? 'active' : '' }}"
                                       id="tab-{{ $groupKey }}"
                                       data-toggle="pill"
                                       href="#pane-{{ $groupKey }}"
                                       role="tab">
                                        <i class="{{ $group['icon'] ?? 'fas fa-cog' }} mr-1"></i> {{ $group['label'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="card-body">
                        <div class="tab-content" id="settingTabsContent">
                            @foreach($groups as $groupKey => $group)
                                <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                                     id="pane-{{ $groupKey }}"
                                     role="tabpanel">

                                    <div class="row">
                                        @foreach(($group['fields'] ?? []) as $key => $field)
                                            @php
                                                $type = $field['type'] ?? 'text';
                                                $value = setting($key, $field['default'] ?? '');
                                            @endphp

                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="field-{{ $key }}">{{ $field['label'] }}</label>

                                                    @if($type === 'textarea')
                                                        <textarea id="field-{{ $key }}" name="{{ $key }}" rows="3" class="form-control">{{ old($key, $value) }}</textarea>
                                                    @elseif($type === 'image')
                                                        <div class="mb-2">
                                                            <img src="{{ site_image($key, $field['default'] ?? null) }}" alt="{{ $field['label'] }}" style="max-width:220px;max-height:120px;object-fit:cover;border-radius:8px;border:1px solid #eee;">
                                                        </div>
                                                        <input type="file" id="field-{{ $key }}" name="{{ $key }}" class="form-control-file" accept="image/*">
                                                        <small class="text-muted d-block">Kosongkan jika tidak ingin mengganti.</small>
                                                    @else
                                                        <input type="text" id="field-{{ $key }}" name="{{ $key }}" class="form-control" value="{{ old($key, $value) }}">
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save mr-1"></i> Simpan Pengaturan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>
@endsection
