<?php
include '../includes/head.php';
// render-services-study-abroad.php
// This file renders the page body by reading data/services-study-abroad.json
$jsonPath = __DIR__ . '/data/study-abroad.json'; // adjust if needed

if (!file_exists($jsonPath)) {
  echo "<p style='color:#b91c1c;font-weight:700;'>Content file not found: {$jsonPath}</p>";
  return;
}

$json = file_get_contents($jsonPath);
$data = json_decode($json, true);
if (json_last_error() !== JSON_ERROR_NONE) {
  echo "<p style='color:#b91c1c;font-weight:700;'>JSON decode error: " . json_last_error_msg() . "</p>";
  return;
}
// helper for safe echo
function h($s)
{
  return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>

<div class="sa-container">

  <!-- HERO -->
  <div class="hero-wrap">
    <div class="hero-card" role="region" aria-labelledby="hero-title">
      <span class="kicker"><?= h($data['hero']['kicker']) ?></span>
      <h1 id="hero-title"><?= h($data['hero']['title']) ?></h1>
      <p class="lead"><?= h($data['hero']['lead']) ?></p>

      <div style="display:flex;gap:10px;align-items:center">
        <a class="btn btn-primary" href="<?= h($data['hero']['cta_primary']['href']) ?>"><?= h($data['hero']['cta_primary']['text']) ?></a>
      </div>

      <div style="margin-top:18px;color:var(--muted);display:flex;gap:16px;align-items:center">
        <div style="font-weight:800;font-size:18px"><?= h($data['hero']['stat']['value']) ?></div>
        <div class="muted"><?= h($data['hero']['stat']['text']) ?></div>
      </div>

    </div>

    <div class="hero-visual">
      <img src="<?= h($data['hero']['image']) ?>" alt="Study abroad visual">
    </div>
  </div>

  <!-- WHY CHOOSE -->
  <section class="section">
    <h2><?= h($data['why_choose']['title']) ?></h2>
    <div class="grid" style="margin-top:12px">
      <?php foreach ($data['why_choose']['items'] as $it): ?>
        <div class="card">
          <h4><?= h($it['title']) ?></h4>
          <p class="muted" style="margin-top:8px"><?= h($it['desc']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- COUNTRIES OVERVIEW -->
  <?php foreach ($data['countries'] as $country): ?>
    <section class="section" id="<?= h($country['id']) ?>">
      <div class="card country-hero">
        <img src="<?= h($country['image']) ?>" alt="<?= h($country['name']) ?> campus">
        <div style="flex:1">
          <h3><?= h($country['kicker']) ?> — <span style="color:var(--accent)"><?= h($country['name']) ?></span></h3>
          <p class="muted" style="margin-top:6px"><?= h($country['hero_note']) ?></p>
          <p style="margin-top:10px"><?= h($country['overview']) ?></p>

          <div style="margin-top:12px" class="benefit-list">
            <?php foreach ($country['highlights'] as $hl): ?>
              <div class="benefit-item"><?= h($hl) ?></div>
            <?php endforeach; ?>
          </div>

          <div style="display:flex;gap:10px;margin-top:14px;flex-wrap:wrap">
            <a class="btn btn-primary" href="#<?= h($country['id']) ?>-apply">How to apply</a>
            <a class="btn btn-ghost" href="<?= h($country['media']['resources'][0]['link']) ?>" target="_blank">Official resources</a>
          </div>
        </div>
      </div>

      <div style="display:grid;grid-template-columns:1fr 380px;gap:18px;margin-top:14px;align-items:start">
        <div>
          <h4 style="margin-bottom:8px">Application & Pathways</h4>
          <div class="card">
            <div class="steps">
              <?php foreach ($country['apply_steps'] as $step): ?>
                <div class="step">
                  <strong><?= h($step['title']) ?></strong>
                  <p class="muted" style="margin-top:6px"><?= h($step['desc']) ?></p>
                </div>
              <?php endforeach; ?>
            </div>
          </div>

          <div style="margin-top:12px">
            <h4>Scholarships & Funding</h4>
            <div class="grid" style="margin-top:10px">
              <?php foreach ($country['scholarships'] as $sch): ?>
                <div class="card">
                  <h5><?= h($sch['title']) ?></h5>
                  <p class="muted" style="margin:6px 0"><?= h($sch['text']) ?></p>
                  <?php if (!empty($sch['link'])): ?>
                    <a class="list-links" href="<?= h($sch['link']) ?>" target="_blank"><?= h($sch['title']) ?> — official</a>
                  <?php endif; ?>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <aside>
          <div class="card">
            <h4 style="margin:0 0 10px">Student stories & official guides</h4>

            <iframe class="media-iframe" src="<?= h($country['media']['video']) ?>" title="<?= h($country['name']) ?> study video" loading="lazy"></iframe>

            <div style="margin-top:10px" class="list-links">
              <?php foreach ($country['media']['resources'] as $r): ?>
                <a href="<?= h($r['link']) ?>" target="_blank"><?= h($r['title']) ?></a>
              <?php endforeach; ?>
            </div>

            <div style="margin-top:12px">
              <strong style="display:block;margin-bottom:8px">Quick checklist</strong>
              <ul style="padding-left:18px;margin:0;color:var(--muted);font-size:14px;line-height:1.6">
                <?php foreach ($country['apply_steps'] as $li): ?>
                  <li><?= h($li['title']) ?> — <?= h($li['desc']) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          </div>
        </aside>
      </div>

      <div id="<?= h($country['id']) ?>-apply" style="margin-top:18px"></div>
    </section>
  <?php endforeach; ?>

  <!-- COMMON 8 THINGS -->
  <section class="section">
    <h2>Things You Might Not Know</h2>
    <div class="eight-grid" style="margin-top:12px">
      <?php foreach ($data['common']['eight_things'] as $e): ?>
        <div class="eight-card">
          <div style="font-size:20px"><?= h($e['icon']) ?></div>
          <div class="muted"><?= h($e['text']) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- NEWSLETTER -->
  <section class="newsletter" aria-labelledby="nl-title">
    <h3 id="nl-title"><?= h($data['newsletter']['title']) ?></h3>
    <p class="muted"><?= h($data['newsletter']['description']) ?></p>

    <form method="post" style="display:flex;gap:8px;margin-top:12px;flex-wrap:wrap">
      <input name="newsletter_email" type="email" placeholder="<?= h($data['newsletter']['form']['email_placeholder']) ?>" required style="flex:1;padding:10px;border-radius:10px;border:1px solid #e6eef8">
      <button name="subscribe" class="btn btn-primary"><?= h($data['newsletter']['form']['button_text']) ?></button>
    </form>
    <p class="muted" style="margin-top:10px;font-size:13px">We respect your privacy; emails are used only for the newsletter.</p>
  </section>

  <!-- CONTACT CTA -->
  <section style="text-align:center;margin-top:18px">
    <div style="display:inline-block;background:linear-gradient(90deg,var(--accent),var(--accent-2));color:#fff;padding:18px;border-radius:12px;box-shadow:var(--card-shadow);max-width:840px">
      <h3 style="margin:0 0 6px"><?= h($data['contact_cta']['title']) ?></h3>
      <p style="margin:0 0 12px; text:white;"><?= h($data['contact_cta']['text']) ?></p>
      <a class="btn btn-primary" href="<?= h($data['contact_cta']['button']['href']) ?>"><?= h($data['contact_cta']['button']['text']) ?></a>
    </div>
  </section>

</div>

<?php
// handle newsletter POST (simple CSV storage)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['subscribe'])) {
  $email = filter_var($_POST['newsletter_email'] ?? '', FILTER_SANITIZE_EMAIL);
  if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $fn = __DIR__ . '/data/newsletter_subscribers.csv';
    $line = date('c') . "," . $email . PHP_EOL;
    file_put_contents($fn, $line, FILE_APPEND | LOCK_EX);
    echo '<script>document.querySelector(".newsletter").insertAdjacentHTML("afterbegin","<div style=\'color:green;font-weight:700;margin-bottom:10px;\'>Thanks — you are subscribed!</div>");</script>';
  } else {
    echo '<script>document.querySelector(".newsletter").insertAdjacentHTML("afterbegin","<div style=\'color:#b91c1c;font-weight:700;margin-bottom:10px;\'>Invalid email address.</div>");</script>';
  }
}
?>

<?php
include '../includes/footer.php';
?>