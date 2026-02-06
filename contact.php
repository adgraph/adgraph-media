<?php
$flash = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $company = trim($_POST['company'] ?? '');
    $budget = trim($_POST['budget'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name && $email && $message) {
        $flash = [
            'type' => 'success',
            'text' => 'Thanks! Our media planners will reach out within 24 hours with a custom plan.'
        ];
    } else {
        $flash = [
            'type' => 'error',
            'text' => 'Please fill in your name, email, and campaign brief.'
        ];
    }
}

$pageTitle = 'Contact Adgraph Media | Request a Proposal';
$pageDescription = 'Contact Adgraph Media for a customized advertising proposal and media plan.';
$activePage = 'contact';
include 'includes/header.php';
?>
<section class="page-hero">
    <div>
        <span class="pill">Contact</span>
        <h1>Get a tailored media proposal.</h1>
        <p>Share a few details and our media planners will craft a proposal for your brand.</p>
    </div>
    <div class="page-hero-card">
        <h3>Response time</h3>
        <ul>
            <li>Custom plan in 48 hours</li>
            <li>Dedicated account manager</li>
            <li>Weekly optimization reports</li>
        </ul>
    </div>
</section>

<section class="section">
    <div class="contact">
        <form method="post" class="contact-form">
            <?php if ($flash): ?>
                <div class="flash <?= htmlspecialchars($flash['type']) ?>">
                    <?= htmlspecialchars($flash['text']) ?>
                </div>
            <?php endif; ?>
            <label>
                Full name
                <input type="text" name="name" placeholder="Your name" required>
            </label>
            <label>
                Work email
                <input type="email" name="email" placeholder="you@company.com" required>
            </label>
            <label>
                Company
                <input type="text" name="company" placeholder="Business name" value="<?php echo htmlspecialchars($company ?? ''); ?>">
            </label>
            <label>
                Monthly budget
                <select name="budget">
                    <option value="Below 1L">Below ₹1L</option>
                    <option value="1L-5L">₹1L - ₹5L</option>
                    <option value="5L-10L">₹5L - ₹10L</option>
                    <option value="10L+">₹10L+</option>
                </select>
            </label>
            <label>
                Campaign brief
                <textarea name="message" rows="4" placeholder="Tell us about your goals" required><?php echo htmlspecialchars($message ?? ''); ?></textarea>
            </label>
            <button class="btn" type="submit">Request proposal</button>
        </form>
        <div class="contact-details">
            <h3>Reach us directly</h3>
            <p><strong>Adgraph Media Private Limited</strong><br>New Delhi, India</p>
            <p>Email: hello@adgraph.in<br>Phone: +91 98765 43210</p>
            <div class="contact-box">
                <h4>Office locations</h4>
                <ul>
                    <li>Delhi NCR</li>
                    <li>Mumbai</li>
                    <li>Bengaluru</li>
                    <li>Hyderabad</li>
                </ul>
            </div>
            <div class="contact-box">
                <h4>What you get</h4>
                <ul>
                    <li>Custom media plan in 48 hours</li>
                    <li>Dedicated account manager</li>
                    <li>Weekly optimization reports</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
