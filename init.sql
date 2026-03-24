CREATE DATABASE IF NOT EXISTS tandp;
USE tandp;

CREATE TABLE IF NOT EXISTS student (
    serp VARCHAR(50) PRIMARY KEY,
    stream VARCHAR(100),
    st_password VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS admin (
    user_name VARCHAR(50) PRIMARY KEY,
    fullname VARCHAR(100),
    mobile VARCHAR(15),
    email VARCHAR(100),
    user_password VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS contact (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS company (
    cregno VARCHAR(50) PRIMARY KEY,
    cname VARCHAR(100)
);

CREATE TABLE IF NOT EXISTS placementdrive (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ddate DATE,
    positions VARCHAR(100),
    comp_regno VARCHAR(50),
    link VARCHAR(255),
    FOREIGN KEY (comp_regno) REFERENCES company(cregno)
);
