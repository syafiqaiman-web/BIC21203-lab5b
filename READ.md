# BIT 21503 Web Development — Lab 5b: PHP CRUD Form

A server-side PHP and MySQL web application implementing full **CRUD (Create, Read, Update, Delete)** operations with **session-based user authentication**, developed for **BIT 21503 Web Development** at **Universiti Tun Hussein Onn Malaysia (UTHM)**.

- **Author:** Syafiq Aiman (`ai240048`)
- **Course:** BIT 21503 Web Development
- **Lab:** Lab #5b — Server-Side Scripting (PHP) - CRUD Form

---

## Project Structure

```text
lab5b/
├── authenticate.php
├── db.php
├── delete.php
├── login.php
├── logout.php
├── read.php
├── register.php
├── update.php
├── README.md
└── photo/
    ├── delete.png
    ├── failed registration.png
    ├── login.png
    ├── read.png
    ├── registration succesful.png
    ├── registration.png
    └── update.png
```

---

## Guide to Run the Lab (XAMPP)

### Prerequisites
- **XAMPP** (Apache & MySQL) installed on your PC
- A web browser (Chrome, Edge, or Firefox)

### Step 1: Place Project Folder in `htdocs`
1. Copy or clone the `lab5b` folder into your XAMPP `htdocs` directory:
   ```text
   C:\xampp\htdocs\lab5b
   ```
2. Ensure all PHP files (`db.php`, `register.php`, `login.php`, `authenticate.php`, `read.php`, `update.php`, `delete.php`, `logout.php`) are inside `lab5b`.

### Step 2: Start Apache and MySQL
1. Open the **XAMPP Control Panel**.
2. Click **Start** next to **Apache** and **MySQL** until both modules turn green.

### Step 3: Create the Database and Table
1. Open your browser and go to `http://localhost/phpmyadmin`.
2. Click the **SQL** tab at the top, paste the following SQL script, and click **Go**:

```sql
CREATE DATABASE IF NOT EXISTS Lab_5b;
USE Lab_5b;

CREATE TABLE users (
    matric VARCHAR(10) PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(10) NOT NULL
);
```

### Step 4: Register and Log In
1. Open `http://localhost/lab5b/register.php` in your browser.
2. Fill in **Matric**, **Name**, **Password**, and select a **Role** (`lecturer` or `student`), then click **Submit**.
3. Click **Login here** (or visit `http://localhost/lab5b/login.php`) and sign in with your registered **Matric** and **Password**.

### Step 5: Test CRUD Operations
1. After logging in, you will be redirected to `read.php` to view all registered users.
2. Click **Update** next to a user to edit their details in `update.php`.
3. Click **Delete** next to a user and confirm the prompt to remove the record via `delete.php`.
4. Click **Logout** to destroy the session and return to `login.php`.

---

## Final Result

### Final Users List Dashboard (`read.php`)
<img src="photo/read.png" alt="Final Users List Result" width="600">

---

## Step-by-Step Output Screenshots

### 1. Registration Page (`register.php`)
<img src="photo/registration.png" alt="Registration Page" width="500">

### 2. Registration Successful
<img src="photo/registration succesful.png" alt="Registration Successful" width="500">

### 3. Login Page (`login.php`)
<img src="photo/login.png" alt="Login Page" width="500">

### 4. Failed Login Attempt (`authenticate.php`)
<img src="photo/failed registration.png" alt="Failed Login Attempt" width="500">

### 5. Update User Page (`update.php`)
<img src="photo/update.png" alt="Update User Page" width="500">

### 6. Delete User Confirmation (`delete.php`)
<img src="photo/delete.png" alt="Delete User Confirmation" width="650">