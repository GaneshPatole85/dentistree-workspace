@extends('layouts.app')

@section('title', 'Services - Dentistree Dental & Implant Studio – Ghatkopar, Mumbai')

@section('content')

<link rel="stylesheet" href="{{ asset('css/services.css') }}">



<!-- ── ALL SERVICES GRID ───────────────────────── -->
<section class="all-services-section">
  <div class="container">
    <div class="center">
      <div class="sec-label">Complete Care</div>
      <h2 class="sec-title">All Dental Treatments</h2>
      <p class="sec-sub">Comprehensive dental solutions under one roof</p>
      <div class="divider"></div>
    </div>
    
    <div class="all-services-grid">
      <div class="service-card">
        <div class="service-icon-wrapper">
          <div class="service-icon-circle blue"><i class="fas fa-procedures"></i></div>
        </div>
        <h4>Single Sitting Root Canal</h4>
        <p>Painless root canal treatment completed in a single visit using advanced technology.</p>
      </div>

      <div class="service-card">
        <div class="service-icon-wrapper">
          <div class="service-icon-circle teal"><i class="fas fa-teeth-open"></i></div>
        </div>
        <h4>Scaling & Polishing</h4>
        <p>Professional deep cleaning to remove plaque, tartar and stains for healthy gums.</p>
      </div>

      <div class="service-card">
        <div class="service-icon-wrapper">
          <div class="service-icon-circle purple"><i class="fas fa-teeth"></i></div>
        </div>
        <h4>Surgical Extraction</h4>
        <p>Painless wisdom tooth removal and complex extractions by expert surgeons.</p>
      </div>

      <div class="service-card">
        <div class="service-icon-wrapper">
          <div class="service-icon-circle blue"><i class="fas fa-crown"></i></div>
        </div>
        <h4>Crown & Bridge</h4>
        <p>Dental prosthesis for missing teeth using premium ceramic and metal-free materials.</p>
      </div>

      <div class="service-card">
        <div class="service-icon-wrapper">
          <div class="service-icon-circle teal"><i class="fas fa-smile"></i></div>
        </div>
        <h4>Dental Bleaching</h4>
        <p>Professional teeth whitening for a brighter, more confident smile.</p>
      </div>

      <div class="service-card">
        <div class="service-icon-wrapper">
          <div class="service-icon-circle purple"><i class="fas fa-align-left"></i></div>
        </div>
        <h4>Orthodontic Treatment</h4>
        <p>Braces and clear aligners for straight teeth and perfect bite alignment.</p>
      </div>

      <div class="service-card">
        <div class="service-icon-wrapper">
          <div class="service-icon-circle blue"><i class="fas fa-x-ray"></i></div>
        </div>
        <h4>Digital X-Ray</h4>
        <p>Low-radiation digital imaging for precise diagnosis and treatment planning.</p>
      </div>

      <div class="service-card">
        <div class="service-icon-wrapper">
          <div class="service-icon-circle teal"><i class="fas fa-child"></i></div>
        </div>
        <h4>Pediatric Dentistry</h4>
        <p>Gentle dental care for children with focus on prevention and early intervention.</p>
      </div>

    </div>
  </div>
</section>

<!-- ── TECHNOLOGY SECTION ─────────────────────── -->
<section class="technology-section">
  <div class="container">
    <div class="center">
      <div class="sec-label">Advanced Technology</div>
      <h2 class="sec-title">Modern Dental Equipment</h2>
      <p class="sec-sub">Latest technology for precise, comfortable, and efficient treatments</p>
      <div class="divider"></div>
    </div>
    
    <div class="technology-grid">
      <div class="tech-item">
        <div class="tech-icon"><i class="fas fa-satellite-dish"></i></div>
        <h4>Digital Oral Scanner</h4>
        <p>3D scanning technology eliminating uncomfortable impressions</p>
      </div>
      
      <div class="tech-item">
        <div class="tech-icon"><i class="fas fa-radiation"></i></div>
        <h4>Digital X-Ray</h4>
        <p>Low radiation imaging with instant results</p>
      </div>
      
            
     
    </div>
  </div>
</section>
@endsection
