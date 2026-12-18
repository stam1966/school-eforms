/* School e-Forms — ρυθμίσεις διαχειριστή */
(function ($) {
  'use strict';
  $(function () {
    var $tabs = $('[data-sef-tab]');
    function show(tab) {
      $tabs.removeClass('nav-tab-active').filter('[data-sef-tab="' + tab + '"]').addClass('nav-tab-active');
      $('[data-sef-panel]').each(function () {
        var p = $(this).attr('data-sef-panel');
        this.hidden = !(p === tab || (tab === 'send' && p === 'send-extra'));
      });
      $('[data-sef-submit]').prop('hidden', tab === 'help');
      // Μετά την αποθήκευση επιστρέφουμε στην ίδια καρτέλα.
      var $ref = $('input[name="_wp_http_referer"]');
      if ($ref.length) {
        var v = $ref.val().replace(/([?&])tab=[^&]*&?/, '$1').replace(/[?&]$/, '');
        $ref.val(v + (v.indexOf('?') === -1 ? '?' : '&') + 'tab=' + tab);
      }
      if (window.history && history.replaceState) {
        var u = new URL(window.location.href); u.searchParams.set('tab', tab);
        u.searchParams.delete('sef_mail'); u.searchParams.delete('sef_err'); u.searchParams.delete('settings-updated');
        history.replaceState(null, '', u.toString());
      }
    }
    $tabs.on('click', function (e) { e.preventDefault(); show($(this).attr('data-sef-tab')); });
    var initial = $tabs.filter('.nav-tab-active').attr('data-sef-tab') || 'school';
    show(initial);

    // Χρήσιμες υπηρεσίες: προσθήκη / διαγραφή / σειρά / βαθμίδα
    var $links = $('[data-sef-links] tbody');
    var schoolType = $('#sef-school_level').val();
    var tpl = $('[data-sef-link-template]').html() || '';
    var counter = Date.now();
    $('[data-sef-link-add]').on('click', function () {
      var $row = $(tpl.replace(/__i__/g, 'n' + (counter++)));
      $links.append($row);
      $row.find('input').first().trigger('focus');
    });
    $links.on('click', '[data-sef-link-del]', function () { $(this).closest('tr').remove(); });
    $links.on('click', '[data-sef-up]', function () { var $r = $(this).closest('tr'); $r.prev().before($r); });
    $links.on('click', '[data-sef-down]', function () { var $r = $(this).closest('tr'); $r.next().after($r); });
    function markLevels() {
      schoolType = $('#sef-school_level').val();
      $links.find('[data-sef-link-row]').each(function () {
        var lv = $(this).find('[data-sef-level]').val();
        var match = lv === 'all' || lv === schoolType || (lv === 'secondary' && schoolType !== 'primary');
        $(this).toggleClass('is-other-level', !match);
      });
    }
    $links.on('change', '[data-sef-level]', markLevels);
    $('#sef-school_level').on('change', markLevels);

    // Επιλογή αρχείων από τα Πολυμέσα (κενό έντυπο, έγγραφα για εκτύπωση)
    $(document).on('click', '[data-sef-media-pick]', function (e) {
      e.preventDefault();
      if (!window.wp || !wp.media) { return; }
      var $box = $(this).closest('[data-sef-media]');
      var multiple = $box.attr('data-multiple') === '1';
      var isLogo = $box.closest('.sef-logo-conf').length > 0;
      var frame = wp.media(isLogo ? { title: 'Λογότυπο εντύπου (εικόνα)', button: { text: 'Χρήση' }, multiple: false, library: { type: 'image' } } : { title: multiple ? 'Αρχεία εντύπου (PDF / Word)' : 'Κενό έντυπο (PDF / Word)', button: { text: 'Χρήση' }, multiple: multiple ? 'add' : false });
      frame.on('select', function () {
        var sel = frame.state().get('selection').toJSON();
        $box.find('[data-sef-media-ids]').val(sel.map(function (a) { return a.id; }).join(','));
        $box.find('[data-sef-media-list]').empty().append(sel.map(function (a) { return $('<span class="sef-media-item">').text(a.filename || a.title); }));
        $box.find('[data-sef-media-clear]').prop('hidden', false);
        $box.find('[data-sef-media-pick]').text('Αλλαγή');
      });
      frame.open();
    });
    // 0.9.22: λογότυπο εντύπου — η επιλογή εικόνας φαίνεται μόνο με «Δική μου εικόνα»
    $(document).on('change', '[data-sef-logo-mode]', function () {
      $(this).closest('.sef-logo-conf').find('[data-sef-logo-custom]').prop('hidden', this.value !== 'custom');
    });
    $(document).on('click', '[data-sef-media-clear]', function (e) {
      e.preventDefault();
      var $box = $(this).closest('[data-sef-media]');
      $box.find('[data-sef-media-ids]').val('');
      $box.find('[data-sef-media-list]').empty();
      $(this).prop('hidden', true);
    });

    // Έγγραφα για εκτύπωση & σύνδεσμοι
    var $docs = $('[data-sef-docs] tbody');
    var docTpl = $('[data-sef-doc-template]').html() || '';
    $('[data-sef-doc-add]').on('click', function () {
      var $row = $(docTpl.replace(/__i__/g, 'n' + (counter++)));
      $docs.append($row);
      $row.find('input[type="text"]').first().trigger('focus');
    });
    $docs.on('click', '[data-sef-doc-del]', function () { $(this).closest('tr').remove(); });
    $docs.on('change', '[data-sef-doc-kind]', function () { $(this).closest('tr').attr('data-kind', $(this).val()); });

    // Είδη άδειας εκπαιδευτικών
    var $leaves = $('[data-sef-leaves] tbody'); // και ο πίνακας «Περιπτώσεις απουσιών» (ίδια χειριστήρια)
    var absTpl = $('[data-sef-absence-template]').html() || '';
    var topTpl = $('[data-sef-topic-template]').html() || '';
    $('[data-sef-topic-add]').on('click', function () {
      var $row = $(topTpl.replace(/__i__/g, 'n' + (counter++)));
      $('[data-sef-topics] tbody').append($row);
      $row.find('input[type="text"]').first().trigger('focus');
    });
    $('[data-sef-absence-add]').on('click', function () {
      var $row = $(absTpl.replace(/__i__/g, 'n' + (counter++)));
      $('[data-sef-absences] tbody').append($row);
      $row.find('input[type="text"]').first().trigger('focus');
    });
    var leaveTpl = $('[data-sef-leave-template]').html() || '';
    $('[data-sef-leave-add]').on('click', function () {
      var $row = $(leaveTpl.replace(/__i__/g, 'n' + (counter++)));
      $('[data-sef-panel="leaves"] [data-sef-leaves] tbody').append($row);
      $row.find('input[type="text"]').first().trigger('focus');
    });
    // 0.9.15: Δράσεις & εκδρομές — νέα, αντιγραφή, διαγραφή, σύνδεσμος
    var $acts = $('[data-sef-acts] tbody');
    var actTpl = $('[data-sef-act-template]').html() || '';
    function actKind($r) { $r.find('[data-sef-act-to]').prop('hidden', $r.find('[data-sef-act-kind]').val() !== 'multi'); }
    $('[data-sef-act-add]').on('click', function () {
      var $row = $(actTpl.replace(/__i__/g, 'n' + (counter++)));
      $acts.prepend($row);
      $row.find('input[type=text]').first().trigger('focus');
    });
    $acts.on('change', '[data-sef-act-kind]', function () { actKind($(this).closest('tr')); });
    $acts.on('click', '[data-sef-act-del]', function () { $(this).closest('tr').remove(); });
    $acts.on('click', '[data-sef-act-copy]', function () {
      var $src = $(this).closest('tr');
      var key = 'n' + (counter++);
      var $row = $(actTpl.replace(/__i__/g, key));
      $src.find('input, select').each(function () {
        var m = /\[activities\]\[[^\]]+\]\[([a-z]+)\]$/.exec(this.name || '');
        if (!m || m[1] === 'id') { return; }
        var $dst = $row.find('[name$="[' + m[1] + ']"]');
        if (this.type === 'checkbox') { $dst.prop('checked', this.checked); } else { $dst.val($(this).val()); }
      });
      var $t = $row.find('[name$="[title]"]'); $t.val(($t.val() || '') + ' (αντίγραφο)');
      actKind($row);
      $src.after($row);
      $t.trigger('focus').trigger('select');
    });
    $acts.on('click', '[data-sef-act-link]', function () {
      var btn = this, url = $(this).attr('data-sef-act-link'), old = btn.textContent;
      var done = function (ok) { btn.textContent = ok ? 'Αντιγράφηκε ✓' : url; setTimeout(function () { btn.textContent = old; }, ok ? 2000 : 8000); };
      if (navigator.clipboard && window.isSecureContext) { navigator.clipboard.writeText(url).then(function () { done(true); }, function () { done(false); }); }
      else { window.prompt('Αντιγράψτε τον σύνδεσμο:', url); }
    });

    $leaves.on('click', '[data-sef-leave-del]', function () { $(this).closest('tr').remove(); });
    $leaves.on('click', '[data-sef-up]', function () { var $r = $(this).closest('tr'); $r.prev().before($r); });
    $leaves.on('click', '[data-sef-down]', function () { var $r = $(this).closest('tr'); $r.next().after($r); });

    // «Χρήση πρότασης» (π.χ. επωνυμία σε γενική)
    $(document).on('click', '[data-sef-fill]', function () { $('#' + $(this).attr('data-sef-fill')).val($(this).attr('data-value')).trigger('focus'); $(this).remove(); });

    if ($.fn.wpColorPicker) { $('.sef-color').wpColorPicker(); }

    var frame;
    $('[data-sef-logo-pick]').on('click', function (e) {
      e.preventDefault();
      if (!window.wp || !wp.media) { return; }
      if (!frame) {
        frame = wp.media({ title: 'Λογότυπο σχολείου', button: { text: 'Χρήση εικόνας' }, library: { type: 'image' }, multiple: false });
        frame.on('select', function () {
          var a = frame.state().get('selection').first().toJSON();
          var url = a.sizes && a.sizes.medium ? a.sizes.medium.url : a.url;
          $('[data-sef-logo-id]').val(a.id);
          $('[data-sef-logo-preview]').attr('src', url).prop('hidden', false);
          $('[data-sef-logo-clear]').prop('hidden', false);
        });
      }
      frame.open();
    });
    $('[data-sef-logo-clear]').on('click', function (e) {
      e.preventDefault();
      $('[data-sef-logo-id]').val('0');
      $('[data-sef-logo-preview]').prop('hidden', true).attr('src', '');
      $(this).prop('hidden', true);
    });
  });
  /* 0.9.2: έτοιμα shortcode του συνδέσμου-προβολής — αντιγραφή και «φτιάξτε το δικό σας» με προεπισκόπηση */
  $(function () {
    $(document).on('click', '[data-sef-copy]', function () {
      var b = this, f = document.querySelector(b.getAttribute('data-sef-copy')); if (!f) { return; }
      var done = function () { var t = b.textContent; b.textContent = 'Αντιγράφηκε ✓'; setTimeout(function () { b.textContent = t; }, 1600); };
      if (navigator.clipboard && window.isSecureContext) { navigator.clipboard.writeText(f.value).then(done, function () { f.select(); document.execCommand('copy'); done(); }); }
      else { f.focus(); f.select(); try { document.execCommand('copy'); } catch (e) {} done(); }
    });
    var $b = $('[data-sef-promo-builder]'); if (!$b.length) { return; }
    var D = { kicker: 'Νέα υπηρεσία του σχολείου', title: 'Ηλεκτρονικά έντυπα και αιτήσεις', text: 'Αιτήσεις και δηλώσεις γονέων, άδειες εκπαιδευτικών και υπεύθυνες δηλώσεις, από το σπίτι.', button: 'Είσοδος' };
    var q = function (v) { return String(v).replace(/"([^"]*)"/g, '«$1»').replace(/"/g, '«').replace(/[\[\]]/g, ''); };
    function update() {
      var side = $b.find('[name="sef_pb_place"]:checked').val() === 'side', a = [];
      if (side) { a.push('heading="h3"'); }
      if ($b.find('[data-pb="sections"]').prop('checked')) { a.push('sections="yes"'); }
      if ($b.find('[data-pb="season"]').prop('checked')) { a.push('season="yes"'); }
      ['kicker', 'title', 'text', 'button'].forEach(function (k) { var v = $.trim($b.find('[data-pb="' + k + '"]').val()); if (v !== D[k]) { a.push(k + '="' + q(v) + '"'); } });
      $b.find('[data-pb-out]').val('[school_eforms_link' + (a.length ? ' ' + a.join(' ') : '') + ']');
      // προεπισκόπηση
      var $f = $b.find('[data-pb-frame]'); $f.toggleClass('is-side', side);
      var kv = $.trim($b.find('[data-pb="kicker"]').val()), tv = $.trim($b.find('[data-pb="text"]').val());
      $f.find('.sef-promo__kicker').text(kv).prop('hidden', !kv);
      $f.find('.sef-promo__title').text($.trim($b.find('[data-pb="title"]').val()) || D.title);
      $f.find('.sef-promo__text').text(tv).prop('hidden', !tv);
      $f.find('.sef-promo__btn').contents().first()[0].nodeValue = $.trim($b.find('[data-pb="button"]').val()) || D.button;
      $f.find('.sef-promo__links').prop('hidden', !$b.find('[data-pb="sections"]').prop('checked'));
      $f.find('.sef-promo__now').prop('hidden', !$b.find('[data-pb="season"]').prop('checked'));
    }
    $b.on('input change', 'input, textarea', update); update();
  });
})(jQuery);

/* Κρύψιμο όσων δεν αφορούν τη βαθμίδα/τον τύπο του σχολείου (0.9.11) */
(function ($) {
  'use strict';
  $(function () {
    var $level = $('#sef-school_level'), $kind = $('#sef-school_kind'), $music = $('#sef-music_school_name');
    if (!$level.length) { return; }
    var KEY = 'sefShowAll', showAll = false;
    try { showAll = window.localStorage.getItem(KEY) === '1'; } catch (e) { /* χωρίς αποθήκευση */ }
    var list = function (v) { return $.grep(String(v || '').split(','), function (x) { return x !== ''; }); };
    function lvMatch(levels, level) {
      return !levels.length || $.inArray('all', levels) > -1 || $.inArray(level, levels) > -1 ||
        (level !== 'primary' && $.inArray('secondary', levels) > -1);
    }
    function fits(el, level, kind) {
      var $el = $(el), lv;
      var sel = $el.attr('data-lv-sel');
      lv = sel ? list($el.find(sel).first().val()) : list($el.attr('data-lv'));
      var kd = list($el.attr('data-kd'));
      if (lvMatch(lv, level) && (!kd.length || $.inArray(kind, kd) > -1)) { return true; }
      if ($el.attr('data-or-kd') && $el.attr('data-or-kd') === kind) { return true; }
      // Έντυπο του Μουσικού σε Δημοτικό, όταν έχει οριστεί «Μουσικό σχολείο της περιοχής»
      if ($el.attr('data-tomus') === '1' && level === 'primary' && $.trim($music.val() || '') !== '') { return true; }
      // «Εμφάνιση και σε αυτό το σχολείο»: το έντυπο αφορά πλέον το σχολείο
      return $el.find('[data-sef-keep]').is(':checked');
    }
    function label() {
      var l = $level.find('option:selected').text(), k = $kind.val();
      return k && k !== 'general' ? l + ' · ' + $kind.find('option:selected').text() : l;
    }
    // Γραμμή ενημέρωσης σε κάθε καρτέλα που έχει κάτι προς απόκρυψη
    $('[data-sef-panel]').each(function () {
      if (!$(this).find('[data-sef-scope]').length || $(this).attr('data-sef-panel') === 'school') { return; }
      $(this).prepend('<p class="sef-scope-bar" data-sef-scope-bar hidden><span data-sef-scope-msg></span> ' +
        '<label><input type="checkbox" data-sef-show-all> Εμφάνιση όλων</label></p>');
    });
    function apply() {
      var level = $level.val(), kind = $kind.val();
      $('[data-sef-panel]').each(function () {
        var $p = $(this), hidden = 0;
        $p.find('[data-sef-scope]').each(function () {
          var ok = fits(this, level, kind);
          if (!ok) { hidden++; }
          this.hidden = !ok && !showAll;
        });
        $p.find('[data-sef-scope-group]').each(function () {
          var $items = $(this).find('[data-sef-scope]');
          this.hidden = $items.length > 0 && $items.filter(function () { return !this.hidden; }).length === 0;
        });
        var $bar = $p.find('[data-sef-scope-bar]');
        $bar.prop('hidden', hidden === 0);
        $bar.find('[data-sef-scope-msg]').text((showAll ? 'Εμφανίζονται και ' : 'Κρύβονται ') + hidden +
          (hidden === 1 ? ' στοιχείο που δεν αφορά' : ' στοιχεία που δεν αφορούν') + ' το σχολείο (' + label() + ').');
        $bar.find('[data-sef-show-all]').prop('checked', showAll);
      });
    }
    $(document).on('change', '[data-sef-show-all]', function () {
      showAll = this.checked;
      try { window.localStorage.setItem(KEY, showAll ? '1' : '0'); } catch (e) { /* χωρίς αποθήκευση */ }
      apply();
    });
    $level.add($kind).on('change', apply);
    $music.on('input', apply);
    $(document).on('change', '[data-sef-keep]', apply);
    // Αλλαγή βαθμίδας σε μια γραμμή (υπηρεσίες / απουσίες): δεν κρύβεται αμέσως όσο τη διορθώνει κανείς.
    $(document).on('change', '[data-sef-scope] [data-sef-level]', function () {
      var tr = $(this).closest('[data-sef-scope]')[0];
      if (tr && !fits(tr, $level.val(), $kind.val())) { $(tr).addClass('is-other-level'); }
    });
    apply();
  });
})(jQuery);
