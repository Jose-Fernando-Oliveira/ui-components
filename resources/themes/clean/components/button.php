<?php
$attrStr = '';
foreach (($attrs ?? []) as $k => $v) {
    $attrStr .= ' ' . htmlspecialchars($k) . '="' . htmlspecialchars($v) . '"';
}
$classes = "ui-btn-clean ui-btn-clean--{$variant} ui-btn-clean--{$size}";
?>
<button<?= $attrStr ?> class="<?= htmlspecialchars(trim(($attrs['class'] ?? '') . ' ' . $classes)) ?>">
  <?= htmlspecialchars($label) ?>
</button>