<?php
require_once 'functions.php';
require_once 'functions.php'; // Safe even if this file is included again.

$featuredCourses = [
  [
    'title' => 'Build Your First Website',
    'description' => 'Start with HTML and CSS foundations, then turn a blank page into something useful.',
    'image' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=900&q=85',
    'alt' => 'Laptop displaying code in a dark workspace',
    'category' => ['Level' => 'Beginner', 'Length' => '6 weeks', 'Type' => 'Web development'],
  ],
  [
    'title' => 'Study With Intention',
    'description' => 'Learn small habits that make difficult subjects feel more manageable.',
    'image' => 'https://images.unsplash.com/photo-1456324504439-367cee3b3c32?auto=format&fit=crop&w=900&q=85',
    'alt' => 'Notebook, pen, and coffee ready for focused study',
    'category' => ['Level' => 'Beginner', 'Length' => '4 weeks', 'Type' => 'Study skills'],
  ],
  [
    'title' => 'Learn Python By Building',
    'description' => 'Practice programming fundamentals by making small projects that grow your confidence.',
    'image' => 'https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=900&q=85',
    'alt' => 'Team members discussing ideas around a table',
    'category' => ['Level' => 'Intermediate', 'Length' => '9 weeks', 'Type' => 'Programming'],
  ],
];

$beginnerCourses = getCoursesByLevel($featuredCourses, 'Beginner');
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
$courseCount = count($featuredCourses);
$beginnerCount = count($beginnerCourses);
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta
      name="description"
      content="Gyan is a student learning resource platform for focused study and practical learning."
    />
    <title>Gyan | Student Learning Resource Platform</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Manrope:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <header class="site-header" id="home">
      <nav class="nav container" aria-label="Main navigation">
        <a class="brand" href="index.php#home"><span class="brand-mark">✦</span> Gyan</a>
        <ul class="nav-links">
          <li><a class="active" href="index.php#home">Home</a></li>
          <li><a href="index.php#resources">Resources</a></li>
          <li><a href="index.php#study-room">Study room</a></li>
          <li><a href="index.php#about">About</a></li>
        </ul>
        <a class="button button-dark" href="#resources"
          >Explore resources <span>↗</span></a
        >
      </nav>
    </header>
    <main>
      <section class="hero container" aria-labelledby="hero-title">
        <div class="hero-copy">
          <p class="eyebrow">Your curious mind, supported</p>
          <h1 id="hero-title">Make space for<br /><em>better learning.</em></h1>
          <p class="hero-intro">
            A calm corner of the internet for students who want to understand
            more, practice often, and keep moving forward.
          </p>
          <div class="hero-actions">
            <a class="button button-accent" href="#resources"
              >Find your next resource <span>→</span></a
            ><a class="text-link" href="#study-room"
              >Visit the study room <span>↗</span></a
            >
          </div>
          <div class="hero-note">
            <span class="note-dot"></span
            ><span
              ><strong>Fresh this week</strong><br />Three new ways to learn
              about the web</span
            >
          </div>
        </div>
        <figure class="hero-figure">
          <img
            src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1200&q=85"
            alt="Students collaborating around a laptop at a study table"
          />
          <figcaption><span>01</span> Learning is better together.</figcaption>
        </figure>
      </section>
      <section
        class="stats container"
        aria-label="Gyan platform highlights"
      >
        <div><strong><?= $courseCount ?></strong><span>featured courses</span></div>
        <div><strong><?= $beginnerCount ?></strong><span>beginner courses</span></div>
        <div><strong>24/7</strong><span>your study space</span></div>
      </section>
      <section class="content-layout container" id="resources">
        <div class="content-main">
          <div class="section-heading">
            <div>
              <p class="eyebrow">Browse and begin</p>
              <h2>Resources for<br /><em>where you are.</em></h2>
            </div>
            <a class="text-link" href="#course-overview"
              >View all <span>↗</span></a
            >
          </div>
          <div class="resource-grid" id="all-resources">
            <?php foreach ($featuredCourses as $index => $course): ?>
              <article class="resource-card<?= $index === 0 ? ' resource-card-featured' : '' ?>">
                <div class="card-image">
                  <img src="<?= htmlspecialchars($course['image']) ?>" alt="<?= htmlspecialchars($course['alt']) ?>" />
                  <span class="card-tag<?= $index > 0 ? ' card-tag-light' : '' ?>"><?= $index === 0 ? 'Popular path' : htmlspecialchars($course['category']['Type']) ?></span>
                </div>
                <div class="card-body">
                  <p class="card-kicker"><?= htmlspecialchars($course['category']['Type']) ?> · <?= htmlspecialchars($course['category']['Length']) ?></p>
                  <h3><?= htmlspecialchars($course['title']) ?></h3>
                  <p><?= htmlspecialchars($course['description']) ?></p>
                  <a class="arrow-link" href="#course-overview">View course details <span>→</span></a>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
          <div class="course-tools" id="course-overview" aria-labelledby="course-tools-title">
            <p class="eyebrow">Built with PHP arrays</p>
            <h3 id="course-tools-title">Beginner courses</h3>
            <div class="beginner-list">
              <?php foreach ($beginnerCourses as $course): ?>
                <span><?= htmlspecialchars($course['title']) ?> · <?= htmlspecialchars($course['category']['Length']) ?></span>
              <?php endforeach; ?>
            </div>
            <h3>Course at a glance</h3>
            <ul class="course-summary-list">
              <?php foreach ($courseSummaries as $summary): ?>
                <li><?= htmlspecialchars($summary) ?></li>
              <?php endforeach; ?>
            </ul>
            <p class="total-study-time">Total study time: <?= htmlspecialchars(formatDuration($totalWeeks)) ?></p>
          </div>
        </div>
        <aside class="sidebar" id="study-room" aria-labelledby="sidebar-title">
          <div class="sidebar-heading">
            <p class="eyebrow">The study room</p>
            <h2 id="sidebar-title">A little focus<br />goes a long way.</h2>
          </div>
          <div class="audio-player">
            <div class="audio-top">
              <span class="play-icon">▶</span>
              <div>
                <strong>Focus playlist</strong>
                ><span>Ambient study session · 32 min</span>
              </div>
            </div>
            <audio controls preload="none">
              <source
                src="https://cdn.pixabay.com/audio/2022/10/18/audio_9462c1e5a8.mp3"
                type="audio/mpeg"
              />
              Your browser does not support audio.
            </audio>
          </div>
          <div class="video-card">
            <p class="card-kicker">Watch and learn</p>
            <h3>Python practice</h3>
            <div class="youtube-frame">
              <iframe
                src="https://www.youtube.com/embed/kqtD5dpn9C8"
                title="Python for beginners tutorial"
                loading="lazy"
                allow="
                  accelerometer;
                  autoplay;
                  clipboard-write;
                  encrypted-media;
                  gyroscope;
                  picture-in-picture;
                "
                allowfullscreen
              ></iframe>
            </div>
            <p class="video-note">A short, beginner-friendly Python lesson.</p>
          </div>
          <div class="announcement">
            <span class="announcement-icon" aria-hidden="true">✦</span>
            <div>
              <p class="card-kicker">On the noticeboard</p>
              <p>
                Share what you made this week. Your small win might help someone
                else begin.
              </p>
              <a class="arrow-link" href="mailto:hello@gyan.study"
                >Say hello <span>→</span></a
              >
            </div>
          </div>
        </aside>
      </section>
      <section class="about container" id="about" aria-labelledby="about-title">
        <div>
          <p class="eyebrow">Why Gyan?</p>
          <h2 id="about-title">Useful things.<br /><em>Human pace.</em></h2>
        </div>
        <div class="about-copy">
          <p>
            Learning does not have to feel like an endless scroll. Gyan
            brings the right starting points together so you can spend less time
            searching and more time making progress.
          </p>
          <ul>
            <li><span>01</span> Clear, beginner-friendly explanations</li>
            <li><span>02</span> Practical resources you can use today</li>
            <li><span>03</span> A community that celebrates the process</li>
          </ul>
        </div>
      </section>
    </main>
    <footer class="site-footer">
      <div class="container footer-inner">
        <a class="brand" href="index.php#home"
          ><span class="brand-mark">✦</span> Gyan</a
        >
        <p>Made for the next question.</p>
        <div class="footer-links">
          <a href="#resources">Resources</a><a href="#about">About</a
          ><a href="mailto:hello@gyan.study">Contact</a>
        </div>
      </div>
      <div class="container footer-bottom">
        <span>© 2026 Gyan Learning Platform</span
        ><span>Student project · Week 2 workshop</span>
      </div>
    </footer>
  </body>
</html>
