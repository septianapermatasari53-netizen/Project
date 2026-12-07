@extends('admin.layout')

@section('title', 'Edit Proyek IT')

@section('content')
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Edit Proyek IT</h3>
        <a href="{{ route('admin.projects.index') }}" class="text-decoration-none small text-red-custom">&larr; Kembali ke Daftar Proyek</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.projects.update', $project) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Proyek</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $project->name) }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Unit Bisnis</label>
                        <input type="text" name="business_unit" class="form-control @error('business_unit') is-invalid @enderror" value="{{ old('business_unit', $project->business_unit) }}" required>
                        @error('business_unit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Anggaran (Rp)</label>
                        <input type="number" name="budget" class="form-control @error('budget') is-invalid @enderror" value="{{ old('budget', $project->budget) }}" min="0" required>
                        @error('budget') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Tanggal Mulai</label>
                        <input type="date" name="start_date" class="form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date', $project->start_date) }}" required>
                        @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="In Progress" {{ old('status', $project->status) == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="Completed" {{ old('status', $project->status) == 'Completed' ? 'selected' : '' }}>Completed</option>
                            <option value="Planning" {{ old('status', $project->status) == 'Planning' ? 'selected' : '' }}>Planning</option>
                        </select>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $project->description) }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Link / URL Gambar Proyek</label>
                        <input type="url" name="image" class="form-control @error('image') is-invalid @enderror" value="{{ old('image', $project->image) }}" placeholder="https://contoh.com/gambar-proyek.jpg">
                        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror

                        @php
                            $imgSrc = $project->image
                                ? (\Illuminate\Support\Str::startsWith($project->image, ['http://', 'https://']) ? $project->image : asset('storage/' . $project->image))
                                : null;
                        @endphp

                        @if ($imgSrc)
                            <div class="mt-2">
                                <small class="text-muted d-block mb-1">Preview gambar saat ini:</small>
                                <img src="{{ $imgSrc }}" alt="{{ $project->name }}" width="120" class="rounded border">
                            </div>
                        @endif
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-red-custom">Update Proyek</button>
                </div>
            </form>
        </div>
    </div>
@endsection