document.querySelectorAll(".ghost-button, .primary-button").forEach((button) => {
  button.addEventListener("click", () => {
    const original = button.textContent;
    button.dataset.originalText = original;
    button.textContent = "Ready";
    window.setTimeout(() => {
      button.textContent = button.dataset.originalText || original;
    }, 1100);
  });
});
