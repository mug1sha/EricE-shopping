<?php
$page_title = 'Contact Us';
include 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // In a real application, you would send an email here
    $_SESSION['success'] = "Thank you for your message! We will get back to you soon.";
    redirect('contact.php');
}
?>

<div style="max-width: 1000px; margin: 0 auto; padding: 40px 0;">
    <h1 style="margin-bottom: 30px; text-align: center;">Contact Us</h1>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 40px;">
        <!-- Contact Information -->
        <div style="background: var(--white); padding: 30px; border-radius: 8px; box-shadow: var(--shadow);">
            <h2 style="margin-bottom: 20px;">Get in Touch</h2>
            <p style="margin-bottom: 30px;">Have questions about our products or services? Feel free to reach out to us using the form or our contact details.</p>
            
            <div style="display: flex; gap: 20px; margin-bottom: 20px;">
                <i class="fas fa-map-marker-alt" style="color: var(--secondary-color); font-size: 1.5rem;"></i>
                <div>
                    <h4 style="margin-bottom: 5px;">Our Office</h4>
                    <p>123 Shopping Avenue, Commerce City, ST 12345</p>
                </div>
            </div>
            
            <div style="display: flex; gap: 20px; margin-bottom: 20px;">
                <i class="fas fa-envelope" style="color: var(--secondary-color); font-size: 1.5rem;"></i>
                <div>
                    <h4 style="margin-bottom: 5px;">Email Us</h4>
                    <p>info@ericeshopping.com<br>support@ericeshopping.com</p>
                </div>
            </div>
            
            <div style="display: flex; gap: 20px;">
                <i class="fas fa-phone" style="color: var(--secondary-color); font-size: 1.5rem;"></i>
                <div>
                    <h4 style="margin-bottom: 5px;">Call Us</h4>
                    <p>+1 (123) 456-7890<br>+1 (987) 654-3210</p>
                </div>
            </div>

            <div style="margin-top: 40px;">
                <h4 style="margin-bottom: 15px;">Follow Us</h4>
                <div style="display: flex; gap: 15px;">
                    <a href="#" style="font-size: 1.5rem; color: #3b5998;"><i class="fab fa-facebook"></i></a>
                    <a href="#" style="font-size: 1.5rem; color: #1da1f2;"><i class="fab fa-twitter"></i></a>
                    <a href="#" style="font-size: 1.5rem; color: #e1306c;"><i class="fab fa-instagram"></i></a>
                    <a href="#" style="font-size: 1.5rem; color: #0077b5;"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div style="background: var(--white); padding: 30px; border-radius: 8px; box-shadow: var(--shadow);">
            <h2 style="margin-bottom: 20px;">Send a Message</h2>
            <form action="contact.php" method="POST">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="subject">Subject</label>
                    <input type="text" id="subject" name="subject" required>
                </div>
                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" rows="5" required style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 4px;"></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Send Message</button>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
