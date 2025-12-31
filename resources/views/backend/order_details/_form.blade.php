@php($editing = isset($orderDetail))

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
	<label>Order</label>
	<select name="order_id" class="form-control" required>
		<option value="">-- Pilih --</option>
		@foreach($orders as $o)
			<option value="{{ $o->id }}" {{ (int)old('order_id', $editing ? $orderDetail->order_id : 0) === $o->id ? 'selected' : '' }}>{{ $o->order_number }}</option>
		@endforeach
	</select>
	@error('order_id')<small class="text-danger">{{ $message }}</small>@enderror
</div>

<div class="form-group">
	<label>Paket</label>
	<select name="laundry_package_id" class="form-control" required>
		<option value="">-- Pilih --</option>
		@foreach($laundryPackages as $lp)
			<option value="{{ $lp->id }}" {{ (int)old('laundry_package_id', $editing ? $orderDetail->laundry_package_id : 0) === $lp->id ? 'selected' : '' }}>{{ $lp->name }}</option>
		@endforeach
	</select>
	@error('laundry_package_id')<small class="text-danger">{{ $message }}</small>@enderror
</div>

<div class="form-group">
	<label>Qty</label>
	<input type="number" name="quantity" min="1" class="form-control" value="{{ old('quantity', $editing ? $orderDetail->quantity : '') }}" required>
	@error('quantity')<small class="text-danger">{{ $message }}</small>@enderror
</div>

<div class="form-group">
	<label>Harga</label>
	<input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', $editing ? $orderDetail->price : '') }}" required>
	@error('price')<small class="text-danger">{{ $message }}</small>@enderror
</div>

<div class="form-group">
	<label>Total</label>
	<input type="number" step="0.01" name="total_amount" class="form-control" value="{{ old('total_amount', $editing ? $orderDetail->total_amount : '') }}" required>
	@error('total_amount')<small class="text-danger">{{ $message }}</small>@enderror
</div>

<button type="submit" class="btn btn-primary">Simpan</button>
<a href="{{ route('backend.order-details.index') }}" class="btn btn-secondary">Batal</a>


