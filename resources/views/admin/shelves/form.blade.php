{{-- Form input rak --}}

<div class="mb-3">
    <label for="code" class="form-label fw-semibold">Kode Rak</label>
    <input
        type="text"
        id="code"
        name="code"
        value="{{ old('code', $shelf->code ?? '') }}"
        required
        maxlength="255"
        class="form-control @error('code') is-invalid @enderror"
    >
    @error('code')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="location" class="form-label fw-semibold">Lokasi Rak</label>
    <input
        type="text"
        id="location"
        name="location"
        value="{{ old('location', $shelf->location ?? '') }}"
        required
        maxlength="255"
        class="form-control @error('location') is-invalid @enderror"
    >
    @error('location')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="capacity" class="form-label fw-semibold">Kapasitas Buku</label>
    <input
        type="number"
        id="capacity"
        name="capacity"
        value="{{ old('capacity', $shelf->capacity ?? '') }}"
        min="1"
        required
        class="form-control @error('capacity') is-invalid @enderror"
    >
    @error('capacity')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="status" class="form-label fw-semibold">Status Rak</label>
    <select
        id="status"
        name="status"
        required
        class="form-select @error('status') is-invalid @enderror"
    >
        <option value="1" {{ (string) old('status', $shelf->status ?? 1) === '1' ? 'selected' : '' }}>
            Aktif
        </option>
        <option value="0" {{ (string) old('status', $shelf->status ?? 1) === '0' ? 'selected' : '' }}>
            Nonaktif
        </option>
    </select>
    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex justify-content-end gap-2 mt-4">
    <a href="{{ route('shelves.index') }}" class="btn btn-outline-secondary">
        Batal
    </a>

    <button type="submit" class="btn btn-primary">
        {{ $buttonText }}
    </button>
</div>