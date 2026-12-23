@extends('layouts.app')

@section('title', 'Book Appointment - Dentistree Dental & Implant Studio – Ghatkopar, Mumbai')

@section('content')

<link rel="stylesheet" href="{{ asset('css/appointment.css') }}">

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

<!-- ── APPOINTMENT HERO ───────────────────────────── -->
<section class="appointment-hero">
  <div class="container">
    <div class="center">
      <div class="sec-label">Book Your Visit</div>
      <h2 class="sec-title">Schedule Your Dental Appointment</h2>
      <p class="sec-sub">Professional dental care with 21+ years of experience. Same-day appointments available.</p>
      <div class="divider"></div>
    </div>
  </div>
</section>

<!-- ── APPOINTMENT SECTION ───────────────────── -->
<section class="appointment-section" id="appointment">
  <div class="appointment-container">

    <div class="appointment-wrap">

      <!-- Left info -->
      <div class="appointment-info">
        <div class="sec-label">Get in Touch</div>
        <h2>Book an<br>Appointment</h2>
        <span class="italic">Please bring this prescription paper every time you visit!</span>
        <div class="appt-line"></div>
        <p>Fill in the form and our team will confirm your slot. Same-day and emergency appointments available. <strong>20% discount on all treatments</strong> — mention this when booking.</p>

        <div class="contact-row">
          <div class="c-icon"><i class="fas fa-phone"></i></div>
          <div>
            <strong>Call Now</strong><br>
            <a href="tel:9869331061" class="phone-link">9869331061</a><br>
            <a href="tel:9967967977" class="phone-link">9967967977</a>
          </div>
        </div>
        <div class="contact-row">
          <div class="c-icon"><i class="fas fa-clock"></i></div>
          <span>Mon–Sat: 9AM–2PM / 5PM–9:30PM<br>Sunday: As per Appointment</span>
        </div>
        <div class="contact-row">
          <div class="c-icon"><i class="fas fa-ambulance"></i></div>
          <span>24 Hrs Emergency Available</span>
        </div>
      </div>

      <!-- Right form -->
      <div class="appointment-form">
        @if ($errors->any())
          <div class="error-summary">
            <h4>Please fix the following errors:</h4>
            <ul>
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form id="appointmentForm" action="{{ route('appointments.store') }}" method="POST">

<!-- <form id="appointmentForm" action="{{ route('appointments.store') }}" method="POST"> -->
        <!-- <form action="{{ route('appointments.store') }}" method="POST"> -->
          @csrf
          
          <!-- Personal Information Section -->
          <div class="form-section">
            <h3><i class="fas fa-user"></i> Personal Information</h3>
            <div class="form-grid">
              <div class="f-group">
                <label for="first_name">First Name *</label>
                <input type="text" id="first_name" name="first_name" class="input-field" required value="{{ old('first_name') }}" placeholder="Enter your first name">
                <div id="first_name_validation" class="validation-message"></div>
                @error('first_name')
                  <span class="validation-message error">{{ $message }}</span>
                @enderror
              </div>
              <div class="f-group">
                <label for="last_name">Last Name *</label>
                <input type="text" id="last_name" name="last_name" class="input-field" required value="{{ old('last_name') }}" placeholder="Enter your last name">
                <div id="last_name_validation" class="validation-message"></div>
                @error('last_name')
                  <span class="validation-message error">{{ $message }}</span>
                @enderror
              </div>
              <div class="f-group">
                <label for="phone">Phone Number *</label>
                <input type="tel" id="phone" name="phone" class="input-field" required value="{{ old('phone') }}" placeholder="10-digit mobile number" pattern="[6-9][0-9]{9}" maxlength="10">
                <div id="phone_validation" class="validation-message"></div>
                @error('phone')
                  <span class="validation-message error">{{ $message }}</span>
                @enderror
              </div>
              <div class="f-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" class="input-field" required value="{{ old('email') }}" placeholder="your.email@example.com">
                <div id="email_validation" class="validation-message"></div>
                @error('email')
                  <span class="validation-message error">{{ $message }}</span>
                @enderror
              </div>
              <div class="f-group">
                <label for="age">Age *</label>
                <input type="number" id="age" name="age" class="input-field" required value="{{ old('age') }}" min="1" max="120" placeholder="Enter your age">
                @error('age')
                  <span class="error-message">{{ $message }}</span>
                @enderror
              </div>
              <div class="f-group">
                <label for="gender">Gender *</label>
                <select id="gender" name="gender" class="input-field" required>
                  <option value="">Select gender</option>
                  <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                  <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                  <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                </select>
                @error('gender')
                  <span class="error-message">{{ $message }}</span>
                @enderror
              </div>
            </div>
          </div>

          <!-- Appointment Details Section -->
          <div class="form-section">
            <h3><i class="fas fa-calendar"></i> Appointment Details</h3>
            <div class="form-grid">
              <div class="f-group">
                <label for="preferred_date">Preferred Date *</label>
                <input type="date" id="preferred_date" name="preferred_date" class="input-field" required value="{{ old('preferred_date') }}" min="{{ date('Y-m-d') }}">
                @error('preferred_date')
                  <span class="error-message">{{ $message }}</span>
                @enderror
              </div>
              <div class="f-group">
                <label for="preferred_time_slot">Preferred Time Slot *</label>
                <select id="preferred_time_slot" name="preferred_time_slot" class="input-field" required>
                  <option value="">Select time slot</option>
                  <option value="Morning 9:00 AM - 11:00 AM" {{ old('preferred_time_slot') == 'Morning 9:00 AM - 11:00 AM' ? 'selected' : '' }}>Morning 9:00 AM - 11:00 AM</option>
                  <option value="Morning 11:00 AM - 1:00 PM" {{ old('preferred_time_slot') == 'Morning 11:00 AM - 1:00 PM' ? 'selected' : '' }}>Morning 11:00 AM - 1:00 PM</option>
                  <option value="Evening 5:00 PM - 7:00 PM" {{ old('preferred_time_slot') == 'Evening 5:00 PM - 7:00 PM' ? 'selected' : '' }}>Evening 5:00 PM - 7:00 PM</option>
                  <option value="Evening 7:00 PM - 9:00 PM" {{ old('preferred_time_slot') == 'Evening 7:00 PM - 9:00 PM' ? 'selected' : '' }}>Evening 7:00 PM - 9:00 PM</option>
                </select>
                @error('preferred_time_slot')
                  <span class="error-message">{{ $message }}</span>
                @enderror
              </div>
              <div class="f-group">
                <label for="appointment_type">Appointment Type *</label>
                <select id="appointment_type" name="appointment_type" class="input-field" required>
                  <option value="">Select type</option>
                  <option value="consultation" {{ old('appointment_type') == 'consultation' ? 'selected' : '' }}>General Consultation</option>
                  <option value="cleaning" {{ old('appointment_type') == 'cleaning' ? 'selected' : '' }}>Cleaning & Polishing</option>
                  <option value="implant" {{ old('appointment_type') == 'implant' ? 'selected' : '' }}>Dental Implants</option>
                  <option value="root_canal" {{ old('appointment_type') == 'root_canal' ? 'selected' : '' }}>Root Canal Treatment</option>
                  <option value="orthodontics" {{ old('appointment_type') == 'orthodontics' ? 'selected' : '' }}>Orthodontics/Braces</option>
                  <option value="cosmetic" {{ old('appointment_type') == 'cosmetic' ? 'selected' : '' }}>Cosmetic Dentistry</option>
                  <option value="emergency" {{ old('appointment_type') == 'emergency' ? 'selected' : '' }}>Emergency</option>
                  <option value="other" {{ old('appointment_type') == 'other' ? 'selected' : '' }}>Other</option>
                </select>
                @error('appointment_type')
                  <span class="error-message">{{ $message }}</span>
                @enderror
              </div>
              <div class="f-group">
                <label for="urgency">Urgency Level *</label>
                <select id="urgency" name="urgency" class="input-field" required>
                  <option value="">Select urgency</option>
                  <option value="routine" {{ old('urgency') == 'routine' ? 'selected' : '' }}>Routine Check-up</option>
                  <option value="urgent" {{ old('urgency') == 'urgent' ? 'selected' : '' }}>Urgent (within 3 days)</option>
                  <option value="emergency" {{ old('urgency') == 'emergency' ? 'selected' : '' }}>Emergency (same day)</option>
                </select>
                @error('urgency')
                  <span class="error-message">{{ $message }}</span>
                @enderror
              </div>
            </div>
          </div>

          <!-- Additional Information Section -->
          <div class="form-section">
            <h3><i class="fas fa-comment"></i> Additional Information</h3>
            <div class="form-grid">
              <div class="f-group span2">
                <label for="message">Message / Reason for Visit</label>
                <textarea id="message" name="message" class="input-field" rows="4" placeholder="Please describe your dental problem or reason for appointment...">{{ old('message') }}</textarea>
                @error('message')
                  <span class="error-message">{{ $message }}</span>
                @enderror
              </div>
            </div>
          </div>
        
          <div class="f-group span2">
            <button type="submit" class="submit-btn"><i class="fas fa-paper-plane"></i> Submit Appointment Request</button>
          </div>
        </form>
      </div>

    </div>
  </div>
</section>

<style>
.form-section {
  margin-bottom: 30px;
  padding: 20px;
  background: rgba(255, 255, 255, 0.05);
  border-radius: 8px;
}

.form-section h3 {
  color: var(--blue);
  margin-bottom: 20px;
  font-size: 18px;
  font-weight: 700;
  display: flex;
  align-items: center;
  gap: 10px;
}

.form-section h3 i {
  font-size: 16px;
}

.error-message {
  color: #dc3545;
  font-size: 12px;
  margin-top: 5px;
  display: block;
}

/* Validation States */
.input-field {
  transition: border-color 0.3s ease;
}

.input-field.error {
  border-color: #dc3545 !important;
  border-width: 2px;
}

.input-field.warning {
  border-color: #856404 !important;
  border-width: 2px;
}

.input-field.success {
  border-color: #28a745 !important;
  border-width: 2px;
}

.validation-message {
  font-size: 12px;
  margin-top: 5px;
  display: block;
  font-weight: 500;
}

.validation-message.error {
  color: #dc3545;
}

.validation-message.warning {
  color: #856404;
}

.validation-message.success {
  color: #28a745;
}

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

.checkbox-group {
  display: flex;
  align-items: flex-start;
  gap: 10px;
}

.checkbox-wrapper {
  position: relative;
  margin-top: 5px;
}

.checkbox-wrapper input[type="checkbox"] {
  position: absolute;
  opacity: 0;
}

.check-custom {
  width: 20px;
  height: 20px;
  border: 2px solid var(--blue);
  border-radius: 4px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all 0.3s;
}

.checkbox-wrapper input[type="checkbox"]:checked + .check-custom {
  background: var(--blue);
}

.checkbox-wrapper input[type="checkbox"]:checked + .check-custom::after {
  content: '✓';
  color: white;
  font-size: 12px;
}

.checkbox-group label {
  flex: 1;
  line-height: 1.5;
  cursor: pointer;
}

.checkbox-group label a {
  color: var(--blue);
  text-decoration: underline;
}

.checkbox-group label a:hover {
  color: var(--blue-dark);
}
</style>

<script>
document.getElementById('appointmentForm').addEventListener('submit', function(e) {
  e.preventDefault();
  
  const form = this;
  const formData = new FormData(form);
  const submitBtn = form.querySelector('button[type="submit"]');
  const originalText = submitBtn.innerHTML;
  
  submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
  submitBtn.disabled = true;
  
fetch(form.action, {
    method: 'POST',
    body: formData,
    headers: {
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
      'Accept': 'application/json',
      'X-Requested-With': 'XMLHttpRequest'
    }
  })
  .then(response => {
    console.log('STATUS:', response.status);
    console.log('HEADERS:', response.headers.get('content-type'));
    return response.text(); // text first to see raw response
  })
  .then(text => {
    console.log('RAW RESPONSE:', text);
    try {
      const data = JSON.parse(text);
      console.log('PARSED JSON:', data);
      if (data.success) {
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
        `;
        alertDiv.innerHTML = '✅ Form submitted successfully! We will contact you shortly.';
        document.body.appendChild(alertDiv);
        setTimeout(() => document.body.removeChild(alertDiv), 4000);
        form.reset();
        clearAllValidationStates();
      } else {
        const errors = data.errors ? data.errors.join('<br>') : 'Please fix the errors and try again.';
        const errorDiv = document.createElement('div');
        errorDiv.style.cssText = `
          position: fixed;
          top: 20px;
          left: 50%;
          transform: translateX(-50%);
          background: #dc3545;
          color: white;
          padding: 15px 30px;
          border-radius: 8px;
          font-size: 14px;
          font-weight: 600;
          z-index: 9999;
          box-shadow: 0 4px 12px rgba(0,0,0,0.3);
          max-width: 90%;
          text-align: center;
        `;
        errorDiv.innerHTML = '❌ ' + errors;
        document.body.appendChild(errorDiv);
        setTimeout(() => document.body.removeChild(errorDiv), 5000);
      }
    } catch(parseError) {
      console.error('JSON PARSE ERROR:', parseError);
      console.log('RESPONSE WAS NOT JSON - first 500 chars:', text.substring(0, 500));
    }
  })
  .catch(error => {
    console.error('FETCH ERROR:', error);
    alert('❌ An error occurred. Please try again.');
  })
  .finally(() => {
    submitBtn.innerHTML = originalText;
    submitBtn.disabled = false;
  });


  
//   fetch(form.action, {
//     method: 'POST',
//     body: formData,
//     headers: {
//       'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
//       'Accept': 'application/json',
//       'X-Requested-With': 'XMLHttpRequest'
//     }
//   })
//   .then(response => response.json())
//   .then(data => {
//     if (data.success) {
//       const alertDiv = document.createElement('div');
//       alertDiv.style.cssText = `
//         position: fixed;
//         top: 50%;
//         left: 50%;
//         transform: translate(-50%, -50%);
//         background: #28a745;
//         color: white;
//         padding: 20px 30px;
//         border-radius: 8px;
//         font-size: 16px;
//         font-weight: 600;
//         z-index: 9999;
//         box-shadow: 0 4px 12px rgba(0,0,0,0.3);
//       `;
//       alertDiv.innerHTML = '✅ Form submitted successfully! We will contact you shortly to confirm your appointment.';
//       document.body.appendChild(alertDiv);
//       setTimeout(() => document.body.removeChild(alertDiv), 4000);
//       form.reset();
//       clearAllValidationStates();
//     } else {
//       const errors = data.errors ? data.errors.join('<br>') : 'Please fix the errors and try again.';
//       const errorDiv = document.createElement('div');
//       errorDiv.style.cssText = `
//         position: fixed;
//         top: 20px;
//         left: 50%;
//         transform: translateX(-50%);
//         background: #dc3545;
//         color: white;
//         padding: 15px 30px;
//         border-radius: 8px;
//         font-size: 14px;
//         font-weight: 600;
//         z-index: 9999;
//         box-shadow: 0 4px 12px rgba(0,0,0,0.3);
//         max-width: 90%;
//         text-align: center;
//       `;
//       errorDiv.innerHTML = '❌ ' + errors;
//       document.body.appendChild(errorDiv);
//       setTimeout(() => document.body.removeChild(errorDiv), 5000);
//     }
//   })
//   .catch(error => {
//     console.error('Error:', error);
//     alert('❌ An error occurred. Please try again.');
//   })
//   .finally(() => {
//     submitBtn.innerHTML = originalText;
//     submitBtn.disabled = false;
//   });
// });

function clearAllValidationStates() {
  document.querySelectorAll('.input-field').forEach(field => {
    field.classList.remove('error', 'warning', 'success');
  });
  document.querySelectorAll('.validation-message').forEach(msg => {
    if (!msg.classList.contains('error')) {
      msg.textContent = '';
    }
  });
}

function showSuccessStates() {
  document.querySelectorAll('.input-field').forEach(field => {
    if (field.value.trim()) {
      field.classList.add('success');
      const validationDiv = document.getElementById(field.id + '_validation');
      if (validationDiv) {
        validationDiv.textContent = 'Woohoo!';
        validationDiv.className = 'validation-message success';
      }
    }
  });
}

document.getElementById('first_name').addEventListener('blur', function() { validateField(this, 'first_name'); });
document.getElementById('last_name').addEventListener('blur', function() { validateField(this, 'last_name'); });
document.getElementById('phone').addEventListener('blur', function() { validateField(this, 'phone'); });
document.getElementById('email').addEventListener('blur', function() { validateField(this, 'email'); });

function validateField(field, fieldName) {
  const validationDiv = document.getElementById(fieldName + '_validation');
  const value = field.value.trim();
  
  field.classList.remove('error', 'warning', 'success');
  if (validationDiv) validationDiv.className = 'validation-message';
  
  if (!value) {
    field.classList.add('error');
    if (validationDiv) { validationDiv.textContent = 'Please correct the error'; validationDiv.classList.add('error'); }
  } else if (fieldName === 'phone' && !/^[6-9][0-9]{9}$/.test(value)) {
    field.classList.add('error');
    if (validationDiv) { validationDiv.textContent = 'Please enter a valid 10-digit phone number'; validationDiv.classList.add('error'); }
  } else if (fieldName === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
    field.classList.add('error');
    if (validationDiv) { validationDiv.textContent = 'Please enter a valid email address'; validationDiv.classList.add('error'); }
  } else if (value.length < 2) {
    field.classList.add('warning');
    if (validationDiv) { validationDiv.textContent = 'Something may have gone wrong'; validationDiv.classList.add('warning'); }
  } else {
    field.classList.add('success');
    if (validationDiv) { validationDiv.textContent = 'Woohoo!'; validationDiv.className = 'validation-message success'; }
  }
}
</script>



<!-- <script>
document.getElementById('appointmentForm').addEventListener('submit', function(e) {
  e.preventDefault();
  
  const formData = new FormData(this);
  const submitBtn = this.querySelector('button[type="submit"]');
  const originalText = submitBtn.innerHTML;
  
  // Show loading state
  submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
  submitBtn.disabled = true;
  
  fetch(this.action, {
    method: 'POST',
    body: formData,
    headers: {
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
      // 'Accept': 'text/html'
      'Accept': 'application/json',
'X-Requested-With': 'XMLHttpRequest'
    }
  })
  .then(response => response.json())
.then(data => {
  if (data.success) 
  // .then(response => response.text())
  // .then(html => {
  //   // Parse HTML response
  //   const parser = new DOMParser();
  //   const doc = parser.parseFromString(html, 'text/html');
    
  //   // Check for success message
  //   const successAlert = doc.querySelector('.alert-success');
  //   if (successAlert)
      
      {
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
      alertDiv.innerHTML = '✅ Form submitted successfully! We will contact you shortly to confirm your appointment.';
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
      
      // Reset form and show success states
      this.reset();
      clearAllValidationStates();
      showSuccessStates();
    } 
    // else {
    //   // Show validation errors below fields
    //   const errorSummary = doc.querySelector('.error-summary');
    //   if (errorSummary) {
    //     // Copy error summary to current page
    //     const currentErrorSummary = document.querySelector('.error-summary');
    //     if (currentErrorSummary) {
    //       currentErrorSummary.remove();
    //     }
        
    //     const newErrorSummary = errorSummary.cloneNode(true);
    //     document.querySelector('.appt-form').insertBefore(newErrorSummary, document.querySelector('.appt-form form'));
        
    //     // Scroll to top of form
    //     document.querySelector('.appt-form').scrollIntoView({ behavior: 'smooth' });
    //   } else {
    //     // If no error summary found, reload page to show Laravel validation errors
    //     window.location.reload();
    //   }
    // }



    } else {
      const errors = data.errors ? data.errors.join('<br>') : 'Please fix the errors and try again.';
      const errorDiv = document.createElement('div');
      errorDiv.style.cssText = `
        position: fixed;
        top: 20px;
        left: 50%;
        transform: translateX(-50%);
        background: #dc3545;
        color: white;
        padding: 15px 30px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        z-index: 9999;
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        max-width: 90%;
        text-align: center;
      `;
      errorDiv.innerHTML = '❌ ' + errors;
      document.body.appendChild(errorDiv);
      setTimeout(() => document.body.removeChild(errorDiv), 5000);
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

// Real-time validation functions
function clearAllValidationStates() {
  document.querySelectorAll('.input-field').forEach(field => {
    field.classList.remove('error', 'warning', 'success');
  });
  document.querySelectorAll('.validation-message').forEach(msg => {
    if (!msg.classList.contains('error')) {
      msg.textContent = '';
    }
  });
}

function showSuccessStates() {
  document.querySelectorAll('.input-field').forEach(field => {
    if (field.value.trim()) {
      field.classList.add('success');
      const validationDiv = document.getElementById(field.id + '_validation');
      if (validationDiv) {
        validationDiv.textContent = 'Woohoo!';
        validationDiv.className = 'validation-message success';
      }
    }
  });
}

// Add real-time validation listeners
document.getElementById('first_name').addEventListener('blur', function() {
  validateField(this, 'first_name');
});

document.getElementById('last_name').addEventListener('blur', function() {
  validateField(this, 'last_name');
});

document.getElementById('phone').addEventListener('blur', function() {
  validateField(this, 'phone');
});

document.getElementById('email').addEventListener('blur', function() {
  validateField(this, 'email');
});

function validateField(field, fieldName) {
  const validationDiv = document.getElementById(fieldName + '_validation');
  const value = field.value.trim();
  
  // Clear previous states
  field.classList.remove('error', 'warning', 'success');
  if (validationDiv) {
    validationDiv.className = 'validation-message';
  }
  
  if (!value) {
    field.classList.add('error');
    if (validationDiv) {
      validationDiv.textContent = 'Please correct the error';
      validationDiv.classList.add('error');
    }
  } else if (fieldName === 'phone' && !/^[6-9][0-9]{9}$/.test(value)) {
    field.classList.add('error');
    if (validationDiv) {
      validationDiv.textContent = 'Please enter a valid 10-digit phone number';
      validationDiv.classList.add('error');
    }
  } else if (fieldName === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
    field.classList.add('error');
    if (validationDiv) {
      validationDiv.textContent = 'Please enter a valid email address';
      validationDiv.classList.add('error');
    }
  } else if (value.length < 2) {
    field.classList.add('warning');
    if (validationDiv) {
      validationDiv.textContent = 'Something may have gone wrong';
      validationDiv.classList.add('warning');
    }
  } else {
    field.classList.add('success');
    if (validationDiv) {
      validationDiv.textContent = 'Woohoo!';
      validationDiv.classList.add('success');
    }
  }
}
</script> -->

@endsection
