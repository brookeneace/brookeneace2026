const menuButton = document.querySelector(".menu-button");
const closeButton = document.querySelector(".close-button");
const overlay = document.querySelector(".menu-overlay");
const sideMenu = document.querySelector(".side-menu");

function openMenu() {
  document.body.classList.add("menu-open");
  menuButton.setAttribute("aria-expanded", "true");
  sideMenu.setAttribute("aria-hidden", "false");
}

function closeMenu() {
  document.body.classList.remove("menu-open");
  menuButton.setAttribute("aria-expanded", "false");
  sideMenu.setAttribute("aria-hidden", "true");
}

menuButton.addEventListener("click", openMenu);
closeButton.addEventListener("click", closeMenu);
overlay.addEventListener("click", closeMenu);

document.addEventListener("keydown", (event) => {
  if (event.key === "Escape") closeMenu();
});