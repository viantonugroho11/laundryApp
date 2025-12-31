@php($editing = isset($order))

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
	<label>No. Order</label>
	<input type="text" name="order_number" class="form-control" value="{{ old('order_number', $editing ? $order->order_number : '') }}" required>
	@error('order_number')<small class="text-danger">{{ $message }}</small>@enderror
</div>

<div class="form-group">
	<label>User</label>
	<select name="user_id" class="form-control" required>
		<option value="">-- Pilih --</option>
		@foreach($users as $u)
			<option value="{{ $u->id }}" {{ (int)old('user_id', $editing ? $order->user_id : 0) === $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
		@endforeach
	</select>
	@error('user_id')<small class="text-danger">{{ $message }}</small>@enderror
</div>

<div class="form-group">
	<label>Status</label>
	<input type="text" name="status" class="form-control" value="{{ old('status', $editing ? $order->status : '') }}" required>
	@error('status')<small class="text-danger">{{ $message }}</small>@enderror
</div>

<div class="form-group">
	<label>Total</label>
	<input type="number" step="0.01" name="total_amount" class="form-control" value="{{ old('total_amount', $editing ? $order->total_amount : '') }}" required>
	@error('total_amount')<small class="text-danger">{{ $message }}</small>@enderror
</div>

<button type="submit" class="btn btn-primary">Simpan</button>
<a href="{{ route('backend.orders.index') }}" class="btn btn-secondary">Batal</a>


