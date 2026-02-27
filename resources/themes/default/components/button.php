<?php
$attrStr = '';
foreach (($attrs ?? []) as $k => $v) {
    if ($k === 'class') continue;
    $attrStr .= ' ' . htmlspecialchars((string)$k) . '="' . htmlspecialchars((string)$v) . '"';
}

$userClass = (string)($attrs['class'] ?? '');
$classes = "ui-btn ui-btn--{$variant} ui-btn--{$size}";
$class = trim($userClass . ' ' . $classes);
?>
<button<?= $attrStr ?> class="<?= htmlspecialchars($class) ?>">
  <?= htmlspecialchars((string)$label) ?>
</button>