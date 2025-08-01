<?php wp_footer(); ?>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const buttons = document.querySelectorAll('.btn-view-details');
    const modals = document.querySelectorAll('.room-modal');
    const closeButtons = document.querySelectorAll('.close-modal');

    buttons.forEach(btn => {
      btn.addEventListener('click', function () {
        const targetId = this.getAttribute('data-target');
        document.getElementById(targetId).classList.add('active');
      });
    });

    closeButtons.forEach(btn => {
      btn.addEventListener('click', function () {
        this.closest('.room-modal').classList.remove('active');
      });
    });

    // Close modal when clicking outside content
    modals.forEach(modal => {
      modal.addEventListener('click', function (e) {
        if (e.target === modal) {
          modal.classList.remove('active');
        }
      });
    });
  });
</script>
<!-- Load Google reCAPTCHA -->

<!-- <script src="https://www.google.com/recaptcha/api.js" async defer></script> -->

<script> 
document.getElementById('contactForm').addEventListener('submit', function(e) {
  e.preventDefault();

  const form = e.target;
  const formData = new FormData(form);

  fetch('<?php echo admin_url("admin-ajax.php"); ?>', {
    method: 'POST',
    body: new URLSearchParams({
      action: 'jacobswell_submit_inquiry',
      fullname: formData.get('fullname'),
      email: formData.get('email'),
      phone: formData.get('phone'),
      message: formData.get('message')
    })
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      document.getElementById('successModal').style.display = 'flex';
      form.reset();
    } else {
      alert("Error: " + data.data);
    }
  })
  .catch(err => {
    alert("Submission failed.");
    console.error(err);
  });
});


// Modal Close
document.querySelector('.close-button').onclick = function() {
  document.getElementById('successModal').style.display = 'none';
};

// Close modal when clicking outside
window.onclick = function(event) {
  const modal = document.getElementById('successModal');
  if (event.target === modal) {
    modal.style.display = "none";
  }
};
</script>

<!-- Booking Modal -->
<div id="bookingModal" class="booking-modal" style="display:none;">
  <div class="booking-modal-content">
    <span class="close-booking" style="cursor:pointer;float:right;>&times;</span>
    <h2 style="margin-top: 0; margin-bottom: 20px; font-size: 24px; font-weight: 700;">When Can We Expect You?</h2>
    <form>
      <label>Full Name:</label><input type="text" />
      <label>Check-in Date:</label><input type="text" id="checkin" />
      <label>Check-out Date:</label><input type="text" id="checkout" />
    </form>
  </div>
</div>
<script>
document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("bookingForm");

  form.addEventListener("submit", function (e) {
    e.preventDefault();

    const formData = new FormData(form);

    fetch("<?php echo get_template_directory_uri(); ?>/book-room.php", {
      method: "POST",
      body: formData
    })
    .then(res => res.json())
    .then(data => {
      if (data.status === "success") {
        alert("Booking submitted successfully!");
        form.reset();
        document.getElementById("bookingModal").style.display = "none";
      } else {
        alert("Error: " + data.message);
      }
    })
    .catch(err => {
      alert("Unexpected error occurred.");
      console.error(err);
    });
  });
});
</script>

<div id="privacyModal" class="privacy-modal" style="display:none;">
  <div class="privacy-modal-content">
    <span class="close-privacy" style="float:right;cursor:pointer;">&times;</span>
    <h3>Jacob's Well Resort Data Privacy & Terms</h3>
    <p>
      Your personal data will be collected and stored securely for the purpose of processing your booking inquiry.
      We will not share your information with third parties except as required by law.
    </p>
    <p>
      By agreeing, you consent to the collection, use, and retention of your data for communication and booking coordination.
    </p>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const modal = document.getElementById("privacyModal");
  const openBtn = document.getElementById("openPrivacyModal");
  const closeBtn = document.querySelector(".close-privacy");

  openBtn.addEventListener("click", function (e) {
    e.preventDefault();
    modal.style.display = "block";
  });

  closeBtn.addEventListener("click", function () {
    modal.style.display = "none";
  });

  window.addEventListener("click", function (e) {
    if (e.target === modal) {
      modal.style.display = "none";
    }
  });
});
</script>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const toggle = document.getElementById("navToggle");
    const menu = document.getElementById("mainNav");

    if (toggle && menu) {
      toggle.addEventListener("click", function () {
        menu.classList.toggle("show");
      });
    }
  });
</script>

</body>
</html>
