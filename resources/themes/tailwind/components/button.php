<?php
$attrStr = '';
foreach (($attrs ?? []) as $k => $v) {
    $attrStr .= ' ' . htmlspecialchars($k) . '="' . htmlspecialchars($v) . '"';
}

// Exemplo tailwind (pode trocar à vontade)
$base = "inline-flex items-center justify-center font-medium transition";
$sizeMap = [
  'sm' => "px-3 py-1.5 text-sm rounded-md",
  'md' => "px-4 py-2 text-sm rounded-lg",
  'lg' => "px-5 py-2.5 text-base rounded-xl",
];
$variantMap = [
  'default' => "bg-gray-200 text-gray-900 hover:bg-gray-300",
  'primary' => "bg-blue-600 text-white hover:bg-blue-700",
  'secondary' => "bg-zinc-700 text-white hover:bg-zinc-800",
  'danger' => "bg-red-600 text-white hover:bg-red-700",
];

$classes = trim($base . ' ' . ($sizeMap[$size] ?? $sizeMap['md']) . ' ' . ($variantMap[$variant] ?? $variantMap['default']));
?>
<button<?= $attrStr ?> class="<?= htmlspecialchars(trim(($attrs['class'] ?? '') . ' ' . $classes)) ?>">
  <?= htmlspecialchars($label) ?>
</button>