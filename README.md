# Live-Cricket-score
A real-time Cricket Live Scoring Web Application built with PHP, MySQL, and AJAX. Features a secure Admin Panel for scoring and an auto-refreshing Public Scoreboard for viewers.
# 🏏 GulliCricket - Real-Time Scoring App

Ek simple aur fast web application jo cricket matches ki live scoring dikhane ke kaam aata hai. Isme scoring update karte hi viewers ko bina page refresh kiye score dikh jata hai.

## 🚀 Features
* **Live Updates:** AJAX ka use karke har 3 second mein score auto-refresh hota hai.
* **Secure Admin Panel:** HTTP Basic Authentication ke saath taaki sirf authorized user hi score badal sake.
* **Mobile Friendly:** Bootstrap 5 ka use kiya gaya hai jo har device par sahi dikhta hai.
* **Automated Logic:** Strike rotation, over completion aur wide/noball calculation handle karta hai.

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
