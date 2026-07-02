<?php
/** 
 * File: contact.php 
 * Purpose: Lead generation and contact form with server-side validation 
 * Author: AI-Solutions Dev Team 
 */
require_once 'includes/db.php';

$success = false;
$errors = [];
$form_data = [
    'full_name' => '',
    'email' => '',
    'phone' => '',
    'company_name' => '',
    'country' => '',
    'job_title' => '',
    'job_details' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitise and assign
    foreach ($form_data as $key => $val) {
        $form_data[$key] = htmlspecialchars(strip_tags(trim($_POST[$key] ?? '')));
    }

    // Server-side validation
    if (strlen($form_data['full_name']) < 2) $errors['full_name'] = "Full name is required (min 2 characters).";
    if (!filter_var($form_data['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = "A valid email address is required.";
    if (!preg_match('/^[\d\s\+\-\(\)]{7,15}$/', $form_data['phone'])) $errors['phone'] = "A valid phone number is required (7-15 digits).";
    if (empty($form_data['country']) || $form_data['country'] === 'default') $errors['country'] = "Please select a country.";
    if (strlen($form_data['job_title']) < 2) $errors['job_title'] = "Job title is required (min 2 characters).";
    if (strlen($form_data['job_details']) < 50) $errors['job_details'] = "Please provide more detail (minimum 50 characters).";

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO inquiries (full_name, email, phone, company_name, country, job_title, job_details) 
                                   VALUES (:full_name, :email, :phone, :company_name, :country, :job_title, :job_details)");
            $stmt->execute([
                ':full_name'    => $form_data['full_name'],
                ':email'        => $form_data['email'],
                ':phone'        => $form_data['phone'],
                ':company_name' => $form_data['company_name'],
                ':country'      => $form_data['country'],
                ':job_title'    => $form_data['job_title'],
                ':job_details'  => $form_data['job_details']
            ]);
            $success = true;
            // Clear form on success
            $form_data = array_map(function() { return ''; }, $form_data);
        } catch (PDOException $e) {
            error_log("Database Insertion Error: " . $e->getMessage());
            $errors['db'] = "Something went wrong. Please try again later.";
        }
    }
}

$pageTitle = 'Contact Us';
$currentPage = 'contact';
require_once 'includes/header.php';
?>

<!-- PAGE HERO -->
<section class="page-hero">
    <div class="container animate-on-scroll">
        <h1>Contact <span class="text-gradient">Us</span></h1>
        <p style="max-width:700px; margin: 20px auto 0; color:rgba(255,255,255,0.7)">Ready to accelerate your innovation? Get in touch today for a free AI strategy consultation.</p>
    </div>
</section>

<!-- CONTACT SECTION -->
<section class="section">
    <div class="container grid-2">
        <!-- LEFT: FORM -->
        <div class="animate-on-scroll">
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fa-solid fa-circle-check" style="margin-right:10px"></i>
                    Thank you! Your enquiry has been received. We'll be in touch within 1 business day.
                </div>
            <?php endif; ?>

            <?php if (isset($errors['db'])): ?>
                <div class="alert alert-error"><?php echo $errors['db']; ?></div>
            <?php endif; ?>

            <form method="POST" action="contact.php" id="contactForm" novalidate>
                <div class="grid-2">
                    <div class="form-group">
                        <label for="full_name">Full Name *</label>
                        <input type="text" id="full_name" name="full_name" class="form-control <?php echo isset($errors['full_name']) ? 'error' : ''; ?>" placeholder="Safal Dhungana" value="<?php echo $form_data['full_name']; ?>" required>
                        <span class="form-error-msg" id="error-full_name" <?php echo isset($errors['full_name']) ? 'style="display:block"' : ''; ?>><?php echo $errors['full_name'] ?? 'Please enter your full name.'; ?></span>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" class="form-control <?php echo isset($errors['email']) ? 'error' : ''; ?>" placeholder="Safal@company.com" value="<?php echo $form_data['email']; ?>" required>
                        <span class="form-error-msg" id="error-email" <?php echo isset($errors['email']) ? 'style="display:block"' : ''; ?>><?php echo $errors['email'] ?? 'A valid email is required.'; ?></span>
                    </div>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input type="tel" id="phone" name="phone" class="form-control <?php echo isset($errors['phone']) ? 'error' : ''; ?>" placeholder="+44 191 000 0000" value="<?php echo $form_data['phone']; ?>" required>
                        <span class="form-error-msg" id="error-phone" <?php echo isset($errors['phone']) ? 'style="display:block"' : ''; ?>><?php echo $errors['phone'] ?? 'A valid phone number is required.'; ?></span>
                    </div>
                    <div class="form-group">
                        <label for="company_name">Company Name</label>
                        <input type="text" id="company_name" name="company_name" class="form-control" placeholder="Acme Corp" value="<?php echo $form_data['company_name']; ?>">
                    </div>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label for="country">Country *</label>
                        <select id="country" name="country" class="form-control <?php echo isset($errors['country']) ? 'error' : ''; ?>" required>
                            <option value="">Select a country...</option>
                            <option value="United Kingdom" <?php echo $form_data['country'] == 'United Kingdom' ? 'selected' : ''; ?>>United Kingdom</option>
                            <?php 
                                $countries = ["Australia", "Belgium", "Canada", "China", "Denmark", "France", "Germany", "Ghana", "India", "Ireland", "Italy", "Japan", "Kenya", "Nepal", "Netherlands", "New Zealand", "Nigeria", "Norway", "Pakistan", "Saudi Arabia", "Singapore", "South Africa", "Spain", "UAE", "United States"];
                                foreach ($countries as $c) {
                                    $sel = ($form_data['country'] == $c) ? 'selected' : '';
                                    echo "<option value=\"$c\" $sel>$c</option>";
                                }
                            ?>
                        </select>
                        <span class="form-error-msg" id="error-country" <?php echo isset($errors['country']) ? 'style="display:block"' : ''; ?>>Please select your country.</span>
                    </div>
                    <div class="form-group">
                        <label for="job_title">Job Title</label>
                        <input type="text" id="job_title" name="job_title" class="form-control" placeholder="Technology Director" value="<?php echo $form_data['job_title']; ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="job_details">Job Details *</label>
                    <textarea id="job_details" name="job_details" class="form-control <?php echo isset($errors['job_details']) ? 'error' : ''; ?>" rows="6" placeholder="Please describe your project or enquiry in detail (min 50 characters)..." required><?php echo $form_data['job_details']; ?></textarea>
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-top:5px">
                        <span class="form-error-msg" id="error-job_details" <?php echo isset($errors['job_details']) ? 'style="display:block"' : ''; ?>><?php echo $errors['job_details'] ?? 'Please enter at least 50 characters.'; ?></span>
                        <small id="charCount" style="color:var(--text-muted); font-weight:600"><?php echo strlen($form_data['job_details']); ?> / 50 minimum characters</small>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg" style="width:100%">Send Enquiry &rarr;</button>
            </form>
        </div>

        <!-- RIGHT: SIDEBAR -->
        <div class="animate-on-scroll delay-2">
            <div class="card" style="margin-bottom:30px">
                <h3 style="margin-bottom:20px">Get In Touch</h3>
                <p class="text-muted" style="margin-bottom:25px">Our Sunderland-based innovation team is ready to discuss your next project.</p>
                
                <div style="margin-bottom:15px">
                    <strong style="display:block; margin-bottom:5px">Address:</strong>
                    <p class="text-muted">Innovation House, Sunderland SR1 1AB, United Kingdom</p>
                </div>
                <div style="margin-bottom:15px">
                    <strong style="display:block; margin-bottom:5px">Email:</strong>
                    <p class="text-muted">info@ai-solutions.co.uk</p>
                </div>
                <div style="margin-bottom:15px">
                    <strong style="display:block; margin-bottom:5px">Phone:</strong>
                    <p class="text-muted">+44 191 000 0000</p>
                </div>
                <div>
                    <strong style="display:block; margin-bottom:5px">Hours:</strong>
                    <p class="text-muted">Monday – Friday: 9:00am – 5:30pm</p>
                </div>
            </div>

            <div class="card" style="background:var(--dark-primary); color:white">
                <h3 style="color:white; margin-bottom:20px">Follow Us</h3>
                <p style="color:rgba(255,255,255,0.7); margin-bottom:25px">Stay updated with the latest in AI and digital employee experience.</p>
                <div class="social-icons">
                    <a href="#"><i class="fa-brands fa-linkedin-in" style="color:white"></i></a>
                    <a href="#"><i class="fa-brands fa-instagram" style="color:white"></i></a>
                    <a href="#"><i class="fa-brands fa-facebook-f" style="color:white"></i></a>
                    <a href="#"><i class="fa-brands fa-youtube" style="color:white"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
