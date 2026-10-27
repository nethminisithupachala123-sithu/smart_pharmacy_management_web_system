DROP DATABASE IF EXISTS smart_pharmacy_db;
CREATE DATABASE smart_pharmacy_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE smart_pharmacy_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    phone VARCHAR(30),
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','staff','customer') NOT NULL DEFAULT 'customer',
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    address VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL UNIQUE,
    image_url VARCHAR(500),
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE suppliers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(140) NOT NULL,
    contact_person VARCHAR(120),
    phone VARCHAR(30),
    email VARCHAR(160),
    address VARCHAR(255),
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE medicines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sku VARCHAR(60) NOT NULL UNIQUE,
    name VARCHAR(180) NOT NULL,
    generic_name VARCHAR(180),
    category_id INT,
    supplier_id INT,
    manufacturer VARCHAR(140),
    description TEXT,
    image_url VARCHAR(500),
    batch_no VARCHAR(80),
    cost_price DECIMAL(10,2) NOT NULL DEFAULT 0,
    price DECIMAL(10,2) NOT NULL DEFAULT 0,
    stock INT NOT NULL DEFAULT 0,
    reorder_level INT NOT NULL DEFAULT 10,
    expiry_date DATE,
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    invoice_no VARCHAR(50) NOT NULL UNIQUE,
    customer_id INT NULL,
    customer_name VARCHAR(140),
    customer_phone VARCHAR(30),
    customer_address VARCHAR(255),
    subtotal DECIMAL(10,2) NOT NULL DEFAULT 0,
    discount DECIMAL(10,2) NOT NULL DEFAULT 0,
    tax DECIMAL(10,2) NOT NULL DEFAULT 0,
    total DECIMAL(10,2) NOT NULL DEFAULT 0,
    status ENUM('pending','processing','completed','cancelled') NOT NULL DEFAULT 'pending',
    payment_status ENUM('pending','paid','refunded') NOT NULL DEFAULT 'pending',
    payment_method VARCHAR(50) DEFAULT 'Cash',
    created_by INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    medicine_id INT NULL,
    medicine_name VARCHAR(180) NOT NULL,
    qty INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (medicine_id) REFERENCES medicines(id) ON DELETE SET NULL
);

CREATE TABLE prescriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    customer_name VARCHAR(140),
    phone VARCHAR(30),
    note TEXT,
    file_path VARCHAR(255) NOT NULL,
    status ENUM('pending','reviewed','approved','rejected') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE stock_movements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    medicine_id INT NULL,
    type ENUM('in','out') NOT NULL,
    qty INT NOT NULL,
    reference VARCHAR(120),
    created_by INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (medicine_id) REFERENCES medicines(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

INSERT INTO users (name,email,phone,password,role,status,address) VALUES
('Super Admin','admin@gopharma.lk','0772508114','$2y$12$b/hclkedWR2fT9b744f1sOErYkG.YIHMV42k3RABl8udzIp18ZTCS','admin','active','Kegalle, Sri Lanka'),
('Pharmacist User','staff@gopharma.lk','0772223344','$2y$12$b/hclkedWR2fT9b744f1sOErYkG.YIHMV42k3RABl8udzIp18ZTCS','staff','active','Kegalle, Sri Lanka'),
('Demo Customer','customer@gopharma.lk','0775556677','$2y$12$b/hclkedWR2fT9b744f1sOErYkG.YIHMV42k3RABl8udzIp18ZTCS','customer','active','Kandy Road, Kegalle');

INSERT INTO categories (name,image_url,status) VALUES
('OTC Medicines','https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=700&q=80','active'),
('Natural Food','https://images.unsplash.com/photo-1514995669114-6081e934b693?auto=format&fit=crop&w=700&q=80','active'),
('Women Products','https://images.unsplash.com/photo-1598440947619-2c35fc9aa908?auto=format&fit=crop&w=700&q=80','active'),
('Baby Care','https://images.unsplash.com/photo-1515488042361-ee00e0ddd4e4?auto=format&fit=crop&w=700&q=80','active'),
('Devices & Equipment','https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?auto=format&fit=crop&w=700&q=80','active'),
('Prescription Medicine','https://images.unsplash.com/photo-1576671081837-49000212a370?auto=format&fit=crop&w=700&q=80','active');

INSERT INTO suppliers (name,contact_person,phone,email,address,status) VALUES
('State Pharma Supplies','Nimal Perera','0112456789','sales@statepharma.lk','Colombo, Sri Lanka','active'),
('Kegalle Medical Distributors','Ruwan Jayasuriya','0352233445','orders@kegallemed.lk','Kegalle, Sri Lanka','active'),
('Ceylon Health Traders','Amani Fernando','0112765432','hello@ceylonhealth.lk','Nugegoda, Sri Lanka','active');

INSERT INTO medicines (sku,name,generic_name,category_id,supplier_id,manufacturer,description,image_url,batch_no,cost_price,price,stock,reorder_level,expiry_date,status) VALUES
('MED-1001','Paracetamol 500mg','Paracetamol',1,1,'Ceylon Pharma','Common OTC pain and fever medicine available for pharmacy retail.','https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=900&q=80','BCH-1001',3.50,8.00,220,40,'2027-11-30','active'),
('MED-1002','Vitamin C 1000mg','Ascorbic Acid',2,3,'Wellness Lanka','Vitamin supplement product for general wellness category.','https://images.unsplash.com/photo-1550572017-edd951b55104?auto=format&fit=crop&w=900&q=80','BCH-1002',22.00,45.00,95,20,'2027-08-15','active'),
('MED-1003','Digital Thermometer','Thermometer',5,2,'MediTech','Digital fever thermometer for home and pharmacy use.','https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?auto=format&fit=crop&w=900&q=80','DEV-9012',850.00,1450.00,18,8,'2029-01-01','active'),
('MED-1004','ORS Sachet','Oral Rehydration Salts',1,1,'Healthline','Oral rehydration sachet for dehydration support.','https://images.unsplash.com/photo-1576602976047-174e57a47881?auto=format&fit=crop&w=900&q=80','ORS-9911',35.00,65.00,160,30,'2027-04-20','active'),
('MED-1005','Baby Lotion 200ml','Baby Care Lotion',4,3,'BabySoft','Gentle baby lotion product for baby care shelves.','https://images.unsplash.com/photo-1515488042361-ee00e0ddd4e4?auto=format&fit=crop&w=900&q=80','BB-7410',390.00,720.00,33,10,'2028-02-10','active'),
('MED-1006','Women Wellness Pack','Personal Care',3,3,'CarePlus','Women personal care pack suitable for retail pharmacy category.','https://images.unsplash.com/photo-1598440947619-2c35fc9aa908?auto=format&fit=crop&w=900&q=80','WW-7781',520.00,980.00,27,12,'2028-09-18','active'),
('MED-1007','Cough Syrup 100ml','Cough Syrup',6,2,'MediCare','Prescription counter medicine item managed through stock alerts.','https://images.unsplash.com/photo-1603398938378-e54eab446dde?auto=format&fit=crop&w=900&q=80','RX-1190',210.00,380.00,8,15,'2026-12-28','active'),
('MED-1008','Blood Pressure Monitor','BP Monitor',5,2,'MediTech','Digital blood pressure monitor for pharmacy equipment sales.','https://images.unsplash.com/photo-1631815588090-d4bfec5b1ccb?auto=format&fit=crop&w=900&q=80','DEV-5511',5800.00,8450.00,7,5,'2029-06-10','active');

INSERT INTO orders (invoice_no,customer_id,customer_name,customer_phone,customer_address,subtotal,discount,tax,total,status,payment_status,payment_method,created_by,created_at) VALUES
('INV-20260527-001',3,'Demo Customer','0775556677','Kandy Road, Kegalle',160.00,0.00,0.00,160.00,'completed','paid','Cash',2,DATE_SUB(NOW(), INTERVAL 2 DAY)),
('INV-20260527-002',NULL,'Walk-in Customer','0770000000','Kegalle',1450.00,50.00,0.00,1400.00,'completed','paid','Cash',2,DATE_SUB(NOW(), INTERVAL 1 DAY));

INSERT INTO order_items (order_id,medicine_id,medicine_name,qty,price,total) VALUES
(1,1,'Paracetamol 500mg',20,8.00,160.00),
(2,3,'Digital Thermometer',1,1450.00,1450.00);

INSERT INTO prescriptions (user_id,customer_name,phone,note,file_path,status,created_at) VALUES
(3,'Demo Customer','0775556677','Sample prescription for review.','uploads/prescriptions/sample-prescription.pdf','pending',NOW());

INSERT INTO stock_movements (medicine_id,type,qty,reference,created_by) VALUES
(1,'out',20,'INV-20260527-001',2),
(3,'out',1,'INV-20260527-002',2),
(7,'in',20,'Initial stock update',1);
