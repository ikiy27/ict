@extends('layouts.app')
<style>
    /* General Styles */
    body {
        font-family: 'Roboto', sans-serif;
    }

    /* Main Container */
    .pcoded-main-container {
        padding: 20px;
    }

    /* Card Styles */
    .card {
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
    }

    .card-body {
        padding: 20px;
    }

    /* Card Header */
    .card-title {
        font-size: 18px;
        font-weight: 600;
    }

    /* Financial Cards */
    .card .icon {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 40px;
        width: 40px;
        border-radius: 50%;
        font-size: 20px;
        color: #fff;
    }

    .icon-box-success {
        background-color: #28a745;
    }

    .icon-box-danger {
        background-color: #dc3545;
    }

    .icon-item {
        font-size: 20px;
    }

    /* Transaction History */
    .transaction-chart {
        width: 100%;
        height: 200px;
    }

    /* Recent Activity */
    .bg-gray-dark {
        background-color: #f8f9fa;
    }

    .preview-list {
        margin-top: 20px;
    }

    .preview-item {
        display: flex;
        align-items: center;
        padding: 10px 0;
    }

    .preview-thumbnail {
        width: 50px;
        height: 50px;
        margin-right: 15px;
    }

    .preview-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 50px;
        width: 50px;
        border-radius: 50%;
        color: #fff;
    }

    .bg-primary {
        background-color: #007bff;
    }

    .bg-success {
        background-color: #28a745;
    }

    .bg-info {
        background-color: #17a2b8;
    }

    .bg-warning {
        background-color: #ffc107;
    }

    .bg-danger {
        background-color: #dc3545;
    }

    .preview-item-content {
        flex-grow: 1;
        display: flex;
        justify-content: space-between;
    }

    .text-muted {
        color: #6c757d;
    }

    /* Responsive Adjustments */
    @media (max-width: 767px) {
        .pcoded-main-container {
            padding: 10px;
        }

        .card-body {
            padding: 15px;
        }

        .card-title {
            font-size: 16px;
        }

        .transaction-chart {
            height: 150px;
        }

        .preview-item {
            flex-direction: column;
            align-items: flex-start;
        }

        .preview-thumbnail {
            margin-bottom: 10px;
        }
    }
</style>
@section('content')
    <section class="pcoded-main-container">
        <div class="pcoded-wrapper">
            <div class="pcoded-content">
                <div class="pcoded-inner-content">
                    <div class="main-body">
                        <div class="page-wrapper">
                            <!-- [ breadcrumb ] start -->
                            <div class="page-header">
                                <div class="page-block">
                                    <div class="row align-items-center">
                                        <div class="col-md-12">
                                            <div class="page-header-title">
                                                <h5 class="m-b-10">JKR Hulu Langat</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Financial Cards -->
                            <div class="row">
                                <div class="col-xl-6 col-sm-6 grid-margin stretch-card">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="d-flex align-items-center justify-content-between">
                                                        <h3 class="mb-0">
                                                            {{$totalSurat}} Surat Permohonan
                                                        </h3>
                                                        <!-- Optional: Badge -->
                                                        <a href="{{ route('kelulusan.index', ['type' => 'surat']) }}" title="Lihat permohonan baru">
                                                            <span class="badge badge-pill badge-danger">
                                                                <i class="fas fa-bell text-warning mr-2"></i>
                                                                {{$surat}}
                                                            </span>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- <h6 class="text-muted font-weight-normal">Syarikat</h6> -->
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-sm-6 grid-margin stretch-card">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="d-flex align-items-center justify-content-between">
                                                        <h3 class="mb-0">
                                                            {{$totalProjek}} Aduan 
                                                        </h3>
                                                        <!-- Optional: Badge -->
                                                        <a href="{{ route('kelulusan.index', ['type' => 'projek']) }}" title="Lihat permohonan baru">
                                                            <span class="badge badge-pill badge-danger">
                                                                <i class="fas fa-bell text-warning mr-2"></i>{{ $projek }}
                                                            </span>
                                                        </a>                                                    
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- <h6 class="text-muted font-weight-normal">Syarikat</h6> -->
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Charts -->
                            <div class="row">
                                <div class="col-md-12 grid-margin stretch-card">
                                    <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h4 class="card-title mb-0">Surat Permohonan & Projek Baru</h4>
                                        </div>
                                        <div class="d-flex justify-content-center mt-4">
                                            <!-- Centering wrapper -->
                                            <div id="donut-chart" style="max-width: 500px; width: 100%; height: 500px;"></div>
                                        </div>
                                    </div>
                                    </div>
                                </div>
                                </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
  document.addEventListener('DOMContentLoaded', function () {
    var combinedData = [30, 35, 15]; // Removed blade double curly for simplicity here

    var options = {
      chart: {
        type: 'donut',
        height: 500,   // Fixed height to match container style
        width: '100%', // Full width of container max 400px
      },
      series: combinedData,
      labels: ['Surat Permohonan', 'Projek Baru', 'Projek Diluluskan'],
      colors: ['#28a745', '#dc3545', '#000000'],
    };

    var chart = new ApexCharts(document.querySelector("#donut-chart"), options);
    chart.render();
  });
</script>
@endsection
