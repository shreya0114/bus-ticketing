-- Dummy data for bus_system
-- Password hash is for plain text "password"

INSERT INTO places (place_name) VALUES
('Kathmandu'),
('Pokhara'),
('Chitwan'),
('Butwal');

INSERT INTO buses (bus_number, bus_name, total_seats, type) VALUES
('BA 1 KHA 1234', 'Sajha Yatayat', 32, 'Deluxe'),
('GA 2 KHA 5678', 'Mountain Express', 28, 'AC');

INSERT INTO routes (origin_id, destination_id, bus_id, departure_time, price, duration, route_date) VALUES
(1, 2, 1, '07:30:00', 1200.00, '6', '2026-03-15'),
(2, 1, 2, '16:00:00', 1300.00, '6', '2026-03-20'),
(1, 3, 1, '08:15:00', 900.00, '4', '2026-03-22');

INSERT INTO users (fullname, email, phone, password) VALUES
('Asha Shrestha', 'asha@example.com', '9800000001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Rajan Karki', 'rajan@example.com', '9800000002', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

INSERT INTO bookings (user_id, route_id, seat_numbers, booking_date, journey_date, total_price, status, passenger_name, passenger_age, passenger_gender, passenger_mobile, boarding_point) VALUES
(1, 1, '1A,1B', '2026-02-05', '2026-03-15', 2400.00, 'Confirmed', 'Asha Shrestha', 28, 'Female', '9800000001', 'Gongabu Bus Park'),
(2, 2, '2A', '2026-02-06', '2026-03-20', 1300.00, 'Refund Requested', 'Rajan Karki', 31, 'Male', '9800000002', 'Pokhara Tourist Bus Park'),
(1, 3, '3C', '2026-02-07', '2026-03-22', 900.00, 'Refunded', 'Asha Shrestha', 28, 'Female', '9800000001', 'Kalanki');

INSERT INTO refunds (booking_id, user_id, reason, status, requested_at) VALUES
(2, 2, 'Change of plans', 'Pending', NOW());
