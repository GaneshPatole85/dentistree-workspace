@extends('layouts.app')

@section('title', 'Gallery - Dentistree Dental & Implant Studio')

@section('content')

<link rel="stylesheet" href="{{ asset('css/gallery.css') }}">

<!-- Success/Error Messages -->
@if(session('success'))
  <div class="alert alert-success">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
  </div>
@endif

@if(session('error'))
  <div class="alert alert-danger">
    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
  </div>
@endif



<!-- ── GALLERY SECTION ───────────────────────────── -->
<section class="gallery-section">
  <div class="container">
    
    <!-- Gallery Categories -->
    <div class="gallery-categories">
      <div class="category-title">Our Professional Gallery</div>
      <div class="category-subtitle">Showcasing our advanced dental facilities and expert care</div>
    </div>

    <div class="gallery-grid">
      
      <!-- Gallery Item 1 - Doctors of Clinic -->
      <div class="gallery-item">
        <div class="gallery-card">
          <div class="gallery-image-container">
            <img src="{{ asset('images/img6.JPG') }}" alt="Expert Doctors">
          </div>
        </div>
      </div>

      <!-- Gallery Item 2 - Team Photo -->
      <div class="gallery-item">
        <div class="gallery-card">
          <div class="gallery-image-container">
            <img src="{{ asset('images/img7.png') }}" alt="Professional Team">
          </div>
        </div>
      </div>

      <!-- Gallery Item 3 - Dental Equipment -->
      <div class="gallery-item">
        <div class="gallery-card">
          <div class="gallery-image-container">
            <img src="{{ asset('images/img8.png') }}" alt="Advanced Dental Equipment">
          </div>
        </div>
      </div>

      <!-- Gallery Item 4 - Treatment Room -->
      <div class="gallery-item">
        <div class="gallery-card">
          <div class="gallery-image-container">
            <img src="{{ asset('images/img11.JPG') }}" alt="Professional Treatment Room">
          </div>
        </div>
      </div>

      <!-- Gallery Item 5 - Dental Lab -->
      <div class="gallery-item">
        <div class="gallery-card">
          <div class="gallery-image-container">
            <img src="{{ asset('images/img10.png') }}" alt="Dental Laboratory">
          </div>
        </div>
      </div>

    </div>

    <!-- Gallery Stats -->
    <div class="gallery-stats">
      <div class="stat-item">
        <div class="stat-number">20+</div>
        <div class="stat-label">Years Experience</div>
      </div>
      <div class="stat-item">
        <div class="stat-number happy-patients-counter" data-target="{{ $happyPatientsCount }}" data-suffix="+">{{ number_format($happyPatientsCount) }}+</div>
        <div class="stat-label">Happy Patients</div>
      </div>
      <div class="stat-item">
        <div class="stat-number">100%</div>
        <div class="stat-label">Satisfaction Rate</div>
      </div>
      <div class="stat-item">
        <div class="stat-number">24/7</div>
        <div class="stat-label">Emergency Support</div>
      </div>
    </div>

  </div>
</section>

@endsection
