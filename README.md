# OMSU Lubang Campus – QA Findings and Corrective Action Monitoring System

A PHP + MySQL starter application for the campus QA workflow. It includes role-based accounts, findings registration, auditee corrective-action submission, review comments, workflow transitions, evidence uploads, notifications, monitoring reports, audit trail, and a print-to-PDF record view.

## Requirements
- XAMPP with Apache, PHP 8.1+ and MySQL/MariaDB
- A modern browser

## Installation
1. Copy the `OMSU_QA_System` folder into `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** in XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`.
4. Import `schema.sql` (it creates the `omsu_qa_monitoring` database and tables).
5. Check `config.php`. The default XAMPP settings are database `omsu_qa_monitoring`, user `root`, blank password.
6. Visit `http://localhost/OMSU_QA_System/setup.php` and create the first administrator account.
7. **Delete `setup.php` immediately after creating the administrator.**
8. Sign in at `http://localhost/OMSU_QA_System/login.php`.
9. Create campus units under **Campus Units**, audit cycles under **Audit Cycles**, then create accounts under **User Accounts**. Assign auditee accounts to their campus unit.
10. Register a finding, assign an auditee, and choose **Save and release**.

## Workflow implementation
The application models the documented A–I / closure indicators:
- A: For Auditee Completion
- B: For Auditor Review
- C: With Auditor Comment
- D: Ongoing Implementation
- E: No Supporting Documents
- F: For Verification by Auditor
- G: With Auditor's Comment After Verification
- H: For Lead Auditor Approval
- I: With Lead Auditor's Comment
- Closed: Closed NC

These are treated as monitoring indicators rather than a rigid single path. Staff can move between the available transitions shown on each finding. Comments are stored separately from stage changes. E is represented as a special evidence-related status.

## Roles
- `admin`: system administrator / CQAO; account, unit, audit, and finding management.
- `iqa`: IQA monitoring and review functions.
- `auditor`: review, comments, verification and workflow updates.
- `lead_auditor`: lead review and final approval workflow.
- `auditee`: sees assigned findings, submits the response at stage A, and uploads supporting evidence.

## PDF output
Open a finding and choose **Print / Download PDF**. Use the browser print dialog and select **Save as PDF**. This avoids requiring a third-party PDF library. The generated record is a system report, not a digitally signed certificate; authorized signatures must still be applied where required by campus policy.

## Important security and deployment notes
- This package is intended for local development and demonstration on XAMPP. Before deployment on a public server, have the campus IT administrator review it.
- Use HTTPS, strong unique passwords, least-privilege MySQL credentials, scheduled database/file backups, and server-side access controls.
- Configure `uploads/` so uploaded files cannot execute as scripts. The download endpoint checks the user's access before serving a file.
- The sample does not send email/SMS. Notifications appear inside the system. Email/SMS gateways can be integrated later.
- Staff roles and approval authority should be aligned with the campus's officially approved delegation of authority before operational use.
- The sample uses a browser-generated PDF print view rather than a digitally signed or tamper-evident PDF.
- Public client access links, configurable form-builder fields, Excel export, password reset, and automated email are not implemented in this first package; these can be added as a next development iteration after confirming the campus's final access and form rules.

## Folder structure
- `assets/` – CSS and JavaScript
- `includes/` – database bootstrap, shared functions, page layout
- `uploads/` – supporting evidence files
- `schema.sql` – database structure
- `config.php` – local database settings

## Troubleshooting
- **Database connection failed:** confirm MySQL is running and `config.php` credentials match XAMPP.
- **Unknown database:** import `schema.sql` in phpMyAdmin.
- **Upload errors:** check that `uploads/` is writable by Apache and `upload_max_filesize` / `post_max_size` in `php.ini` allow files up to 10 MB.
- **Blank page:** check Apache's PHP error log in XAMPP.
