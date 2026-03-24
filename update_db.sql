USE tandp;

CREATE TABLE IF NOT EXISTS academicdetails (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tenth VARCHAR(50),
    twelth VARCHAR(50),
    grad VARCHAR(50),
    pg VARCHAR(50),
    extra_cr VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question TEXT,
    op1 VARCHAR(255),
    op2 VARCHAR(255),
    op3 VARCHAR(255),
    op4 VARCHAR(255),
    answer VARCHAR(255),
    q_category VARCHAR(100),
    q_level VARCHAR(50)
);

CREATE TABLE IF NOT EXISTS personaldetails (
    prn VARCHAR(50) PRIMARY KEY,
    fullname VARCHAR(100),
    dob VARCHAR(50),
    mobile VARCHAR(20),
    email VARCHAR(100),
    s_address TEXT,
    city VARCHAR(50),
    state VARCHAR(50),
    stud_image VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS placedstudent (
    pid INT AUTO_INCREMENT PRIMARY KEY,
    yr VARCHAR(20),
    pckginrs VARCHAR(50),
    serp VARCHAR(50),
    comp_regno VARCHAR(50)
);

DROP TABLE IF EXISTS placementdrive;
CREATE TABLE placementdrive (
    drive_id VARCHAR(50) PRIMARY KEY,
    ddate VARCHAR(50),
    positions VARCHAR(100),
    tenth VARCHAR(20),
    twelth VARCHAR(20),
    grad VARCHAR(20),
    pg VARCHAR(20),
    gapinyear VARCHAR(20),
    activeback VARCHAR(20),
    link VARCHAR(255),
    comp_regno VARCHAR(50)
);

DROP TABLE IF EXISTS company;
CREATE TABLE company (
    cregno VARCHAR(50) PRIMARY KEY,
    cname VARCHAR(100),
    clocation VARCHAR(100),
    c_personname VARCHAR(100),
    c_person_mob VARCHAR(20)
);
