-- این جدول مستقل از آزمون /9exam1 است تا سفارش‌ها و نمره‌های دو آزمون با هم قاطی نشوند.
CREATE TABLE IF NOT EXISTS exam_orders_8exam1 (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    full_name VARCHAR(150) NOT NULL,
    mobile VARCHAR(20) NOT NULL,
    student_number VARCHAR(40) NOT NULL,
    amount_rial BIGINT UNSIGNED NOT NULL DEFAULT 0,
    payment_status VARCHAR(20) NOT NULL DEFAULT 'pending',
    track_id VARCHAR(100) DEFAULT NULL,
    score INT DEFAULT NULL,
    answers_data LONGTEXT DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    paid_at DATETIME DEFAULT NULL,
    completed_at DATETIME DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_8exam1_track_id (track_id),
    KEY idx_8exam1_student_number (student_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
