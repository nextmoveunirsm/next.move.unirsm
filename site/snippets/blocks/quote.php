<figure class="block-quote">
  <blockquote><?= $block->text() ?></blockquote>
  <?php if ($block->citation()->isNotEmpty()): ?>
    <footer><?= $block->citation() ?></footer>
  <?php endif ?>
</figure>
