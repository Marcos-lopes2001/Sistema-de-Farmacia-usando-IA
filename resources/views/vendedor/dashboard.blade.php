@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">

        {{-- Menu Lateral --}}
        <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-dark sidebar collapse">
            <div class="position-sticky pt-3">
                <ul class="nav flex-column text-white">

                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('vendedor.dashboard') }}">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>

                    <hr class="text-secondary">

                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('vendedor.produtos.index') }}">
                            <i class="bi bi-box-seam"></i> Produtos Disponíveis
                        </a>
                    </li>

                    <hr class="text-secondary">

                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('vendedor.vendas.index') }}">
                            <i class="bi bi-cart-check"></i> Lista de Vendas
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('vendedor.vendas.create') }}">
                            <i class="bi bi-plus-square"></i> Registrar Nova Venda
                        </a>
                    </li>

                </ul>
            </div>
        </nav>

        {{-- Conteúdo Principal --}}
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Bem-vindo, {{ Auth::user()->name }}</h1>
            </div>

            {{-- Cards de Resumo --}}
            <div class="row g-4">
                <div class="col-md-3 col-sm-6">
                    <div class="card text-white bg-primary mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Vendas Hoje</h5>
                            <p class="card-text fs-4">{{ $totalSalesToday ?? 0 }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card text-white bg-success mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Produtos Vendidos</h5>
                            <p class="card-text fs-4">{{ $totalProductsSold ?? 0 }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card text-white bg-warning mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Vendas Semana</h5>
                            <p class="card-text fs-4">{{ $totalSalesWeek ?? 0 }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card text-white bg-danger mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Produtos em Stock Baixo</h5>
                            <p class="card-text fs-4">{{ $lowStockProducts ?? 0 }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Gráfico de Vendas --}}
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            Estatísticas de Vendas
                        </div>
                        <div class="card-body">
                            <canvas id="salesChart" height="100"></canvas>
                        </div>
                    </div>
                </div>
            </div>

        </main>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($salesLabels ?? []),
            datasets: [{
                label: 'Vendas',
                data: @json($salesData ?? []),
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 2,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: true } },
            scales: { y: { beginAtZero: true } }
        }
    });
});
</script>
@endsection
