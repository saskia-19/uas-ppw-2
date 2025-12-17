@extends('base')

@section('title','Beranda')
@section('menuberanda', 'underline decoration-4 underline-offset-7')

@section('content')
<section class="p-4 bg-white rounded-lg">
    <h1 class="text-3xl font-bold text-[#C0392B] mb-6 text-center">Statistik</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <div class="flex justify-center h-[300px]">
        <canvas id="chartGender"></canvas>
    </div>

    <div class="flex justify-center h-[350px]">
        <canvas id="chartPekerjaan"></canvas>
    </div>

</div>
</section>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const genderLabels = @json($genderData->pluck('gender'));
    const genderTotals = @json($genderData->pluck('total'));

    const pekerjaanLabels = @json($pekerjaanData->pluck('nama_pekerjaan'));
    const pekerjaanTotals = @json($pekerjaanData->pluck('total'));

    new Chart(document.getElementById('chartGender'), {
        type: 'pie',
        data: {
            labels: @json($genderData->pluck('gender')),
            datasets: [{
                data: @json($genderData->pluck('total')),
                backgroundColor: ['#3b82f6', '#ec4899']
            }]
        },
        options: {
            maintainAspectRatio: false
        }
    });

    new Chart(document.getElementById('chartPekerjaan'), {
        type: 'bar',
        data: {
            labels: @json($pekerjaanData->pluck('nama')),
            datasets: [{
                label: 'Jumlah Pegawai',
                data: @json($pekerjaanData->pluck('total')),
                backgroundColor: '#C0392B'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>
@endpush
