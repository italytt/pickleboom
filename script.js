const navToggle = document.querySelector(".nav-toggle");
const siteNav = document.querySelector(".site-nav");

navToggle?.addEventListener("click", () => {
  const isOpen = siteNav.classList.toggle("open");
  navToggle.setAttribute("aria-expanded", String(isOpen));
});

document.querySelectorAll("[data-form]").forEach((form) => {
  form.addEventListener("submit", () => {
    const note = form.querySelector(".form-note");
    if (note) note.textContent = "Sending your enquiry...";
  });
});
