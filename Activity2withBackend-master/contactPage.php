<?php
require('database/db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Variables
    $name    = $_POST['fullname'];
    $email   = $_POST['email'];
    $phone   = $_POST['phone'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    // Validate FIRST before inserting
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        echo "<script>alert('Please fill in all required fields.');</script>";
    } else {
        // Insert message into database
        $sql = "INSERT INTO contactdb (fullname, email, phone, subject, message) 
                VALUES ('$name', '$email', '$phone', '$subject', '$message')";

        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Message sent successfully! We will get back to you soon.');</script>";
        } else {
            echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Yahoo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="landPage.css">
    <link rel="stylesheet" href="contact.css">

</head>

<body>
    <?php include('includes/navbar.php'); ?>
    <!-- Hero Section -->
    <section class="hero-contact text-center">
        <div class="container">
            <h1 class="display-3 fw-bold mt-5">Contact Us</h1>
            <p class="fs-5 mb-0">We'd love to hear from you. Get in touch with us!</p>
        </div>
    </section>

    <!-- Contact Info Cards -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm text-center p-4 h-100">
                        <div class="card-body">
                            <i class="bi bi-geo-alt-fill contact-icon mb-3"></i>
                            <h5 class="fw-semibold">Visit Us</h5>
                            <p class="text-muted mb-0">8387+QVP<br>Carmona, Cavite<br>Philippines</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm text-center p-4 h-100">
                        <div class="card-body">
                            <i class="bi bi-telephone-fill contact-icon mb-3"></i>
                            <h5 class="fw-semibold">Call Us</h5>
                            <p class="text-muted mb-0">Phone: +63 094 9596 4014</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm text-center p-4 h-100">
                        <div class="card-body">
                            <i class="bi bi-envelope-fill contact-icon mb-3"></i>
                            <h5 class="fw-semibold">Email Us</h5>
                            <p class="text-muted mb-0">cvsucarmona@cvsu.edu.ph</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form & Map Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row g-5">
                <!-- Contact Form -->
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm p-4">
                        <h2 class="fw-bold mb-4" style="color: #5f01d1;">Send us a Message</h2>
                        <form class="row g-3 needs-validation" method="POST">
                            <!-- Name -->
                            <div class="col-12">
                                <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="fullname" id="name" required>
                                <div class="valid-feedback">
                                    Looks good!
                                </div>
                                <div class="invalid-feedback">
                                    Please provide your name.
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="col-12">
                                <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" name="email" id="email" required>
                                <div class="valid-feedback">
                                    Looks good!
                                </div>
                                <div class="invalid-feedback">
                                    Please provide a valid email address.
                                </div>
                            </div>

                            <!-- Phone (Optional) -->
                            <div class="col-12">
                                <label for="phone" class="form-label">Phone Number (Optional)</label>
                                <input type="tel" class="form-control" name="phone" id="phone">
                            </div>

                            <!-- Subject -->
                            <div class="col-12">
                                <label for="subject" class="form-label">Subject <span class="text-danger">*</span></label>
                                <select class="form-select" name="subject" id="subject" required>
                                    <option selected disabled value="">Choose...</option>
                                    <option value="general">General Inquiry</option>
                                    <option value="support">Technical Support</option>
                                    <option value="feedback">Feedback</option>
                                    <option value="partnership">Partnership</option>
                                    <option value="other">Other</option>
                                </select>
                                <div class="invalid-feedback">
                                    Please select a subject.
                                </div>
                            </div>

                            <!-- Message -->
                            <div class="col-12">
                                <label for="message" class="form-label">Message <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="message" id="message" rows="5" required></textarea>
                                <div class="valid-feedback">
                                    Thank you!
                                </div>
                                <div class="invalid-feedback">
                                    Please enter your message.
                                </div>
                            </div>

                            <!-- Privacy Policy -->
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="privacy" required>
                                    <label class="form-check-label" for="privacy">
                                        I agree to the <a href="#" style="color: #5f01d1;">Privacy Policy</a> <span class="text-danger">*</span>
                                    </label>
                                    <div class="invalid-feedback">
                                        You must agree before submitting.
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="col-12">
                                <button class="btn btn-lg w-100 text-white" type="submit" style="background: linear-gradient(135deg, #5f01d1, #4a00a3);">
                                    <i class="bi bi-send-fill me-2"></i>Send Message
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Google Maps -->
                <div class="col-lg-6">
                    <h2 class="fw-bold mb-4" style="color: #5f01d1;">Our Location</h2>
                    <div class="map-container shadow-sm">
                        <!-- Google Maps iframe - Yahoo Headquarters in Sunnyvale, CA -->
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3865.904526930948!2d121.06212397589378!3d14.316978083956066!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397d771a8ee1419%3A0x8ba33fccb95a7b40!2sCavite%20State%20University%20-%20Carmona!5e0!3m2!1sen!2sph!4v1771230882577!5m2!1sen!2sph"
                            width="100%"
                            height="450"
                            style="border:0;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>

                    <!-- Additional Info -->
                    <div class="mt-4">
                        <h5 class="fw-semibold mb-3">Office Hours</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="bi bi-clock me-2" style="color: #5f01d1;"></i>Monday - Friday: 9:00 AM - 6:00 PM</li>
                            <li class="mb-2"><i class="bi bi-clock me-2" style="color: #5f01d1;"></i>Saturday: 10:00 AM - 4:00 PM</li>
                            <li class="mb-2"><i class="bi bi-clock me-2" style="color: #5f01d1;"></i>Sunday: Closed</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Social Media Section -->
    <section class="py-5">
        <div class="container text-center">
            <h2 class="fw-bold mb-4">Connect With Us</h2>
            <p class="text-muted mb-4">Follow us on social media for updates and news</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="https://www.facebook.com/HyperBert" class="btn btn-outline-primary btn-lg rounded-circle" style="width: 60px; height: 60px; border-color: #5f01d1; color: #5f01d1;">
                    <i class="bi bi-facebook fs-4"></i>
                </a>
                <a href="#" class="btn btn-outline-primary btn-lg rounded-circle" style="width: 60px; height: 60px; border-color: #5f01d1; color: #5f01d1;">
                    <i class="bi bi-twitter fs-4"></i>
                </a>
                <a href="#" class="btn btn-outline-primary btn-lg rounded-circle" style="width: 60px; height: 60px; border-color: #5f01d1; color: #5f01d1;">
                    <i class="bi bi-linkedin fs-4"></i>
                </a>
                <a href="#" class="btn btn-outline-primary btn-lg rounded-circle" style="width: 60px; height: 60px; border-color: #5f01d1; color: #5f01d1;">
                    <i class="bi bi-instagram fs-4"></i>
                </a>
                <a href="#" class="btn btn-outline-primary btn-lg rounded-circle" style="width: 60px; height: 60px; border-color: #5f01d1; color: #5f01d1;">
                    <i class="bi bi-youtube fs-4"></i>
                </a>
            </div>
        </div>
    </section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <?php include('includes/footer.php'); ?>
</body>

</html>