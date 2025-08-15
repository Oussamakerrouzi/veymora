(function() {
  'use strict';

  function $(selector, scope) { return (scope || document).querySelector(selector); }
  function $all(selector, scope) { return Array.prototype.slice.call((scope || document).querySelectorAll(selector)); }

  function showToast(message) {
    var toast = $('#toast');
    if (!toast) return;
    toast.textContent = message;
    toast.classList.add('is-visible');
    setTimeout(function() { toast.classList.remove('is-visible'); }, 2200);
  }

  function updateCartBadge(count) {
    var badge = $('#cartCount');
    if (badge) badge.textContent = String(count);
  }

  // Wishlist logic using localStorage
  var WISHLIST_KEY = 'livelyshop_wishlist_v1';

  function readWishlist() {
    try {
      var raw = localStorage.getItem(WISHLIST_KEY);
      if (!raw) return {};
      var parsed = JSON.parse(raw);
      if (typeof parsed !== 'object' || parsed === null) return {};
      return parsed;
    } catch (e) {
      return {};
    }
  }

  function writeWishlist(wishlist) {
    localStorage.setItem(WISHLIST_KEY, JSON.stringify(wishlist));
    var count = Object.keys(wishlist).length;
    var el = $('#wishlistCount');
    if (el) el.textContent = String(count);
    renderWishlistPanel();
  }

  function renderWishlistPanel() {
    var wishlist = readWishlist();
    var container = $('#wishlistItems');
    if (!container) return;
    container.innerHTML = '';
    Object.keys(wishlist).forEach(function(id) {
      var item = wishlist[id];
      var card = document.createElement('div');
      card.className = 'wishlist-item';
      card.innerHTML = '\n        <img class="wishlist-item__image" src="' + (item.image || '') + '" alt="' + (item.name || '') + '">\n        <div>\n          <div style="font-weight:700">' + (item.name || '') + '</div>\n          <div style="color:#ffd56b">$' + Number(item.price || 0).toFixed(2) + '</div>\n        </div>\n        <button class="btn btn--ghost" data-remove-wishlist="' + id + '">Remove</button>\n      ';
      container.appendChild(card);
    });
    $all('[data-remove-wishlist]', container).forEach(function(btn) {
      btn.addEventListener('click', function() {
        var id = btn.getAttribute('data-remove-wishlist');
        var wishlist = readWishlist();
        delete wishlist[id];
        writeWishlist(wishlist);
        var toggleBtn = document.querySelector('.btn-wishlist[data-product-id="' + id + '"]');
        if (toggleBtn) toggleBtn.classList.remove('is-active');
      });
    });
  }

  function initWishlistButtons() {
    var wishlist = readWishlist();
    // Initialize active states
    $all('.btn-wishlist').forEach(function(btn) {
      var id = btn.getAttribute('data-product-id');
      if (wishlist[id]) btn.classList.add('is-active');
      btn.addEventListener('click', function(e) {
        e.preventDefault();
        var id = btn.getAttribute('data-product-id');
        var name = btn.getAttribute('data-name');
        var price = parseFloat(btn.getAttribute('data-price') || '0');
        var image = btn.getAttribute('data-image');
        var wishlist = readWishlist();
        if (wishlist[id]) {
          delete wishlist[id];
          btn.classList.remove('is-active');
          showToast('Removed from wishlist');
        } else {
          wishlist[id] = { id: id, name: name, price: price, image: image };
          btn.classList.add('is-active');
          showToast('Added to wishlist');
        }
        writeWishlist(wishlist);
      });
    });
    renderWishlistPanel();
  }

  function initWishlistPanel() {
    var openBtn = $('#wishlistOpen');
    var closeBtn = $('#wishlistClose');
    var panel = $('#wishlistPanel');
    var overlay = $('#overlay');
    function open() { if (panel && overlay) { panel.setAttribute('aria-hidden', 'false'); overlay.classList.add('is-active'); } }
    function close() { if (panel && overlay) { panel.setAttribute('aria-hidden', 'true'); overlay.classList.remove('is-active'); } }
    if (openBtn) openBtn.addEventListener('click', function(e) { e.preventDefault(); open(); });
    if (closeBtn) closeBtn.addEventListener('click', function() { close(); });
    if (overlay) overlay.addEventListener('click', function() { close(); });
  }

  function initAddToCartButtons() {
    $all('.btn-add-to-cart').forEach(function(btn) {
      btn.addEventListener('click', function(e) {
        e.preventDefault();
        var id = btn.getAttribute('data-product-id');
        if (!id) return;
        var formData = new URLSearchParams();
        formData.set('action', 'add');
        formData.set('product_id', id);
        formData.set('quantity', '1');

        fetch('cart_action.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
          body: formData.toString()
        })
        .then(function(res) { return res.json(); })
        .then(function(json) {
          if (json && json.success) {
            updateCartBadge(json.cartCount || 0);
            showToast('Added to cart');
          } else {
            showToast(json && json.message ? json.message : 'Could not add to cart');
          }
        })
        .catch(function() { showToast('Network error. Try again.'); });
      });
    });
  }

  function initRipples() {
    $all('.btn').forEach(function(btn) {
      btn.addEventListener('click', function(e) {
        var rect = btn.getBoundingClientRect();
        var circle = document.createElement('span');
        var diameter = Math.max(rect.width, rect.height);
        circle.style.width = circle.style.height = diameter + 'px';
        circle.style.position = 'absolute';
        circle.style.background = 'rgba(255,255,255,0.4)';
        circle.style.borderRadius = '50%';
        circle.style.left = (e.clientX - rect.left - diameter / 2) + 'px';
        circle.style.top = (e.clientY - rect.top - diameter / 2) + 'px';
        circle.style.pointerEvents = 'none';
        circle.style.transform = 'scale(0)';
        circle.style.transition = 'transform 400ms ease, opacity 600ms ease';
        btn.style.position = 'relative';
        btn.style.overflow = 'hidden';
        btn.appendChild(circle);
        requestAnimationFrame(function() {
          circle.style.transform = 'scale(1)';
          circle.style.opacity = '0';
        });
        setTimeout(function() { if (circle.parentNode) circle.parentNode.removeChild(circle); }, 600);
      });
    });
  }

  function initPageProgress() {
    var bar = $('.page__progress');
    if (!bar) return;
    function onScroll() {
      var docHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
      var progress = docHeight > 0 ? (window.scrollY / docHeight) * 100 : 0;
      bar.style.width = progress + '%';
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  function initPageTransitions() {
    $all('a[href]')
      .filter(function(a) { return a.origin === window.location.origin && !a.hash && !a.target; })
      .forEach(function(link) {
        link.addEventListener('click', function(e) {
          var main = document.querySelector('.site-main');
          if (!main) return;
          e.preventDefault();
          main.style.animation = 'fadeIn 300ms ease reverse forwards';
          setTimeout(function() { window.location.href = link.href; }, 180);
        });
      });
  }

  document.addEventListener('DOMContentLoaded', function() {
    // Initialize wishlist badge count immediately
    var initialWishlist = readWishlist();
    var wc = $('#wishlistCount');
    if (wc) wc.textContent = String(Object.keys(initialWishlist).length);

    initWishlistPanel();
    initWishlistButtons();
    initAddToCartButtons();
    initRipples();
    initPageProgress();
    initPageTransitions();
  });
})();