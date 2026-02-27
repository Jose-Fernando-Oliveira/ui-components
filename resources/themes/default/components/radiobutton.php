<?php
$attrStr = '';
foreach (($attrs ?? []) as $k => $v) {
    $attrStr .= ' ' . htmlspecialchars($k) . '="' . htmlspecialchars($v) . '"';
}
$id = ($attrs['id'] ?? ($name . '_' . $value));
?>
<label class="ui-radio">
  <input<?= $attrStr ?>
    id="<?= htmlspecialchars($id) ?>"
    type="radio"
    name="<?= htmlspecialchars($name) ?>"
    value="<?= htmlspecialchars($value) ?>"
    <?= $checked ? 'checked' : '' ?>
  />
  <span class="ui-radio__label"><?= htmlspecialchars($label) ?></span>
</label>