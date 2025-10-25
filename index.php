<?php
// index.php - modern appointment form with Bootstrap
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Book an Appointment</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css">
  <style>
    body {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
    }
    
    .card {
      border-radius: 20px;
      border: none;
      box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    }
    
    .card-header {
      background: linear-gradient(135deg, #6366f1 0%, #ec4899 100%);
      color: white;
      border-radius: 20px 20px 0 0 !important;
      border: none;
    }
    
    .form-control:focus, .form-select:focus {
      border-color: #6366f1;
      box-shadow: 0 0 0 0.25rem rgba(99, 102, 241, 0.25);
    }
    
    .btn-primary {
      background: linear-gradient(135deg, #6366f1 0%, #ec4899 100%);
      border: none;
      padding: 12px 30px;
      font-weight: 600;
    }
    
    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(99, 102, 241, 0.4);
    }
    
    .input-group-text {
      background-color: #f8f9fa;
      border-right: none;
    }
    
    .input-group .form-control {
      border-left: none;
    }
    
    .input-group:focus-within .input-group-text {
      border-color: #6366f1;
    }
    
    .feature-badge {
      background: linear-gradient(135deg, rgba(99, 102, 241, 0.1) 0%, rgba(236, 72, 153, 0.1) 100%);
      border-radius: 10px;
    }
  </style>
</head>
<body>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      
      <div class="card">
        <div class="card-header text-center py-4">
          <i class="bi bi-calendar-check fs-1"></i>
          <h2 class="mb-2 mt-3">Book Your Appointment</h2>
          <p class="mb-0">Schedule a meeting with us at your convenience</p>
        </div>
        
        <div class="card-body p-4 p-md-5">
          
          <!-- Feature Badges -->
          <div class="row g-3 mb-4">
            <div class="col-md-4">
              <div class="feature-badge text-center p-3">
                <i class="bi bi-clock-history text-primary fs-2"></i>
                <p class="mb-0 mt-2 small fw-semibold">Quick & Easy</p>
              </div>
            </div>
            <div class="col-md-4">
              <div class="feature-badge text-center p-3">
                <i class="bi bi-shield-check text-primary fs-2"></i>
                <p class="mb-0 mt-2 small fw-semibold">Secure</p>
              </div>
            </div>
            <div class="col-md-4">
              <div class="feature-badge text-center p-3">
                <i class="bi bi-envelope-check text-primary fs-2"></i>
                <p class="mb-0 mt-2 small fw-semibold">Instant Confirmation</p>
              </div>
            </div>
          </div>
          
          <form id="apptForm" action="send.php" method="post" novalidate>
            
            <!-- Full Name -->
            <div class="mb-3">
              <label for="full_name" class="form-label fw-semibold">
                <i class="bi bi-person-fill text-primary"></i> Full Name
              </label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <input type="text" class="form-control" id="full_name" name="full_name" 
                       placeholder="John Doe" required minlength="2">
                <div class="invalid-feedback">
                  Please enter your full name (at least 2 characters).
                </div>
              </div>
            </div>
            
            <!-- Email -->
            <div class="mb-3">
              <label for="email" class="form-label fw-semibold">
                <i class="bi bi-envelope-fill text-primary"></i> Email Address
              </label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" class="form-control" id="email" name="email" 
                       placeholder="john@example.com" required>
                <div class="invalid-feedback">
                  Please enter a valid email address.
                </div>
              </div>
            </div>
            
            <!-- Phone -->
            <div class="mb-3">
              <label for="phone" class="form-label fw-semibold">
                <i class="bi bi-telephone-fill text-primary"></i> Numéro de téléphone
              </label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                <input type="tel" class="form-control" id="phone" name="phone" 
                       placeholder="0000000000" pattern="^0[5-7][0-9]{8}$" required>
                <div class="invalid-feedback">
                  Veuillez entrer un numéro marocain valide (10 chiffres commençant par 06, 07 ou 05).
                </div>
              </div>
              <small class="text-muted">Format: 0000000000 (10 chiffres)</small>
            </div>
            
            <!-- CIN -->
            <div class="mb-3">
              <label for="cin" class="form-label fw-semibold">
                <i class="bi bi-card-text text-primary"></i> Numéro CIN
              </label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                <input type="text" class="form-control" id="cin" name="cin" 
                       placeholder="AB123456" pattern="^[A-Z]{1,2}[0-9]{5,7}$" required 
                       maxlength="9" style="text-transform: uppercase;">
                <div class="invalid-feedback">
                  Veuillez entrer un numéro CIN valide (ex: AB123456).
                </div>
              </div>
              <small class="text-muted">Format: 1-2 lettres suivies de 5-7 chiffres</small>
            </div>
            
            <!-- Date & Time -->
            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="date" class="form-label fw-semibold">
                  <i class="bi bi-calendar-fill text-primary"></i> Preferred Date
                </label>
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-calendar"></i></span>
                  <input type="date" class="form-control" id="date" name="date" required>
                  <div class="invalid-feedback">
                    Please select a date.
                  </div>
                </div>
              </div>
              
              <div class="col-md-6 mb-3">
                <label for="time" class="form-label fw-semibold">
                  <i class="bi bi-clock-fill text-primary"></i> Preferred Time
                </label>
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-clock"></i></span>
                  <input type="time" class="form-control" id="time" name="time" required>
                  <div class="invalid-feedback">
                    Please select a time.
                  </div>
                </div>
              </div>
            </div>
            
            <!-- Message -->
            <div class="mb-4">
              <label for="message" class="form-label fw-semibold">
                <i class="bi bi-chat-dots-fill text-primary"></i> Additional Notes 
                <span class="text-muted fw-normal">(Optional)</span>
              </label>
              <textarea class="form-control" id="message" name="message" rows="4" 
                        placeholder="Tell us anything we should know..."></textarea>
            </div>
            
            <!-- Submit Button -->
            <div class="d-grid">
              <button type="submit" class="btn btn-primary btn-lg">
                <i class="bi bi-check-circle me-2"></i>Confirm Appointment
              </button>
            </div>
          </form>
          
          <!-- Info Alert -->
          <div class="alert alert-info mt-4 d-flex align-items-start" role="alert">
            <i class="bi bi-info-circle-fill fs-5 me-3"></i>
            <div>
              <strong>Note:</strong> You will receive a confirmation email shortly after booking. 
              Please check your spam folder if you don't see it in your inbox.
            </div>
          </div>
          
        </div>
      </div>
      
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  // Set minimum date to today
  const dateInput = document.getElementById('date');
  const today = new Date().toISOString().split('T')[0];
  dateInput.setAttribute('min', today);
  
  // Bootstrap form validation
  const form = document.getElementById('apptForm');
  form.addEventListener('submit', function(e) {
    if (!form.checkValidity()) {
      e.preventDefault();
      e.stopPropagation();
    }
    form.classList.add('was-validated');
  }, false);
  
  // Moroccan phone number formatting (06/07/05 + 8 digits)
  const phoneInput = document.getElementById('phone');
  phoneInput.addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    // Limit to 10 digits
    if (value.length > 10) {
      value = value.slice(0, 10);
    }
    e.target.value = value;
  });
  
  // CIN formatting (uppercase)
  const cinInput = document.getElementById('cin');
  cinInput.addEventListener('input', function(e) {
    e.target.value = e.target.value.toUpperCase();
  });
});
</script>
</body>
</html>