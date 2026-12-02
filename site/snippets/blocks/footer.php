<?php
$logoUrl = url('assets/images/logo-footer.png');
$contactsTitle = $block->contactsTitle()->or('Contatti');
$phone = $block->phone()->or('+378 0549 883 633');
$email = $block->email()->or('next.move.unirsm@gmail.com');

$locationTitle = $block->locationTitle()->or('Posizione');
$addressLine1 = $block->addressLine1()->or('Via Eugippo 6,');
$addressLine2 = $block->addressLine2()->or('Città di San Marino');

$socialTitle = $block->socialTitle()->or('Social');
$socialsRaw = $block->socials()->or("IG → @next.move.unirsm\nFB → @Next Move Unirsm\nYT → @NextMoveUnirsm\nTT → @next.move.unirsm")->value();
$socialLines = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $socialsRaw)));
?>
<footer class="nm-footer">
  <div class="nm-footer__grid">
    <div class="nm-footer__col nm-footer__col--logo">
      <a class="nm-footer__logo" href="<?= $site->url() ?>" aria-label="<?= $site->title()->esc() ?> — Homepage">
        <span class="nm-footer__logo-mask" style="--logo-url: url('<?= $logoUrl ?>')">
          <img src="<?= $logoUrl ?>" alt="<?= $site->title()->esc() ?>">
        </span>
      </a>
    </div>

    <div class="nm-footer__col nm-footer__col--empty" aria-hidden="true"></div>
    <div class="nm-footer__col nm-footer__col--empty" aria-hidden="true"></div>

    <div class="nm-footer__info">
      <div class="nm-footer__col">
        <div class="nm-footer__heading"><?= $contactsTitle->esc() ?></div>
        <div class="nm-footer__lines">
          <a href="tel:<?= esc(preg_replace('/\s+/', '', $phone->value()), 'attr') ?>"><?= $phone->esc() ?></a>
          <a href="mailto:<?= esc($email->value(), 'attr') ?>"><?= $email->esc() ?></a>
        </div>
      </div>

      <div class="nm-footer__col">
        <div class="nm-footer__heading"><?= $locationTitle->esc() ?></div>
        <div class="nm-footer__lines">
          <span><?= $addressLine1->esc() ?></span>
          <span><?= $addressLine2->esc() ?></span>
        </div>
      </div>

      <div class="nm-footer__col">
        <div class="nm-footer__heading"><?= $socialTitle->esc() ?></div>
        <div class="nm-footer__lines">
          <?php foreach ($socialLines as $line): ?>
            <span><?= esc($line) ?></span>
          <?php endforeach ?>
        </div>
      </div>
    </div>
  </div>
</footer>
