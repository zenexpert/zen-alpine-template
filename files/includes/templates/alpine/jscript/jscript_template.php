<?php
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
?>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var overlay = document.getElementById('alpineSearchOverlay');
  var openBtn = document.getElementById('alpineSearchOpen');
  var closeBtn = document.getElementById('alpineSearchClose');
  var toggle = function (show) {
    if (!overlay) return;
    overlay.classList.toggle('active', show);
    overlay.classList.toggle('d-none', !show);
    overlay.setAttribute('aria-hidden', show ? 'false' : 'true');
    if (show) {
      var field = overlay.querySelector('input[name="keyword"]');
      if (field) field.focus();
    }
  };
  if (openBtn) openBtn.addEventListener('click', function () { toggle(true); });
  if (closeBtn) closeBtn.addEventListener('click', function () { toggle(false); });
  document.querySelectorAll('[data-pr-search]').forEach(function (el) {
    if (el.id === 'alpineSearchOpen') return;
    el.addEventListener('click', function () { toggle(true); });
  });
  document.querySelectorAll('.btn-close-search').forEach(function (el) {
    el.addEventListener('click', function () { toggle(false); });
  });

  // PDP quantity stepper
  (function () {
    document.querySelectorAll('[data-alpine-qty]').forEach(function (wrap) {
      var input = wrap.querySelector('input[name="cart_quantity"], .alpine-atc-qty-input');
      if (!input) return;
      var min = parseFloat(wrap.getAttribute('data-min') || input.getAttribute('min') || '1') || 1;
      var maxAttr = wrap.getAttribute('data-max') || input.getAttribute('max');
      var max = maxAttr ? parseFloat(maxAttr) : 0;
      var clamp = function (n) {
        if (isNaN(n) || n < min) n = min;
        if (max > 0 && n > max) n = max;
        return n;
      };
      var setVal = function (n) {
        input.value = String(clamp(n));
      };
      wrap.querySelectorAll('.alpine-qty-minus').forEach(function (btn) {
        btn.addEventListener('click', function () {
          setVal((parseFloat(input.value) || min) - 1);
        });
      });
      wrap.querySelectorAll('.alpine-qty-plus').forEach(function (btn) {
        btn.addEventListener('click', function () {
          setVal((parseFloat(input.value) || min) + 1);
        });
      });
      input.addEventListener('change', function () {
        setVal(parseFloat(input.value) || min);
      });
      input.addEventListener('blur', function () {
        setVal(parseFloat(input.value) || min);
      });
    });
  })();

  // Product gallery lightbox (group by data-gallery)
  (function () {
    var links = Array.prototype.slice.call(document.querySelectorAll('[data-alpine-lightbox]'));
    if (!links.length) return;
    var box = document.createElement('div');
    box.className = 'alpine-lightbox';
    box.innerHTML = '<button type="button" class="alpine-lightbox-close" aria-label="Close">&times;</button>' +
      '<button type="button" class="alpine-lightbox-prev" aria-label="Previous">&lsaquo;</button>' +
      '<img alt="">' +
      '<button type="button" class="alpine-lightbox-next" aria-label="Next">&rsaquo;</button>';
    document.body.appendChild(box);
    var img = box.querySelector('img');
    var items = links.map(function (a) { return a.getAttribute('href'); });
    var index = 0;
    var show = function (i) {
      index = (i + items.length) % items.length;
      img.src = items[index];
      box.classList.add('is-open');
      document.body.style.overflow = 'hidden';
    };
    var hide = function () {
      box.classList.remove('is-open');
      document.body.style.overflow = '';
    };
    links.forEach(function (a, i) {
      a.addEventListener('click', function (e) {
        e.preventDefault();
        show(i);
      });
    });
    box.querySelector('.alpine-lightbox-close').addEventListener('click', hide);
    box.querySelector('.alpine-lightbox-prev').addEventListener('click', function () { show(index - 1); });
    box.querySelector('.alpine-lightbox-next').addEventListener('click', function () { show(index + 1); });
    box.addEventListener('click', function (e) { if (e.target === box) hide(); });
    document.addEventListener('keydown', function (e) {
      if (!box.classList.contains('is-open')) return;
      if (e.key === 'Escape') hide();
      if (e.key === 'ArrowLeft') show(index - 1);
      if (e.key === 'ArrowRight') show(index + 1);
    });
  })();
  // Megamenu: stretch panel to full #navbarNavDropdown width while keeping
  // top anchored under the hovered item (avoids multi-row hover gap).
  (function () {
    var menuRoot = document.getElementById('navbarNavDropdown');
    if (!menuRoot) return;

    var positionMega = function (li) {
      var panel = li.querySelector(':scope > .dropdown-megamenu');
      if (!panel) return;
      if (window.innerWidth < 992) {
        panel.style.left = '';
        panel.style.width = '';
        return;
      }
      var rootRect = menuRoot.getBoundingClientRect();
      var liRect = li.getBoundingClientRect();
      panel.style.left = (rootRect.left - liRect.left) + 'px';
      panel.style.width = rootRect.width + 'px';
    };

    document.querySelectorAll('.alpine-dropdown-mega').forEach(function (li) {
      li.addEventListener('mouseenter', function () { positionMega(li); });
      li.addEventListener('focusin', function () { positionMega(li); });
      li.addEventListener('shown.bs.dropdown', function () { positionMega(li); });
    });

    window.addEventListener('resize', function () {
      document.querySelectorAll('.alpine-dropdown-mega.show').forEach(positionMega);
    });
  })();
});
</script>
