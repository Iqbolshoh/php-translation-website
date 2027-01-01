# 🌐 PHP Translation Website

![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4?style=flat-square&logo=php&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6-F7DF1E?style=flat-square&logo=javascript&logoColor=black)
![Toastr](https://img.shields.io/badge/notifications-Toastr-green?style=flat-square)
![Languages](https://img.shields.io/badge/languages-4-blue?style=flat-square)
![License](https://img.shields.io/badge/license-MIT-green?style=flat-square)

> 🔤 A small phrase translator for **English, Russian, Uzbek and Tajik**. Pick two languages and see a built-in dictionary of 61 everyday words and phrases side by side. One PHP endpoint, one HTML page, no database and no paid translation API.

`index.html` asks `translations.php` for the two selected languages with a JSON `POST` request. The PHP file holds the whole dictionary in an array, checks the language codes and returns the matching pairs, which the page draws in two coloured columns.

![Translator](./screenshots/home.webp)

## 📑 Table of Contents

- [✨ Features](#-features)
- [📸 Screenshots](#-screenshots)
- [🧭 How to Use](#-how-to-use)
- [🚀 Getting Started](#-getting-started)
- [🔌 API](#-api)
- [🗂 Structure](#-structure)
- [🛠 Tech Stack](#-tech-stack)
- [🤝 Contributing](#-contributing)
- [📄 License](#-license)
- [📬 Connect with Me](#-connect-with-me)

## ✨ Features

- 🔤 **Four languages** — English, Русский, Özbekça and Тоҷикӣ, any pair in either direction.
- 📚 **Built-in dictionary** of 61 words and phrases: greetings, people, places, nature and more.
- 🔁 **Automatic swap** — choose the language that is already on the other side and the two columns trade places.
- 🔔 **Toastr notifications** for loaded translations, swaps and errors (at the bottom on phones).
- ⚡ **JSON API** — a single `translations.php` endpoint that accepts only `POST`, validates the language codes and answers errors with a 4xx status.
- 🎨 **Two-column layout** with blue and orange cards; each pair of rows keeps the same height, so a long phrase never pushes the columns out of line.
- 📱 **Responsive** — both columns stay side by side on a 390 px phone.
- 🛡️ **Safe output** — phrases are inserted as plain text, never as HTML.
- 🪶 **No database, no build step** — copy the folder and run `php -S`.

## 📸 Screenshots

| English → Uzbek | Russian → Tajik |
| :---: | :---: |
| ![English and Uzbek](./screenshots/home.webp) | ![Russian and Tajik](./screenshots/russian-tajik.webp) |
| **Languages swapped** | **API unreachable** |
| ![Swap](./screenshots/swap.webp) | ![Error toast](./screenshots/error.webp) |

### 📱 Mobile

| English → Uzbek | Tajik → Russian |
| :---: | :---: |
| <img src="./screenshots/mobile.webp" alt="Mobile" width="240"> | <img src="./screenshots/mobile-tajik-russian.webp" alt="Mobile Tajik and Russian" width="240"> |

## 🧭 How to Use

1. 🌐 Open the page — English and Uzbek are selected by default.
2. 🔽 Change **First language** or **Second language**; both columns reload at once.
3. 🔁 Pick the language that is already selected on the other side to swap them.

## 🚀 Getting Started

### Requirements

- PHP **7.4+** (only the default `json` extension)
- An internet connection for the jQuery, Toastr and Google Fonts CDNs

### 1️⃣ Clone the repository

```bash
git clone https://github.com/Iqbolshoh/php-translation-website.git
cd php-translation-website
```

### 2️⃣ Run it

```bash
php -S localhost:8000
```

Open <http://localhost:8000>. On Apache or Nginx, copy the folder into your web root.

## 🔌 API

`translations.php` takes a JSON body and always answers with JSON.

```http
POST /translations.php
Content-Type: application/json

{"lang1": "en", "lang2": "uz"}
```

```json
{
  "success": true,
  "message": "Translations retrieved successfully",
  "data": [{"en": "Hello", "uz": "Salom"}, {"en": "Goodbye", "uz": "Xayr"}]
}
```

Language codes: `en`, `ru`, `uz`, `tj`.

| Case | Status | Message |
| --- | --- | --- |
| Success | `200` | `Translations retrieved successfully` |
| Missing parameter or body is not a JSON object | `400` | `Invalid request. Please provide all parameters.` |
| Unknown or non-string language code | `400` | `Invalid language codes provided.` |
| Any method other than `POST` | `405` | `Only POST requests are allowed.` |

## 🗂 Structure

```
php-translation-website/
├── index.html          # Page: language pickers, two columns, Toastr setup, fetch logic
├── translations.php    # Dictionary array + JSON endpoint
├── src/
│   └── css/
│       └── styles.css  # Layout, cards and colours
└── screenshots/        # Images used in this README
```

## 🛠 Tech Stack

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![jQuery](https://img.shields.io/badge/jQuery-0769AD?style=for-the-badge&logo=jquery&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)

- **Backend:** one plain PHP file that returns JSON
- **Frontend:** HTML, CSS, vanilla JavaScript with `fetch`, Toastr (with jQuery, which Toastr needs) from a CDN

## 🤝 Contributing

Contributions are welcome! A few ideas:

- 🔍 a search box to filter the phrases;
- 🔊 a button that reads a phrase aloud;
- 🗂️ categories (greetings, family, city, nature);
- ➕ more languages or a JSON file for the dictionary.

1. Fork the repository.
2. Create a branch: `git checkout -b feature/my-idea`.
3. Commit your changes: `git commit -m "Add my idea"`.
4. Push the branch and open a pull request.

## 📄 License

This project is open source under the [MIT License](./LICENSE).

## 📬 Connect with Me

💬 I love meeting new people and talking about tech, business and creative ideas. You can reach me on any of these platforms:

<div align="center">

[![Website](https://img.shields.io/badge/Website-4285F4?style=for-the-badge&logo=googlechrome&logoColor=white)](https://iqbolshoh.uz)
[![Gmail](https://img.shields.io/badge/Gmail-EA4335?style=for-the-badge&logo=gmail&logoColor=white)](mailto:iilhomjonov777@gmail.com)
[![GitHub](https://img.shields.io/badge/GitHub-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/iqbolshoh)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0A66C2?style=for-the-badge&logo=linkedin&logoColor=white)](https://linkedin.com/in/iqbolshoh)
[![Telegram](https://img.shields.io/badge/Telegram-26A5E4?style=for-the-badge&logo=telegram&logoColor=white)](https://t.me/+998997799333)
[![WhatsApp](https://img.shields.io/badge/WhatsApp-25D366?style=for-the-badge&logo=whatsapp&logoColor=white)](https://wa.me/998997799333)
[![Instagram](https://img.shields.io/badge/Instagram-E4405F?style=for-the-badge&logo=instagram&logoColor=white)](https://instagram.com/iqbolshoh.dev)
[![X](https://img.shields.io/badge/X-000000?style=for-the-badge&logo=x&logoColor=white)](https://x.com/iqbolshoh_dev)
[![YouTube](https://img.shields.io/badge/YouTube-FF0000?style=for-the-badge&logo=youtube&logoColor=white)](https://www.youtube.com/@iqbolshoh_dev)

</div>
