@php($editing = isset($laundryPackage))

@csrf

@if($errors->any())
<div class="alert alert-danger">
	<ul class="mb-0">
		@foreach($errors->all() as $error)
			<li>{{ $error }}</li>
		@endforeach
	</ul>
</div>
@endif

<div class="form-group">
	<label>Nama</label>
	<input type="text" name="name" class="form-control" value="{{ old('name', $editing ? $laundryPackage->name : '') }}" required>
	@error('name')<small class="text-danger">{{ $message }}</small>@enderror
	</div>

<div class="form-group">
	<label>Harga</label>
	<input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', $editing ? $laundryPackage->price : '') }}" required>
	@error('price')<small class="text-danger">{{ $message }}</small>@enderror
</div>

<div class="form-group">
	<label>Deskripsi</label>
	<textarea name="description" class="form-control" rows="3" required>{{ old('description', $editing ? $laundryPackage->description : '') }}</textarea>
	@error('description')<small class="text-danger">{{ $message }}</small>@enderror
</div>

<div class="form-group">
	<label>Gambar (path)</label>
	<input type="text" name="image" class="form-control" value="{{ old('image', $editing ? $laundryPackage->image : '') }}" required>
	@error('image')<small class="text-danger">{{ $message }}</small>@enderror
</div>

<div class="form-group form-check">
	<input type="checkbox" name="is_active" id="is_active" class="form-check-input" {{ old('is_active', $editing ? $laundryPackage->is_active : true) ? 'checked' : '' }}>
	<label class="form-check-label" for="is_active">Aktif</label>
</div>

<div class="form-group">
	<label>Slug</label>
	<input type="text" name="slug" class="form-control" value="{{ old('slug', $editing ? $laundryPackage->slug : '') }}" required>
	@error('slug')<small class="text-danger">{{ $message }}</small>@enderror
</div>

<div class="form-group">
	<label>Tipe</label>
	<input type="text" name="type" class="form-control" value="{{ old('type', $editing ? $laundryPackage->type : '') }}" required>
	@error('type')<small class="text-danger">{{ $message }}</small>@enderror
</div>

<div class="form-group">
	<label>Durasi Nilai</label>
	<input type="text" name="duration_value" class="form-control" value="{{ old('duration_value', $editing ? $laundryPackage->duration_value : '') }}" required>
	@error('duration_value')<small class="text-danger">{{ $message }}</small>@enderror
</div>

<div class="form-group">
	<label>Durasi Tipe</label>
	<input type="text" name="duration_type" class="form-control" value="{{ old('duration_type', $editing ? $laundryPackage->duration_type : '') }}" required>
	@error('duration_type')<small class="text-danger">{{ $message }}</small>@enderror
</div>

<div class="form-group">
	<label>Poin</label>
	<input type="text" name="point_value" class="form-control" value="{{ old('point_value', $editing ? $laundryPackage->point_value : '') }}" required>
	@error('point_value')<small class="text-danger">{{ $message }}</small>@enderror
</div>

<button type="submit" class="btn btn-primary">Simpan</button>
<a href="{{ route('backend.laundry-packages.index') }}" class="btn btn-secondary">Batal</a>


