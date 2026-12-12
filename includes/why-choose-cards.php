<?php
$why_choose_cards = [
  [
    'icon'  => 'includes/assets/icons/pen.svg',
    'title' => 'Built by HR Experts Who Know What Works',
    'text'  => 'You’ll be guided by someone who’s been on the other side of the hiring table',
  ],
  [
    'icon'  => 'includes/assets/icons/user.svg',
    'title' => 'Tailored to Your Role, Industry & Experience',
    'text'  => 'Whether you\'re starting out or aiming for a leadership role, your resume will reflect your path',
  ],
  [
    'icon'  => 'includes/assets/icons/computer.svg',
    'title' => 'Designed to Beat Hiring Software (ATS)',
    'text'  => 'No more guessing. Your resume will be formatted and written to pass automated filters with ease',
  ],
  [
    'icon'  => 'includes/assets/icons/ruler.svg',
    'title' => 'Results You Can Measure',
    'text'  => '95% of clients land interview calls within just 30 days',
  ],
];
?>
<?php foreach ($why_choose_cards as $card): ?>
  <article class="why-card">
    <div class="why-card-icon-wrap">
      <img
        src="<?= htmlspecialchars($card['icon'], ENT_QUOTES, 'UTF-8') ?>"
        alt=""
        class="why-card-icon"
        aria-hidden="true"
      >
    </div>
    <div class="why-card-content">
      <h3 class="why-card-title"><?= htmlspecialchars($card['title'], ENT_QUOTES, 'UTF-8') ?></h3>
      <p class="why-card-text"><?= htmlspecialchars($card['text'], ENT_QUOTES, 'UTF-8') ?></p>
    </div>
  </article>
<?php endforeach; ?>
