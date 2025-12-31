@php($editing = isset($transaction))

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
			<option value="{{ $o->id }}" {{ (int)old('order_id', $editing ? $transaction->order_id : 0) === $o->id ? 'selected' : '' }}>{{ $o->order_number }}</option>
		@endforeach
	</select>
	@error('order_id')<small class="text-danger">{{ $message }}</small>@enderror
</div>

<div class="form-group">
	<label>User</label>
	<select name="user_id" class="form-control" required>
		<option value="">-- Pilih --</option>
		@foreach($users as $u)
			<option value="{{ $u->id }}" {{ (int)old('user_id', $editing ? $transaction->user_id : 0) === $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
		@endforeach
	</select>
	@error('user_id')<small class="text-danger">{{ $message }}</small>@enderror
</div>

<div class="form-group">
	<label>Jumlah</label>
	<input type="number" step="0.01" name="amount" class="form-control" value="{{ old('amount', $editing ? $transaction->amount : '') }}" required>
	@error('amount')<small class="text-danger">{{ $message }}</small>@enderror
</div>

<div class="form-group">
	<label>Status</label>
	<input type="text" name="status" class="form-control" value="{{ old('status', $editing ? $transaction->status : '') }}" required>
	@error('status')<small class="text-danger">{{ $message }}</small>@enderror
</div>

<div class="form-group">
	<label>Metode Pembayaran</label>
	<input type="text" name="payment_method" class="form-control" value="{{ old('payment_method', $editing ? $transaction->payment_method : '') }}" required>
	@error('payment_method')<small class="text-danger">{{ $message }}</small>@enderror
</div>

<div class="form-group">
	<label>Bukti Pembayaran (path)</label>
	<input type="text" name="proof_of_payment" class="form-control" value="{{ old('proof_of_payment', $editing ? $transaction->proof_of_payment : '') }}" required>
	@error('proof_of_payment')<small class="text-danger">{{ $message }}</small>@enderror
</div>

<button type="submit" class="btn btn-primary">Simpan</button>
<a href="{{ route('backend.transactions.index') }}" class="btn btn-secondary">Batal</a>


