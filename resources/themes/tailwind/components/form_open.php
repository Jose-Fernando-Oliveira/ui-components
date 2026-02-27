<?php
$attrStr = '';
foreach (($attrs ?? []) as $k => $v) {
    if ($k === 'class') continue;
    $attrStr .= ' ' . htmlspecialchars((string)$k) . '="' . htmlspecialchars((string)$v) . '"';
}

$layoutClass = match ($layout ?? 'stack') {
    'inline' => 'flex flex-wrap gap-3 items-end',
    'horizontal' => 'space-y-4',
    'card' => 'p-4 border border-gray-200 rounded-xl bg-white space-y-4',
    default => 'space-y-4',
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