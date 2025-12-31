@php($editing = isset($memberPointHistory))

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
	<label>Member</label>
	<select name="member_point_id" class="form-control" required>
		<option value="">-- Pilih --</option>
		@foreach($memberPoints as $mp)
			<option value="{{ $mp->id }}" {{ (int)old('member_point_id', $editing ? $memberPointHistory->member_point_id : 0) === $mp->id ? 'selected' : '' }}>
				{{ $mp->user?->name ?? ('#'.$mp->id) }} ({{ $mp->points }} pts)
			</option>
		@endforeach
	</select>
	@error('member_point_id')<small class="text-danger">{{ $message }}</small>@enderror
</div>

<div class="form-group">
	<label>Poin</label>
	<input type="number" name="points" class="form-control" value="{{ old('points', $editing ? $memberPointHistory->points : '') }}" required>
	@error('points')<small class="text-danger">{{ $message }}</small>@enderror
</div>

<div class="form-group">
	<label>Tipe</label>
	<select name="type" class="form-control" required>
		@php($types = ['add' => 'Tambah', 'redeem' => 'Redeem', 'expire' => 'Expire'])
		@foreach($types as $val => $label)
			<option value="{{ $val }}" {{ old('type', $editing ? $memberPointHistory->type : '') === $val ? 'selected' : '' }}>{{ $label }}</option>
		@endforeach
	</select>
	@error('type')<small class="text-danger">{{ $message }}</small>@enderror
</div>

<div class="form-group">
	<label>Keterangan</label>
	<textarea name="description" class="form-control" rows="3" required>{{ old('description', $editing ? $memberPointHistory->description : '') }}</textarea>
	@error('description')<small class="text-danger">{{ $message }}</small>@enderror
</div>

<button type="submit" class="btn btn-primary">Simpan</button>
<a href="{{ route('backend.member-point-histories.index') }}" class="btn btn-secondary">Batal</a>


