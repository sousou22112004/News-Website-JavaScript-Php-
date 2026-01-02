CREATE TABLE contact (
    id int(8) AUTO_INCREMENT PRIMARY KEY ,
    nom varchar(50),
    email varchar(50),
    phone varchar(50),
    messagee varchar(50)
);
CREATE TABLE client (
    id int(8) AUTO_INCREMENT PRIMARY KEY,
    email varchar(50),
    nom varchar(50),
);
CREATE TABLE user (
    id int(8) AUTO_INCREMENT PRIMARY KEY,
    admin varchar(50),
    manager varchar(50),
    client_user varchar(50)
);
CREATE Table categories (
    id int(8) AUTO_INCREMENT PRIMARY KEY,
    nomCategories varchar(50),
    img varchar(50)
);
CREATE TABLE news (
    id int(8) AUTO_INCREMENT PRIMARY KEY,
    nom varchar(20),
    date DATE ,
    time TIME ,
    Categorie_id int(3) not null,
    title varchar (50),
    text TEXT,
    photo varchar (50),
    title2 varchar (50),
    text2 TEXT,
    photo2 varchar (50),
    text3 TEXT,
    photo3 varchar (50),
    CONSTRAINT fk FOREIGN KEY (Categorie_id) REFERENCES categories (id)
)
CREATE TABLE comments (
    id int(8) AUTO_INCREMENT PRIMARY KEY,
    nom varchar(50),
    email varchar(100),
    comment TEXT,
    new_id int(3) not null,    
    CONSTRAINT fk1 FOREIGN KEY (new_id) REFERENCES news (id)
)
CREATE TABLE replys (
    id int(8) AUTO_INCREMENT PRIMARY KEY,
    nom varchar(50),
    email varchar(100),
    comment TEXT,
    comment_id int(3) not null,    
    CONSTRAINT fk2 FOREIGN KEY (comment_id) REFERENCES comments (id)
)

CREATE TABLE admin (
    id int(8) AUTO_INCREMENT PRIMARY KEY,
    nom varchar(50),
    email varchar(50),
    number varchar(50),
    password varchar(50),
    photo varchar(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)