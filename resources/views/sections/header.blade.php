@php
use App\Walkers\DropdownWalker;
use App\Walkers\MobileDropdownWalker;

$gtranslate = $_COOKIE['googtrans'] ?? '';
$currentLanguage = is_string($gtranslate) && str_ends_with($gtranslate, '/en') ? 'en' : 'pl';
$languageLinks = shortcode_exists('gt-link') ? [
'en' => do_shortcode('[gt-link lang="en" label="EN" widget_look="lang_codes"]'),
'pl' => do_shortcode('[gt-link lang="pl" label="PL" widget_look="lang_codes"]'),
] : [];
@endphp

<header x-data="{ mobileOpen: false }" x-effect="document.documentElement.classList.toggle('overflow-hidden', mobileOpen)" class="relative top-0 z-50 bg-transparent masthead fixed-top mx-0">

	<!-- Desktop Header -->
	<div class="items-center justify-between hidden h-full py-4 px-12 mx-auto lg:flex">
		<a class="brand shrink-0" href="{{ home_url('/') }}">
			@if ($logo)
			<img
				src="{{ $logo['url'] }}"
				@if (!empty($logo['width'])) width="{{ $logo['width'] }}" @endif
				@if (!empty($logo['height'])) height="{{ $logo['height'] }}" @endif
				alt="{{ $logo['alt'] ?: $siteName }}"
				class="w-auto h-12">
			@else
			<span class="text-xl font-bold">{{ $siteName }}</span>
			@endif
		</a>
		@if (has_nav_menu('primary_navigation'))
		<nav class="ml-auto nav-primary" aria-label="{{ wp_get_nav_menu_name('primary_navigation') }}">
			{!! wp_nav_menu([
			'theme_location' => 'primary_navigation',
			'menu_class' => 'nav flex gap-x-3 lg:gap-x-10 text-lg font-medium',
			'container' => false,
			'echo' => false,
			'depth' => 3,
			'walker' => new DropdownWalker(),
			]) !!}
		</nav>
		@endif

		@if ($languageLinks)
		<div class="language-switcher notranslate shrink-0 mx-6 border-l pl-4" translate="no">
			@foreach ($languageLinks as $language => $link)
			<span data-language-target="{{ $language }}" @if ($currentLanguage===$language) hidden @endif>
				{!! $link !!}
			</span>
			@endforeach
		</div>
		@endif


		<div class="">
			<a href="/kontakt/" class="block w-full btn btn-primary btn-primary-small">
				Bezpłatna konsultacja
			</a>
		</div>
	</div>

	<!-- Mobile Header Bar -->
	<div class="flex items-center justify-between p-4 mobile-menu fixed-top lg:hidden">
		<a class="brand shrink-0" href="{{ home_url('/') }}">
			@if ($logo)
			<img
				src="{{ $logo['url'] }}"
				@if (!empty($logo['width'])) width="{{ $logo['width'] }}" @endif
				@if (!empty($logo['height'])) height="{{ $logo['height'] }}" @endif
				alt="{{ $logo['alt'] ?: $siteName }}"
				class="w-auto h-8.5">
			@else
			<span class="text-lg font-bold">{{ $siteName }}</span>
			@endif
		</a>
		<button
			type="button"
			@click.stop="mobileOpen = !mobileOpen"
			class="mobile-menu-toggle grid size-12 place-items-center rounded-full bg-brand-body text-white"
			:class="{ 'is-open': mobileOpen }"
			:aria-expanded="mobileOpen.toString()"
			aria-controls="mobile-menu-panel">
			<span class="sr-only" x-text="mobileOpen ? 'Zamknij menu' : 'Otwórz menu główne'">Otwórz menu główne</span>
			<span class="__lines" aria-hidden="true"><span></span><span></span><span></span></span>
		</button>
	</div>

	<!-- Mobile Menu Panel -->
	{{-- panel leży pod paskiem z logo, więc przycisk menu zostaje widoczny i zmienia się w X --}}
	<div
		id="mobile-menu-panel"
		x-show="mobileOpen"
		@keydown.escape.window="mobileOpen = false"
		x-transition:enter="mobile-menu-enter"
		x-transition:enter-start="mobile-menu-closed"
		x-transition:enter-end="mobile-menu-opened"
		x-transition:leave="mobile-menu-leave"
		x-transition:leave-start="mobile-menu-opened"
		x-transition:leave-end="mobile-menu-closed"
		class="mobile-menu fixed inset-0 overflow-y-auto overscroll-contain lg:hidden"
		aria-label="Menu mobilne"
		style="display: none;">
		<div class="relative flex min-h-full flex-col px-6 pb-10 pt-[calc(var(--menu-height)+32px)]">
			@if (has_nav_menu('primary_navigation'))
			<nav class="border-t border-white/10" @click="if ($event.target.closest('a')) mobileOpen = false">
				{!! wp_nav_menu([
				'theme_location' => 'primary_navigation',
				'menu_id' => 'menu-mobile',
				'menu_class' => 'nav-mobile flex flex-col',
				'container' => false,
				'echo' => false,
				'depth' => 3,
				'walker' => new MobileDropdownWalker(),
				]) !!}
			</nav>
			@endif

			<div class="__foot mt-auto flex items-center justify-between gap-6 pt-12" style="--i: 6">
				<a href="/kontakt/" class="btn btn-primary">
					Bezpłatna konsultacja
				</a>

				@if ($languageLinks)
				<div class="language-switcher notranslate" translate="no">
					@foreach ($languageLinks as $language => $link)
					<span data-language-target="{{ $language }}" @if ($currentLanguage===$language) hidden @endif>
						{!! $link !!}
					</span>
					@endforeach
				</div>
				@endif
			</div>
		</div>
	</div>
</header>