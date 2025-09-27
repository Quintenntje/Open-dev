export function initNavigation() {
  const hamburger = document.querySelector(".hamburger");
  const mobileMenu = document.querySelector(".mobile-menu");
  const body = document.body;

  function toggleMobileMenu() {
    const isActive = mobileMenu.classList.contains("active");

    if (isActive) {
      closeMobileMenu();
    } else {
      openMobileMenu();
    }
  }

  function openMobileMenu() {
    mobileMenu.classList.add("active");
    hamburger.classList.add("active");
    body.style.overflow = "hidden";
  }

  function closeMobileMenu() {
    mobileMenu.classList.remove("active");
    hamburger.classList.remove("active");
    body.style.overflow = "";
  }

  hamburger.addEventListener("click", toggleMobileMenu);

  const mobileMenuLinks = mobileMenu.querySelectorAll(".mobile-menu__link");
  mobileMenuLinks.forEach((link) => {
    link.addEventListener("click", closeMobileMenu);
  });

  mobileMenu.addEventListener("click", (e) => {
    if (e.target === mobileMenu) {
      closeMobileMenu();
    }
  });

  window.addEventListener("resize", () => {
    if (window.innerWidth > 768 && mobileMenu.classList.contains("active")) {
      closeMobileMenu();
    }
  });
}

export function initMobileNavDropdown() {
  const mobileNavDropdown = document.querySelector(".mobile-nav-dropdown");
  if (!mobileNavDropdown) return;

  mobileNavDropdown.addEventListener("click", (e) => {
    e.stopPropagation();
    mobileNavDropdown.classList.toggle("active");
  });

  document.addEventListener("click", (e) => {
    if (!mobileNavDropdown.contains(e.target)) {
      mobileNavDropdown.classList.remove("active");
    }
  });
}
