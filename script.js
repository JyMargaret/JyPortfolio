// Projects are loaded from the GitHub REST API.
const USERNAME = "JyMargaret";
const TEAM_REPOS = ["Xylleee1/Team-1"];   // repos you worked on that belong to someone else
const HIDDEN = ["Portfolio", USERNAME];   // your repos to leave out
const CACHE_KEY = "projects-v1";
const ONE_HOUR = 60 * 60 * 1000;

// Used only while a repo has no description on GitHub.
const FALLBACK = {
  "carwash": ["SmartWash Car Wash Management System", "Admin, employee and customer portals for bookings and service tracking, with a Chart.js analytics dashboard and email notifications."],
  "grading_management": ["Grading Management System", "Laravel app with admin, dean, faculty and student roles, a spreadsheet-style grade sheet, approval workflow and Excel export."],
  "life_expectancy": ["World Life Expectancy Prediction", "Data analysis and machine learning notebook, with a Django web app that serves predictions."],
  "Team-1": ["MediFinder Pharmacy System", "Team project: a frontend app for locating pharmacies, with Admin and Pharmacy roles built in vanilla JavaScript."]
};

async function getJSON(path) {
  const res = await fetch(`https://api.github.com/${path}`, { headers: { Accept: "application/vnd.github+json" } });
  if (!res.ok) throw new Error(`GitHub returned ${res.status}`);
  return res.json();
}

async function fetchRepos() {
  const own = await getJSON(`users/${USERNAME}/repos?sort=pushed&per_page=100`);
  const team = await Promise.allSettled(TEAM_REPOS.map(name => getJSON(`repos/${name}`)));
  return own
    .filter(r => !r.fork && !HIDDEN.includes(r.name))
    .concat(team.filter(t => t.status === "fulfilled").map(t => t.value));
}

function el(tag, text, className) {
  const node = document.createElement(tag);
  if (text) node.textContent = text;
  if (className) node.className = className;
  return node;
}

function link(text, url) {
  const a = el("a", text);
  a.href = url;
  a.target = "_blank";
  a.rel = "noopener";
  return a;
}

function render(repos) {
  const cards = repos.map(repo => {
    const [title, summary] = FALLBACK[repo.name] || [repo.name.replace(/[-_]/g, " "), ""];
    const card = el("article", "", "project");
    card.dataset.lang = repo.language === "Blade" ? "PHP" : repo.language || "Other";
    const cover = el("div", title.split(" ").slice(0, 2).map(w => w[0]).join(""), "cover");
    cover.setAttribute("aria-hidden", "true");
    card.append(cover);
    card.append(el("h3", title), el("p", repo.description || summary));

    const meta = el("div", "", "meta");
    const tech = [repo.language === "Blade" ? "PHP (Laravel)" : repo.language, ...(repo.topics || [])].filter(Boolean);
    if (tech.length) meta.append(el("span", tech.join(", ")));
    const updated = new Date(repo.pushed_at).toLocaleDateString("en-US", { month: "short", year: "numeric" });
    meta.append(el("span", `Updated ${updated}`), link("View code", repo.html_url));
    if (/^https?:\/\//.test(repo.homepage || "")) meta.append(link("Live demo", repo.homepage));

    card.append(meta);
    return card;
  });
  document.getElementById("project-list").replaceChildren(...cards);
  buildFilters(cards);
  document.getElementById("status").hidden = cards.length > 0;
  if (!cards.length) document.getElementById("status").textContent = "No public projects yet.";
}

async function loadProjects() {
  let cache = null;
  try { cache = JSON.parse(localStorage.getItem(CACHE_KEY)); } catch {}
  if (cache && Date.now() - cache.time < ONE_HOUR) return render(cache.repos);

  try {
    const repos = await fetchRepos();
    render(repos);
    try { localStorage.setItem(CACHE_KEY, JSON.stringify({ time: Date.now(), repos })); } catch {}
  } catch (error) {
    console.error(error);
    if (cache) return render(cache.repos);
    document.getElementById("status").replaceChildren(
      "Projects couldn’t load right now. ", link("See them on GitHub", `https://github.com/${USERNAME}`));
  }
}

function buildFilters(cards) {
  const buttons = ["All", ...new Set(cards.map(c => c.dataset.lang))].map(lang => {
    const button = el("button", lang);
    button.type = "button";
    button.setAttribute("aria-pressed", lang === "All");
    button.onclick = () => {
      cards.forEach(c => c.hidden = lang !== "All" && c.dataset.lang !== lang);
      buttons.forEach(b => b.setAttribute("aria-pressed", b === button));
    };
    return button;
  });
  document.getElementById("filters").replaceChildren(...buttons);
}

const themeButton = document.getElementById("theme");
function setTheme(theme) {
  document.documentElement.dataset.theme = theme;
  themeButton.textContent = theme === "light" ? "Dark mode" : "Light mode";
  try { localStorage.setItem("theme", theme); } catch {}
}
let saved = "dark";
try { saved = localStorage.getItem("theme") || "dark"; } catch {}
setTheme(saved);
themeButton.onclick = () => setTheme(document.documentElement.dataset.theme === "light" ? "dark" : "light");

loadProjects();
