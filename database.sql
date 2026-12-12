-- Online Bus Booking System: part 1 (users, buses, seats, routes, trips)

DROP DATABASE IF EXISTS bus_booking;
CREATE DATABASE bus_booking;
USE bus_booking;

-- Everyone who logs in: passengers, admins and bus operators
CREATE TABLE users (
  user_id       INT AUTO_INCREMENT PRIMARY KEY,
  full_name     VARCHAR(100) NOT NULL,
  email         VARCHAR(150) NOT NULL UNIQUE,
  phone         VARCHAR(20),
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('passenger','administrator','operator') NOT NULL DEFAULT 'passenger'
);

-- A bus belongs to an operator (a row in users)
CREATE TABLE buses (
  bus_id       INT AUTO_INCREMENT PRIMARY KEY,
  operator_id  INT NOT NULL,
  plate_number VARCHAR(20) NOT NULL UNIQUE,
  bus_type     VARCHAR(30) NOT NULL DEFAULT 'Standard',
  capacity     INT NOT NULL,
  FOREIGN KEY (operator_id) REFERENCES users(user_id)
);

-- One row for every seat on every bus
CREATE TABLE seats (
  seat_id     INT AUTO_INCREMENT PRIMARY KEY,
  bus_id      INT NOT NULL,
  seat_number VARCHAR(5) NOT NULL,
  UNIQUE (bus_id, seat_number),
  FOREIGN KEY (bus_id) REFERENCES buses(bus_id)
);

-- Where a bus goes from and to
CREATE TABLE routes (
  route_id    INT AUTO_INCREMENT PRIMARY KEY,
  origin      VARCHAR(80) NOT NULL,
  destination VARCHAR(80) NOT NULL,
  UNIQUE (origin, destination)
);

-- One journey: a bus on a route at a time, with a price
CREATE TABLE trips (
  trip_id        INT AUTO_INCREMENT PRIMARY KEY,
  route_id       INT NOT NULL,
  bus_id         INT NOT NULL,
  departure_time DATETIME NOT NULL,
  arrival_time   DATETIME NOT NULL,
  fare           DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (route_id) REFERENCES routes(route_id),
  FOREIGN KEY (bus_id)   REFERENCES buses(bus_id)
);

-- ---------- Sample data ----------
-- Passwords: Admin123!  Operator123!  Passenger123!  (stored scrambled)
INSERT INTO users (full_name, email, phone, password_hash, role) VALUES
('Nana Anim Okoto', 'nanaanimokoto@gmail.com',  '0247514276', 'kakape1234', 'administrator'),
('Fosu Cecilia', 'tettehmathias1990@gmail.com',  '0542499551', 'kakape123', 'operator'),
('Erica Owusu Osei', 'ericaowusu@00.com',  '0245671912', 'erica1234', 'passenger');


INSERT INTO buses (operator_id, plate_number, bus_type, capacity) VALUES
(2, 'GR-1234-24', 'Standard', 12),
(2, 'AS-5678-24', 'VIP',      12),
(2, 'WR-9012-24', 'Standard', 12);

-- Give every bus seats numbered 1 to 12
INSERT INTO seats (bus_id, seat_number)
SELECT b.bus_id, n.num
FROM buses b
JOIN (SELECT 1 AS num UNION SELECT 2 UNION SELECT 3 UNION SELECT 4
      UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8
      UNION SELECT 9 UNION SELECT 10 UNION SELECT 11 UNION SELECT 12) n;

INSERT INTO routes (origin, destination) VALUES
('Accra',  'Kumasi'),
('Accra',  'Takoradi'),
('Kumasi', 'Tamale'),
('Accra',  'Cape Coast');

INSERT INTO trips (route_id, bus_id, departure_time, arrival_time, fare) VALUES
(1, 1, '2026-11-27 06:00:00', '2026-11-27 11:00:00', 120.00),
(1, 2, '2026-11-27 14:00:00', '2026-11-27 19:00:00', 150.00),
(1, 1, '2026-11-28 06:00:00', '2026-11-28 11:00:00', 120.00),
(2, 3, '2026-11-27 07:30:00', '2026-11-27 12:30:00', 110.00),
(3, 1, '2026-11-29 05:30:00', '2026-11-29 12:30:00', 180.00),
(4, 3, '2026-11-30 08:00:00', '2026-11-30 11:00:00',  70.00);

-- ---------- Part 2: bookings, seats held, payments, tickets ----------

-- A passenger's reservation on one trip.
-- "reference" is the short code printed on the e-ticket.
CREATE TABLE bookings (
  booking_id   INT AUTO_INCREMENT PRIMARY KEY,
  reference    VARCHAR(20) NOT NULL UNIQUE,
  user_id      INT NOT NULL,
  trip_id      INT NOT NULL,
  status       ENUM('pending','confirmed','cancelled','completed','expired','refunded')
               NOT NULL DEFAULT 'pending',
  total_amount DECIMAL(10,2) NOT NULL,
  created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(user_id),
  FOREIGN KEY (trip_id) REFERENCES trips(trip_id)
);

-- Which seats each booking holds, and who will sit in them.
-- The passenger name and age are filled in on the next page, so they may be empty at first.
CREATE TABLE booking_seats (
  booking_id     INT NOT NULL,
  seat_id        INT NOT NULL,
  trip_id        INT NOT NULL,
  passenger_name VARCHAR(100),
  passenger_age  INT,
  PRIMARY KEY (booking_id, seat_id),
  UNIQUE (trip_id, seat_id),
  FOREIGN KEY (booking_id) REFERENCES bookings(booking_id) ON DELETE CASCADE,
  FOREIGN KEY (seat_id)    REFERENCES seats(seat_id),
  FOREIGN KEY (trip_id)    REFERENCES trips(trip_id)
);

-- One row for every payment attempt (a failed payment can be tried again).
-- Card or phone details are NEVER stored, only a reference code.
CREATE TABLE payments (
  payment_id      INT AUTO_INCREMENT PRIMARY KEY,
  booking_id      INT NOT NULL,
  amount          DECIMAL(10,2) NOT NULL,
  method          VARCHAR(30) NOT NULL,
  status          ENUM('pending','successful','failed','refunded') NOT NULL DEFAULT 'pending',
  transaction_ref VARCHAR(60),
  created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (booking_id) REFERENCES bookings(booking_id)
);

-- The e-ticket: at most one per booking
CREATE TABLE tickets (
  ticket_id  INT AUTO_INCREMENT PRIMARY KEY,
  booking_id INT NOT NULL UNIQUE,
  issued_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (booking_id) REFERENCES bookings(booking_id)
);


-- Table to reset password
USE bus_booking;

CREATE TABLE password_resets (
reset_id INT AUTO_INCREMENT PRIMARY KEY,
user_id INT NOT NULL,
token_hash VARCHAR(64) NOT NULL,
expires_at DATETIME NOT NULL,
used TINYINT NOT NULL DEFAULT 0,
created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
CONSTRAINT fk_reset_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;