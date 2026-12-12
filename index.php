<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pro Resume - Home</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Quicksand:wght@700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="includes/css/common.css?v=<?php echo filemtime(__DIR__ . '/includes/css/common.css'); ?>">
  <link rel="stylesheet" href="includes/css/style.css?v=<?php echo filemtime(__DIR__ . '/includes/css/style.css'); ?>">
</head>
<body>

  <!-- Navigation Section -->
  <?php include __DIR__ . '/includes/header.php'; ?>

  <main>

    <!-- Hero Section -->
    <section id="hero" class="hero-section">
      <div class="container hero-grid">
        <div class="hero-content">
          <h1 class="hero-title">Your Resume <span class="text-accent">Deserves <br>a yes</span> let’s make it happen</h1>
          <p class="hero-description">
            If your resume isn’t getting responses, it’s time for an upgrade. Get an ATS-optimized resume crafted by HR experts to help you land more interviews. Our resumes are designed to get your foot in the door and place your name at the top of the shortlist
          </p>
          <div class="hero-actions">
            <a href="#what-you-get" class="btn btn-primary">
              <span>Resume Package</span>
              <img src="includes/assets/icons/arrow-right.svg" alt="" class="btn-icon" aria-hidden="true">
            </a>
            <a href="#contact" class="btn btn-outline">Contact</a>
          </div>
        </div>

        <div class="hero-visual">
          <img src="includes/assets/images/hero-banner-1280px.png" alt="Pro Resume hero showcase" class="hero-banner-single">
          <img src="includes/assets/icons/hero-bg-blob.svg?v=<?php echo filemtime(__DIR__ . '/includes/assets/icons/hero-bg-blob.svg'); ?>" alt="" class="hero-bg-blob" aria-hidden="true">
          <img src="includes/assets/icons/hero-bg-waves.svg?v=<?php echo filemtime(__DIR__ . '/includes/assets/icons/hero-bg-waves.svg'); ?>" alt="" class="hero-bg-waves" aria-hidden="true">
          <img src="includes/assets/icons/square-grid-vector.svg" alt="" class="hero-grid-vector" aria-hidden="true">

          <div class="hero-image-wrapper">
            <img src="includes/assets/images/hero-person.png" alt="Professional holding a resume" class="hero-main-img">
          </div>

          <div class="hero-stat-card hero-stat-resumes">
            <img src="includes/assets/icons/graduation-cap.svg" alt="" class="hero-stat-icon" aria-hidden="true">
            <div class="hero-stat-text">
              <strong class="hero-stat-value">260+</strong>
              <span class="hero-stat-label">Online Resume Created</span>
            </div>
          </div>

          <div class="hero-stat-card hero-stat-rating">
            <strong class="hero-rating-value">4.9</strong>
            <div class="hero-rating-details">
              <div class="rating-stars">
                <img src="includes/assets/icons/rating-stars.svg" alt="5 out of 5 stars" class="rating-stars-img">
              </div>
              <span class="hero-stat-label">Instructor Rating</span>
            </div>
          </div>

          <div class="hero-resume-badge" aria-hidden="true">
            <img src="includes/assets/icons/hero-resume-badge.svg" alt="" class="hero-resume-badge-img">
          </div>

          <div class="hero-callout">
            <img src="includes/assets/icons/hero-callout-text.svg" alt="Better Opportunities Always" class="hero-callout-text-img">
            <img src="includes/assets/icons/hero-callout-underline.svg" alt="" class="hero-callout-underline" aria-hidden="true">
            <img src="includes/assets/icons/telegram.svg" alt="" class="hero-callout-icon" aria-hidden="true">
          </div>
        </div>
      </div>
    </section>

    <!-- What You Get Section -->
    <section id="what-you-get" class="what-you-get-section">
      <div class="container">
        <div class="section-header what-you-get-header">
          <img src="includes/assets/icons/telegram.svg" alt="" class="section-deco-icon" aria-hidden="true">
          <div class="section-header-text">
            <span class="section-badge">What you Get</span>
            <h2 class="section-title">You’re not just <span class="text-accent">another applicant</span> and your resume shouldn’t look like one</h2>
          </div>
          <img src="includes/assets/icons/square-grid-vector.svg" alt="" class="section-deco-grid" aria-hidden="true">
        </div>

        <div class="what-you-get-grid">
          <?php include __DIR__ . '/includes/feature-cards.php'; ?>
        </div>
      </div>
    </section>

    <!-- Why Choose Us Section -->
    <section id="why-choose-us" class="why-choose-us-section">
      <div class="container">
        <div class="section-header why-choose-header">
          <span class="section-badge">Why Choose Us</span>
          <h2 class="section-title">Why This <span class="text-accent">Works</span> for You</h2>
          <span class="why-choose-divider" aria-hidden="true"></span>
        </div>

        <div class="why-choose-grid">
          <div class="why-choose-list-wrapper">
            <ol class="step-timeline" aria-hidden="true">
              <li class="step-timeline-item">01</li>
              <li class="step-timeline-item">02</li>
              <li class="step-timeline-item">03</li>
              <li class="step-timeline-item">04</li>
            </ol>

            <div class="why-choose-cards">
              <?php require __DIR__ . '/includes/why-choose-cards.php'; ?>
            </div>
          </div>

          <div class="why-choose-visual">
            <img src="includes/assets/images/why-choose-us.png" alt="HR expert reviewing a tailored resume" class="why-choose-img">
          </div>
        </div>
      </div>
    </section>

    <!-- Reviews Section -->
    <section id="reviews" class="reviews-section">
      <img src="includes/assets/icons/reviews-bg-decor-1.svg" alt="" class="reviews-bg-decor reviews-bg-decor-1" aria-hidden="true">
      <img src="includes/assets/icons/reviews-bg-decor-2.svg" alt="" class="reviews-bg-decor reviews-bg-decor-2" aria-hidden="true">
      <img src="includes/assets/icons/reviews-bg-decor-2-responsive.svg" alt="" class="reviews-bg-decor reviews-bg-decor-2-responsive" aria-hidden="true">

      <div class="container">
        <div class="section-header reviews-header">
          <span class="section-badge">Reviews</span>
          <h2 class="section-title">Client <span class="text-accent">success</span> Stories</h2>
        </div>

        <div class="review-card">
          <div class="review-profile">
            <img src="includes/assets/images/reviewer-anjali.webp" alt="Anjali M." class="reviewer-avatar">
            <div class="reviewer-meta">
              <h3 class="reviewer-name">Anjali M.</h3>
              <p class="reviewer-role">Certified Project Coordinator</p>
            </div>
            <div class="reviewer-rating">
              <div class="rating-stars">
                <img src="includes/assets/icons/rating-stars.svg" alt="5 out of 5 stars" class="rating-stars-img">
              </div>
              <p class="rating-verified-text">5/5 - Verified Purchase</p>
            </div>
            <span class="verified-reviews-badge">Verified Reviews</span>
          </div>

          <div class="review-body">
            <div class="review-outcomes">
              <span class="review-outcomes-label">Key Outcomes</span>
              <h3 class="review-outcomes-headline">50+ Applications, 0 Calls - 3 interviews in 1 week!</h3>
            </div>

            <img src="includes/assets/icons/quote-mark.svg?v=<?php echo filemtime(__DIR__ . '/includes/assets/icons/quote-mark.svg'); ?>" alt="" class="review-quote-icon" aria-hidden="true">

            <blockquote class="review-quote">
              Before finding this resume service, I was stuck in a frustrating job search loop. I kept applying but never heard back—over 50 applications and not even one call. I was starting to lose hope. But after getting my resume professionally rewritten and optimized for ATS, things changed dramatically. Within just one week of using my new resume, I landed three interviews! The quality, structure, and phrasing of the resume made such a huge difference. It finally represented my skills in a way that recruiters could immediately understand. I highly recommend this to anyone who feels invisible in the job market
            </blockquote>

            <div class="review-footer">
              <a href="#reviews" class="view-all-reviews-link">
                <span>View All Reviews</span>
                <img src="includes/assets/icons/chevron-down-dark.svg" alt="" aria-hidden="true">
              </a>

              <div class="review-controls">
                <button type="button" class="review-nav-btn review-prev-btn" aria-label="Previous review">
                  <img src="includes/assets/icons/chevron-left.svg" alt="" aria-hidden="true">
                </button>
                <button type="button" class="review-nav-btn review-next-btn" aria-label="Next review">
                  <img src="includes/assets/icons/chevron-right-blue.svg" alt="" aria-hidden="true">
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Why AI-Generated Resumes Hold You Back Section -->
    <section id="ai-resumes" class="ai-resumes-section">
      <div class="container">
        <div class="ai-resumes-header">
          <h2 class="section-title">Why <span class="text-accent">AI-Generated Resumes</span> <br>Will Hold You Back</h2>
          <p class="ai-resumes-intro">
            If your resume isn’t getting responses, it’s time for an upgrade. Get an ATS-optimized resume crafted by HR experts to help you land more interviews. Our resumes are designed to get your foot in the door and place your name at the top of the shortlist
          </p>
        </div>

        <div class="ai-resumes-grid">
          <div class="ai-resumes-visual">
            <img src="includes/assets/icons/rectangle-blue.svg" alt="" class="ai-visual-back">  
            <img src="includes/assets/images/ai-resume-main.png" alt="Comparison showing limitations of AI-generated resumes" class="ai-visual-main">
            <img src="includes/assets/images/ai-resume-overlay.png" alt="" class="ai-visual-overlay">
          </div>

          <div class="ai-resumes-reasons">
            <?php require __DIR__ . '/includes/ai-reason-cards.php'; ?>
          </div>
        </div>
      </div>
    </section>

  </main>

  <!-- Footer Section -->
  <?php include __DIR__ . '/includes/footer.php'; ?>

  <script>
    (function () {
      var toggle = document.querySelector('.mobile-menu-toggle');
      var header = document.querySelector('.site-header');
      if (!toggle || !header) return;
      toggle.addEventListener('click', function () {
        var expanded = header.classList.toggle('is-menu-open');
        toggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
      });
    })();
  </script>
</body>
</html>
