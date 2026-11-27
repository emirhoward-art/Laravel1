@extends('layouts.app')

@section('title', 'Contact — Ruang Bentuk')

@section('content')
<section id="contact" class="py-5">
    <div class="container">
        <div class="mb-2">
            <span class="section-badge">Kontak</span>
        </div>
        <div class="mb-4">
            <p class="eyebrow">03 / Mulai percakapan</p>
            <h2 class="fw-bold">Punya tantangan<br><em>untuk diwujudkan?</em></h2>
            <p class="text-muted">Ceritakan ide, kebutuhan komponen, atau konsep kemasan Anda. Mari bahas kemungkinan langkah berikutnya.</p>
        </div>

        <div class="p-4 bg-white border rounded-4">
            <!-- Notifikasi Berhasil Tersimpan -->
            @if (session('sukses'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('sukses') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Notifikasi Error Validasi -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form Terhubung ke Database MySQL via Route contact.store -->
            <form action="{{ route('contact.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="contactName">Nama</label>
                        <input class="form-control" id="contactName" name="name" type="text" placeholder="Nama Anda" value="{{ old('name') }}" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="contactEmail">Email</label>
                        <input class="form-control" id="contactEmail" name="email" type="email" placeholder="nama@perusahaan.com" value="{{ old('email') }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="contactMessage">Ceritakan kebutuhan Anda</label>
                        <textarea class="form-control" id="contactMessage" name="message" rows="5" placeholder="Material, fungsi, ukuran, volume, atau ide awal yang ingin dibahas..." required>{{ old('message') }}</textarea>
                    </div>
                    <div class="col-12">
                        <button class="btn btn-dark px-4" type="submit">Kirim pesan <span aria-hidden="true">↗</span></button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection