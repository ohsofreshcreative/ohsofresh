<?php

namespace App\Blocks;

use App\Support\SectionClasses;
use Log1x\AcfComposer\Block;
use StoutLogic\AcfBuilder\FieldsBuilder;

class Profit extends Block
{
	public $name = 'Strona, która zarabia';
	public $description = 'Duże hasło i liczby z wykresami (3 warianty wyglądu)';
	public $slug = 'profit';
	public $category = 'formatting';
	public $icon = 'chart-line';
	public $keywords = ['inwestycja', 'liczby', 'wyniki', 'biznes'];
	public $mode = 'edit';
	public $supports = [
		'align' => false,
		'mode' => true,
		'jsx' => true,
	];

	private const VARIANTS = [
		'dashboard' => 'Panel wyników',
		'scroll' => 'Liczby przy przewijaniu',
		'compare' => 'Przed i po',
	];

	public function fields()
	{
		$profit = new FieldsBuilder('profit');

		$profit
			->setLocation('block', '==', 'acf/profit')
			/*--- TREŚĆ ---*/
			->addTab('Treści', ['placement' => 'top'])
			->addGroup('g_profit', ['label' => ''])
			->addSelect('variant', [
				'label' => 'Wariant',
				'choices' => self::VARIANTS,
				'default_value' => 'dashboard',
				'ui' => 0,
				'allow_null' => 0,
			])
			->addText('subheader', ['label' => 'Nadtytuł'])
			->addText('header', ['label' => 'Nagłówek'])
			->addText('header_accent', [
				'label' => 'Dalsza część nagłówka',
				'instructions' => 'Wyświetla się cieńszą czcionką.',
			])
			->addImage('face', [
				'label' => 'Zdjęcie obok nagłówka',
				'instructions' => 'Opcjonalne, tylko w wariancie z wykresami. Kwadratowe zdjęcie twarzy w kółku po prawej stronie nagłówka.',
				'return_format' => 'array',
				'preview_size' => 'thumbnail',
			])
			->addText('face_name', [
				'label' => 'Imię i nazwisko wokół zdjęcia',
				'instructions' => 'Obracający się napis dookoła zdjęcia. Puste pole = bez napisu.',
			])
			->endGroup()

			/*--- WYNIKI ---*/
			->addTab('Wyniki', ['placement' => 'top'])
			->addRepeater('r_profit', [
				'label' => 'Liczby',
				'layout' => 'table',
				'min' => 2,
				'max' => 4,
				'button_label' => 'Dodaj liczbę',
			])
			->addText('number', ['label' => 'Liczba'])
			->addText('note', ['label' => 'Opis (kilka słów)'])
			->addText('client', ['label' => 'Firma (opcjonalnie)'])
			->endRepeater()

			/*--- USTAWIENIA BLOKU ---*/
			->addTab('Ustawienia bloku', ['placement' => 'top'])
			->addText('section_id', [
				'label' => 'ID',
			])
			->addText('section_class', [
				'label' => 'Dodatkowe klasy CSS',
			])
			->addTrueFalse('flip', [
				'label' => 'Odwrotna kolejność',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])
			->addTrueFalse('wide', [
				'label' => 'Szeroka kolumna',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])
			->addTrueFalse('nomt', [
				'label' => 'Usunięcie marginesu górnego',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])
			->addTrueFalse('gap', [
				'label' => 'Większy odstęp',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])
			->addSelect('background', [
				'label' => 'Kolor tła',
				'choices' => SectionClasses::backgroundChoices(),
				'default_value' => 'none',
				'ui' => 0,
				'allow_null' => 0,
			]);

		return $profit;
	}

	public function with(): array
	{
		$g_profit = get_field('g_profit') ?: [];

		$fields = [
			'g_profit' => $g_profit,
			'r_profit' => array_map([$this, 'parseNumber'], get_field('r_profit') ?: []),
			'variant' => array_key_exists($g_profit['variant'] ?? '', self::VARIANTS) ? $g_profit['variant'] : 'dashboard',

			'section_id' => get_field('section_id'),
			'section_class' => get_field('section_class'),

			'flip' => (bool) get_field('flip'),
			'wide' => (bool) get_field('wide'),
			'nomt' => (bool) get_field('nomt'),
			'gap' => (bool) get_field('gap'),
			'background' => get_field('background') ?: get_field('default_block_background', 'option') ?: 'none',
		];

		$fields['sectionClass'] = SectionClasses::fromMap($fields, [
			'flip' => 'order-flip',
			'wide' => 'wide',
			'nomt' => '!mt-0',
			'gap' => 'wider-gap',
		]);

		return $fields;
	}

	/**
	 * Rozbija liczbę na części do animacji odliczania („+150%” → „+”, 150, „%”)
	 * i wylicza stosunek „po / przed” do wykresów: „+150%” → 2,5, „2×” → 2.
	 * Liczby bez takiego stosunku („16+ lat”) dostają rząd znaczników zamiast wykresu.
	 */
	private function parseNumber(array $item): array
	{
		$item += ['count' => null, 'ratio' => null, 'ticks' => 0, 'chart' => null, 'rings' => null];

		if (!preg_match('/^(\D*?)(\d+)(?:([.,])(\d+))?(.*)$/u', trim((string) ($item['number'] ?? '')), $match)) {
			return $item;
		}

		[, $prefix, $integer, $separator, $fraction, $suffix] = $match;
		$value = (float) ($integer . ($fraction !== '' ? '.' . $fraction : ''));

		$item['count'] = [
			'prefix' => $prefix,
			'value' => $value,
			'decimals' => strlen($fraction),
			'separator' => $separator ?: ',',
			'suffix' => $suffix,
		];

		$ratio = null;
		if (str_starts_with(ltrim($suffix), '%') && str_contains($prefix, '+')) {
			$ratio = 1 + $value / 100;
		} elseif (preg_match('/^\s*[×xX]/u', $suffix)) {
			$ratio = $value;
		}

		if ($ratio !== null && $ratio > 1) {
			$item['ratio'] = $ratio;
			$item['chart'] = $this->chart($ratio);
		} else {
			$item['ticks'] = (int) min(max($value, 1), 24);
			$item['rings'] = $this->rings($item['ticks']);
		}

		return $item;
	}

	/**
	 * Wykres „przed / po” w polu 300 × 100: równy poziom, wzrost po wdrożeniu i nowy poziom,
	 * wygładzony krzywymi Béziera. Oś nie zaczyna się od zera (jak w panelach analitycznych),
	 * żeby wzrost był czytelny; większy wzrost nadal daje wyższy skok.
	 */
	private function chart(float $ratio): array
	{
		$count = 18;
		$start = 0.34;
		$after = 24;
		$before = $after + 41 * (min($ratio - 1, 1.5) / 1.5) ** 0.7;
		$points = [];

		for ($i = 0; $i <= $count; $i++) {
			$t = $i / $count;
			$step = min(1, max(0, ($t - $start) / 0.34));
			$y = $before + ($after - $before) * $step * $step * (3 - 2 * $step);
			/* lekkie wahania, wygaszone przy wdrożeniu, żeby linia nie spadała tuż przed wzrostem */
			$y += (1.5 * sin($i * 1.7) + 1.0 * sin($i * 3.9 + 1)) * min(1, abs($t - $start) / 0.2) - ($t < $start ? 1.2 : 0);
			$points[] = [$t * 300, $y];
		}

		/* ostatni punkt dokładnie na nowym poziomie */
		$points[$count][1] = $after;

		/* Catmull-Rom → Bézier: gładka linia przez wszystkie punkty */
		$line = sprintf('M%.1f,%.1f', ...$points[0]);
		for ($i = 0; $i < $count; $i++) {
			[$p0, $p1, $p2, $p3] = [$points[max($i - 1, 0)], $points[$i], $points[$i + 1], $points[min($i + 2, $count)]];
			$line .= sprintf(
				' C%.1f,%.1f %.1f,%.1f %.1f,%.1f',
				$p1[0] + ($p2[0] - $p0[0]) / 6, $p1[1] + ($p2[1] - $p0[1]) / 6,
				$p2[0] - ($p3[0] - $p1[0]) / 6, $p2[1] - ($p3[1] - $p1[1]) / 6,
				$p2[0], $p2[1]
			);
		}

		return [
			'line' => $line,
			'area' => $line . ' L300,100 L0,100 Z',
			'start' => $start * 300,
			'end' => $after,
			'before' => round($before, 1),
		];
	}

	/**
	 * Słoje drzewa dla liczby lat: jeden nieregularny pierścień na rok, w polu 200 × 200
	 * ze środkiem w (100, 100). Zwraca ścieżki pierścieni i położenie punktu „dziś” w %.
	 */
	private function rings(int $years): array
	{
		$paths = [];
		$outer = 0;

		for ($ring = 1; $ring <= $years; $ring++) {
			$radius = 6 + 90 * ($ring / $years) ** 0.85;
			$points = [];

			for ($i = 0; $i < 72; $i++) {
				$angle = $i / 72 * 2 * M_PI;
				$wobble = 1 + 0.035 * sin(3 * $angle + $ring * 0.9) + 0.02 * sin(5 * $angle + $ring * 1.7) + 0.012 * sin(9 * $angle - $ring);
				$points[] = sprintf('%.1f,%.1f', 100 + cos($angle) * $radius * $wobble, 100 + sin($angle) * $radius * $wobble);
			}

			$paths[] = 'M' . implode(' L', $points) . ' Z';
			$outer = $radius;
		}

		/* punkt „dziś” na zewnętrznym pierścieniu, w lewym górnym łuku */
		$angle = deg2rad(-125);

		return [
			'paths' => $paths,
			'now' => [
				'x' => round((100 + cos($angle) * $outer) / 2, 1),
				'y' => round((100 + sin($angle) * $outer) / 2, 1),
			],
		];
	}
}
