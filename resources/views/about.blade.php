@extends('layouts.app')

@section('title', 'About Us - Dentistree Dental & Implant Studio – Ghatkopar, Mumbai')

@section('content')

<link rel="stylesheet" href="{{ asset('css/about.css') }}">

<!-- ── ABOUT HERO ─────────────────────────────── -->
<section class="about-hero">
  <div class="container">
    <div class="center">
      <div class="sec-label">About Dentistree</div>
      <h2 class="sec-title">Your Smile, Our Passion</h2>
      <p class="sec-sub">Where advanced dental technology meets compassionate care. Serving Ghatkopar with excellence since 2003.</p>
      <div class="divider"></div>
    </div>
  </div>
</section>

<!-- ── JOURNEY TIMELINE ───────────────────────── -->
<section class="journey-section">
  <div class="container">
    <div class="center">
      <div class="sec-label">Our Journey</div>
      <h2 class="sec-title">Two Decades of Dental Excellence</h2>
      <p class="sec-sub">From a humble beginning to Ghatkopar's premier dental destination</p>
      <div class="divider"></div>
    </div>
    
    <div class="journey-timeline">
      <div class="journey-item">
        <div class="journey-marker">
          <div class="journey-year">2003</div>
        </div>
        <div class="journey-content">
          <h4>The Beginning</h4>
          <p>Started with a vision to provide quality dental care at affordable prices. Dr. Omprakash Gajre began with just one dental chair and a commitment to excellence.</p>
        </div>
      </div>
      
      <div class="journey-item">
        <div class="journey-marker">
          <div class="journey-year">2010</div>
        </div>
        <div class="journey-content">
          <h4>Growth & Trust</h4>
          <p>Became panel dentists at prestigious hospitals including Niti Hospital Vileparle. Added advanced technology and expanded our patient family.</p>
        </div>
      </div>
      
      <div class="journey-item">
        <div class="journey-marker">
          <div class="journey-year">2020</div>
        </div>
        <div class="journey-content">
          <h4>Digital Innovation</h4>
          <p>Embraced digital dentistry with advanced implants, smile designing, and advanced sterilization protocols. Expanded to two locations.</p>
        </div>
      </div>
      
      <div class="journey-item">
        <div class="journey-marker">
          <div class="journey-year">2024</div>
        </div>
        <div class="journey-content">
          <h4>Modern Excellence</h4>
          <p>Today, we're Ghatkopar's most trusted dental practice with 15+ treatments, 24-hour emergency care, and a commitment to personalized, compassionate care.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ── CORE VALUES ─────────────────────────────── -->
<section class="values-section">
  <div class="container">
    <div class="center">
      <div class="sec-label">Our Values</div>
      <h2 class="sec-title">What We Stand For</h2>
      <p class="sec-sub">The principles that guide every treatment, every interaction, every day</p>
      <div class="divider"></div>
    </div>
    
    <div class="values-grid">
      <div class="value-card">
        <div class="value-number">01</div>
        <div class="value-icon">
          <i class="fas fa-heart"></i>
        </div>
        <h4>Compassionate Care</h4>
        <p>We treat patients like family. Your comfort, concerns, and confidence matter deeply to us. Every treatment plan is personalized to your unique needs.</p>
      </div>
      
      <div class="value-card">
        <div class="value-number">02</div>
        <div class="value-icon">
          <i class="fas fa-award"></i>
        </div>
        <h4>Clinical Excellence</h4>
        <p>Government Dental College alumni with 21+ years of experience. We stay updated with the latest techniques and use only premium materials for lasting results.</p>
      </div>
      
      <div class="value-card">
        <div class="value-number">03</div>
        <div class="value-icon">
          <i class="fas fa-shield-alt"></i>
        </div>
        <h4>Uncompromising Safety</h4>
        <p>Hospital-grade sterilization, strict infection control protocols, and transparent treatment planning. Your health and safety are never compromised.</p>
      </div>
      
      <div class="value-card">
        <div class="value-number">04</div>
        <div class="value-icon">
          <i class="fas fa-users"></i>
        </div>
        <h4>Community Trust</h4>
        <p>We're not just dentists; we're your neighbors. Serving Ghatkopar for over two decades, building relationships that last generations.</p>
      </div>
    </div>
  </div>
</section>

<!-- ── TEAM SECTION ────────────────────────────── -->
<section class="team-section" id="team">
  <div class="container">
    <div class="center">
      <div class="sec-label">Our Expert Team</div>
      <h2 class="sec-title">Meet Your Dental Care Partners</h2>
      <p class="sec-sub">Experienced professionals dedicated to your oral health and beautiful smile</p>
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
          <span class="team-role">Principal Dentist & Implant Specialist</span>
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
          <span class="team-role">Dental Hygienist & Preventive Care</span>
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
        <span>H.J. Doshi Hospital — Panel Dental Surgeon</span>
      </div>
      <div class="exp-item">
        <i class="fas fa-graduation-cap"></i>
        <span>Govt. Dental College & Hospital Alumni</span>
      </div>
    </div>
  </div>
</section>

@endsection
