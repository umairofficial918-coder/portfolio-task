<?php
// DATABASE CONNECTION
$conn = new mysqli("localhost", "root", "", "numl_portal");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch portfolio data
$projects = $conn->query("SELECT * FROM portfolio_projects ORDER BY id DESC");
$testimonials = $conn->query("SELECT * FROM portfolio_testimonials ORDER BY id DESC");
$achievements = $conn->query("SELECT * FROM portfolio_achievements ORDER BY id DESC");
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Muhammad Umair — Personal Portfolio</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<style>
:root{
  --navy-900: #031726; 
  --navy-700: #0b3556;
  --gold-500: #D4AF37;
  --gold-600: #b6902e;
  --muted: #8a97a3;
  --card-bg: #ffffff;
  --glass: rgba(255,255,255,0.03);
  --radius: 12px;
  --container-max: 1180px;
  --shadow-1: 0 10px 30px rgba(2,18,35,0.24);
}
html,body{height:100%; font-family: 'Poppins', system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial; background: linear-gradient(180deg, #f6f8fb 0%, #fbfdff 100%); color:#0d2333; -webkit-font-smoothing:antialiased;}

.topbar { background: linear-gradient(90deg, var(--navy-900), var(--navy-700)); color:white; padding:14px 0; box-shadow: var(--shadow-1); }
.brand { display:flex; gap:14px; align-items:center; }
.brand img { width:72px; height:auto; border-radius:10px; background:rgba(255,255,255,0.03); padding:6px; }
.brand .title h1 { font-size:18px; margin:0; color:var(--gold-500); font-weight:700; }
.brand .title p { margin:0; font-size:13px; color:rgba(255,255,255,0.9); font-weight:600; }

.navbar-premium { background: rgba(255,255,255,0.02); backdrop-filter: blur(6px); border-radius: 10px; padding: 8px 12px; margin-top:12px; }
.nav-link { color: rgba(255,255,255,0.92) !important; font-weight:600; }
.nav-link:hover { color: var(--gold-500) !important; text-decoration:none; }

.hero { max-width: var(--container-max); margin: -36px auto 28px; padding: 36px; background: linear-gradient(180deg, rgba(3,23,38,0.98), rgba(11,53,86,0.85)); color: white; border-radius: 16px; box-shadow: var(--shadow-1); overflow: hidden; }
.hero h2 { font-weight:800; letter-spacing:0.2px; margin-bottom:8px; }
.hero p { color: rgba(255,255,255,0.9); margin-bottom:0; }
.hero .btn-cta { background: linear-gradient(90deg, var(--gold-500), var(--gold-600)); color: #07303a; font-weight:700; border:none; border-radius:10px; box-shadow: 0 8px 18px rgba(0,0,0,0.18); }

.main-wrap { max-width: var(--container-max); margin: 18px auto; padding: 0 18px; }

.card-premium { border-radius: var(--radius); border: 1px solid rgba(11,53,86,0.06); box-shadow: 0 10px 22px rgba(6,28,44,0.06); margin-bottom:20px; }

.muted { color:var(--muted); }
.gold-txt { color:var(--gold-500); font-weight:700; }
.chip { background: rgba(212,175,55,0.08); padding:6px 10px; border-radius:999px; font-weight:700; color:var(--gold-500); }

footer a { color: rgba(255,255,255,0.92); text-decoration:none; }
footer a:hover { color: var(--gold-500); text-decoration:underline; }

@media (max-width: 991px) { .hero { padding:18px; margin-top: -18px; } }
@media (max-width: 575px) { .brand img { width:56px; } .hero { padding:14px; border-radius:10px; } }
</style>
</head>
<body>
<header class="topbar">
  <div class="container" style="max-width:var(--container-max);">
    <div class="d-flex align-items-center justify-content-between">
      <a href="uu.jpg" class="brand text-decoration-none">
        <img src="uu.jpg" alt="Profile">
        <div class="title">
          <h1>Muhammad Umair</h1>
          <p>Personal Portfolio</p>
        </div>
      </a>
      <div class="d-none d-md-flex align-items-center gap-3 small">
        <div class="pe-3"><i class="fa fa-envelope me-1"></i> umairofficial918@.com</div>
        <div class=""><i class="fa fa-phone me-1"></i> +92-319-4268918</div>
      </div>
    </div>
    <nav class="navbar navbar-expand-lg navbar-premium mt-3">
      <div class="container-fluid p-0">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
          <span class="navbar-toggler-icon"><i class="fa fa-bars" style="color:white"></i></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link text-white" href="about.php">About</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="projects.php">Projects</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="skills.php">Skills</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="experience.php">Experience</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="testimonials.php">Testimonials</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="achievements.php">Achievements</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="contact.php">Contact</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </div>
</header>

<section class="hero">
  <div class="container" style="max-width:var(--container-max);">
    <div class="row align-items-center">
      <div class="col-lg-7">
        <h2 class="display-6">Hi, I'm Muhammad Umair</h2>
        <p class="lead">A passionate Software Engineer aiming to build innovative solutions, explore web & mobile development, and grow professionally.</p>
        <div class="mt-3 d-flex gap-2">
          <a class="btn btn-cta" href="https://github.com/umairofficial918-coder/callplacementuh56">View My Work</a>
        </div>
      </div>
      <div class="col-lg-5 text-lg-end mt-4 mt-lg-0">
        <img src="uu.jpg" alt="Profile Hero" style="max-width:360px; border-radius:14px; box-shadow: 0 12px 30px rgba(2,18,35,0.18);">
      </div>
    </div>
  </div>
</section>

<main class="main-wrap">
  <div class="row gx-4">
    <div class="col-lg-8">

      <!-- About Section -->
      <div id="about" class="card card-premium p-3">
        <h4>About Me</h4>
        <p>I have completed BSc in Software Engineering and several certifications in Web Development and Database Management. I enjoy building projects that solve real-world problems and continuously improving my technical skills.</p>
      </div>

      <!-- Projects Section -->
      <div id="projects" class="card card-premium p-3">
        <h4>Projects</h4>
        <?php while($row = $projects->fetch_assoc()): ?>
        <div class="mb-3">
          <h5><?= $row['title']; ?></h5>
          <p><strong>Role:</strong> <?= $row['role']; ?> | <strong>Tech:</strong> <?= $row['tech']; ?></p>
          <p><?= $row['description']; ?></p>
          <?php if($row['link']): ?>
          <a href="<?= $row['link']; ?>" style="color:var(--gold-500); font-weight:700;">View Project</a>
          <?php endif; ?>
        </div>
        <?php endwhile; ?>
      </div>

      <!-- Skills Section -->
      <div id="skills" class="card card-premium p-3">
        <h4>Skills</h4>
        <div class="d-flex flex-wrap gap-2">
          <span class="chip">HTML</span>
          <span class="chip">CSS</span>
          <span class="chip">JavaScript</span>
          <span class="chip">PHP</span>
          <span class="chip">MySQL</span>
          <span class="chip">React.js</span>
          <span class="chip">MongoDB</span>
        </div>
      </div>

      <!-- Experience Section -->
      <div id="experience" class="card card-premium p-3">
        <h4>Experience</h4>
        <p><strong>I Have Done My Final year Project By Self</strong> (2025)</p>
        <ul>
          <li>Developed web applications using PHP and JavaScript</li>
          <li>Assisted in database design and management</li>
          <li>Collaborated with a team to deliver projects on time</li>
        </ul>
      </div>

      <!-- Testimonials Section -->
      <div id="testimonials" class="card card-premium p-3">
        <h4>Testimonials</h4>
        <?php while($row = $testimonials->fetch_assoc()): ?>
        <div class="mb-3">
          <p>"<?= $row['testimonial']; ?>"</p>
          <p class="muted">- <?= $row['name']; ?>, <?= $row['position']; ?></p>
        </div>
        <?php endwhile; ?>
      </div>

      <!-- Achievements Section -->
      <div id="achievements" class="card card-premium p-3">
        <h4>Achievements</h4>
        <ul>
          <?php while($row = $achievements->fetch_assoc()): ?>
            <li><?= $row['title']; ?> (<?= $row['year']; ?>)</li>
          <?php endwhile; ?>
        </ul>
      </div>

    </div>

    <!-- Sidebar -->
    <aside class="col-lg-4">
      <div class="card p-3">
        <h5>Contact & Connect</h5>
        <p>Email: umairofficial918@.com</p>
        <p>Phone: +92-319-4268918</p>
        <p>LinkedIn: <a href="https://www.linkedin.com/in/muhammad-umair-0675a22a6/" target="_blank">Profile</a></p>
        <p>GitHub: <a href="https://github.com/umairofficial918-coder/callplacementuh56" target="_blank">muhammadumair</a></p>
      </div>
    </aside>
  </div>
</main>

<!-- Footer -->
<footer class="site-foot">
  <div class="container" style="max-width:var(--container-max);">
    <div class="row">
      <div class="col-md-4 mb-3">
        <h5 class="gold-txt">Contact</h5>
        <p class="mb-1"><i class="fa fa-envelope me-1"></i> umairofficial918@.com</p>
        <p class="mb-1"><i class="fa fa-phone me-1"></i> +92-319-4268918</p>
        <p class="mb-0"><i class="fa fa-map-marker-alt me-1"></i> Faisalabad, Pakistan</p>
      </div>
      <div class="col-md-4 mb-3">
        <h5 class="gold-txt">Follow Me</h5>
        <a href="https://www.linkedin.com/in/muhammad-umair-0675a22a6/" target="_blank" class="me-2"><i class="fab fa-linkedin fa-lg"></i></a>
        <a href="https://github.com/umairofficial918-coder/callplacementuh56" target="_blank" class="me-2"><i class="fab fa-github fa-lg"></i></a>
      </div>
      <div class="col-md-4 mb-3">
        <h5 class="gold-txt">Quick Links</h5>
        <ul class="list-unstyled">
          <li><a href="about.php">About Me</a></li>
          <li><a href="projects.php">Projects</a></li>
          <li><a href="skills.php">Skills</a></li>
          <li><a href="experience.php">Experience</a></li>
          <li><a href="contact.php">Contact</a></li>
        </ul>
      </div>
    </div>
    <div class="text-center mt-3">
      <p class="mb-0">2025 © Muhammad Umair — All Rights Reserved</p>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
