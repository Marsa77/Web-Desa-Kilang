@php
    $official = $official ?? null;
@endphp

<div class="row">
    <div class="col-md-6 form-group">
        <label for="name">Nama <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="name" name="name"
            value="{{ old('name', $official->name ?? '') }}" placeholder="Nama lengkap" required>
        <small class="form-text text-muted">Boleh dikosongkan bila nama pejabat belum diketahui.</small>
    </div>

    <div class="col-md-6 form-group">
        <label for="position">Jabatan <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="position" name="position"
            value="{{ old('position', $official->position ?? '') }}" placeholder="Contoh: Kaur Pemerintahan" required>
    </div>

    <div class="col-md-4 form-group">
        <label for="category">Kategori <span class="text-danger">*</span></label>
        <select class="form-control" id="category" name="category" required>
            @foreach ($categories as $key => $label)
                <option value="{{ $key }}"
                    {{ old('category', $official->category ?? '') === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4 form-group">
        <label for="period">Periode</label>
        <input type="text" class="form-control" id="period" name="period"
            value="{{ old('period', $official->period ?? '') }}" placeholder="Contoh: 2021 – 2027">
    </div>

    <div class="col-md-4 form-group">
        <label for="sort_order">Urutan Tampil</label>
        <input type="number" class="form-control" id="sort_order" name="sort_order" min="0" max="999"
            value="{{ old('sort_order', $official->sort_order ?? 0) }}">
    </div>
</div>
