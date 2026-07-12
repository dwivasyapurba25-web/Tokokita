@extends('layouts.app')

@section('title', 'Tentang Aplikasi')

@section('content')

<div class="container py-5">

```
<!-- Hero Section -->
<div class="p-5 mb-5 text-white rounded-4 shadow-lg"
     style="background: linear-gradient(135deg, #0d6efd, #6610f2);">

    <div class="text-center">
        <h1 class="display-4 fw-bold">Tentang Saya</h1>
        <p class="lead mb-0">
            Selamat datang di halaman profil pembuat aplikasi.
        </p>
    </div>

</div>

<!-- Profil -->
<div class="row justify-content-center">
    <div class="col-lg-8">

        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">

            <!-- Header Card -->
            <div class="bg-primary py-5"></div>

            <div class="card-body text-center">

                
                <h2 class="fw-bold mt-3">
                Dwi Vasya A Purba
                </h2>

                <p class="text-muted fs-5">
                    Mahasiswa Teknik Informatika
                </p>

                <hr>

                <p class="px-md-5">
                    Halo! Saya adalah mahasiswa Teknik Informatika di
                    Universitas Methodist Indonesia. Saya memiliki minat
                    dalam bidang pengembangan web, basis data, dan data
                    science. Aplikasi ini dibuat sebagai bagian dari
                    proses pembelajaran Laravel Framework untuk meningkatkan
                    kemampuan dalam membangun aplikasi berbasis web yang
                    modern dan interaktif.
                </p>

                <!-- Informasi Singkat -->
                <div class="row mt-4">

                    <div class="col-md-4 mb-3">
                        <div class="card bg-light border-0 h-100 shadow-sm">
                            <div class="card-body">
                                <h5>🎓 Pendidikan</h5>
                                <p class="mb-0">
                                    Teknik Informatika
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <div class="card bg-light border-0 h-100 shadow-sm">
                            <div class="card-body">
                                <h5>💻 Minat</h5>
                                <p class="mb-0">
                                    Web Development
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <div class="card bg-light border-0 h-100 shadow-sm">
                            <div class="card-body">
                                <h5>📊 Cita-cita</h5>
                                <p class="mb-0">
                                    Data Analist
                                </p>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

            <!-- Footer -->
            <div class="card-footer text-center bg-light">
                <small class="text-muted">
                    Universitas Methodist Indonesia
                </small>
            </div>

        </div>

    </div>
</div>
```

</div>

@endsection