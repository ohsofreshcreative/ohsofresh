/*--- GŁÓWNE IMPORTY ---*/
// Importujemy tylko Alpine, resztę bibliotek (GSAP) ładujemy globalnie

import Alpine from 'alpinejs';

import baguetteBox from 'baguettebox.js';

// Importy zasobów dla Vite (np. obrazy, fonty)
import.meta.glob(['../images/**', '../fonts/**']);

// Twoje niestandardowe moduły JS
import './menubar.js';
import './footer-accordion.js';
import initSmoothScroll from './smooth-scroll';

/*--- USED ---*/

document.addEventListener('DOMContentLoaded', () => {
  // Losowe pozycje trzech poświat względem całej wysokości strony.
  [['first', 6, 12], ['second', 34, 43], ['third', 78, 90]].forEach(([name, min, max]) => {
    document.body.style.setProperty(`--page-glow-${name}`, `${min + Math.random() * (max - min)}%`);
  });

  if (document.querySelector('.b-reviews')) import('./blocks/reviews');
  if (document.querySelector('.b-tabs')) import('./blocks/tabs');
  if (document.querySelector('.b-slider')) import('./blocks/slider');
  if (document.querySelector('.b-catalogues')) import('./blocks/catalogues');
  if (document.querySelector('.b-jobs')) import('./blocks/jobs');
  if (document.querySelector('.b-scope')) import('./blocks/scope');
  if (document.querySelector('.b-stages')) import('./blocks/stages');
  if (document.querySelector('.b-match')) import('./blocks/match');
  if (document.querySelector('.b-statement')) import('./blocks/statement');
  if (document.querySelector('.b-profit')) import('./blocks/profit');
  if (document.querySelector('.b-calc')) import('./blocks/calc');
  if (document.querySelector('.b-timeline')) import('./blocks/timeline');
  if (document.querySelector('.b-compare')) import('./blocks/compare');
  if (document.querySelector('.b-content.is-showcase')) import('./blocks/content');
  if (document.querySelector('[data-case-scroll]')) import('./blocks/case');
  if (document.querySelector('[data-pillars-grid]')) import('./blocks/pillars');

  document.querySelectorAll('.single-post .__article').forEach((article, index) => {
    article.querySelectorAll('details.osf-faq-item').forEach((item) => {
      item.setAttribute('name', `single-post-faq-${index}`);
    });
  });
});

/*--- NOT USED ---*/

/*--- INICJALIZACJA BIBLIOTEK ---*/
// Uruchom Alpine.js
window.Alpine = Alpine;
Alpine.start();

/*--- SKRYPTY URUCHAMIANE PO ZAŁADOWANIU STRONY ---*/

document.addEventListener('DOMContentLoaded', function () {
  // Inicjalizacja baguetteBox.js dla galerii
  if (document.querySelector('.lightbox-gallery')) {
    baguetteBox.run('.lightbox-gallery');
  }

  // Sprawdzenie, czy globalny GSAP istnieje. Jeśli nie, nic nie robimy, aby uniknąć błędów.
  if (typeof gsap === 'undefined') {
    console.error(
      'GSAP nie został załadowany globalnie. Sprawdź plik app/setup.php lub functions.php'
    );
    return;
  }

  initSmoothScroll();

  // --- TWOJE ISTNIEJĄCE ANIMACJE GSAP (TERAZ POWINNY DZIAŁAĆ) ---
  gsap.utils.toArray("[data-gsap-anim='section']").forEach((section) => {
    const standardImages = Array.from(section.querySelectorAll(
      "[data-gsap-element='img']"
    )).filter((element) => element.closest("[data-gsap-anim='section']") === section);
    standardImages.forEach((img) => {
      gsap.from(img, {
        opacity: 0,
        y: 50,
        duration: 1,
        ease: 'power2.out',
        scrollTrigger: {
          trigger: img,
          start: 'top 90%',
          toggleActions: 'play none none none',
          once: true,
        },
      });
    });

    const otherElements = Array.from(section.querySelectorAll(
      "[data-gsap-element]:not([data-gsap-element*='img']):not([data-gsap-element='stagger'])"
    )).filter((element) => element.closest("[data-gsap-anim='section']") === section);
    otherElements.forEach((element, index) => {
      gsap.from(element, {
        opacity: 0,
        y: 50,
        duration: 1,
        ease: 'power2.out',
        delay: index * 0.1,
        scrollTrigger: {
          trigger: element,
          start: 'top 90%',
          toggleActions: 'play none none none',
          once: true,
        },
      });
    });

    const staggerElements = Array.from(section.querySelectorAll(
      "[data-gsap-element='stagger']"
    )).filter((element) => element.closest("[data-gsap-anim='section']") === section);
    if (staggerElements.length > 0) {
      const sorted = [...staggerElements].sort((a, b) => {
        const getDelay = (el) => {
          const attr = el.getAttribute('data-gsap-edit');
          return attr && attr.startsWith('delay-')
            ? parseFloat(attr.replace('delay-', '')) || 0
            : 0;
        };
        return getDelay(a) - getDelay(b);
      });

      gsap.set(sorted, { opacity: 0, y: 50 });

      gsap.to(sorted, {
        opacity: 1,
        y: 0,
        duration: 1,
        ease: 'power2.out',
        stagger: { amount: 0.5, each: 0.1 },
        scrollTrigger: {
          trigger: section,
          start: 'top 80%',
          toggleActions: 'play none none none',
          once: true,
        },
      });
    }
  });
});

/*--- LINE ----*/

if (typeof gsap !== 'undefined') {
  gsap.registerPlugin(ScrollTrigger);
}

document.addEventListener('DOMContentLoaded', function () {
  if (typeof gsap === 'undefined') return;

  const line = document.querySelector('.animated-line');
  if (!line) return;

  const length = line.getTotalLength();

  gsap.set(line, {
    strokeDasharray: length,
    strokeDashoffset: length,
  });

  gsap.to(line, {
    strokeDashoffset: 0,
    duration: 0.5,
    ease: 'power1.inOut',

    scrollTrigger: {
      trigger: line,
      start: 'top 80%',
      end: 'bottom 20%',
      toggleActions: 'play none none none',
      // markers: true,
    },
  });
});


document.addEventListener('DOMContentLoaded', () => {
  // Znajdź wszystkie kontenery megamenu
  const megamenuContents = document.querySelectorAll('.megamenu-content');

  megamenuContents.forEach(megamenu => {
    const level2Items = megamenu.querySelectorAll('.level-2-item');
    const level3Lists = megamenu.querySelectorAll('.level-3-list');
    const imageContainer = megamenu.querySelector('.active-level-2-image');

    level2Items.forEach(item => {
      item.addEventListener('mouseenter', () => {
        // Usuń klasę 'active' ze wszystkich elementów i list w obrębie TEGO megamenu
        level2Items.forEach(i => i.classList.remove('active'));
        level3Lists.forEach(l => l.classList.remove('active'));

        // Dodaj 'active' do najechanego elementu
        item.classList.add('active');

        // Znajdź i pokaż odpowiednią listę poziomu 3
        const parentId = item.id;
        const targetList = megamenu.querySelector(`.level-3-list[data-parent-id="${parentId}"]`);
        if (targetList) {
          targetList.classList.add('active');
        }

        // Zaktualizuj obrazek
        const imageUrl = item.dataset.imageSrc;
        if (imageUrl && imageContainer) {
          // Sprawdź, czy obrazek już istnieje, aby uniknąć przeładowywania
          let img = imageContainer.querySelector('img');
          if (!img) {
            img = document.createElement('img');
            imageContainer.appendChild(img);
          }
          img.src = imageUrl;
          img.alt = ''; // Dodaj pusty alt dla dostępności
          img.className = 'menu-image'; // Upewnij się, że obrazek ma odpowiednie style
        } else if (imageContainer) {
          imageContainer.innerHTML = ''; // Wyczyść, jeśli nie ma obrazka
        }
      });
    });

    // Ustaw domyślny stan przy pierwszym załadowaniu
    const firstItem = megamenu.querySelector('.level-2-item:first-child');
    if (firstItem) {
      // Używamy setTimeout, aby upewnić się, że wszystko jest gotowe
      setTimeout(() => {
        firstItem.dispatchEvent(new MouseEvent('mouseenter', {
          'view': window,
          'bubbles': true,
          'cancelable': true
        }));
      }, 100);
    }
  });
});


/**
 * Logika dynamicznego filtrowania pól ACF dla bloku Amelia Booking Header.
 */
function initializeAmeliaBlock($block) {
  const serviceField = $block.find('.acf-field[data-name="amelia_service"] select');
  const employeeField = $block.find('.acf-field[data-name="amelia_employee"] select');
  const locationField = $block.find('.acf-field[data-name="amelia_location"] select');

  // Funkcja do aktualizacji pól select
  const updateSelectField = (field, choices, currentValue, defaultText) => {
    if (!field.length) return;

    const originalValue = field.val();
    field.empty(); // Wyczyść opcje

    field.append($('<option>', { value: '' }).text(defaultText));

    choices.forEach(choice => {
      const name = choice.name || `${choice.firstName || ''} ${choice.lastName || ''}`.trim();
      field.append($('<option>', {
        value: choice.id,
        text: name
      }));
    });

    // Spróbuj ustawić poprzednio wybraną wartość, jeśli nadal istnieje
    if (choices.some(c => c.id == originalValue)) {
      field.val(originalValue);
    } else {
      field.val(''); // Zresetuj, jeśli poprzednia wartość jest już nieprawidłowa
    }
    field.trigger('change'); // Wymuś odświeżenie w ACF
  };

  // Funkcja do wysyłania zapytania AJAX
  const fetchData = () => {
    const data = {
      action: 'filter_amelia_fields',
      _ajax_nonce: acf_ajax.nonce,
      employee_id: employeeField.val(),
      service_id: serviceField.val(),
      location_id: locationField.val(),
    };

    $.post(acf_ajax.url, data, function(response) {
      if (response.success) {
        updateSelectField(employeeField, response.data.employees, data.employee_id, 'Dowolny pracownik');
        updateSelectField(serviceField, response.data.services, data.service_id, 'Dowolna usługa');
        updateSelectField(locationField, response.data.locations, data.location_id, 'Dowolna lokalizacja');
      }
    });
  };

  // Nasłuchuj na zmiany w polach
  employeeField.on('change', fetchData);
  serviceField.on('change', fetchData);
  locationField.on('change', fetchData);

  // Pobierz dane przy pierwszym załadowaniu bloku
  fetchData();
}

// Uruchom logikę dla każdego bloku Amelia na stronie edycji
acf.addAction('ready_field/name=amelia_service', function($field) {
    const $block = $field.closest('.acf-block-fields');
    if ($block.data('amelia-initialized')) return;
    $block.data('amelia-initialized', true);
    initializeAmeliaBlock($block);
});



