CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price INT NOT NULL,
    icon VARCHAR(20) DEFAULT '☕',
    category VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS transactions (
    id VARCHAR(50) PRIMARY KEY,
    date DATETIME NOT NULL,
    items TEXT NOT NULL,
    total INT NOT NULL
);

INSERT INTO products (name, price, icon, category) VALUES
('Espresso', 20000, '☕', 'Hot Coffee'),
('Americano', 25000, '☕', 'Hot Coffee'),
('Cappuccino', 30000, '☕', 'Hot Coffee'),
('Caffe Latte', 30000, '☕', 'Hot Coffee'),
('Mocha', 35000, '☕', 'Hot Coffee'),
('Caramel Macchiato', 38000, '🥤', 'Iced Coffee'),
('Vanilla Latte', 35000, '☕', 'Hot Coffee'),
('V60 Pour Over', 28000, '🫖', 'Hot Coffee');
