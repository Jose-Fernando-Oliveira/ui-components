<?php
// helpers simples
$attrStr = '';
foreach (($attrs ?? []) as $k => $v) {
    $attrStr .= ' ' . htmlspecialchars($k) . '="' . htmlspecialchars($v) . '"';
}

$classes = "ui-btn ui-btn--{$variant} ui-btn--{$size}";
?>
<button<?= $attrStr ?> class="<?= htmlspecialchars(trim(($attrs['class'] ?? '') . ' ' . $classes)) ?>">
  <?= htmlspecialchars($label) ?>
</button>