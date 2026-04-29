-- Database schema untuk KSP Mulia Dana Sejahtera

CREATE DATABASE IF NOT EXISTS ksp_mds;
USE ksp_mds;

-- Tabel Users/Admin
CREATE TABLE IF NOT EXISTS users (
    id_user INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    role VARCHAR(20) DEFAULT 'admin',
    status VARCHAR(20) DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Anggota
CREATE TABLE IF NOT EXISTS anggota (
    id_anggota INT PRIMARY KEY AUTO_INCREMENT,
    no_anggota VARCHAR(20) UNIQUE NOT NULL,
    nama VARCHAR(100) NOT NULL,
    no_identitas VARCHAR(20),
    alamat TEXT,
    no_telepon VARCHAR(20),
    email VARCHAR(100),
    tanggal_daftar DATE NOT NULL,
    status VARCHAR(20) DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Simpanan Pokok
CREATE TABLE IF NOT EXISTS simpanan_pokok (
    id_simpanan_pokok INT PRIMARY KEY AUTO_INCREMENT,
    id_anggota INT NOT NULL,
    nominal DECIMAL(12, 2) NOT NULL,
    tanggal DATE NOT NULL,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_anggota) REFERENCES anggota(id_anggota)
);

-- Tabel Simpanan Wajib
CREATE TABLE IF NOT EXISTS simpanan_wajib (
    id_simpanan_wajib INT PRIMARY KEY AUTO_INCREMENT,
    id_anggota INT NOT NULL,
    nominal DECIMAL(12, 2) NOT NULL,
    tanggal DATE NOT NULL,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_anggota) REFERENCES anggota(id_anggota)
);

-- Tabel Simpanan Sukarela
CREATE TABLE IF NOT EXISTS simpanan_sukarela (
    id_simpanan_sukarela INT PRIMARY KEY AUTO_INCREMENT,
    id_anggota INT NOT NULL,
    nominal DECIMAL(12, 2) NOT NULL,
    tanggal DATE NOT NULL,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_anggota) REFERENCES anggota(id_anggota)
);

-- Tabel Pinjaman
CREATE TABLE IF NOT EXISTS pinjaman (
    id_pinjaman INT PRIMARY KEY AUTO_INCREMENT,
    id_anggota INT NOT NULL,
    no_pinjaman VARCHAR(30) UNIQUE NOT NULL,
    nominal_pinjaman DECIMAL(12, 2) NOT NULL,
    nominal_bunga DECIMAL(12, 2) DEFAULT 0,
    jumlah_cicilan INT NOT NULL,
    tanggal_pinjam DATE NOT NULL,
    status VARCHAR(20) DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_anggota) REFERENCES anggota(id_anggota)
);

-- Tabel Pembayaran Pinjaman
CREATE TABLE IF NOT EXISTS pembayaran_pinjaman (
    id_pembayaran INT PRIMARY KEY AUTO_INCREMENT,
    id_pinjaman INT NOT NULL,
    no_cicilan INT NOT NULL,
    nominal_cicilan DECIMAL(12, 2) NOT NULL,
    status VARCHAR(20) DEFAULT 'belum',
    tanggal_bayar DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pinjaman) REFERENCES pinjaman(id_pinjaman)
);

-- Tabel Konfigurasi
CREATE TABLE IF NOT EXISTS konfigurasi (
    id_config INT PRIMARY KEY AUTO_INCREMENT,
    nama_koperasi VARCHAR(100) NOT NULL,
    alamat TEXT,
    no_telepon VARCHAR(20),
    email VARCHAR(100),
    logo_path VARCHAR(255),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert data default
INSERT INTO konfigurasi (nama_koperasi, alamat, no_telepon, email) 
VALUES ('KSP Mulia Dana Sejahtera', 'Jl. Merdeka No. 123, Kota Sejahtera', '0812-3456-7890', 'info@kspmds.com');

INSERT INTO users (username, password, email, role) 
VALUES 
('admin', 'admin123', 'admin@kspmds.com', 'admin'),
('kasir', 'kasir123', 'kasir@kspmds.com', 'kasir'),
('pelapor', 'pelapor123', 'pelapor@kspmds.com', 'pelapor');

-- Create indexes untuk performa
CREATE INDEX idx_anggota_no ON anggota(no_anggota);
CREATE INDEX idx_pinjaman_no ON pinjaman(no_pinjaman);
CREATE INDEX idx_simpanan_anggota ON simpanan_pokok(id_anggota);
CREATE INDEX idx_pinjaman_anggota ON pinjaman(id_anggota);
CREATE INDEX idx_pembayaran_pinjaman ON pembayaran_pinjaman(id_pinjaman);
