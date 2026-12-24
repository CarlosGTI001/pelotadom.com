/**
 * PelotaDom.com — Interacciones ligeras en JavaScript Vanilla (0 dependencias)
 */
(function () {
  'use strict';

  // 1. Menú móvil y submenús desplegables
  var navToggle = document.querySelector('.nav-toggle');
  var mainNav = document.querySelector('#main-nav');

  if (navToggle && mainNav) {
    navToggle.addEventListener('click', function () {
      var expanded = navToggle.getAttribute('aria-expanded') === 'true';
      navToggle.setAttribute('aria-expanded', String(!expanded));
      mainNav.classList.toggle('is-open', !expanded);
    });
  }

  document.querySelectorAll('.has-dropdown > .nav-link').forEach(function (trigger) {
    trigger.addEventListener('click', function (event) {
      if (window.innerWidth <= 780) {
        var parent = trigger.parentElement;
        if (!parent.classList.contains('is-open')) {
          event.preventDefault();
          document.querySelectorAll('.has-dropdown.is-open').forEach(function (el) {
            if (el !== parent) el.classList.remove('is-open');
          });
          parent.classList.add('is-open');
        }
      }
    });
  });

  // 2. Filtro instantáneo del directorio de equipos (/equipos)
  var filterRoot = document.querySelector('[data-team-filter]');
  var teamGrid = document.querySelector('[data-team-grid]');

  if (filterRoot && teamGrid) {
    var chips = filterRoot.querySelectorAll('[data-filter-tournament]');
    var searchInput = filterRoot.querySelector('[data-team-search]');
    var cards = teamGrid.querySelectorAll('[data-team-card]');
    var counter = document.querySelector('[data-results-counter]');
    var emptyState = document.querySelector('[data-empty-state]');

    var activeChip = filterRoot.querySelector('[data-filter-tournament].is-active');
    var activeTournament = activeChip ? (activeChip.getAttribute('data-filter-tournament') || '') : '';

    var applyFilter = function () {
      var query = searchInput ? searchInput.value.trim().toLowerCase() : '';
      var visibleCount = 0;

      cards.forEach(function (card) {
        var tournaments = (card.getAttribute('data-tournaments') || '').split(',');
        var haystack = card.getAttribute('data-search') || '';
        var matchesTournament = !activeTournament || tournaments.indexOf(activeTournament) !== -1;
        var matchesQuery = !query || haystack.indexOf(query) !== -1;
        var show = matchesTournament && matchesQuery;

        card.classList.toggle('is-hidden', !show);
        if (show) visibleCount++;
      });

      if (counter) {
        counter.innerHTML = 'Mostrando <strong>' + visibleCount + '</strong> ficha' + (visibleCount === 1 ? '' : 's') + '.';
      }
      if (emptyState) {
        emptyState.classList.toggle('is-hidden', visibleCount > 0);
      }
    };

    chips.forEach(function (chip) {
      chip.addEventListener('click', function (event) {
        event.preventDefault();
        activeTournament = chip.getAttribute('data-filter-tournament') || '';
        chips.forEach(function (c) { c.classList.remove('is-active'); });
        chip.classList.add('is-active');
        applyFilter();

        if (window.history && window.history.replaceState) {
          var nextUrl = activeTournament ? '/equipos?torneo=' + encodeURIComponent(activeTournament) : '/equipos';
          window.history.replaceState({}, '', nextUrl);
        }
      });
    });

    if (searchInput) {
      searchInput.addEventListener('input', applyFilter);
    }

    applyFilter();
  }

  // 3. Filtro instantáneo en la tabla de Calendario (/torneos/{slug}/calendario)
  var calFilter = document.querySelector('[data-calendar-filter]');
  var calTable = document.querySelector('[data-calendar-table]');

  if (calFilter && calTable) {
    var teamSel = calFilter.querySelector('[data-cal-team]');
    var monthSel = calFilter.querySelector('[data-cal-month]');
    var rows = calTable.querySelectorAll('[data-cal-row]');
    var emptyMsg = document.querySelector('[data-cal-empty]');

    var applyCalFilter = function () {
      var teamVal = teamSel ? teamSel.value : '';
      var monthVal = monthSel ? monthSel.value : '';
      var visible = 0;

      rows.forEach(function (row) {
        var away = row.getAttribute('data-away') || '';
        var home = row.getAttribute('data-home') || '';
        var month = row.getAttribute('data-month') || '';
        var okTeam = !teamVal || away === teamVal || home === teamVal;
        var okMonth = !monthVal || month === monthVal;
        var show = okTeam && okMonth;
        row.classList.toggle('is-hidden', !show);
        if (show) visible++;
      });

      if (emptyMsg) {
        emptyMsg.classList.toggle('is-hidden', visible > 0);
      }
    };

    if (teamSel) teamSel.addEventListener('change', applyCalFilter);
    if (monthSel) monthSel.addEventListener('change', applyCalFilter);
    applyCalFilter();
  }

  // 4. Auto-envío suave en el comparador de equipos (/comparar)
  var compareForm = document.querySelector('[data-compare-form]');
  if (compareForm) {
    compareForm.querySelectorAll('select').forEach(function (sel) {
      sel.addEventListener('change', function () {
        compareForm.submit();
      });
    });
  }
})();
