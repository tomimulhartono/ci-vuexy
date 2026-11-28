<div align="center">

<img src="docs/screenshots/banner.png" alt="ci-vuexy" width="100%">

### A CodeIgniter 4 starter with the Vuexy admin theme

Login, a session-protected home page and logout, already wired to the Vuexy layout (header, sidebar, footer)<br>
and secured with CSRF, throttling and safe password hashing. Clone it and start building pages.

![CodeIgniter](https://img.shields.io/badge/CodeIgniter_4.7-EF4223?style=flat-square&logo=codeigniter&logoColor=white)
![PHP](https://img.shields.io/badge/PHP_8.2+-777BB4?style=flat-square&logo=php&logoColor=white)
![Vuexy](https://img.shields.io/badge/theme-Vuexy-7367F0?style=flat-square)
![Bootstrap](https://img.shields.io/badge/Bootstrap_5-7952B3?style=flat-square&logo=bootstrap&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL%20%2F%20MariaDB-4479A1?style=flat-square&logo=mysql&logoColor=white)

</div>

---

## 📸 Screenshots

<img src="docs/screenshots/login.png" alt="Login page" width="100%">

<img src="docs/screenshots/home.png" alt="Home page with the expanded menu, and in dark layout" width="100%">

<sub>Screenshots use demo data.</sub>

## ✨ What you get

| | |
| --- | --- |
| 🔐 **Authentication** | Login against `t_user` with `password_hash()`. Legacy MD5 hashes still log in once and are upgraded automatically. |
| 🚪 **Protected routes** | An `auth` filter guards every page after login; logout is a CSRF-protected `POST`. |
| 🎨 **Vuexy layout** | `site_header`, `site_sider` and `site_footer` views, plus DataTables, ApexCharts, Toastr and Flatpickr assets ready to use. |
| 🛡️ **Security defaults** | CSRF on every form, secure headers, invalid-character filter, login throttling and session ID regeneration. |
| 🧪 **Tests** | PHPUnit set up (`phpunit.dist.xml`, `tests/`). |

## 🧭 Request flow

```mermaid
flowchart LR
    A(["GET /"]) --> L["Auth::login<br/>login.php"]
    L -- "POST / (CSRF, throttled)" --> V{"valid user?"}
    V -- no --> L
    V -- yes --> S["regenerate session"] --> H
    H(["GET /home"]) --> F{"auth filter"}
    F -- no session --> A
    F -- ok --> P["Home::index<br/>header + sidebar + home + footer<br/>Cache-Control: no-store"]
    P -- "POST /logout" --> A
```

## 🚀 Getting started

Requirements: PHP 8.2+ with `intl` and `mbstring`, Composer 2, MySQL or MariaDB.

```sh
composer install
cp env .env
# set app.baseURL, database.default.*, and encryption.key (php spark key:generate)
php spark serve
```

The web server document root must be `public/`.

### Database

The login reads from `t_user`:

```sql
CREATE TABLE t_user (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  username    VARCHAR(100) NOT NULL UNIQUE,
  password    VARCHAR(255) NOT NULL,
  nama        VARCHAR(255) NOT NULL,
  email       VARCHAR(255) NOT NULL,
  user_status TINYINT NOT NULL DEFAULT 1
);
```

Create a user with a password hash from PHP:

```sh
php -r "echo password_hash('your-password', PASSWORD_DEFAULT), PHP_EOL;"
```

## 📡 Routes

| Method | URI | Description |
| --- | --- | --- |
| `GET` `POST` | `/` | Login form and sign-in |
| `GET` | `/home` | Home page (requires login) |
| `POST` | `/logout` | Sign out |

## 🔒 Security

- CSRF protection (session-based, randomized token) on every form, including logout.
- Secure headers and invalid-character filters enabled globally.
- Login throttled to 5 attempts per minute per username + IP; session ID regenerated on login.
- Authenticated pages are served with `Cache-Control: no-store`.
- Accounts with `user_status = 0` cannot sign in, even with the right password.
- Legacy MD5 password hashes are accepted once and upgraded to `password_hash()` on the spot.
- `tests/database/UserModelTest.php` covers these rules on SQLite. CI runs PHPUnit and `composer audit`.

## 📁 Structure

```
app/          Controllers (Auth, Home), Filters (AuthFilter), Models (UserModel), Views, Config
public/       Front controller and theme assets (public/themes)
writable/     Cache, logs, sessions, uploads
tests/        PHPUnit tests
```

## 📄 License

The [LICENSE](LICENSE) file is the MIT license that ships with the CodeIgniter 4 framework. The Vuexy theme is a commercial template by PIXINVENT and is subject to its own license.
