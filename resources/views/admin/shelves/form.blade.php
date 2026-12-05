{{-- Form input rak --}}
<div class="space-y-gutter-md">

    <div>
        <label for="code" class="block font-label text-label-md mb-2">Kode Rak</label>
        <input type="text" id="code" name="code"
            value="{{ old('code', $shelf->code ?? '') }}"
            required maxlength="255"
            class="w-full px-4 py-2.5 rounded-md border border-light-outline-variant">
        @error('code')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="location" class="block font-label text-label-md mb-2">Lokasi Rak</label>
        <input type="text" id="location" name="location"
            value="{{ old('location', $shelf->location ?? '') }}"
            required maxlength="255"
            class="w-full px-4 py-2.5 rounded-md border border-light-outline-variant">
        @error('location')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="capacity" class="block font-label text-label-md mb-2">Kapasitas Buku</label>
        <input type="number" id="capacity" name="capacity"
            value="{{ old('capacity', $shelf->capacity ?? '') }}"
            min="1" required
            class="w-full px-4 py-2.5 rounded-md border border-light-outline-variant">
        @error('capacity')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="status" class="block font-label text-label-md mb-2">Status Rak</label>
        <select id="status" name="status" required
            class="w-full px-4 py-2.5 rounded-md border border-light-outline-variant">
            <option value="1" {{ (string) old('status', $shelf->status ?? 1) === '1' ? 'selected' : '' }}>Aktif</option>
            <option value="0" {{ (string) old('status', $shelf->status ?? 1) === '0' ? 'selected' : '' }}>Nonaktif</option>
        </select>
        @error('status')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

</div>

<div class="flex justify-end gap-3 mt-6">
    <a href="{{ route('shelves.index') }}"
        class="px-5 py-2.5 rounded-md border border-light-outline-variant">
        Batal
    </a>
    <button type="submit"
        class="px-5 py-2.5 rounded-md bg-light-primary text-white">
        {{ $buttonText }}
    </button>
</div>