<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact — iDiscuss</title>
</head>
<body>

<?php include 'partials/_header.php'; ?>

<!-- Hero -->
<div class="container my-5 fade-up">
    <div class="hero-section text-center">
        <span class="badge-cat">Contact</span>
        <h1 class="mt-3">Get in <span style="background:linear-gradient(135deg,#6366f1,#06b6d4);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">Touch</span></h1>
        <p class="mt-3 mx-auto" style="max-width:560px;color:#64748b;font-size:1.05rem;">
            Have a question, suggestion, or just want to say hi? We would love to hear from you.
            Fill out the form below and we will get back to you as soon as possible.
        </p>
    </div>
</div>

<div class="container my-5">
    <div class="row g-5 align-items-start">

        <!-- Contact Form -->
        <div class="col-lg-7 fade-up">
            <div class="discussion-box">
                <h4 class="section-title">Send a <span>Message</span></h4>
                <?php if (isset($_GET['sent'])): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <strong>Message sent!</strong> We will get back to you soon.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>
                <form action="contact.php?sent=1" method="post">
                    <div class="mb-3">
                        <label class="form-label">Your Name</label>
                        <input type="text" class="form-control" name="name" placeholder="Enter your name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" class="form-control" name="email" placeholder="Enter your email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subject</label>
                        <input type="text" class="form-control" name="subject" placeholder="What is this about?">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea class="form-control" name="message" rows="5" placeholder="Write your message here..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary px-5">Send Message &rarr;</button>
                </form>
            </div>
        </div>

        <!-- Contact Info -->
        <div class="col-lg-5 fade-up">
            <div class="discussion-box mb-4">
                <div style="font-size:1.8rem;margin-bottom:.5rem;">📧</div>
                <h6 style="font-weight:700;">Email Us</h6>
                <p class="text-muted mb-0" style="font-size:.9rem;">support@idiscuss.com</p>
            </div>
            <div class="discussion-box mb-4">
                <div style="font-size:1.8rem;margin-bottom:.5rem;">💬</div>
                <h6 style="font-weight:700;">Community Forum</h6>
                <p class="text-muted mb-0" style="font-size:.9rem;">Post your question directly in the forum and get answers from the community.</p>
                <a href="/forums" class="btn btn-primary btn-sm mt-3">Go to Forums &rarr;</a>
            </div>
            <div class="discussion-box">
                <div style="font-size:1.8rem;margin-bottom:.5rem;">🕐</div>
                <h6 style="font-weight:700;">Response Time</h6>
                <p class="text-muted mb-0" style="font-size:.9rem;">We typically respond within 24-48 hours on business days.</p>
            </div>
        </div>
    </div>
</div>

<?php include 'partials/_footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
