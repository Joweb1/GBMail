# GBMail

GBMail is an advanced email tool designed to streamline sending personalized emails using Gmail. It features a React frontend, a PHP backend, and a MongoDB database. This tool allows users to manage email templates, client lists, and send emails on their behalf using Google OAuth for secure authentication.

## 📖 Table of Contents

- [Architecture](#-architecture)
- [Core Features](#-core-features)
- [Getting Started](#-getting-started)
- [Project Blueprint](#-project-blueprint)
- [Contributing](#-contributing)

---

### 🏗️ Architecture

The application follows a modern client-server architecture:

-   **Frontend:** A Single-Page Application (SPA) built with **React**.
-   **Backend:** A **PHP** server providing a RESTful API.
-   **Database:** **MongoDB** for storing user data, templates, and client information.
-   **Authentication:** Secure communication using **JSON Web Tokens (JWT)** and **Google OAuth2** for sending emails.

```
[ User ] <--> [ React Frontend (Browser) ]
     |
     | (REST API Calls over HTTPS)
     v
[ PHP Backend (Web Server) ]
     |                  |
     | (MongoDB Driver) | (Google API Client + PHPMailer)
     v                  v
[ MongoDB Database ]   [ Google OAuth & Gmail API ]
```

---

### ✨ Core Features

-   **Secure Gmail Integration:** Connect your Google account using a secure OAuth2 flow to send emails on your behalf without storing your password.
-   **Template Management:** Create, edit, and manage reusable email templates.
-   **Client Management:** Maintain a list of clients with their contact information.
-   **Personalized Email Sending:** Send personalized emails to multiple clients at once using your templates.
-   **Dashboard and Logging:** Track sent emails and their status.

---

### 🚀 Getting Started

To get the project running locally, you will need to set up both the frontend and backend services.

**Prerequisites:**

-   Node.js & npm
-   PHP & Composer
-   MongoDB

**Backend:**

1.  Navigate to the `backend` directory:
    ```bash
    cd backend
    ```
2.  Install dependencies:
    ```bash
    composer install
    ```
3.  Start the PHP built-in web server:
    ```bash
    php -S localhost:8080
    ```

**Frontend:**

1.  Navigate to the `frontend` directory:
    ```bash
    cd frontend
    ```
2.  Install dependencies:
    ```bash
    npm install
    ```
3.  Start the development server:
    ```bash
    npm start
    ```

After running both servers, open `http://localhost:3000` in your browser to see the login page.

---

### 💎 Project Blueprint

This project is guided by a comprehensive blueprint document, `GBMAIL.md`, which serves as our "Project Gem." It contains in-depth details on the system architecture, data models, and component interactions.

➡️ **[Read the full Project Blueprint (GBMAIL.md)](GBMAIL.md)**

---

### 🤝 Contributing

We welcome contributions! Please read our contributing guide to learn about our development process, branch strategy, and coding standards.

➡️ **[Read the Contributing Guide (CONTRIBUTING.md)](CONTRIBUTING.md)**
