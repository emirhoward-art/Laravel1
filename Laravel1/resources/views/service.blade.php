@extends('layouts.app')

@section('title', 'Service — Ruang Bentuk')

@section('content')
<section id="services" class="py-5">
    <div class="container">
        <div class="mb-2"><span class="section-badge">Kapabilitas</span></div>
        <div class="mb-5">
            <p class="eyebrow">01 / Yang kami kerjakan</p>
            <h2 class="fw-bold">Solusi yang berangkat<br>dari <em>material.</em></h2>
        </div>
        <div class="row g-4">
            @foreach ($services as $item)
            <div class="col-12 col-md-4">
                <div class="service-item h-100 p-4 border rounded-4">
                    <span class="service-number">{{ $item->badge }}</span>
                    <h3 class="h4 fw-bold">{{ $item->judul }}</h3>
                    <p class="text-muted mb-0">{{ $item->deskripsi }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection