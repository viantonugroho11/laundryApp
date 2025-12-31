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
	<label>User</label>
	@if($editing)
		<input type="text" class="form-control" value="{{ $order->user->name }}" readonly>
		<input type="hidden" name="user_id" value="{{ $order->user_id }}">
	@else
		<select name="user_id" class="form-control" required>
			<option value="">-- Pilih --</option>
			@foreach($users as $u)
				<option value="{{ $u->id }}" {{ (int)old('user_id', $editing ? $order->user_id : 0) === $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
			@endforeach
		</select>
	@endif
	@error('user_id')<small class="text-danger">{{ $message }}</small>@enderror
</div>

<div class="form-group">
	<label>Order Details</label>
	<div class="table-responsive">
		<table class="table table-bordered mb-2" id="order-details-table">
			<thead>
				<tr>
					<th style="width: 40%;">Paket</th>
					<th style="width: 15%;">Qty</th>
					<th style="width: 20%;">Harga</th>
					<th style="width: 20%;">Subtotal</th>
					<th style="width: 5%;">Aksi</th>
				</tr>
			</thead>
			<tbody>
				@foreach(old('details', $editing ? $order->details->map(function($d){ return ['laundry_package_id' => $d->laundry_package_id, 'quantity' => $d->quantity]; })->toArray() : [[]]) as $i => $row)
					<tr class="detail-row">
						<td>
							<select name="details[{{ $i }}][laundry_package_id]" class="form-control package-select" required>
								<option value="">-- Pilih Paket --</option>
								@foreach($packages as $p)
									<option value="{{ $p->id }}" {{ (string)($row['laundry_package_id'] ?? '') === (string)$p->id ? 'selected' : '' }}>
										{{ $p->name }}
									</option>
								@endforeach
							</select>
							@error('details.'.$i.'.laundry_package_id')<small class="text-danger d-block">{{ $message }}</small>@enderror
						</td>
						<td>
							<input type="number" min="1" name="details[{{ $i }}][quantity]" class="form-control quantity-input" value="{{ $row['quantity'] ?? 1 }}" required>
							@error('details.'.$i.'.quantity')<small class="text-danger d-block">{{ $message }}</small>@enderror
						</td>
						<td>
							<input type="text" class="form-control price-input" value="0" readonly>
						</td>
						<td>
							<input type="text" class="form-control line-total-input" value="0" readonly>
						</td>
						<td class="text-center align-middle">
							<button type="button" class="btn btn-sm btn-danger remove-row">&times;</button>
						</td>
					</tr>
				@endforeach
			</tbody>
		</table>
	</div>
	<button type="button" id="add-detail-row" class="btn btn-sm btn-outline-primary">Tambah Item</button>
</div>

@if($editing)
<div class="form-group">
	<label>Status</label>
	<select name="status" class="form-control" required>
		@php($statuses = ['pending','inprogress','waiting for pick up','success'])
		@foreach($statuses as $st)
			<option value="{{ $st }}" {{ old('status', $order->status) === $st ? 'selected' : '' }}>
				{{ ucfirst($st) }}
			</option>
		@endforeach
	</select>
	@error('status')<small class="text-danger">{{ $message }}</small>@enderror
</div>
@endif

<div class="form-group">
	<label>Total</label>
	<input type="text" id="order-total-display" class="form-control" value="0" readonly>
</div>

<button type="submit" class="btn btn-primary">Simpan</button>
<a href="{{ route('backend.orders.index') }}" class="btn btn-secondary">Batal</a>

<template id="detail-row-template">
	<tr class="detail-row">
		<td>
			<select class="form-control package-select" required>
				<option value="">-- Pilih Paket --</option>
				@foreach($packages as $p)
					<option value="{{ $p->id }}">{{ $p->name }}</option>
				@endforeach
			</select>
		</td>
		<td>
			<input type="number" min="1" class="form-control quantity-input" value="1" required>
		</td>
		<td>
			<input type="text" class="form-control price-input" value="0" readonly>
		</td>
		<td>
			<input type="text" class="form-control line-total-input" value="0" readonly>
		</td>
		<td class="text-center align-middle">
			<button type="button" class="btn btn-sm btn-danger remove-row">&times;</button>
		</td>
	</tr>
</template>

<script>
	(function(){
		const packagePrices = {
			@foreach($packages as $p)
				'{{ $p->id }}': {{ (float) $p->price }},
			@endforeach
		};

		const table = document.getElementById('order-details-table');
		const tbody = table.querySelector('tbody');
		const addBtn = document.getElementById('add-detail-row');
		const totalDisplay = document.getElementById('order-total-display');
		const rowTemplate = document.getElementById('detail-row-template');

		function formatMoney(value) {
			return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(value);
		}

		function recalcRow(row) {
			const select = row.querySelector('.package-select');
			const qtyInput = row.querySelector('.quantity-input');
			const priceInput = row.querySelector('.price-input');
			const lineTotalInput = row.querySelector('.line-total-input');

			const pkgId = select.value;
			const qty = Math.max(1, parseInt(qtyInput.value || '1', 10));
			const price = pkgId && packagePrices[pkgId] ? Number(packagePrices[pkgId]) : 0;
			const lineTotal = price * qty;
			priceInput.value = formatMoney(price);
			lineTotalInput.value = formatMoney(lineTotal);
		}

		function recalcTotal() {
			let total = 0;
			tbody.querySelectorAll('tr.detail-row').forEach(row => {
				const select = row.querySelector('.package-select');
				const qtyInput = row.querySelector('.quantity-input');
				const pkgId = select.value;
				const qty = Math.max(1, parseInt(qtyInput.value || '1', 10));
				const price = pkgId && packagePrices[pkgId] ? Number(packagePrices[pkgId]) : 0;
				total += price * qty;
			});
			totalDisplay.value = formatMoney(total);
		}

		function wireRow(row) {
			const select = row.querySelector('.package-select');
			const qtyInput = row.querySelector('.quantity-input');
			const removeBtn = row.querySelector('.remove-row');

			select.addEventListener('change', () => { recalcRow(row); recalcTotal(); });
			qtyInput.addEventListener('input', () => { recalcRow(row); recalcTotal(); });
			if (removeBtn) {
				removeBtn.addEventListener('click', () => {
					row.remove();
					renameInputs();
					recalcTotal();
				});
			}
			recalcRow(row);
		}

		function renameInputs() {
			const rows = Array.from(tbody.querySelectorAll('tr.detail-row'));
			rows.forEach((row, idx) => {
				const select = row.querySelector('.package-select');
				const qtyInput = row.querySelector('.quantity-input');
				select.setAttribute('name', `details[${idx}][laundry_package_id]`);
				qtyInput.setAttribute('name', `details[${idx}][quantity]`);
			});
		}

		addBtn.addEventListener('click', () => {
			const fragment = rowTemplate.content.cloneNode(true);
			const newRow = fragment.querySelector('tr');
			tbody.appendChild(newRow);
			wireRow(newRow);
			renameInputs();
			recalcTotal();
		});

		// init existing rows
		tbody.querySelectorAll('tr.detail-row').forEach(row => wireRow(row));
		recalcTotal();
	})();
</script>