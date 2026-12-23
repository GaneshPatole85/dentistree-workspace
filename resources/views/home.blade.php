@extends('layouts.app')

@section('title', 'Dentistree Dental & Implant Studio – Ghatkopar, Mumbai')

@section('content')

<!-- Success/Error Messages -->
@if(session('success'))
  <div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin: 20px auto; max-width: 800px; text-align: center;">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
    @if(session('completeUrl'))
      <div style="margin-top: 10px;">
        <a href="{{ session('completeUrl') }}" style="display: inline-block; background: #1a5dc8; color: #ffffff; padding: 8px 16px; border-radius: 6px; font-weight: 700; text-decoration: none;">
          Mark as Completed
        </a>
      </div>
    @endif
    @if(session('undoUrl'))
      <div style="margin-top: 10px;">
        <a href="{{ session('undoUrl') }}" style="display: inline-block; background: #b45309; color: #ffffff; padding: 8px 16px; border-radius: 6px; font-weight: 700; text-decoration: none;">
          Undo Completed Status
        </a>
      </div>
    @endif
  </div>
@endif

@if(session('error'))
  <div class="alert alert-danger" style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin: 20px auto; max-width: 800px; text-align: center;">
    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
  </div>
@endif


<!-- ── HERO ───────────────────────────────────── -->
<section class="hero-modern">
  <div class="hero-background">
    <div class="hero-overlay"></div>
    <div class="floating-elements">
      <div class="float-element float-1"></div>
      <div class="float-element float-2"></div>
      <div class="float-element float-3"></div>
    </div>
  </div>
  
  <div class="hero-container">
    <div class="hero-content-modern">
      <div class="hero-badge">
        <i class="fas fa-award"></i>
        <span>21+ Years of Excellence</span>
      </div>
      
      <h1 class="hero-title">
        Transform Your <span class="text-gradient">Smile</span> with
        <br>Expert Dental Care
      </h1>
      
      <p class="hero-description">
        Experience world-class dental treatments at Dentistree Implant Studio. 
        Our Government Dental College alumni combine advanced technology with 
        compassionate care to create your perfect smile.
      </p>
      
      <div class="hero-actions">
        <a href="#appointment" class="btn-primary">
          <i class="fas fa-calendar-check"></i>
          Book Appointment
        </a>
        <a href="#services" class="btn-secondary">
          <i class="fas fa-play-circle"></i>
          Our Services
        </a>
      </div>
      
      <div class="hero-features">
        <div class="feature-item">
          <div class="feature-icon">
            <i class="fas fa-shield-alt"></i>
          </div>
          <div class="feature-text">
            <strong>100% Sterilization</strong>
            <span>Safe & Hygienic</span>
          </div>
        </div>
        
        <div class="feature-item">
          <div class="feature-icon">
            <i class="fas fa-user-md"></i>
          </div>
          <div class="feature-text">
            <strong>Expert Doctors</strong>
            <span>GDC Alumni</span>
          </div>
        </div>
        
        <div class="feature-item">
          <div class="feature-icon">
            <i class="fas fa-clock"></i>
          </div>
          <div class="feature-text">
            <strong>24/7 Emergency</strong>
            <span>Always Available</span>
          </div>
        </div>
      </div>
    </div>
    
    <div class="hero-visual">
      <div class="hero-image-container">
        <div class="hero-image-frame">
          <img src="{{ asset('images/img2.png') }}" alt="Professional Dental Care" class="hero-image">
          <div class="image-overlay"></div>
        </div>
        <div class="floating-card card-1">
          <i class="fas fa-tooth"></i>
          <span id="happyPatientsCount" class="happy-patients-counter" data-target="{{ $happyPatientsCount }}" data-suffix="+ Happy Patients">{{ number_format($happyPatientsCount) }}+ Happy Patients</span>
        </div>
      </div>
    </div>
  </div>
  
  <div class="hero-bottom-wave">
    <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M0 120L60 110C120 100 240 80 360 70C480 60 600 60 720 65C840 70 960 80 1080 85C1200 90 1320 90 1380 90L1440 90V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0V120Z" fill="white"/>
    </svg>
  </div>
</section>


<!-- ── SERVICES ───────────────────────────────── -->
<section class="services-bg" id="services">
  <div class="container">
    <div class="center">
      <div class="sec-label">What We Offer</div>
      <h2 class="sec-title">Our Services</h2>
      <p class="sec-sub">Comprehensive multispeciality dental care under one roof — from prevention to complex treatment at Ghatkopar, Mumbai.</p>
      <div class="divider"></div>
    </div>
    <div class="services-grid">
      <div class="svc-card">
        <img src="{{ asset('images/Dental Implants.jpg') }}" alt="Dental Implants" style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px; margin-bottom: 18px;">
        <h4>Dental Implants</h4>
        <p>Permanent, natural-looking tooth replacements using premium titanium implants — the gold standard in modern dentistry.</p>
      </div>
      <div class="svc-card">
        <img src="{{ asset('images/Orthodontic Treatment.jpg') }}" alt="Orthodontics" style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px; margin-bottom: 18px;">
        <h4>Orthodontic Treatment</h4>
        <p>Braces and clear Aligner treatment for a straight, healthy smile — for children and adults alike with latest orthodontic technology.</p>
      </div>
      <div class="svc-card">
        <img src="{{ asset('images/Single Sitting Root Canal.jpg') }}" alt="Root Canal" style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px; margin-bottom: 18px;">
        <h4>Single Sitting Root Canal</h4>
        <p>Complete root canal treatment in a single comfortable visit — saving your tooth while relieving pain quickly and effectively.</p>
      </div>
      <div class="svc-card">
        <img src="{{ asset('images/service2.jpeg') }}" alt="Smile Designing" style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px; margin-bottom: 18px;">
        <h4>Smile Designing & Cosmetics</h4>
        <p>Advanced cosmetic treatments including veneers, bleaching, and complete smile makeovers for a confident, radiant smile.</p>
      </div>
      <div class="svc-card">
        <img src="{{ asset('images/service3.jpeg') }}" alt="Digital Oral Scanning" style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px; margin-bottom: 18px;">
        <h4>Digital Oral Scanning</h4>
        <p>Intraoral cameras eliminate messy impressions — delivering precise, accurate scans for better-fitting crowns, bridges, and prosthetics.</p>
      </div>
      <div class="svc-card">
        <img src="{{ asset('images/services1.jpeg') }}" alt="Scaling Polishing" style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px; margin-bottom: 18px;">
        <h4>Scaling & Polishing <span style="color:var(--teal);font-size:12px;font-weight:800;display:block;margin-top:4px">50% OFF</span></h4>
        <p>Professional deep cleaning to remove tartar, plaque and stains — maintaining healthy gums and a brighter, cleaner smile.</p>
      </div>
    </div>

    <!-- All Services List -->
    <div class="all-services-strip">
      <div class="as-title">All Treatments We Provide</div>
      <div class="as-grid">
        <div class="as-item"><i class="fas fa-check-circle"></i> Digital Oral Scanning</div>
        <div class="as-item"><i class="fas fa-check-circle"></i> Complete Oral Diagnosis & Consultation</div>
        <div class="as-item"><i class="fas fa-check-circle"></i> Digital X-Ray</div>
        <div class="as-item"><i class="fas fa-check-circle"></i> Scaling & Polishing</div>
        <div class="as-item"><i class="fas fa-check-circle"></i> Single Sitting Root Canal Treatment</div>
        <div class="as-item"><i class="fas fa-check-circle"></i> Smile Designing & Cosmetics</div>
        <div class="as-item"><i class="fas fa-check-circle"></i> Surgical Extraction of 3rd Molar</div>
        <div class="as-item"><i class="fas fa-check-circle"></i> Dental Prosthesis Crown & Bridge</div>
        <div class="as-item"><i class="fas fa-check-circle"></i> Wisdom Tooth Surgery</div>
        <div class="as-item"><i class="fas fa-check-circle"></i> Dental Implants</div>
        <div class="as-item"><i class="fas fa-check-circle"></i> Dental Bleaching</div>
        <div class="as-item"><i class="fas fa-check-circle"></i> Ceramic & Metal Free Prosthesis</div>
        <div class="as-item"><i class="fas fa-check-circle"></i> Oral Cancer Diagnosis</div>
        <div class="as-item"><i class="fas fa-check-circle"></i> Orthodontic – Braces Treatment</div>
        <div class="as-item"><i class="fas fa-check-circle"></i> Orthodontic – Aligner Treatment</div>
        <div class="as-item"><i class="fas fa-check-circle"></i> Pediatric Dentistry</div>
      </div>
    </div>

  </div>
</section>

<!-- ── WHY CHOOSE US ───────────────────────────── -->
<section class="whyus-bg" id="about">
  <div class="container">
    <div class="whyus-grid">
      <!-- SVG illustration -->
      <div class="whyus-visual">
        <svg viewBox="0 0 540 420" xmlns="http://www.w3.org/2000/svg" width="100%" height="100%">
          <defs>
            <linearGradient id="wbg" x1="0%" y1="0%" x2="100%" y2="100%">
              <stop offset="0%" stop-color="#e8f2fc"/>
              <stop offset="100%" stop-color="#e6f7f6"/>
            </linearGradient>
          </defs>
          <rect width="540" height="420" fill="url(#wbg)"/>
          <rect x="0" y="0" width="540" height="260" fill="#daeaf8" opacity="0.5"/>
          <rect x="0" y="260" width="540" height="160" fill="#c8dff0" opacity="0.35"/>
          <rect x="340" y="30" width="160" height="170" rx="10" fill="#b8d4e8" opacity="0.7"/>
          <rect x="418" y="30" width="2" height="170" fill="#96b8d0" opacity="0.5"/>
          <rect x="340" y="113" width="160" height="2" fill="#96b8d0" opacity="0.5"/>
          <rect x="60" y="270" width="240" height="20" rx="6" fill="#1a6fbf" opacity="0.2"/>
          <rect x="40" y="190" width="280" height="90" rx="12" fill="#1a6fbf" opacity="0.22"/>
          <rect x="240" y="110" width="80" height="90" rx="8" fill="#1a6fbf" opacity="0.22"/>
          <rect x="250" y="82" width="60" height="36" rx="7" fill="#0fa89e" opacity="0.3"/>
          <rect x="350" y="50" width="8" height="60" rx="3" fill="#1a6fbf" opacity="0.3"/>
          <ellipse cx="354" cy="118" rx="28" ry="12" fill="#1a6fbf" opacity="0.3"/>
          <ellipse cx="354" cy="116" rx="17" ry="7" fill="#f5cfa0" opacity="0.55"/>
          <circle cx="280" cy="78" rx="26" ry="28" fill="#0fa89e" opacity="0.4"/>
          <rect x="254" y="104" width="52" height="90" rx="8" fill="#0fa89e" opacity="0.3"/>
          <circle cx="450" cy="140" rx="28" ry="30" fill="#6a4cc7" opacity="0.35"/>
          <rect x="422" y="168" width="56" height="85" rx="8" fill="#6a4cc7" opacity="0.28"/>
          <rect x="22" y="275" width="12" height="36" rx="3" fill="#0fa89e" opacity="0.35"/>
          <ellipse cx="28" cy="268" rx="22" ry="18" fill="#0fa89e" opacity="0.4"/>
          <line x1="0" y1="295" x2="540" y2="295" stroke="#96b8d0" stroke-width="1.5" opacity="0.4"/>
          <rect x="30" y="320" width="140" height="72" rx="10" fill="white" opacity="0.85"/>
          <text x="100" y="350" text-anchor="middle" font-family="Nunito,sans-serif" font-size="20" font-weight="800" fill="#1a6fbf">21+ Yrs</text>
          <text x="100" y="370" text-anchor="middle" font-family="Nunito,sans-serif" font-size="12" fill="#6b7f96">Experience</text>
          <rect x="200" y="320" width="140" height="72" rx="10" fill="white" opacity="0.85"/>
          <text x="270" y="350" text-anchor="middle" font-family="Nunito,sans-serif" font-size="20" font-weight="800" fill="#0fa89e">2</text>
          <text x="270" y="370" text-anchor="middle" font-family="Nunito,sans-serif" font-size="12" fill="#6b7f96">Branches</text>
          <rect x="370" y="320" width="140" height="72" rx="10" fill="white" opacity="0.85"/>
          <text x="440" y="350" text-anchor="middle" font-family="Nunito,sans-serif" font-size="20" font-weight="800" fill="#6a4cc7">24 Hrs</text>
          <text x="440" y="370" text-anchor="middle" font-family="Nunito,sans-serif" font-size="12" fill="#6b7f96">Emergency</text>
        </svg>
      </div>

      <!-- Text -->
      <div>
        <div class="sec-label">Why Choose Us</div>
        <h2 class="sec-title">Professional Care You Can Trust</h2>
        <p class="sec-sub" style="margin-bottom:0;">Government Dental College alumni with 21+ years of trusted dental experience in Ghatkopar — combining clinical excellence with genuine patient care.</p>
        <div class="feature-list">
          <div class="feat">
            <div class="feat-icon blue"><i class="fas fa-user-md"></i></div>
            <div>
              <h4>Expert Doctors</h4>
              <p>Dr. Omprakash Gajre (BDS, GDC Mumbai) & Gayatri O. Gajre (DH, GDC Mumbai) — Govt. College Alumni & Niti Hospital Panel Dentists.</p>
            </div>
          </div>
          <div class="feat">
            <div class="feat-icon teal"><i class="fas fa-shield-alt"></i></div>
            <div>
              <h4>Sterilisation Protocol</h4>
              <p>All sterilisation protocols strictly followed — your safety is our top priority at every appointment.</p>
            </div>
          </div>
          <div class="feat">
            <div class="feat-icon purple"><i class="fas fa-home"></i></div>
            <div>
              <h4>Home Visit & Emergency</h4>
              <p>Home Visit Facility available. 24-hour emergency care — call 9869331061 anytime for urgent dental assistance.</p>
            </div>
          </div>
        </div>
    </div>
  </div>
</section>

<!-- ── TEAM ────────────────────────────────────── -->
<section class="services-bg" id="team">
  <div class="container">
    <div class="center">
      <div class="sec-label">Our Doctors</div>
      <h2 class="sec-title">Meet Our Expert Team</h2>
      <p class="sec-sub">Government Dental College alumni with over 21 years of dental experience serving Ghatkopar.</p>
      <div class="divider"></div>
    </div>
    <div class="team-grid">

      <div class="team-card">
        <div class="team-avatar">
          <div class="avatar-circle blue-av"><i class="fas fa-user-md"></i></div>
        </div>
        <div class="team-info">
          <h4>Dr. Omprakash Gajre</h4>
          <span class="team-deg">BDS (GDC, Mumbai)</span>
          <span class="team-role">General Dentist & Implant Specialist</span>
          <div class="team-tags">
            <span>Root Canal</span>
            <span>Implants</span>
            <span>Oral Surgery</span>
          </div>
        </div>
      </div>

      <div class="team-card">
        <div class="team-avatar">
          <div class="avatar-circle teal-av"><i class="fas fa-user-md"></i></div>
        </div>
        <div class="team-info">
          <h4>Gayatri O. Gajre</h4>
          <span class="team-deg">DH – (GDC, Mumbai)</span>
          <span class="team-role">Dental Hygienist & Oral Health Specialist</span>
          <div class="team-tags">
            <span>Scaling</span>
            <span>Preventive Care</span>
            <span>Pediatric</span>
          </div>
        </div>
      </div>

    </div>

    <!-- Experience strip -->
    <div class="exp-strip">
      <div class="exp-item">
        <i class="fas fa-hospital"></i>
        <span>Niti Hospital Vileparle — Panel Dental Surgeon</span>
      </div>
      <div class="exp-item">
        <i class="fas fa-hospital"></i>
        <span>H.J. Doshi, Hindudhaba Hospital — Panel Dental Surgeon</span>
      </div>
      <div class="exp-item">
        <i class="fas fa-graduation-cap"></i>
        <span>Govt. Dental College & Hospital Alumni</span>
      </div>
    </div>
  </div>
</section>

<!-- ── BOOK APPOINTMENT ───────────────────────── -->
<section class="appt-bg" id="appointment">
  <div class="container">
    <div class="center">
      <div class="sec-label">Book Your Visit</div>
      <h2 class="sec-title">Ready for Your Appointment?</h2>
      <p class="sec-sub">Schedule your dental consultation online in under a minute, or call us directly for same-day and 24/7 emergency visits.</p>
      <div class="divider"></div>
      <div class="hero-actions" style="justify-content: center; margin-top: 24px;">
        <a href="{{ route('appointment') }}" class="btn-primary">
          <i class="fas fa-calendar-check"></i>
          Book Appointment Online
        </a>
        <a href="{{ route('contact') }}" class="btn-secondary">
          <i class="fas fa-phone"></i>
          Contact Clinic
        </a>
      </div>
    </div>
  </div>
</section>

@endsection