<?php get_header(); ?>

<!-- Section 1: Hero Banner -->
<section id="home" class="hero-banner">
  <div class="hero-overlay"></div>

  <div class="hero-content">
    <h1 class="hero-headline"><?php echo esc_html(get_option('jacobswell_hero_title', 'Discover Tranquility & Serenity')); ?></h1>
    <p class="hero-subtext"><?php echo esc_html(get_option('jacobswell_hero_subtext', 'Nature. Nurture. Together.')); ?></p>
    <a href="<?php echo site_url('/book-now'); ?>" class="hero-button" id="bookNowBtn">Book Now</a>
  </div>


	
	</div>
   </div>


  <!-- Scroll Indicator -->
  <div class="scroll-indicator">
	<a href="#about" class="scroll-indicator">
		<div class="mouse">
		<div class="wheel"></div>
		</a>
  </div>
  </div>
</section>

<!-- Section 2: About Jacob's Well -->
<section id="about" class="section-about">
  <div class="container">
    <div class="about-content">
      <div class="about-image">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/about-resort.jpg" alt="About Jacob's Well Resort">
      </div>
      <div class="about-text">
        <h2>About Jacob’s Well</h2>
		<p class="section-subtext">
		  <?php echo esc_html(get_option('jacobswell_about_subtext', 'A serene escape into nature.')); ?>
		</p>

		<p class="section-description">
		  <?php echo nl2br(esc_html(get_option('jacobswell_about_description', 'Your story here...'))); ?>
		</p>
		<!--
        <p class="subtext">Where nature whispers serenity and time slows down.</p>
        <p class="description">
          Tucked between lush hills and natural springs, Jacob’s Well is your perfect escape from the noise of the city. From family bonding moments to soul-refreshing solitude, our sanctuary offers a place to breathe, bond, and be.
        </p>
		-->
      </div>
    </div>
  </div>
</section>

<!-- Section 3: Rooms & Rates -->
<section id="rooms" class="section-rooms">
  <div class="container">
    <div class="section-header">
      <h2>Rooms & Rates</h2>
      <p class="subtext">Check out our accommodations for your tranquil stay</p>
    </div>

    <div class="rooms-grid">
      <div class="room-card">
		  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/room1.jpg" alt="Deluxe Room">
		  <div class="room-info">
			<h3>Couple Room (Fan)</h3>
			<p>Perfect for couples seeking comfort and privacy.</p>
			<button class="btn-view-details" data-target="modal-deluxe">View More Details</button>
		  </div>
		</div>

		<!-- Modal: Deluxe Room -->
		<div id="modal-deluxe" class="room-modal">
		  <div class="modal-content">
			<span class="close-modal">&times;</span>
			<h3>Couple Room (Fan)</h3>
			<p>A cozy room designed for comfort and relaxation, equipped with a queen-size bed, private bath, and scenic views.</p>
			<ul>
			  <li>Rate: ₱800.00 per night</li>
			  <li>Max Occupancy: 2 pax</li>
			  
			</ul>
		  </div>
		</div>

      <div class="room-card">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/room2.jpg" alt="Family Room">
        <div class="room-info">
          <h3>Couple Room (Aircon)</h3>
          <p>Spacious setup ideal for families or groups.</p>
		  <button class="btn-view-details" data-target="modal-family">View More Details</button>
        </div>
      </div>
	  
	  <!-- Modal: Family Room -->
		<div id="modal-family" class="room-modal">
		  <div class="modal-content">
			<span class="close-modal">&times;</span>
			<h3>Couple Room (Aircon)</h3>
			<p>Step into a spacious retreat designed with togetherness in mind.</p>
			<ul>
			  <li>Rate: ₱1,000.00 per night</li>
			  <li>Max Occupancy: 2 adults</li>
			  
			</ul>
		  </div>
		</div>

      <div class="room-card">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/room3.jpg" alt="Cabana Suite">
        <div class="room-info">
          <h3>Family Room</h3>
          <p>Nature-inspired open layout with veranda views.</p>
		  <button class="btn-view-details" data-target="modal-cabana">View More Details</button>
        </div>
      </div>
	  
	  <!-- Modal: Cabana Room -->
		<div id="modal-cabana" class="room-modal">
		  <div class="modal-content">
			<span class="close-modal">&times;</span>
			<h3>Family Room</h3>
			<p>Designed for larger groups or those who simply crave more space, this tropical haven features elegant interiors, generous living areas, and seamless indoor-outdoor flow.</p>
			<ul>
			  <li>Rate: ₱4,000.00 per night</li>
			  <li>Max Occupancy: 10 pax</li>
			  
			</ul>
		  </div>
		</div>
    </div>
  </div>
</section>

<!-- Section 4: Resort Amenities -->
<section id="amenities" class="section-amenities">
  <div class="container">
    <div class="section-header">
      <h2>Resort Amenities</h2>
      <p class="subtext">Features and services available during your stay</p>
    </div>

    <div class="amenities-grid">
      <div class="amenity-card">
        <div class="amenity-icon">🏊</div>
        <h4>Swimming Pool</h4>
      </div>

      <div class="amenity-card">
        <div class="amenity-icon">🍽️</div>
        <h4>Dining Pavilion</h4>
      </div>

      <div class="amenity-card">
        <div class="amenity-icon">🔥</div>
        <h4>Bonfire Area</h4>
      </div>

      <div class="amenity-card">
        <div class="amenity-icon">🏐</div>
        <h4>Sports Court</h4>
      </div>

      <div class="amenity-card">
        <div class="amenity-icon">🛏️</div>
        <h4>Overnight Cottages</h4>
      </div>

      <div class="amenity-card">
        <div class="amenity-icon">📶</div>
        <h4>Wi-Fi Available</h4>
      </div>
    </div>
  </div>
</section>


<!-- Section 5: Resort Activities -->
<section id="activities" class="section-activities">
  <div class="container">
    <div class="section-header">
      <h2>Resort Activities</h2>
      <p class="subtext">Discover exciting experiences that await you at Jacob's Well</p>
    </div>

    <div class="activities-grid">
      <div class="activity-card" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/activity1.jpg');">
        <div class="activity-info">
          <h3>Weddings</h3>
        </div>
      </div>

      <div class="activity-card" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/activity2.jpg');">
        <div class="activity-info">
          <h3>Team-Building</h3>
        </div>
      </div>

      <div class="activity-card" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/activity3.jpg');">
        <div class="activity-info">
          <h3>Day Tour</h3>
        </div>
      </div>
    </div>

    <div class="event-cta">
      <a href="#contact" class="btn-book-event">Book an Event</a>
    </div>
  </div>
</section>

<!-- Section 6: Photo Gallery -->
<section id="gallery" class="section-gallery">
  <div class="container">
    <div class="section-header">
      <h2>Photo Gallery</h2>
    </div>

    <div class="glide">
      <div class="glide__track" data-glide-el="track">
        <ul class="glide__slides">
          <li class="glide__slide">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/gallery1.jpg" alt="Gallery Photo 1">
          </li>
          <li class="glide__slide">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/gallery2.jpg" alt="Gallery Photo 2">
          </li>
          <li class="glide__slide">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/gallery3.jpg" alt="Gallery Photo 3">
          </li>
        </ul>
      </div>
    </div>

  </div>
</section>

<!-- Section 7: Contact Us -->
<section id="contact" class="section-contact">
  <div class="container">
    <div class="section-header">
      <h2>Contact Us</h2>
      <p class="subtext">Have questions or ready to book your stay? Reach out to us!</p>
    </div>

    <div class="contact-grid">
      <!-- Left: Info & Map -->
      <div class="contact-info">
		<p><strong>Phone:</strong> <?php echo esc_html(get_option('jacobswell_contact_phone', '09xx-xxx-xxxx')); ?></p>
		<p><strong>Email:</strong> <?php echo esc_html(get_option('jacobswell_contact_email', 'your@email.com')); ?></p>
		<p><strong>Address:</strong> <?php echo esc_html(get_option('jacobswell_contact_address', 'Sitio Saligsig, Magsikap, Rizal')); ?></p>

        <div class="map-container">
          <!-- Google Map Embed -->
		 
		<?php
			$coords = get_option('jacobswell_map_coords', '12.6010124,121.4096713'); // default coords
			$map_url = "https://maps.google.com/maps?q=" . urlencode($coords) . "&t=&z=15&ie=UTF8&iwloc=&output=embed";
		?>

		<iframe
		  src="<?php echo esc_url($map_url); ?>"
		  width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
		</iframe>


        </div>
      </div>

      <!-- Right: Contact Form -->
      <div class="contact-form">
        <!-- Contact Form -->
			<form method="post" id="contactForm">
			  <input type="text" name="fullname" placeholder="Full Name" required>
			  <input type="email" name="email" placeholder="Email" required>
			  <input type="tel" name="phone" placeholder="Phone Number" required>
			  <textarea name="message" placeholder="Your Message" required></textarea>
			  
			  <div align="center" class="form-group">
				  <input type="checkbox" id="consent" name="consent" required>
				  <label class="consent" for="consent">
					I agree to the <a href="#" id="openPrivacyModal">Data Privacy and Terms</a>
				  </label>
			</div>

				
			  <!-- Google reCAPTCHA v2 -->
			  <!-- <div align="center" class="g-recaptcha" data-sitekey="6LcPWnsrAAAAAFg2rHHEapi72ibOB69wvoYpEMkx"></div> -->

			  <p align="center"><button type="submit" id="submitBtn">Send Message</button></p>
			</form>
		<!-- Success Modal -->
		<div id="successModal" class="modal">
		  <div class="modal-content">
			<span class="close-button">&times;</span>
			<h3>Thank you!</h3>
			<p>Your message has been sent. We’ll be in touch soon. Click anywhere to close this note.</p>
		  </div>
		</div>


      </div>
    </div>
  </div>
</section>

<!-- Section 8: Footer -->
<footer class="site-footer">
  <div class="container footer-grid">
    
    <!-- Left: Logo & Tagline -->
    <div class="footer-col">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo-footer.fw.png" alt="Jacob's Well Logo" class="footer-logo">
      <p class="footer-tagline">Your haven of tranquility in Occidental Mindoro.</p>
    </div>

    <!-- Middle: Quick Links -->
    <div class="footer-col">
      <h4>Quick Links</h4>
      <ul class="footer-links">
        <li><a href="#hero">Home</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#rooms">Rooms & Rates</a></li>
        <li><a href="#amenities">Amenities</a></li>
        <li><a href="#activities">Activities</a></li>
        <li><a href="#gallery">Gallery</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </div>

    <!-- Right: Contact & Social -->
    <div class="footer-col">
      <h4>Get in Touch</h4>
      <p>📍 Sitio Saligsig, Magsikap, Rizal, Philippines, 5103</p>
      <p>📞 0968 856 6991</p>
      <p>📧 info@jacobswell.com</p>
      <div class="footer-social">
        <a href="https://www.facebook.com/JacobsWellResort" target="_blank" aria-label="Facebook">🌐</a>
        <a href="#" target="_blank" aria-label="Instagram">📸</a>
        <a href="#" target="_blank" aria-label="YouTube">▶️</a>
      </div>
    </div>

  </div>

  <div class="footer-bottom">
    <p>&copy; <?php echo date('Y'); ?> Jacob's Well Resort. All rights reserved.</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
flatpickr("#checkin", {
  altInput: true,
  altFormat: "F j, Y",
  dateFormat: "Y-m-d",
  minDate: "today"
});

flatpickr("#checkout", {
  altInput: true,
  altFormat: "F j, Y",
  dateFormat: "Y-m-d",
  minDate: "today"
});
</script>
<!--
<script>
document.addEventListener('DOMContentLoaded', function () {
  const contactForm = document.getElementById('contactForm');
  const successModal = document.getElementById('successModal');
  const closeButton = document.querySelector('.close-button');

  // Keep modal hidden initially using JS
  successModal.style.display = 'none';

  function showModal() {
    successModal.style.display = 'flex';
  }

  function hideModal() {
    successModal.style.display = 'none';
  }

  closeButton.addEventListener('click', hideModal);

  contactForm.addEventListener('submit', function (e) {
    e.preventDefault();

    const formData = new FormData(contactForm);
    formData.append('action', 'jacobswell_submit_inquiry');

    fetch(' echo admin_url('admin-ajax.php'); ?>', {
      method: 'POST',
      body: formData
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        contactForm.reset();
        showModal();
      } else {
        alert('Failed to submit. Please try again.');
      }
    })
    .catch(() => {
      alert('Unexpected error. Please try again.');
    });
  });
});
</script>

<style>
.modal {
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.7);
  display: flex;
  align-items: center;
  justify-content: center;
}

.modal-content {
  background: #fff;
  padding: 20px;
  border-radius: 8px;
  text-align: center;
}

.close-button {
  cursor: pointer;
  font-size: 20px;
  float: right;
}

.modal {
  display: none; /* Fallback in CSS */
}
</style>
-->


<?php get_footer(); ?>
