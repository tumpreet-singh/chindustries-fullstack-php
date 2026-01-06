# 🏭 CH Industries – Industrial Parts E-Commerce & Admin Dashboard

CH Industries is a full-stack PHP & MySQL based e-commerce and admin management system developed for a real manufacturing business. The project is designed for a factory that manufactures and sells **hydraulic fittings, cycle parts, auto parts, machine tool parts, and sewing machine parts**.

The system provides a complete solution including user authentication with OTP verification, product and category management, order handling, and a secure admin dashboard. It is built using modular PHP, Bootstrap 5 for responsive UI, and MySQL for relational data storage. This project demonstrates real-world business logic, security practices, and scalable system design.

Key goals:
- Digitize a traditional manufacturing business.
- Provide secure login with email-based OTP verification.
- Enable admins to manage products, users, and reports efficiently.
- Build a production-style PHP application suitable for deployment and real use.

---

## ✨ Features

### User Side
- User registration and login
- Email-based OTP verification during authentication
- Browse industrial products by category
- View product details
- Add products to cart
- Checkout and place orders
- Responsive UI for desktop and mobile devices

### Admin Dashboard
- Secure admin login
- User management (view, delete users)
- Product management (add, update, delete)
- Product category management
- Order and report viewing
- Dashboard overview with key metrics

---

## 🛠 Tech Stack

- **Frontend:**  
  HTML5, CSS3, Bootstrap 5

- **Backend:**  
  PHP (Core PHP with modular includes)

- **Database:**  
  MySQL (`chproject` database)

- **Mailing Service:**  
  PHPMailer (Gmail SMTP for OTP delivery)

- **Server:**  
  Apache (XAMPP)

## screenshots

├── login
<img src="./screenshots/login.png" />

└── signup
<img src="./screenshots/signup.png" />

├── home
<img src="./screenshots/home.png" />

├── shop
<img src="./screenshots/shop.png" />

## ADMIN panel


└── admin
<img src="./screenshots/admin.png" />


└── products
<img src="./screenshots/products.png" />

## ⚙️ Local Development Setup

### Prerequisites
- XAMPP (Apache + MySQL)
- PHP 8+
- Web browser

---

### Steps to Run Locally

1. Install **XAMPP**
2. Start **Apache** and **MySQL**
3. Clone the repository:
   ```bash
   git clone https://github.com/YOUR_USERNAME/ch-industries.git
4. Move the project folder to:
C:/xampp/htdocs/ch-industries
5. Open phpMyAdmin
   Create a database:
   chproject
6. Import the chproject.sql file

7. Configure database connection in connection.php:
   $conn = new mysqli("localhost", "root", "", "chproject");


9. Open browser:

http://localhost/ch-industries



Support the Project

This project was built for a real manufacturing business.
If you found it useful or learned something from it:

☕ Buy me a coffee to support future development.

📜 License

This project is open-source and intended for educational, academic, and portfolio use.

👤 Author

CH Industries – Industrial E-Commerce & Admin System
Final-year academic project developed using PHP & MySQL.