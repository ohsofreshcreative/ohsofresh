{{-- Zdjęcie w kółku z obracającym się napisem (np. imię i nazwisko). Pozycję (relative/absolute) i rozmiar podaje blok, kolor napisu = kolor tekstu. Bez zdjęcia nic się nie renderuje. --}}
@props([
  'image' => null,
  'name' => null,
])

@if (!empty($image['ID']))
  <div {{ $attributes }}>
    {!! wp_get_attachment_image($image['ID'], 'thumbnail', false, [
      'class' => 'size-full rotate-6 rounded-full object-cover',
      'alt' => $name ?: ($image['alt'] ?? ''),
      'loading' => 'lazy',
    ]) !!}

    @if (filled($name))
      @php($ringId = 'face-ring-' . uniqid())
      {{-- napis po okręgu; textLength rozciąga go na cały obwód (2π · 40) --}}
      <svg class="pointer-events-none absolute -inset-1/5 animate-spin-slow motion-reduce:animate-none" viewBox="0 0 100 100" aria-hidden="true">
        <defs>
          <path id="{{ $ringId }}" d="M 50 50 m -40 0 a 40 40 0 1 1 80 0 a 40 40 0 1 1 -80 0" />
        </defs>
        <text class="font-header font-semibold uppercase" font-size="7.5" fill="currentColor">
          <textPath href="#{{ $ringId }}" textLength="250" lengthAdjust="spacing">{{ $name }} • {{ $name }} •</textPath>
        </text>
      </svg>
    @endif
  </div>
@endif
