CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 username VARCHAR(60) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 role ENUM('admin','karyawan') NOT NULL DEFAULT 'karyawan',
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE materials (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL UNIQUE,
 unit VARCHAR(30) NOT NULL DEFAULT 'Kg',
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 sort_order INT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE stock_reports (
 id BIGINT AUTO_INCREMENT PRIMARY KEY,
 report_date DATE NOT NULL,
 shift VARCHAR(30) NOT NULL,
 operator VARCHAR(120) NOT NULL,
 notes TEXT NULL,
 created_by INT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(created_by) REFERENCES users(id),
 INDEX(report_date,shift)
) ENGINE=InnoDB;

CREATE TABLE stock_report_items (
 id BIGINT AUTO_INCREMENT PRIMARY KEY,
 stock_report_id BIGINT NOT NULL,
 material_id INT NOT NULL,
 opening_stock DECIMAL(14,3) NOT NULL DEFAULT 0,
 usage_qty DECIMAL(14,3) NOT NULL DEFAULT 0,
 incoming_qty DECIMAL(14,3) NOT NULL DEFAULT 0,
 unit_price DECIMAL(16,2) NOT NULL DEFAULT 0,
 closing_stock DECIMAL(14,3) NOT NULL DEFAULT 0,
 purchase_value DECIMAL(18,2) NOT NULL DEFAULT 0,
 notes TEXT NULL,
 FOREIGN KEY(stock_report_id) REFERENCES stock_reports(id) ON DELETE CASCADE,
 FOREIGN KEY(material_id) REFERENCES materials(id),
 UNIQUE KEY unique_report_material(stock_report_id,material_id)
) ENGINE=InnoDB;

CREATE TABLE production_reports (
 id BIGINT AUTO_INCREMENT PRIMARY KEY,
 report_date DATE NOT NULL,
 shift VARCHAR(30) NOT NULL,
 operator VARCHAR(120) NOT NULL,
 production_sheets INT NOT NULL DEFAULT 0,
 total_cartons INT NOT NULL DEFAULT 0,
 total_meter DECIMAL(14,2) NOT NULL DEFAULT 0,
 total_bs DECIMAL(14,2) NOT NULL DEFAULT 0,
 sf_roll DECIMAL(12,2) NOT NULL DEFAULT 0,
 tape_pcs INT NOT NULL DEFAULT 0,
 list_roll INT NOT NULL DEFAULT 0,
 carton_used INT NOT NULL DEFAULT 0,
 attendance_notes TEXT NULL,
 notes TEXT NULL,
 created_by INT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(created_by) REFERENCES users(id),
 INDEX(report_date,shift)
) ENGINE=InnoDB;

CREATE TABLE production_details (
 id BIGINT AUTO_INCREMENT PRIMARY KEY,
 production_report_id BIGINT NOT NULL,
 product_type VARCHAR(60) NOT NULL,
 carton_qty INT NOT NULL DEFAULT 0,
 qty_per_carton DECIMAL(10,2) NOT NULL DEFAULT 0,
 total_meter DECIMAL(14,2) NOT NULL DEFAULT 0,
 hpp_per_meter DECIMAL(16,2) NOT NULL DEFAULT 0,
 value_total DECIMAL(18,2) NOT NULL DEFAULT 0,
 FOREIGN KEY(production_report_id) REFERENCES production_reports(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE production_materials (
 id BIGINT AUTO_INCREMENT PRIMARY KEY,
 production_report_id BIGINT NOT NULL,
 material_name VARCHAR(100) NOT NULL,
 quantity DECIMAL(14,3) NOT NULL DEFAULT 0,
 unit VARCHAR(30) NOT NULL,
 FOREIGN KEY(production_report_id) REFERENCES production_reports(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Password hash dibuat dengan password_hash() PHP.
INSERT INTO users(name,username,password,role) VALUES
('Administrator','admin','$2y$12$G9YpPqhI6X.pZDZiagfpIOGkKAdrx7pZ175Fsdp/mV1hVhCXyLj.6','admin'),
('Karyawan Contoh','karyawan','$2y$12$idSM3kw1Sqom/xebZJ5HKOP2qW6kh8LM2QM0F8h0hKfXTX//22FwC','karyawan');

INSERT INTO materials(name,unit,sort_order) VALUES
('CPE','Kg',1),('PE WAX','Kg',2),('PROCESSING','Kg',3),('STABILIZER','Kg',4),
('STEARIC ACID','Kg',5),('TITANIUM','Kg',6),('CALSIUM/CaCo','Kg',7),('RESIN','Kg',8),
('PIGMEN BROWN','Kg',9),('PIGMEN YELLOW','Kg',10),('PIGMEN BLACK','Kg',11),('PIGMEN BLUE','Kg',12),
('CYCLOHEXANOM','Kg',13),('CYC. LAMINET','Kg',14),('KARTON 2M ORI','Lembar',15),
('KARTON 3M ORI','Lembar',16),('KARTON 2M AUTO','Lembar',17),('KARTON 3M AUTO','Lembar',18),
('LAKBAN','Pcs',19),('STAMPING FOIL IMPORT/Bpk Horizon','Roll',20),
('STAMPING FOIL PT. PURA','Roll',21),('STAMPING FOIL LIST LP','Roll',22),
('LAMINET','Roll',23),('SF SINAR GLOBAL POLOS','Roll',24),
('SF SINAR GLOBAL MOTIF','Roll',25),('LIST SILVER/Gold','Roll',26),
('PIGMEN RED','Kg',27),('UBR ULTRA BLUE MARINE','Kg',28),
('CYCLOHEXANON / LEM','Kg',29),('LEM LAMINET','Kg',30),
('PE WAX SN - 9118','Kg',31),('PCA PROCESSING AID DD - 401','Kg',32),
('STABILIZER TF 513','Kg',33),('STEARIC ACID SA 1842','Kg',34),
('PVC RESIN','Kg',35),('PIGMEN BROWN 611','Kg',36),
('PIGMEN YELLOW 135','Kg',37),('PIGMEN BLACK 715','Kg',38);
