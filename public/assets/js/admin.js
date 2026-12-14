/* Admin panel behaviour: flash dismiss, table filter, FR/EN panes, file preview, delete confirm. */
(function () {
  'use strict';

  // Dismiss flash messages
  document.addEventListener('click', function (event) {
    var btn = event.target.closest('[data-dismiss]');
    if (btn) {
      var box = btn.closest('.adm-flash');
      if (box) box.remove();
    }
  });

  // Confirm before destructive submits: <form data-confirm="...">
  document.addEventListener('submit', function (event) {
    var form = event.target;
    var message = form.getAttribute('data-confirm');
    if (message && !window.confirm(message)) {
      event.preventDefault();
    }
  });

  // Table filter: tabs ([data-filter]) + search ([data-search]) on rows with data-status / data-text
  document.querySelectorAll('[data-filter-table]').forEach(function (scope) {
    var rows = Array.prototype.slice.call(scope.querySelectorAll('tbody tr[data-text]'));
    var tabs = scope.querySelectorAll('[data-filter]');
    var search = scope.querySelector('[data-search]');
    var empty = scope.querySelector('.adm-no-match');
    var current = 'all';

    function apply() {
      var q = (search ? search.value : '').trim().toLowerCase();
      var shown = 0;
      rows.forEach(function (row) {
        var okStatus = current === 'all' || (' ' + row.getAttribute('data-status') + ' ').indexOf(' ' + current + ' ') !== -1;
        var okText = q === '' || row.getAttribute('data-text').indexOf(q) !== -1;
        row.hidden = !(okStatus && okText);
        if (!row.hidden) shown++;
      });
      if (empty) empty.classList.toggle('is-visible', rows.length > 0 && shown === 0);
    }

    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        current = tab.getAttribute('data-filter');
        tabs.forEach(function (t) {
          t.classList.toggle('is-active', t === tab);
          t.setAttribute('aria-pressed', t === tab ? 'true' : 'false');
        });
        apply();
      });
    });
    if (search) search.addEventListener('input', apply);
  });

  // FR / EN panes inside a card: [data-lang-group] > [data-lang-btn] + [data-lang-pane]
  document.querySelectorAll('[data-lang-group]').forEach(function (group) {
    var buttons = group.querySelectorAll('[data-lang-btn]');
    var panes = group.querySelectorAll('[data-lang-pane]');
    buttons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var lang = btn.getAttribute('data-lang-btn');
        buttons.forEach(function (b) {
          b.classList.toggle('is-active', b === btn);
          b.setAttribute('aria-pressed', b === btn ? 'true' : 'false');
        });
        panes.forEach(function (p) { p.hidden = p.getAttribute('data-lang-pane') !== lang; });
      });
    });
  });

  // A required field hidden in the other language pane: open that pane so the browser can show the error
  document.addEventListener('invalid', function (event) {
    var pane = event.target.closest && event.target.closest('[data-lang-pane][hidden]');
    if (!pane) return;
    var group = pane.closest('[data-lang-group]');
    var btn = group && group.querySelector('[data-lang-btn="' + pane.getAttribute('data-lang-pane') + '"]');
    if (btn) btn.click();
  }, true);

  // File inputs: live preview + file name
  document.querySelectorAll('.adm-file').forEach(function (zone) {
    var input = zone.querySelector('input[type="file"]');
    var preview = zone.querySelector('.adm-file-preview');
    var label = zone.querySelector('[data-file-label]');
    if (!input) return;

    ['dragenter', 'dragover'].forEach(function (type) {
      zone.addEventListener(type, function () { zone.classList.add('is-drag'); });
    });
    ['dragleave', 'drop'].forEach(function (type) {
      zone.addEventListener(type, function () { zone.classList.remove('is-drag'); });
    });

    input.addEventListener('change', function () {
      var file = input.files && input.files[0];
      if (!file) return;
      if (label) label.textContent = file.name;
      if (preview && file.type.indexOf('image/') === 0) {
        preview.src = URL.createObjectURL(file);
        preview.hidden = false;
      }
    });
  });
})();
