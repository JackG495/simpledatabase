-- Blueprint for the classes table.
-- Run this once on a new database to create the table.

CREATE TABLE classes (
  class_id INT AUTO_INCREMENT PRIMARY KEY,
  class_code VARCHAR(20) UNIQUE,
  class_name VARCHAR(100) NOT NULL,
  class_description VARCHAR(500),
  year_completed SMALLINT NOT NULL,
  semester_completed TINYINT NOT NULL
);