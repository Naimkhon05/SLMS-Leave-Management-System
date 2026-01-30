SLMS – Simple Leave Management System

Overview
The Simple Leave Management System (SLMS) is a web-based application developed to simplify the process of managing employee leave requests. The system allows employees to submit leave requests and enables managers to approve, reject, or delete them. The application integrates external APIs to display public holidays and real-time weather information, ensuring better planning and decision-making.

This project was developed as part of the Web Communication Technologies course to demonstrate skills in backend development, API integration, real-time data exchange, and secure web application design.

---

Project Goals
The main objective of this project is to build an interactive web application that:

- Supports user registration and authentication
- Provides real-time updates for leave requests
- Integrates external APIs
- Ensures secure handling of user data
- Demonstrates full CRUD operations
- Applies best practices in web communication technologies

User Roles
The system includes two types of users:

- **Employee**
  - Submit leave requests
  - View request status
  - Edit profile
- **Manager**
  - View all leave requests
  - Approve or reject requests
  - Delete requests

Technologies Used
Frontend:

- HTML
- CSS
- JavaScript
- AJAX (for real-time updates)

Backend:

- PHP
- MySQL

External APIs:

- Nager.Date Public Holidays API
- Open-Meteo Weather API

Security:

- Password hashing
- Prepared SQL statements
- Session management
- XSS protection

Features

- User registration and login
- Role-based access control
- Leave request submission
- Manager approval/rejection system
- Real-time updates without page reload
- Public holiday integration
- Weather data integration
- Secure database handling
- Responsive user interface

API Integration
The system integrates two external APIs:

1. Public Holidays API (Nager.Date)
   Used to retrieve official public holidays for Poland.
   Endpoints:

- Holidays for 2025
- Holidays for 2026

2.  Weather API (Open-Meteo)
    Used to display real-time weather conditions.
    Endpoint:

- Current weather data based on location

---

Security Measures

- Passwords are stored using hashing
- Prepared statements prevent SQL injection
- Session management protects user access
- XSS protection implemented using output escaping
- Sensitive credentials stored in environment variables

---

Database Structure
Tables:

- Users
- Leave Requests
- Holidays

Supports full CRUD operations.

Installation Guide

1. Clone this repository
2. Move the project folder to XAMPP `htdocs`
3. Import the database SQL file
4. Configure the `.env` file
5. Start Apache & MySQL
6. Open the browser:
   http://localhost/SLMS/slms_login.php

---

Testing
The system has been tested for:

- User authentication
- Role-based access control
- CRUD operations
- API data retrieval
- Real-time updates

---

Future Improvements

- Email notifications
- Push notifications
- Mobile optimization
- Additional API integrations
- UI enhancements

---

Conclusion
The SLMS project demonstrates the practical application of web development concepts including API integration, database management, real-time communication, and security practices. The system successfully fulfills all academic requirements while providing a functional and user-friendly platform.

---

Author
Naimkhon Ishonboboev  
Web Communication Technologies Course  
2026
