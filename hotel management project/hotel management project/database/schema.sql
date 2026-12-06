CREATE DATABASE IF NOT EXISTS hotel_landmark
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hotel_landmark;

CREATE TABLE IF NOT EXISTS rooms (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  room_type VARCHAR(80) NOT NULL UNIQUE,
  is_active BOOLEAN NOT NULL DEFAULT TRUE,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS bookings (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  room_id BIGINT UNSIGNED NOT NULL,
  guest_name VARCHAR(100) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  guest_count TINYINT UNSIGNED NOT NULL,
  check_in DATE NOT NULL,
  check_out DATE NOT NULL,
  nightly_rate DECIMAL(10,2) NOT NULL,
  status ENUM('pending', 'confirmed', 'cancelled') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_bookings_room FOREIGN KEY (room_id) REFERENCES rooms(id),
  CONSTRAINT chk_guest_count CHECK (guest_count BETWEEN 1 AND 8),
  CONSTRAINT chk_booking_dates CHECK (check_out > check_in),
  INDEX idx_booking_availability (room_id, status, check_in, check_out)
) ENGINE=InnoDB;

INSERT IGNORE INTO rooms (room_type) VALUES
  ('Single Room'),
  ('Deluxe Room'),
  ('Junior Suite'),
  ('Family Suite');
