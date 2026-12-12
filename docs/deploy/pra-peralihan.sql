-- Query pemeriksaan data produksi sebelum peralihan (Fase 7). Hanya SELECT, aman dijalankan di produksi.
-- Jalankan: mariadb smkn1amuntai < docs/deploy/pra-peralihan.sql > hasil-pra-peralihan.txt
-- Kirim hasilnya ke pengembang. Rujukan tiap blok ada di docs/deploy/peralihan.md bagian "Data yang harus dicek".

-- [1] Bentuk dan cost hash password (Fase 1/2). Yang diharapkan hanya $2y$10$/$2y$12$ (dan mungkin $2a$/$2b$).
SELECT LEFT(password, 7) AS prefix_hash, COUNT(*) AS jumlah FROM users GROUP BY 1;

-- [2] Sumber kebenaran wali kelas (Fase 2/3). Kalau angkanya berbeda, pengguna memutuskan sumber mana yang dipakai.
SELECT COUNT(*) AS guru_dengan_class_rooms_id FROM users WHERE status = 'Guru' AND class_rooms_id IS NOT NULL AND deleted_at IS NULL;
SELECT COUNT(*) AS kelas_dengan_wali FROM class_rooms WHERE users_id IS NOT NULL AND deleted_at IS NULL;
SELECT c.id, c.name, c.users_id AS wali_di_kelas, GROUP_CONCAT(u.id) AS guru_yang_menunjuk_kelas_ini
FROM class_rooms c LEFT JOIN users u ON u.class_rooms_id = c.id AND u.status = 'Guru' AND u.deleted_at IS NULL
WHERE c.deleted_at IS NULL
GROUP BY c.id, c.name, c.users_id
HAVING wali_di_kelas IS NULL OR guru_yang_menunjuk_kelas_ini IS NULL OR FIND_IN_SET(wali_di_kelas, guru_yang_menunjuk_kelas_ini) = 0;

-- [3] Distribusi peran lama (dibandingkan dengan output `roles:migrate-legacy --dry-run`).
SELECT is_admin, status, COUNT(*) AS jumlah FROM users WHERE deleted_at IS NULL GROUP BY is_admin, status;

-- [4] Baris "terhapus" yang model barunya tidak memakai SoftDeletes, sehingga akan tampil di API publik (Fase 4).
SELECT 'video_items' AS tabel, COUNT(*) AS terhapus FROM video_items WHERE deleted_at IS NOT NULL
UNION ALL SELECT 'courses', COUNT(*) FROM courses WHERE deleted_at IS NOT NULL
UNION ALL SELECT 'competency_galleries', COUNT(*) FROM competency_galleries WHERE deleted_at IS NOT NULL
UNION ALL SELECT 'facility_galleries', COUNT(*) FROM facility_galleries WHERE deleted_at IS NOT NULL;

-- [5] Video yang bukan URL embed YouTube (tidak dirender di portal baru dan gagal validasi saat diedit di panel).
SELECT id, videos FROM video_items WHERE deleted_at IS NULL AND videos NOT LIKE 'https://www.youtube.com/embed/%';

-- [6] Tautan langsung ke file materi/unduhan di konten. Setelah peralihan, path ini ditolak Nginx (404).
SELECT 'news' AS tabel, id FROM news WHERE description LIKE '%assets/elearning/%' OR description LIKE '%assets/download/%'
UNION ALL SELECT 'information', id FROM information WHERE description LIKE '%assets/elearning/%' OR description LIKE '%assets/download/%';

-- [7] Duplikat id wilayah (tabel wilayah produksi tidak punya primary key, Fase 1).
SELECT 'provinces' AS tabel, id, COUNT(*) FROM provinces GROUP BY id HAVING COUNT(*) > 1
UNION ALL SELECT 'regencies', id, COUNT(*) FROM regencies GROUP BY id HAVING COUNT(*) > 1
UNION ALL SELECT 'districts', id, COUNT(*) FROM districts GROUP BY id HAVING COUNT(*) > 1;

-- [8] Isi tabel migrations (menentukan migrasi mana yang dijalankan dengan --path).
SELECT migration, batch FROM migrations ORDER BY id;

-- [9] Email ganda (login memakai email; collation unicode_ci menyamakan huruf besar/kecil dan aksen).
SELECT LOWER(email) AS email, COUNT(*) AS jumlah FROM users GROUP BY LOWER(email) HAVING COUNT(*) > 1;
