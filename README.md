# Library Management System

A responsive, full-stack Library Management System built with core PHP, MySQL, and Bootstrap 5.

## Features
- **Admin Dashboard**: Overview of total books, students, and issue/return statistics.
- **Book Management**: Add, edit, delete, and search books. Automatically tracks available quantity.
- **Student Management**: Register, edit, and delete students.
- **Issue System**: Issue books to students with expected return dates. Automatically decreases available quantity.
- **Return System**: Mark books as returned. Automatically increases available quantity.
- **Reports**: View all records, currently issued books, returned books, and overdue books.

## Technologies Used
- Backend: PHP (Core)
- Database: MySQL
- Frontend: HTML5, CSS3, Bootstrap 5 (Responsive)

## Setup Instructions for XAMPP / WAMP

1. **Install XAMPP/WAMP**: If you haven't already, download and install XAMPP or WAMP server.
2. **Move Files**: Copy the entire `LMS` project folder to your server's root directory:
   - For XAMPP: `C:\xampp\htdocs\LMS`
   - For WAMP: `C:\wamp64\www\LMS`
3. **Start Services**: Open XAMPP Control Panel and start **Apache** and **MySQL**.
4. **Database Setup**:
   - Open your browser and go to `http://localhost/phpmyadmin`
   - Create a new database named `lms`
   - Import the provided SQL file:
     1. Click on the `lms` database.
     2. Click the **Import** tab at the top.
     3. Choose the `database/lms.sql` file from the project folder.
     4. Click **Import** (or Go) at the bottom.
5. **Run the Application**:
   - Open your browser and go to `http://localhost/LMS`
   - It will automatically redirect you to the Admin Login page.
   
## Default Admin Credentials
- **Email**: admin@lms.com
- **Password**: admin123

## Notes
- To test the "Overdue" functionality, you can manually modify an `issue_date` and `return_date` in the database to a past date.
