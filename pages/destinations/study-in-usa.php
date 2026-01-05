<?php
include '../includes/head.php';
?>

<body>


  <div class="ss-container" role="main">

    <?php
    // Load JSON content
    $whyUkContent = json_decode(file_get_contents('data/usa-content.json'), true);
    ?>

    <!-- HERO -->
    <section class="hero" aria-labelledby="hero-title">
      <div>
        <span class="kicker"><?= $whyUkContent['hero']['kicker'] ?></span>
        <h1 id="hero-title"><?= $whyUkContent['hero']['title'] ?></h1>
        <p class="lead"><?= $whyUkContent['hero']['lead'] ?></p>

        <div class="info-row" aria-hidden="false">
          <div class="stat" title="Statistic"><strong><?= $whyUkContent['hero']['stat']['value'] ?></strong>
            <div style="font-size:.85rem"><?= $whyUkContent['hero']['stat']['text'] ?></div>
          </div>
          <div style="flex:1">
          </div>
        </div>

        <div class="hero-cta" style="margin-top:14px;display:flex;gap:10px;flex-wrap:wrap">
          <!-- CTA buttons if any -->
        </div>

        <!-- Inline Mini Search -->
        <div class="search mt-5" style="max-width:900px; margin:auto; padding:20px; background:#f8faff; border-radius:16px; box-shadow:0 6px 20px rgba(0,0,0,0.08);">
          <form method="get" action="#" class="row g-3 align-items-center">
            <div class="col-md-6">
              <input type="text" name="q" class="form-control" placeholder="<?= $whyUkContent['hero']['search']['placeholder'] ?>">
            </div>
            <div class="col-md-3">
              <select name="level" class="form-select">
                <?php foreach ($whyUkContent['hero']['search']['levels'] as $level): ?>
                  <option><?= $level ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-3 d-grid">
              <button class="btn btn-primary"><?= $whyUkContent['hero']['search']['button'] ?></button>
            </div>
          </form>
        </div>
      </div>

      <div style="display:flex;flex-direction:column;gap:12px;align-items:stretch">
        <div style="border-radius:12px;overflow:hidden;box-shadow:var(--card-shadow)" aria-hidden="true">
          <img src="<?= $whyUkContent['hero']['image'] ?>" alt="Students on campus" style="width:100%;height:320px;object-fit:cover;display:block">
        </div>

        <div style="display:flex;gap:10px">
          <?php foreach ($whyUkContent['hero']['highlights'] as $highlight): ?>
            <div style="flex:1;background:<?= $highlight['bg'] ?>;color:<?= $highlight['color'] ?>;padding:12px;border-radius:10px;text-align:center">
              <strong><?= $highlight['title'] ?></strong>
              <div style="font-size:.9rem;margin-top:6px"><?= $highlight['desc'] ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- BENEFITS -->
    <section aria-labelledby="benefits-title">
      <h2 id="benefits-title" style="margin-top:22px"><?= $whyUkContent['benefits']['title'] ?></h2>
      <p class="section-sub"><?= $whyUkContent['benefits']['subtitle'] ?></p>

      <div class="benefits" role="list">
        <?php foreach ($whyUkContent['benefits']['items'] as $item): ?>
          <div class="benefit" role="listitem">
            <div class="icon <?= $item['icon'] ?>"><i class="fa <?= $item['fa'] ?>" aria-hidden="true"></i></div>
            <h4 style="margin:6px 0 8px"><?= $item['title'] ?></h4>
            <p class="small"><?= $item['desc'] ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- SUBJECTS -->
    <section aria-labelledby="subjects-title">
      <h2 id="subjects-title" style="margin-top:22px"><?= $whyUkContent['subjects']['title'] ?></h2>
      <p class="section-sub"><?= $whyUkContent['subjects']['subtitle'] ?></p>

      <div class="subjects" role="list">
        <?php foreach ($whyUkContent['subjects']['items'] as $subj): ?>
          <div class="subject" role="listitem">
            <img src="<?= $subj['image'] ?>" alt="<?= $subj['alt'] ?>">
            <h6><?= $subj['title'] ?></h6>
            <p class="small" style="margin:6px 0 0"><?= $subj['desc'] ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- MEDIA & RESOURCES -->
    <section id="video" aria-labelledby="video-title">
      <h2 id="video-title" style="margin-top:22px"><?php echo $whyUkContent['media']['title']; ?></h2>
      <p class="section-sub"><?php echo $whyUkContent['media']['subtitle']; ?></p>

      <div class="media">
        <div>
          <div class="video" aria-hidden="false">
            <iframe width="100%" height="450" src="<?php echo $whyUkContent['media']['video']; ?>" title="Study in the USA" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
          </div>

          <div class="resources" style="margin-top:12px">
            <?php foreach ($whyUkContent['media']['resources'] as $res): ?>
              <a href="<?php echo $res['link']; ?>" target="_blank" rel="noopener"><?php echo $res['title']; ?></a>
            <?php endforeach; ?>
          </div>
        </div>

        <aside style="background: linear-gradient(135deg, #ffffff, #f8faff); padding:20px; border-radius:16px; box-shadow:0 8px 22px rgba(0,0,0,0.08); border:1px solid #eef1f6;">
          <h4 style="margin:0 0 14px; font-size:18px; color:#1a2c47; font-weight:700; display:flex; align-items:center; gap:8px;">
            <img src="../../assets/images/services/documents.jpg" alt="" style="width:22px;height:22px;">
            USA Study Quick Checklist
          </h4>

          <ul style="padding-left:0; margin:0; list-style:none; color:#4b5563; font-size:15px; line-height:1.55;">
            <?php foreach ($whyUkContent['media']['checklist'] as $item): ?>
              <li style="margin-bottom:10px; display:flex; align-items:flex-start; gap:10px;">
                <span style="color:#2563eb;">✔</span>
                <span>
                  <?php echo $item['text']; ?>
                  <?php if (!empty($item['links'])): ?>
                    (<?php foreach ($item['links'] as $idx => $link): ?>
                    <a href="<?php echo $link['link']; ?>" target="_blank" style="color:#2563eb; text-decoration:none;"><?php echo $link['title']; ?></a><?php echo ($idx < count($item['links']) - 1) ? ',' : ''; ?>
                  <?php endforeach; ?>
                  )
                <?php endif; ?>
                </span>
              </li>
            <?php endforeach; ?>
          </ul>
        </aside>

      </div>
    </section>

    <!-- APPLY STEPS -->
    <section id="apply" aria-labelledby="apply-title">
      <h2 id="apply-title" style="margin-top:22px"><?php echo $whyUkContent['apply']['title']; ?></h2>
      <p class="section-sub"><?php echo $whyUkContent['apply']['subtitle']; ?></p>

      <div class="steps" role="list">
        <?php foreach ($whyUkContent['apply']['steps'] as $step): ?>
          <div class="step" role="listitem">
            <strong><?php echo $step['title']; ?></strong>
            <p class="small"><?php echo $step['desc']; ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- TESTIMONIALS -->
    <section aria-labelledby="stories-title">
      <h2 id="stories-title" style="margin-top:22px">Student stories</h2>
      <p class="section-sub">Brief testimonies from international alumni.</p>

      <div class="testimonials" role="list">
        <?php foreach ($whyUkContent['testimonials'] as $t) { ?>
          <div class="testi" role="listitem">

            <div>
              <strong><?= $t['name'] ?></strong>
              <div style="font-size:.9rem;color:var(--muted)"><?= $t['course'] ?></div>
              <p class="small" style="margin-top:6px">"<?= $t['text'] ?>"</p>
            </div>
          </div>
        <?php } ?>
      </div>
    </section>

    <!-- GRADUATE ROUTE -->
    <section aria-labelledby="grad-title">
      <h2 id="grad-title" style="margin-top:22px">Stay & work in the USA after graduation</h2>
      <p class="section-sub"><?= $whyUkContent['graduate_route']['subtitle'] ?></p>

      <div class="info-row" style="margin-top:10px;align-items:flex-start">
        <div style="flex:1">
          <ul style="color:var(--muted)">
            <?php foreach ($whyUkContent['graduate_route']['info'] as $item) { ?>
              <li><?= $item ?></li>
            <?php } ?>
          </ul>
        </div>
        <aside style="width:320px">
          <div style="background:linear-gradient(90deg,var(--accent),var(--accent-2));color:white;padding:16px;border-radius:12px;text-align:center;box-shadow:var(--card-shadow)">
            <h3 style="margin:0"><?= $whyUkContent['graduate_route']['aside']['title'] ?></h3>
            <p style="margin:6px 0 0; color:white;"><?= $whyUkContent['graduate_route']['aside']['text'] ?></p>
          </div>
          <p style="font-size:.85rem;color:var(--muted);margin-top:8px">Note: immigration rules may change. Check <a href="<?= $data['graduate_route']['aside']['link'] ?>" target="_blank" rel="noopener">gov.usa</a> before applying.</p>
        </aside>
      </div>
    </section>

    <!-- SCHOLARSHIPS -->
    <section id="scholarships" aria-labelledby="schol-title">
      <h2 id="schol-title" style="margin-top:22px">Scholarships & funding</h2>
      <p class="section-sub">Funding comes from governments, universities and external trusts — plan early and meet application windows.</p>

      <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:10px">
        <?php foreach ($whyUkContent['scholarships'] as $sch) { ?>
          <div style="flex:1;min-width:260px" class="benefit">
            <h4><?= $sch['title'] ?></h4>
            <p class="small"><?= $sch['text'] ?></p>
            <?php if (isset($sch['link'])) { ?>
              <a href="<?= $sch['link'] ?>" target="_blank" rel="noopener"><?= $sch['title'] ?> official</a>
            <?php } ?>
          </div>
        <?php } ?>
      </div>
    </section>

    <!-- 8 THINGS -->
    <section aria-labelledby="eight-title" style="margin-top:40px;">
      <h2 id="eight-title" style="font-size:26px;margin-bottom:18px;color:#1a2c47;font-weight:700;">
        Things You Might Not Know About Studying in the USA
      </h2>
      <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(280px, 1fr));gap:18px;">
        <?php foreach ($whyUkContent['eight_things'] as $e) { ?>
          <div style="background:#fff;padding:18px;border-radius:14px;box-shadow:0 4px 14px rgba(0,0,0,0.08);border:1px solid #eef1f6;display:flex;gap:14px;">
            <div style="font-size:20px;color:#2563eb;"><?= $e['icon'] ?></div>
            <p style="margin:0;color:#4b5563;">
              <?= $e['text'] ?>
              <?php if (isset($e['link'])) { ?>
                <a href="<?= $e['link'] ?>" target="_blank" style="color:#2563eb;text-decoration:none;">gov.usa</a>
              <?php } ?>
            </p>
          </div>
        <?php } ?>
      </div>
    </section>

    <!-- FAQ -->
    <section class="faq" aria-labelledby="faq-title" style="margin-top:40px">
      <h2 id="faq-title">Frequently asked questions</h2>
      <?php foreach ($whyUkContent['faq'] as $f) { ?>
        <details>
          <summary><strong><?= $f['q'] ?></strong></summary>
          <p class="small" style="margin-top:8px"><?= $f['a'] ?></p>
        </details>
      <?php } ?>
    </section>

    <?php
    // Check if newsletter exists
    $newsletter = $whyUkContent['newsletter'][0] ?? null;

    if ($newsletter):
    ?>

      <!-- NEWSLETTER -->
      <section aria-labelledby="nl-title" style="<?= $newsletter['style']['section'] ?>">
        <h2 id="nl-title" style="<?= $newsletter['style']['title'] ?>"><?= $newsletter['title'] ?></h2>
        <p class="small" style="<?= $newsletter['style']['description'] ?>"><?= $newsletter['description'] ?></p>

        <form method="post" style="display:flex; flex-wrap:wrap; gap:12px; justify-content:center; align-items:center;">
          <label for="nl-email" class="visually-hidden">Email</label>
          <input
            id="nl-email"
            type="email"
            name="newsletter_email"
            placeholder="<?= $newsletter['form']['email_placeholder'] ?>"
            required
            style="<?= $newsletter['style']['input'] ?>"
            onfocus="this.style.borderColor='#2563eb'; this.style.boxShadow='0 0 0 3px rgba(37,99,235,0.2)';"
            onblur="this.style.borderColor='#cbd5e1'; this.style.boxShadow='none';">
          <button
            class="btn btn-primary"
            name="subscribe"
            style="<?= $newsletter['style']['button'] ?>"
            onmouseover="this.style.background='#1d4ed8'; this.style.transform='scale(1.05)';"
            onmouseout="this.style.background='#2563eb'; this.style.transform='scale(1)';">
            <?= $newsletter['form']['button_text'] ?>
          </button>
        </form>

        <p class="small" style="<?= $newsletter['style']['privacy'] ?>">
          <?= $newsletter['form']['privacy_text'] ?>
        </p>
      </section>

    <?php endif; ?>


    <?php
    if (isset($_POST['subscribe'])) {
      $email = filter_var($_POST['newsletter_email'], FILTER_SANITIZE_EMAIL);
      if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $line = date('Y-m-d H:i:s') . "," . $email . PHP_EOL;
        file_put_contents(__DIR__ . '/newsletter_uk.csv', $line, FILE_APPEND | LOCK_EX);
        echo '<p style="color:green;margin-top:10px;font-weight:600">Thanks — you are subscribed!</p>';
      } else {
        echo '<p style="color:#b91c1c;margin-top:10px;font-weight:600">Invalid email address.</p>';
      }
    }
    ?>
    </section>



  </div>

  <!-- for whatsapp icons -->
  <!-- WhatsApp Icon -->
  <div class="whatsapp-icon">
    <a href="https://api.whatsapp.com/send?phone=923367627278" target="_blank">
      <img src="../../assets/images/logo/whatsapp-removebg-preview.png" alt="WhatsApp Icon">
    </a>
  </div>
</body>


<?php
include '../includes/footer.php';
?>