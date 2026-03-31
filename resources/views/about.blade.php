@extends('layouts')

@section('title', 'About Uganda')

@section('content')

<div class="position-relative overflow-hidden text-center bg-dark text-white" style="height: 450px;">
    <img src="https://images.unsplash.com/photo-1502675135487-e971002a6adb?q=80&w=2000&auto=format&fit=crop" 
         class="position-absolute top-0 start-0 w-100 h-100" 
         style="object-fit: cover; opacity: 0.6;" alt="Uganda Landscape">
    <div class="position-absolute top-50 start-50 translate-middle w-100">
        <h1 class="display-3 fw-bold">Nature's Hidden Gem</h1>
        <p class="lead fw-normal">Discover the Pearl of Africa</p>
    </div>
</div>

<div class="container my-5">
    <div class="row align-items-center py-5">
        <div class="col-md-7">
            <h2 class="text-success fw-bold mb-4">The Pearl of Africa</h2>
            <p class="fs-5 text-muted">Uganda is home to <strong>10 National Parks</strong>, <strong>13 Wildlife reserves</strong>, and over <strong>1,000 bird species</strong>. Our project highlights the majestic beauty of the Rwenzori Mountains and the vast, untamed Savannahs that define our heritage.</p>
            
            <div class="row mt-4">
                <div class="col-6 col-md-4 mb-3">
                    <h3 class="fw-bold text-success mb-0">10</h3>
                    <small class="text-uppercase text-muted">National Parks</small>
                </div>
                <div class="col-6 col-md-4 mb-3">
                    <h3 class="fw-bold text-success mb-0">1000+</h3>
                    <small class="text-uppercase text-muted">Bird Species</small>
                </div>
                <div class="col-6 col-md-4 mb-3">
                    <h3 class="fw-bold text-success mb-0">56</h3>
                    <small class="text-uppercase text-muted">Tribes</small>
                </div>
            </div>
        </div>
        
        <div class="col-md-5">
            <div class="p-5 bg-success text-white rounded-4 shadow-lg">
                <h4 class="fw-bold border-bottom pb-2 mb-3">Our Vision</h4>
                <p class="mb-0 opacity-90">"To promote sustainable tourism that empowers local Ugandan communities, protects our natural ecosystems, and creates unforgettable memories for every traveler."</p>
            </div>
        </div>
    </div>

    <hr class="my-5">

    <div class="row g-3">
        <div class="col-md-4">
            <img src="https://images.unsplash.com/photo-1516426122078-c23e76319801?q=80&w=600&auto=format&fit=crop" class="img-fluid rounded-3 shadow-sm" alt="Wildlife">
        </div>
        <div class="col-md-4">
            <img src="https://images.unsplash.com/photo-1547471080-7cc2caa01a7e?q=80&w=600&auto=format&fit=crop" class="img-fluid rounded-3 shadow-sm" alt="Savannah">
        </div>
        <div class="col-md-4">
            <img src="https://images.unsplash.com/photo-1530866495547-084969ef2433?q=80&w=600&auto=format&fit=crop" class="img-fluid rounded-3 shadow-sm" alt="Nile">
        </div>
    </div>
</div>

<style>
    /* Styling for the Stats section */
    h3 { font-family: 'Arial Black', sans-serif; }
    
    /* Smooth entrance animation */
    .container {
        animation: fadeIn 1s ease-in;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

@endsection