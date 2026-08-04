(() => {
  const projectDrawerTriggers = document.querySelectorAll(
	".project-drawer-trigger"
  );

  const projectDrawers = document.querySelectorAll(
	".project-drawer"
  );

  const projectDrawerOverlay = document.querySelector(
	".project-drawer-overlay"
  );

  let activeProjectDrawer = null;
  let activeProjectTrigger = null;

  function openProjectDrawer(trigger) {
	const drawerId = trigger.dataset.drawer;
	const drawer = document.getElementById(drawerId);

	if (!drawer || !projectDrawerOverlay) {
	  return;
	}

	activeProjectDrawer = drawer;
	activeProjectTrigger = trigger;

	drawer.classList.add("is-open");
	projectDrawerOverlay.classList.add("is-visible");
	document.body.classList.add("project-drawer-open");

	drawer.setAttribute("aria-hidden", "false");
	projectDrawerOverlay.setAttribute("aria-hidden", "false");
	trigger.setAttribute("aria-expanded", "true");

	const closeButton = drawer.querySelector(
	  ".project-drawer-close"
	);

	closeButton?.focus();
  }

  function closeProjectDrawer() {
	if (!activeProjectDrawer || !projectDrawerOverlay) {
	  return;
	}

	activeProjectDrawer.classList.remove("is-open");
	projectDrawerOverlay.classList.remove("is-visible");
	document.body.classList.remove("project-drawer-open");

	activeProjectDrawer.setAttribute("aria-hidden", "true");
	projectDrawerOverlay.setAttribute("aria-hidden", "true");

	if (activeProjectTrigger) {
	  activeProjectTrigger.setAttribute(
		"aria-expanded",
		"false"
	  );

	  activeProjectTrigger.focus();
	}

	activeProjectDrawer = null;
	activeProjectTrigger = null;
  }

  projectDrawerTriggers.forEach((trigger) => {
	trigger.addEventListener("click", () => {
	  openProjectDrawer(trigger);
	});
  });

  projectDrawers.forEach((drawer) => {
	const closeButton = drawer.querySelector(
	  ".project-drawer-close"
	);

	closeButton?.addEventListener(
	  "click",
	  closeProjectDrawer
	);
  });

  projectDrawerOverlay?.addEventListener(
	"click",
	closeProjectDrawer
  );

  document.addEventListener("keydown", (event) => {
	if (
	  event.key === "Escape" &&
	  activeProjectDrawer
	) {
	  closeProjectDrawer();
	}
  });
})();

document.querySelectorAll(".case-study-toggle").forEach((button) => {

	button.addEventListener("click", () => {

		const drawer = button.closest(".project-drawer");
		const more = drawer.querySelector(".case-study-more");

		more.classList.toggle("is-open");

		button.textContent = more.classList.contains("is-open")
			? "Show less –"
			: "Show more +";

	});

});