{{-- Nadtytuł sekcji. `div`, bo `.section-dark p` wymusza szary kolor. --}}
<div {{ $attributes->merge(['class' => 'font-header text-base font-semibold text-primary']) }}>
  {{ $slot }}
</div>
