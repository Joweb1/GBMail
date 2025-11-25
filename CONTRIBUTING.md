# Contributing to GBMail

Thank you for your interest in contributing to GBMail! This guide defines the entire Git workflow for all contributors. Following these guidelines helps us keep the project and its history clean and easy to manage.

## 🌲 Branching Model

We use a simple and powerful branching model based on GitFlow:

-   **`main`**: Always stable, production-ready code. No direct pushes are allowed.
-   **`develop`**: The integration branch for all new features. This is the branch you will base your work on.

### Feature Branches

All new features and bugfixes should be developed on their own branches.

-   **`feature/<feature-name>`**: For new features (e.g., `feature/auth-system`).
-   **`bugfix/<issue-name>`**: For non-critical bug fixes (e.g., `bugfix/login-form-validation`).
-   **`hotfix/<critical-fix>`**: For critical production fixes. These are branched from `main`.

## 🛠️ Development Workflow

### 1. Set Up Your Branch

First, make sure your local `develop` branch is up-to-date, then create your feature branch.

```bash
git checkout develop
git pull origin develop
git checkout -b feature/<your-feature-name>
```

### 2. Make and Commit Changes

Commit your changes in small, logical chunks. We follow the **Conventional Commits** specification.

**Format:** `<type>: <subject>`

-   **`feat`**: A new feature.
-   **`fix`**: A bug fix.
-   **`docs`**: Documentation only changes.
-   **`style`**: Code style changes (formatting, etc).
-   **`refactor`**: A code change that neither fixes a bug nor adds a feature.
-   **`chore`**: Other changes that don't modify `src` or `test` files.

**Example:**

```bash
git commit -m "feat: add Google OAuth login handler"
git commit -m "fix: correct SMTP timeout for phpmailer"
```

### 3. Keep Your Branch Updated

To avoid merge conflicts, sync your feature branch with `develop` frequently.

```bash
git pull origin develop
```

### 4. Submit a Pull Request (PR)

When your feature is complete:

1.  **Push your branch** to the remote repository:
    ```bash
    git push origin feature/<your-feature-name>
    ```
2.  **Open a Pull Request** on GitHub with `develop` as the base branch.
3.  **Fill out the PR template**: Provide a clear description of your changes, including the "why" and the "what." If you made UI changes, include screenshots.

### Code Review

-   All PRs require at least one code review before being merged.
-   Respond to feedback and push any necessary changes to your branch.

### Merging

-   Once approved and all checks pass, your PR will be squashed and merged into `develop`.

## 🔐 Environment Variables & Secrets

**Never commit secrets** like API keys, OAuth credentials, or database connection strings. These should be stored in a `.env.local` file (which is git-ignored) or managed through your deployment platform's secret management tools.

---
*This guide is a summary of the full workflow documented in `GBMAIL.md`.*
