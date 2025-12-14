<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
        <p class="text-gray-500 text-sm">
            Selamat datang, <span class="font-semibold text-pink-600">{{ Auth::user()->username }}</span>
        </p>
    </x-slot>

    @section('content')
    <style>
        body {
            background-color: #fff5f8; /* pastel pink */
            font-family: 'Figtree', sans-serif;
            color: #4a044e;
        }

        h2 {
            color: #d63384;
        }

        .dashboard-card {
    border-radius: 12px;
    padding: 12px; /* lebih kecil */
    box-shadow: 0 4px 10px rgba(255, 182, 193, 0.3);
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    background: #fff0f6;
    border: 1px solid #f9a8d4;
    height: 100px;       /* tinggi dipendekkan */
    max-width: 200px;    /* lebar dibatasi */
    margin: 0 auto;      /* biar tetap rata tengah */
}

.dashboard-card .icon {
    font-size: 1.2rem;   /* lebih kecil */
    margin-bottom: 0.25rem;
}

.dashboard-card h3 {
    font-size: 0.85rem;  /* lebih kecil */
    font-weight: 600;
    margin-top: 0.25rem;
    color: #6b0f3f;
}


        .dashboard-card h3 {
            font-size: 1rem;
            font-weight: 600;
            margin-top: 0.5rem;
            color: #6b0f3f;
        }

        .dashboard-card .icon {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }
    </style>

          <div class="container mx-auto px-6 py-8">
        <!-- Grid 2 kolom agar berdampingan -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-4"></div>

            <a href="{{ route('barang.index') }}" class="dashboard-card">
                <div class="icon">💄</div>
                <h3>Data Barang</h3>
            </a>

            <a href="{{ route('vendor.index') }}" class="dashboard-card">
                <div class="icon">🏢</div>
                <h3>Data Vendor</h3>
            </a>

            <a href="{{ route('pengadaan.index') }}" class="dashboard-card">
                <div class="icon">🛒</div>
                <h3>Data Pengadaan</h3>
            </a>

            <a href="{{ route('penerimaan.index') }}" class="dashboard-card">
                <div class="icon">📦</div>
                <h3>Data Penerimaan</h3>
            </a>

            <a href="{{ route('penjualan.index') }}" class="dashboard-card">
                <div class="icon">🛍️</div>
                <h3>Data Penjualan</h3>
            </a>

            <a href="{{ route('margin_penjualan.index') }}" class="dashboard-card">
                <div class="icon">💸</div>
                <h3>Margin Penjualan</h3>
            </a>

            <a href="{{ route('satuan.index') }}" class="dashboard-card">
                <div class="icon">📊</div>
                <h3>Satuan</h3>
            </a>

            <a href="{{ route('user.index') }}" class="dashboard-card">
                <div class="icon">👥</div>
                <h3>Data User</h3>
            </a>

            <a href="{{ route('role.index') }}" class="dashboard-card">
                <div class="icon">🔑</div>
                <h3>Role</h3>
            </a>

             <a href="{{ route('kartu_stok.index') }}" class="dashboard-card">
                <div class="icon">📑</div>
                <h3>Kartu Stok</h3>
            </a>

        </div>
    </div>
    @endsection
</x-app-layout>
