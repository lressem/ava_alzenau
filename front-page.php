<?php
/**
 * Front page: hero, news, league, training, club, membership, contact, partners.
 */
get_header();

// ---------------------------------------------------------------------------
// Data for the league section
// ---------------------------------------------------------------------------
$matchOverview = ava_findNextAndLastMatch(ava_getLeagueMatches(), wp_date('Y-m-d'));
$nextMatch     = $matchOverview['next'];
$lastMatch     = $matchOverview['last'];
$ownOrgId      = (int) ava_getLeagueOption('eigene_org_id');

// ---------------------------------------------------------------------------
// Template helpers
// ---------------------------------------------------------------------------
$instagramIcon = '<svg viewBox="0 0 30 30" aria-label="Instagram" role="img">'
    . '<defs><radialGradient id="ig" cx="30%" cy="105%" r="120%">'
    . '<stop offset="0" stop-color="#FFCC00"/><stop offset=".25" stop-color="#FE4A05"/>'
    . '<stop offset=".55" stop-color="#FF005F"/><stop offset="1" stop-color="#820BFF"/>'
    . '</radialGradient></defs>'
    . '<rect width="30" height="30" rx="8" fill="url(#ig)"/>'
    . '<rect x="6.5" y="6.5" width="17" height="17" rx="5" fill="none" stroke="#fff" stroke-width="2"/>'
    . '<circle cx="15" cy="15" r="4" fill="none" stroke="#fff" stroke-width="2"/>'
    . '<circle cx="20.2" cy="9.8" r="1.2" fill="#fff"/>'
    . '</svg>';

/** Inline style that shows an image as a background. */
$backgroundStyle = function ($url, $size = 'cover') {
    return 'background:url(' . esc_url($url) . ') center/' . $size . ' no-repeat';
};

/** HTML of a sponsor logo (optionally wrapped in a link), or a placeholder without image. */
$renderSponsorLogo = function ($sponsor, $class = 'lg') use ($backgroundStyle) {
    $imageUrl = ava_getPostImageUrl($sponsor->ID, 'medium');
    $link     = ava_getMeta($sponsor->ID, 'link');

    if ($imageUrl) {
        $html = '<div class="' . $class . '" role="img" aria-label="' . esc_attr($sponsor->post_title) . '"'
            . ' style="' . $backgroundStyle($imageUrl, 'contain') . '"></div>';
    } else {
        $html = '<div class="logo-ph">' . esc_html($sponsor->post_title) . '</div>';
    }

    if (!$link) {
        return $html;
    }
    return '<a href="' . esc_url($link) . '" rel="noopener" target="_blank">' . $html . '</a>';
};
?>
<main id="top">

<section class="hero">
  <?php if (ava_getOption('hero_mp4')): ?>
  <video autoplay muted loop playsinline preload="auto" aria-hidden="true">
    <?php if (ava_getOption('hero_webm')): ?>
    <source src="<?php echo esc_url(ava_getOption('hero_webm')); ?>" type="video/webm">
    <?php endif; ?>
    <source src="<?php echo esc_url(ava_getOption('hero_mp4')); ?>" type="video/mp4">
  </video>
  <?php endif; ?>
  <div class="wrap">
    <div class="where geo"><?php echo esc_html(ava_getOption('hero_geo')); ?></div>
    <h1><?php echo esc_html(ava_getOption('hero_l1')); ?><span><?php echo esc_html(ava_getOption('hero_l2')); ?></span><?php echo esc_html(ava_getOption('hero_l3')); ?></h1>
    <p class="lead"><?php echo esc_html(ava_getOption('hero_lead')); ?></p>
    <div class="cta">
      <a class="btn" href="#mitmachen"><?php echo esc_html(ava_getOption('btn1')); ?></a>
      <a class="btn" href="<?php echo esc_attr(ava_getOption('btn2_link')); ?>"><?php echo esc_html(ava_getOption('btn2')); ?></a>
      <?php if (ava_getOption('video_link')): ?>
      <a class="vid" href="<?php echo esc_url(ava_getOption('video_link')); ?>" target="_blank" rel="noopener">
        <i></i><?php ava_e('Video ansehen'); ?>
      </a>
      <?php endif; ?>
    </div>
  </div>
</section>

<section id="aktuelles" class="news"><div class="wrap">
  <p class="eyebrow"><?php ava_e('News aus dem Verein'); ?><?php echo $instagramIcon; ?></p>
  <h2><?php ava_e('Aktuelles & Kampftage'); ?></h2>

  <?php if (ava_getOption('news_shortcode')): ?>
  <div class="insta-wrap"><?php echo do_shortcode(wp_kses_post(ava_getOption('news_shortcode'))); ?></div>
  <a class="btn insta-follow"
   href="https://www.instagram.com/avalzenau/"
   target="_blank"
   rel="noopener noreferrer">
    <?php ava_e('Weitere Beiträge auf Instagram'); ?>
</a>
  <?php else: ?>
  <?php
  // Placeholder cards: [date, title, text]. Image: assets/img/news-N.webp
  $placeholderNews = [
      ['19. September 2026', 'Fight Day gegen Großzimmern', 'Erster Auswärtskampf gegen den AV 05 Großzimmern am Samstag, den 19.09.2026 um 19:00 Uhr.'],
      ['08. August 2026', 'Jugendzeltlager', 'Drei Tage voller Spaß, Sport und Teambuilding. Anmeldungen für Kinder von 6 bis 16 Jahren sind ab sofort freigeschaltet.'],
      ['12.–16. Mai 2026', 'Europameisterschaft', 'Irma Neumann wurde vom Deutschen Ringer-Bund für die Teilnahme an der Europameisterschaft nominiert.'],
  ];
  ?>
  <div class="grid g3">
    <?php foreach ($placeholderNews as $index => $news): ?>
    <article class="card">
      <div class="img" role="img" aria-label="<?php echo esc_attr(ava_t('Beitragsbild')); ?>"
           style="<?php echo $backgroundStyle(ava_getAssetUrl('img/news-' . ($index + 1) . '.webp')); ?>"></div>
      <div class="date"><?php echo esc_html(ava_t($news[0])); ?></div>
      <h3><?php echo esc_html(ava_t($news[1])); ?></h3>
      <p><?php echo esc_html(ava_t($news[2])); ?></p>
    </article>
    <?php endforeach; ?>
  </div>
  <p class="note"><?php ava_e('Platzhalter. Zum Aktivieren des Instagram-Feeds den Shortcode des Plugins unter „Vereinsdaten“ eintragen.'); ?></p>
  <?php endif; ?>
</div></section>


<section id="liga"><div class="wrap">
  <p class="eyebrow"><?php ava_e('Sei hautnah dabei'); ?></p>
  <h2><?php ava_e('Liga & Ergebnisse'); ?></h2>

  <div class="liga">

    <div class="card tbl">
      <h3><?php echo esc_html(ava_getOption('liga_titel')); ?></h3>
      <table>
        <thead>
          <tr>
            <th><?php ava_e('Pl.'); ?></th>
            <th><?php ava_e('Verein'); ?></th>
            <th><?php ava_e('Diff.'); ?></th>
            <th><?php ava_e('Punkte'); ?></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach (ava_getLeagueTable() as $row): ?>
          <tr<?php echo ($ownOrgId && (int) ($row['OrgID'] ?? 0) === $ownOrgId) ? ' class="me"' : ''; ?>>
            <td><?php echo esc_html($row['Platzierung'] ?? ''); ?></td>
            <td><?php echo esc_html($row['TeamName'] ?? ''); ?></td>
            <td><?php echo esc_html(sprintf('%+d', (int) ($row['Differenz'] ?? 0))); ?></td>
            <td><?php echo esc_html(($row['WertungPlus'] ?? 0) . ':' . ($row['WertungMinus'] ?? 0)); ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <div class="card match">
      <div class="next">
      <span class="tag"><?php ava_e('Nächster Kampftag'); ?></span>

      <?php if ($nextMatch): ?>
      <?php
      $timestamp    = ava_getMatchStart($nextMatch)->getTimestamp();
      $isHomeMatch  = $ownOrgId && (int) ($nextMatch['HeimOrganisationsID'] ?? 0) === $ownOrgId;
      $dateTime     = wp_date(ava_t('l, j. F Y'), $timestamp) . ' · '
                    . trim(wp_date(ava_t('H:i'), $timestamp) . ' ' . ava_t('Uhr'));
      ?>
      <div class="vs">
        <div class="team">
          <span class="team-name"><?php echo esc_html($nextMatch['HeimMannschaft']); ?></span>
          <small><?php ava_e('Heim'); ?></small>
          <img class="club-logo" src="<?php echo esc_url(ava_getClubLogoUrl($nextMatch['HeimOrganisationsID'])); ?>" alt="" loading="lazy" onerror="this.onerror=null;this.src='<?php echo esc_url(ava_getFallbackClubLogoUrl()); ?>'">
        </div>
        <i>VS</i>
        <div class="team">
          <span class="team-name"><?php echo esc_html($nextMatch['GastMannschaft']); ?></span>
          <small><?php ava_e('Gast'); ?></small>
          <img class="club-logo" src="<?php echo esc_url(ava_getClubLogoUrl($nextMatch['GastOrganisationsID'])); ?>" alt="" loading="lazy" onerror="this.onerror=null;this.src='<?php echo esc_url(ava_getFallbackClubLogoUrl()); ?>'">
        </div>
      </div>
      <div class="when">
        <?php echo esc_html($dateTime); ?>
        <?php if ($isHomeMatch): ?>
        <br><span class="venue"><?php ava_e('Ort:'); ?> <?php echo esc_html(ava_getOption('k_halle')); ?></span>
        <?php endif; ?>
      </div>

      <?php else: ?>
      <p class="tbd"><?php ava_e('Der nächste Kampftag wird bald bekanntgegeben.'); ?></p>
      <?php endif; ?>
      </div>

      <?php if ($lastMatch): ?>
      <?php $score = $lastMatch['PunkteHeimWertung'] . ' : ' . $lastMatch['PunkteGastWertung']; ?>
      <div class="last">
        <?php ava_e('Letztes Ergebnis'); ?><br>
        <?php echo esc_html($lastMatch['HeimMannschaft']); ?> <b><?php echo esc_html($score); ?></b> <?php echo esc_html($lastMatch['GastMannschaft']); ?>
      </div>
      <?php endif; ?>
    </div>

    <?php $ligaDbLinks = ava_getLigaDbTeamLinks(); ?>
    <div class="card liga-links">
      <a href="<?php echo esc_url($ligaDbLinks['senior']); ?>" target="_blank" rel="noopener"><?php echo esc_html(ava_getOption('liga_link_aktive_text')); ?></a>
      <a href="<?php echo esc_url($ligaDbLinks['youth']); ?>" target="_blank" rel="noopener"><?php echo esc_html(ava_getOption('liga_link_jugend_text')); ?></a>
    </div>

    <?php $teamPhotoUrl = ava_getOption('liga_team_foto'); ?>
    <?php if ($teamPhotoUrl): ?>
    <div class="card team-photo">
      <h3><?php echo esc_html(ava_getOption('liga_team_foto_titel')); ?></h3>
      <div class="team-photo-image" role="img" aria-label="<?php echo esc_attr(ava_getOption('liga_team_foto_titel')); ?>"
           style="background-image:url(<?php echo esc_url($teamPhotoUrl); ?>)"></div>
    </div>
    <?php endif; ?>

  </div>
  <script>
  // The team photo card is as tall as the standings card.
  (function () {
    var standingsCard = document.querySelector('.liga .tbl');
    var photoCard = document.querySelector('.liga .team-photo');
    if (!standingsCard || !photoCard) return;

    function matchPhotoCardHeight() {
      photoCard.style.height = standingsCard.offsetHeight + 'px';
    }
    window.addEventListener('resize', matchPhotoCardHeight);
    matchPhotoCardHeight();
  })();
  </script>
  <script>
  // Next match: both team names get the same font size, small enough that the longer name fits on one line.
  (function () {
    var minFontSize = 12;
    var maxLines = 2;
    var lineHeight = 1.05; // keep in sync with .vs .team-name in style.css

    function fitTeamNames() {
      document.querySelectorAll('.vs').forEach(function (versus) {
        var names = versus.querySelectorAll('.team-name');
        names.forEach(function (name) { name.style.fontSize = ''; });

        var fontSize = parseFloat(getComputedStyle(names[0]).fontSize);
        names.forEach(function (name) {
          var size = fontSize;
          name.style.fontSize = size + 'px';
          // A name may wrap onto two lines, but no single word may overflow the column.
          while (size > minFontSize && (name.scrollWidth > name.parentElement.clientWidth || name.offsetHeight > size * maxLines * lineHeight + 1)) {
            size -= 1;
            name.style.fontSize = size + 'px';
          }
          fontSize = Math.min(fontSize, size);
        });
        names.forEach(function (name) { name.style.fontSize = fontSize + 'px'; });
      });
    }

    fitTeamNames();
    window.addEventListener('resize', fitTeamNames);
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(fitTeamNames);
  })();
  </script>
</div></section>

<section id="training"><div class="wrap">
  <p class="eyebrow"><?php ava_e('Ab auf die Matte'); ?></p>
  <h2><?php ava_e('Trainingszeiten & Trainer*innen'); ?></h2>

  <?php
  $slotsByDay = [];
  foreach (ava_getPosts('training') as $slot) {
      $slotsByDay[ava_getMeta($slot->ID, 'tag')][] = $slot;
  }
  ?>
  <div class="grid g3 days">
    <?php foreach (ava_getWeekDays() as $day): ?>
    <?php
    if (empty($slotsByDay[$day])) {
        continue;
    }
    $slots = $slotsByDay[$day];
    usort($slots, function ($a, $b) {
        return strcmp(ava_getMeta($a->ID, 'von'), ava_getMeta($b->ID, 'von'));
    });
    ?>
    <div class="card">
      <h3><?php ava_e($day); ?></h3>
      <?php foreach ($slots as $slot): ?>
      <div class="slot">
        <b><?php ava_e($slot->post_title); ?></b>
        <time><?php echo esc_html(ava_getMeta($slot->ID, 'von') . '–' . ava_getMeta($slot->ID, 'bis')); ?></time>
        <span><?php ava_e('Coach:'); ?> <?php echo esc_html(ava_getMeta($slot->ID, 'coach')); ?></span>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endforeach; ?>
  </div>
  <div class="card place">
    <p>
      <b><?php echo esc_html(ava_getOption('trainingsort')); ?></b><br>
      <?php echo esc_html(ava_getOption('trainingshinweis')); ?>
    </p>
  </div>

  <div class="grid g6 coaches">
    <?php foreach (ava_getPosts('trainer') as $trainer): ?>
    <div class="card coach">
      <div class="ph" role="img" aria-label="<?php echo esc_attr($trainer->post_title); ?>"
           style="<?php echo $backgroundStyle(ava_getPostImageUrl($trainer->ID, 'large'), 'contain'); ?>"></div>
      <div class="t">
        <small><?php echo esc_html(ava_getMeta($trainer->ID, 'rolle')); ?></small>
        <h3><?php echo esc_html($trainer->post_title); ?></h3>
        <?php if (ava_getMeta($trainer->ID, 'zitat')): ?>
        <p><?php echo esc_html(ava_getMeta($trainer->ID, 'zitat')); ?></p>
        <?php endif; ?>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div></section>

<section id="verein"><div class="wrap about">
  <div>
    <p class="eyebrow"><?php ava_e('Wir machen Kinder stark'); ?></p>
    <h2><?php ava_e('Unser Verein'); ?></h2>
    <p><?php echo esc_html(ava_getOption('verein_p1')); ?></p>
    <p><?php echo esc_html(ava_getOption('verein_p2')); ?></p>
    <?php $chronicleUrl = ava_getOption('verein_chronik_pdf'); ?>
    <?php if ($chronicleUrl): ?>
    <p>
      <?php
      $chronicleLink = '<a class="chronicle-link" href="' . esc_url($chronicleUrl) . '" target="_blank" rel="noopener">' . esc_html(ava_t('hier')) . '</a>';
      echo sprintf(esc_html(ava_t('Die Chronik unseres Vereins findest du %s.')), $chronicleLink);
      ?>
    </p>
    <?php endif; ?>

    <div class="stats">
      <?php foreach ([1, 2, 3, 4] as $n): ?>
      <div class="card stat<?php echo $n > 2 ? ' gold' : ''; ?>">
        <b><?php echo esc_html(ava_getOption('z' . $n)); ?></b>
        <span><?php echo esc_html(ava_getOption('z' . $n . 'l')); ?></span>
      </div>
      <?php endforeach; ?>
      <?php foreach (['v1', 'v2'] as $key): ?>
      <div class="card stat">
        <b class="stat-text"><?php echo esc_html(ava_getOption($key)); ?></b>
        <span><?php echo esc_html(ava_getOption($key . 'r')); ?></span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <?php $teamImage = ava_getOption('team_img') ?: ava_getAssetUrl('img/team.webp'); ?>
  <div class="team" role="img" aria-label="<?php echo esc_attr(ava_t('Teamfoto')); ?>"
       style="<?php echo $backgroundStyle($teamImage); ?>"></div>
</div></section>

<div class="wrap beside-mat-link">
  <h2><a href="<?php echo esc_url(ava_getBesideMatPageUrl()); ?>"><?php ava_e('Neben der Matte'); ?></a></h2>
</div>

<section id="mitmachen"><div class="wrap">
  <p class="eyebrow"><?php ava_e('Deine Ringer-Karriere startet hier'); ?></p>
  <h2><?php ava_e('Werde Teil des Teams'); ?></h2>

  <?php $membershipApplicationUrl = ava_getOption('k_antrag_pdf'); ?>
  <div class="grid g3 plans">
    <?php foreach (ava_getPosts('mitgliedschaft') as $plan): ?>
    <?php $benefits = array_filter(array_map('trim', explode("\n", ava_getMeta($plan->ID, 'vorteile')))); ?>
    <div class="card" tabindex="0" aria-pressed="false">
      <?php if (ava_getMeta($plan->ID, 'badge')): ?>
      <span class="badge"><?php ava_e(ava_getMeta($plan->ID, 'badge')); ?></span>
      <?php endif; ?>
      <h3><?php ava_e($plan->post_title); ?></h3>
      <div class="price">
        <?php echo esc_html(ava_getMeta($plan->ID, 'preis')); ?>
        <small>/ <?php ava_e(ava_getMeta($plan->ID, 'intervall')); ?></small>
      </div>
      <ul>
        <?php foreach ($benefits as $benefit): ?>
        <li><?php ava_e($benefit); ?></li>
        <?php endforeach; ?>
      </ul>
      <a class="btn ghost" href="<?php echo esc_url($membershipApplicationUrl ?: '#kontakt'); ?>"<?php echo $membershipApplicationUrl ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html(ava_t(ava_getMeta($plan->ID, 'button') ?: 'Anmelden')); ?></a>
    </div>
    <?php endforeach; ?>
  </div>

  <script>
  // Selecting a membership card highlights it (click, or Enter/Space when focused).
  document.querySelectorAll('.plans .card').forEach(function (card, _, cards) {
    function select() {
      cards.forEach(function (other) {
        other.classList.toggle('sel', other === card);
        other.setAttribute('aria-pressed', other === card);
      });
    }
    card.addEventListener('click', select);
    card.addEventListener('keydown', function (e) {
      if (e.target === card && (e.key === 'Enter' || e.key === ' ')) {
        e.preventDefault();
        select();
      }
    });
  });
  </script>

  <?php
  $houseRulesText = ava_getOption('house_rules_text');
  $houseRulesUrl  = ava_getOption('house_rules_pdf');
  $plansNote      = ava_getOption('plans_note');
  if ($houseRulesUrl) {
      $houseRulesLink = '<a class="chronicle-link house-rules-link" href="' . esc_url($houseRulesUrl) . '" target="_blank" rel="noopener">' . esc_html($houseRulesText) . '</a>';
      $plansNoteHtml  = sprintf(esc_html($plansNote), $houseRulesLink);
  } else {
      $plansNoteHtml  = esc_html(sprintf($plansNote, $houseRulesText));
  }
  ?>
  <p class="plans-note"><?php echo $plansNoteHtml; ?></p>

  <div class="card probe">
    <div>
      <h3><?php echo esc_html(ava_getOption('probe_titel')); ?></h3>
      <p><?php echo esc_html(ava_getOption('probe_text')); ?></p>
    </div>
    <a class="btn" href="#kontakt"><?php ava_e('Probetraining vereinbaren'); ?></a>
  </div>
</div></section>

<section id="kontakt"><div class="wrap">
  <p class="eyebrow"><?php ava_e('Adresse & Kontakt'); ?></p>
  <h2><?php ava_e('Schreibe uns eine Nachricht'); ?></h2>

  <div class="contact">
    <div class="card">
      <h3><?php echo esc_html(ava_getOption('k_halle')); ?></h3>
      <p class="addr"><?php echo esc_html(ava_getOption('k_adresse')); ?></p>
      <p class="intro"><?php echo esc_html(ava_getOption('k_text')); ?></p>
      <dl>
        <div>
          <dt><?php ava_e('Telefon (geschäftlich)'); ?></dt>
          <dd><a href="tel:<?php echo esc_attr(preg_replace('/[^+0-9]/', '', ava_getOption('k_tel'))); ?>"><?php echo esc_html(ava_getOption('k_tel')); ?></a></dd>
        </div>
        <?php if (ava_getOption('k_tel_training')): ?>
        <div>
          <dt><?php ava_e('Telefon (Training)'); ?></dt>
          <dd><a href="tel:<?php echo esc_attr(preg_replace('/[^+0-9]/', '', ava_getOption('k_tel_training'))); ?>"><?php echo esc_html(ava_getOption('k_tel_training')); ?></a></dd>
        </div>
        <?php endif; ?>
        <div>
          <dt><?php ava_e('E-Mail'); ?></dt>
          <dd><a href="mailto:<?php echo esc_attr(ava_getOption('k_mail')); ?>"><?php echo esc_html(ava_getOption('k_mail')); ?></a></dd>
        </div>
        <?php
        $socialLinks = [];
        if (ava_getOption('k_insta')) {
            $socialLinks[] = '<a href="' . esc_url(ava_getOption('k_insta')) . '" target="_blank" rel="noopener">Instagram</a>';
        }
        if (ava_getOption('k_fb')) {
            $socialLinks[] = '<a href="' . esc_url(ava_getOption('k_fb')) . '" target="_blank" rel="noopener">Facebook</a>';
        }
        ?>
        <?php if ($socialLinks): ?>
        <div>
          <dt><?php ava_e('Social Media'); ?></dt>
          <dd><?php echo implode(' · ', $socialLinks); ?></dd>
        </div>
        <?php endif; ?>
      </dl>
    </div>

    <?php if (ava_getOption('map_img')): ?>
    <a class="map" href="<?php echo esc_url(ava_getOption('map_link')); ?>" target="_blank" rel="noopener"
       aria-label="<?php echo esc_attr(ava_t('Karte öffnen')); ?>"
       style="<?php echo $backgroundStyle(ava_getOption('map_img')); ?>"></a>
    <?php else: ?>
    <?php
    // Interactive OpenStreetMap embed centred on the club's address.
    $lat    = 50.0828453;
    $lon    = 9.0613336;
    $bbox   = ($lon - 0.006) . '%2C' . ($lat - 0.0035) . '%2C' . ($lon + 0.006) . '%2C' . ($lat + 0.0035);
    $mapUrl = 'https://www.openstreetmap.org/export/embed.html?bbox=' . $bbox
            . '&layer=mapnik&marker=' . $lat . '%2C' . $lon;
    ?>
    <div class="map">
      <iframe title="<?php echo esc_attr(ava_t('Karte öffnen')); ?>" loading="lazy"
              referrerpolicy="no-referrer-when-downgrade" src="<?php echo esc_url($mapUrl); ?>"></iframe>
      <a class="map-open" href="<?php echo esc_url(ava_getOption('map_link')); ?>" target="_blank" rel="noopener"><?php ava_e('Karte öffnen'); ?></a>
    </div>
    <?php endif; ?>
  </div>
</div></section>

<section id="partner"><div class="wrap spons">
  <p class="eyebrow"><?php ava_e('Unterstütze uns und werde Teil des Teams'); ?></p>
  <h2><?php ava_e('Unsere Sponsoren & Partner'); ?></h2>

  <?php $sponsors = ava_getPosts('sponsor'); ?>
  <div class="sp-grid" id="sp-grid" data-collapsed="1">
    <?php foreach ($sponsors as $sponsor): ?>
    <div class="sp-item"><?php echo $renderSponsorLogo($sponsor); ?></div>
    <?php endforeach; ?>
  </div>
  <?php if (count($sponsors) > 35): ?>
  <button type="button" class="btn sp-toggle" aria-controls="sp-grid" aria-expanded="false"
          data-more="<?php echo esc_attr(ava_t('Alle anzeigen')); ?>" data-less="<?php echo esc_attr(ava_t('Weniger anzeigen')); ?>"><?php ava_e('Alle anzeigen'); ?></button>
  <script>
  // Grid shows 7x5 cards; the toggle expands to all rows (7 x N) and collapses back.
  (function () {
    var grid = document.getElementById('sp-grid');
    var btn = document.querySelector('.sp-toggle');
    btn.addEventListener('click', function () {
      var collapsed = grid.getAttribute('data-collapsed') === '1';
      grid.setAttribute('data-collapsed', collapsed ? '0' : '1');
      btn.setAttribute('aria-expanded', collapsed ? 'true' : 'false');
      btn.textContent = btn.getAttribute(collapsed ? 'data-less' : 'data-more');
    });
  })();
  </script>
  <?php endif; ?>
  <div class="card sp-cta">
    <div>
      <h3><?php echo esc_html(ava_getOption('sp_titel')); ?></h3>
      <p><?php echo esc_html(ava_getOption('sp_text')); ?></p>
    </div>
    <a class="btn" href="#kontakt"><?php ava_e('Sponsor werden'); ?></a>
  </div>

  <div class="card sp-cta shop-cta">
    <div>
      <h3><?php echo esc_html(ava_getOption('shop_titel')); ?></h3>
      <p><?php echo esc_html(ava_getOption('shop_text')); ?></p>
    </div>
    <a class="btn shop-button" href="<?php echo esc_url(ava_getOption('shop_url')); ?>" target="_blank" rel="noopener"
       aria-label="<?php echo esc_attr(ava_getOption('shop_titel')); ?>">
      <img src="<?php echo esc_url(ava_getOption('shop_icon')); ?>" alt="">
    </a>
  </div>
</div></section>

<?php $webLinks = ava_getPosts('weblink'); ?>
<?php if ($webLinks): ?>
<section id="links"><div class="wrap">
  <h2><?php echo esc_html(ava_getOption('links_titel')); ?></h2>
  <div class="carousel link-carousel">
    <button type="button" class="car-btn prev" aria-label="<?php echo esc_attr(ava_t('Zurück')); ?>">&#8249;</button>
    <div class="car-track">
      <?php foreach ($webLinks as $webLink): ?>
      <div class="sp-item"><?php echo $renderSponsorLogo($webLink); ?></div>
      <?php endforeach; ?>
    </div>
    <button type="button" class="car-btn next" aria-label="<?php echo esc_attr(ava_t('Weiter')); ?>">&#8250;</button>
  </div>
  <script>
  // Link carousel: arrows scroll one card at a time and are hidden when everything fits.
  document.querySelectorAll('.carousel').forEach(function (carousel) {
    var track = carousel.querySelector('.car-track');
    var prev = carousel.querySelector('.prev');
    var next = carousel.querySelector('.next');

    function step() {
      var item = track.firstElementChild;
      return item ? item.offsetWidth + parseFloat(getComputedStyle(track).columnGap || 0) : track.clientWidth;
    }
    function update() {
      carousel.classList.toggle('has-overflow', track.scrollWidth > track.clientWidth + 1);
      prev.disabled = track.scrollLeft <= 1;
      next.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 1;
    }
    prev.addEventListener('click', function () { track.scrollBy({ left: -step(), behavior: 'smooth' }); });
    next.addEventListener('click', function () { track.scrollBy({ left: step(), behavior: 'smooth' }); });
    track.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', update);
    update();
  });
  </script>
</div></section>
<?php endif; ?>
</main>
<?php get_footer();
