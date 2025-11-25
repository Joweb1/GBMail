# GBMail - Project Gem

This document contains the system blueprint and development workflow for the GBMail project.

---

## System Blueprint

### 1. Overall Architecture Diagram

This is a text-based representation of the application's architecture.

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

### 2. Component Connections

*   **Frontend ↔ Backend:**
    *   The React frontend is a Single-Page Application (SPA) that runs in the user's browser.
    *   It communicates with the PHP backend via a **RESTful API**.
    *   All data is exchanged in **JSON** format.
    *   API calls from React will be authenticated using **JSON Web Tokens (JWT)**. The token will be sent in the `Authorization` header of each request.

*   **Backend ↔ MongoDB:**
    *   The PHP backend connects to the MongoDB database using the official **MongoDB PHP Driver** (installed via Composer).
    *   A central database configuration file (`config/database.php`) will manage the connection string and credentials.
    *   Service classes (e.g., `UserService`, `TemplateService`) will handle all CRUD (Create, Read, Update, Delete) operations, abstracting the database logic from the API endpoints.

### 3. Gmail OAuth Flow Explanation

This flow allows the app to send emails on behalf of the user without storing their password.

1.  **Initiation:** The user clicks "Connect with Gmail" in the React app.
2.  **Redirect to Google:** The frontend calls a backend endpoint (e.g., `/api/auth/google/redirect`). The PHP backend generates a unique Google OAuth consent URL with the required scopes (`https://mail.google.com/`, `email`, `profile`) and redirects the user to that URL.
3.  **User Consent:** The user logs into their Google account and grants the requested permissions to the GBMail application.
4.  **Callback with Code:** Google redirects the user back to a specified callback URL on the backend (e.g., `/api/auth/google/callback`), providing a temporary `authorization_code`.
5.  **Token Exchange:** The PHP backend receives the `authorization_code`. It then makes a secure, server-to-server request to Google's token endpoint, exchanging the code for an **`access_token`** and, crucially, a **`refresh_token`**.
6.  **Secure Storage:** The backend **encrypts** the `refresh_token` and stores it in the `users` collection in MongoDB, associated with the logged-in user. The `access_token` is short-lived and can be discarded or cached temporarily.
7.  **Confirmation:** The backend confirms the successful connection and redirects the user back to the React app's dashboard.

### 4. Email Sending Pipeline

1.  **User Action:** In the React app, the user selects an email template, chooses one or more clients, and clicks "Send".
2.  **API Request:** The frontend sends a `POST` request to the backend (e.g., `/api/emails/send`) with the `template_id` and a list of `client_ids`.
3.  **Data Retrieval:** The backend retrieves the user's encrypted `refresh_token` from the `users` collection. It also fetches the specified template from the `templates` collection and the client details from the `clients` collection.
4.  **Get Fresh Access Token:** The backend uses the stored `refresh_token` to request a new, valid `access_token` from the Google OAuth API.
5.  **Compose and Send:** For each client, the backend:
    *   Initializes **PHPMailer**.
    *   Configures it to use Google's SMTP server (`smtp.gmail.com`).
    *   Sets the authentication method to `XOAUTH2`.
    *   Provides the user's email address and the new `access_token` as the OAuth credentials.
    *   Personalizes the email body (e.g., replacing `{{client_name}}` with the client's actual name).
    *   Sends the email.
6.  **Logging:** The backend logs the result of each email sent (success or failure) into the `email_logs` collection for tracking on the dashboard.
7.  **Response:** The backend returns a summary of the operation (e.g., "5 of 5 emails sent successfully") to the React frontend.

### 5. Main Modules (Directory Structure)

**Frontend (`client/` or `frontend/`)**

```
/src
├── /components   # Reusable UI (Button, Input, Modal)
├── /pages        # Main views (Dashboard, Login, Templates, Clients)
├── /services     # API communication (api.js, authService.js)
├── /context      # State management (AuthContext.js)
├── /hooks        # Custom React hooks
└── App.js
```

**Backend (`server/` or `backend/`)**

```
/api              # Public API endpoints (e.g., /api/users/login.php)
/config           # DB, Google Client ID/Secret, JWT Secret
/controllers      # Business logic (UserService.php, EmailService.php)
/models           # Data models/classes (User.php, Template.php)
/vendor           # Composer dependencies (PHPMailer, MongoDB Driver)
/utils            # Helper functions (e.g., encryption)
```

### 6. Required MongoDB Collections

1.  **`users`**
    *   `_id`: ObjectId
    *   `email`: String (for app login)
    *   `password`: String (hashed)
    *   `google_email`: String (user's Gmail address)
    *   `google_refresh_token`: String (encrypted)
    *   `createdAt`: Timestamp

2.  **`templates`**
    *   `_id`: ObjectId
    *   `user_id`: ObjectId (reference to `users` collection)
    *   `name`: String
    *   `subject`: String
    *   `body`: String (HTML content)
    *   `createdAt`: Timestamp

3.  **`clients`**
    *   `_id`: ObjectId
    *   `user_id`: ObjectId (reference to `users` collection)
    *   `name`: String
    *   `email`: String
    *   `createdAt`: Timestamp

4.  **`email_logs`**
    *   `_id`: ObjectId
    *   `user_id`: ObjectId (reference to `users` collection)
    *   `client_id`: ObjectId (reference to `clients` collection)
    *   `template_id`: ObjectId (reference to `templates` collection)
    *   `status`: String ("success" or "failed")
    *   `error_message`: String (if status is "failed")
    *   `sent_at`: Timestamp

---

## 📘 FULL GIT WORKFLOW GUIDE

For Teams Building the AI-Powered Gmail Advanced Email Tool

---

### 🧭 1. Overview

This guide defines the entire Git workflow for all contributors. It explains:

*   Branching structure
*   How features should be built
*   How to sync changes
*   How to avoid merge conflicts
*   Commit rules
*   Pull request workflow
*   CI/CD integration
*   Release flow

This workflow scales from solo development to small teams to open-source contributors.

---

### 🌲 2. Branch Structure

We use a simple and powerful branching model:

**Main branches**

*   `main` → always stable, production-ready code
*   `develop` → integration branch for all new features

**Feature branches**

Created from `develop`:

*   `feature/<feature-name>`

Examples:

*   `feature/auth-system`
*   `feature/template-engine`
*   `feature/email-scheduler`
*   `feature/client-crud`
*   `feature/ai-template-generator`

**Fix branches**

*   `bugfix/<issue-name>`
*   `hotfix/<critical-fix>`

---

### 🧪 3. Branch Rules

**`main` (protected)**

No direct pushes

Requires:

*   ✔ 2 code reviews
*   ✔ Passing CI
*   ✔ Up-to-date with `develop`

Code must be production-ready

**`develop`**

No direct pushes unless admin

All features merge here

Requires:

*   ✔ 1 review
*   ✔ CI pass

**`feature/*`**

*   Developers can push freely
*   Must sync with `develop` frequently
*   Small, focused, short-lived branches recommended

---

### 🛠 4. Starting Work (Feature Development)

**A. Update your local `develop`**

```bash
git checkout develop
git pull origin develop
```

**B. Create your feature branch**

```bash
git checkout -b feature/<your-feature>
```

**C. Start coding**

Commit often and in small chunks.

**D. Follow commit standards**

Use Conventional Commits:

*   `feat: add OAuth login handler`
*   `fix: correct phpmailer SMTP timeout`
*   `docs: update template engine guide`
*   `chore: refactor email validation`

---

### 🔄 5. Keeping Your Feature Branch Updated

To avoid merge conflicts, sync with `develop` frequently:

```bash
git checkout feature/<your-feature>
git pull origin develop
```

Example: If Template developer needs new Auth updates:

```bash
git pull origin feature/auth-system
```

Sync early, sync often.

---

### 🧩 6. Handling Dependencies Between Features

When one feature depends on another (e.g., template editor needs auth):

*   **Option 1 — Merge dependency branch directly:**
    ```bash
    git pull origin feature/auth-system
    ```
*   **Option 2 — Merge from updated `develop`:**
    ```bash
    git pull origin develop
    ```
*   **Option 3 — Use a shared base branch (advanced teams):**
    *   `feature/auth-base`

---

### 📥 7. Submitting a Pull Request (PR)

Always merge feature branches into `develop`:

1.  **Push your branch:**
    ```bash
    git push origin feature/<your-feature>
    ```
2.  **Open a PR on GitHub:**
    *   **Base:** `develop`
    *   **Compare:** `feature/<your-feature>`

**PR Must Contain:**

*   Summary of the feature
*   What was changed
*   Screenshots (UI features)
*   Testing steps
*   Linked Issue
*   Clear title:
    *   `feat: implement template editor v1`

**Small PRs are required:**

*   ✔ Easier review
*   ✔ Fewer conflicts
*   ✔ Faster merge

---

### 🔍 8. Code Review Guidelines

Reviewers must:

*   Verify logic
*   Check code readability
*   Ensure no sensitive info is committed
*   Suggest improvements
*   Approve or request changes
*   Confirm test instructions work

Developers must respond respectfully and make necessary updates.

---

### 🧱 9. Merging PRs

**For `develop`:**

*   1 review required
*   CI must pass
*   Resolve all conflicts before merge
*   Use “Squash and Merge” to keep a clean history

**For `main`:**

*   2 reviewers
*   Only after full testing
*   Use “Rebase and Merge” for linear history

---

### 🚀 10. Release Workflow

When prepare a stable version:

1.  Merge `develop` → `main`
2.  Tag a release:
    *   `v1.0.0`
    *   `v1.1.0`
    *   `v2.0.0`
3.  Deploy automatically (if CI/CD configured)

Versioning follows SemVer:

*   `MAJOR.MINOR.PATCH`

---

### 🐛 11. Bugfix & Hotfix Flow

**Bugfix (non-critical)**

*   `bugfix/<issue-name>`
*   Branch from: `develop`
*   Merge back into: `develop`

**Hotfix (critical / production crash)**

*   `hotfix/<issue-name>`
*   Branch from: `main`
*   Merge into: `main` AND `develop`

---

### 🔐 12. Environment Variables & Secrets

Never commit:

*   OAuth client secrets
*   SMTP refresh tokens
*   MongoDB URI
*   API keys

All must go into:

*   `.env.local` (ignored)
*   GitHub Secrets
*   Server environment variables

---

### 🤖 13. GitHub Actions (CI/CD)

CI runs on:

*   Push to `feature/*`
*   Pull request to `develop`
*   Pull request to `main`

CI checks:

*   React build
*   PHP syntax check
*   Unit tests
*   Security scanning
*   Linting

No PR merges if CI fails.

---

### 🪜 14. Example Developer Workflow (Daily Routine)

**Morning:**

```bash
git checkout develop
git pull
git checkout feature/my-feature
git pull origin develop
```

**Work on feature:**

```bash
git commit -m "feat: add email template preview"
git push
```

**Open PR:**

*   Add details
*   Add reviewer

**Afternoon:**

*   Fix PR comments
*   Merge into `develop`

---

### 🧭 15. Example Project Structure

```
/frontend
  /src
  package.json
/backend
  /app
  /routes
  composer.json
/docs
.env.example
README.md
CONTRIBUTING.md
LICENSE
.github/workflows
```

---

### 📄 16. CONTRIBUTING.md Summary (For Open-Source)

Includes:

*   Environment setup
*   Branch naming rules
*   Commit message rules
*   How to open issues
*   How to submit PRs
*   Code style guides
*   Testing instructions

---

### 🛡 17. Conflict Prevention Strategy

Conflicts mainly happen when two developers modify overlapping files.

To avoid:

*   Keep features small
*   Sync frequently
*   Merge early, not late
*   Communicate changes to shared files
*   Don’t let feature branches live for weeks

---

### 📘 18. Glossary

*   **Branch:** A parallel version of code
*   **Commit:** A saved change
*   **PR (Pull Request):** Asking to merge changes
*   **Merge:** Combine branches
*   **Rebase:** Reapply commits on top of another base
*   **CI/CD:** Automated tests and deployments

---

### 🎉 19. Final Notes

This workflow ensures:

*   Clean history
*   Minimal conflicts
*   Easy onboarding
*   Safe production releases
*   Smooth collaboration
*   Clear responsibilities

Team members can onboard quickly and confidently contribute.
