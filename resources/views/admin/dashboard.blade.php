@extends('templates.app')

@section('content')


<style>
    /* Global Styles for a Clean Look */
    .container {
        padding-top: 3rem;
        padding-bottom: 3rem;
    }

    /* Card Styling */
    .dashboard-card {
        background-color: #ffffff;
        border: none;
        border-radius: 1.25rem; /* Sudut lebih membulat */
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08); /* Shadow lembut */
        padding: 2.5rem;
        transition: transform 0.3s ease;
        height: 100%; /* Pastikan card mengisi kolom */
    }
    .dashboard-card:hover {
        transform: translateY(-5px);
    }

    /* Heading Styles */
    .main-title {
        color: #2c3e50; /* Teks gelap */
        font-weight: 700;
        margin-bottom: 1.5rem;
        border-left: 5px solid #3498db; /* Aksen biru di judul */
        padding-left: 15px;
        line-height: 1.2;
    }

    /* Alert Success Styling */
    .alert-success {
        background-color: #e6f7ff; /* Latar belakang biru muda */
        color: #31708f; /* Teks biru tua */
        border: 1px solid #b3e3f7;
        border-radius: 0.75rem;
        padding: 1rem 1.5rem;
        font-weight: 500;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    }
    .welcome-text {
        font-weight: 700;
        color: #2980b9; /* Lebih menonjol */
    }

    /* Chart Container Styling */
    .chart-container {
        position: relative;
        height: 400px; /* Tinggi tetap untuk grafik */
    }
</style>

<div class="container">
    <h3 class="main-title">Statistik Penjualan Makanan</h3>

    @if (Session::get('success'))
        <div class="alert alert-success mb-5" role="alert">
            {{ Session::get('success') }}
            <b class="welcome-text">Selamat Datang, {{ Auth::user()->name }}</b>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-8 col-md-10 mx-auto">
            <div class="dashboard-card">
                <h5 class="fw-bold mb-4 text-dark">
                    Volume Transaksi Menu Bulan {{ now()->format('F Y') }}
                </h5>
                <div class="chart-container">
                    {{-- Canvas Chart.js akan dirender di sini --}}
                    <canvas id="chartBar"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('script')
<script>
    // Inisialisasi variabel untuk data chart
    let labelsBar = [];
    let dataBar = [];

    // Warna kustom untuk Chart.js (Skema Biru/Hijau yang Tenang)
    const chartColors = [
        '#3498db', // Biru
        '#2ecc71', // Hijau
        '#f1c40f', // Kuning
        '#e74c3c', // Merah
        '#9b59b6', // Ungu
        '#1abc9c', // Cyan
        '#e67e22', // Jingga
        '#34495e', // Dark Blue
        '#7f8c8d'  // Abu-abu
    ];

    // Fungsi untuk mengambil data menggunakan AJAX
    function fetchDataAndRenderChart() {
        $.ajax({
            url: "{{ route('admin.carts.chart') }}",
            method: "GET",
            success: function(response) {
                // Pastikan response.labels dan response.data adalah array
                if (Array.isArray(response.labels) && Array.isArray(response.data)) {
                    labelsBar = response.labels;
                    dataBar = response.data;
                    showChartBar();
                } else {
                    console.error('Data chart tidak valid:', response);
                    alert('Gagal: Format data chart yang diterima tidak sesuai.');
                }
            },
            error: function(err) {
                console.error('AJAX Gagal:', err);
                alert('Gagal mengambil data chart makanan. Silakan coba refresh.');
            }
        });
    }

    // Fungsi konfigurasi dan rendering Chart.js
    function showChartBar() {
        const ctx = document.getElementById('chartBar');

        // Menentukan warna background untuk setiap bar
        const backgroundColors = dataBar.map((_, index) => {
            return chartColors[index % chartColors.length]; // Mengulang warna jika data lebih banyak
        });

        // Menentukan warna border
        const borderColors = dataBar.map((_, index) => {
            return chartColors[index % chartColors.length];
        });

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labelsBar,
                datasets: [{
                    label: 'Jumlah Item Terjual',
                    data: dataBar,
                    backgroundColor: backgroundColors,
                    borderColor: borderColors,
                    borderWidth: 1,
                    borderRadius: 5, // Membuat sudut bar lebih tumpul
                    barPercentage: 0.7, // Lebar bar
                    categoryPercentage: 0.8 // Jarak antar kategori
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false, // Penting agar chart memenuhi .chart-container
                plugins: {
                    legend: {
                        display: false // Sembunyikan legenda karena hanya ada 1 dataset
                    },
                    title: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(44, 62, 80, 0.9)',
                        titleFont: { weight: 'bold' },
                        bodyFont: { weight: 'normal' }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)', // Garis grid sangat tipis
                            borderColor: 'rgba(0, 0, 0, 0.1)'
                        },
                        ticks: {
                            color: '#7f8c8d', // Warna teks sumbu Y
                            stepSize: 1 // Jika data berupa integer
                        }
                    },
                    x: {
                        grid: {
                            display: false // Sembunyikan grid vertikal
                        },
                        ticks: {
                            color: '#7f8c8d' // Warna teks sumbu X
                        }
                    }
                }
            }
        });
    }

    // Panggil fungsi pengambilan data setelah halaman dimuat
    $(document).ready(function() {
        fetchDataAndRenderChart();
    });
</script>
@endpush
