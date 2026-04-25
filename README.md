# GBV Support Kenya

A comprehensive, multi-role web platform for managing Gender-Based Violence (GBV) cases in Kenya. The system connects survivors, case workers, and administrators in a secure, confidential environment to report incidents, manage cases, and coordinate support services.

## 🚀 Features

### Public Portal
- **Case Reporting** – Survivors or third parties can report GBV incidents confidentially
- **Case Tracking** – Track the status of reported cases using a unique reference
- **Contact Us** – Reach out for support or inquiries
- **Multi-language Support** – English and Swahili (Kiswahili)

### Case Worker Portal
- **Organization Dashboard** – Overview of cases, workload, and team activity
- **Case Management** – Handle cases assigned to your organization
- **Team Management** – Manage team members, invite new members, view profiles
- **Workload Distribution** – View and manage workload across team members
- **Case Metrics** – Analytics and metrics on case handling
- **Role-based Access** – Police, Hospital, NGO, Counseling, and Organization roles

### Admin Portal
- **User Management** – Manage all users across the platform
- **Case Worker Management** – Oversee case workers and organizations
- **Organization Management** – Manage registered organizations
- **Case Management** – Oversee all cases in the system
- **Analytics & Reports** – Generate insights and reports
- **Sign-up Codes** – Generate and manage registration codes
- **System Audit Trail** – Track system activity
- **Notifications & Settings** – System-wide configuration

## 🏗️ Architecture

The application follows an **MVC (Model-View-Controller)** architecture with a custom PHP framework.

```
GBVSYSTEM/
├── public/          # Public-facing entry point
├── caseworkers/     # Case worker portal entry point
├── admin/           # Admin portal entry point
├── app/
│   ├── controllers/ # Request handlers (public, admin, caseworkers)
│   ├── models/      # Business logic and data access
│   ├── views/       # Presentation templates
│   ├── core/        # Framework core (App, Database, Router, etc.)
│   ├── languages/   # Multi-language translation files
│   └── assets/      # CSS, JS, images
├── database/        # SQL schema files (local only)
└── logs/            # Application logs (local only)
```

### Three Entry Points
| Portal | URL | Purpose |
|--------|-----|---------|
| **Public** | `/public` | Survivors & general public |
| **Case Workers** | `/caseworkers` | GBV case workers & organizations |
| **Admin** | `/admin` | System administrators |

## 🛠️ Tech Stack

- **Backend:** PHP (Custom MVC Framework)
- **Frontend:** HTML, CSS, JavaScript
- **Database:** MySQL
- **Server:** Apache (XAMPP)

## ⚙️ Installation

### Prerequisites
- PHP 7.4+
- MySQL 5.7+
- Apache web server (or compatible)
- XAMPP / WAMP / LAMP stack

### Setup

1. **Clone the repository**
   ```bash
   git clone https://github.com/alexnokemwa/GBVSYSTEM.git
   cd GBVSYSTEM
   ```

2. **Configure the database**
   - Create a MySQL database named `gbvsystem`
   - Import the SQL schema files from the `database/` directory **in this order** (respects foreign key dependencies):

     | # | File | Tables | Description |
     |---|------|--------|-------------|
     | 1 | `gbvsystem_public_module.sql` | `users`, `cases`, `contact_messages` | Public reporting & user accounts |
     | 2 | `gbvsystem_admin_module.sql` | `admins`, `admin_signup_codes` | Admin authentication & signup codes |
     | 3 | `gbvsystem_caseworkers_module.sql` | `caseworkers`, `organizations` | Case worker accounts & organizations |
     | 4 | `gbvsystem_case_management.sql` | `caseupdates`, `investigations`, `referrals` | Case management workflow |

3. **Configure the application**
   - Open `app/core/config.php`
   - Update database credentials if different from defaults
   - Update `ROOT`, `ROOTCASEWORKERS`, and `ROOTADMIN` URLs to match your setup

4. **Set up virtual hosts** (recommended)
   - Point `http://localhost/GBVSYSTEM/public` to the `public/` directory
   - Point `http://localhost/GBVSYSTEM/caseworkers` to the `caseworkers/` directory
   - Point `http://localhost/GBVSYSTEM/admin` to the `admin/` directory

5. **Access the platform**
   - Public: `http://localhost/GBVSYSTEM/public`
   - Case Workers: `http://localhost/GBVSYSTEM/caseworkers`
   - Admin: `http://localhost/GBVSYSTEM/admin`

## 🔐 User Roles

| Role | Description |
|------|-------------|
| **Admin** | Full system access, user management, analytics |
| **Organization** | Manages case workers, oversees cases |
| **Police** | Handles law enforcement-related cases |
| **Hospital** | Manages medical response cases |
| **NGO** | Coordinates NGO support services |
| **Counseling** | Provides psychosocial support |
| **Survivor/Public** | Reports cases and tracks progress |

## 🌐 Multi-language Support

The platform supports English and Swahili. Language files are located in:
- `app/languages/en.php` – English translations
- `app/languages/sw.php` – Swahili translations

## 📁 Key Directories

| Directory | Description |
|-----------|-------------|
| `app/core/` | Framework core (routing, database, base classes) |
| `app/controllers/` | Application controllers |
| `app/models/` | Data models and business logic |
| `app/views/` | View templates |
| `app/languages/` | Translation files |
| `public/assets/` | Public-facing CSS, JS, images |
| `public/uploads/` | Uploaded evidence files |

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📄 License

This project is developed for educational and social impact purposes.

## 📞 Contact

- **Project Maintainer:** Alex Okemwa
- **Email:** alexnokemwa@gmail.com
- **GitHub:** [@alexnokemwa](https://github.com/alexnokemwa)

---

*Built with ❤️ to support the fight against Gender-Based Violence in Kenya.*
