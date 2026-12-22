<?php

namespace App\Blocks;

use App\Support\SectionClasses;
use Log1x\AcfComposer\Block;
use StoutLogic\AcfBuilder\FieldsBuilder;

class Booking extends Block
{
	public $name = 'Kontakt z obietnicami';
	public $description = 'Sekcja kontaktowa: obietnice, dane kontaktowe i formularz';
	public $slug = 'booking';
	public $category = 'formatting';
	public $icon = 'email-alt';
	public $keywords = ['kontakt', 'formularz', 'rozmowa', 'cta'];
	public $mode = 'edit';
	public $supports = [
		'align' => false,
		'mode' => true,
		'jsx' => true,
	];

	public function fields()
	{
		$booking = new FieldsBuilder('booking');

		$booking
			->setLocation('block', '==', 'acf/booking')
			/*--- TREŚĆ ---*/
			->addTab('Treści', ['placement' => 'top'])
			->addGroup('g_booking', ['label' => ''])
			->addImage('image', [
				'label' => 'Zdjęcie w tle',
				'return_format' => 'array',
				'preview_size' => 'medium',
			])
			->addText('subheader', ['label' => 'Nadtytuł'])
			->addText('header', ['label' => 'Nagłówek'])
			->addText('header_accent', [
				'label' => 'Wyróżniony fragment nagłówka',
				'instructions' => 'Wyświetla się w nowej linii, w kolorze marki.',
			])
			->addWysiwyg('text', [
				'label' => 'Treść',
				'tabs' => 'all',
				'toolbar' => 'full',
				'media_upload' => true,
			])
			->addText('form_title', ['label' => 'Tytuł formularza'])
			->addText('shortcode', ['label' => 'Kod formularza'])
			->addText('note', ['label' => 'Notka pod formularzem'])
			->addImage('face', [
				'label' => 'Zdjęcie obok formularza',
				'instructions' => 'Opcjonalne. Kwadratowe zdjęcie twarzy w kółku obok tytułu formularza.',
				'return_format' => 'array',
				'preview_size' => 'thumbnail',
			])
			->addText('face_name', [
				'label' => 'Imię i nazwisko wokół zdjęcia',
				'instructions' => 'Obracający się napis dookoła zdjęcia. Puste pole = bez napisu.',
			])
			->endGroup()

			/*--- OBIETNICE ---*/
			->addTab('Obietnice', ['placement' => 'top'])
			->addRepeater('r_booking', [
				'label' => 'Obietnice',
				'layout' => 'table',
				'max' => 4,
				'button_label' => 'Dodaj obietnicę',
			])
			->addText('header', ['label' => 'Nagłówek'])
			->addWysiwyg('text', [
				'label' => 'Treść',
				'tabs' => 'all',
				'toolbar' => 'full',
				'media_upload' => true,
			])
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

		return $booking;
	}

	public function with(): array
	{
		$fields = [
			'g_booking' => get_field('g_booking'),
			'r_booking' => get_field('r_booking'),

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

		/*--- Telefon i e-mail z opcji „CTA”, żeby nie dublować danych kontaktowych ---*/
		$octa = get_field('g_octa', 'option') ?: [];
		$fields['phone'] = $octa['phone'] ?? '';
		$fields['mail'] = $octa['mail'] ?? '';

		return $fields;
	}
}
