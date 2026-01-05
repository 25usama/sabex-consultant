<?php
include '../includes/head.php';


// Load JSON data
$jsonData = file_get_contents('data/accomodation-assistance.json');
$data = json_decode($jsonData, true);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $data['meta']['title'] ?></title>
  <meta name="author" content="<?= $data['meta']['author'] ?>">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #f7f7f7;
    }

    .hero {
      background: url('<?= $data['hero']['image'] ?>') center/cover no-repeat;
      padding: 140px 0;
      color: white;
      position: relative;
      margin-top: 6rem;
    }

    .hero::after {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.55);
    }

    .hero-content {
      position: relative;
      z-index: 2;
      text-align: center;
    }

    .section-title {
      font-weight: 700;
      text-align: center;
      margin-bottom: 40px;
    }

    .info-card,
    .process-step,
    .card-list {
      background: #fff;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      transition: 0.3s;
    }

    .info-card:hover,
    .process-step:hover,
    .card-list:hover {
      transform: translateY(-8px);
    }

    .cta-box {
      background: linear-gradient(135deg, #0d6efd, #3b8cff);
      color: white;
      padding: 40px;
      border-radius: 16px;
      text-align: center;
    }
  </style>
</head>

<body>

  <!-- HERO SECTION -->
  <section class="hero">
    <div class="container hero-content">
      <span class="fw-bold text-uppercase"><?= $data['hero']['kicker'] ?></span>
      <h1 class="mt-3"><?= $data['hero']['title'] ?></h1>
      <p class="lead"><?= $data['hero']['lead'] ?></p>

    </div>
  </section>

  <!-- WHY ACCOMMODATION MATTERS -->
  <section class="container py-5">
    <h2 class="section-title"><?= $data['why']['title'] ?></h2>
    <div class="row g-4">
      <?php foreach ($data['why']['points'] as $point): ?>
        <div class="col-md-6">
          <div class="info-card">
            <p><?= $point ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- ACCOMMODATION TYPES -->
  <section id="types" class="container py-5">
    <h2 class="section-title"><?= $data['types']['title'] ?></h2>
    <div class="row g-4">
      <?php foreach ($data['types']['items'] as $item): ?>
        <div class="col-md-4">
          <div class="info-card text-center">
            <div style="font-size: 40px;"><?= $item['icon'] ?></div>
            <h5 class="fw-bold mt-3"><?= $item['title'] ?></h5>
            <p><?= $item['desc'] ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- PROCESS -->
  <section class="container py-5">
    <h2 class="section-title"><?= $data['process']['title'] ?></h2>
    <div class="row g-4">
      <?php foreach ($data['process']['steps'] as $step): ?>
        <div class="col-md-4">
          <div class="process-step text-center">
            <div style="font-size: 40px;"><?= $step['icon'] ?></div>
            <h5 class="fw-bold mt-3"><?= $step['title'] ?></h5>
            <p><?= $step['desc'] ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- COUNTRY HIGHLIGHTS -->
  <section class="container py-5">
    <h2 class="section-title"><?= $data['country_highlights']['title'] ?></h2>
    <div class="row g-4">
      <?php foreach ($data['country_highlights']['countries'] as $country): ?>
        <div class="col-md-6">
          <div class="card-list">
            <h5 class="fw-bold"><?= $country['name'] ?></h5>
            <ul class="mt-2">
              <?php foreach ($country['points'] as $p): ?>
                <li><?= $p ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- FAQ -->
  <section class="container py-5">
    <h2 class="section-title"><?= $data['faq']['title'] ?></h2>
    <?php foreach ($data['faq']['items'] as $faq): ?>
      <div class="mb-3">
        <strong>Q: <?= $faq['q'] ?></strong><br>
        <span>A: <?= $faq['a'] ?></span>
      </div>
    <?php endforeach; ?>
  </section>

  <!-- FINAL CTA -->
  <section class="container py-5">
    <div class="cta-box">
      <h2><?= $data['cta']['title'] ?></h2>
      <p style="color:#f7f7f7;" class="mt-2"><?= $data['cta']['text'] ?></p>
      <a href="<?= $data['cta']['button']['href'] ?>" class="btn btn-light btn-lg mt-3">
        <?= $data['cta']['button']['text'] ?></a>
    </div>
  </section>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

<?php
include '../includes/footer.php';
