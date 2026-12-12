<?php
$ai_reason_cards = [
  [
    'icon'  => 'includes/assets/icons/link.svg',
    'title' => 'Context Matters',
    'text'  => 'AI can\'t understand why your experience matters or how it connects to the job you\'re targeting',
  ],
  [
    'icon'  => 'includes/assets/icons/robot.svg',
    'title' => 'Your True Voice',
    'text'  => 'Templates create cold, robotic text that fails to capture your brand and confidence.',
  ],
  [
    'icon'  => 'includes/assets/icons/people.svg',
    'title' => 'Strategic Positioning',
    'text'  => 'AI doesn’t know how to frame your strengths to make you stand out in a competitive pool',
  ],
  [
    'icon'  => 'includes/assets/icons/adaptability.svg',
    'title' => 'Ultimate Adaptability',
    'text'  => 'Templates can’t adjust your story to different roles, industries, or growth stages',
  ],
];
?>
<?php foreach ($ai_reason_cards as $card): ?>
  <article class="ai-reason-card">
    <div class="ai-reason-icon-wrap">
      <img
        src="<?= htmlspecialchars($card['icon'], ENT_QUOTES, 'UTF-8') ?>"
        alt=""
        class="ai-reason-icon"
        aria-hidden="true"
      >
    </div>
    <div class="ai-reason-content">
      <h3 class="ai-reason-title"><?= htmlspecialchars($card['title'], ENT_QUOTES, 'UTF-8') ?></h3>
      <p class="ai-reason-text"><?= htmlspecialchars($card['text'], ENT_QUOTES, 'UTF-8') ?></p>
    </div>
  </article>
<?php endforeach; ?>
