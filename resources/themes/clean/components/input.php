<?php
$attrStr = '';
foreach (($attrs ?? []) as $k => $v) {
    if ($k === 'class') continue;
    $attrStr .= ' ' . htmlspecialchars((string)$k) . '="' . htmlspecialchars((string)$v) . '"';
}

$id = (string)($attrs['id'] ?? '');
$userClass = (string)($attrs['class'] ?? '');
$inputClass = trim($userClass . ' ui-input-clean' . (!empty($error) ? ' ui-input-clean--error' : ''));

$labelText = $label ?? ucfirst((string)$name);
?>
<div class="ui-field-clean">
  <label for="<?= htmlspecialchars($id) ?>" class="ui-label-clean">
    <?= htmlspecialchars((string)$labelText) ?>
    <?php if (!empty($required)): ?><span class="ui-required-clean">*</span><?php endif; ?>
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
    <div class="ui-hint-clean"><?= htmlspecialchars((string)$hint) ?></div>
  <?php endif; ?>

  <?php if (!empty($error)): ?>
    <div class="ui-error-clean"><?= htmlspecialchars((string)$error) ?></div>
  <?php endif; ?>
</div>