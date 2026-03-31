@extends('layouts')

@section('title', 'Welcome to the Pearl')

@section('content')

<div class="hero-section position-relative overflow-hidden text-center text-white">
    <div class="hero-bg position-absolute top-0 start-0 w-100 h-100" 
         style="background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://images.unsplash.com/photo-1510797215324-95aa89f43c33?q=80&w=2000&auto=format&fit=crop'); 
                background-size: cover; background-position: center;">
    </div>

    <div class="container position-relative py-5" style="z-index: 2; padding-top: 150px !important; padding-bottom: 150px !important;">
        <h1 class="display-2 fw-bold mb-3 tracking-tight">Discover the <span class="text-warning">Pearl of Africa</span></h1>
        <p class="lead fs-3 mb-5 mx-auto col-lg-8 opacity-90 fw-semibold">
            Journey through mist-covered mountains, vast savannahs, and the thundering spirit of the River Nile.
        </p>
        <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
            <a href="{{ route('lifestyle') }}" class="btn btn-warning btn-lg px-5 py-3 fw-bold shadow-lg border-0 transition-up">Explore Experiences</a>
            <a href="{{ route('about') }}" class="btn btn-outline-light btn-lg px-5 py-3 fw-bold transition-up">Learn More</a>
        </div>
    </div>
    
    <div class="position-absolute bottom-0 start-0 w-100" style="margin-bottom: -1px;">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
            <path fill="#ffffff" fill-opacity="1" d="M0,224L48,213.3C96,203,192,181,288,186.7C384,192,480,224,576,218.7C672,213,768,171,864,149.3C960,128,1056,128,1152,149.3C1248,171,1344,213,1392,234.7L1440,256L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
        </svg>
    </div>
</div>

<div class="container py-5 mt-4">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-success display-6">Where will you go first?</h2>
        <div class="bg-warning mx-auto mt-2" style="height: 4px; width: 80px; border-radius: 2px;"></div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="destination-card rounded-4 overflow-hidden position-relative shadow-lg">
                <img src="https://images.unsplash.com/photo-1516426122078-c23e76319801?q=80&w=800" class="w-100 h-100" style="object-fit: cover; min-height: 400px;" alt="Bwindi">
                <div class="card-overlay position-absolute bottom-0 start-0 w-100 p-4 text-white">
                    <span class="badge bg-warning text-dark mb-2">Wild Life</span>
                    <h4 class="fw-bold">Bwindi Forest</h4>
                    <p class="small mb-0 opacity-90">Unforgettable Mountain Gorilla Encounters</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="destination-card rounded-4 overflow-hidden position-relative shadow-lg">
                <img src="https://images.unsplash.com/photo-1547471080-7cc2caa01a7e?q=80&w=800" class="w-100 h-100" style="object-fit: cover; min-height: 400px;" alt="Murchison">
                <div class="card-overlay position-absolute bottom-0 start-0 w-100 p-4 text-white">
                    <span class="badge bg-primary mb-2">Nature</span>
                    <h4 class="fw-bold">Murchison Falls</h4>
                    <p class="small mb-0 opacity-90">The World's Most Powerful Waterfall</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="destination-card rounded-4 overflow-hidden position-relative shadow-lg">
                <img src="https://images.unsplash.com/photo-1530866495547-084969ef2433?q=80&w=800" class="w-100 h-100" style="object-fit: cover; min-height: 400px;" alt="Jinja">
                <div class="card-overlay position-absolute bottom-0 start-0 w-100 p-4 text-white">
                    <span class="badge bg-danger mb-2">Action</span>
                    <h4 class="fw-bold">Jinja Adventure</h4>
                    <p class="small mb-0 opacity-90">White Water Rafting at the Nile's Source</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .hero-section {
        min-height: 85vh;
        display: flex;
        align-items: center;
    }
    .card-overlay {
        background: linear-gradient(transparent, rgba(0,0,0,0.9));
        transition: all 0.3s ease;
    }
    .destination-card {
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        cursor: pointer;
        border: none;
    }
    .destination-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.2) !important;
    }
    .destination-card img {
        transition: transform 0.6s ease;
    }
    .destination-card:hover img {
        transform: scale(1.1);
    }
    .transition-up {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .transition-up:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }
    .tracking-tight { letter-spacing: -2px; }
</style>

@endsection