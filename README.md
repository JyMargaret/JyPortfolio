
## Quick Setup (XAMPP)

### Step 1: Start XAMPP Services
1. Open the **XAMPP Control Panel**.
2. Start **Apache** and **MySQL**.

### Step 2: Import Database in phpMyAdmin
1. Open `http://localhost/phpmyadmin`.
2. Click the **Import** tab.
3. Choose `C:\xampp\htdocs\JyPortfolio\database.sql` and click **Import** (or **Go**).
4. The database `jyportfolio_db` and all tables will be created and pre-populated with your portfolio content.

### Step 3: Open Your Portfolio & Admin Manager
- **Portfolio:** `http://localhost/JyPortfolio/`
- **Admin Manager:** `http://localhost/JyPortfolio/admin/` (Default login: username `admin`, password `admin123`)
- **JSON REST API:** `http://localhost/JyPortfolio/api.php?resource=all`

---

## Admin CMS Features

| Feature | Admin Page | Description |
| :--- | :--- | :--- |
| **Site & Profile** | `admin/settings.php` | Edit hero name, role, bio, portrait image, resume file, section headings, contact email, and footer. |
| **Arrange Sections** | `admin/sections.php` | Reorder homepage sections, edit top navigation labels, and toggle visibility. |
| **Skills** | `admin/skills.php` | Add, edit, delete, and reorder skill categories and tag lists. |
| **Education** | `admin/education.php` | Add, edit, delete, and reorder education, coursework, and training timeline entries. |
| **Experience** | `admin/experience.php` | Add, edit, delete, and reorder internships, leadership, and volunteer entries. |
| **Projects** | `admin/projects.php` | Add, edit, delete, and reorder projects, language filter tags, links, and optional cover images. |
| **Hero Links** | `admin/social.php` | Manage hero social action buttons (GitHub, LinkedIn, etc.). |
| **Messages Inbox** | `admin/messages.php` | View, mark read/unread, reply to, and delete visitor messages submitted via the Contact form. |

---

## REST API Endpoints

Base endpoint: `http://localhost/JyPortfolio/api.php` (also importable via `Portfolio_API.postman_collection.json`).

- `GET api.php?resource=all` — Full portfolio bundle
- `GET/POST/PUT/PATCH/DELETE api.php?resource=skills`
- `GET/POST/PUT/PATCH/DELETE api.php?resource=education`
- `GET/POST/PUT/PATCH/DELETE api.php?resource=experience`
- `GET/POST/PUT/PATCH/DELETE api.php?resource=projects`
- `GET/POST/PUT/PATCH/DELETE api.php?resource=social`
- `GET/PUT/PATCH api.php?resource=sections`
- `GET/POST/PUT/PATCH api.php?resource=settings`
- `GET/POST/PUT/PATCH/DELETE api.php?resource=messages`
