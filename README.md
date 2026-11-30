# FinTrack — Personal Finance & Spending Analytics

FinTrack is a web-based personal finance management application built to help users track income, monitor expenses, manage monthly budgets, and analyze spending patterns.

## Features

- **Dashboard:** Displays total balance, income, expenses, and saving rate.
- **Transaction Management:** Add, view, edit, and delete income and expense records.
- **Budget Management:** Set monthly spending limits by category.
- **Budget Tracking:** Monitor spending progress and remaining budget.
- **Financial Analytics:** Analyze monthly cashflow and spending categories.
- **Data Visualization:** Display financial information using interactive charts.

## Tech Stack

| Technology | Purpose |
|---|---|
| PHP Native | Backend development |
| MySQL | Database management |
| HTML5 | Application structure |
| CSS3 | Interface styling |
| JavaScript | Client-side interaction |
| Chart.js | Financial data visualization |
| XAMPP | Local development environment |
| Git & GitHub | Version control |

## Project Structure

```text
FinTrack/
├── actions/
├── assets/
│   ├── css/
│   └── js/
├── config/
├── includes/
├── pages/
├── index.php
├── README.md
└── .gitignore
```

## Installation

1. Install XAMPP and start Apache and MySQL.
2. Clone or download this repository.
3. Place the project folder inside `xampp/htdocs/`.
4. Open phpMyAdmin.
5. Create a database named `fintrack_db`.
6. Import or execute the SQL database structure required by the application.
7. Configure the database connection in `config/database.php`.
8. Open the application:

   `http://localhost/FinTrack/`

## Database

The application uses MySQL with the following main tables:

- `transactions` — stores income and expense records.
- `budgets` — stores monthly spending limits by category.

## Screenshots

Add application screenshots here:

- Dashboard
- Transactions
- Budget Management
- Financial Analytics

## Learning Objectives

This project was developed to practice:

- PHP Native application development.
- Relational database design and SQL queries.
- CRUD operations.
- Data validation and application security.
- Financial calculations and analytics.
- Data visualization with Chart.js.
- Version control using Git and GitHub.

## Author

Developed as an Informatics portfolio project.

**Project:** FinTrack — Personal Finance & Spending Analytics