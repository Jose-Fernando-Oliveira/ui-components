<?php
$attrStr = '';
foreach (($attrs ?? []) as $k => $v) {
    if ($k === 'class') continue;
    $attrStr .= ' ' . htmlspecialchars((string)$k) . '="' . htmlspecialchars((string)$v) . '"';
}

$layoutClass = match ($layout ?? 'stack') {
    'inline' => 'ui-form ui-form--inline',
    'horizontal' => 'ui-form ui-form--horizontal',
    'card' => 'ui-form-clean ui-form-clean--card',
    default => 'ui-form ui-form--stack',
};

$userClass = (string)($attrs['class'] ?? '');
$class = trim($userClass . ' ' . $layoutClass);

$method = strtoupper((string)($method ?? 'POST'));
$formMethod = in_array($method, ['GET','POST'], true) ? $method : 'POST';
?>
<form action="<?= htmlspecialchars((string)($action ?? '')) ?>"
      method="<?= htmlspecialchars($formMethod) ?>"
      class="<?= htmlspecialchars($class) ?>"<?= $attrStr ?>>
<?php if (!in_array($method, ['GET','POST'], true)): ?>
  <input type="hidden" name="_method" value="<?= htmlspecialchars($method) ?>">
<?php endif; ?>