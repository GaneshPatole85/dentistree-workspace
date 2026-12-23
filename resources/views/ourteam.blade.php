@extends('layouts.app')

@section('title', 'Our Team - Dentistree Dental & Implant Studio – Ghatkopar, Mumbai')

@section('content')

<link rel="stylesheet" href="{{ asset('css/ourteam.css') }}">

<!-- ── TEAM HERO ───────────────────────────── -->
<section class="team-hero">
  <div class="container">
    <div class="center">
      <div class="sec-label">Meet Our Team</div>
      <h2 class="sec-title">Expert Dental Professionals</h2>
      <p class="sec-sub">Government Dental College Mumbai alumni with decades of experience serving Ghatkopar community</p>
      <div class="divider"></div>
    </div>
  </div>
</section>

<!-- ── MAIN DOCTORS ─────────────────────────── -->
<section class="main-doctors-section">
  <div class="container">
    <div class="center">
      <div class="sec-label">Lead Dentists</div>
      <h2 class="sec-title">Our Principal Doctors</h2>
      <p class="sec-sub">Highly qualified dental specialists with proven expertise</p>
      <div class="divider"></div>
    </div>
    
    <div class="main-doctors-grid">
      <div class="main-doctor-card">
        <div class="doctor-image-section">
          <div class="doctor-avatar-large">
            <img src="{{ asset('images/Dr. Omprakash Gajre.jpeg') }}" alt="Dr. Omprakash Gajre">
          </div>
          <div class="doctor-badge">Principal Dentist</div>
        </div>
        <div class="doctor-details">
          <h3>Dr. Omprakash Gajre</h3>
          <div class="doctor-credentials">
            <span class="degree">BDS (GDC, Mumbai)</span>
            <span class="experience">21+ Years Experience</span>
          </div>
          <p class="doctor-bio">
            Government Dental College Mumbai alumnus with expertise in dental implants, root canal treatments, and oral surgery.
          </p>
          
          <div class="doctor-highlights">
            <div class="highlight-item">
              <i class="fas fa-check-circle"></i>
              <span>99% Success Rate</span>
            </div>
            <div class="highlight-item">
              <i class="fas fa-hospital"></i>
              <span>Panel Surgeon</span>
            </div>
            <div class="highlight-item">
              <i class="fas fa-award"></i>
              <span>Expert Implantologist</span>
            </div>
          </div>
        </div>
      </div>
      
      <div class="main-doctor-card">
        <div class="doctor-image-section">
          <div class="doctor-avatar-large">
            <img src="{{ asset('images/Gayatri O. Gajre.jpeg') }}" alt="Gayatri O. Gajre">
          </div>
          <div class="doctor-badge">Dental Hygienist</div>
        </div>
        <div class="doctor-details">
          <h3>Gayatri O. Gajre</h3>
          <div class="doctor-credentials">
            <span class="degree">DH (GDC, Mumbai)</span>
            <span class="experience">Preventive Care Expert</span>
          </div>
          <p class="doctor-bio">
            Specialist in dental hygiene, pediatric dentistry, and preventive oral care from Government Dental College Mumbai.
          </p>
          
          <div class="doctor-highlights">
            <div class="highlight-item">
              <i class="fas fa-baby"></i>
              <span>Kids Friendly</span>
            </div>
            <div class="highlight-item">
              <i class="fas fa-shield-alt"></i>
              <span>Preventive Care</span>
            </div>
            <div class="highlight-item">
              <i class="fas fa-house-medical"></i>
              <span>Home Visits</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ── TEAM PHILOSOPHY ─────────────────────── -->
<section class="team-philosophy-section">
  <div class="container">
    <div class="team-philosophy-container">
      <div class="philosophy-content">
        <div class="philosophy-icon">
          <i class="fas fa-users"></i>
        </div>
        <h3>Our Team Philosophy</h3>
        <p>
          At Dentistree Dental & Implant Studio, we believe that exceptional dental care is built on a foundation of trust, expertise, and compassion. Our team combines decades of clinical experience with a patient-first approach, ensuring that every visit is comfortable, effective, and personalized.
        </p>
        <p>
          With over 21 years of dedicated service to the Ghatkopar community, we've built lasting relationships with our patients based on quality care, transparent communication, and consistent results. Your smile is our priority, and your trust is our greatest achievement.
        </p>
      </div>
      <div class="philosophy-stats">
        <div class="stat-item">
          <div class="stat-number">21+</div>
          <div class="stat-label">Years Experience</div>
        </div>
        <div class="stat-item">
          <div class="stat-number happy-patients-counter" data-target="{{ $happyPatientsCount }}" data-suffix="+">{{ number_format($happyPatientsCount) }}+</div>
          <div class="stat-label">Happy Patients</div>
        </div>
        <div class="stat-item">
          <div class="stat-number">2</div>
          <div class="stat-label">Clinic Locations</div>
        </div>
        <div class="stat-item">
          <div class="stat-number">24/7</div>
          <div class="stat-label">Emergency Support</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ── TEAM VALUES ─────────────────────────── -->
<section class="team-values-section">
  <div class="container">
    <div class="center">
      <div class="sec-label">Our Values</div>
      <h2 class="sec-title">What Drives Our Team</h2>
      <p class="sec-sub">The principles that guide our practice every day</p>
      <div class="divider"></div>
    </div>
    
    <div class="team-values-grid">
      <div class="team-value-card">
        <div class="value-icon-large">
          <i class="fas fa-heart"></i>
        </div>
        <h4>Compassionate Care</h4>
        <p>We treat every patient like family, ensuring comfort, understanding, and personalized attention throughout your dental journey.</p>
      </div>
      
      <div class="team-value-card">
        <div class="value-icon-large">
          <i class="fas fa-award"></i>
        </div>
        <h4>Clinical Excellence</h4>
        <p>With 21+ years of experience and advanced training, we deliver the highest standard of dental care using proven techniques and technology.</p>
      </div>
      
      <div class="team-value-card">
        <div class="value-icon-large">
          <i class="fas fa-shield-alt"></i>
        </div>
        <h4>Patient Safety</h4>
        <p>Your health and safety are our top priorities. We maintain strict sterilization protocols and use only premium materials for all treatments.</p>
      </div>
      
      <div class="team-value-card">
        <div class="value-icon-large">
          <i class="fas fa-users"></i>
        </div>
        <h4>Community Trust</h4>
        <p>We're proud to be Ghatkopar's trusted dental care providers, building lasting relationships with our patients and their families for generations.</p>
      </div>
    </div>
  </div>
</section>

<!-- ── JOIN OUR TEAM ─────────────────────── -->
<section class="join-team-section">
  <div class="container">
    <div class="join-team-content">
      <h3>Ready to Experience Exceptional Dental Care?</h3>
      <p>Join our family of <span class="happy-patients-counter" data-target="{{ $happyPatientsCount }}" data-suffix="+">{{ number_format($happyPatientsCount) }}+</span> happy patients who trust us with their smiles. Book your appointment today and experience the difference that 21+ years of expertise makes.</p>
      <div class="join-team-actions">
        <a href="{{ route('home') }}#appointment" class="btn-primary">
          <i class="fas fa-calendar-check"></i>
          Book Appointment
        </a>
        <a href="{{ route('contact') }}" class="btn-secondary">
          <i class="fas fa-phone"></i>
          Contact Us
        </a>
      </div>
    </div>
  </div>
</section>

@endsection
