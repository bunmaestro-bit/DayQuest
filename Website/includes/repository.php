<?php
/** All database queries for learners, games, scores and lessons. */

const GENDERS = ['Male', 'Female'];

/* ---------- learners ---------- */
/** Same result as the v_learner_progress view, written as a plain query so it works on hosts
 *  that do not allow CREATE VIEW. */
const LEARNER_PROGRESS_SQL =
    'SELECT l.id AS learner_id, l.user_id, l.name, l.age, l.gender,
            COALESCE(SUM(s.stars_earned), 0)                 AS stars,
            COUNT(s.id)                                      AS activities_done,
            COALESCE(ROUND(AVG(s.score * 100 / s.total)), 0) AS average_score_pct
       FROM learners l
       LEFT JOIN game_scores s ON s.learner_id = l.id
      GROUP BY l.id, l.user_id, l.name, l.age, l.gender';

function get_learners(int $userId): array
{
    $stmt = db()->prepare('SELECT * FROM (' . LEARNER_PROGRESS_SQL . ') p WHERE user_id = ? ORDER BY name');
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

function find_learner(int $userId, int $learnerId): ?array
{
    $stmt = db()->prepare('SELECT * FROM (' . LEARNER_PROGRESS_SQL . ') p WHERE user_id = ? AND learner_id = ?');
    $stmt->execute([$userId, $learnerId]);
    return $stmt->fetch() ?: null;
}

/** @return array{ok:bool,error?:string,id?:int} */
function add_learner(int $userId, string $name, $age, ?string $gender): array
{
    $name = trim($name);
    if ($name === '') {
        return ['ok' => false, 'error' => 'Learner name is required.'];
    }
    if (mb_strlen($name) > 100) {
        return ['ok' => false, 'error' => 'Learner name can have at most 100 characters.'];
    }
    if ($age !== null && $age !== '' && !preg_match('/^\d+$/', (string) $age)) {
        return ['ok' => false, 'error' => 'Age must be a whole number between 1 and 18.'];
    }
    $age = ($age === '' || $age === null) ? null : (int) $age;
    if ($age !== null && ($age < 1 || $age > 18)) {
        return ['ok' => false, 'error' => 'Age must be between 1 and 18.'];
    }
    if (!in_array($gender, GENDERS, true)) {
        return ['ok' => false, 'error' => 'Please choose Male or Female.'];
    }
    $stmt = db()->prepare('INSERT INTO learners (user_id, name, age, gender) VALUES (?, ?, ?, ?)');
    $stmt->execute([$userId, $name, $age, $gender]);
    return ['ok' => true, 'id' => (int) db()->lastInsertId()];
}

/** Also removes the learner's scores and lesson progress (ON DELETE CASCADE). */
function delete_learner(int $userId, int $learnerId): bool
{
    $stmt = db()->prepare('DELETE FROM learners WHERE id = ? AND user_id = ?');
    $stmt->execute([$learnerId, $userId]);
    return $stmt->rowCount() > 0;
}

/* ---------- games & scores ---------- */
function get_games(): array
{
    return db()->query('SELECT id, code, title, rounds FROM games ORDER BY id')->fetchAll();
}

/** Latest result per game for one learner (score is NULL when never played). */
function latest_scores(int $learnerId): array
{
    $stmt = db()->prepare(
        'SELECT g.id, g.code, g.title, s.score, s.total, s.played_at
           FROM games g
      LEFT JOIN game_scores s
             ON s.id = (SELECT MAX(id) FROM game_scores WHERE learner_id = ? AND game_id = g.id)
       ORDER BY g.id'
    );
    $stmt->execute([$learnerId]);
    return $stmt->fetchAll();
}

/** Column names that the game_scores table really has on this server. @return string[] */
function score_columns(): array
{
    $rows = db()->query('SHOW COLUMNS FROM game_scores')->fetchAll(PDO::FETCH_ASSOC);
    return array_column($rows, 'Field');
}

/**
 * Makes sure the database shows WHO scored. Safe to run any number of times:
 *  - adds game_scores.learner_name / game_title if they are missing,
 *  - fills them in for rows that have none,
 *  - installs the trigger that fills them for new rows,
 *  - (re)creates the views v_score_history and v_latest_scores.
 * Best effort: if MySQL refuses (no privileges), the website still works because
 * recent_scores() joins the tables directly.
 *
 * @return string[] what was done / what failed
 */
function ensure_score_schema(bool $force = false): array
{
    $log = [];
    if (!$force && !empty($_SESSION['score_schema_ok'])) {
        return $log;
    }
    $pdo = db();
    $run = function (string $label, string $sql) use ($pdo, &$log): bool {
        try {
            $pdo->exec($sql);
            $log[] = 'OK    ' . $label;
            return true;
        } catch (Throwable $e) {
            $log[] = 'FAIL  ' . $label . ' -> ' . $e->getMessage();
            return false;
        }
    };

    try {
        $cols = score_columns();
    } catch (Throwable $e) {
        // Best effort only: never stop a score from being saved or listed.
        return ['FAIL  read columns of game_scores -> ' . $e->getMessage()];
    }

    $ok = true;
    if (!in_array('learner_name', $cols, true)) {
        $ok = $run('add column learner_name', 'ALTER TABLE game_scores ADD COLUMN learner_name VARCHAR(100) NULL AFTER learner_id') && $ok;
    }
    if (!in_array('game_title', $cols, true)) {
        $ok = $run('add column game_title', 'ALTER TABLE game_scores ADD COLUMN game_title VARCHAR(60) NULL AFTER game_id') && $ok;
    }
    $ok = $run('fill names on existing scores',
        'UPDATE game_scores s JOIN learners l ON l.id = s.learner_id JOIN games g ON g.id = s.game_id
            SET s.learner_name = l.name, s.game_title = g.title
          WHERE s.learner_name IS NULL OR s.game_title IS NULL OR s.learner_name <> l.name') && $ok;
    // Trigger and views are optional extras (many shared hosts forbid them): never let them fail the check.
    $run('drop old trigger', 'DROP TRIGGER IF EXISTS trg_game_scores_names');
    $run('create trigger for new scores',
        'CREATE TRIGGER trg_game_scores_names BEFORE INSERT ON game_scores FOR EACH ROW
           SET NEW.learner_name = (SELECT name  FROM learners WHERE id = NEW.learner_id),
               NEW.game_title   = (SELECT title FROM games    WHERE id = NEW.game_id)');
    $run('create view v_score_history',
        'CREATE OR REPLACE VIEW v_score_history AS
         SELECT s.id AS score_id, s.learner_id, l.user_id, l.name AS learner_name,
                g.code AS game_code, g.title AS game, s.score, s.total,
                ROUND(s.score * 100 / s.total) AS score_pct, s.stars_earned, s.played_at
           FROM game_scores s
           JOIN learners l ON l.id = s.learner_id
           JOIN games g    ON g.id = s.game_id');
    $run('create view v_latest_scores',
        'CREATE OR REPLACE VIEW v_latest_scores AS
         SELECT s.learner_id, l.name AS learner_name, l.user_id, g.title AS game, s.score, s.total,
                ROUND(s.score * 100 / s.total) AS score_pct, s.played_at
           FROM game_scores s
           JOIN learners l ON l.id = s.learner_id
           JOIN games g    ON g.id = s.game_id
          WHERE s.id = (SELECT MAX(s2.id) FROM game_scores s2
                         WHERE s2.learner_id = s.learner_id AND s2.game_id = s.game_id)');
    if ($ok) {
        $_SESSION['score_schema_ok'] = true;
    }
    return $log;
}

/**
 * Recent finished games with the learner's NAME (newest first).
 * Pass $learnerId to limit it to one learner.
 */
function recent_scores(int $userId, int $limit = 10, ?int $learnerId = null): array
{
    ensure_score_schema();
    $sql = 'SELECT s.id AS score_id, s.learner_id, l.name AS learner_name, g.title AS game,
                   s.score, s.total, ROUND(s.score * 100 / s.total) AS score_pct,
                   s.stars_earned, s.played_at
              FROM game_scores s
              JOIN learners l ON l.id = s.learner_id
              JOIN games g    ON g.id = s.game_id
             WHERE l.user_id = ?';
    $args = [$userId];
    if ($learnerId) {
        $sql .= ' AND s.learner_id = ?';
        $args[] = $learnerId;
    }
    $sql .= ' ORDER BY s.played_at DESC, s.id DESC LIMIT ' . max(1, min(200, $limit));
    $stmt = db()->prepare($sql);
    $stmt->execute($args);
    return $stmt->fetchAll();
}

/** @return array{ok:bool,error?:string} */
function record_score(int $userId, int $learnerId, string $gameCode, int $score, ?int $total = null): array
{
    $learner = find_learner($userId, $learnerId);
    if (!$learner) {
        return ['ok' => false, 'error' => 'Learner not found.'];
    }
    ensure_score_schema();
    $g = db()->prepare('SELECT id, title, rounds FROM games WHERE code = ?');
    $g->execute([$gameCode]);
    $game = $g->fetch();
    if (!$game) {
        return ['ok' => false, 'error' => 'Unknown game.'];
    }
    $total = $total ?: (int) $game['rounds'];
    if ($score < 0 || $score > $total) {
        return ['ok' => false, 'error' => "Score must be between 0 and $total."];
    }
    // The app awards one star per correct answer.
    $row = [
        'learner_id'   => $learnerId,
        'game_id'      => $game['id'],
        'score'        => $score,
        'total'        => $total,
        'stars_earned' => $score,
    ];
    // Write the names in the same INSERT when the table has those columns. This works
    // without the database trigger (many free hosts do not allow triggers), also when
    // the columns are required (NOT NULL).
    try {
        $cols = score_columns();
    } catch (Throwable $e) {
        $cols = [];
    }
    if (in_array('learner_name', $cols, true)) {
        $row['learner_name'] = $learner['name'];
    }
    if (in_array('game_title', $cols, true)) {
        $row['game_title'] = $game['title'];
    }
    $stmt = db()->prepare(
        'INSERT INTO game_scores (' . implode(', ', array_keys($row)) . ')
         VALUES (' . implode(', ', array_fill(0, count($row), '?')) . ')'
    );
    $stmt->execute(array_values($row));
    return ['ok' => true];
}

/* ---------- lessons ---------- */
function get_lessons(): array
{
    $lessons = db()->query('SELECT id, code, title FROM lessons ORDER BY id')->fetchAll();
    $items = db()->query('SELECT lesson_id, position, label, detail FROM lesson_items ORDER BY lesson_id, position')->fetchAll();
    foreach ($lessons as &$lesson) {
        $lesson['items'] = array_values(array_filter($items, fn($i) => (int) $i['lesson_id'] === (int) $lesson['id']));
    }
    return $lessons;
}

/** "n / total learned" per lesson for one learner. */
function lesson_counts(int $learnerId): array
{
    $stmt = db()->prepare(
        'SELECT ls.id, ls.title, COUNT(i.id) AS total, COUNT(p.lesson_item_id) AS learned
           FROM lessons ls
           JOIN lesson_items i ON i.lesson_id = ls.id
      LEFT JOIN learner_lesson_progress p ON p.lesson_item_id = i.id AND p.learner_id = ?
       GROUP BY ls.id, ls.title ORDER BY ls.id'
    );
    $stmt->execute([$learnerId]);
    return $stmt->fetchAll();
}

/**
 * Lesson cards a learner has already opened, as 1-based positions.
 * @return int[]
 */
function learned_positions(int $learnerId, string $lessonCode): array
{
    $stmt = db()->prepare(
        'SELECT i.position
           FROM learner_lesson_progress p
           JOIN lesson_items i ON i.id = p.lesson_item_id
           JOIN lessons ls     ON ls.id = i.lesson_id
          WHERE p.learner_id = ? AND ls.code = ?
          ORDER BY i.position'
    );
    $stmt->execute([$learnerId, $lessonCode]);
    return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
}

/** Marks one lesson card as learned (safe to call repeatedly). @return array{ok:bool,error?:string} */
function mark_learned(int $userId, int $learnerId, string $lessonCode, int $position): array
{
    if (!find_learner($userId, $learnerId)) {
        return ['ok' => false, 'error' => 'Learner not found.'];
    }
    $stmt = db()->prepare(
        'SELECT i.id FROM lesson_items i JOIN lessons ls ON ls.id = i.lesson_id
          WHERE ls.code = ? AND i.position = ?'
    );
    $stmt->execute([$lessonCode, $position]);
    $itemId = $stmt->fetchColumn();
    if (!$itemId) {
        return ['ok' => false, 'error' => 'Unknown lesson item.'];
    }
    db()->prepare('INSERT IGNORE INTO learner_lesson_progress (learner_id, lesson_item_id) VALUES (?, ?)')
        ->execute([$learnerId, $itemId]);
    return ['ok' => true];
}

/**
 * Which learner is playing in the browser. Order: ?learner=ID, then the last
 * choice kept in the session, then the first learner. 0 = practice mode
 * (nothing is saved).
 */
function pick_learner(array $learners): int
{
    $want = $_GET['learner'] ?? ($_SESSION['learner_id'] ?? null);
    if ($want !== null && (string) $want === '0') {
        $_SESSION['learner_id'] = 0;
        return 0;
    }
    foreach ($learners as $l) {
        if ((int) $l['learner_id'] === (int) $want) {
            $_SESSION['learner_id'] = (int) $want;
            return (int) $want;
        }
    }
    return $learners ? (int) $learners[0]['learner_id'] : 0;
}
