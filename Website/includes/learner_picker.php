<?php
/**
 * "Who is playing?" selector for the in-browser lessons and games.
 * Expects: $learners, $learnerId (0 = practice), $pickerPage (string) and
 *          optional $pickerExtra (array of hidden query params, e.g. ['code' => 'colors']).
 */
$pickerExtra = $pickerExtra ?? [];
?>
<form method="get" action="<?= e(url('index.php')) ?>" class="picker">
  <input type="hidden" name="page" value="<?= e($pickerPage) ?>">
  <?php foreach ($pickerExtra as $k => $v): ?><input type="hidden" name="<?= e($k) ?>" value="<?= e($v) ?>"><?php endforeach; ?>
  <label>Who is playing?
    <select name="learner" data-autosubmit>
      <?php foreach ($learners as $l): ?>
        <option value="<?= (int) $l['learner_id'] ?>" <?= (int) $l['learner_id'] === $learnerId ? 'selected' : '' ?>><?= e($l['name']) ?></option>
      <?php endforeach; ?>
      <option value="0" <?= $learnerId === 0 ? 'selected' : '' ?>>Practice (don't save)</option>
    </select>
  </label>
  <noscript><button class="btn btn-small" type="submit">Go</button></noscript>
</form>
<?php if ($learnerId === 0): ?>
  <p class="muted small">
    <?= $learners ? 'Practice mode: stars and scores are not saved.' : 'No learners yet, so this is practice mode and nothing is saved.' ?>
    <?php if (!$learners): ?><a href="<?= e(page_url('learners')) ?>">Add a learner</a> to keep their progress.<?php endif; ?>
  </p>
<?php endif; ?>
