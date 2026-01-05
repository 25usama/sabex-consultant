<?php
include '../includes/head.php';
// Load JSON data
$jsonData = file_get_contents('data/language-courses.json'); // Make sure your JSON file path is correct
$data = json_decode($jsonData, true);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="author" content="<?= $data['meta']['author'] ?>">
  <meta name="description" content="<?= $data['hero']['lead'] ?>">
  <title><?= $data['meta']['title'] ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f9f9f9;
    }

    .hero {
      background: url('<?= $data['hero']['image'] ?>') center/cover no-repeat;
      color: #fff;
      padding: 120px 0;
      text-align: center;
      position: relative;
      margin-top: 6rem;
    }

    .hero::after {
      content: '';
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.5);
    }

    .hero-content {
      position: relative;
      z-index: 1;
    }

    .hero h1 {
      font-size: 3rem;
      font-weight: 700;
    }

    .hero p {
      color: #ffffff;
      font-size: 1.2rem;
      margin-bottom: 20px;
    }

    .section-title {
      font-weight: 700;
      margin-bottom: 40px;
      text-align: center;
    }

    .card {
      transition: transform 0.3s;
    }

    .card:hover {
      transform: translateY(-10px);
      box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
    }

    .step {
      text-align: center;
      padding: 20px;
      border-radius: 10px;
      background: #fff;
      margin-bottom: 20px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .faq-item {
      margin-bottom: 15px;
    }

    .btn-primary {
      background-color: #007bff;
      border: none;
    }

    .btn-primary:hover {
      background-color: #0056b3;
    }
  </style>
</head>

<body>

  <!-- Hero Section -->
  <section class="hero">
    <div class="container hero-content">
      <span class="text-uppercase fw-bold"><?= $data['hero']['kicker'] ?></span>
      <h1 class="mt-3"><?= $data['hero']['title'] ?></h1>
      <p><?= $data['hero']['lead'] ?></p>
    </div>
  </section>

  <!-- Why Choose Section -->
  <section class="container my-2">
    <h2 class="section-title"><?= $data['why_choose']['title'] ?></h2>
    <div class="row g-4">
      <?php foreach ($data['why_choose']['items'] as $item): ?>
        <div class="col-md-4">
          <div class="card p-4 h-100 text-center">
            <h5 class="fw-bold"><?= $item['title'] ?></h5>
            <p><?= $item['desc'] ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- Languages Section -->
  <section class="container my-2">
    <?php foreach ($data['languages'] as $lang): ?>
      <div class="row align-items-center mb-5">
        <div class="col-md-6">
          <img src="<?= $lang['image'] ?>" class="img-fluid rounded shadow" alt="<?= $lang['name'] ?>">
        </div>
        <div class="col-md-6">
          <h3><?= $lang['name'] ?> <small class="text-muted"><?= $lang['kicker'] ?></small></h3>
          <p><?= $lang['overview'] ?></p>
          <ul>
            <?php foreach ($lang['highlights'] as $highlight): ?>
              <li><?= $highlight ?></li>
            <?php endforeach; ?>
          </ul>
          <a href="<?= $lang['media']['resources'][0]['link'] ?>" class="btn btn-primary mt-2" target="_blank">Official Resources</a>
        </div>
      </div>

      <!-- Apply Steps -->
      <div class="mb-2">
        <h5>Application Steps</h5>
        <div class="row g-3">
          <?php foreach ($lang['apply_steps'] as $step): ?>
            <div class="col-md-4">
              <div class="step">
                <h6><?= $step['title'] ?></h6>
                <p><?= $step['desc'] ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Scholarships -->
      <?php if (!empty($lang['scholarships'])): ?>
        <div class="mb-2">
          <h5>Scholarships</h5>
          <ul>
            <?php foreach ($lang['scholarships'] as $sch): ?>
              <li><strong><?= $sch['title'] ?>:</strong> <?= $sch['text'] ?> - <a href="<?= $sch['link'] ?>" target="_blank">More info</a></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <!-- FAQ -->
      <?php if (!empty($lang['faq'])): ?>
        <div class="mb-4">
          <h5>Frequently Asked Questions</h5>
          <?php foreach ($lang['faq'] as $faq): ?>
            <div class="faq-item">
              <strong>Q:</strong> <?= $faq['q'] ?><br>
              <strong>A:</strong> <?= $faq['a'] ?>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <hr class="my-5">
    <?php endforeach; ?>
  </section>

  <!-- Common Tips -->
  <section class="container my-2">
    <h2 class="section-title">Important Tips for Language Learners</h2>
    <div class="row g-3">
      <?php foreach ($data['common']['eight_things'] as $tip): ?>
        <div class="col-md-3">
          <div class="card p-3 text-center h-100">
            <div style="font-size:2rem;"><?= $tip['icon'] ?></div>
            <p class="mt-2"><?= $tip['text'] ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>


  <!-- Contact CTA -->
  <section class="container text-center my-2">
    <h3><?= $data['contact_cta']['title'] ?></h3>
    <p><?= $data['contact_cta']['text'] ?></p>
    <a href="<?= $data['contact_cta']['button']['href'] ?>" class="btn btn-primary btn-lg"><?= $data['contact_cta']['button']['text'] ?></a>
  </section>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

<?php
include '../includes/footer.php';
?>