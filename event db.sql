use event_platform;
-- 1. Users Table (Needed to store organizers and attendees)
CREATE TABLE users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('host', 'attendee') DEFAULT 'attendee',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
show tables;


-- 2. Events Table (Your Schema converted to MySQL)
CREATE TABLE events (
  id INT(11) AUTO_INCREMENT PRIMARY KEY,
  organizer_id INT(11) NOT NULL,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  venue VARCHAR(255),
  event_date DATE,
  event_time VARCHAR(50),
  ticket_price DECIMAL(10, 2) DEFAULT 0.00,
  total_tickets INT(11) DEFAULT 100,
  tickets_sold INT(11) DEFAULT 0,
  image_url VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (organizer_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Indexes for faster searching
CREATE INDEX idx_events_organizer ON events(organizer_id);
CREATE INDEX idx_events_date ON events(event_date);

-- 3. Insert a default Host user (Organizer)
-- Password: admin123
INSERT INTO users (name, email, password, role) 
VALUES ('Admin Host', 'admin@event.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'host');

select * from users;
select * from events;
-- Get all upcoming events and calculate available tickets
SELECT id, title, venue, event_date, ticket_price, 
       (total_tickets - tickets_sold) as tickets_available 
FROM events 
WHERE event_date >= CURDATE();
SELECT total_tickets, tickets_sold FROM events WHERE id = 1;
