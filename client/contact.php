<?php

require_once "../config/database.php";

/*
|--------------------------------------------------------------------------
| Contact details shown on the page.
| Fill in the ones you want to display. Empty values are hidden.
|--------------------------------------------------------------------------
*/
$contactInfo = [
    'email'   => '',   // ex: contact@yourstore.com
    'phone'   => '',   // ex: +212 6 00 00 00 00
    'address' => '',   // ex: Rabat, Morocco
];

/*
|--------------------------------------------------------------------------
| Form handling
|--------------------------------------------------------------------------
| Table needed (run once in phpMyAdmin):
|
| CREATE TABLE contact_messages (
|     id INT AUTO_INCREMENT PRIMARY KEY,
|     nom VARCHAR(100) NOT NULL,
|     email VARCHAR(150) NOT NULL,
|     sujet VARCHAR(150) NOT NULL,
|     message TEXT NOT NULL,
|     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
| );
*/
$errors  = [];
$old     = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];
$success = isset($_GET['sent']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach ($old as $key => $value) {
        $old[$key] = trim($_POST[$key] ?? '');
    }

    /* Honeypot: bots fill this hidden field */
    if (!empty($_POST['website'])) {
        header("Location: contact.php?sent=1");
        exit;
    }

    if ($old['name'] === '' || mb_strlen($old['name']) > 100) {
        $errors['name'] = 'Please enter your name.';
    }

    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($old['email']) > 150) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    if ($old['subject'] === '' || mb_strlen($old['subject']) > 150) {
        $errors['subject'] = 'Please enter a subject.';
    }

    if (mb_strlen($old['message']) < 10) {
        $errors['message'] = 'Your message must be at least 10 characters.';
    } elseif (mb_strlen($old['message']) > 3000) {
        $errors['message'] = 'Your message is too long (3000 characters max).';
    }

    if (!$errors) {

        try {

            $stmt = $pdo->prepare("
                INSERT INTO contact_messages (nom, email, sujet, message)
                VALUES (?, ?, ?, ?)
            ");

            $stmt->execute([
                $old['name'],
                $old['email'],
                $old['subject'],
                $old['message']
            ]);

            header("Location: contact.php?sent=1");
            exit;

        } catch (PDOException $e) {

            $errors['form'] = 'Something went wrong. Please try again later.';

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ZACK - Contact</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/contact.css">
    <link rel="stylesheet" href="assets/css/Navbar.css">

</head>

<body>

<?php require_once "components/navbar.php"; ?>


<!-- ================= HEADER ================= -->

<section class="contact-header">

    <div class="container">

        <h1>Contact Us</h1>

        <p>
            Have a question or need help? We are here for you.
        </p>

    </div>

</section>


<!-- ================= CONTACT ================= -->

<section class="contact-section py-5">

    <div class="container">

        <div class="row g-5">

            <!-- INFO -->

            <div class="col-lg-5">

                <span class="contact-pill">Get in touch</span>

                <h2>Let's talk</h2>

                <p class="contact-text">
                    Send us a message and our team will get back to you
                    as soon as possible.
                </p>


                <div class="contact-cards">

                    <div class="contact-card">

                        <i class="bi bi-headset"></i>

                        <div>
                            <h6>Support 24/7</h6>
                            <p>We're here to help</p>
                        </div>

                    </div>


                    <?php if ($contactInfo['email'] !== ''): ?>

                        <div class="contact-card">

                            <i class="bi bi-envelope"></i>

                            <div>
                                <h6>Email</h6>
                                <p><?= htmlspecialchars($contactInfo['email']) ?></p>
                            </div>

                        </div>

                    <?php endif; ?>


                    <?php if ($contactInfo['phone'] !== ''): ?>

                        <div class="contact-card">

                            <i class="bi bi-telephone"></i>

                            <div>
                                <h6>Phone</h6>
                                <p><?= htmlspecialchars($contactInfo['phone']) ?></p>
                            </div>

                        </div>

                    <?php endif; ?>


                    <?php if ($contactInfo['address'] !== ''): ?>

                        <div class="contact-card">

                            <i class="bi bi-geo-alt"></i>

                            <div>
                                <h6>Address</h6>
                                <p><?= htmlspecialchars($contactInfo['address']) ?></p>
                            </div>

                        </div>

                    <?php endif; ?>

                </div>

            </div>


            <!-- FORM -->

            <div class="col-lg-7">

                <div class="contact-box">

                    <h3>Send us a message</h3>


                    <?php if ($success): ?>

                        <div class="contact-alert contact-alert-success" role="status">

                            <i class="bi bi-check-circle-fill"></i>

                            <span>
                                Thank you! Your message has been sent.
                                We will reply soon.
                            </span>

                        </div>

                    <?php endif; ?>


                    <?php if (isset($errors['form'])): ?>

                        <div class="contact-alert contact-alert-error" role="alert">

                            <i class="bi bi-exclamation-circle-fill"></i>

                            <span><?= htmlspecialchars($errors['form']) ?></span>

                        </div>

                    <?php endif; ?>


                    <form method="POST" action="contact.php" novalidate>

                        <div class="row g-3">

                            <div class="col-md-6">

                                <label for="name">Name</label>

                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    class="contact-input <?= isset($errors['name']) ? 'has-error' : '' ?>"
                                    placeholder="Your name"
                                    maxlength="100"
                                    value="<?= htmlspecialchars($old['name']) ?>"
                                    required
                                >

                                <?php if (isset($errors['name'])): ?>
                                    <small class="contact-error"><?= htmlspecialchars($errors['name']) ?></small>
                                <?php endif; ?>

                            </div>


                            <div class="col-md-6">

                                <label for="email">Email</label>

                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    class="contact-input <?= isset($errors['email']) ? 'has-error' : '' ?>"
                                    placeholder="Your email"
                                    maxlength="150"
                                    value="<?= htmlspecialchars($old['email']) ?>"
                                    required
                                >

                                <?php if (isset($errors['email'])): ?>
                                    <small class="contact-error"><?= htmlspecialchars($errors['email']) ?></small>
                                <?php endif; ?>

                            </div>


                            <div class="col-12">

                                <label for="subject">Subject</label>

                                <input
                                    type="text"
                                    id="subject"
                                    name="subject"
                                    class="contact-input <?= isset($errors['subject']) ? 'has-error' : '' ?>"
                                    placeholder="How can we help?"
                                    maxlength="150"
                                    value="<?= htmlspecialchars($old['subject']) ?>"
                                    required
                                >

                                <?php if (isset($errors['subject'])): ?>
                                    <small class="contact-error"><?= htmlspecialchars($errors['subject']) ?></small>
                                <?php endif; ?>

                            </div>


                            <div class="col-12">

                                <label for="message">Message</label>

                                <textarea
                                    id="message"
                                    name="message"
                                    rows="6"
                                    class="contact-input contact-textarea <?= isset($errors['message']) ? 'has-error' : '' ?>"
                                    placeholder="Write your message..."
                                    maxlength="3000"
                                    required
                                ><?= htmlspecialchars($old['message']) ?></textarea>

                                <?php if (isset($errors['message'])): ?>
                                    <small class="contact-error"><?= htmlspecialchars($errors['message']) ?></small>
                                <?php endif; ?>

                            </div>


                            <!-- Honeypot (hidden from real users) -->
                            <div class="contact-hp" aria-hidden="true">
                                <input type="text" name="website" tabindex="-1" autocomplete="off">
                            </div>


                            <div class="col-12">

                                <button type="submit" class="contact-submit">
                                    Send Message
                                    <i class="bi bi-arrow-right"></i>
                                </button>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</section>


<?php require_once "components/footer.php"; ?>


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

</body>

</html>