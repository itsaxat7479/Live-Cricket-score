# Live-Cricket-score
A real-time Cricket Live Scoring Web Application built with PHP, MySQL, and AJAX. Features a secure Admin Panel for scoring and an auto-refreshing Public Scoreboard for viewers.
# 🏏 GulliCricket - Real-Time Scoring App

Ek simple aur fast web application jo cricket matches ki live scoring dikhane ke kaam aata hai. Isme scoring update karte hi viewers ko bina page refresh kiye score dikh jata hai.

---

### 🌐 [Live Demo Website Link click me]click here(http://gullicricket.gt.tc/)
*(Public scorecard dekhne ke liye is link par click karein)*

---

## 🚀 Features
* **Live Updates:** AJAX ka use karke har 3 second mein score auto-refresh hota hai.
* **Secure Admin Panel:** Login-protected control panel jahan se names, overs, aur scoring manage ki ja sakti hai.
* **Mobile Friendly:** Bootstrap 5 ka use kiya gaya hai jo har device par sahi dikhta hai.
* **Automated Logic:** Strike rotation, over completion aur wide/noball calculation handle karta hai.

## 📸 Admin Panel Screenshot
![Admin Panel Dashboard](Screenshot_23-3-2026_102431_gullicricket.gt.tc.jpeg)
*Developed by Akshat Raj*

## 🛠️ Tech Stack
* **Frontend:** HTML5, CSS3, JavaScript (AJAX), Bootstrap 5
* **Backend:** PHP
* **Database:** MySQL

## 📁 File Structure
* `index.php` - Viewer/Public Scorecard (Main page)
* `admin.php` - Secure Control Panel (Scoring update karne ke liye)
* `fetch_data.php` - Backend API jo database se live score nikaalti hai.
* `db_config.php` - Database connection settings.

## ⚙️ Installation
1.  Is repository ko clone karein.
2.  `db_config.php` mein apne MySQL credentials daalein.
3.  Database mein `matches` table create karein (SQL code repo mein hai).
4.  Apne server (XAMPP/InfinityFree) par upload karein.

---
Developed with ❤️ by **Akshat Raj**
