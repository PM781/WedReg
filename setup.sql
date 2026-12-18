-- Import this into an empty database using phpMyAdmin

CREATE TABLE wedding_functions (
  id VARCHAR(20) PRIMARY KEY,
  name VARCHAR(50) NOT NULL,
  starts_at DATETIME NOT NULL,
  place VARCHAR(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE guests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  phone CHAR(10) NOT NULL UNIQUE,
  email VARCHAR(100) NOT NULL,
  side VARCHAR(10) NOT NULL,
  people INT NOT NULL,
  food VARCHAR(10) NOT NULL,
  arrival DATE NULL,
  message VARCHAR(200) NOT NULL DEFAULT '',
  registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 AUTO_INCREMENT=101;


CREATE TABLE guest_functions (
  guest_id INT NOT NULL,
  function_id VARCHAR(20) NOT NULL,
  PRIMARY KEY (guest_id, function_id),
  FOREIGN KEY (guest_id) REFERENCES guests(id) ON DELETE CASCADE,
  FOREIGN KEY (function_id) REFERENCES wedding_functions(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO wedding_functions (id, name, starts_at, place) VALUES
('haldi', 'Haldi', '2027-02-12 10:00:00', 'Courtyard'),
('mehendi', 'Mehendi', '2027-02-12 16:00:00', 'Lawn'),
('sangeet', 'Sangeet', '2027-02-13 19:00:00', 'Main hall'),
('wedding', 'Wedding', '2027-02-14 09:30:00', 'Mantapa'),
('reception', 'Reception', '2027-02-14 19:00:00', 'Main hall');
