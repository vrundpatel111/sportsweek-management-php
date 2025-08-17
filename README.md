# Sports Event Management System

A web-based application built with **PHP** and **MySQL** to manage sports events, participants, and games.  
It provides authentication, CRUD operations, and sports-specific pages for managing various games like chess, cricket, football, table tennis, and boxing.

---

## 🚀 Features
- User authentication (signup, login, logout)
- Manage participants (create, view, update, delete)
- Add and view games (chess, cricket, football, table tennis, boxing)
- Event participation tracking
- Simple UI with custom CSS
- Sports images and social media icons included

---

## 📂 Project Structure
index.php # Homepage
login.php # User login
signup.php # User signup
logout.php # Logout functionality
config.php # Database configuration

create.php # Add new record
read.php # View records
update.php # Update records
delete.php # Delete records
get.php, post.php # Data handling

home.php # Dashboard after login
gameadd.php # Add new game
viewpar.php # View participation
paricipation.php # Participation form
parti.php/.php2 # Extra participation handlers
participation.html # Participation page

boxing.php, chess.php, cricket.php, football.php, tabletennis.php # Game pages

login.css, styles.css, styles1.css, styles2.css, parti.css, par.css # Stylesheets

photos/ # Images (sports + social logos)

yaml
Copy
Edit

---

## 🛠️ Setup Instructions

1. Clone or extract the project into your web server directory (e.g., `htdocs/` for XAMPP).
2. Create a **MySQL database** (e.g., `sports_db`).
3. Import the provided SQL file (if any) or create tables manually as required.
4. Update database credentials in `config.php`.
5. Start Apache and MySQL in XAMPP (or equivalent).
6. Open [http://localhost/project-folder](http://localhost/project-folder) in your browser.

---

## 📸 Screenshots
*(You can add screenshots of login, signup, and participation pages here)*

---

## 🤝 Contributing
Pull requests are welcome! For major changes, please open an issue first to discuss what you’d like to change.

---

## 📄 License
This project is for **educational purposes**. You may modify and use it as needed.
