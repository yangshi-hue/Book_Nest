BookNest Project Documentation

1. Introduction

BookNest is a web-based platform designed to provide users with quick and clear book summaries along with links to purchase books online. The platform aims to help readers, students, and tech enthusiasts explore books efficiently through category browsing, summaries, and an admin-managed database.

⸻

2. Project Overview

BookNest enables users to:
	•	Browse books by genres such as Fiction, Programming, and Self-help.
	•	Read short, insightful summaries and view author details.
	•	Access external “Buy Now” links to purchase books.
	•	Search for books by title or author.
	•	Allow admins to manage content through a secure login.

⸻

3. Core Features

User Features
	•	Genre-based browsing.
	•	Search bar functionality.
	•	Detailed book pages including summary and author information.
	•	External purchase links.

Admin Features
	•	Admin login authentication.
	•	Add, edit, or delete books.
	•	Manage genres.

⸻

4. System Architecture

Frontend
	•	HTML for structure.
	•	CSS for styling.
	•	JavaScript for interactions.

Backend
	•	PHP 8.x handles dynamic rendering and database operations.

Database
	•	MySQL 8.x stores all book, genre, and admin data.

Workflow

User visits homepage → selects book → views summary and buy link → admin controls data through a secure dashboard.

⸻

5. Database Design

Tables

1. genres
	•	id (INT, Primary Key)
	•	name (VARCHAR)

2. books
	•	id (INT, Primary Key)
	•	title (VARCHAR)
	•	author (VARCHAR)
	•	genre_id (INT, Foreign Key)
	•	summary (TEXT)
	•	buy_link (VARCHAR)
	•	cover_image (VARCHAR)

3. admin
	•	id (INT, Primary Key)
	•	username (VARCHAR)
	•	password (VARCHAR, hashed)

⸻

6. Technology Stack
	•	Frontend: HTML, CSS, JavaScript
	•	Backend: PHP 8.x
	•	Database: MySQL 8.x
	•	Tools: MAMP/XAMPP, phpMyAdmin, VS Code, GitHub

⸻

7. Security Considerations
	•	Use of prepared statements to prevent SQL injection.
	•	Password hashing using password_hash().
	•	Admin session management.
	•	Validation for all user and admin inputs.
	•	Error handling to avoid sensitive data exposure.

⸻

8. Timeline & Milestones
	•	Week 1: Planning and database design
	•	Week 2: Frontend layout and UI/UX mockups
	•	Week 3: Backend integration and CRUD features
	•	Week 4: System integration and testing
	•	Week 5: Documentation and final demo video

⸻

9. Success Criteria
	•	Dynamic data loading from MySQL.
	•	Admin able to manage all book and genre data.
	•	User-friendly browsing and search experience.
	•	Fully working buy links.
	•	Local and online hosting functionality.

⸻

10. Final Deliverables
	1.	Complete source code (HTML, CSS, JS, PHP)
	2.	MySQL database export (.sql file)
	3.	System documentation
	4.	Demo video showcasing all features

⸻

11. Conclusion

BookNest was created to simplify the way people explore books. With efficient browsing, meaningful summaries, and admin control, the platform serves as a practical tool for readers and students. The project demonstrates teamwork and full-stack development skills across frontend, backend, and database components.