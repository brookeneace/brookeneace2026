(() => {
  const competencyTriggers = document.querySelectorAll(
	".competency-trigger"
  );

  competencyTriggers.forEach((trigger) => {
	trigger.addEventListener("click", () => {
	  const panelId = trigger.getAttribute("aria-controls");
	  const panel = document.getElementById(panelId);

	  if (!panel) {
		return;
	  }

	  const isExpanded =
		trigger.getAttribute("aria-expanded") === "true";

	  trigger.setAttribute(
		"aria-expanded",
		String(!isExpanded)
	  );

	  if (isExpanded) {
		panel.hidden = true;
		trigger.closest(".competency-item")
		  ?.classList.remove("is-open");
	  } else {
		panel.hidden = false;
		trigger.closest(".competency-item")
		  ?.classList.add("is-open");
	  }
	});
  });
})();