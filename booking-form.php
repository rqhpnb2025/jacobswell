<?php
/* Template Name: Booking Form Page */
/* Created By: Richard Hermogeno for REDEEM IT */
/* Creation Date: 19 July 2025 */
get_header(); ?>

<div class="container my-5">
  <h2 class="text-center mb-4">Book Now</h2>

  <form id="bookingForm" enctype="multipart/form-data">

    <!-- Fullname -->
    <div class="mb-3">
      <label for="fullname" class="form-label">Fullname <span class="text-danger">*</span></label>
      <input type="text" class="form-control" id="fullname" name="fullname" required>
    </div>

    <!-- Email -->
    <div class="mb-3">
      <label for="email" class="form-label">Email</label>
      <input type="email" class="form-control" id="email" name="email">
    </div>

    <!-- Contact Number -->
    <div class="mb-3">
      <label for="contact_number" class="form-label">Contact Number <span class="text-danger">*</span></label>
      <input type="tel" class="form-control" id="contact_number" name="contact_number" required>
    </div>

    <!-- Booking Type -->
    <div class="mb-3">
      <label for="booking_type" class="form-label">Booking Type <span class="text-danger">*</span></label>
      <select class="form-select" id="booking_type" name="booking_type" required>
        <option value="">Select Booking Type</option>
        <option value="room">Room</option>
        <option value="cottage">Cottage</option>
        <option value="amenity">Amenity</option>
      </select>
    </div>

    <!-- Room Section -->
    <div id="roomSection" class="d-none border p-3 rounded bg-light mb-3">
      <div class="mb-3">
        <label class="form-label">Check-In <span class="text-danger">*</span></label>
        <input type="text" id="checkin" name="checkin" class="form-control datepicker" autocomplete="off">
      </div>
      <div class="mb-3">
        <label class="form-label">Check-Out <span class="text-danger">*</span></label>
        <input type="text" id="checkout" name="checkout" class="form-control datepicker" autocomplete="off">
      </div>
      <div id="roomAvailabilityMsg" class="mb-3 text-info"></div>
      <div class="mb-3">
        <label class="form-label">Room Type <span class="text-danger">*</span></label>
        <select class="form-select" id="room_type" name="room_type">
          <option value="">Select Room Type</option>
          <option value="Couple Room (Aircon)" data-rate="1200">Couple Room (Aircon) - ₱1,200</option>
          <option value="Couple Room (Fan)" data-rate="800">Couple Room (Fan) - ₱800</option>
          <option value="Family Room" data-rate="4000">Family Room - ₱4,000</option>
        </select>
      </div>
      <div class="mb-3">
        <label>Number of Adults</label>
        <input type="number" min="0" class="form-control" id="num_adults" name="num_adults">
      </div>
      <div class="mb-3">
        <label>Number of Children (4-11 years old)</label>
        <input type="number" min="0" class="form-control" id="num_children" name="num_children">
      </div>
    </div>

    <!-- Cottage Section -->
    <div id="cottageSection" class="d-none border p-3 rounded bg-light mb-3">
      <div class="mb-3">
        <label class="form-label">Booking Date <span class="text-danger">*</span></label>
        <input type="text" id="cottage_date" name="cottage_date" class="form-control datepicker" autocomplete="off">
      </div>
      <div class="mb-3">
        <label class="form-label">Cottage Type <span class="text-danger">*</span></label>
        <select class="form-select" id="cottage_type" name="cottage_type">
          <option value="">Select Cottage Type</option>
          <option value="Basic" data-rate="400">Basic - ₱400</option>
          <option value="Barkada" data-rate="600">Barkada - ₱600</option>
          <option value="Family" data-rate="1000">Family - ₱1,000</option>
          <option value="Family Deluxe" data-rate="1200">Family Deluxe - ₱1,200</option>
        </select>
      </div>
      <div id="cottageAvailabilityMsg" class="mb-3 text-info"></div>
      <div class="mb-3">
        <label class="form-label">Availability Type</label>
        <select class="form-select" id="cottage_booking_type" name="cottage_booking_type">
          <option value="Day Tour">Day Tour: 8AM-5PM</option>
          <option value="Overnight">Overnight: 6PM-6AM</option>
        </select>
      </div>
      <div class="mb-3">
        <label>Number of Adults</label>
        <input type="number" min="0" class="form-control" id="cottage_num_adults" name="cottage_num_adults">
      </div>
      <div class="mb-3">
        <label>Number of Children (4-11 years old)</label>
        <input type="number" min="0" class="form-control" id="cottage_num_children" name="cottage_num_children">
      </div>
      <div class="text-muted mb-3">Children below 3 years old are free.</div>
    </div>

    <!-- Amenity Section -->
    <div id="amenitySection" class="d-none border p-3 rounded bg-light mb-3">
      <div class="mb-3">
        <label class="form-label">Choose Amenity <span class="text-danger">*</span></label>
        <div>
          <div class="form-check">
            <input class="form-check-input amenity-option" type="checkbox" value="Function Hall" data-rate="5000" id="amenity1">
            <label class="form-check-label" for="amenity1">Function Hall - ₱5,000</label>
          </div>
          <div class="form-check">
            <input class="form-check-input amenity-option" type="checkbox" value="Videoke" data-rate="700" id="amenity2">
            <label class="form-check-label" for="amenity2">Videoke - ₱700</label>
          </div>
        </div>
      </div>
    </div>

    <!-- Special Requests -->
    <div class="mb-3">
      <label class="form-label">Special Request/s</label>
      <textarea class="form-control" id="special_requests" name="special_requests" rows="3"></textarea>
    </div>

    <!-- Amount Summary -->
    <div class="mb-3">
      <label class="form-label">Total Amount:</label>
      <div id="totalAmount" class="fw-bold">₱0.00</div>
    </div>
    <div class="mb-3">
      <label class="form-label">LESS: 20% Downpayment (non-refundable):</label>
      <div id="downpaymentAmount" class="fw-bold">₱0.00</div>
    </div>
    <div class="mb-3">
      <label class="form-label">Amount To Pay at Check-In:</label>
      <div id="balanceAmount" class="fw-bold">₱0.00</div>
    </div>

    <!-- Upload Gcash Proof -->
    <div class="mb-3">
      <label class="form-label">Upload Gcash Proof</label>
      <input type="file" class="form-control" id="gcash_proof" name="gcash_proof" accept="image/*">
    </div>

    <!-- Data Privacy Agreement -->
    <div class="mb-3 form-check">
      <input type="checkbox" class="form-check-input" id="agree_terms">
      <label class="form-check-label" for="agree_terms">
        I agree to the <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal">Data Privacy & Terms</a>
      </label>
    </div>

    <button type="submit" id="submitBtn" class="btn btn-primary" disabled>Submit Booking</button>

  </form>
</div>

<!-- Terms Modal -->
<div class="modal fade" id="termsModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Data Privacy & Terms</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>Your detailed terms and privacy policy go here...</p>
      </div>
    </div>
  </div>
</div>

<!-- Terms Modal -->
<div class="modal fade" id="termsModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Data Privacy & Terms</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>Your detailed terms and privacy policy go here...</p>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

  const bookingType = document.getElementById('booking_type');
  const roomSection = document.getElementById('roomSection');
  const cottageSection = document.getElementById('cottageSection');
  const amenitySection = document.getElementById('amenitySection');

  const totalAmountEl = document.getElementById('totalAmount');
  const downpaymentAmountEl = document.getElementById('downpaymentAmount');
  const balanceAmountEl = document.getElementById('balanceAmount');

  const bookingForm = document.getElementById('bookingForm');
  const submitBtn = document.getElementById('submitBtn');
  const agreeTerms = document.getElementById('agree_terms');
  
  if (window.location.hash === '#home') {
      window.location.href = '/jacobswell/';
  }

  if (!bookingForm || !bookingType) {
    console.warn('Booking form or booking type not found. JS halted.');
    return;
  }

  function calculateTotal() {
    let total = 0;

    if (bookingType.value === 'room') {
      const roomType = document.getElementById('room_type')?.value || '';
      const adults = parseInt(document.getElementById('num_adults')?.value) || 0;
      const children = parseInt(document.getElementById('num_children')?.value) || 0;
      let roomRate = 0;

      if (roomType === 'Couple Room (Aircon)') roomRate = 1200;
      else if (roomType === 'Couple Room (Fan)') roomRate = 800;
      else if (roomType === 'Family Room') roomRate = 4000;

      let extraPersons = (adults + children) - 3;
      if (extraPersons > 0) total += extraPersons * 150;

      total += roomRate;

    } else if (bookingType.value === 'cottage') {
      const cottageType = document.getElementById('cottage_type')?.value || '';
      const adults = parseInt(document.getElementById('cottage_num_adults')?.value) || 0;
      const children = parseInt(document.getElementById('cottage_num_children')?.value) || 0;
      const bookingMode = document.getElementById('cottage_booking_type')?.value || '';

      let cottageRate = 0;
      if (cottageType === 'Basic') cottageRate = 400;
      else if (cottageType === 'Barkada') cottageRate = 600;
      else if (cottageType === 'Family') cottageRate = 1000;
      else if (cottageType === 'Family Deluxe') cottageRate = 1200;

      total += cottageRate;

      if (bookingMode === 'Day Tour') {
        total += (adults * 60) + (children * 50);
      } else if (bookingMode === 'Overnight') {
        total += (adults * 150) + (children * 100);
      }

    } else if (bookingType.value === 'amenity') {
      const amenities = document.querySelectorAll('.amenity-option:checked');
      amenities.forEach(item => {
        const rate = parseFloat(item.getAttribute('data-rate')) || 0;
        total += rate;
      });
    }

    const downpayment = total * 0.20;
    const balance = total - downpayment;

    totalAmountEl.textContent = '₱' + total.toLocaleString();
    downpaymentAmountEl.textContent = '₱' + downpayment.toLocaleString();
    balanceAmountEl.textContent = '₱' + balance.toLocaleString();
  }

  function checkRoomAvailability() {
    const checkin = document.getElementById('checkin')?.value;
    const checkout = document.getElementById('checkout')?.value;
    const roomType = document.getElementById('room_type')?.value;
    const msgDiv = document.getElementById('roomAvailabilityMsg');

    if (checkin && checkout && roomType) {
        msgDiv.textContent = 'Checking availability...';

        fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({
                action: 'check_availability',
                booking_type: 'room',
                item_name: roomType,
                date_from: checkin,
                date_to: checkout
            })
        })
        .then(res => res.text())
        .then(text => {
            try {
                const data = JSON.parse(text);

                if (data.success && data.data) {
                    msgDiv.textContent = data.data.available ? 'Available' : 'Not Available';
                } else if (data.data?.message) {
                    msgDiv.textContent = data.data.message;
                } else {
                    msgDiv.textContent = 'Could not check availability.';
                }
            } catch (e) {
                console.error('Invalid JSON response from server:', text);
                msgDiv.textContent = 'Server error. Please contact admin.';
            }
        })
        .catch(err => {
            console.error('Fetch error:', err);
            msgDiv.textContent = 'Network error while checking availability.';
        });
    }
}

  function checkCottageAvailability() {
    const bookingDate = document.getElementById('cottage_date')?.value;
    const cottageType = document.getElementById('cottage_type')?.value;
    const msgDiv = document.getElementById('cottageAvailabilityMsg');

    if (bookingDate && cottageType) {
        msgDiv.textContent = 'Checking availability...';

        fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({
                action: 'check_availability',
                booking_type: 'cottage',
                item_name: cottageType,
                date_from: bookingDate,
                date_to: bookingDate
            })
        })
        .then(res => res.text())
        .then(text => {
            try {
                const data = JSON.parse(text);

                if (data.success && data.data) {
                    msgDiv.textContent = data.data.available ? 'Available' : 'Not Available';
                } else if (data.data?.message) {
                    msgDiv.textContent = data.data.message;
                } else {
                    msgDiv.textContent = 'Could not check availability.';
                }
            } catch (e) {
                console.error('Invalid JSON response from server:', text);
                msgDiv.textContent = 'Server error. Please contact admin.';
            }
        })
        .catch(err => {
            console.error('Fetch error:', err);
            msgDiv.textContent = 'Network error while checking availability.';
        });
    }
}

  bookingType.addEventListener('change', function () {
    roomSection?.classList.add('d-none');
    cottageSection?.classList.add('d-none');
    amenitySection?.classList.add('d-none');

    if (this.value === 'room') roomSection?.classList.remove('d-none');
    else if (this.value === 'cottage') cottageSection?.classList.remove('d-none');
    else if (this.value === 'amenity') amenitySection?.classList.remove('d-none');

    calculateTotal();
  });

  bookingType.dispatchEvent(new Event('change'));

  const watchedInputs = [
    'room_type', 'num_adults', 'num_children',
    'cottage_type', 'cottage_booking_type', 'cottage_num_adults', 'cottage_num_children'
  ];

  watchedInputs.forEach(id => {
    const el = document.getElementById(id);
    if (el) el.addEventListener('change', calculateTotal);
  });

  document.querySelectorAll('.amenity-option').forEach(checkbox => {
    checkbox.addEventListener('change', calculateTotal);
  });

  document.getElementById('checkin')?.addEventListener('change', checkRoomAvailability);
  document.getElementById('checkout')?.addEventListener('change', checkRoomAvailability);
  document.getElementById('room_type')?.addEventListener('change', checkRoomAvailability);

  document.getElementById('cottage_date')?.addEventListener('change', checkCottageAvailability);
  document.getElementById('cottage_type')?.addEventListener('change', checkCottageAvailability);

  agreeTerms?.addEventListener('change', function () {
    submitBtn.disabled = !this.checked;
  });

  bookingForm.addEventListener('submit', function (e) {
    e.preventDefault();

    if (!agreeTerms?.checked) {
      alert('Please agree to the Data Privacy & Terms before submitting.');
      return;
    }

    submitBtn.disabled = true;
    submitBtn.textContent = 'Submitting...';

    const formData = new FormData(bookingForm);

    formData.append('totalAmount', totalAmountEl.textContent.replace(/[^0-9.]/g, ''));
    formData.append('downpaymentAmount', downpaymentAmountEl.textContent.replace(/[^0-9.]/g, ''));
    formData.append('balanceAmount', balanceAmountEl.textContent.replace(/[^0-9.]/g, ''));

    formData.append('action', 'submit_booking');

    fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
      method: 'POST',
      body: formData
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        alert('Booking submitted successfully!');
        bookingForm.reset();
        submitBtn.disabled = true;
        submitBtn.textContent = 'Submit Booking';
        totalAmountEl.textContent = '₱0.00';
        downpaymentAmountEl.textContent = '₱0.00';
        balanceAmountEl.textContent = '₱0.00';
        bookingType.dispatchEvent(new Event('change'));
      } else {
        alert(data.message || 'Submission failed. Please try again.');
        submitBtn.disabled = false;
        submitBtn.textContent = 'Submit Booking';
      }
    })
    .catch(() => {
      alert('An error occurred. Please try again.');
      submitBtn.disabled = false;
      submitBtn.textContent = 'Submit Booking';
    });

  });

});

document.addEventListener('DOMContentLoaded', function () {
  if (typeof flatpickr !== 'undefined') {
    flatpickr('.datepicker', {
      altInput: true,
      altFormat: "F j, Y",
      dateFormat: "Y-m-d",
      minDate: "today"
    });
  } else {
    console.error('Flatpickr not loaded.');
  }
});
</script>


<?php get_footer(); ?>