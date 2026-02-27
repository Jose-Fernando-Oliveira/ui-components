@php
  /** @var \SeuNome\Ui\Laravel\View\Components\Button $component */
  $attrs = $attributes->getAttributes();
@endphp

{!! $component->html(trim($slot), $attrs) !!}