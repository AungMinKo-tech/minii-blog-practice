# Simple Mini-Blog (Pure PHP)

This is a lightweight, beginner-friendly blog system built using **Pure PHP** and **MySQL**. It follows the CRUD (Create, Read, Update, Delete) principles to manage blog posts effectively.

## 🚀 Features
- **Create**: Add new blog posts with a title and content.
- **Read**: View a list of all posts on the homepage and read detailed articles.
- **Update**: Edit existing posts seamlessly.
- **Delete**: Remove unwanted posts with a confirmation prompt.
- **Security**: Uses **PDO (PHP Data Objects)** and Prepared Statements to prevent SQL Injection.
- **Responsive UI**: Styled with **Bootstrap 5** for a mobile-friendly experience.

## 🛠️ Tech Stack
- **Backend:** PHP 8.4
- **Database:** MySQL
- **Frontend:** HTML5, Bootstrap 5

## 📁 Folder Structure
```text
mini-blog/
├── config/         # Database connections
├── includes/       # Reusable components (Header, Footer)
├── index.php       # Homepage (Listings)
├── create.php      # New post form
├── view.php        # Single post view
├── edit.php        # Post update logic
└── delete.php      # Post deletion logic