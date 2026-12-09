
@extends('layouts.app')

@section('title', 'Data Customer')
@section('page_heading', 'Data Customer')

@section('content')

    <!-- JUDUL HALAMAN -->
    <div class="km-page-heading">
        <div>
            <span class="km-page-label">MANAJEMEN PENGHUNI</span>
            <h1>Data Customer</h1>
            <p>Kelola informasi dan kontak customer KostMarket.</p>
        </div>

        <a href="{{ route('customers.create') }}" class="btn">
            + Tambah Customer
        </a>
    </div>

    <!-- NOTIFIKASI -->
    @if(session('success'))
        <div class="km-alert success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="km-alert error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="km-alert error">
            <strong>Periksa kembali data:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- PENCARIAN DAN EKSPOR -->
    <div class="km-customer-toolbar">
        <input
            type="text"
            id="customerSearch"
            class="km-customer-search"
            placeholder="Cari nama, email, atau nomor HP..."
        >

        <button
            type="button"
            class="km-export-btn"
            onclick="exportCustomerTable()">
            ⇩ Ekspor
        </button>
    </div>

    <!-- TABEL CUSTOMER -->
    <div class="card km-table-card">

        <div class="km-table-heading">
            <h3>Daftar Customer</h3>
            <p>Informasi seluruh customer yang terdaftar.</p>
        </div>

        <div class="table-wrap">
            <table class="km-table" id="customerTable">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Customer</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($customers as $customer)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <strong>
                                    {{ $customer->nama_customer }}
                                </strong>
                            </td>

                            <td>{{ $customer->email }}</td>

                            <td>{{ $customer->no_hp }}</td>

                            <td>{{ $customer->alamat ?? '-' }}</td>

                            <td>
                                <div class="km-actions">

                                    <a
                                        href="{{ route('customers.edit', $customer->id) }}"
                                        class="km-edit-btn">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('customers.destroy', $customer->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus customer ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="km-delete-btn">
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="km-empty">
                                    <div>
                                        <x-icon name="users" size="26"/>
                                    </div>
                                    <strong>Belum Ada Data Customer</strong>
                                    <p>Silakan tambahkan data customer terlebih dahulu.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>
        </div>

    </div>

    <!-- JAVASCRIPT PENCARIAN DAN EKSPOR -->
    <script>
        document.getElementById('customerSearch').addEventListener('input', function () {
            const keyword = this.value.toLowerCase();
            const rows = document.querySelectorAll('#customerTable tbody tr');

            rows.forEach(function (row) {
                row.style.display = row.innerText.toLowerCase().includes(keyword)
                    ? ''
                    : 'none';
            });
        });

        function exportCustomerTable() {
            const rows = [
                ['No', 'Nama Customer', 'Email', 'No HP', 'Alamat']
            ];

            document.querySelectorAll('#customerTable tbody tr').forEach(function (row) {
                if (row.cells.length === 6) {
                    rows.push([
                        row.cells[0].innerText,
                        row.cells[1].innerText,
                        row.cells[2].innerText,
                        row.cells[3].innerText,
                        row.cells[4].innerText
                    ]);
                }
            });

            const csv = rows.map(row =>
                row.map(value => '"' + value.replace(/"/g, '""') + '"').join(',')
            ).join('\n');

            const blob = new Blob(['\uFEFF' + csv], {
                type: 'text/csv;charset=utf-8;'
            });

            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = 'data-customer-kostmarket.csv';
            link.click();

            URL.revokeObjectURL(link.href);
        }
    </script>

@endsection
