<?php
/** Expects $scoreRows (from recent_scores()) and optional $highlightLearner (int). */
$highlightLearner = $highlightLearner ?? 0;
?>
<?php if (!$scoreRows): ?>
  <p class="muted">No games played yet.</p>
<?php else: ?>
<div class="table-wrap">
<table class="scores stack">
  <thead><tr><th>Who</th><th>Game</th><th>Score</th><th>⭐</th><th>When</th></tr></thead>
  <tbody>
  <?php foreach ($scoreRows as $r): ?>
    <tr class="<?= (int) $r['learner_id'] === (int) $highlightLearner ? 'me' : '' ?>">
      <td data-label="Who"><a href="<?= e(page_url('progress', ['learner' => $r['learner_id']])) ?>"><b><?= e($r['learner_name']) ?></b></a></td>
      <td data-label="Game"><?= e($r['game']) ?></td>
      <td data-label="Score"><b><?= e($r['score']) ?>/<?= e($r['total']) ?></b> <small class="muted">(<?= e($r['score_pct']) ?>%)</small></td>
      <td data-label="Stars"><?= e($r['stars_earned']) ?></td>
      <td class="muted" data-label="When"><?= e(date('j M, g:i a', strtotime($r['played_at']))) ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php endif; ?>
