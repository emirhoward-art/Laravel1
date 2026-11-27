@extends('layouts.app')

@section('title', 'About — Ruang Bentuk')

@section('content')
<section id="about" class="py-5">
    <div class="container">
        <div class="mb-2">
            <span class="section-badge">Tentang</span>
        </div>
        <p class="lead mb-5">Kami percaya produk yang baik lahir dari rasa ingin tahu, keputusan teknis yang matang, dan perhatian pada detail yang sering luput.</p>

        <div class="row align-items-center g-4 mb-5">
            <div class="col-12 col-md-6">
                <p class="eyebrow">02 / Cara kami berpikir</p>
                <h3 class="fw-bold">Rasa ingin tahu engineer. Ketelitian pembuat.</h3>
                <p class="text-muted">Ruang Bentuk dibangun oleh engineer muda yang percaya proses rekayasa bisa terasa dekat, transparan, dan kolaboratif. Kami memulai dengan memahami fungsi produk, batasan material, serta tujuan bisnis Anda.</p>
                <p class="text-muted mb-0">Dari sana, kami menyusun langkah pengembangan yang realistis—menguji asumsi lebih awal dan menjaga agar bentuk akhir tetap berpijak pada kebutuhan nyata.</p>
            </div>
            <div class="col-12 col-md-6">
                <div class="performance-panel p-4 border rounded-4">
                    <p class="eyebrow">Capaian / 2026</p>
                    <h3 class="h4 fw-bold">Proyek yang selesai.</h3>
                    <p class="text-muted small">Jumlah proyek yang berhasil diselesaikan pada setiap kuartal tahun 2026.</p>
                    <div style="height: 220px;">
            <canvas id="processChart"></canvas>
                </div>
                <!-- Ganti angka 35 menjadi {{ $totalProyek }} -->
                <p class="mt-3 mb-0 small">Total: <strong>{{ $totalProyek }}</strong> proyek selesai sepanjang tahun.</p>
                    </div>
            </div>
        </div>

        <div>
            <p class="eyebrow">Dari gagasan ke rancangan</p>
            <h3 class="fw-bold mb-4">Tahapan konseptual</h3>
            <div class="row g-3">
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="p-3 bg-white border rounded-3 h-100">
                        <span class="fw-bold text-muted">01</span>
                        <h5 class="mt-2 fw-bold">Pahami kebutuhan</h5>
                        <p class="small text-muted mb-0">Petakan fungsi produk, material, dan tujuan.</p>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="p-3 bg-white border rounded-3 h-100">
                        <span class="fw-bold text-muted">02</span>
                        <h5 class="mt-2 fw-bold">Rancang solusi</h5>
                        <p class="small text-muted mb-0">Susun konsep yang menjawab kebutuhan nyata.</p>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="p-3 bg-white border rounded-3 h-100">
                        <span class="fw-bold text-muted">03</span>
                        <h5 class="mt-2 fw-bold">Uji bentuk &amp; fungsi</h5>
                        <p class="small text-muted mb-0">Evaluasi konsep sebelum penyempurnaan.</p>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="p-3 bg-white border rounded-3 h-100">
                        <span class="fw-bold text-muted">04</span>
                        <h5 class="mt-2 fw-bold">Sempurnakan rancangan</h5>
                        <p class="small text-muted mb-0">Siapkan spesifikasi untuk langkah berikutnya.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const ctx = document.getElementById('processChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($labels),
            datasets: [{
                label: 'Proyek Selesai',
                data: @json($values),
                backgroundColor: '#ebd9d1',
                borderRadius: 10,
                barPercentage: 0.55
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, suggestedMax: 14, ticks: { stepSize: 2 } },
                x: { grid: { display: false } }
            }
        }
    });
});
</script>
@endpush