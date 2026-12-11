# GBV Support Kenya

A multi-role web-based platform designed to support the reporting, tracking and management of Gender-Based Violence (GBV) cases in Kenya.

The system provides separate portals for the public, case workers and system administrators, helping coordinate case information, organisational workflows and support services.

## Features

### 1. Public Portal

- **Case Reporting:** Allows survivors or third parties to submit GBV incident reports.
- **Case Tracking:** Enables users to check reported case progress using a unique reference.
- **Contact Us:** Provides a channel for inquiries and communication.
- **Multi-language Support:** Supports English and Kiswahili.

### 2. Case Worker Portal

- **Organisation Dashboard:** Displays case information, workload and team activity.
- **Case Management:** Enables organisations to manage cases assigned to them.
- **Team Management:** Supports team member management, invitations and profile viewing.
- **Workload Distribution:** Provides visibility into team members' assigned workloads.
- **Case Metrics:** Displays case-handling statistics and analytics.
- **Role-Based Access:** Supports Police, Hospital, NGO, Counselling and Organisation roles.

### 3. Administration Portal

- **User Management:** Manages platform users.
- **Case Worker Management:** Oversees case workers and participating organisations.
- **Organisation Management:** Manages registered organisations.
- **Case Management:** Provides administrative oversight of reported cases.
- **Analytics and Reports:** Provides reporting and system insights.
- **Registration Codes:** Supports generation and management of sign-up codes.
- **System Audit Trail:** Records system activities.
- **Notifications and Settings:** Provides system configuration features.

## Architecture

The application follows the **Model-View-Controller (MVC)** architectural pattern using a custom PHP framework.

### Project Structure

```text
GBVSYSTEM/
├── public/             # Public portal entry point
├── caseworkers/        # Case worker portal entry point
├── admin/              # Administration portal entry point
├── app/
│   ├── controllers/    # Application request handlers
│   ├── models/         # Data access and business logic
│   ├── views/          # Presentation templates
│   ├── core/           # Framework core components
│   ├── languages/      # Language translation files
│   └── assets/         # Application assets
├── database/           # SQL database schema files
└── logs/               # Application logs
```

### Application Entry Points

| Portal | Directory | Intended Users |
|---|---|---|
| Public Portal | `public/` | Survivors and the general public |
| Case Worker Portal | `caseworkers/` | Case workers and organisations |
| Administration Portal | `admin/` | System administrators |

## Technology Stack

- **Backend:** PHP with a custom MVC architecture
- **Frontend:** HTML, CSS and Bootstrap
- **Database:** MySQL
- **Web Server:** Apache
- **Development Environment:** XAMPP

## Installation and Setup

### Prerequisites

- PHP 7.4 or later
- MySQL 5.7 or later
- Apache web server
- XAMPP, WAMP or LAMP environment

### 1. Clone the Repository

```bash
git clone https://github.com/alexnokemwa/GBVSYSTEM.git
cd GBVSYSTEM
```

### 2. Create and Configure the Database

Create a MySQL database named:

```sql
gbvsystem
```

Import the SQL schema files from the `database/` directory in the following order to respect foreign key dependencies:

| Order | SQL File | Main Tables | Purpose |
|---|---|---|---|
| 1 | `gbvsystem_public_module.sql` | `users`, `cases`, `contact_messages` | Public reporting and user accounts |
| 2 | `gbvsystem_admin_module.sql` | `admins`, `admin_signup_codes` | Administrator accounts and registration codes |
| 3 | `gbvsystem_caseworkers_module.sql` | `caseworkers`, `organizations` | Case worker accounts and organisations |
| 4 | `gbvsystem_case_management.sql` | `caseupdates`, `investigations`, `referrals` | Case management workflows |

### 3. Configure the Application

Open:

```text
app/core/config.php
```

Update the database credentials to match your local MySQL configuration.

Also configure the following application URLs to match your local environment:

- `ROOT`
- `ROOTCASEWORKERS`
- `ROOTADMIN`

### 4. Configure Apache

Configure your local Apache environment to serve the three application entry points.

The default local paths are:

```text
http://localhost/GBVSYSTEM/public
http://localhost/GBVSYSTEM/caseworkers
http://localhost/GBVSYSTEM/admin
```

Virtual hosts can also be configured to point to the respective portal directories.

### 5. Access the Application

After completing the database and application configuration, access the portals using the local URLs above.

## User Roles

| Role | Responsibilities |
|---|---|
| **Administrator** | Platform administration, user management and reporting |
| **Organisation** | Organisation and case worker management |
| **Police** | Management of law enforcement-related cases |
| **Hospital** | Management of medical response cases |
| **NGO** | Coordination of NGO support services |
| **Counselling** | Coordination of psychosocial support |
| **Survivor/Public** | Incident reporting and case tracking |

## Multi-language Support

The application supports English and Kiswahili.

Translation files are located in:

```text
app/languages/en.php
app/languages/sw.php
```

## Key Application Directories

| Directory | Description |
|---|---|
| `app/core/` | Core framework components, including routing and database functionality |
| `app/controllers/` | Application controllers |
| `app/models/` | Data models and business logic |
| `app/views/` | User interface templates |
| `app/languages/` | Language translation files |
| `public/assets/` | Public portal assets |
| `public/uploads/` | Uploaded evidence files |

## Contributing

Contributions can be made through the following workflow:

1. Fork the repository.
2. Create a feature branch:

   ```bash
   git checkout -b feature/amazing-feature
   ```

3. Commit your changes:

   ```bash
   git commit -m "Add amazing feature"
   ```

4. Push your branch to your fork.
5. Open a Pull Request.

## License and Purpose

This project was developed for educational and social impact purposes, with the aim of supporting the reporting and management of Gender-Based Violence cases in Kenya.

## Contact

**Project Maintainer:** Alex Okemwa  
**Email:** alexnokemwa@gmail.com  
**GitHub:** [@alexnokemwa](https://github.com/alexnokemwa)

---

*Developed to support efforts to address Gender-Based Violence in Kenya.*
