/*
 * Northbeam — Minimal JavaScript for Responsive Navigation Menu
 * Handles accessible hamburger toggle, Escape key, outside click,
 * link click dismissal, and viewport resize cleanup.
 */
(function () {
  "use strict";

  const header = document.querySelector(".site-header");
  const toggleBtn = document.querySelector(".menu-toggle");
  const nav = document.querySelector("#primary-nav");

  if (!header || !toggleBtn || !nav) {
    return;
  }

  const desktopQuery = window.matchMedia("(min-width: 768px)");

  function setMenuOpen(isOpen, restoreFocus) {
    toggleBtn.setAttribute("aria-expanded", String(isOpen));
    toggleBtn.setAttribute(
      "aria-label",
      isOpen ? "Close navigation menu" : "Open navigation menu"
    );
    nav.classList.toggle("is-open", isOpen);

    if (!isOpen && restoreFocus) {
      toggleBtn.focus();
    }
  }

  toggleBtn.addEventListener("click", function () {
    const isExpanded = toggleBtn.getAttribute("aria-expanded") === "true";
    setMenuOpen(!isExpanded, false);
  });

  nav.addEventListener("click", function (event) {
    if (event.target.closest("a") && !desktopQuery.matches) {
      setMenuOpen(false, false);
    }
  });

  document.addEventListener("keydown", function (event) {
    if (
      event.key === "Escape" &&
      toggleBtn.getAttribute("aria-expanded") === "true"
    ) {
      setMenuOpen(false, true);
    }
  });

  document.addEventListener("click", function (event) {
    if (
      toggleBtn.getAttribute("aria-expanded") === "true" &&
      !header.contains(event.target)
    ) {
      setMenuOpen(false, false);
    }
  });

  desktopQuery.addEventListener("change", function (event) {
    if (event.matches) {
      setMenuOpen(false, false);
    }
  });
})();
