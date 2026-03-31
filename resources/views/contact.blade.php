@extends('layouts')

@section('title', 'Contact Us | Explore Uganda')

@section('content')

<div class="contact-header py-5 mb-5 text-white" style="background: linear-gradient(45deg, #198754, #14532d); position: relative;">
    <div class="container py-4">
        <div class="row">
            <div class="col-lg-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-2">
                        <li class="breadcrumb-item"><a href="/" class="text-white opacity-75 text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active text-white fw-bold" aria-current="page">Contact</li>
                    </ol>
                </nav>
                <h1 class="display-4 fw-bold">Let's Plan Your Journey</h1>
                <p class="lead opacity-75">Our travel consultants are ready to help you navigate the Pearl of Africa.</p>
            </div>
        </div>
    </div>
</div>

<div class="container mb-5">
    <div class="row g-5">
        
        <div class="col-lg-5">
            <div class="pe-lg-5">
                <h2 class="fw-bold mb-4 text-dark">Get in Touch</h2>
                <p class="text-muted mb-5 fs-5">Whether you're looking for a luxury safari or a budget-friendly trek, we provide tailored advice for every traveler.</p>

                <div class="contact-info-item d-flex align-items-center mb-4 p-3 rounded-3 bg-white shadow-sm border-start border-success border-4">
                    <div class="icon-box bg-success-light text-success me-3 p-3 rounded-circle">
                        <i class="bi bi-geo-alt-fill fs-4"></i>
                    </div>
                    <div>
                        <span class="text-uppercase text-muted small fw-bold d-block">Visit Our Hub</span>
                        <span class="fw-bold">Plot 12, Kololo Hill Drive, Kampala</span>
                    </div>
                </div>

                <div class="contact-info-item d-flex align-items-center mb-4 p-3 rounded-3 bg-white shadow-sm border-start border-success border-4">
                    <div class="icon-box bg-success-light text-success me-3 p-3 rounded-circle">
                        <i class="bi bi-telephone-outbound-fill fs-4"></i>
                    </div>
                    <div>
                        <span class="text-uppercase text-muted small fw-bold d-block">Speak to an Agent</span>
                        <span class="fw-bold">+256 780 123 456</span>
                    </div>
                </div>

                <div class="contact-info-item d-flex align-items-center mb-5 p-3 rounded-3 bg-white shadow-sm border-start border-success border-4">
                    <div class="icon-box bg-success-light text-success me-3 p-3 rounded-circle">
                        <i class="bi bi-chat-dots-fill fs-4"></i>
                    </div>
                    <div>
                        <span class="text-uppercase text-muted small fw-bold d-block">Email Support</span>
                        <span class="fw-bold">safari@exploreuganda.ug</span>
                    </div>
                </div>

                <div class="mt-5">
                    <h6 class="text-uppercase fw-bold text-muted small mb-3">Follow our adventures</h6>
                    <div class="d-flex gap-3">
                        <a href="#" class="btn btn-outline-success rounded-circle"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="btn btn-outline-success rounded-circle"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="btn btn-outline-success rounded-circle"><i class="bi bi-twitter-x"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-body p-5">
                    <h3 class="fw-bold mb-4">Inquiry Form</h3>
                    <form action="#" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">FIRST NAME</label>
                                <input type="text" class="form-control py-3 border-light-subtle bg-light" placeholder="e.g. Moses">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">LAST NAME</label>
                                <input type="text" class="form-control py-3 border-light-subtle bg-light" placeholder="e.g. Okello">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">EMAIL ADDRESS</label>
                                <input type="email" class="form-control py-3 border-light-subtle bg-light" placeholder="name@company.com">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">TRAVEL INTEREST</label>
                                <select class="form-select py-3 border-light-subtle bg-light">
                                    <option selected>Select a destination...</option>
                                    <option>Gorilla Trekking (Bwindi)</option>
                                    <option>Water Adventures (Jinja)</option>
                                    <option>Savannah Safari (Queen Elizabeth)</option>
                                    <option>Mountain Hiking (Rwenzori)</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">YOUR MESSAGE</label>
                                <textarea class="form-control py-3 border-light-subtle bg-light" rows="4" placeholder="Tell us about your group size and preferred dates..."></textarea>
                            </div>
                            <div class="col-12 pt-3">
                                <button type="submit" class="btn btn-success btn-lg w-100 fw-bold py-3">Submit Reservation Request</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid px-0 mt-5 shadow-sm">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15959.02236894082!2d32.5768972!3d0.3136111!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x177dbb908781534f%3A0xc3f17d740c0f991d!2sKampala!5e0!3m2!1sen!2sug!4v1711470000000" width="100%" height="450" style="border:0; filter: grayscale(20%) contrast(1.1);" allowfullscreen="" loading="lazy"></iframe>
</div>

<style>
    /* Professional UI Enhancements */
    @import url("https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css");

    .bg-success-light { background-color: #e9f5ee; }
    
    .contact-info-item {
        transition: transform 0.3s ease;
    }
    
    .contact-info-item:hover {
        transform: translateX(10px);
    }

    .form-control:focus, .form-select:focus {
        background-color: #fff !important;
        border-color: #198754 !important;
        box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.1) !important;
    }

    .rounded-4 { border-radius: 1rem !important; }
    
    .contact-header::after {
        content: "";
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 50px;
        background: linear-gradient(to top, #fff, transparent);
    }
</style>

@endsection