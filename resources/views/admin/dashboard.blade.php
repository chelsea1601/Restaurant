@extends('templates.app')

@section('content')
    <div class="container mt-5">
        <h5>Grafik Pembelian Makanan</h5>
    @if (Session::get('success'))
        <div class="alert alert-success">
            {{ Session::get('success') }}
            <b>Selamat Datang, {{ Auth::user()->name }}</b>
        </div>
    @endif
    <div class="row">
        <div class="col-6">
            <h5>Data Pembelian Makanan Bulan {{ now()->format('F') }}</h5>
            <canvas id="chartBar"></canvas>
        </div>
    </div>
    </div>
@endsection

@push('script')
  <script>
    // ajax dipanggil ketika halaman baru selesai di refresh
    $(function(){
        let labelsBar = [];
        let dataBar = [];
        $.ajax({
            url : "{{ route('admin.carts.chart') }}", // Ganti ke admin.carts.chart
            method : "GET",
            success : function(response) {
                labelsBar = response.labels;
                dataBar = response.data;
                // fungsi konfigurasi chart
                showChartBar();
            },
            error : function(err) {
                alert('Gagal mengambil data chart makanan'); // Update pesan error
             }
        });

        function showChartBar() {
            const ctx = document.getElementById('chartBar');

            new Chart(ctx, {
                type: 'bar',
                data: {
                labels: labelsBar,
                datasets: [{
                    label: 'Jumlah Pembelian',
                    data: dataBar,
                    borderWidth: 1
                }]
                },
                options: {
                scales: {
                    y: {
                    beginAtZero: true
                    }
                }
                }
            });
        }
    })
  </script>
@endpush
