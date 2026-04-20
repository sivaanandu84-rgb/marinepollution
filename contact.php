<?php
require_once 'config.php';
$page_title = 'Contact Us';

// Handle contact form submission
$contact_response = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_contact'])) {
    $name = sanitize_input($_POST['name'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $subject = sanitize_input($_POST['subject'] ?? '');
    $message = sanitize_input($_POST['message'] ?? '');
    
    $errors = [];
    
    if (empty($name) || strlen($name) < 2) {
        $errors[] = "Please enter your full name";
    }
    
    if (empty($email) || !validate_email($email)) {
        $errors[] = "Please enter a valid email address";
    }
    
    if (empty($message) || strlen($message) < 10) {
        $errors[] = "Please enter a message (at least 10 characters)";
    }
    
    if (empty($errors)) {
        // Save to database
        $sql = "INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $name, $email, $message);
        
        if ($stmt->execute()) {
            $contact_response = '<div class="alert alert-success">Thank you for your message! We\'ll get back to you within 48 hours.</div>';
            
            // Send email notification to admin
            $admin_subject = "New Contact Message from $name";
            $admin_message = "Name: $name\nEmail: $email\nSubject: $subject\n\nMessage:\n$message";
            @mail(ADMIN_EMAIL, $admin_subject, $admin_message, "From: $email");
        } else {
            $contact_response = '<div class="alert alert-error">Sorry, there was an error sending your message. Please try again.</div>';
        }
    } else {
        $contact_response = '<div class="alert alert-error">' . implode('<br>', $errors) . '</div>';
    }
}

include 'header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Contact Us</h1>
        <p>Have questions, suggestions, or want to get involved? We'd love to hear from you!</p>
    </div>
</section>

<section class="container contact-section">
    <?php echo $contact_response; ?>
    
    <div class="contact-grid" style="display: flex; gap: 3rem; flex-wrap: wrap;">
        <div class="contact-info" style="flex: 1; min-width: 250px;">
            <h3><i class="fas fa-map-marker-alt"></i> Visit Us</h3>
            <p>123 Ocean Avenue<br>Marine City, MC 12345<br>United States</p>
            
            <h3><i class="fas fa-phone"></i> Call Us</h3>
            <p>+1 (555) 123-4567<br>Mon-Fri, 9am-5pm EST</p>
            
            <h3><i class="fas fa-envelope"></i> Email Us</h3>
            <p><a href="mailto:hello@oceanguard.org">hello@oceanguard.org</a><br>
               <a href="mailto:support@oceanguard.org">support@oceanguard.org</a></p>
            
            <h3><i class="fas fa-clock"></i> Office Hours</h3>
            <p>Monday - Friday: 9:00 AM - 6:00 PM<br>
               Saturday: 10:00 AM - 2:00 PM<br>
               Sunday: Closed</p>
            
            <h3>Follow Us</h3>
            <div class="socials" style="display: flex; gap: 1rem;">
                <a href="#" style="color: #1f9ab0; font-size: 1.5rem;"><i class="fab fa-facebook"></i></a>
                <a href="#" style="color: #1f9ab0; font-size: 1.5rem;"><i class="fab fa-twitter"></i></a>
                <a href="#" style="color: #1f9ab0; font-size: 1.5rem;"><i class="fab fa-instagram"></i></a>
                <a href="#" style="color: #1f9ab0; font-size: 1.5rem;"><i class="fab fa-linkedin"></i></a>
                <a href="#" style="color: #1f9ab0; font-size: 1.5rem;"><i class="fab fa-youtube"></i></a>
            </div>
        </div>
        
        <div class="contact-form" style="flex: 2; min-width: 300px;">
            <h3>Send Us a Message</h3>
            <form action="contact.php" method="POST" class="contact-form">
                <div style="margin-bottom: 1rem;">
                    <label for="name" style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Your Name *</label>
                    <input type="text" id="name" name="name" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px;">
                </div>
                
                <div style="margin-bottom: 1rem;">
                    <label for="email" style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Email Address *</label>
                    <input type="email" id="email" name="email" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px;">
                </div>
                
                <div style="margin-bottom: 1rem;">
                    <label for="subject" style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Subject</label>
                    <select id="subject" name="subject" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px;">
                        <option value="">Select a subject</option>
                        <option value="general">General Inquiry</option>
                        <option value="volunteer">Volunteer Opportunities</option>
                        <option value="donation">Donation Support</option>
                        <option value="partnership">Partnership Request</option>
                        <option value="feedback">Feedback/Suggestions</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                
                <div style="margin-bottom: 1rem;">
                    <label for="message" style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Message *</label>
                    <textarea id="message" name="message" rows="5" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px;"></textarea>
                </div>
                
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                
                <button type="submit" name="submit_contact" class="btn btn-primary" style="width: 100%;">
                    <i class="fas fa-paper-plane"></i> Send Message
                </button>
            </form>
        </div>
    </div>
    
    <div class="map-section" style="margin-top: 3rem;">
        <h3>Find Us</h3>
        <div style="background: #e0f0f5; padding: 2rem; text-align: center; border-radius: 16px;">
            <i class="fas fa-map-marked-alt" style="font-size: 3rem; color: #1f9ab0;"></i>
            <p style="margin-top: 1rem;">123 Ocean Avenue, Marine City, MC 12345</p>
            <p><small>📍 Located in the heart of the Marine Conservation District</small></p>
        </div>
    </div>
    
    <div class="faq-section" style="margin-top: 3rem;">
        <h3>Frequently Asked Questions</h3>
        <div style="display: grid; gap: 1rem; margin-top: 1rem;">
            <div class="faq-item" style="background: #f5f9fe; padding: 1rem; border-radius: 8px;">
                <strong>❓ How can I volunteer with OceanGuard?</strong>
                <p style="margin-top: 0.5rem;">Visit our <a href="action.php">Take Action page</a> to find upcoming cleanup events and volunteer opportunities near you.</p>
            </div>
            <div class="faq-item" style="background: #f5f9fe; padding: 1rem; border-radius: 8px;">
                <strong>❓ How do I start a beach cleanup in my area?</strong>
                <p style="margin-top: 0.5rem;">Contact us directly and we'll provide you with a free cleanup kit and guide to organize your own event!</p>
            </div>
            <div class="faq-item" style="background: #f5f9fe; padding: 1rem; border-radius: 8px;">
                <strong>❓ Where do donations go?</strong>
                <p style="margin-top: 0.5rem;">85% of donations go directly to cleanup operations and education programs. We're transparent about our finances — ask for our annual report!</p>
            </div>
            <div class="faq-item" style="background: #f5f9fe; padding: 1rem; border-radius: 8px;">
                <strong>❓ How can my school get involved?</strong>
                <p style="margin-top: 0.5rem;">We offer free educational resources, virtual presentations, and curriculum materials for K-12 schools. Email us at education@oceanguard.org.</p>
            </div>
        </div>
    </div>
</section>

<style>
.alert {
    padding: 1rem;
    border-radius: 8px;
    margin-bottom: 1.5rem;
}
.alert-success {
    background: #e8f5e9;
    color: #2e7d32;
    border-left: 4px solid #2e7d32;
}
.alert-error {
    background: #ffebee;
    color: #c62828;
    border-left: 4px solid #c62828;
}
.contact-form input:focus,
.contact-form textarea:focus,
.contact-form select:focus {
    outline: none;
    border-color: #1f9ab0;
    box-shadow: 0 0 0 3px rgba(31, 154, 176, 0.1);
}
</style>

<?php include 'footer.php'; ?>