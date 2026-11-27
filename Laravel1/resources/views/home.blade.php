@extends('layouts.app')

@section('title', 'Home — Ruang Bentuk')

@section('content')
<section id="hero" class="py-5">
    <div class="container py-4">
        <div class="row align-items-center g-4">
            <div class="col-12 col-lg-7">
                <span class="section-badge mb-3">Engineering &amp; Manufaktur</span>
                <h1 class="display-4 fw-bold mb-3">Merancang bentuk yang <em>presisi</em> dan bermakna.</h1>
                <p class="lead text-muted mb-4">Studio rekayasa komponen logam, prototipe fungsional, dan kemasan produk khusus yang berangkat dari karakter material.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('service') }}" class="btn btn-dark px-4 py-2">Lihat Layanan</a>
                    <a href="{{ route('contact') }}" class="btn btn-outline-dark px-4 py-2">Mulai Diskusi ↗</a>
                </div>
            </div>
            <div class="col-12 col-lg-5">
                <div class="p-4 rounded-4 border bg-white shadow-sm">
                    <p class="eyebrow">Sorotan Studio</p>
                    <h4 class="fw-bold">35 Proyek Selesai di 2026</h4>
                    <p class="mb-0 text-muted">Mulai dari fabrikasi komponen presisi hingga kotak kemasan premium untuk kebutuhan industri dan merek khusus.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection