@extends('layouts.orbit')

@section('title', 'Home')
@section('sidebar-dashboard', 'active')

@section('content')

<!-- awal dashboard -->
<section id="hero" class="hero section">
    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row align-items-center gy-5">
            <div class="col-lg-6" data-aos="fade-right" data-aos-delay="200">
                <div class="hero-content">
                    <div class="hero-tag" data-aos="fade-up" data-aos-delay="250">
                    </div>

                    <h1 class="hero-headline" data-aos="fade-up" data-aos-delay="300">Welcome to VitaGuard 👋</h1>

                    <p class="hero-text" data-aos="fade-up" data-aos-delay="350">
                        Your health is our priority. Book appointments with trusted doctors, manage your consultations, and stay informed through health articles.
                    </p>
                </div>
            </div>

            <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
                <div class="stats-grid">
                    <div class="stat-card stat-card-primary" data-aos="zoom-in" data-aos-delay="350">
                        <div class="stat-icon-wrap">
                            <i class="bi bi-rocket-takeoff"></i>
                        </div>
                        <div class="stat-info">
                            <span class="stat-value">17+ </span>
                            <span class="stat-title">Available Services</span>
                        </div>
                    </div>

                    <div class="stat-card" data-aos="zoom-in" data-aos-delay="400">
                        <div class="stat-icon-wrap">
                            <i class="bi bi-heart"></i>
                        </div>
                        <div class="stat-info">
                            <span class="stat-value">35+</span>
                            <span class="stat-title">Categories Available</span>
                        </div>
                    </div>

                    <div class="stat-card" data-aos="zoom-in" data-aos-delay="450">
                        <div class="stat-icon-wrap">
                            <i class="bi bi-lightbulb"></i>
                        </div>
                        <div class="stat-info">
                            <span class="stat-value">5+</span>
                            <span class="stat-title"> Experienced Doctors</span>
                        </div>
                    </div>

                    <div class="stat-card stat-card-accent" data-aos="zoom-in" data-aos-delay="500">
                        <div class="stat-icon-wrap">
                            <i class="bi bi-briefcase"></i>
                        </div>
                        <div class="stat-info">
                            <span class="stat-value">10+</span>
                            <span class="stat-title">Users Trust VitaGuard</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- akhir dashboard  -->

<!-- start Health article  -->
<section id="portfolio" class="portfolio section">
    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
        <h2>Latest Health Articles</h2>
        <p>Read Our Latest Uploaded Health Articles</p>
    </div>

    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="isotope-layout"
            data-default-filter="*"
            data-layout="fitRows"
            data-sort="original-order">
            <div class="row g-4 isotope-container"
                data-aos="fade-up"
                data-aos-delay="200">
                @forelse($latestArticles as $article)
                <div class="col-lg-4 col-md-6 portfolio-item isotope-item">
                    <div class="project-card">
                        <div class="image-wrapper">
                            @if($article->image_url)
                            <img src="{{ asset('storage/' . $article->image_url) }}"
                                class="img-fluid"
                                alt="{{ $article->title }}"
                                loading="lazy">
                            @else
                            <img src="{{ asset('orbit/img/portfolio/portfolio-1.webp') }}"
                                class="img-fluid"
                                alt="Article"
                                loading="lazy">
                            @endif
                            <div class="hover-overlay">
                                <div class="overlay-actions">
                                    @if($article->image_url)
                                    {{-- PERBAIKAN: Tag <img> preview glightbox disesuaikan ke tag <a> agar sintaks valid --}}
                                    <a href="{{ asset('storage/' . $article->image_url) }}"
                                        class="glightbox action-btn"
                                        data-gallery="articles">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @endif

                                    {{-- PERBAIKAN: Route diarahkan ke member.article.show --}}
                                    <a href="{{ route('home.article.show', $article->id) }}"
                                        class="action-btn">
                                        <i class="bi bi-link-45deg"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="project-info">
                            <h3>
                                {{-- PERBAIKAN: Judul artikel juga bisa diklik mengarah ke member.article.show --}}
                                <a href="{{ route('home.article.show', $article->id) }}" class="text-decoration-none text-dark">
                                    {{ $article->title }}
                                </a>
                            </h3>
                            <p>
                                {{ \Illuminate\Support\Str::limit(strip_tags($article->content),80) }}
                            </p>
                            <div class="project-meta">
                                <div class="tech-tags">
                                    <span>
                                        {{ $article->author->name ?? 'VitaGuard' }}
                                    </span>
                                    <span>
                                        {{ ceil(str_word_count(strip_tags($article->content))/200) }} min read
                                    </span>
                                </div>
                                <span class="year">
                                    {{ $article->created_at->format('d M Y') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="alert alert-info">
                        No articles available.
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</section>
<!-- end health article -->

<!-- start menu card -->
<section id="services" class="services section">
    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
        <h2>Features</h2>
        <p>Explore VitaGuard's powerful features</p>
    </div><!-- End Section Title -->

    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row g-4">

            <div class="col-lg-6 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="service-card">
                    <div class="icon-wrapper">
                        <i class="bi bi-journal-medical"></i>
                    </div>
                    <h3>Articles</h3>
                    <p>Read our latest health articles and expert insights.</p>
                    <a href="{{ route('home.article') }}" class="service-link">
                        <span>Discover More</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-6 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="service-card">
                    <div class="icon-wrapper">
                        <i class="bi bi-person-vcard"></i>
                    </div>
                    <h3>Doctors</h3>
                    <p>See our expert doctors and their profiles.</p>
                    <a href="{{ route('doctor.public') }}" class="service-link">
                        <span>Discover More</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-6 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="service-card">
                    <div class="icon-wrapper">
                        <i class="bi bi-calendar2-check"></i>
                    </div>
                    <h3>Appointments</h3>
                    <p>See your upcoming and historical appointments and manage them easily.</p>
                    <a href="{{ route('doctor.public') }}" class="service-link">
                        <span>Discover More</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-6 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="service-card">
                    <div class="icon-wrapper">
                        <i class="bi bi-person-circle"></i>
                    </div>
                    <h3>Register</h3>
                    <p>Create your VitaGuard account to book appointments and access healthcare services.</p>
                    <a href="{{ route('register') }}" class="service-link">
                        <span>Register Now</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{--
    <!-- Stats Row -->
    <div class="stats-row" data-aos="fade-up" data-aos-delay="400">
        <div class="row g-4 justify-content-center">
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <span class="stat-number">250+</span>
                    <span class="stat-label">Projects Delivered</span>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <span class="stat-number">98%</span>
                    <span class="stat-label">Client Satisfaction</span>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <span class="stat-number">15+</span>
                    <span class="stat-label">Years Experience</span>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <span class="stat-number">40+</span>
                    <span class="stat-label">Team Experts</span>
                </div>
            </div>
        </div>
    </div>--}}

    </div>

</section>
<!-- end menu card -->

<!-- end active appointment -->

@endsection