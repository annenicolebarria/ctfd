-- Create contracts table for tracking issued contracts
CREATE TABLE IF NOT EXISTS contracts (
    contractId INT AUTO_INCREMENT PRIMARY KEY,
    reservationId INT NOT NULL,
    contractNumber VARCHAR(50) UNIQUE NOT NULL,
    issuedBy INT NOT NULL,
    issuedDate DATETIME NOT NULL,
    status ENUM('Active', 'Cancelled', 'Void') DEFAULT 'Active',
    createdAt DATETIME DEFAULT CURRENT_TIMESTAMP,
    updatedAt DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (reservationId) REFERENCES reservations(reservationId) ON DELETE CASCADE,
    FOREIGN KEY (issuedBy) REFERENCES user(userId) ON DELETE RESTRICT,
    INDEX idx_reservation (reservationId),
    INDEX idx_contract_number (contractNumber),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

