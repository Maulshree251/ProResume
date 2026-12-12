<?php
$feature_cards = [
  [
    'image' => 'includes/assets/images/what-you-get-resume.svg',
    'title' => 'A Resume Format That Gets You Interviews',
    'text'  => 'Get a professionally written, keyword-optimized resume that lands in recruiter inboxes',
  ],
  [
    'image' => 'includes/assets/images/what-you-get-cover-letter.svg',
    'title' => 'A Cover Letter Style That Stands Out Strong',
    'text'  => 'Stand out with a cover letter that speaks directly to the role and reflects your strengths',
  ],
  [
    'image' => 'includes/assets/images/what-you-get-linkedin.svg',
    'title' => 'A LinkedIn Profile That Works For You',
    'text'  => 'Attract the right eyes, start conversations, and show up in recruiter searches',
  ],
  [
    'image' => 'includes/assets/images/what-you-get-interview.svg',
    'title' => 'An Interview Strategy That Builds Confidence',
    'text'  => 'Interview preparation with real HR professionals so you speak clearly confidently',
  ],
];
?>
<?php foreach ($feature_cards as $card): ?>
  <article class="feature-card">
    <div class="feature-card-media">
      <img
        src="<?= htmlspecialchars($card['image'], ENT_QUOTES, 'UTF-8') ?>"
        alt="<?= htmlspecialchars($card['title'], ENT_QUOTES, 'UTF-8') ?>"
        class="feature-card-img"
      >
    </div>
    <div class="feature-card-body">
      <h3 class="feature-card-title"><?= htmlspecialchars($card['title'], ENT_QUOTES, 'UTF-8') ?></h3>
      <p class="feature-card-text"><?= htmlspecialchars($card['text'], ENT_QUOTES, 'UTF-8') ?></p>
    </div>
  </article>
<?php endforeach; ?>
