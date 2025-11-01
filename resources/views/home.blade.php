@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container text-center">
            <h1 class="display-4 fw-bold">SMP Izzatul Islam</h1>
            <p class="lead">Mendidik Generasi Muslim yang Cerdas, Berakhlak Mulia, dan Berwawasan Global</p>
            <a href="#about" class="btn btn-light btn-lg mt-3">Pelajari Lebih Lanjut</a>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h2>Tentang Kami</h2>
                    <p>SMP Izzatul Islam adalah lembaga pendidikan islam terpadu yang berkomitmen untuk memberikan pendidikan terbaik dengan mengintegrasikan ilmu pengetahuan umum dan agama.</p>
                </div>
                <div class="col-md-6">
                    <h2>Visi</h2>
                    <p>Menjadi sekolah unggulan yang menghasilkan generasi muslim yang beriman, berilmu, dan berakhlak mulia.</p>
                </div>
            </div>
        </div>
    </section>
@endsection