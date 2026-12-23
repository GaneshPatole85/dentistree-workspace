@extends('layouts.app')

@section('title', 'Contact Us - Dentistree Dental & Implant Studio – Ghatkopar, Mumbai')

@section('content')

<!-- Success/Error Messages -->
@if(session('success'))
<div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin: 20px auto; max-width: 800px; text-align: center;">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-danger" style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin: 20px auto; max-width: 800px; text-align: center;">
    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
</div>
@endif

@if($errors->any())
<div class="error-summary" style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
    <h4 style="margin-bottom: 10px; color: #721c24;">Please fix the following errors:</h4>
    <ul style="margin: 0; padding-left: 20px;">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<!-- ── CONTACT FORM ─────────────────────────── -->
<section class="services-bg">
  <div class="container">
    <div class="center">
      <div class="sec-label">Send Message</div>
      <h2 class="sec-title">Get in Touch</h2>
      <p class="sec-sub">Have questions? We'd love to hear from you</p>
      <div class="divider"></div>
    </div>
    
    <div class="contact-form-container">
      <div class="contact-form-card">
        <form action="{{ route('contact.store') }}" method="POST" class="contact-form" id="contactForm">
          @csrf
          <div class="contact-form-grid">
            <div class="form-group">
              <label for="name">Full Name *</label>
              <input type="text" id="name" name="name" placeholder="Your full name" required>
            </div>
            
            <div class="form-group">
              <label for="phone">Phone Number *</label>
              <input type="tel" id="phone" name="phone" placeholder="+91 00000 00000" required pattern="[6-9][0-9]{9}" maxlength="10">
            </div>
            
            <div class="form-group">
              <label for="email">Email Address</label>
              <input type="email" id="email" name="email" placeholder="your.email@example.com">
            </div>
            
            <div class="form-group">
              <label for="subject">Subject *</label>
              <select id="subject" name="subject" required>
                <option value="">Select a subject</option>
                <option value="appointment">Book Appointment</option>
                <option value="consultation">Free Consultation</option>
                <option value="emergency">Emergency Care</option>
                <option value="general">General Inquiry</option>
                <option value="feedback">Feedback</option>
              </select>
            </div>
            
            <div class="form-group full-width">
              <label for="message">Message *</label>
              <textarea id="message" name="message" rows="5" placeholder="Tell us about your dental concerns or questions..." required></textarea>
            </div>
            
            <div class="form-group full-width">
              <button type="submit" class="submit-contact-btn">
                <i class="fas fa-paper-plane"></i>
                Send Message
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

<!-- ── DOCTORS INFO ─────────────────────────── -->
<section class="whyus-bg">
  <div class="container">
    <div class="center">
      <div class="sec-label">Our Experts</div>
      <h2 class="sec-title">Meet Our Doctors</h2>
      <p class="sec-sub">21+ years of dental experience in Ghatkopar</p>
      <div class="divider"></div>
    </div>
    
    <div class="doctors-contact-grid">
      <div class="doctor-contact-card">
        <div class="doctor-avatar">
          <div class="avatar-circle blue-av"><i class="fas fa-user-md"></i></div>
        </div>
        <div class="doctor-info">
          <h4>Dr. Omprakash Gajre</h4>
          <span class="doctor-degree">BDS (GDC, Mumbai)</span>
          <p class="doctor-exp">Over 21 years of dental experience in Ghatkopar</p>
          <div class="doctor-specialties">
            <span>Dental Implants</span>
            <span>Root Canal</span>
            <span>Oral Surgery</span>
          </div>
        </div>
      </div>
      
      <div class="doctor-contact-card">
        <div class="doctor-avatar">
          <div class="avatar-circle teal-av"><i class="fas fa-user-md"></i></div>
        </div>
        <div class="doctor-info">
          <h4>Gayatri O. Gajre</h4>
          <span class="doctor-degree">DH - (GDC, Mumbai)</span>
          <p class="doctor-exp">Expert in dental hygiene and preventive care</p>
          <div class="doctor-specialties">
            <span>Scaling</span>
            <span>Preventive Care</span>
            <span>Pediatric</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
/* Contact Form Styles */
.contact-form-container {
  max-width: 800px;
  margin: 0 auto;
}

.contact-form-card {
  background: white;
  border-radius: 20px;
  padding: 40px;
  box-shadow: 0 12px 32px rgba(0, 0, 0, 0.1);
  border: 1px solid rgba(0, 0, 0, 0.05);
}

.contact-form-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 25px;
}

.form-group {
  position: relative;
}

.form-group.full-width {
  grid-column: span 2;
}

.form-group label {
  display: block;
  margin-bottom: 8px;
  color: #2c3e50;
  font-weight: 600;
  font-size: 0.95rem;
}

.form-group input,
.form-group select,
.form-group textarea {
  width: 100%;
  padding: 15px 20px;
  border: 2px solid rgba(15, 168, 158, 0.2);
  border-radius: 12px;
  font-size: 1rem;
  color: #2c3e50;
  background: white;
  transition: all 0.3s ease;
  box-sizing: border-box;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
  outline: none;
  border-color: #0fa89e;
  box-shadow: 0 0 0 3px rgba(15, 168, 158, 0.1);
}

.form-group textarea {
  resize: vertical;
  min-height: 120px;
}

.submit-contact-btn {
  width: 100%;
  padding: 18px 30px;
  background: linear-gradient(135deg, #0fa89e, #1a6fbf);
  color: white;
  border: none;
  border-radius: 30px;
  font-size: 1.1rem;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.3s ease;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  margin-top: 20px;
}

.submit-contact-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 25px rgba(15, 168, 158, 0.3);
}

/* Doctors Contact Grid */
.doctors-contact-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
  gap: 30px;
  margin-top: 40px;
}

.doctor-contact-card {
  background: white;
  border-radius: 20px;
  padding: 30px;
  box-shadow: 0 12px 32px rgba(0, 0, 0, 0.1);
  border: 1px solid rgba(0, 0, 0, 0.05);
  display: flex;
  align-items: center;
  gap: 25px;
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.doctor-contact-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
}

.doctor-avatar {
  flex-shrink: 0;
}

.avatar-circle {
  width: 80px;
  height: 80px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-size: 2rem;
  position: relative;
  overflow: hidden;
}

.avatar-circle::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: linear-gradient(135deg, #0fa89e, #1a6fbf);
  z-index: 1;
}

.avatar-circle i {
  position: relative;
  z-index: 2;
}

.blue-av::before {
  background: linear-gradient(135deg, #1a6fbf, #6a4cc7);
}

.teal-av::before {
  background: linear-gradient(135deg, #0fa89e, #1a6fbf);
}

.doctor-info {
  flex: 1;
}

.doctor-info h4 {
  font-size: 1.4rem;
  font-weight: 800;
  color: #2c3e50;
  margin-bottom: 8px;
}

.doctor-degree {
  color: #0fa89e;
  font-weight: 600;
  font-size: 0.9rem;
  display: block;
  margin-bottom: 10px;
}

.doctor-exp {
  color: #6c757d;
  font-size: 0.95rem;
  line-height: 1.5;
  margin-bottom: 15px;
}

.doctor-specialties {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}

.doctor-specialties span {
  background: linear-gradient(135deg, rgba(15, 168, 158, 0.1), rgba(26, 111, 191, 0.1));
  color: #0fa89e;
  padding: 6px 12px;
  border-radius: 15px;
  font-size: 0.8rem;
  font-weight: 600;
  border: 1px solid rgba(15, 168, 158, 0.2);
}

/* Error Messages */
.error-summary {
  background: #f8d7da;
  color: #721c24;
  padding: 15px;
  border-radius: 8px;
  margin-bottom: 20px;
}

.error-summary h4 {
  margin-bottom: 10px;
  color: #721c24;
}

.error-summary ul {
  margin: 0;
  padding-left: 20px;
}

/* Responsive Design */
@media (max-width: 768px) {
  .contact-form-card {
    padding: 30px 20px;
  }
  
  .contact-form-grid {
    grid-template-columns: 1fr;
    gap: 20px;
  }
  
  .form-group.full-width {
    grid-column: span 1;
  }
  
  .doctor-contact-card {
    flex-direction: column;
    text-align: center;
    gap: 20px;
  }
  
  .doctor-specialties {
    justify-content: center;
  }
}
</style>

<script>
document.getElementById('contactForm').addEventListener('submit', function(e) {
  e.preventDefault();
  
  const formData = new FormData(this);
  const submitBtn = this.querySelector('button[type="submit"]');
  const originalText = submitBtn.innerHTML;
  
  // Show loading state
  submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
  submitBtn.disabled = true;
  
  fetch(this.action, {
    method: 'POST',
    body: formData,
    headers: {
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
      'Accept': 'text/html'
    }
  })
  .then(response => response.text())
  .then(html => {
    // Parse HTML response
    const parser = new DOMParser();
    const doc = parser.parseFromString(html, 'text/html');
    
    // Check for success message
    const successAlert = doc.querySelector('.alert-success');
    if (successAlert) {
      // Show success alert for 3 seconds only
      const alertDiv = document.createElement('div');
      alertDiv.style.cssText = `
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: #28a745;
        color: white;
        padding: 20px 30px;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        z-index: 9999;
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        animation: slideIn 0.3s ease-out;
      `;
      alertDiv.innerHTML = '✅ Form submitted successfully! We will contact you shortly.';
      document.body.appendChild(alertDiv);
      
      // Add animation
      const style = document.createElement('style');
      style.textContent = `
        @keyframes slideIn {
          from { opacity: 0; transform: translate(-50%, -60%); }
          to { opacity: 1; transform: translate(-50%, -50%); }
        }
      `;
      document.head.appendChild(style);
      
      // Remove alert after 3 seconds
      setTimeout(() => {
        alertDiv.style.animation = 'slideIn 0.3s ease-out reverse';
        setTimeout(() => {
          document.body.removeChild(alertDiv);
          document.head.removeChild(style);
        }, 300);
      }, 3000);
      
      // Reset form
      this.reset();
    } else {
      // Show validation errors below fields
      const errorSummary = doc.querySelector('.error-summary');
      if (errorSummary) {
        // Copy error summary to current page
        const currentErrorSummary = document.querySelector('.error-summary');
        if (currentErrorSummary) {
          currentErrorSummary.remove();
        }
        
        const newErrorSummary = errorSummary.cloneNode(true);
        document.querySelector('.contact-form-card').insertBefore(newErrorSummary, document.querySelector('#contactForm'));
        
        // Scroll to top of form
        document.querySelector('.contact-form-card').scrollIntoView({ behavior: 'smooth' });
      } else {
        // If no error summary found, reload page to show Laravel validation errors
        window.location.reload();
      }
    }
  })
  .catch(error => {
    console.error('Error:', error);
    alert('❌ An error occurred. Please try again.');
  })
  .finally(() => {
    // Reset button state
    submitBtn.innerHTML = originalText;
    submitBtn.disabled = false;
  });
});
</script>

@endsection
