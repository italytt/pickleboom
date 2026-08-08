const navToggle = document.querySelector(".nav-toggle");
const siteNav = document.querySelector(".site-nav");

navToggle?.addEventListener("click", () => {
  const isOpen = siteNav.classList.toggle("open");
  navToggle.setAttribute("aria-expanded", String(isOpen));
});

document.querySelectorAll(".nav-drop-toggle").forEach((toggle) => {
  toggle.addEventListener("click", () => {
    const drop = toggle.parentElement;
    document.querySelectorAll(".nav-drop.open").forEach((other) => {
      if (other !== drop) {
        other.classList.remove("open");
        other.querySelector(".nav-drop-toggle")?.setAttribute("aria-expanded", "false");
      }
    });
    const isOpen = drop.classList.toggle("open");
    toggle.setAttribute("aria-expanded", String(isOpen));
  });
});

document.addEventListener("click", (event) => {
  if (event.target.closest(".nav-drop")) return;
  document.querySelectorAll(".nav-drop.open").forEach((drop) => {
    drop.classList.remove("open");
    drop.querySelector(".nav-drop-toggle")?.setAttribute("aria-expanded", "false");
  });
});

document.querySelectorAll("[data-form]").forEach((form) => {
  form.addEventListener("submit", () => {
    const note = form.querySelector(".form-note");
    if (note) note.textContent = "Sending your enquiry...";
  });
});
