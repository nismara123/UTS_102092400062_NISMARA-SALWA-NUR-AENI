@extends('admin.layouts.app')

@section('content')
<div class="container-fluid px-4">

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('admin.dashboard') }}">Beranda</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('pengadaan.index') }}">Pengadaan Stok</a>
            </li>
            <li class="breadcrumb-item active">
                Tambah Pengadaan Stok
            </li>
        </ol>
    </nav>

    <h4 class="mb-4">Pengadaan Stok</h4>

    <div class="card">
        <div class="card-body">

            <form method="POST"
                  action="{{ route('pengadaan.store') }}"
                  id="formPengadaan">
                @csrf

                <div class="row mb-3">

                    <div class="col-md-6">
                        <label class="form-label">
                            Pemasok <span class="text-danger">*</span>
                        </label>

                        <select name="supplier_id"
                                class="form-select @error('supplier_id') is-invalid @enderror"
                                required>

                            <option value="">Pilih Pemasok</option>

                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}"
                                    {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->nama_supplier }}
                                </option>
                            @endforeach

                        </select>

                        @error('supplier_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Tanggal Pengadaan <span class="text-danger">*</span>
                        </label>

                        <input type="date"
                               name="tanggal"
                               class="form-control @error('tanggal') is-invalid @enderror"
                               value="{{ old('tanggal', date('Y-m-d')) }}"
                               min="{{ date('Y-m-d') }}"
                               required>

                        @error('tanggal')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                </div>

                <h5 class="mb-3">Daftar Barang</h5>

                <div class="table-responsive">
                    <table class="table table-bordered" id="tableBarang">

                        <thead class="table-light">
                            <tr>
                                <th width="35%">Nama Barang</th>
                                <th width="15%">Satuan</th>
                                <th width="15%">Jumlah</th>
                                <th width="15%">Harga</th>
                                <th width="15%">Subtotal</th>
                                <th width="5%">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr class="item-row">

                                <td>
                                    <select name="barang_id[]"
                                            class="form-select barang-select"
                                            required>

                                        <option value="">Pilih Barang</option>

                                        @foreach($barangs as $barang)
                                            <option value="{{ $barang->id }}"
                                                data-harga="{{ $barang->harga_beli }}"
                                                data-satuan="{{ $barang->satuan }}">
                                                {{ $barang->nama_barang }}
                                            </option>
                                        @endforeach

                                    </select>
                                </td>

                                <td>
                                    <input type="text"
                                           class="form-control satuan"
                                           readonly
                                           value="-">
                                </td>

                                <td>
                                    <input type="number"
                                           name="jumlah_pesan[]"
                                           class="form-control jumlah"
                                           min="1"
                                           value="1"
                                           required>
                                </td>

                                <td>
                                    <input type="number"
                                           name="harga_satuan[]"
                                           class="form-control harga"
                                           min="0"
                                           step="0.01"
                                           value="0"
                                           required>
                                </td>

                                <td>
                                    <input type="text"
                                           class="form-control subtotal"
                                           readonly
                                           value="Rp 0">
                                </td>

                                <td class="text-center">
                                    <button type="button"
                                            class="btn btn-sm btn-danger remove-row"
                                            disabled>
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>

                            </tr>
                        </tbody>

                    </table>
                </div>

                <button type="button"
                        class="btn btn-primary mb-3"
                        id="btnTambahBaris">
                    <i class="fas fa-plus"></i> Tambah Barang
                </button>

                <div class="text-end mb-3">
                    <h5>
                        Total Harga:
                        <span id="totalHarga">Rp 0</span>
                    </h5>
                </div>

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('pengadaan.index') }}"
                       class="btn btn-outline-secondary">
                        Batal
                    </a>

                    <button type="submit"
                        class="btn btn-success"
                        onclick="this.disabled=true; this.innerText='Menyimpan...'; this.form.submit();">
                        Simpan Pengadaan
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const tbody = document.querySelector('#tableBarang tbody');
    const btnTambah = document.getElementById('btnTambahBaris');

    function hitungTotal() {

        let total = 0;

        document.querySelectorAll('.item-row').forEach(row => {

            let jumlah = parseFloat(row.querySelector('.jumlah').value) || 0;
            let harga  = parseFloat(row.querySelector('.harga').value) || 0;

            let subtotal = jumlah * harga;

            row.querySelector('.subtotal').value =
                'Rp ' + subtotal.toLocaleString('id-ID');

            total += subtotal;
        });

        document.getElementById('totalHarga').textContent =
            'Rp ' + total.toLocaleString('id-ID');
    }

    function updateButtonHapus() {

        const rows = document.querySelectorAll('.item-row');

        rows.forEach(row => {
            row.querySelector('.remove-row').disabled =
                rows.length === 1;
        });
    }

    btnTambah.addEventListener('click', function () {

        const clone = tbody.rows[0].cloneNode(true);

        clone.querySelector('.barang-select').value = '';
        clone.querySelector('.satuan').value = '-';
        clone.querySelector('.jumlah').value = 1;
        clone.querySelector('.harga').value = 0;
        clone.querySelector('.subtotal').value = 'Rp 0';

        tbody.appendChild(clone);

        updateButtonHapus();
        hitungTotal();
    });

    tbody.addEventListener('click', function (e) {

        if (e.target.closest('.remove-row')) {

            if (document.querySelectorAll('.item-row').length > 1) {
                e.target.closest('.item-row').remove();
                updateButtonHapus();
                hitungTotal();
            }
        }
    });

    tbody.addEventListener('change', function (e) {

        if (e.target.classList.contains('barang-select')) {

            const row = e.target.closest('.item-row');
            const opt = e.target.options[e.target.selectedIndex];

            row.querySelector('.harga').value =
                opt.dataset.harga || 0;

            row.querySelector('.satuan').value =
                opt.dataset.satuan || '-';

            hitungTotal();
        }
    });

    tbody.addEventListener('input', function (e) {

        if (
            e.target.classList.contains('jumlah') ||
            e.target.classList.contains('harga')
        ) {
            hitungTotal();
        }
    });

    hitungTotal();
    updateButtonHapus();

});
</script>
@endpush

@endsection
