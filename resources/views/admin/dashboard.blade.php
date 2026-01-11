@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
       {{-- Menu Lateral --}}
<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-dark sidebar collapse">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column text-white">

            <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>

            <hr class="text-secondary">

            <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('admin.products') }}">
                    <i class="bi bi-box-seam"></i> Produtos
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('admin.stock') }}">
                    <i class="bi bi-archive"></i> Stock
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('admin.expiring') }}">
                    <i class="bi bi-exclamation-triangle"></i> Produtos a Expirar
                </a>
            </li>

            <hr class="text-secondary">

            <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('admin.sales') }}">
                    <i class="bi bi-cart-check"></i> Vendas
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('admin.profit') }}">
                    <i class="bi bi-graph-up-arrow"></i> Lucro
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('admin.sales.report') }}">
                    <i class="bi bi-file-earmark-bar-graph"></i> Relatório de Vendas
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('admin.cashflow') }}">
                    <i class="bi bi-cash-coin"></i> Fluxo de Caixa
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('admin.accounts') }}">
                    <i class="bi bi-wallet2"></i> Contas a Pagar / Receber
                </a>
            </li>

            <hr class="text-secondary">

            <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('admin.users') }}">
                    <i class="bi bi-people"></i> Usuários
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('admin.suppliers') }}">
                    <i class="bi bi-truck"></i> Fornecedores
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('admin.categories') }}">
                    <i class="bi bi-tags"></i> Categorias
                </a>
            </li>

            <hr class="text-secondary">

            <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('admin.about') }}">
                    <i class="bi bi-person-circle"></i> Sobre mim
                </a>
            </li>

        </ul>
    </div>
</nav>



        {{-- Conteúdo Principal --}}
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Bem-vindo, Admin {{ Auth::user()->name }}</h1>
            </div>

            {{-- Cards de Resumo --}}
            <div class="row g-4">
                <div class="col-md-3 col-sm-6">
                    <div class="card text-white bg-primary mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Usuários</h5>
                            <p class="card-text fs-4">{{ $userCount ?? 0 }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card text-white bg-success mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Produtos</h5>
                            <p class="card-text fs-4">{{ $productCount ?? 0 }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card text-white bg-warning mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Vendas Hoje</h5>
                            <p class="card-text fs-4">{{ $salesToday ?? 0 }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card text-white bg-danger mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Lucro</h5>
                            <p class="card-text fs-4">MZN {{ number_format($profit ?? 0, 2) }}</p>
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
