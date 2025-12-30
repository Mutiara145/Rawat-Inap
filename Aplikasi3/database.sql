create database hospital_db;

use hospital_db;

create table patients (
    id int primary key auto_increment,
    name varchar(100),
    room_number int,
    masuk date,
    keluar date,
    diagnosa varchar(100),
    perkembangan enum('Kurang baik', 'Baik', 'Sangat baik'),
    alergi varchar(100),
    admission_date date,
    days int not null
);

create table users(
    id int primary key auto_increment,
    pengenal varchar(255) not null,
    password varchar(255) not null,
    nama varchar(255) not null,
    role enum('staff')
);