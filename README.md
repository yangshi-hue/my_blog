<<<<<<< HEAD
# 🚀 My Blog System

A simple blog system built with PHP and MySQL for learning purposes.

## 📋 Features

- Display list of users
- Display blog posts with author information
- Statistics dashboard
- Responsive design with modern UI
- Organized file structure

## 🛠️ Technologies Used

- **PHP 8.3.14** - Server-side scripting
- **MySQL** - Database management
- **PDO** - Database connection
- **CSS3** - Styling with gradients and animations
- **HTML5** - Semantic markup

## 📁 Project Structure

```
my-blog/
├── index.php              # Main page
├── config.php             # Database configuration
├── .gitignore            # Git ignore rules
├── README.md             # Project documentation
├── css/
│   └── style.css         # Stylesheet
└── includes/
    ├── header.php        # Header template
    └── footer.php        # Footer template
```

## ⚙️ Installation

### Prerequisites
- MAMP or XAMPP installed
- PHP 8.x
- MySQL

### Setup Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/YOUR-USERNAME/my-blog.git
   ```

2. **Move to MAMP htdocs folder**
   ```bash
   # Mac
   cp -r my-blog /Applications/MAMP/htdocs/
   
   # Windows
   copy my-blog C:\MAMP\htdocs\
   ```

3. **Create Database**
   - Open phpMyAdmin: `http://localhost:8888/phpMyAdmin/`
   - Create new database: `my_project_db`
   - Import SQL or create tables:

   ```sql
   CREATE TABLE users (
       id INT AUTO_INCREMENT PRIMARY KEY,
       name VARCHAR(100) NOT NULL,
       email VARCHAR(100) NOT NULL UNIQUE,
       password VARCHAR(255) NOT NULL,
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   );

   CREATE TABLE posts (
       id INT AUTO_INCREMENT PRIMARY KEY,
       user_id INT NOT NULL,
       title VARCHAR(200) NOT NULL,
       content TEXT,
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
       FOREIGN KEY (user_id) REFERENCES users(id)
   );
   ```

4. **Configure Database Connection**
   - Open `config.php`
   - Update database credentials if needed:
   ```php
   define('DB_NAME', 'my_project_db');
   define('DB_PORT', '8889'); // Change to 3306 for MAMP PRO
   ```

5. **Insert Sample Data**
   ```sql
   INSERT INTO users (name, email, password) VALUES
   ('John Doe', 'john@example.com', 'password123'),
   ('Jane Smith', 'jane@example.com', 'password456');

   INSERT INTO posts (user_id, title, content) VALUES
   (1, 'My First Post', 'This is my first blog post!'),
   (2, 'Hello World', 'Welcome to my blog!');
   ```

6. **Access the Application**
   - Open browser: `http://localhost:8888/my-blog/`

## 🎨 Features Showcase

- **Modern Gradient Design** - Beautiful purple gradient background
- **Hover Effects** - Interactive cards with smooth animations
- **Responsive Layout** - Works on desktop and mobile
- **Clean Code Structure** - Organized and maintainable

## 📝 Learning Objectives

This project demonstrates:
- ✅ PHP and MySQL integration
- ✅ PDO for secure database queries
- ✅ MVC-like file organization
- ✅ Separation of concerns (HTML, CSS, PHP)
- ✅ Security best practices (htmlspecialchars)

## 🔒 Security Notes

⚠️ **This is a learning project**. For production use:
- Hash passwords using `password_hash()`
- Use environment variables for sensitive data
- Implement user authentication
- Add input validation and sanitization
- Enable HTTPS

## 🤝 Contributing

This is a personal learning project, but feel free to fork and experiment!

## 📄 License

Free to use for learning purposes.

## 👤 Author

**Your Name**
- GitHub: [yangshi-hue](https://github.com/yangshi-hue)

---

⭐ If this helped you learn PHP & MySQL, consider giving it a star!
=======
# my_blog
>>>>>>> 1aba6dbe4217ea45b3610aee1f2938f8d27e5720
