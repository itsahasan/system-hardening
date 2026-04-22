# 📚 Comic Library

A full-stack comic book collection manager built with **Vue 3** (frontend) + **PHP** (backend) + **MySQL**, all running in **Docker**.

---

## Architecture

```
comiclib/
├── docker-compose.yml         # orchestrates all 4 services
├── .env                       # ← secrets (NEVER commit this)
├── .env.example               # template to copy from
├── docker/
│   ├── apache/                # PHP 8.2 + Apache Dockerfile
│   └── mysql/init.sql         # schema + seed data
├── backend/                   # PHP MVC (no framework)
│   ├── index.php              # entry point
│   ├── bootstrap.php          # CORS + dotenv
│   ├── .env                   # reads from docker env vars
│   ├── routes/api.php         # all API routes
│   ├── app/
│   │   ├── Database.php       # PDO singleton
│   │   ├── Core/              # Router + Response
│   │   ├── Http/
│   │   │   ├── Controllers/   # AuthController, ComicController, UserController
│   │   │   └── Middleware/    # JWT, Admin, SuperAdmin, Friends
│   │   ├── Repositories/      # ComicRepository, UserRepository
│   │   └── Services/          # ComicService, UserService, AuthService
│   └── tests/                 # TDD unit tests (no framework needed)
│       ├── ComicServiceTest.php
│       ├── UserServiceTest.php
│       └── run.php
└── frontend/                  # Vue 3 + Vite + Tailwind
    └── src/
        ├── main.js
        ├── App.vue
        ├── router/index.js
        ├── store/auth.js      # reactive auth state
        ├── assets/js/main.js  # axios instance
        ├── components/
        │   ├── Navbar.vue
        │   ├── ComicCard.vue
        │   ├── ComicModal.vue
        │   ├── UserModal.vue
        │   └── ConfirmModal.vue
        └── views/
            ├── LoginView.vue
            ├── ComicsView.vue
            └── UserListView.vue
```

---

## RBAC — Role Based Access Control

| Role            | Browse Comics | Add/Edit/Delete Comics | Manage Friends | Manage Admins |
| --------------- | :-----------: | :--------------------: | :------------: | :-----------: |
| **visitor**     |       ✗       |           ✗            |       ✗        |       ✗       |
| **friends**     |       ✓       |           ✗            |       ✗        |       ✗       |
| **admin**       |       ✓       |           ✓            |       ✓        |       ✗       |
| **super_admin** |       ✓       |           ✓            |       ✓        |       ✓       |
