-- Optional guest setup persistence (original saved_builds design).
-- Import into the same database AFTER Velora.sql; do not reimport the original dump on a live DB.
CREATE TABLE IF NOT EXISTS saved_builds (
 id INT AUTO_INCREMENT PRIMARY KEY,
 session_key VARCHAR(128) NOT NULL,
 build_name VARCHAR(150) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS saved_build_items (
 id INT AUTO_INCREMENT PRIMARY KEY,
 build_id INT NOT NULL,
 component_type VARCHAR(50) NOT NULL,
 product_id INT NOT NULL,
 FOREIGN KEY (build_id) REFERENCES saved_builds(id) ON DELETE CASCADE,
 FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
