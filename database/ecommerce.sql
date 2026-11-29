CREATE DATABASE ecommerce_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE ecommerce_db;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    telephone VARCHAR(30),
    adresse VARCHAR(255),
    ville VARCHAR(100),
    photo VARCHAR(255),
    role ENUM('admin', 'client') NOT NULL DEFAULT 'client',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;


CREATE TABLE categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;


CREATE TABLE products (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NOT NULL,
    nom VARCHAR(150) NOT NULL,
    description TEXT,
    prix DECIMAL(10,2) NOT NULL,
    stock INT UNSIGNED NOT NULL DEFAULT 0,
    image VARCHAR(255),
    actif TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_products_category
        FOREIGN KEY (category_id)
        REFERENCES categories(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;


CREATE TABLE cart (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_cart_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    UNIQUE KEY unique_user_cart (user_id)
) ENGINE=InnoDB;


CREATE TABLE cart_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    cart_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_cart_items_cart
        FOREIGN KEY (cart_id)
        REFERENCES cart(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_cart_items_product
        FOREIGN KEY (product_id)
        REFERENCES products(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    UNIQUE KEY unique_cart_product (cart_id, product_id)
) ENGINE=InnoDB;


CREATE TABLE orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    total DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    statut ENUM('Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled')
        NOT NULL DEFAULT 'Pending',
    adresse_livraison VARCHAR(255) NOT NULL,
    ville_livraison VARCHAR(100) NOT NULL,
    telephone_livraison VARCHAR(30) NOT NULL,
    methode_paiement ENUM('Cash on Delivery', 'Card')
        NOT NULL DEFAULT 'Cash on Delivery',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_orders_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;


CREATE TABLE order_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    product_name VARCHAR(150) NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,

    CONSTRAINT fk_order_items_order
        FOREIGN KEY (order_id)
        REFERENCES orders(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_order_items_product
        FOREIGN KEY (product_id)
        REFERENCES products(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;


INSERT INTO users
(nom, prenom, email, password, telephone, adresse, ville, photo, role)
VALUES
('Admin', 'Ecommerce', 'admin@ecommerce.com', 'password', '0611223344',
 '12 Rue Mohammed V', 'Rabat', NULL, 'admin'),

('Alami', 'Youssef', 'youssef@gmail.com', 'password', '0622334455',
 '25 Avenue Hassan II', 'Rabat', NULL, 'client'),

('Alaoui', 'Sara', 'sara@gmail.com', 'password', '0633445566',
 '18 Rue des Fleurs', 'Salé', NULL, 'client'),

('Bennani', 'Omar', 'omar@gmail.com', 'password', '0644556677',
 '10 Rue Ibn Sina', 'Temara', NULL, 'client'),

('Idrissi', 'Hiba', 'hiba@gmail.com', 'password', '0655667788',
 '30 Avenue Annakhil', 'Rabat', NULL, 'client');


INSERT INTO categories
(nom, description, image)
VALUES
('Smartphones', 'Smartphones et téléphones mobiles', 'smartphones.jpg'),
('Ordinateurs', 'PC portables et ordinateurs', 'ordinateurs.jpg'),
('Accessoires', 'Accessoires informatiques et mobiles', 'accessoires.jpg'),
('Audio', 'Casques, écouteurs et enceintes', 'audio.jpg'),
('Gaming', 'Produits et accessoires gaming', 'gaming.jpg');

INSERT INTO products
(category_id, nom, description, prix, stock, image, actif)
VALUES

(1, 'Samsung Galaxy A55',
 'Smartphone Samsung avec écran AMOLED et grande autonomie.',
 4299.00, 15, 'samsung-a55.jpg', 1),

(1, 'iPhone 15',
 'Apple iPhone 15 avec écran Super Retina et caméra avancée.',
 8999.00, 10, 'iphone-15.jpg', 1),

(1, 'Xiaomi Redmi Note 13',
 'Smartphone Xiaomi avec écran AMOLED et appareil photo haute résolution.',
 2499.00, 25, 'redmi-note-13.jpg', 1),

(2, 'HP Pavilion 15',
 'Ordinateur portable polyvalent pour études et travail.',
 6499.00, 8, 'hp-pavilion.jpg', 1),

(2, 'Lenovo IdeaPad 3',
 'PC portable performant pour utilisation quotidienne.',
 5299.00, 12, 'lenovo-ideapad.jpg', 1),

(2, 'MacBook Air M2',
 'Ordinateur portable Apple avec puce M2.',
 10999.00, 6, 'macbook-air-m2.jpg', 1),

(3, 'Logitech MX Master 3S',
 'Souris sans fil professionnelle et ergonomique.',
 999.00, 20, 'mx-master-3s.jpg', 1),

(3, 'Clavier Logitech K380',
 'Clavier Bluetooth compact et confortable.',
 499.00, 30, 'logitech-k380.jpg', 1),

(3, 'USB-C Hub 7 en 1',
 'Hub USB-C avec plusieurs ports pour ordinateur portable.',
 299.00, 35, 'usb-c-hub.jpg', 1),

(4, 'Sony WH-1000XM5',
 'Casque sans fil avec réduction de bruit active.',
 3499.00, 9, 'sony-wh1000xm5.jpg', 1),

(4, 'AirPods Pro 2',
 'Écouteurs sans fil Apple avec réduction de bruit.',
 2799.00, 14, 'airpods-pro-2.jpg', 1),

(4, 'JBL Flip 6',
 'Enceinte Bluetooth portable résistante à l’eau.',
 1299.00, 18, 'jbl-flip-6.jpg', 1),

(5, 'Logitech G502 Hero',
 'Souris gaming haute précision.',
 799.00, 16, 'g502-hero.jpg', 1),

(5, 'HyperX Cloud II',
 'Casque gaming confortable avec microphone.',
 899.00, 11, 'hyperx-cloud-2.jpg', 1),

(5, 'Redragon K552',
 'Clavier mécanique gaming compact.',
 499.00, 22, 'redragon-k552.jpg', 1);

INSERT INTO cart (user_id)
VALUES
(2),
(3),
(4),
(5);

INSERT INTO cart_items
(cart_id, product_id, quantity)
VALUES
(1, 1, 1),
(1, 7, 2),
(2, 4, 1),
(2, 10, 1),
(3, 3, 2),
(4, 8, 1);

INSERT INTO orders
(user_id, total, statut, adresse_livraison, ville_livraison,
 telephone_livraison, methode_paiement, notes)
VALUES

(2, 6297.00, 'Delivered',
 '25 Avenue Hassan II', 'Rabat',
 '0622334455', 'Cash on Delivery', 'Livraison à domicile'),

(3, 9998.00, 'Processing',
 '18 Rue des Fleurs', 'Salé',
 '0633445566', 'Cash on Delivery', NULL),

(4, 2499.00, 'Pending',
 '10 Rue Ibn Sina', 'Temara',
 '0644556677', 'Cash on Delivery', 'Appeler avant livraison'),

(5, 1798.00, 'Shipped',
 '30 Avenue Annakhil', 'Rabat',
 '0655667788', 'Card', NULL);

INSERT INTO order_items
(order_id, product_id, product_name, quantity, unit_price, subtotal)
VALUES

(1, 1, 'Samsung Galaxy A55', 1, 4299.00, 4299.00),
(1, 7, 'Logitech MX Master 3S', 2, 999.00, 1998.00),

(2, 2, 'iPhone 15', 1, 8999.00, 8999.00),
(2, 8, 'Clavier Logitech K380', 2, 499.00, 998.00),

(3, 3, 'Xiaomi Redmi Note 13', 1, 2499.00, 2499.00),

(4, 13, 'Logitech G502 Hero', 1, 799.00, 799.00),
(4, 14, 'HyperX Cloud II', 1, 899.00, 899.00);

SELECT * FROM users;
SELECT * FROM categories;
SELECT * FROM products;
SELECT * FROM cart;
SELECT * FROM cart_items;
SELECT * FROM orders;
SELECT * FROM order_items;