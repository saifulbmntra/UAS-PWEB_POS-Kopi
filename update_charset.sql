ALTER DATABASE pos_kopi CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
ALTER TABLE products CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
ALTER TABLE transactions CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Re-insert the specific records with emojis just in case they were corrupted
UPDATE products SET icon = '🥤' WHERE name = 'Caramel Macchiato';
UPDATE products SET icon = '🫖' WHERE name = 'V60 Pour Over';
