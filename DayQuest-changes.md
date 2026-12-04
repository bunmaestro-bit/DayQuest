# DayQuest: overall changes

## What is different

| Area | Before | Now |
|---|---|---|
| Saving results | Showed "Bad response" on your live site | New save route, clearer error messages, no double saves on retry |
| Shape Hunt | Answer by tapping or speaking | Answer by tapping, with Ask the Owl for help |
| Color Pop | Answer by tapping or speaking | Answer by tapping, with Ask the Owl for help |
| Letter Match and Counting Quest | Say your answer button | Say your answer to the owl button with a moving owl; voice logic unchanged |
| Voice-over | Device default voice | Female English voice where the device has one |

The camera and drawing features tried earlier are not part of this final version.
The Owl Helper uses fixed clues and removes wrong choices at random. It is not a trained AI.

## New files

| File | Change |
|---|---|
| `assets/js/owl.js` | The Owl Helper and its clues. |
| `pages/save.php` | Saves scores and lesson progress. |

## Changed files

| File | Change |
|---|---|
| `api/scores.php` | Shows a database error number if saving fails. |
| `assets/css/play.css` | Styles for the Owl Helper and the moving owl button. |
| `assets/js/common.js` | New way of sending saves; girl voice-over. |
| `assets/js/game.js` | Save fix, Owl Helper in Shape Hunt and Color Pop, new voice button. |
| `assets/js/lesson.js` | Lesson progress uses the new save route. |
| `includes/bootstrap.php` | Wording of one code comment. |
| `includes/functions.php` | Adds a version number to asset links so devices load new files. |
| `includes/repository.php` | Writes learner and game names together with the score. |
| `index.php` | Adds the save route. |
| `pages/lesson.php` | Passes the save address and security token to the page. |
| `pages/play.php` | Same, and loads the Owl Helper for Shape Hunt and Color Pop. |
| `sw.js` | New cache version and file list. |

## How to apply

1. Unzip DayQuestWeb-complete.zip.
2. Upload the contents of its Website folder over the files on your host, keeping the same folders.
3. If you uploaded an earlier version, you may delete assets/js/ai.js and assets/js/ai-models.js.
4. Press Ctrl + F5 and play each game once.

## Still to check on your live site

- A finished game shows as saved and appears on the Progress page.
- Say your answer to the owl works with a real microphone.
- The voice-over sounds right on your device.
