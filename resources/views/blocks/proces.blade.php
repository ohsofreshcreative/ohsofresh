<!--- proces --->

{{-- wygląd wspólny z blokiem „Oś czasu”, zmiany robimy w timeline.blade.php / .scss / .js --}}
@include('blocks.timeline', [
  'g_timeline' => $g_proces,
  'r_timeline' => $r_proces,
  'section_class' => trim('b-proces ' . $section_class),
])
