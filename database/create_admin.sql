-- ==========================================================
-- BUAT USER ADMIN DEFAULT
-- ==========================================================
-- Jalankan file ini untuk membuat user admin default
-- Username: admin
-- Password: admin123
-- 
-- Setelah login, segera ganti password untuk keamanan!

-- Hapus admin lama jika ada (optional)
DELETE FROM users WHERE username = 'admin';

-- Insert user admin baru
INSERT INTO users (username, password, role) 
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Password yang di-hash: admin123
-- Jika ingin password berbeda, generate hash baru dengan:
-- php -r "echo password_hash('password_baru', PASSWORD_DEFAULT);"

