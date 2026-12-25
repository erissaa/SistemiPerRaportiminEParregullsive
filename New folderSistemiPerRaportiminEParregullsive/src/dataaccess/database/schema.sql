CREATE DATABASE IF NOT EXISTS raportimi_m1;

USE raportimi_m1;

CREATE TABLE kategoria (
    kategoriaId INT AUTO_INCREMENT PRIMARY KEY,
    emri VARCHAR(100) NOT NULL,
    description TEXT NOT NULL
);

CREATE TABLE users (
    userId INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    phone VARCHAR(50)
);

CREATE TABLE employee (
    employeeId INT PRIMARY KEY,
    position VARCHAR(100) NOT NULL,
    availability BOOLEAN NOT NULL DEFAULT TRUE,
    FOREIGN KEY (employeeId)
        REFERENCES users(userId)
);

CREATE TABLE citizen (
    citizenId INT PRIMARY KEY,
    registrationDate DATETIME NOT NULL,
    address VARCHAR(255) NOT NULL,
    FOREIGN KEY (citizenId)
        REFERENCES users(userId)
);

CREATE TABLE `admin` (
    adminId INT PRIMARY KEY,
    position VARCHAR(100) NOT NULL,
    employmentDate DATETIME NOT NULL,
    FOREIGN KEY (adminId)
        REFERENCES users(userId)
);

CREATE TABLE departamenti (
    departamentiId INT AUTO_INCREMENT PRIMARY KEY,
    depemri VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    contact VARCHAR(255) NOT NULL
);

CREATE TABLE raporti (
    raportiId INT AUTO_INCREMENT PRIMARY KEY,
    titulli VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    lokacioni VARCHAR(255) NOT NULL,
    photo VARCHAR(255),
    createdAt DATETIME DEFAULT CURRENT_TIMESTAMP,
    statusi VARCHAR(30) NOT NULL DEFAULT 'Pending',
    prioriteti VARCHAR(20) NOT NULL DEFAULT 'Normal',
    citizenId INT NOT NULL,
    kategoriaId INT NOT NULL,
    FOREIGN KEY (kategoriaId)
        REFERENCES kategoria(kategoriaId)
);

CREATE TABLE intervention (
    interventionId INT AUTO_INCREMENT PRIMARY KEY,
    description TEXT NOT NULL,
    startDate DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    endDate DATETIME NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'Pending',
    raportiId INT NOT NULL,
    departamentiId INT NOT NULL,
    employeeId INT NULL,
    FOREIGN KEY (raportiId)
        REFERENCES raporti(raportiId),
    FOREIGN KEY (departamentiId)
        REFERENCES departamenti(departamentiId),
    FOREIGN KEY (employeeId)
        REFERENCES employee(employeeId)
);

CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    citizen_id INT NOT NULL,
    report_id INT NOT NULL,
    message TEXT NOT NULL,
    status VARCHAR(20) DEFAULT 'UNREAD',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    read_at TIMESTAMP NULL
);

CREATE TABLE feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    citizen_id INT NOT NULL,
    report_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE reopening_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    citizen_id INT NOT NULL,
    report_id INT NOT NULL,
    reason TEXT NOT NULL,
    status VARCHAR(20) DEFAULT 'PENDING',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    reviewed_at TIMESTAMP NULL
);

USE raportimi_m1;

CREATE TABLE IF NOT EXISTS evaluation (
    evaluationId INT AUTO_INCREMENT PRIMARY KEY,
    raportiId INT NOT NULL,
    adminId INT NOT NULL,
    decision ENUM('Approved', 'Rejected') NOT NULL,
    prioriteti ENUM('Low', 'Normal', 'High', 'Critical')
        NOT NULL DEFAULT 'Normal',
    reason TEXT,
    evaluatedAt DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (raportiId)
        REFERENCES raporti(raportiId),

    FOREIGN KEY (adminId)
        REFERENCES `admin`(adminId)
);

CREATE TABLE IF NOT EXISTS assignment (
    assignmentId INT AUTO_INCREMENT PRIMARY KEY,
    raportiId INT NOT NULL,
    departamentiId INT NOT NULL,
    employeeId INT NOT NULL,
    assignedAt DATETIME DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(30) NOT NULL DEFAULT 'Assigned',

    FOREIGN KEY (raportiId)
        REFERENCES raporti(raportiId),

    FOREIGN KEY (departamentiId)
        REFERENCES departamenti(departamentiId),

    FOREIGN KEY (employeeId)
        REFERENCES employee(employeeId)
);
