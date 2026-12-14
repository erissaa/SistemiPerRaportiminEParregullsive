CREATE DATABASE IF NOT EXISTS raportimi_m1;

USE raportimi_m1;

CREATE TABLE kategoria (
    kategoriaId INT AUTO_INCREMENT PRIMARY KEY,
    emri VARCHAR(100) NOT NULL,
    description TEXT NOT NULL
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