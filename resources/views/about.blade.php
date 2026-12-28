@extends('layouts.app')

@section('title', 'Tentang Kami — ' . \App\Models\CompanySetting::getVal('company_name', 'Nusantara Digital Solution'))

@section('content')

    <!-- Header Halaman -->
    <section class="hero-section" style="padding: 70px 0;">
        <div class="container text-center">
            <h1 class="fw-bold mb-2">Tentang Kami</h1>
            <p class="lead opacity-75 mb-0">Mengenal lebih dekat {{ \App\Models\CompanySetting::getVal('company_name', 'Nusantara Digital Solution') }}</p>
        </div>
    </section>

    <!-- Profil Perusahaan -->
    <section class="py-5">
        <div class="container py-3">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h6 class="text-primary fw-bold text-uppercase">Profil Perusahaan</h6>
                    <h2 class="fw-bold mb-3">Siapa Kami</h2>
                    <p class="text-muted">
                        {{ \App\Models\CompanySetting::getVal('about_us', 'Mitra solusi rekayasa perangkat lunak dan keamanan sistem informasi.') }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Visi & Misi -->
    <section class="py-5 bg-light">
        <div class="container py-3">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card h-100 p-4 rounded-4 service-card shadow-sm">
                        <div class="icon-box mb-3"><i class="bi bi-eye"></i></div>
                        <h4 class="fw-bold">Visi</h4>
                        <p class="text-muted mb-0">
                            Menjadi mitra teknologi terpercaya di Indonesia dalam rekayasa perangkat lunak dan keamanan siber.
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card h-100 p-4 rounded-4 service-card shadow-sm">
                        <div class="icon-box mb-3"><i class="bi bi-bullseye"></i></div>
                        <h4 class="fw-bold">Misi</h4>
                        <ul class="text-muted mb-0">
                            <li>Membangun aplikasi web yang aman, skalabel, dan mudah dirawat.</li>
                            <li>Menerapkan standar keamanan OWASP pada setiap proyek.</li>
                            <li>Memberikan layanan monitoring dan dukungan yang responsif.</li>
                            <li>Mengembangkan talenta engineer lokal yang kompeten.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tim Engineer -->
    <section class="py-5">
        <div class="container py-3">
            <div class="text-center mb-5">
                <h6 class="text-primary fw-bold text-uppercase">Tim Kami</h6>
                <h2 class="fw-bold">Daftar Tim Engineer</h2>
            </div>
            <div class="row g-4">
                @php
                    $team = [
                        ['nama' => 'Andi Pratama',  'jabatan' => 'Lead Full-Stack Engineer', 'icon' => 'bi-person-workspace'],
                        ['nama' => 'Siti Rahmawati', 'jabatan' => 'Backend Engineer',        'icon' => 'bi-server'],
                        ['nama' => 'Budi Santoso',   'jabatan' => 'Cybersecurity Analyst',   'icon' => 'bi-shield-lock'],
                        ['nama' => 'Dewi Lestari',   'jabatan' => 'UI/UX & Frontend Engineer','icon' => 'bi-palette'],
                    ];
                @endphp

                @foreach ($team as $member)
                    <div class="col-sm-6 col-lg-3">
                        <div class="card h-100 text-center p-4 rounded-4 service-card shadow-sm">
                            <div class="icon-box mb-3 mx-auto"><i class="bi {{ $member['icon'] }}"></i></div>
                            <h5 class="fw-bold mb-1">{{ $member['nama'] }}</h5>
                            <p class="text-muted small mb-0">{{ $member['jabatan'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

@endsection