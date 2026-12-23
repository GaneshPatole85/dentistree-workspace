<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
<title>@yield('title', 'Dentistree Dental & Implant Studio – Ghatkopar, Mumbai')</title>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&family=Lora:ital,wght@0,600;1,500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/home.css') }}?v={{ filemtime(public_path('css/home.css')) }}">
<style>
  .nav-logo {
    display: flex;
    align-items: center;
    gap: 0.75rem;
  }

  .nav-logo .logo-image {
    max-width: 220px;
    height: 74px;
    width: auto;
  }

  .nav-logo .logo-text {
    font-family: 'Lora', serif;
    font-size: 1.2rem;
    font-weight: 700;
    color: #1a5dc8;
    white-space: nowrap;
  }
</style>
</head>
<body>

<!-- ── NAVBAR ─────────────────────────────────── -->
<nav class="navbar">
  <div class="nav-inner">
    <a href="{{ route('home') }}" class="nav-logo">
     
      <img src="{{ asset('images/Dentistree-removebg-bg.png') }}" alt="Dentistree Dental & Implant Studio" class="logo-image">
     
    </a>

    <ul class="nav-links" id="navLinks">
      <li><a href="{{ route('home') }}" {{ request()->routeIs('home') ? 'class="active"' : '' }}>Home</a></li>
      <li><a href="{{ route('about') }}" {{ request()->routeIs('about') ? 'class="active"' : '' }}>About Us</a></li>
      <li><a href="{{ route('services') }}" {{ request()->routeIs('services') ? 'class="active"' : '' }}>Services</a></li>
      <li><a href="{{ route('gallery') }}" {{ request()->routeIs('gallery') ? 'class="active"' : '' }}>Gallery</a></li>
      <li><a href="{{ route('ourteam') }}" {{ request()->routeIs('ourteam') ? 'class="active"' : '' }}>Our Team</a></li>
      <li><a href="{{ route('appointment') }}" {{ request()->routeIs('appointment') ? 'class="active"' : '' }}>Book Appointment</a></li>
      <!-- <li><a href="{{ route('blogs') }}" {{ request()->routeIs('blogs') ? 'class="active"' : '' }}>Blogs</a></li> -->
      <li><a href="{{ route('contact') }}" {{ request()->routeIs('contact') ? 'class="active"' : '' }}>Contact</a></li>
    </ul>

    <button class="hamburger" onclick="document.getElementById('navLinks').classList.toggle('open')">
      <span></span><span></span><span></span>
    </button>
  </div>
</nav>

<main>
  @yield('content')
</main>

<!-- ── CONTACT SECTION ─────────────────────────── -->
@if(!request()->routeIs('home'))
<section class="contact-section" id="contact">
  <div class="cs-container">

    <div class="cs-heading">
      <h2>
        <span class="pink">Contact&nbsp;</span>
        <span class="blue">Dentistree</span>
      </h2>
    </div>

    <div class="cs-cols">

      <!-- Working Hours -->
      <div class="cs-col">
        <div class="cs-col-icon">
          <svg class="icon-svg" viewBox="0 0 62 62" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="31" cy="32" r="20" stroke="#1a5dc8" stroke-width="2" stroke-dasharray="3 3"/>
            <circle cx="31" cy="32" r="15" stroke="#1a5dc8" stroke-width="1.5"/>
            <line x1="31" y1="22" x2="31" y2="32" stroke="#1a5dc8" stroke-width="2" stroke-linecap="round"/>
            <line x1="31" y1="32" x2="38" y2="37" stroke="#1a5dc8" stroke-width="2" stroke-linecap="round"/>
            <circle cx="31" cy="32" r="2" fill="#1a5dc8"/>
            <path d="M21 14 Q31 8 41 14" stroke="#1a5dc8" stroke-width="1.5" fill="none" stroke-linecap="round"/>
            <polyline points="20,18 21,14 25,16" stroke="#1a5dc8" stroke-width="1.5" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </div>
        <h4>Working Hours</h4>
        <p>MORNING – 9:00 am to 2:00 pm</p>
        <p>EVENING – 5:00 pm to 9:30 pm</p>
        <p style="margin-top:8px;font-weight:700;color:#0b3d91">SUNDAY – By Appointment</p>
      </div>

      <!-- Address -->
      <div class="cs-col">
        <div class="cs-col-icon">
          <svg class="icon-svg" viewBox="0 0 62 62" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="14" y="18" width="34" height="28" rx="3" stroke="#1a5dc8" stroke-width="1.5"/>
            <line x1="25" y1="18" x2="25" y2="46" stroke="#1a5dc8" stroke-width="1.2" stroke-dasharray="2 2"/>
            <line x1="37" y1="18" x2="37" y2="46" stroke="#1a5dc8" stroke-width="1.2" stroke-dasharray="2 2"/>
            <circle cx="31" cy="28" r="4" stroke="#1a5dc8" stroke-width="1.8"/>
            <line x1="31" y1="32" x2="31" y2="38" stroke="#1a5dc8" stroke-width="1.8" stroke-linecap="round"/>
            <line x1="31" y1="26" x2="31" y2="30" stroke="#1a5dc8" stroke-width="1.2"/>
            <line x1="29" y1="28" x2="33" y2="28" stroke="#1a5dc8" stroke-width="1.2"/>
          </svg>
        </div>
        <h4>Address</h4>
        <p>Sandu Sanskar, Block No.24,<br>Beside Central Bank, Near Lenskart,<br>Sarvodaya Signal,<br>Ghatkopar (W), Mumbai – 400 086</p>
        <p style="margin-top:8px;font-size:12px;color:#1a5dc8;font-weight:700">2nd Branch: Chitrakut CHS, S.G. Barve Nagar, Ghatkopar (W) – 400 084</p>
      </div>

      <!-- Book Appointment / Phone -->
      <div class="cs-col">
        <div class="cs-col-icon">
          <svg class="icon-svg" viewBox="0 0 62 62" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M18 18 C18 18 20 14 23 15 L27 20 C27 20 28 22 26 24 C24 26 25 27 27 29 L33 35 C35 37 36 38 38 36 C40 34 42 35 42 35 L47 39 C48 42 44 44 44 44 C38 47 15 24 18 18Z" stroke="#1a5dc8" stroke-width="1.6" fill="none" stroke-linejoin="round"/>
            <circle cx="44" cy="18" r="9" fill="#f0f6ff" stroke="#1a5dc8" stroke-width="1.5"/>
            <text x="44" y="22" text-anchor="middle" font-family="Poppins,sans-serif" font-size="8" font-weight="800" fill="#1a5dc8">24</text>
          </svg>
        </div>
        <h4>Book Appointment</h4>
        <a href="tel:+919869331061" class="phone-link">+91 9869331061</a>
        <a href="tel:+919967967977" class="phone-link" style="margin-top:4px">+91 9967967977</a>
        <p style="margin-top:6px;font-size:12.5px;color:#8a9ab0">24 Hrs Emergency Available</p>
      </div>

      <!-- Email Us -->
      <div class="cs-col">
        <div class="cs-col-icon">
          <svg class="icon-svg" viewBox="0 0 62 62" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="12" y="14" width="34" height="24" rx="3" stroke="#1a5dc8" stroke-width="1.8"/>
            <line x1="18" y1="22" x2="38" y2="22" stroke="#1a5dc8" stroke-width="1.2" stroke-linecap="round"/>
            <line x1="18" y1="27" x2="34" y2="27" stroke="#1a5dc8" stroke-width="1.2" stroke-linecap="round"/>
            <line x1="18" y1="32" x2="30" y2="32" stroke="#1a5dc8" stroke-width="1.2" stroke-linecap="round"/>
            <line x1="29" y1="38" x2="29" y2="46" stroke="#1a5dc8" stroke-width="1.8" stroke-linecap="round"/>
            <line x1="23" y1="46" x2="35" y2="46" stroke="#1a5dc8" stroke-width="1.8" stroke-linecap="round"/>
            <circle cx="9" cy="22" r="3.5" stroke="#1a5dc8" stroke-width="1.4"/>
            <path d="M5 34 C5 29 13 29 13 34" stroke="#1a5dc8" stroke-width="1.4" fill="none"/>
          </svg>
        </div>
        <h4>Email Us</h4>
        <a href="mailto:omprakashgajre124@gmail.com" style="font-size:13px">omprakashgajre124@gmail.com</a>
        <p style="margin-top:6px;font-size:12.5px;color:#8a9ab0">Instagram: <a href="https://www.instagram.com/dentistreeimplant_studio.01/" target="_blank" style="color:#1a5dc8;text-decoration:none"><i class="fab fa-instagram" style="margin-right:4px;"></i>@dentistreeimplant_studio.01</a></p>
      </div>

    </div>
  </div>
</section>
@endif

<!-- ── FOOTER ─────────────────────────────────── -->
<footer class="footer" id="contact-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="f-brand">
        <div class="footer-logo">
          <img src="{{ asset('images/reallogo.png') }}" alt="Dentistree Dental & Implant Studio Logo" style="max-width: 150px; height: auto; margin-bottom: 15px;">
        </div>
       
        <p>Dental & Implant Studio — providing expert dental care in Ghatkopar since 2003. Dr. Omprakash Gajre & Gayatri O. Gajre, GDC Mumbai Alumni.</p>
        <div class="f-socials">
          <a href="https://www.facebook.com/profile.php?id=61572086121752" target="_blank" class="fs fs-facebook"><i class="fab fa-facebook-f"></i></a>
          <a href="https://www.instagram.com/dentistreeimplant_studio.01/" target="_blank" class="fs fs-instagram"><i class="fab fa-instagram"></i></a>
          <a href="https://wa.me/+919869331061" target="_blank" class="fs fs-whatsapp"><i class="fab fa-whatsapp"></i></a>
                  </div>
      </div>
      <div class="f-col">
        <h4>Quick Links</h4>
        <ul>
          <li><a href="{{ route('home') }}">Home</a></li>
          <li><a href="{{ route('about') }}">About Us</a></li>
          <li><a href="{{ route('services') }}">Services</a></li>
          <li><a href="{{ route('gallery') }}">Gallery</a></li>
          <li><a href="{{ route('ourteam') }}">Our Team</a></li>
          <li><a href="{{ route('blogs') }}">Blogs</a></li>
          <li><a href="{{ route('contact') }}">Contact</a></li>
        </ul>
      </div>
      <div class="f-col">
        <h4>Services</h4>
        <ul>
          <li><a href="{{ route('services') }}">Dental Implants</a></li>
          <li><a href="{{ route('services') }}">Smile Designing</a></li>
          <li><a href="{{ route('services') }}">Root Canal</a></li>
          <li><a href="{{ route('services') }}">Scaling & Polishing</a></li>
          <li><a href="{{ route('services') }}">Orthodontics</a></li>
          <li><a href="{{ route('services') }}">Digital Dentistry</a></li>
        </ul>
      </div>
      <div class="f-col">
        <h4>Contact</h4>
        <ul>
          <li><a href="#">Sandu Sanskar, Block No.24</a></li>
          <li><a href="#">Ghatkopar (W), Mumbai 400 086</a></li>
          <li><a href="tel:+919869331061">+91 9869331061</a></li>
          <li><a href="tel:+919967967977">+91 9967967977</a></li>
          <li class="footer-email-row"><span class="footer-contact-label">Email:</span> <a href="mailto:omprakashgajre124@gmail.com">omprakashgajre124@gmail.com</a></li>
        </ul>
      </div>
    </div>
    <div class="f-bottom">
      <div class="f-bottom-left">
        <span>© 2026 Dentistree Dental & Implant Studio. All rights reserved.</span>
        <span class="f-bottom-note">Please bring your prescription paper every visit &nbsp;·&nbsp; <a href="{{ route('privacy-policy') }}">Privacy Policy</a></span>
      </div>
      <a href="https://softgridinfo.in/" target="_blank" rel="noopener" class="softgrid-credit">
        <span>Developed by SoftGrid Info Pvt Ltd</span>
        <img src="{{ asset('images/softgrid-logo.png') }}" alt="SoftGrid Info Pvt Ltd" class="softgrid-logo">
      </a>
    </div>
  </div>
</footer>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var counters = document.querySelectorAll('.happy-patients-counter');
  if (!counters.length) return;

  function runCounter(el) {
    if (el.dataset.animated === '1') return;
    el.dataset.animated = '1';

    var target = parseInt(el.dataset.target || '0', 10);
    if (isNaN(target) || target < 0) target = 0;
    var suffix = el.dataset.suffix || '+';
    var finalText = target.toLocaleString('en-US') + suffix;

    if (target === 0) {
      el.textContent = finalText;
      return;
    }

    var duration = 600;
    var start = performance.now();

    function step(now) {
      var progress = Math.min((now - start) / duration, 1);
      var current = Math.floor(progress * target);
      el.textContent = current.toLocaleString('en-US') + suffix;
      if (progress < 1) {
        requestAnimationFrame(step);
      } else {
        el.textContent = finalText;
      }
    }

    requestAnimationFrame(step);
  }

  function isInViewport(el) {
    var rect = el.getBoundingClientRect();
    return rect.top < (window.innerHeight || document.documentElement.clientHeight) && rect.bottom > 0;
  }

  var observer = 'IntersectionObserver' in window
    ? new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            runCounter(entry.target);
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.01 })
    : null;

  counters.forEach(function (el) {
    if (isInViewport(el) || !observer) {
      runCounter(el);
    } else {
      observer.observe(el);
    }
  });
});
</script>
</body>
</html>
