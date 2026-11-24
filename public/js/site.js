(function () {
  var calm = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;

  // ---- Slider (Swiper): setiap elemen [data-swiper] ----
  document.querySelectorAll('[data-swiper]').forEach(function (el) {
    var o = JSON.parse(el.dataset.swiper);
    var delay = o.autoplay;
    o.autoplay = (delay && !calm) ? { delay: delay, disableOnInteraction: false, pauseOnMouseEnter: true } : false;
    o.navigation = { nextEl: el.querySelector('.swiper-button-next'), prevEl: el.querySelector('.swiper-button-prev') };
    o.pagination = { el: el.querySelector('.swiper-pagination'), clickable: true };
    new Swiper(el, o);
  });


  // ---- Hero otomatis: foto meluncur dari balik tepi layar, lalu berganti foto ----
  if (!calm) {
    document.querySelectorAll('[data-hero-pool]').forEach(function (side, si) {
      var pool = [];
      try { pool = JSON.parse(side.dataset.heroPool); } catch (e) {}
      var slots = side.querySelectorAll('.slot'), next = slots.length;
      slots.forEach(function (slot, i) {
        var img = slot.querySelector('img');
        // masuk pertama kali dari balik layar (bertahap)
        slot.classList.add('away', 'instant'); void slot.offsetWidth; slot.classList.remove('instant');
        setTimeout(function () { slot.classList.remove('away'); }, 500 + i * 700 + si * 350);
        if (pool.length <= slots.length || !img) return;
        var cycle = function () {
          slot.classList.add('away');                       // meluncur ke balik layar
          setTimeout(function () {
            next = (next + 1) % pool.length;
            var fresh = new Image();
            fresh.onload = function () { img.src = pool[next]; slot.classList.remove('away'); };  // kembali dengan foto baru
            fresh.onerror = function () { slot.classList.remove('away'); };
            fresh.src = pool[next];
          }, 1700);
        };
        setTimeout(function () { setInterval(cycle, 9000 + i * 1800 + si * 1000); }, 3500 + i * 2200 + si * 1200);
      });
    });
  }


  // ---- Latar hero: foto kue berganti otomatis (pudar silang) ----
  var bgs = document.querySelectorAll('.hero-bg .bg');
  if (bgs.length > 1 && !calm) {
    var startBg = function () {
      bgs.forEach(function (b) {
        if (b.dataset.bg) { var im = new Image(); im.src = b.dataset.bg; b.style.backgroundImage = "url('" + b.dataset.bg + "')"; }
      });
      var k = 0;
      setInterval(function () {
        bgs[k].classList.remove('on');
        k = (k + 1) % bgs.length;
        bgs[k].classList.add('on');
      }, 6000);
    };
    if (document.readyState === 'complete') startBg(); else window.addEventListener('load', startBg);
  }

  // ---- Foto besar (GLightbox) ----
  if (window.GLightbox) GLightbox({ selector: '.glightbox', loop: false, touchNavigation: true });

  // ---- Kartu miring 3D ----
  if (window.VanillaTilt && !calm) {
    VanillaTilt.init(document.querySelectorAll('[data-tilt]'), { max: 6, speed: 500, glare: true, 'max-glare': 0.15, perspective: 900 });
  }

  // ---- Komponen Alpine ----
  document.addEventListener('alpine:init', function () {
    Alpine.data('catalog', function (items, cats, wa) {
      return {
        items: items, cats: cats, q: '', cat: new URLSearchParams(window.location.search).get('kategori') || 'Semua',
        focus: false, shown: 12, sort: 'popular', selected: null,
        match: function (i, t) {
          var n = i.name.toLowerCase();
          return n.startsWith(t) || n.split(' ').some(function (w) { return w.startsWith(t); })
            || (i.keywords || '').toLowerCase().indexOf(t) > -1
            || (i.category || '').toLowerCase().indexOf(t) > -1;
        },
        get term() { return this.q.trim().toLowerCase(); },
        get quick() {
          var priority = ['rolling-durian', 'roll-cake', 'cheesecake', 'brownies', 'roti-es-krim'];
          return priority.map(function (slug) {
            return this.items.find(function (item) { return item.slug === slug; });
          }, this).filter(Boolean);
        },
        get suggestions() {
          var t = this.term, self = this;
          var list = t ? this.items.filter(function (i) { return self.match(i, t); }) : this.items.filter(function (i) { return i.badge; });
          return list.slice(0, 6);
        },
        get recL() { return this.suggestions.filter(function (_, n) { return n % 2 === 0; }); },
        get recR() { return this.suggestions.filter(function (_, n) { return n % 2 === 1; }); },
        get filtered() {
          var t = this.term, c = this.cat;
          var list = this.items.filter(function (i) {
            var itemCategory = (i.category || '').toLowerCase(), selectedCategory = (c || '').toLowerCase();
            var sameCategory = c === 'Semua' || (itemCategory && selectedCategory && (
              itemCategory === selectedCategory || itemCategory.indexOf(selectedCategory) > -1 || selectedCategory.indexOf(itemCategory) > -1
            ));
            return sameCategory && (!t || this.match(i, t));
          }, this);
          if (this.sort === 'popular') {
            return list.slice().sort(function (a, b) { return (a.rank || 999) - (b.rank || 999); });
          }
          return list.slice().sort(function (a, b) { return a.name.localeCompare(b.name, 'id'); });
        },
        get visible() { return this.filtered.slice(0, this.shown); },
        get hasMore() { return this.filtered.length > this.shown; },
        pickCategory: function (category) { this.cat = category; this.shown = 12; },
        loadMore: function () { this.shown += 12; },
        wa: function (i) { return 'https://wa.me/' + wa + '?text=' + encodeURIComponent('Halo kak, saya mau pesan ' + i.name + '.'); },
        rupiah: function (n) { return n ? 'Rp ' + Number(n).toLocaleString('id-ID') : 'Hubungi kami'; }
      };
    });

    Alpine.data('outletsPage', function (outlets) {
      return {
        outlets: outlets, q: '', city: 'Semua', shown: 6, selected: outlets[0] || null,
        get cities() { return ['Semua'].concat(Array.from(new Set(this.outlets.map(function (o) { return o.city; })))); },
        get mapEmbedUrl() {
          if (!this.selected) {
            return 'https://maps.google.com/maps?q=Trans%20Family%20Bakery%20Stabat&output=embed';
          }
          var query = this.selected.address || (this.selected.name + ' ' + this.selected.city);
          return 'https://maps.google.com/maps?q=' + encodeURIComponent(query) + '&output=embed';
        },
        get matches() {
          var t = this.q.trim().toLowerCase(), c = this.city;
          return this.outlets.filter(function (o) {
            return (c === 'Semua' || o.city === c) && (!t || (o.name + ' ' + o.city + ' ' + (o.address || '')).toLowerCase().indexOf(t) > -1);
          });
        },
        get filtered() { return this.matches.slice(0, this.shown); },
        get remaining() { return Math.max(this.matches.length - this.shown, 0); },
        get hasMore() { return this.remaining > 0; },
        syncSelection: function () {
          if (!this.matches.some(function (outlet) { return this.selected && outlet.slug === this.selected.slug; }, this)) {
            this.selected = this.matches[0] || null;
          }
        },
        selectCity: function (city) { this.city = city; this.shown = 6; this.syncSelection(); },
        selectOutlet: function (outlet) { this.selected = outlet; },
        loadMore: function () { this.shown += 3; }
      };
    });

    Alpine.data('articlesPage', function (articles, cats) {
      return {
        articles: articles, cats: cats, cat: 'Semua', q: '', shown: 9,
        pick: function (c) { this.cat = c; this.shown = 9; },
        get pool() {
          var c = this.cat, term = this.q.trim().toLowerCase();
          return this.articles.filter(function (a) {
            var searchable = (a.title + ' ' + a.excerpt + ' ' + a.category).toLowerCase();
            return (c === 'Semua' || a.category === c) && (!term || searchable.indexOf(term) > -1);
          });
        },
        get popular() { return this.pool.slice(0, 3); },
        get featured() { return this.popular[0] || null; },
        get secondaryPopular() { return this.popular.slice(1, 3); },
        get rest() { return this.pool.slice(3); },
        get visible() { return this.rest.slice(0, this.shown); },
        get hasMore() { return this.rest.length > this.shown; },
        more: function () { this.shown += 9; },
        url: function (a) { return '/artikel/' + a.slug; }
      };
    });

    Alpine.data('contactForm', function (wa) {
      return {
        wa: wa, name: '', phone: '', message: '',
        send: function () {
          var text = 'Halo Trans Family Bakery, saya ' + this.name + ' (' + this.phone + '). ' + this.message;
          window.location.href = 'https://wa.me/' + this.wa + '?text=' + encodeURIComponent(text);
        }
      };
    });
  });
})();
