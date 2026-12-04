<?php
/** Public landing page. */
$page = 'home';
$pageTitle = 'Learning adventures for kindergarten';
require __DIR__ . '/../includes/header.php';
?>
<!-- HERO -->
<section class="hero">
  <div class="blob b1"></div><div class="blob b2"></div>
  <span class="deco d1">✦</span><span class="deco d2">✦</span><span class="deco d3">★</span>
  <div class="wrap hero-grid">
    <div class="hero-copy">
      <p class="eyebrow">📚 For kindergarten classrooms: Android app and website</p>
      <h1>Every school day is a <span class="hl">quest</span> worth taking.</h1>
      <p class="lead">DayQuest gives teachers bite-sized lessons in colors, shapes, letters and numbers, four playful mini-games, and a simple record of how each little learner is growing.</p>
      <div class="cta-row">
        <a class="btn" href="<?= e(page_url(current_user() ? 'lessons' : 'register')) ?>">▶ Play in your browser</a>
        <a class="btn btn-ghost" href="#features">Explore the app</a>
      </div>
      <ul class="chips">
        <li>🎨 Colors</li><li>🔷 Shapes</li><li>🔤 Letters</li><li>🔢 Numbers</li>
      </ul>
    </div>

    <div class="phone-stage" aria-hidden="true">
      <div class="phone">
        <div class="screen dash">
          <div class="dash-top"><span class="signout">Sign Out</span></div>
          <h3>Good Day, Teacher Jo!</h3>
          <p>Ready for today's class?</p>
          <div class="dash-grid">
            <div class="tile t-blue"><i>📚</i><b>Lessons</b></div>
            <div class="tile t-yellow"><i>🎮</i><b>Activities</b></div>
            <div class="tile t-pink"><i>👧</i><b>Learners</b></div>
            <div class="tile t-purple"><i>📊</i><b>Progress</b></div>
          </div>
        </div>
      </div>
      <div class="float f1">⭐ +5 stars</div>
      <div class="float f2">🦉 Great job!</div>
    </div>
  </div>
</section>

<!-- STATS -->
<section class="stats">
  <div class="wrap stats-grid">
    <div><b>4</b><span>core lessons</span></div>
    <div><b>4</b><span>mini-games</span></div>
    <div><b>26</b><span>letters, A to Z</span></div>
    <div><b>100%</b><span>works offline</span></div>
  </div>
</section>

<!-- FEATURES -->
<section id="features" class="section">
  <div class="wrap">
    <div class="section-head">
      <p class="eyebrow">What's inside</p>
      <h2>One home screen. Four things teachers need.</h2>
      <p>After a quick sign-in, the dashboard greets the teacher by name and puts everything for the day within one tap.</p>
    </div>
    <div class="cards4">
      <article class="card c-blue">
        <div class="icon">📚</div>
        <h3>Lessons</h3>
        <p>Tap-to-learn cards for colors, shapes, letters and numbers, with a "learned" counter for each lesson.</p>
      </article>
      <article class="card c-yellow">
        <div class="icon">🎮</div>
        <h3>Activities</h3>
        <p>Four five-round mini-games that reward correct answers with stars.</p>
      </article>
      <article class="card c-pink">
        <div class="icon">👧</div>
        <h3>Learners</h3>
        <p>Add children with their name, age and gender. Tap to view, long-press to remove.</p>
      </article>
      <article class="card c-purple">
        <div class="icon">📊</div>
        <h3>Progress</h3>
        <p>See stars, activities finished, average score and the latest result for every game.</p>
      </article>
    </div>
  </div>
</section>

<!-- LESSONS -->
<section id="lessons" class="section tint">
  <div class="wrap">
    <div class="section-head">
      <p class="eyebrow">Lessons</p>
      <h2>Learn by tapping, one card at a time.</h2>
      <p>Each lesson opens a big, friendly detail view with Previous and Next buttons, so children can explore at their own pace.</p>
    </div>

    <div class="lesson-grid">

      <article class="lesson">
        <h3>🎨 Colors</h3>
        <p>Six paint-splash swatches: Red, Blue, Yellow, Green, Purple and Orange.</p>
        <div class="swatches">
          <span style="--c:#E8362E"></span><span style="--c:#2255DD"></span><span style="--c:#F4C430"></span>
          <span style="--c:#3FA34D"></span><span style="--c:#8E44AD"></span><span style="--c:#F0932B"></span>
        </div>
        <small>0 / 6 learned</small>
      </article>

      <article class="lesson">
        <h3>🔷 Shapes</h3>
        <p>Circle, Square, Triangle, Diamond, Star and Heart, each in its own bright color.</p>
        <div class="shapes">
          <span class="sh circle"  style="--c:#E8362E"></span>
          <span class="sh square"  style="--c:#2255DD"></span>
          <span class="sh triangle" style="--c:#F4C430"></span>
          <span class="sh diamond" style="--c:#3FA34D"></span>
          <span class="sh star"    style="--c:#8E44AD"></span>
          <span class="sh heart"   style="--c:#F0932B"></span>
        </div>
        <small>0 / 6 learned</small>
      </article>

      <article class="lesson">
        <h3>🔤 Letters</h3>
        <p>All 26 letters, each paired with a picture word, from <em>A is for Apple</em> to <em>Z is for Zebra</em>.</p>
        <div class="letters">
          <span>A</span><span>B</span><span>C</span><span>D</span><span>E</span><span>F</span>
          <span>G</span><span>H</span><span>I</span><span>J</span><span>K</span><span>L</span>
        </div>
        <small>0 / 26 learned</small>
      </article>

      <article class="lesson">
        <h3>🔢 Numbers</h3>
        <p>Numbers 1 to 10 with their spelled-out names, from One all the way to Ten.</p>
        <div class="numbers">
          <span>1</span><span>2</span><span>3</span><span>4</span><span>5</span>
          <span>6</span><span>7</span><span>8</span><span>9</span><span>10</span>
        </div>
        <small>0 / 10 learned</small>
      </article>

    </div>
  </div>
</section>

<!-- GAMES -->
<section id="games" class="section">
  <div class="wrap games-layout">
    <div class="games-copy">
      <p class="eyebrow">Activities</p>
      <h2>Four mini-games. Five rounds each. Lots of stars.</h2>
      <p>Pick who is playing, then let them go. Every correct answer earns a star, and the learner's score is saved to their own profile. A friendly owl cheers them on.</p>
      <ul class="ticks">
        <li>Choose a learner first, so progress is always saved to the right child</li>
        <li>Four big answer choices that are easy for small fingers</li>
        <li>Results screen at the end of every game</li>
      </ul>
    </div>

    <div class="game-cards">
      <article class="game g1">
        <div class="demo">🦆 🦆 🦆 🦆 🦆</div>
        <h3>Counting Quest</h3>
        <p>"How many little ducks do you see?"</p>
      </article>
      <article class="game g2">
        <div class="demo big">🐱</div>
        <h3>Letter Match</h3>
        <p>"Which letter is for Cat?"</p>
      </article>
      <article class="game g3">
        <div class="demo dots"><span style="--c:#3FA34D"></span><span style="--c:#E8362E"></span><span style="--c:#2255DD"></span><span style="--c:#F4C430"></span></div>
        <h3>Color Pop</h3>
        <p>"Tap the Blue circle!"</p>
      </article>
      <article class="game g4">
        <div class="demo dots"><span class="sh star" style="--c:#8E44AD"></span><span class="sh heart" style="--c:#F0932B"></span><span class="sh triangle" style="--c:#F4C430"></span></div>
        <h3>Shape Hunt</h3>
        <p>"Find the Star!"</p>
      </article>
    </div>
  </div>
</section>

<!-- TEACHERS -->
<section id="teachers" class="section tint">
  <div class="wrap teachers-grid">
    <div class="report" aria-hidden="true">
      <div class="report-head">Progress Monitoring</div>
      <div class="learner-row active"><span class="avatar a1">M</span><div><b>Mia Santos</b><small>Age 5 · Female</small></div><em>⭐ 12</em></div>
      <div class="learner-row"><span class="avatar a2">J</span><div><b>Juan Lucas</b><small>Age 5 · Male</small></div><em>⭐ 8</em></div>
      <div class="learner-row"><span class="avatar a3">H</span><div><b>Hanna Parker</b><small>Age 5 · Female</small></div><em>⭐ 5</em></div>
      <div class="scorebox">
        <div class="mini"><small>Activities done</small><b>4</b></div>
        <div class="mini"><small>Average score</small><b>90%</b></div>
      </div>
      <div class="recent">
        <small>RECENT SCORES</small>
        <p>Letter Match <b>5/5</b></p>
        <p>Counting Quest <b>4/5</b></p>
        <p>Shape Hunt <b>5/5</b></p>
        <p>Color Pop <b>Not played yet</b></p>
      </div>
    </div>

    <div class="teachers-copy">
      <p class="eyebrow">For teachers</p>
      <h2>Know how every child is doing, at a glance.</h2>
      <p>DayQuest keeps a separate record for each learner. Stars, finished activities, average score and the latest result per game are namespaced to the child, so one learner's progress never mixes with another's.</p>
      <div class="mini-cards">
        <div><b>👧 Learner Record</b><span>Add, view and delete learners in a few taps.</span></div>
        <div><b>📊 Progress Monitoring</b><span>Pick any learner to see their full report.</span></div>
        <div><b>🔐 Teacher accounts</b><span>Sign up with an email and password, then log in.</span></div>
        <div><b>🗑 You're in control</b><span>Deleting a learner also clears their progress.</span></div>
      </div>
    </div>
  </div>
</section>

<!-- HOW -->
<section id="how" class="section">
  <div class="wrap">
    <div class="section-head">
      <p class="eyebrow">How it works</p>
      <h2>From sign-up to star chart in four steps.</h2>
    </div>
    <ol class="steps">
      <li><span>1</span><h3>Create an account</h3><p>Register with an email and password, then log in to a personal greeting.</p></li>
      <li><span>2</span><h3>Add your learners</h3><p>Enter each child's name, age and gender to build the class record.</p></li>
      <li><span>3</span><h3>Teach and play</h3><p>Explore the lessons together, then pick a learner and start a mini-game.</p></li>
      <li><span>4</span><h3>Track growth</h3><p>Open Progress to review stars, averages and recent scores for each child.</p></li>
    </ol>
  </div>
</section>

<!-- CTA -->
<section class="cta">
  <div class="wrap cta-inner">
    <img src="<?= e(asset('img/logo.png')) ?>" alt="DayQuest logo" width="120" height="120">
    <div>
      <h2>Ready for today's class?</h2>
      <p>Bring colors, shapes, letters and numbers to life, one little quest at a time.</p>
    </div>
    <?php if (current_user()): ?>
      <a class="btn btn-white" href="<?= e(page_url('dashboard')) ?>">Open dashboard →</a>
    <?php else: ?>
      <a class="btn btn-white" href="<?= e(page_url('register')) ?>">Create teacher account</a>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
