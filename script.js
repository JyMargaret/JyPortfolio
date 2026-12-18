function el(tag, text, className) {
  const node = document.createElement(tag);
  if (text) node.textContent = text;
  if (className) node.className = className;
  return node;
}

function buildFilters(cards) {
  const filtersContainer = document.getElementById("filters");
  if (!filtersContainer || !cards.length) return;

  const langs = ["All", ...new Set(cards.map(c => c.dataset.lang || "Other"))];
  const buttons = langs.map(lang => {
    const button = el("button", lang);
    button.type = "button";
    button.setAttribute("aria-pressed", lang === "All");
    button.onclick = () => {
      cards.forEach(c => {
        c.hidden = lang !== "All" && (c.dataset.lang || "Other") !== lang;
      });
      buttons.forEach(b => b.setAttribute("aria-pressed", b === button));
    };
    return button;
  });
  filtersContainer.replaceChildren(...buttons);
}

const themeButton = document.getElementById("theme");
function setTheme(theme) {
  document.documentElement.dataset.theme = theme;
  if (themeButton) {
    themeButton.textContent = theme === "light" ? "Dark mode" : "Light mode";
  }
  try { localStorage.setItem("theme", theme); } catch {}
}

let saved = "dark";
try { saved = localStorage.getItem("theme") || "dark"; } catch {}
setTheme(saved);
if (themeButton) {
  themeButton.onclick = () => setTheme(document.documentElement.dataset.theme === "light" ? "dark" : "light");
}

const projectCards = Array.from(document.querySelectorAll("#project-list .project"));
buildFilters(projectCards);
