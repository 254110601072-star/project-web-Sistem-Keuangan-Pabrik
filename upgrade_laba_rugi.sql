-- Jalankan sekali pada database original_plavon_pvc yang sudah ada.
CREATE TABLE IF NOT EXISTS financial_transactions (
 id BIGINT AUTO_INCREMENT PRIMARY KEY,
 transaction_date DATE NOT NULL,
 transaction_type ENUM('income','expense') NOT NULL,
 category ENUM('Penjualan','Biaya Produksi','Biaya Operasional','Pendapatan Lain') NOT NULL,
 description VARCHAR(255) NOT NULL,
 amount DECIMAL(18,2) NOT NULL,
 created_by INT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_financial_created_by FOREIGN KEY(created_by) REFERENCES users(id),
 INDEX idx_financial_date_type (transaction_date, transaction_type),
 INDEX idx_financial_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
