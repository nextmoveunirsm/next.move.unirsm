<?php
$menuItems = $site->menu()->toStructure();
?>
<?php if ($menuItems->isNotEmpty()): ?>
<nav class="site-menu" id="site-nav" aria-label="Menu principale">
  <ul>
    <?php foreach ($menuItems as $item): ?>
      <?php if ($linkedPage = $item->page()->toPage()): ?>
        <li>
          <a
            href="<?= $linkedPage->url() ?>"
            <?= $linkedPage->isActive() ? 'aria-current="page"' : '' ?>
          >
            <?= $item->label()->isNotEmpty() ? $item->label()->esc() : $linkedPage->title()->esc() ?>
          </a>
        </li>
      <?php endif ?>
    <?php endforeach ?>
  </ul>
</nav>
<?php endif ?>
