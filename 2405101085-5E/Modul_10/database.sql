CREATE DATABASE IF NOT EXISTS akademik;
USE akademik;

CREATE TABLE IF NOT EXISTS mahasiswa (
    npm    VARCHAR(15)  NOT NULL PRIMARY KEY,
    nama   VARCHAR(50)  NOT NULL,
    alamat VARCHAR(100) NOT NULL,
    kelas  VARCHAR(10)  NOT NULL
);

INSERT IGNORE INTO mahasiswa VALUES
('17123451', 'Agus wijayanto', 'Jl. Kenangan', '1A'),
('17123452', 'Cahya hadi', 'Jl. Jalannya Kapan', '1B'),
('17123453', 'Henny yahya', 'Jl. in aja dulu', '1C');
