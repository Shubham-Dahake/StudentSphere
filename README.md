# StudentSphere – Student Registration Application

A student registration and management web application deployed on **Amazon EC2** and connected to **Amazon RDS for MySQL**. The application allows users to register students, store their information in a relational database, and view, search, and manage registered student records.

This project was completed as part of **AWS Project Assignment – Set 1, Question 3**.

---

## 📌 Project Overview

The objective of this project was to deploy a student registration application using Amazon EC2 and Amazon RDS. The EC2 instance hosts the web application, while Amazon RDS stores student records securely.

### Main Features

- Student registration form.
- Store complete student information in MySQL.
- View registered student records.
- Search student records.
- Delete student records.
- Connect the PHP application to Amazon RDS.
- Access the application through the EC2 public IP address.

### Student Information Stored

The database stores the following information:

| Field | Description |
|---|---|
| ID | Unique student ID |
| Full Name | Student's full name |
| Email | Student email address |
| Phone | Contact number |
| Date of Birth | Student date of birth |
| Gender | Student gender |
| Course | Enrolled course |
| Address | Student address |
| Created At | Registration date and time |

---

## ☁️ AWS Services and Technologies Used

### AWS Services

| Service | Purpose |
|---|---|
| Amazon EC2 | Hosts the StudentSphere web application |
| Amazon RDS (MySQL) | Stores student registration records |
| Amazon VPC | Provides the networking environment |
| Security Groups | Controls inbound and outbound traffic |
| Amazon EBS | Provides storage for the EC2 instance |

### Software and Technologies

- **Operating System:** Amazon Linux 2023
- **Web Server:** Apache (httpd)
- **Backend:** PHP
- **Database:** MySQL
- **Database Connection:** PHP PDO
- **Frontend:** HTML, CSS, JavaScript
- **Source Code Management:** Git and GitHub
- **Database Client:** MariaDB MySQL-compatible client

---

## 🏗️ Architecture Diagram

The application follows a simple two-tier deployment architecture.

```mermaid
flowchart TD
    A[User / Web Browser] -->|HTTP - Port 80| B[Amazon EC2]
    B --> C[Apache Web Server]
    C --> D[PHP Application]
    D -->|PDO / MySQL - Port 3306| E[Amazon RDS MySQL]
    E --> F[(student_db)]
    F --> G[students Table]
    G --> D
    D -->|Student Records| A
```

### Architecture Explanation

1. The user accesses the website through the EC2 public IP address.
2. Apache receives the HTTP request.
3. PHP processes the application request.
4. PHP connects to Amazon RDS using PDO.
5. Student information is stored in the MySQL database.
6. The application retrieves student records and displays them on the website.

**Suggested screenshot:**

![AWS Architecture Diagram](screenshots/aws-architecture.png)

---

## ⚙️ AWS Infrastructure Configuration

### 1. Amazon EC2 Configuration

Created an EC2 instance using Amazon Linux 2023.

**Configuration:**
- Instance: EC2
- Operating System: Amazon Linux 2023
- Web Server: Apache
- PHP Runtime: PHP-FPM
- Application Directory: `/var/www/html/`

**Screenshot:**

![EC2 Instance](screenshots/ec2-instance.png)

### 2. Amazon RDS Configuration

Created an Amazon RDS database using the MySQL engine.

**Database Details:**

| Configuration | Value |
|---|---|
| Database Service | Amazon RDS |
| Engine | MySQL |
| Database Name | student_db |
| Database User | admin |
| Port | 3306 |
| Table Name | students |

The RDS database is used to store student registration information.

**Screenshot:**

![RDS Database](screenshots/rds-database.png)

### 3. Security Group Configuration

Security groups were configured to allow communication between users, EC2 and RDS.

**EC2 Security Group:**

| Type | Port | Source | Purpose |
|---|---:|---|---|
| SSH | 22 | My IP | Remote server access |
| HTTP | 80 | 0.0.0.0/0 | Public website access |

**RDS Security Group:**

| Type | Port | Source | Purpose |
|---|---:|---|---|
| MySQL/Aurora | 3306 | EC2 Security Group | Database connectivity |

The RDS database accepts MySQL connections from the EC2 security group instead of allowing database access from the entire internet.

**Screenshots:**

![EC2 Security Group](screenshots/ec2-security-group.png)

![RDS Security Group](screenshots/rds-security-group.png)

---

## 🗄️ Database Configuration

### Database Name

```sql
student_db
```

### Table Name

```sql
students
```

### Database Schema

```sql
CREATE TABLE students (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    dob DATE NOT NULL,
    gender VARCHAR(30) NOT NULL,
    course VARCHAR(100) NOT NULL,
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Database Connection

The PHP application uses PDO to establish a connection with Amazon RDS.

Database configuration is provided through PHP-FPM environment variables:

- `DB_HOST`
- `DB_PORT`
- `DB_NAME`
- `DB_USER`
- `DB_PASS`

The database password is configured on the EC2 server and is not included in the public GitHub repository.

---

## 🚀 Deployment Steps

### Step 1: Connect to EC2

Connected to the EC2 instance using SSH.

```bash
ssh -i "your-key.pem" ec2-user@YOUR_EC2_PUBLIC_IP
```

### Step 2: Update Packages

```bash
sudo dnf update -y
```

### Step 3: Install Apache and PHP

```bash
sudo dnf install httpd php php-fpm php-mysqlnd -y
```

### Step 4: Start Apache and PHP-FPM

```bash
sudo systemctl enable --now httpd
sudo systemctl enable --now php-fpm
```

Check service status:

```bash
sudo systemctl status httpd
sudo systemctl status php-fpm
```

### Step 5: Install Git

```bash
sudo dnf install git -y
```

Check Git version:

```bash
git --version
```

### Step 6: Clone the GitHub Repository

```bash
cd /home/ec2-user
git clone https://github.com/Shubham-Dahake/StudentSphere.git
```

Navigate to the project directory:

```bash
cd StudentSphere
```

View project files:

```bash
ls
```

### Step 7: Deploy the Application

Copied the application files into the Apache document root.

```bash
sudo cp -r /home/ec2-user/StudentSphere/. /var/www/html/
```

Verify deployed files:

```bash
ls -la /var/www/html/
```

Removed the Git metadata from the public web directory:

```bash
sudo rm -rf /var/www/html/.git
```

### Step 8: Configure PHP-FPM

Opened the PHP-FPM configuration file:

```bash
sudo nano /etc/php-fpm.d/www.conf
```

Configured the required database environment variables in the PHP-FPM pool configuration.

Restarted the services:

```bash
sudo systemctl restart php-fpm
sudo systemctl restart httpd
```

Checked PHP-FPM status:

```bash
sudo systemctl status php-fpm
```

### Step 9: Download the Amazon RDS SSL Certificate

Downloaded the AWS RDS CA certificate bundle:

```bash
curl -o global-bundle.pem https://truststore.pki.rds.amazonaws.com/global/global-bundle.pem
```

This certificate bundle was used when connecting to RDS through the MySQL-compatible client.

### Step 10: Connect to Amazon RDS

Installed the MariaDB-compatible client:

```bash
sudo dnf install mariadb105 -y
```

Connected to the RDS MySQL database:

```bash
mysql -h YOUR_RDS_ENDPOINT -P 3306 -u admin -p --ssl-ca=./global-bundle.pem --ssl-verify-server-cert
```

After entering the database password, selected the database:

```sql
USE student_db;
```

---

## 🧪 Database Verification Commands

The following commands were used to verify the database and student table.

### Show Available Tables

```sql
SHOW TABLES;
```

### Describe the Students Table

```sql
DESC students;
```

### Retrieve All Student Records

```sql
SELECT * FROM students;
```

These commands helped verify the database structure and retrieve stored student information.

---

## 🌐 Application Testing

After deployment, opened the application using the EC2 public IP address.

```text
http://YOUR_EC2_PUBLIC_IP/
```

### 1. Student Registration Page

The registration form collects student information, including name, email, phone number, date of birth, gender, course and address.

![Student Registration Page](screenshots/registration-page.png)

### 2. Student Records Dashboard

The dashboard displays registered student records and provides search and delete functionality.

![Student Records Dashboard](screenshots/student-dashboard.png)

### 3. Successful Student Registration

Submitted student information through the registration form.

![Successful Registration](screenshots/successful-registration.png)

### 4. Database Records

Verified that the submitted student information was stored in the Amazon RDS MySQL database.

![Database Student Records](screenshots/database-records.png)

### 5. Multiple Student Records

Tested the application by registering multiple students and verifying their records on the dashboard.

![Multiple Student Records](screenshots/multiple-student-records.png)

---

## 📁 Project Structure

```text
StudentSphere/
│
├── index.html
├── register.html
├── style.css
├── script.js
├── register.js
│
├── api/
│   ├── db.php
│   ├── students.php
│   └── student_delete.php
│
├── database/
│   └── schema.sql
│
├── README.md
├── .gitignore
└── .env.example
```

### File Description

| File | Description |
|---|---|
| index.html | Student records dashboard |
| register.html | Student registration form |
| style.css | Application styling |
| script.js | Dashboard functionality |
| register.js | Registration form functionality |
| api/db.php | Database connection using PDO |
| api/students.php | Student records API |
| api/student_delete.php | Student deletion API |
| database/schema.sql | Database table structure |
| README.md | Project documentation |

---

## 🔐 Security Considerations

- EC2 SSH access is restricted to the required IP address.
- HTTP traffic is allowed for public website access.
- RDS MySQL access is restricted to the EC2 security group.
- Database credentials are configured on the EC2 server rather than committed to GitHub.
- PHP PDO uses prepared statements for database operations.
- The RDS SSL certificate bundle was used for verified database-client connections.
- Git metadata was removed from the public web directory.

---

## 🎯 Learning Outcomes

Through this project, I gained practical experience in:

- Launching and configuring an Amazon EC2 instance.
- Installing and configuring Apache and PHP on Amazon Linux.
- Creating and configuring an Amazon RDS MySQL database.
- Configuring security groups for EC2 and RDS communication.
- Connecting a PHP application to Amazon RDS using PDO.
- Deploying a web application from GitHub to EC2.
- Working with Linux terminal commands.
- Verifying database connectivity and stored student records.
- Testing a deployed application through a public IP address.

---

## 📌 Project Assignment

**AWS Project Assignment – Set 1**

**Question 3:**

Deploy a student registration application using Amazon EC2 and Amazon RDS. Configure the EC2 web server and an RDS MySQL database, establish secure connectivity between them, store student records in the database, and demonstrate successful data insertion and retrieval.

**Status:** Completed

---

## 👨‍💻 Author

**Shubham Dahake**

BCS Graduate | Cloud Computing | Aspiring Cloud Engineer

GitHub: [Shubham-Dahake](https://github.com/Shubham-Dahake)

Project Repository: [StudentSphere](https://github.com/Shubham-Dahake/StudentSphere)
