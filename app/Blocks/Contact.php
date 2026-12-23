<?php

namespace App\Blocks;

use Log1x\AcfComposer\Block;
use StoutLogic\AcfBuilder\FieldsBuilder;
use App\Support\SectionClasses;

class Contact extends Block

{
	public $name = 'Kontakt';
	public $description = 'Contact';
	public $slug = 'contact';
	public $category = 'formatting';
	public $icon = 'email';
	public $keywords = ['formularz', 'kontakt'];
	public $mode = 'edit';
	public $supports = [
		'align' => false,
		'mode' => true,
		'jsx' => true,
		'anchor' => true,
		'customClassName' => true,
	];

	public function fields()
	{
		$contact = new FieldsBuilder('contact');

		$contact
			->setLocation('block', '==', 'acf/contact') // ważne!
			/*--- FIELDS ---*/
			/*--- TAB #1 ---*/
			->addTab('Dane', ['placement' => 'top'])
			->addGroup('g_contact_1', ['label' => ''])
			->addImage('image', [
				'label' => 'Obraz',
				'return_format' => 'array',
				'preview_size' => 'thumbnail',
			])
			->addText('header', ['label' => 'Tytuł'])
			->addText('call', [
				'label' => 'Nagłówek nad telefonem i e-mailem',
				'default_value' => 'Wolisz od razu porozmawiać? Zadzwoń lub napisz.',
			])
			->addText('phone', [
				'label' => 'Numer telefonu',
			])
			->addText('mail', [
				'label' => 'Adres e-mail',
			])
			->addWysiwyg('address', [
				'label' => 'Adres',
				'tabs' => 'all',
				'toolbar' => 'full',
				'media_upload' => true,
			])
			->addWysiwyg('company', [
				'label' => 'Dane rejestrowe',
				'instructions' => 'Np. NIP i Regon.',
				'tabs' => 'all',
				'toolbar' => 'full',
				'media_upload' => true,
			])
			->endGroup()
			/*--- TAB #2 ---*/
			->addTab('Formularz', ['placement' => 'top'])
			->addGroup('g_contact_2', ['label' => ''])
			->addText('title', ['label' => 'Tytuł'])
			->addTextarea('text', [
				'label' => 'Tekst',
				'rows' => 3,
				'new_lines' => 'br',
			])
			->addText('shortcode', [
				'label' => 'Kod formularza',
				'instructions' => 'Wklej kod formularza:  [contact-form-7 id="f12c470" title="Contact form 1"]',
				'default_value' => '[contact-form-7 id="f12c470" title="Contact form 1"]',
			])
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
			/*--- TAB #3 ---*/
			->addTab('Przebieg rozmowy', ['placement' => 'top'])
			->addGroup('g_contact_3', ['label' => ''])
			->addText('header', [
				'label' => 'Nagłówek',
				'default_value' => 'Jak wygląda rozmowa z nami?',
			])
			->addRepeater('r_steps', [
				'label' => 'Kroki',
				'instructions' => 'Kolejne etapy, które czekają klienta po wysłaniu formularza. Numeracja dodaje się automatycznie.',
				'layout' => 'table',
				'button_label' => 'Dodaj krok',
			])
			->addText('header', ['label' => 'Nagłówek'])
			->addWysiwyg('text', [
				'label' => 'Treść',
				'tabs' => 'all',
				'toolbar' => 'full',
				'media_upload' => true,
			])
			->endRepeater()
			->endGroup()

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
				'choices' => [
					'none' => 'Brak (domyślne)',
					'section-white' => 'Białe',
					'section-light' => 'Jasne',
					'section-gray' => 'Szare',
					'section-brand' => 'Marki',
					'section-gradient' => 'Gradient',
					'section-dark' => 'Ciemne',
				],
				'default_value' => 'none',
				'ui' => 0,
				'allow_null' => 0,
			]);


		return $contact;
	}

	public function with(): array
	{
		$fields = [
			'g_contact_1' => get_field('g_contact_1'),
			'g_contact_2' => get_field('g_contact_2'),
			'g_contact_3' => get_field('g_contact_3'),

			'section_id' => get_field('section_id'),
			'section_class' => get_field('section_class'),

			'flip' => (bool) get_field('flip'),
			'wide' => (bool) get_field('wide'),
			'nomt' => (bool) get_field('nomt'),
			'gap' => (bool) get_field('gap'),

			'background' => get_field('background') ?: 'none',
		];

		$fields['sectionClass'] = SectionClasses::fromMap($fields, [
			'flip' => 'order-flip',
			'wide' => 'wide',
			'nomt' => '!mt-0',
			'gap' => 'wider-gap',
		]);

		return $fields;
	}
}
