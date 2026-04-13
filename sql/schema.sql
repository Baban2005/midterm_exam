-- nurses table
CREATE TABLE Nurses (
    nurse_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    contact_number VARCHAR(50)
);

-- students table
CREATE TABLE Students (
    student_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    grade_level VARCHAR(50)
);

-- visits table
CREATE TABLE Visits (
    visit_id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT,
    nurse_id INT,
    visit_date DATETIME,
    symptoms TEXT,
    FOREIGN KEY (student_id) REFERENCES Students(student_id) ON DELETE CASCADE,
    FOREIGN KEY (nurse_id) REFERENCES Nurses(nurse_id) ON DELETE SET NULL
);

-- medicines table
CREATE TABLE Medicines (
    medicine_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    stock_quantity INT DEFAULT 0
);

-- treatments table
CREATE TABLE Treatments (
    treatment_id INT PRIMARY KEY AUTO_INCREMENT,
    visit_id INT,
    medicine_id INT,
    dosage VARCHAR(255),
    FOREIGN KEY (visit_id) REFERENCES Visits(visit_id) ON DELETE CASCADE,
    FOREIGN KEY (medicine_id) REFERENCES Medicines(medicine_id) ON DELETE CASCADE
);

-- records

-- nurses
INSERT INTO Nurses (name, contact_number) VALUES
('Joy Joyner', '555-0101'),
('Mark Florence', '555-0102');

-- students
INSERT INTO Students (name, grade_level) VALUES
('Alice Johnson', '10th Grade'),
('Bob Brown', '11th Grade'),
('Charlie Davis', '9th Grade');

-- medicines
INSERT INTO Medicines (name, stock_quantity) VALUES
('Ibuprofen', 500),
('Paracetamol', 400),
('Cough Syrup', 50);

-- visits
INSERT INTO Visits (student_id, nurse_id, visit_date, symptoms) VALUES
(1, 1, '2026-04-10 09:30:00', 'Headache and minor fever'),
(2, 2, '2026-04-10 11:15:00', 'Stomach ache'),
(3, 1, '2026-04-10 14:00:00', 'Sore throat and cough');

-- treatments
INSERT INTO Treatments (visit_id, medicine_id, dosage) VALUES
(1, 1, '400mg every 6 hours'),
(1, 2, '500mg as needed for fever'),
(3, 3, '10ml three times a day'),
(2, 2, '500mg Paracetamol for pain relief');

INSERT INTO Students (name, grade_level) VALUES
('Emily Chen', '9th Grade'),
('Frank Castle', '10th Grade'),
('Gina Linetti', '11th Grade');

INSERT INTO Visits (student_id, nurse_id, visit_date, symptoms) VALUES
((SELECT student_id FROM Students WHERE name='Emily Chen'), 1, '2026-04-11 09:00:00', 'Seasonal allergies'),
((SELECT student_id FROM Students WHERE name='Frank Castle'), 2, '2026-04-11 10:30:00', 'Sprained ankle'),
((SELECT student_id FROM Students WHERE name='Gina Linetti'), 1, '2026-04-11 13:15:00', 'Severe migraine');

INSERT INTO Treatments (visit_id, medicine_id, dosage) VALUES
((SELECT visit_id FROM Visits WHERE symptoms='Seasonal allergies'), 3, '10ml daily'),
((SELECT visit_id FROM Visits WHERE symptoms='Sprained ankle'), 1, '400mg Ibuprofen for swelling'),
((SELECT visit_id FROM Visits WHERE symptoms='Severe migraine'), 2, '500mg Paracetamol');
