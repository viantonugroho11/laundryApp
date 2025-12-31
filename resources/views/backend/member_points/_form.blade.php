@php($editing = isset($memberPoint))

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
	<label>User</label>
	<select name="user_id" class="form-control" required>
		<option value="">-- Pilih --</option>
		@foreach($users as $u)
			<option value="{{ $u->id }}" {{ (int)old('user_id', $editing ? $memberPoint->user_id : 0) === $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
		@endforeach
	</select>
	@error('user_id')<small class="text-danger">{{ $message }}</small>@enderror
</div>

<div class="form-group">
	<label>Poin</label>
	<input type="number" name="points" class="form-control" value="{{ old('points', $editing ? $memberPoint->points : '') }}" required>
	@error('points')<small class="text-danger">{{ $message }}</small>@enderror
</div>

<button type="submit" class="btn btn-primary">Simpan</button>
<a href="{{ route('backend.member-points.index') }}" class="btn btn-secondary">Batal</a>


