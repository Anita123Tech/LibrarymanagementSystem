CREATE TABLE userdata (
    id SERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    pass VARCHAR(255) NOT NULL,
    type VARCHAR(50) NOT NULL
);

CREATE TABLE admins (
    id SERIAL PRIMARY KEY,
    username VARCHAR(255),
    email VARCHAR(255) NOT NULL,
    pass VARCHAR(255) NOT NULL,
    password VARCHAR(255)
);

CREATE TABLE book (
    id SERIAL PRIMARY KEY,
    bookpic TEXT,
    bookname VARCHAR(255) NOT NULL,
    bookdetail TEXT,
    bookaudor VARCHAR(255),
    bookpub VARCHAR(255),
    branch VARCHAR(100),
    bookprice NUMERIC(10,2),
    bookquantity INTEGER DEFAULT 0,
    bookava INTEGER DEFAULT 0,
    bookrent INTEGER DEFAULT 0
);

CREATE TABLE issuebook (
    id SERIAL PRIMARY KEY,
    userid INTEGER,
    issuename VARCHAR(255),
    issuebook VARCHAR(255),
    issuetype VARCHAR(50),
    issuedays INTEGER,
    issuedate VARCHAR(50),
    issuereturn VARCHAR(50),
    fine INTEGER DEFAULT 0
);

CREATE TABLE requestbook (
    id SERIAL PRIMARY KEY,
    userid INTEGER,
    bookid INTEGER,
    username VARCHAR(255),
    usertype VARCHAR(50),
    bookname VARCHAR(255),
    issuedays INTEGER
);
