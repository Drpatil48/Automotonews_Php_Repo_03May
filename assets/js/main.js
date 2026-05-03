/* jshint esversion: 6 */
'use strict';

(function () {

  // ── Mobile Menu Toggle ──────────────────────────────────────────────
  const menuToggle = document.getElementById('menu-toggle');
  const primaryNav = document.getElementById('primary-navigation');

  if (menuToggle && primaryNav) {
    menuToggle.addEventListener('click', function () {
      const isOpen = primaryNav.classList.toggle('open');
      menuToggle.setAttribute('aria-expanded', String(isOpen));
    });

    // Close on outside click
    document.addEventListener('click', function (e) {
      if (!primaryNav.contains(e.target) && !menuToggle.contains(e.target)) {
        primaryNav.classList.remove('open');
        menuToggle.setAttribute('aria-expanded', 'false');
      }
    });
  }

  // ── Ticker: duplicate items for seamless loop ───────────────────────
  const tickerTrack = document.getElementById('tickerTrack');
  if (tickerTrack) {
    const clone = tickerTrack.innerHTML;
    tickerTrack.innerHTML += clone; // duplicate for infinite scroll
  }

  // ── Compare Tool ───────────────────────────────────────────────────
  const vehicles = [
    { name: 'Tata Nexon EV',       price: '₹14.49L', range: '465 km', fuel: 'Electric',  cat: 'SUV' },
    { name: 'Hyundai Creta EV',    price: '₹17.99L', range: '473 km', fuel: 'Electric',  cat: 'SUV' },
    { name: 'MG Windsor EV',       price: '₹13.50L', range: '331 km', fuel: 'Electric',  cat: 'SUV' },
    { name: 'Mahindra BE 6',       price: '₹18.90L', range: '556 km', fuel: 'Electric',  cat: 'SUV' },
    { name: 'BYD Seal',            price: '₹41.00L', range: '650 km', fuel: 'Electric',  cat: 'Sedan' },
    { name: 'Maruti Swift',        price: '₹6.49L',  range: '22 kmpl', fuel: 'Petrol',  cat: 'Hatchback' },
    { name: 'Hyundai Creta Petrol',price: '₹11.00L', range: '16 kmpl', fuel: 'Petrol',  cat: 'SUV' },
    { name: 'Toyota Innova Crysta',price: '₹19.99L', range: '15 kmpl', fuel: 'Diesel',  cat: 'MPV' },
    { name: 'Honda City Hybrid',   price: '₹19.49L', range: '27 kmpl', fuel: 'Hybrid',  cat: 'Sedan' },
    { name: 'Royal Enfield Classic 350', price: '₹1.93L', range: '35 kmpl', fuel: 'Petrol', cat: 'Motorcycle' },
    { name: 'TVS iQube S',         price: '₹1.38L', range: '145 km',  fuel: 'Electric', cat: 'Scooter' },
    { name: 'Ola S1 Pro',          price: '₹1.47L', range: '181 km',  fuel: 'Electric', cat: 'Scooter' },
    { name: 'Honda Activa 6G',     price: '₹74,800', range: '50 kmpl', fuel: 'Petrol',  cat: 'Scooter' },
    { name: 'Tata Punch EV',       price: '₹9.99L', range: '421 km',  fuel: 'Electric', cat: 'SUV' },
    { name: 'Kia Seltos',          price: '₹11.00L', range: '16 kmpl', fuel: 'Petrol',  cat: 'SUV' },
  ];

  function populateSelect(selectEl) {
    vehicles.forEach(function (v, i) {
      const opt = document.createElement('option');
      opt.value = i;
      opt.textContent = v.name;
      selectEl.appendChild(opt);
    });
  }

  const selA = document.getElementById('modelA');
  const selB = document.getElementById('modelB');
  const compareBtn = document.getElementById('compareButton');
  const compareResult = document.getElementById('compareResult');

  if (selA && selB && compareBtn && compareResult) {
    populateSelect(selA);
    populateSelect(selB);
    selA.value = 0;
    selB.value = 1;

    compareBtn.addEventListener('click', function () {
      const a = vehicles[parseInt(selA.value, 10)];
      const b = vehicles[parseInt(selB.value, 10)];
      if (!a || !b) return;

      function winner(aVal, bVal, higherIsBetter) {
        if (aVal === bVal) return ['', ''];
        const aNum = parseFloat(aVal.replace(/[^\d.]/g, ''));
        const bNum = parseFloat(bVal.replace(/[^\d.]/g, ''));
        if (isNaN(aNum) || isNaN(bNum)) return ['', ''];
        if (higherIsBetter) return aNum > bNum ? ['winner', ''] : ['', 'winner'];
        return aNum < bNum ? ['winner', ''] : ['', 'winner'];
      }

      const [aPriceW, bPriceW] = winner(a.price, b.price, false);
      const [aRangeW, bRangeW] = winner(a.range, b.range, true);

      compareResult.innerHTML =
        '<div class="compare-grid">' +
          '<div class="compare-col">' +
            '<h3>' + a.name + '</h3>' +
            '<div class="compare-row"><span>Price</span><span class="' + aPriceW + '">' + a.price + '</span></div>' +
            '<div class="compare-row"><span>Range / Mileage</span><span class="' + aRangeW + '">' + a.range + '</span></div>' +
            '<div class="compare-row"><span>Fuel</span><span>' + a.fuel + '</span></div>' +
            '<div class="compare-row"><span>Category</span><span>' + a.cat + '</span></div>' +
          '</div>' +
          '<div class="compare-col">' +
            '<h3>' + b.name + '</h3>' +
            '<div class="compare-row"><span>Price</span><span class="' + bPriceW + '">' + b.price + '</span></div>' +
            '<div class="compare-row"><span>Range / Mileage</span><span class="' + bRangeW + '">' + b.range + '</span></div>' +
            '<div class="compare-row"><span>Fuel</span><span>' + b.fuel + '</span></div>' +
            '<div class="compare-row"><span>Category</span><span>' + b.cat + '</span></div>' +
          '</div>' +
        '</div>';
    });

    // Auto compare on load
    compareBtn.click();
  }

  // ── Newsletter Form (basic UX) ──────────────────────────────────────
  const newsletterForm = document.querySelector('.newsletter-form');
  const newsletterMsg = document.getElementById('newsletter-msg');
  if (newsletterForm && newsletterMsg) {
    newsletterForm.addEventListener('submit', function (e) {
      e.preventDefault();
      const email = newsletterForm.querySelector('input[type="email"]');
      if (!email || !email.value) return;
      newsletterMsg.textContent = '✅ Thanks! You\'re subscribed.';
      email.value = '';
      setTimeout(function () { newsletterMsg.textContent = ''; }, 4000);
    });
  }

})();
