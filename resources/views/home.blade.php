@extends('layouts.main')

@section('content')
    <section class="bg-white py-5 shadow-sm">
        <div class="container text-center py-5">
            <div>

                <h1 class="display-4 fw-bold ">
                    Solusi Digital Modern untuk Bisnis Anda
                </h1>
                <p class="lead mb-4 text-muted">
                    Bangun pengalaman terbaik dengan desain profesional dan teknologi terbaru.
                </p>

                <a href="#" class="btn btn-primary btn-lg px-5 py-2 shadow-sm">
                    Mulai Sekarang
                </a>
            </div>
        </div>
    </section>
    <section class="container my-5">
        <div class="row g-4">

            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100 text-center p-3">
                    <i class="fa-solid fa-bolt fa-3x text-primary mb-3"></i>
                    <h5 class="fw-bold">Cepat & Responsif</h5>
                    <p class="text-muted">Performa aplikasi optimal untuk pengalaman terbaik.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100 text-center p-3">
                    <i class="fa-solid fa-shield fa-3x text-success mb-3"></i>
                    <h5 class="fw-bold">Keamanan Tinggi</h5>
                    <p class="text-muted">Data Anda terlindungi dengan sistem keamanan modern.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100 text-center p-3">
                    <i class="fa-solid fa-layer-group fa-3x text-warning mb-3"></i>
                    <h5 class="fw-bold">Terintegrasi</h5>
                    <p class="text-muted">Semua fitur terhubung dan berjalan secara efisien.</p>
                </div>
            </div>

        </div>
    </section>

@endsection
