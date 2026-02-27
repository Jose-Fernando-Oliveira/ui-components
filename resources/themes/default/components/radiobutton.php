<?php
$attrStr = '';
foreach (($attrs ?? []) as $k => $v) {
    if ($k === 'class') continue;
    $attrStr .= ' ' . htmlspecialchars((string)$k) . '="' . htmlspecialchars((string)$v) . '"';
}

$id = (string)($attrs['id'] ?? ($name . '_' . $value));
$userClass = (string)($attrs['class'] ?? '');
$class = trim($userClass . ' ui-radio');
?>
<label class="<?= htmlspecialchars($class) ?>">
  <input<?= $attrStr ?>
    id="<?= htmlspecialchars($id) ?>"
    type="radio"
    name="<?= htmlspecialchars((string)$name) ?>"
    value="<?= htmlspecialchars((string)$value) ?>"
    <?= !empty($checked) ? 'checked' : '' ?>
  />
  <span class="ui-radio__label"><?= htmlspecialchars((string)$label) ?></span>
</label>