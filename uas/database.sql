CREATE DATABASE paspor_db;

USE paspor_db;

CREATE TABLE berkas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    ktp VARCHAR(10),
    kk VARCHAR(10),
    ijazah VARCHAR(10),
    status VARCHAR(30),
    keterangan VARCHAR(20),
    pembayaran INT
);


