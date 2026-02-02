@extends('layouts.app')

@section('title', 'Dashboard - POS Aurora')

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="mb-0" data-aos="fade-right">Dashboard</h1>
                <p class="mb-0 mt-2 opacity-75" data-aos="fade-right" data-aos-delay="100">
                    Selamat datang kembali, {{ auth()->user()->name }}!
                </p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <span class="badge-role" data-aos="fade-left">
                    <i class="bi bi-person-circle me-2"></i>
                    {{ ucfirst(str_replace('_', ' ', auth()->user()->role)) }}
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Dashboard Content -->
<div class="container-fluid py-4">
    @if(in_array(auth()->user()->role, ['superadmin', 'admin', 'manajer']) && isset($stats))
    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-duration="1000">
            <div class="aurora-stats-card">
                <div class="stats-icon primary">
                    <i class="bi bi-box"></i>
                </div>
                <div class="stats-content">
                    <h3 class="stats-number">{{ number_format($stats['total_products'] ?? 0) }}</h3>
                    <p class="stats-label">Total Barang</p>
                    <div class="stats-progress">
                        <div class="progress" style="height: 4px;">
                            <div class="progress-bar bg-primary" style="width: 75%; background: var(--aurora-primary) !important;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="100">
            <div class="aurora-stats-card">
                <div class="stats-icon success">
                    <i class="bi bi-receipt"></i>
                </div>
                <div class="stats-content">
                    <h3 class="stats-number">{{ number_format($stats['total_transactions_today'] ?? 0) }}</h3>
                    <p class="stats-label">Transaksi Hari Ini</p>
                    <div class="stats-progress">
                        <div class="progress" style="height: 4px;">
                            <div class="progress-bar bg-success" style="width: 60%; background: var(--aurora-success) !important;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
            <div class="aurora-stats-card">
                <div class="stats-icon warning">
                    <i class="bi bi-cash-stack"></i>
                </div>
                <div class="stats-content">
                    <h3 class="stats-number">Rp {{ number_format($stats['total_sales_today'] ?? 0, 0, ',', '.') }}</h3>
                    <p class="stats-label">Penjualan Hari Ini</p>
                    <div class="stats-progress">
                        <div class="progress" style="height: 4px;">
                            <div class="progress-bar bg-warning" style="width: 85%; background: var(--aurora-warning) !important;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">
            <div class="aurora-stats-card">
                <div class="stats-icon accent">
                    <i class="bi bi-graph-up"></i>
                </div>
                <div class="stats-content">
                    <h3 class="stats-number">Rp {{ number_format($stats['total_sales_month'] ?? 0, 0, ',', '.') }}</h3>
                    <p class="stats-label">Penjualan Bulan Ini</p>
                    <div class="stats-progress">
                        <div class="progress" style="height: 4px;">
                            <div class="progress-bar bg-info" style="width: 90%; background: var(--aurora-accent) !important;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if(in_array(auth()->user()->role, ['superadmin', 'admin', 'manajer']))
    <!-- Recent Transactions -->
    <div class="row">
        <div class="col-12" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="400">
            <div class="aurora-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-clock-history me-2"></i>
                        Transaksi Terakhir
                    </h5>
                    <a href="{{ route('transaction.index') }}" class="btn-aurora-sm">
                        Lihat Semua
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="aurora-table">
                            <thead>
                                <tr>
                                    <th>Invoice</th>
                                    <th>Kasir</th>
                                    <th>Total</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($recentTransactions) && $recentTransactions->count() > 0)
                                    @foreach($recentTransactions as $transaction)
                                    <tr>
                                        <td>
                                            <span class="invoice-badge">{{ $transaction->invoice_number }}</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                                    {{ strtoupper(substr($transaction->user->name, 0, 1)) }}
                                                </div>
                                                {{ $transaction->user->name }}
                                            </div>
                                        </td>
                                        <td>
                                            <span class="amount-text">Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
                                        </td>
                                        <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <span class="status-badge success">
                                                <i class="bi bi-check-circle me-1"></i>
                                                Selesai
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="5" class="text-center py-4">
                                            <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                                            <span class="text-muted">Belum ada transaksi</span>
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @else
    <!-- Cashier Welcome -->
    <div class="row">
        <div class="col-lg-8 mx-auto" data-aos="fade-up" data-aos-duration="1000">
            <div class="aurora-card text-center py-5">
                <div class="welcome-icon">
                    <i class="bi bi-cash-stack"></i>
                </div>
                <h2 class="welcome-title">Dashboard Kasir</h2>
                <p class="welcome-description">
                    Selamat datang di sistem kasir POS Aurora. Silakan mulai transaksi Anda dengan menekan tombol di bawah ini.
                </p>
                <div class="mt-4">
                    <a href="{{ route('transaction.index') }}" class="btn-aurora primary btn-lg">
                        <i class="bi bi-cart-plus me-2"></i>
                        Buka Kasir
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Quick Actions -->
    @if(in_array(auth()->user()->role, ['superadmin', 'admin']))
    <div class="row mt-4">
        <div class="col-12" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="500">
            <div class="aurora-card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-lightning-charge me-2"></i>
                        Aksi Cepat
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="{{ route('transaction.create') }}" class="quick-action-card">
                                <div class="action-icon primary">
                                    <i class="bi bi-plus-circle"></i>
                                </div>
                                <span>Transaksi Baru</span>
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="{{ route('product.create') }}" class="quick-action-card">
                                <div class="action-icon success">
                                    <i class="bi bi-box-plus"></i>
                                </div>
                                <span>Tambah Barang</span>
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="{{ route('report.index') }}" class="quick-action-card">
                                <div class="action-icon warning">
                                    <i class="bi bi-file-earmark-text"></i>
                                </div>
                                <span>Laporan</span>
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="{{ route('setting.index') }}" class="quick-action-card">
                                <div class="action-icon accent">
                                    <i class="bi bi-gear"></i>
                                </div>
                                <span>Pengaturan</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<style>
/* Aurora Stats Cards */
.aurora-stats-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    padding: 1.5rem;
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
    height: 100%;
}

.aurora-stats-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: var(--aurora-primary);
    transform: scaleX(0);
    transition: transform 0.3s ease;
}

.aurora-stats-card:hover::before {
    transform: scaleX(1);
}

.aurora-stats-card:hover {
    transform: translateY(-5px);
    background: rgba(255, 255, 255, 0.08);
    box-shadow: 0 15px 35px rgba(102, 126, 234, 0.2);
}

.stats-icon {
    width: 60px;
    height: 60px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
    margin-bottom: 1rem;
}

.stats-icon.primary { background: var(--aurora-primary); }
.stats-icon.success { background: var(--aurora-success); }
.stats-icon.warning { background: var(--aurora-warning); }
.stats-icon.accent { background: var(--aurora-accent); }

.stats-number {
    font-size: 2rem;
    font-weight: 700;
    color: white;
    margin-bottom: 0.5rem;
}

.stats-label {
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.9rem;
    margin-bottom: 1rem;
}

.stats-progress {
    margin-top: auto;
}

/* Aurora Cards */
.aurora-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    overflow: hidden;
}

.aurora-card .card-header {
    background: rgba(255, 255, 255, 0.03);
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    padding: 1.25rem 1.5rem;
    color: white;
}

.aurora-card .card-body {
    padding: 1.5rem;
    color: white;
}

/* Aurora Table */
.aurora-table {
    width: 100%;
    color: white;
}

.aurora-table th {
    background: rgba(255, 255, 255, 0.05);
    color: rgba(255, 255, 255, 0.8);
    font-weight: 600;
    padding: 1rem;
    border: none;
}

.aurora-table td {
    padding: 1rem;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    vertical-align: middle;
}

.aurora-table tbody tr:hover {
    background: rgba(255, 255, 255, 0.03);
}

.invoice-badge {
    background: rgba(102, 126, 234, 0.2);
    color: #667eea;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
}

.amount-text {
    font-weight: 700;
    color: #43e97b;
}

.status-badge {
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
}

.status-badge.success {
    background: rgba(67, 233, 123, 0.2);
    color: #43e97b;
}

/* Welcome Section */
.welcome-icon {
    width: 100px;
    height: 100px;
    border-radius: 25px;
    background: var(--aurora-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 2rem;
    font-size: 3rem;
    color: white;
}

.welcome-title {
    font-size: 2rem;
    font-weight: 700;
    color: white;
    margin-bottom: 1rem;
}

.welcome-description {
    color: rgba(255, 255, 255, 0.7);
    font-size: 1.1rem;
    line-height: 1.6;
    max-width: 600px;
    margin: 0 auto;
}

/* Quick Actions */
.quick-action-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 1.5rem;
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 15px;
    text-decoration: none;
    color: white;
    transition: all 0.3s ease;
}

.quick-action-card:hover {
    background: rgba(255, 255, 255, 0.08);
    transform: translateY(-5px);
    color: white;
    text-decoration: none;
}

.action-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    color: white;
    margin-bottom: 0.75rem;
}

/* Small Aurora Button */
.btn-aurora-sm {
    padding: 0.5rem 1rem;
    font-size: 0.875rem;
    background: rgba(102, 126, 234, 0.2);
    color: #667eea;
    border: 1px solid rgba(102, 126, 234, 0.3);
    border-radius: 20px;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-aurora-sm:hover {
    background: rgba(102, 126, 234, 0.3);
    color: #667eea;
    text-decoration: none;
}

/* Avatar */
.avatar-sm {
    width: 32px;
    height: 32px;
    font-size: 0.875rem;
    font-weight: 600;
}
</style>
@endsection
