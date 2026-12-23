CREATE DATABASE IF NOT EXISTS db_lab13
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_lab13;

CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    isi TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO artikel (judul, isi) VALUES
('Belajar HTML', 'HTML merupakan bahasa markup untuk membuat halaman web.'),
('Belajar CSS', 'CSS digunakan untuk mengatur tampilan halaman web.'),
('Belajar JavaScript', 'JavaScript membuat halaman web menjadi interaktif.'),
('Belajar PHP', 'PHP digunakan untuk pemrograman sisi server.'),
('Belajar MySQL', 'MySQL merupakan sistem manajemen database.'),
('Belajar AJAX', 'AJAX memungkinkan komunikasi tanpa reload halaman.'),
('Belajar Fetch API', 'Fetch API digunakan untuk mengambil data dari server.'),
('Belajar Bootstrap', 'Bootstrap membantu membuat tampilan responsif.'),
('Belajar Database', 'Database digunakan untuk menyimpan data.'),
('Belajar Web Design', 'Web design berkaitan dengan desain halaman web.'),
('Belajar Laravel', 'Laravel merupakan framework PHP.'),
('Belajar React', 'React merupakan library JavaScript.'),
('Belajar Node JS', 'Node JS menjalankan JavaScript di server.'),
('Belajar Python', 'Python merupakan bahasa pemrograman.'),
('Belajar Programming', 'Programming adalah proses membuat program.');
