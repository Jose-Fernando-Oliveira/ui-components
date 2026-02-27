<?php
$attrStr = '';
foreach (($attrs ?? []) as $k => $v) {
    if ($k === 'class') continue;
    $attrStr .= ' ' . htmlspecialchars((string)$k) . '="' . htmlspecialchars((string)$v) . '"';
}

$id = (string)($attrs['id'] ?? ($name . '_' . $value));
$userClass = (string)($attrs['class'] ?? '');

$wrapClass = trim($userClass . ' inline-flex items-center gap-2 cursor-pointer');
$labelClass = "text-sm text-gray-800";
?>
<label class="<?= htmlspecialchars($wrapClass) ?>">
  <input<?= $attrStr ?>
    id="<?= htmlspecialchars($id) ?>"
    type="radio"
    name="<?= htmlspecialchars((string)$name) ?>"
    value="<?= htmlspecialchars((string)$value) ?>"
    class="h-4 w-4"
    <?= !empty($checked) ? 'checked' : '' ?>
  />
  <span class="<?= htmlspecialchars($labelClass) ?>"><?= htmlspecialchars((string)$label) ?></span>
</label>