<!--- connect preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Connect</div>
			<span class="acf-preview__slug">acf/connect</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'eyebrow' => $g_connect['subheader'] ?? null,
			'header' => $g_connect['header'] ?? null,
			'buttons' => [$g_connect['button'] ?? null],
			'image' => $g_connect['image'] ?? null,
			'flip' => $flip ?? false,
		]])
	</div>
</div>
