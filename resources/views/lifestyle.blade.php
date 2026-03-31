@extends('layouts')

@section('title', 'Ugandan Lifestyle & Traditions')

@section('content')

<div class="py-5 mb-5 text-center text-white" 
     style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1516738901171-8eb4fc13bd20?q=80&w=2000'); 
            background-size: cover; background-position: center; border-radius: 0 0 40px 40px;">
    <div class="container py-5">
        <h1 class="display-3 fw-bold">The Soul of the Pearl</h1>
        <p class="lead fs-4">A journey through starlit campfires, ancient traditions, and vibrant culture.</p>
    </div>
</div>

<div class="container mt-4 mb-5">
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0 overflow-hidden rounded-4">
                <img src="https://images.unsplash.com/photo-1523805009345-7448845a9e53?q=80&w=800" class="card-img-top" alt="Campfire" style="height: 250px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title fw-bold text-success">Campfire Safaris</h5>
                    <p class="card-text text-muted small">Experience the "Bush TV"—sharing stories around a crackling fire under the vast African sky.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0 overflow-hidden rounded-4">
                <img src="https://images.unsplash.com/photo-1489749798305-4fea3ae63d43?q=80&w=800" class="card-img-top" alt="Tradition" style="height: 250px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title fw-bold text-success">Ancestral Traditions</h5>
                    <p class="card-text text-muted small">From the bark-cloth of the Baganda to the nomadic heritage of the Karamojong tribes.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0 overflow-hidden rounded-4">
                <img src="https://images.unsplash.com/photo-1533174072545-7a4b6ad7a6c3?q=80&w=800" class="card-img-top" alt="Dance" style="height: 250px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title fw-bold text-success">Rhythmic Culture</h5>
                    <p class="card-text text-muted small">Feel the heartbeat of the land through the high-energy Baksimba and Dingi Dingi dances.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0 overflow-hidden rounded-4">
                <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?q=80&w=800" class="card-img-top" alt="Food" style="height: 250px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title fw-bold text-success">Taste of Home</h5>
                    <p class="card-text text-muted small">Savor the richness of Luwombo, steaming Matooke, and the legendary Ugandan Rolex street food.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0 overflow-hidden rounded-4">
                <img src="https://images.unsplash.com/photo-1469474968028-56623f02e42e?q=80&w=800" class="card-img-top" alt="Palace" style="height: 250px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title fw-bold text-success">Royal Heritage</h5>
                    <p class="card-text text-muted small">Visit the ancient kingdoms and palaces that shaped the political soul of pre-colonial Uganda.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0 overflow-hidden rounded-4">
                <img src="https://images.unsplash.com/photo-1547471080-7cc2caa01a7e?q=80&w=800" class="card-img-top" alt="Wilderness" style="height: 250px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title fw-bold text-success">Wilderness Fun</h5>
                    <p class="card-text text-muted small">Unplug and recharge with bush picnics and sunrise games in our wild savannahs.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card { transition: all 0.4s ease; border: 1px solid #eee; }
    .card:hover { 
        transform: translateY(-10px); 
        box-shadow: 0 15px 35px rgba(0,0,0,0.1) !important;
        border-color: #198754;
    }
    .card-img-top { transition: transform 0.6s ease; }
    .card:hover .card-img-top { transform: scale(1.1); }
</style>

@endsection