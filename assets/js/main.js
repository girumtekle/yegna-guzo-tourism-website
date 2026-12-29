const $ = (s, r = document) => [...r.querySelectorAll(s)];
const root = document.documentElement,
  get = (k) => {
    try {
      return localStorage.getItem(k);
    } catch (e) {
      return null;
    }
  },
  set = (k, v) => {
    try {
      localStorage.setItem(k, v);
    } catch (e) { }
  };
root.dataset.theme = get("theme") || "dark";
$("#theme").forEach(
  (b) =>
  (b.onclick = () => {
    set("theme", (root.dataset.theme = root.dataset.theme === "dark" ? "light" : "dark"));
  }),
);
const slides = $(".hero-slide");
if (slides.length) {
  let i = 0,
    t,
    paused = false;
  const dots = $(".slide-dot"),
    cap = document.querySelector(".slide-caption");
  dots.forEach((d, n) => (d.hidden = n >= slides.length));
  const show = (n) => {
    i = (n + slides.length) % slides.length;
    slides.forEach((s, k) => s.classList.toggle("is-active", k === i));
    dots.forEach((d, k) => d.classList.toggle("active", k === i));
    cap.textContent = slides[i].ariaLabel;
  };
  const play = () => {
    clearInterval(t);
    if (!paused) t = setInterval(() => show(i + 1), 4500);
  };
  $(".slide-prev")[0].onclick = () => {
    show(i - 1);
    play();
  };
  $(".slide-next")[0].onclick = () => {
    show(i + 1);
    play();
  };
  dots.forEach(
    (d, n) =>
    (d.onclick = () => {
      show(n);
      play();
    }),
  );
  $(".slide-pause")[0].onclick = (e) => {
    paused = !paused;
    e.target.textContent = paused ? "▶" : "Ⅱ";
    play();
  };
  show(0);
  play();
}
$("#placeSearch").forEach(
  (x) =>
  (x.oninput = () =>
    $(".searchable").forEach((c) => (c.hidden = !c.dataset.name.includes(x.value.toLowerCase())))),
);
$(".activity-filter").forEach(
  (b) =>
  (b.onclick = () => {
    $(".activity-filter").forEach((a) => a.classList.toggle("active", a === b));
    $(".activity-card").forEach(
      (c) => (c.hidden = b.dataset.filter !== "all" && c.dataset.type !== b.dataset.filter),
    );
  }),
);
$("#activitySort").forEach(
  (s) =>
  (s.onchange = () => {
    const g = document.getElementById("activityGrid");
    $(".activity-card", g)
      .sort((a, b) => {
        const x = a.dataset,
          y = b.dataset;
        return s.value === "price-low"
          ? x.price - y.price
          : s.value === "price-high"
            ? y.price - x.price
            : s.value === "name"
              ? x.title.localeCompare(y.title)
              : y.featured - x.featured;
      })
      .forEach((c) => g.append(c));
  }),
);
$("#menu").forEach(
  (b) => (b.onclick = () => document.querySelector(".site-header nav").classList.toggle("open")),
);

// theme symbol
const themeButton = document.getElementById("theme");
const themeIcon = () => (themeButton.textContent = root.dataset.theme === "dark" ? "☀" : "☾");
themeIcon();
themeButton.addEventListener("click", themeIcon);
// "Other" nationality
$("#nationality").forEach(
  (select) =>
  (select.onchange = () => {
    const box = document.getElementById("otherNation");
    box.hidden = select.value !== "Other";
    box.querySelector("input").required = !box.hidden;
  }),
);
// profile tabs
const openTab = (name) => {
  $('[data-panel]').forEach((panel) => (panel.hidden = panel.dataset.panel !== name));
  $('[data-tab]').forEach((tab) => tab.classList.toggle('active', tab.dataset.tab === name));
  $('.profile > form').forEach((form) => (form.hidden = name === 'bookings' || name === 'settings'));
};
if ($('[data-tab]').length) {
  $('[data-tab]').forEach((tab) => (tab.onclick = () => openTab(tab.dataset.tab)));
  openTab(['#bookings', '#cancel-rules'].includes(location.hash) ? 'bookings' : 'personal');
}
// edit profile
$('#editProfile').forEach((button) => (button.onclick = () => {
  document.getElementById('profileFields').disabled = false;
  document.getElementById('saveProfile').hidden = false;
  button.hidden = true;
}));
// settings tab
$('#prefTheme').forEach((button) => (button.onclick = () => themeButton.click()));
$('#prefLang').forEach((select) => {
  const main = document.getElementById('lang');
  select.value = main.value;
  select.onchange = () => {
    main.value = select.value;
    main.onchange();
  };
});
// booking total
$('#total').forEach((total) => {
  const type = document.getElementById('package');
  const people = document.getElementById('travelers');
  const update = () => {
    const percent = type.selectedOptions[0].dataset.percent;
    const amount = (price) => Math.round((price * percent * people.value) / 100);
    total.textContent = amount(total.dataset.price).toLocaleString('en-US');
    const saved = amount(total.dataset.original) - amount(total.dataset.price);
    document.getElementById('saving').hidden = saved <= 0;
    document.getElementById('original').textContent = amount(total.dataset.original).toLocaleString('en-US');
    document.getElementById('difference').textContent = saved.toLocaleString('en-US');
  };
  type.onchange = people.oninput = update;
  update();
});
// required / optional note under forms
$("form.form-card").forEach((form) => {
  if (form.querySelector("input:not([type=hidden]), textarea, select")) {
    form.insertAdjacentHTML(
      "beforeend",
      '<small class="muted">* Required. Fields marked (optional) can be left empty.</small>',
    );
  }
});

// back arrow
$('#back').forEach((link) => (link.onclick = (event) => {
  if (document.referrer.startsWith(location.origin) && history.length > 1) {
    event.preventDefault();
    history.back();
  }
}));
// photo viewer
const viewer = document.getElementById('viewer');
if (viewer) {
  $('.thumb img').forEach((img) => (img.parentElement.onclick = () => {
    viewer.firstElementChild.src = img.src;
    viewer.firstElementChild.alt = img.alt;
    viewer.showModal();
  }));
  viewer.onclick = () => viewer.close();
}
