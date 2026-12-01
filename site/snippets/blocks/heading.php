<?php
$level = $block->level()->or('h2')->value();
?>
<<?= $level ?> class="block-heading"><?= $block->text() ?></<?= $level ?>>
