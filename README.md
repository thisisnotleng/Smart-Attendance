# 📌 Attendance App  

A **web-based attendance management system** built using **HTML, CSS, JavaScript, PHP, and Python** with integration of APIs such as **Telegram Bot API**, **Google Sheets API**, and **HTTP Requests**.  
This project helps schools/organizations manage student attendance efficiently with real-time updates and notifications.  


## 🚀 Features


## �️ Tech Stack
  - Telegram Bot API  
  - Google Sheets API  
  - HTTP Requests  


## 📁 Folder Structure

```
attendanceapp/
├── addTeacher.php
├── adminDashboard.php
├── attendance.php
├── courseReg.php
├── docker-compose.yml
├── home.php
├── login.php
├── README.md
├── ...
├── ajaxhandler/
│   └── ...
├── css/
│   └── ...
├── database/
│   └── ...
├── flask/
│   ├── Dockerfile
│   ├── requirements.txt
│   └── app/
│       └── ...
├── images/
│   └── ...
├── js/
│   └── ...
├── nginx/
│   └── default.conf
├── php/
│   └── public/
│       └── ...
```

---

## ⚙️ Setup Instructions

1. **Clone the repository:**
  ```
  git clone https://github.com/thisisnotleng/Smart-Attendance.git
  cd attendanceapp
  ```

2. **Configure environment variables:**
  - Edit the `.env` file with your MySQL credentials, Telegram Bot token, and Google credentials path.
  - Example:
    ```
    MYSQL_ROOT_PASSWORD=your-root-password
    MYSQL_DATABASE=your-db-name
    MYSQL_USER=your-db-user
    MYSQL_PASSWORD=your-db-password
    MYSQL_HOST=mysql
    BOT_TOKEN=your-telegram-bot-token
    GOOGLE_CREDENTIALS_FILE=path/to/your/google-credentials.json
    ```

3. **Run with Docker (recommended):**
  - Make sure Docker is installed.
  - Start all services:
    ```
    docker-compose up --build
    ```

4. **Manual setup (advanced):**
  - Set up MySQL database using scripts in `database/`.
  - Start PHP server for frontend/backend.
  - Start Flask server for API integrations.

---

## 🔑 Environment Variables

See `.env` for all required variables:

```
MYSQL_ROOT_PASSWORD=...
MYSQL_DATABASE=...
MYSQL_USER=...
MYSQL_PASSWORD=...
MYSQL_HOST=...
BOT_TOKEN=...
GOOGLE_CREDENTIALS_FILE=...
```

---

## 📄 Key Files & Folders

- `addTeacher.php`, `attendance.php`, etc.: Main PHP pages for app features
- `ajaxhandler/`: Handles AJAX requests for dynamic updates
- `css/`: Stylesheets for UI
- `database/`: Database scripts and connection files
- `flask/app/`: Python scripts for Telegram, Google Sheets, and automation
- `docker-compose.yml`: Multi-container orchestration
- `.env`: Environment variables

---

## 📝 License
This project is for educational purposes. See LICENSE for details.
