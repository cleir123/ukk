CREATE DATABASE db_aspirasi;
USE db_aspirasi;

-- Admin
CREATE TABLE Admin (
    Username VARCHAR(50) PRIMARY KEY,
    password VARCHAR(50)
);

-- Siswa
CREATE TABLE Siswa (
    nis INT(10) PRIMARY KEY,
    kelas VARCHAR(10)
);

-- Kategori
CREATE TABLE Kategori (
    id_kategori INT(5) PRIMARY KEY,
    ket_kategori VARCHAR(30)
);

-- Input Aspirasi
CREATE TABLE Input_Aspirasi (
    id_pelaporan INT(5) PRIMARY KEY,
    nis INT(10),
    id_kategori INT(5),
    lokasi VARCHAR(50),
    ket VARCHAR(50)
);

-- Aspirasi
CREATE TABLE Aspirasi (
    id_aspirasi INT(5) PRIMARY KEY,
    status ENUM('Menunggu','Proses','Selesai'),
    id_kategori INT(5),
    feedback INT(5)
);