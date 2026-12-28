# Student Registration Application – Question 3

A student registration application prepared to meet Question 3 using **PHP on Amazon EC2** and **Amazon RDS for MySQL**.

## User interface
The application has two separate pages:
- `index.html` – student records dashboard with search and delete.
- `register.html` – dedicated student registration form.

## Features
- Register student details.
- View student records.
- Search by name, email, phone or course.
- Delete a student record.

## Technology
HTML5, CSS3, JavaScript, PHP, Apache, Amazon EC2 (Ubuntu), Amazon RDS for MySQL, PHP PDO MySQL.

## Folder structure
```text
StudentRegistration-Question3/
├── index.html
├── register.html
├── style.css
├── script.js
├── register.js
├── README.md
├── .gitignore
├── .env.example
├── api/
│   ├── db.php
│   ├── students.php
│   └── student_delete.php
└── database/
    └── schema.sql
```

## Local testing
Live Server alone serves static files and does not execute PHP. That is why the API request may show a JSON parsing error when `index.html` is opened through Live Server. Run this project through PHP/Apache instead.

Prerequisites: PHP 8+, MySQL, and PHP extensions `pdo_mysql` and `mbstring`.

1. Create a local MySQL database by running `database/schema.sql`.
2. Set server environment variables `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`.
3. From this project folder, run:
   ```bash
   php -S 127.0.0.1:8000
   ```
4. Open `http://127.0.0.1:8000`.

The PHP built-in server is for local development only.

## AWS deployment plan
1. Create the VPC and subnets required by Question 3.
2. Launch Ubuntu EC2 and install Apache, PHP, `php-mysql`, and `php-mbstring`.
3. Create **Amazon RDS for MySQL** in private subnets (DB subnet group spanning at least two Availability Zones).
4. Set RDS Public access to **No**.
5. Allow inbound TCP 3306 on the RDS security group only from the EC2 security group.
6. Configure the DB environment variables securely on EC2. Never commit credentials.
7. Deploy the application files under the Apache document root.
8. Test registration, listing, search, and delete, then verify with `SELECT * FROM students;`.

Example EC2 packages:
```bash
sudo apt update
sudo apt install apache2 php libapache2-mod-php php-mysql php-mbstring git -y
sudo systemctl enable --now apache2
```

Connect from EC2 to RDS with a MySQL client:
```bash
mysql -h YOUR_RDS_ENDPOINT -P 3306 -u YOUR_DB_USERNAME -p
```

Run `database/schema.sql` in the MySQL client.

## API
| Method | Endpoint | Purpose |
|---|---|---|
| GET | `api/students.php` | List records |
| GET | `api/students.php?search=value` | Search records |
| POST | `api/students.php` | Register student (JSON) |
| POST | `api/student_delete.php` | Delete student (JSON) |

## Security
- Keep RDS private and restrict port 3306 to the EC2 security group.
- Restrict SSH to your own IP.
- Keep database credentials in server-side environment variables or a secrets manager.
- Use prepared statements. Add authentication, authorization, CSRF protection and HTTPS before production use.

## Screenshots to add after deployment
Add your own screenshots of VPC/subnets, EC2, RDS MySQL, security groups, successful registration, search, deletion, and SQL records. Hide passwords and other secrets.

**Status:** Starter source code and deployment guide are included. AWS infrastructure has not yet been created or deployed.
