@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h4 class="mb-0"><i class="fas fa-edit"></i> Edit Penjualan #{{ $penjualan->idpenjualan }}</h4>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('penjualan.update', $penjualan->idpenjualan) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Tanggal Penjualan</label>
                                <input type="datetime-local" class="form-control" name="created_at" 
                                       value="{{ \Carbon\Carbon::parse($penjualan->created_at)->format('Y-m-d\TH:i') }}" 
                                       required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">User</label>
                                <select class="form-select" name="iduser" required>
                                    <option value="">-- Pilih User --</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->iduser }}" {{ $penjualan->iduser == $user->iduser ? 'selected' : '' }}>
                                            {{ $user->username }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <hr>

                        <h5 class="mb-3">Detail Item Penjualan</h5>
                        
                        <div id="items-container">
                            @foreach($penjualan->detail as $index => $detail)
                            <div class="card mb-3 item-row">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label class="form-label">Barang</label>
                                            <select class="form-select barang-select" name="items[{{ $index }}][idbarang]" required>
                                                <option value="">-- Pilih Barang --</option>
                                                @foreach($barang as $b)
                                                    <option value="{{ $b->idbarang }}" 
                                                            data-harga="{{ $b->harga }}"
                                                            data-stok="{{ $b->stok }}"
                                                            {{ $detail->idbarang == $b->idbarang ? 'selected' : '' }}>
                                                        {{ $b->nama }} (Stok: {{ $b->stok }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Harga Jual</label>
                                            <input type="number" class="form-control harga-input" 
                                                   name="items[{{ $index }}][harga_jual]" 
                                                   value="{{ $detail->harga_jual }}" 
                                                   min="0" required>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Qty</label>
                                            <input type="number" class="form-control qty-input" 
                                                   name="items[{{ $index }}][qty]" 
                                                   value="{{ $detail->qty }}" 
                                                   min="1" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Subtotal</label>
                                            <input type="text" class="form-control subtotal-display" 
                                                   value="Rp {{ number_format($detail->harga_jual * $detail->qty, 0, ',', '.') }}" 
                                                   readonly>
                                            <input type="hidden" class="subtotal-value" 
                                                   name="items[{{ $index }}][subtotal]" 
                                                   value="{{ $detail->harga_jual * $detail->qty }}">
                                        </div>
                                        <div class="col-md-1">
                                            <label class="form-label">&nbsp;</label>
                                            <button type="button" class="btn btn-danger btn-block remove-item">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <button type="button" class="btn btn-success mb-3" id="add-item">
                            <i class="fas fa-plus"></i> Tambah Item
                        </button>

                        <hr>

                        <div class="row">
                            <div class="col-md-6 offset-md-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <table class="table table-borderless mb-0">
                                            <tr>
                                                <td><strong>Subtotal:</strong></td>
                                                <td class="text-end" id="subtotal-display">Rp 0</td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <strong>PPN (%):</strong>
                                                    <input type="number" class="form-control form-control-sm d-inline w-auto" 
                                                           id="ppn-percent" value="11" min="0" max="100" step="0.01">
                                                </td>
                                                <td class="text-end" id="ppn-display">Rp 0</td>
                                            </tr>
                                            <tr class="table-primary">
                                                <td><strong>Total:</strong></td>
                                                <td class="text-end"><strong id="total-display">Rp 0</strong></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>

                                <input type="hidden" name="subtotal_nilai" id="subtotal-input" value="{{ $penjualan->subtotal_nilai }}">
                                <input type="hidden" name="ppn" id="ppn-input" value="{{ $penjualan->ppn }}">
                                <input type="hidden" name="total_nilai" id="total-input" value="{{ $penjualan->total_nilai }}">
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save"></i> Update Penjualan
                            </button>
                            <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let itemIndex = {{ count($penjualan->detail) }};

    // Fungsi hitung total
    function calculateTotal() {
        let subtotal = 0;
        document.querySelectorAll('.subtotal-value').forEach(input => {
            subtotal += parseFloat(input.value) || 0;
        });

        let ppnPercent = parseFloat(document.getElementById('ppn-percent').value) || 0;
        let ppn = subtotal * (ppnPercent / 100);
        let total = subtotal + ppn;

        document.getElementById('subtotal-display').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
        document.getElementById('ppn-display').textContent = 'Rp ' + ppn.toLocaleString('id-ID');
        document.getElementById('total-display').textContent = 'Rp ' + total.toLocaleString('id-ID');

        document.getElementById('subtotal-input').value = subtotal;
        document.getElementById('ppn-input').value = ppn;
        document.getElementById('total-input').value = total;
    }

    // Event listener untuk perubahan harga dan qty
    document.addEventListener('input', function(e) {
        if (e.target.classList.contains('harga-input') || e.target.classList.contains('qty-input')) {
            let row = e.target.closest('.item-row');
            let harga = parseFloat(row.querySelector('.harga-input').value) || 0;
            let qty = parseFloat(row.querySelector('.qty-input').value) || 0;
            let subtotal = harga * qty;

            row.querySelector('.subtotal-display').value = 'Rp ' + subtotal.toLocaleString('id-ID');
            row.querySelector('.subtotal-value').value = subtotal;
            calculateTotal();
        }

        if (e.target.id === 'ppn-percent') {
            calculateTotal();
        }
    });

    // Event listener untuk perubahan barang
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('barang-select')) {
            let selected = e.target.options[e.target.selectedIndex];
            let harga = selected.getAttribute('data-harga') || 0;
            let row = e.target.closest('.item-row');
            row.querySelector('.harga-input').value = harga;
            row.querySelector('.harga-input').dispatchEvent(new Event('input'));
        }
    });

    // Tambah item baru
    document.getElementById('add-item').addEventListener('click', function() {
        let template = `
            <div class="card mb-3 item-row">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label">Barang</label>
                            <select class="form-select barang-select" name="items[${itemIndex}][idbarang]" required>
                                <option value="">-- Pilih Barang --</option>
                                @foreach($barang as $b)
                                    <option value="{{ $b->idbarang }}" data-harga="{{ $b->harga }}" data-stok="{{ $b->stok }}">
                                        {{ $b->nama }} (Stok: {{ $b->stok }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Harga Jual</label>
                            <input type="number" class="form-control harga-input" name="items[${itemIndex}][harga_jual]" min="0" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Qty</label>
                            <input type="number" class="form-control qty-input" name="items[${itemIndex}][qty]" value="1" min="1" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Subtotal</label>
                            <input type="text" class="form-control subtotal-display" value="Rp 0" readonly>
                            <input type="hidden" class="subtotal-value" name="items[${itemIndex}][subtotal]" value="0">
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">&nbsp;</label>
                            <button type="button" class="btn btn-danger btn-block remove-item">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        document.getElementById('items-container').insertAdjacentHTML('beforeend', template);
        itemIndex++;
    });

    // Hapus item
    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-item')) {
            if (document.querySelectorAll('.item-row').length > 1) {
                e.target.closest('.item-row').remove();
                calculateTotal();
            } else {
                alert('Minimal harus ada 1 item!');
            }
        }
    });

    // Hitung total pertama kali
    calculateTotal();
});
</script>
@endsection