<?php
$attrStr = '';
foreach (($attrs ?? []) as $k => $v) {
    if ($k === 'class') continue;
    $attrStr .= ' ' . htmlspecialchars((string)$k) . '="' . htmlspecialchars((string)$v) . '"';
}

$id = (string)($attrs['id'] ?? '');
$userClass = (string)($attrs['class'] ?? '');

$inputBase = "w-full border rounded-lg px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-blue-500";
$inputError = "border-red-500 focus:ring-red-500";
$inputClass = trim($userClass . ' ' . $inputBase . (!empty($error) ? ' ' . $inputError : ''));

$labelText = $label ?? ucfirst((string)$name);
?>
<div class="space-y-1">
  <label for="<?= htmlspecialchars($id) ?>" class="block text-sm font-medium text-gray-800">
    <?= htmlspecialchars((string)$labelText) ?>
    <?php if (!empty($required)): ?><span class="text-red-600">*</span><?php endif; ?>
  </label>

  <input
    id="<?= htmlspecialchars($id) ?>"
    name="<?= htmlspecialchars((string)$name) ?>"
    type="<?= htmlspecialchars((string)$type) ?>"
    value="<?= htmlspecialchars((string)($value ?? '')) ?>"
    class="<?= htmlspecialchars($inputClass) ?>"
    <?= !empty($required) ? 'required' : '' ?>
    <?= $attrStr ?>
  />

  <?php if (!empty($hint) && empty($error)): ?>
    <div class="text-xs text-gray-500"><?= htmlspecialchars((string)$hint) ?></div>
  <?php endif; ?>

  <?php if (!empty($error)): ?>
    <div class="text-xs text-red-600"><?= htmlspecialchars((string)$error) ?></div>
  <?php endif; ?>
</div>