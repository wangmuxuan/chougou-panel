const panelTitle = document.getElementById("panel-title");
const navItems = document.querySelectorAll(".nav-item");
const panels = document.querySelectorAll("[id$='-panel']");

navItems.forEach((item) => {
  item.addEventListener("click", () => {
    const key = item.dataset.panel;
    navItems.forEach((nav) => nav.classList.remove("active"));
    panels.forEach((panel) => panel.classList.add("is-hidden"));

    item.classList.add("active");
    document.getElementById(`${key}-panel`)?.classList.remove("is-hidden");
    if (panelTitle) panelTitle.textContent = item.textContent || "总览";
  });
});

const cpuValue = document.getElementById("cpu-value");
const memValue = document.getElementById("mem-value");
const diskValue = document.getElementById("disk-value");
const loadBars = document.getElementById("load-bars");

function randomRange(min, max) {
  return Math.floor(Math.random() * (max - min + 1)) + min;
}

function paintBars() {
  if (!loadBars) return;
  loadBars.innerHTML = "";

  Array.from({ length: 12 }).forEach(() => {
    const bar = document.createElement("div");
    const value = randomRange(28, 96);
    bar.className = "bar";
    bar.style.height = `${value}%`;
    loadBars.appendChild(bar);
  });
}

function tickMetrics() {
  if (cpuValue) cpuValue.textContent = `${randomRange(12, 37)}%`;
  if (memValue) memValue.textContent = `${randomRange(38, 63)}%`;
  if (diskValue) diskValue.textContent = `${randomRange(54, 72)}%`;
  paintBars();
}

tickMetrics();
setInterval(tickMetrics, 2800);
