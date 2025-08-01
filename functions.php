 <?php
 global $wpdb;
 
 function jacobswell_register_menu() {
    register_nav_menu('primary', 'Primary Navigation Menu');
}
add_action('after_setup_theme', 'jacobswell_register_menu');

 
 function jacobswell_enqueue_styles() {
    // Google Fonts
    wp_enqueue_style( 'jacobswell-google-fonts', 'https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Playfair+Display:wght@400;700&display=swap', false );
    
    // Main Stylesheet
    wp_enqueue_style( 'jacobswell-style', get_stylesheet_uri() );
}
add_action( 'wp_enqueue_scripts', 'jacobswell_enqueue_styles' );

function jacobswell_enqueue_scripts() {
  // Google Fonts & Style
  wp_enqueue_style('jacobswell-style', get_stylesheet_uri());

  // JS
  // wp_enqueue_script('sticky-nav', get_template_directory_uri() . '/js/sticky-nav.js', array(), null, true);
  
   // Glide.js
  wp_enqueue_style('glide-css', 'https://cdn.jsdelivr.net/npm/@glidejs/glide@3.6.0/dist/css/glide.core.min.css');
  wp_enqueue_script('glide-js', 'https://cdn.jsdelivr.net/npm/@glidejs/glide@3.6.0/dist/glide.min.js', [], null, true);

  // Custom Init Script
  wp_add_inline_script('glide-js', '
    document.addEventListener("DOMContentLoaded", function() {
      new Glide(".glide", {
        type: "carousel",
        perView: 1,
        autoplay: 3000,
        hoverpause: true
      }).mount();
    });
  ');
}
add_action('wp_enqueue_scripts', 'jacobswell_enqueue_scripts');

function jacobswell_scripts() {
  // Google Fonts
  wp_enqueue_style('jacobswell-fonts', 'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Lato:wght@300;400;700&display=swap', false);
  // Main Styles
  wp_enqueue_style('jacobswell-style', get_stylesheet_uri());

  // Smooth Scroll
  wp_enqueue_script('smooth-scroll', 'https://cdn.jsdelivr.net/npm/smooth-scroll@16.1.3/dist/smooth-scroll.polyfills.min.js', [], null, true);
  wp_add_inline_script('smooth-scroll', 'var scroll = new SmoothScroll(\'a[href*="#"]\', { speed: 800 });');
}
add_action('wp_enqueue_scripts', 'jacobswell_scripts');

function load_custom_bootstrap() {
    wp_enqueue_style('bootstrap-css', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css');
    wp_enqueue_script('bootstrap-js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', array('jquery'), null, true);
}
add_action('wp_enqueue_scripts', 'load_custom_bootstrap');

function enqueue_flatpickr() {
    wp_enqueue_style('flatpickr-css', 'https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css', array(), null);
    wp_enqueue_script('flatpickr-js', 'https://cdn.jsdelivr.net/npm/flatpickr', array('jquery'), null, true);
}
add_action('wp_enqueue_scripts', 'enqueue_flatpickr');


// WORDPRESS ADMIN here

// Register Admin Menu for Bookings
add_action('admin_menu', 'jw_register_booking_menu');
function jw_register_booking_menu() {
    add_menu_page(
        'Bookings',
        'Bookings',
        'manage_options',
        'jw-bookings',
        'jw_render_bookings_page',
        'dashicons-calendar-alt',
        25
    );
}

// Admin Bookings Page with Status Buttons
function jw_render_bookings_page() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'jacobswell_booking_submissions';

    $results = $wpdb->get_results("SELECT * FROM $table_name ORDER BY created_at DESC LIMIT 50");

    echo '<div class="wrap">';
    echo '<h1>Customer Bookings</h1>';

    if (empty($results)) {
        echo '<p>No bookings found.</p>';
    } else {
        echo '<table class="widefat fixed striped">';
        echo '<thead><tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Contact</th>
                <th>Type</th>
                <th>Total Amount</th>
                <th>Status</th>
                <th>Actions</th>
                <th>Date Created</th>
              </tr></thead><tbody>';

        foreach ($results as $booking) {
            echo '<tr id="booking-row-' . esc_attr($booking->id) . '">';
            echo '<td>' . esc_html($booking->id) . '</td>';
            echo '<td>' . esc_html($booking->customer_fullname) . '</td>';
            echo '<td>' . esc_html($booking->customer_contact) . '</td>';
            echo '<td>' . esc_html(ucfirst($booking->booking_type)) . '</td>';
            echo '<td>₱' . number_format($booking->total_amount, 2) . '</td>';
            echo '<td id="status-' . esc_attr($booking->id) . '">' . esc_html(ucfirst($booking->status)) . '</td>';
            echo '<td>
				<button class="button update-status-btn" data-id="' . esc_attr($booking->id) . '" data-status="pending">Pending</button>
				<button class="button update-status-btn" data-id="' . esc_attr($booking->id) . '" data-status="confirmed">Confirm</button>
				<button class="button update-status-btn" data-id="' . esc_attr($booking->id) . '" data-status="cancelled">Cancel</button>
			</td>';

            echo '<td>' . esc_html(date('Y-m-d H:i', strtotime($booking->created_at))) . '</td>';
            echo '</tr>';
        }

        echo '</tbody></table>';
    }

    echo '</div>';

    // Inline JS for handling AJAX status updates
    ?>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const buttons = document.querySelectorAll('.update-status-btn');
        buttons.forEach(button => {
            button.addEventListener('click', function() {
                const bookingId = this.getAttribute('data-id');
                const newStatus = this.getAttribute('data-status');
                const statusCell = document.getElementById('status-' + bookingId);

                const data = new URLSearchParams();
                data.append('action', 'jw_update_booking_status');
                data.append('booking_id', bookingId);
                data.append('new_status', newStatus);

                fetch(ajaxurl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: data.toString()
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        statusCell.textContent = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);
                    } else {
                        alert('Status update failed.');
                    }
                })
                .catch(() => {
                    alert('Request failed.');
                });
            });
        });
    });

</script>
<?php
}

// Handle AJAX Status Updates
add_action('wp_ajax_jw_update_booking_status', 'jw_update_booking_status');
function jw_update_booking_status() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error();
    }

    global $wpdb;
    $table_name = $wpdb->prefix . 'jacobswell_booking_submissions';

    $booking_id = intval($_POST['booking_id']);
    $new_status = sanitize_text_field($_POST['new_status']);

    $allowed_statuses = ['confirmed', 'cancelled', 'pending'];
    if (!in_array($new_status, $allowed_statuses)) {
        wp_send_json_error();
    }

    $updated = $wpdb->update(
        $table_name,
        ['status' => $new_status],
        ['id' => $booking_id],
        ['%s'],
        ['%d']
    );
	
		if ($updated !== false) {
		wp_send_json_success();
		} else {
			global $wpdb;
			wp_send_json_error(['message' => 'Database Error: ' . $wpdb->last_error]);
		}

}

// Handle AJAX booking submission
add_action('wp_ajax_submit_booking', 'jw_submit_booking_handler');
add_action('wp_ajax_nopriv_submit_booking', 'jw_submit_booking_handler');

function jw_submit_booking_handler() {
	 if (defined('DOING_AJAX') && DOING_AJAX) {
        @ini_set('display_errors', 0);
		$GLOBALS['wpdb']->hide_errors();
    }
    global $wpdb;
	
    $table = $wpdb->prefix . 'jacobswell_booking_submissions';

    // Common fields
    $fullname = sanitize_text_field($_POST['fullname']);
    $email = sanitize_email($_POST['email']);
    $contact_number = sanitize_text_field($_POST['contact_number']);
    $booking_type = sanitize_text_field($_POST['booking_type']);
    $special_requests = sanitize_textarea_field($_POST['special_requests']);

    // Amounts - remove ₱, commas, etc.
    $total_amount = floatval(str_replace(['₱', ',', ' '], '', $_POST['totalAmount']));
    $downpayment_amount = floatval(str_replace(['₱', ',', ' '], '', $_POST['downpaymentAmount']));
    $balance_amount = floatval(str_replace(['₱', ',', ' '], '', $_POST['balanceAmount']));

    // Initialize DB columns
    $checkin_date = $checkout_date = $room_type = null;
    $room_adults = $room_children = null;

    $cottage_date = $cottage_type = $cottage_booking_type = null;
    $cottage_adults = $cottage_children = null;

    $amenity_selected = null;

    // Capture booking-type specific data
    if ($booking_type === 'room') {
        $checkin_date = sanitize_text_field($_POST['checkin']);
        $checkout_date = sanitize_text_field($_POST['checkout']);
        $room_type = sanitize_text_field($_POST['room_type']);
        $room_adults = intval($_POST['num_adults']);
        $room_children = intval($_POST['num_children']);
    } elseif ($booking_type === 'cottage') {
        $cottage_date = sanitize_text_field($_POST['cottage_date']);
        $cottage_type = sanitize_text_field($_POST['cottage_type']);
        $cottage_booking_type = sanitize_text_field($_POST['cottage_booking_type']);
        $cottage_adults = intval($_POST['cottage_num_adults']);
        $cottage_children = intval($_POST['cottage_num_children']);
    } elseif ($booking_type === 'amenity') {
        $amenity_selected = isset($_POST['amenity_options']) && is_array($_POST['amenity_options'])
            ? implode(', ', array_map('sanitize_text_field', $_POST['amenity_options']))
            : null;
    }

    // Handle GCash proof upload
    $gcash_proof_filename = '';

    if (!empty($_FILES['gcash_proof']['name'])) {
        require_once(ABSPATH . 'wp-admin/includes/file.php');
        $uploadedfile = $_FILES['gcash_proof'];
        $upload_overrides = ['test_form' => false];
        $movefile = wp_handle_upload($uploadedfile, $upload_overrides);

        if ($movefile && !isset($movefile['error'])) {
            $gcash_proof_filename = basename($movefile['file']);
        }
    }
	
	

    // Insert into DB
    $result = $wpdb->insert($table, [
        'customer_fullname'      => $fullname,
        'customer_email'         => $email,
        'customer_contact'       => $contact_number,
        'booking_type'           => $booking_type,
        'checkin_date'           => $checkin_date,
        'checkout_date'          => $checkout_date,
        'room_type'              => $room_type,
        'room_adults'            => $room_adults,
        'room_children'          => $room_children,
        'cottage_date'           => $cottage_date,
        'cottage_type'           => $cottage_type,
        'cottage_booking_type'   => $cottage_booking_type,
        'cottage_adults'         => $cottage_adults,
        'cottage_children'       => $cottage_children,
        'amenity_selected'       => $amenity_selected,
        'special_requests'       => $special_requests,
        'total_amount'           => $total_amount,
        'downpayment_amount'     => $downpayment_amount,
        'balance_amount'         => $balance_amount,
        'gcash_proof_filename'   => $gcash_proof_filename,
        'status'                 => 'pending',
        'created_at'             => current_time('mysql')
    ]);

    if ($result) {
        wp_send_json_success(['message' => 'Booking saved successfully.']);
    } else {
		error_log('Booking SQL Error: ' . $wpdb->last_error);
        wp_send_json_error(['message' => 'Failed to save booking.']);
    }
} 

// Register the admin menu page
add_action('admin_menu', 'jacobswell_register_contact_settings_page');

function jacobswell_register_contact_settings_page() {
    add_menu_page(
        'Jacob\'s Well Contact Info',
        'Contact Info',
        'manage_options',
        'jacobswell-contact-settings',
        'jacobswell_contact_settings_page',
        'dashicons-phone',
        25
    );
}

// Render the admin page
function jacobswell_contact_settings_page() {
    if (!current_user_can('manage_options')) {
        return;
    }

    // Handle form submission
    if (isset($_POST['jacobswell_contact_submit'])) {
        update_option('jacobswell_contact_phone', sanitize_text_field($_POST['jacobswell_contact_phone']));
        update_option('jacobswell_contact_email', sanitize_email($_POST['jacobswell_contact_email']));
        update_option('jacobswell_contact_address', sanitize_textarea_field($_POST['jacobswell_contact_address']));
        echo '<div class="updated notice"><p>Contact information updated successfully.</p></div>';
    }

    // Retrieve current values
    $phone   = get_option('jacobswell_contact_phone', '');
    $email   = get_option('jacobswell_contact_email', '');
    $address = get_option('jacobswell_contact_address', '');
    ?>

    <div class="wrap">
        <h1>Jacob's Well Contact Information</h1>
        <form method="post">
            <table class="form-table">
                <tr>
                    <th><label for="jacobswell_contact_phone">Phone Number</label></th>
                    <td><input type="text" id="jacobswell_contact_phone" name="jacobswell_contact_phone" value="<?php echo esc_attr($phone); ?>" class="regular-text" required></td>
                </tr>
                <tr>
                    <th><label for="jacobswell_contact_email">Email Address</label></th>
                    <td><input type="email" id="jacobswell_contact_email" name="jacobswell_contact_email" value="<?php echo esc_attr($email); ?>" class="regular-text" required></td>
                </tr>
                <tr>
                    <th><label for="jacobswell_contact_address">Physical Address</label></th>
                    <td><textarea id="jacobswell_contact_address" name="jacobswell_contact_address" rows="3" class="large-text" required><?php echo esc_textarea($address); ?></textarea></td>
                </tr>
            </table>
            <?php submit_button('Save Contact Info', 'primary', 'jacobswell_contact_submit'); ?>
        </form>
    </div>

    <?php
}

// Hook the AJAX action for both logged-in and guest users
add_action('wp_ajax_jacobswell_submit_inquiry', 'jacobswell_submit_inquiry_handler');
add_action('wp_ajax_nopriv_jacobswell_submit_inquiry', 'jacobswell_submit_inquiry_handler');

function jacobswell_submit_inquiry_handler() {
    global $wpdb;
    $table = 'tbl_inquiries';

    $fullname = sanitize_text_field($_POST['fullname'] ?? '');
    $email = sanitize_email($_POST['email'] ?? '');
    $phone = sanitize_text_field($_POST['phone'] ?? '');
    $message = sanitize_textarea_field($_POST['message'] ?? '');

    if (empty($fullname) || empty($phone) || empty($message)) {
        wp_send_json_error(['message' => 'Required fields missing.']);
    }

    $result = $wpdb->insert($table, [
        'fullname'     => $fullname,
        'email'        => $email,
        'phone'        => $phone,
        'message'      => $message,
        'submitted_at' => current_time('mysql')
    ]);

    if ($result) {
        wp_send_json_success(['message' => 'Inquiry submitted successfully.']);
    } else {
        wp_send_json_error(['message' => 'Database insert failed.']);
    }

    wp_die();
}


// Handle AJAX room/cottage availability check
add_action('wp_ajax_check_availability', 'jw_check_availability_handler');
add_action('wp_ajax_nopriv_check_availability', 'jw_check_availability_handler');

function jw_check_availability_handler() {
    global $wpdb;

    $booking_type = sanitize_text_field($_POST['booking_type'] ?? '');
    $item_name    = sanitize_text_field($_POST['item_name'] ?? '');
    $date_from    = sanitize_text_field($_POST['date_from'] ?? '');
    $date_to      = sanitize_text_field($_POST['date_to'] ?? '');

    if (empty($booking_type) || empty($item_name) || empty($date_from) || empty($date_to)) {
        wp_send_json_error(['message' => 'Missing parameters.']);
        wp_die();
    }

    $table = $wpdb->prefix . 'jacobswell_booking_inventory';  // Adjust to your actual inventory table name

    $available = true;  // Default to available

    // Example SQL logic (customize to your actual availability rules)
    $query = $wpdb->prepare(
        "SELECT COUNT(*) FROM {$table} WHERE booking_type = %s AND item_name = %s AND (
            (date_from <= %s AND date_to >= %s)
        )",
        $booking_type, $item_name, $date_to, $date_from
    );

    $count = $wpdb->get_var($query);

    if ($wpdb->last_error) {
        wp_send_json_error(['message' => 'Database query failed.']);
        wp_die();
    }

    if ($count > 0) {
        $available = false;
    }

    wp_send_json_success(['available' => $available]);
    wp_die();
}


// Register Inquiries Admin Menu
add_action('admin_menu', 'jacobswell_register_inquiries_page');

function jacobswell_register_inquiries_page() {
    add_menu_page(
        'Inquiries',
        'Inquiries',
        'manage_options',
        'jacobswell-inquiries',
        'jacobswell_render_inquiries_page',
        'dashicons-email-alt',
        25
    );
}

function jacobswell_render_inquiries_page() {
    global $wpdb;
    $table_name = 'tbl_inquiries';  // Adjust as needed for your table prefix

    $results = $wpdb->get_results("SELECT * FROM {$table_name} ORDER BY submitted_at DESC");

    echo '<div class="wrap"><h1>Contact Form Inquiries</h1>';

    if ($results) {
        echo '<table class="widefat fixed striped">';
        echo '<thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Message</th>
                    <th>Submitted At</th>
                </tr>
              </thead>
              <tbody>';

        foreach ($results as $row) {
            echo '<tr>';
            echo '<td>' . esc_html($row->id) . '</td>';
            echo '<td>' . esc_html($row->fullname) . '</td>';
            echo '<td>' . esc_html($row->email) . '</td>';
            echo '<td>' . esc_html($row->phone) . '</td>';
            echo '<td>' . esc_html($row->message) . '</td>';
            echo '<td>' . esc_html($row->submitted_at) . '</td>';
            echo '</tr>';
        }

        echo '</tbody></table>';
    } else {
        echo '<p>No inquiries found.</p>';
    }

    echo '</div>';
}





?>