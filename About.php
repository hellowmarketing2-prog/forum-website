<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About — iDiscuss</title>
</head>
<body>

<?php include 'partials/_header.php'; ?>

<!-- Hero -->
<div class="container my-5 fade-up">
    <div class="hero-section text-center">
        <span class="badge-cat">About Us</span>
        <h1 class="mt-3">What is <span style="background:linear-gradient(135deg,#6366f1,#06b6d4);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">iDiscuss?</span></h1>
        <p class="mt-3 mx-auto" style="max-width:620px;color:#64748b;font-size:1.05rem;">
            iDiscuss is a developer-focused forum where programmers of all levels come together to ask questions,
            share knowledge, and grow as a community. Whether you are a beginner or a seasoned pro — you belong here.
        </p>
        <a href="/forums" class="btn btn-primary mt-4 px-5">Explore Forums &rarr;</a>
    </div>
</div>

<!-- Mission + Values -->
<div class="container my-5">
    <div class="text-center mb-5">
        <h2 class="section-title d-inline-block">Our <span>Mission</span></h2>
        <p class="text-muted mx-auto mt-2" style="max-width:600px;">
            To build a friendly, open, and collaborative space where every developer — regardless of skill level —
            can find answers, share experiences, and keep growing.
        </p>
    </div>

    <div class="row g-4">
        <div class="col-md-4 fade-up">
            <div class="cat-card text-center p-4">
                <div style="font-size:2.5rem;margin-bottom:.75rem;">🤝</div>
                <h5 style="font-weight:700;color:#4f46e5;">Collaboration</h5>
                <p class="text-muted" style="font-size:.9rem;">We encourage open discussions and teamwork. Learn from others, solve problems together, and build connections that last.</p>
            </div>
        </div>
        <div class="col-md-4 fade-up">
            <div class="cat-card text-center p-4">
                <div style="font-size:2.5rem;margin-bottom:.75rem;">📚</div>
                <h5 style="font-weight:700;color:#4f46e5;">Knowledge Sharing</h5>
                <p class="text-muted" style="font-size:.9rem;">Freely share what you know. From quick tips to deep dives — every contribution helps someone level up their skills.</p>
            </div>
        </div>
        <div class="col-md-4 fade-up">
            <div class="cat-card text-center p-4">
                <div style="font-size:2.5rem;margin-bottom:.75rem;">🌍</div>
                <h5 style="font-weight:700;color:#4f46e5;">Inclusivity</h5>
                <p class="text-muted" style="font-size:.9rem;">Developers of all backgrounds, skill levels, and cultures are welcome. We keep it respectful, safe, and supportive.</p>
            </div>
        </div>
    </div>
</div>

<!-- Categories we cover -->
<div class="container my-5 fade-up">
    <div class="discussion-box">
        <h4 class="section-title">Topics We <span>Cover</span></h4>
        <div class="row g-3 mt-1">
            <?php
            $topics = ['Python','JavaScript','Web Design','C / C++','Databases','General Programming'];
            foreach ($topics as $t) {
                echo '<div class="col-auto"><span class="badge-cat" style="font-size:.85rem;padding:.4rem 1rem;">' . $t . '</span></div>';
            }
            ?>
        </div>
    </div>
</div>

<!-- Stats -->
<div class="container my-5 fade-up">
    <div class="row g-4 text-center">
        <div class="col-md-4">
            <div class="cat-card p-4">
                <div style="font-size:2.2rem;font-weight:800;color:#6366f1;">6+</div>
                <div class="text-muted mt-1">Categories</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="cat-card p-4">
                <div style="font-size:2.2rem;font-weight:800;color:#06b6d4;">100%</div>
                <div class="text-muted mt-1">Free to Use</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="cat-card p-4">
                <div style="font-size:2.2rem;font-weight:800;color:#10b981;">Open</div>
                <div class="text-muted mt-1">Community Driven</div>
            </div>
        </div>
    </div>
</div>

<!-- CTA -->
<div class="container my-5 fade-up">
    <div class="hero-section text-center">
        <h2 style="font-weight:800;color:#4f46e5;">Ready to Join the Discussion?</h2>
        <p class="text-muted mt-2 mb-4">Sign up for free and start asking questions, sharing answers, and connecting with developers worldwide.</p>
        <button class="btn btn-primary px-5" data-bs-toggle="modal" data-bs-target="#signupModal">Create Free Account &rarr;</button>
    </div>
</div>

<?php include 'partials/_footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
