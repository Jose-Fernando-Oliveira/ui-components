<?php
$attrStr = '';
foreach (($attrs ?? []) as $k => $v) {
    if ($k === 'class') continue;
    $attrStr .= ' ' . htmlspecialchars((string)$k) . '="' . htmlspecialchars((string)$v) . '"';
}

$userClass = (string)($attrs['class'] ?? '');
$classes = "ui-btn-clean ui-btn-clean--{$variant} ui-btn-clean--{$size}";
$class = trim($userClass . ' ' . $classes);
?>
<button<?= $attrStr ?> class="<?= htmlspecialchars($class) ?>">
  <?= htmlspecialchars((string)$label) ?>
</button>