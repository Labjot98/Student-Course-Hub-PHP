DROP DATABASE IF EXISTS student_course_hub;
CREATE DATABASE student_course_hub;
USE student_course_hub;

-- Drop tables in reverse dependency order
DROP TABLE IF EXISTS InterestedStudents;
DROP TABLE IF EXISTS ProgrammeModules;
DROP TABLE IF EXISTS Programmes;
DROP TABLE IF EXISTS Modules;
DROP TABLE IF EXISTS Staff;
DROP TABLE IF EXISTS Levels;

-- Recreate schema
CREATE TABLE Levels (
    LevelID INTEGER PRIMARY KEY,
    LevelName TEXT NOT NULL
);

CREATE TABLE Staff (
    StaffID INTEGER PRIMARY KEY,
    Name TEXT NOT NULL
);

CREATE TABLE Modules (
    ModuleID INTEGER PRIMARY KEY,
    ModuleName TEXT NOT NULL,
    ModuleLeaderID INTEGER,
    Description TEXT,
    Image TEXT,
    FOREIGN KEY (ModuleLeaderID) REFERENCES Staff(StaffID)
);

CREATE TABLE Programmes (
    ProgrammeID INTEGER PRIMARY KEY AUTO_INCREMENT,
    ProgrammeName TEXT NOT NULL,
    LevelID INTEGER,
    ProgrammeLeaderID INTEGER,
    Description TEXT,
    DetailedDescription TEXT,
    Image TEXT,
    FOREIGN KEY (LevelID) REFERENCES Levels(LevelID),
    FOREIGN KEY (ProgrammeLeaderID) REFERENCES Staff(StaffID)
);

CREATE TABLE ProgrammeModules (
    ProgrammeModuleID INTEGER PRIMARY KEY AUTO_INCREMENT,
    ProgrammeID INTEGER,
    ModuleID INTEGER,
    Year INTEGER,
    FOREIGN KEY (ProgrammeID) REFERENCES Programmes(ProgrammeID),
    FOREIGN KEY (ModuleID) REFERENCES Modules(ModuleID)
);

CREATE TABLE InterestedStudents (
    InterestID INT AUTO_INCREMENT PRIMARY KEY,
    ProgrammeID INT NOT NULL,
    StudentName VARCHAR(100) NOT NULL,
    Email VARCHAR(255) NOT NULL,
    RegisteredAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ProgrammeID) REFERENCES Programmes(ProgrammeID) ON DELETE CASCADE
);

-- Seed data
-- Levels
INSERT INTO Levels (LevelID, LevelName) VALUES
(1, 'Undergraduate'),
(2, 'Postgraduate');

-- Staff
INSERT INTO Staff (StaffID, Name) VALUES
(1, 'Dr. Alice Johnson'), (2, 'Dr. Brian Lee'), (3, 'Dr. Carol White'), (4, 'Dr. David Green'),
(5, 'Dr. Emma Scott'), (6, 'Dr. Frank Moore'), (7, 'Dr. Grace Adams'), (8, 'Dr. Henry Clark'),
(9, 'Dr. Irene Hall'), (10, 'Dr. James Wright'),
(11, 'Dr. Sophia Miller'), (12, 'Dr. Benjamin Carter'), (13, 'Dr. Chloe Thompson'), (14, 'Dr. Daniel Robinson'),
(15, 'Dr. Emily Davis'), (16, 'Dr. Nathan Hughes'), (17, 'Dr. Olivia Martin'), (18, 'Dr. Samuel Anderson'),
(19, 'Dr. Victoria Hall'), (20, 'Dr. William Scott');

-- Modules
INSERT INTO Modules (ModuleID, ModuleName, ModuleLeaderID, Description) VALUES
(1, 'Introduction to Programming', 1, 'Covers the fundamentals of programming using Python and Java.'),
(2, 'Mathematics for Computer Science', 2, 'Teaches discrete mathematics, linear algebra, and probability theory.'),
(3, 'Computer Systems & Architecture', 3, 'Explores CPU design, memory management, and assembly language.'),
(4, 'Databases', 4, 'Covers SQL, relational database design, and NoSQL systems.'),
(5, 'Software Engineering', 5, 'Focuses on agile development, design patterns, and project management.'),
(6, 'Algorithms & Data Structures', 6, 'Examines sorting, searching, graphs, and complexity analysis.'),
(7, 'Cyber Security Fundamentals', 7, 'Provides an introduction to network security, cryptography, and vulnerabilities.'),
(8, 'Artificial Intelligence', 8, 'Introduces AI concepts such as neural networks, expert systems, and robotics.'),
(9, 'Machine Learning', 9, 'Explores supervised and unsupervised learning, including decision trees and clustering.'),
(10, 'Ethical Hacking', 10, 'Covers penetration testing, security assessments, and cybersecurity laws.'),
(11, 'Computer Networks', 1, 'Teaches TCP/IP, network layers, and wireless communication.'),
(12, 'Software Testing & Quality Assurance', 2, 'Focuses on automated testing, debugging, and code reliability.'),
(13, 'Embedded Systems', 3, 'Examines microcontrollers, real-time OS, and IoT applications.'),
(14, 'Human-Computer Interaction', 4, 'Studies UI/UX design, usability testing, and accessibility.'),
(15, 'Blockchain Technologies', 5, 'Covers distributed ledgers, consensus mechanisms, and smart contracts.'),
(16, 'Cloud Computing', 6, 'Introduces cloud services, virtualization, and distributed systems.'),
(17, 'Digital Forensics', 7, 'Teaches forensic investigation techniques for cybercrime.'),
(18, 'Final Year Project', 8, 'A major independent project where students develop a software solution.'),
(19, 'Advanced Machine Learning', 11, 'Covers deep learning, reinforcement learning, and cutting-edge AI techniques.'),
(20, 'Cyber Threat Intelligence', 12, 'Focuses on cybersecurity risk analysis, malware detection, and threat mitigation.'),
(21, 'Big Data Analytics', 13, 'Explores data mining, distributed computing, and AI-driven insights.'),
(22, 'Cloud & Edge Computing', 14, 'Examines scalable cloud platforms, serverless computing, and edge networks.'),
(23, 'Blockchain & Cryptography', 15, 'Covers decentralized applications, consensus algorithms, and security measures.'),
(24, 'AI Ethics & Society', 16, 'Analyzes ethical dilemmas in AI, fairness, bias, and regulatory considerations.'),
(25, 'Quantum Computing', 17, 'Introduces quantum algorithms, qubits, and cryptographic applications.'),
(26, 'Cybersecurity Law & Policy', 18, 'Explores digital privacy, GDPR, and international cyber law.'),
(27, 'Neural Networks & Deep Learning', 19, 'Delves into convolutional networks, GANs, and AI advancements.'),
(28, 'Human-AI Interaction', 20, 'Studies AI usability, NLP systems, and social robotics.'),
(29, 'Autonomous Systems', 11, 'Focuses on self-driving technology, robotics, and intelligent agents.'),
(30, 'Digital Forensics & Incident Response', 12, 'Teaches forensic analysis, evidence gathering, and threat mitigation.'),
(31, 'Postgraduate Dissertation', 13, 'A major research project where students explore advanced topics in computing.');

-- Programmes
INSERT INTO Programmes (ProgrammeName, LevelID, ProgrammeLeaderID, Description, DetailedDescription, Image) VALUES
('BSc Computer Science', 1, 1, 'A broad computer science degree covering programming, AI, cybersecurity, and software engineering.', 'The BSc Computer Science course develops programming, software development, and problem-solving skills. It covers key areas like data structures, algorithms, and computer systems, with hands-on learning. Students will gain a understanding of computer architecture and databases, which provides a foundation for tackling real-world challenges.', 'https://images.pexels.com/photos/3861958/pexels-photo-3861958.jpeg?auto=compress&cs=tinysrgb&w=600'),
('BSc Software Engineering', 1, 2, 'A specialized degree focusing on the development and lifecycle of software applications.', 'The BSc Software Engineering course equips students with the knowledge and skills to design, build, and maintain software systems. It focuses on software development practices, coding methodologies, and testing. The course emphasizes both theoretical concepts and practical applications in programming, enabling students to develop software solutions.', 'https://images.pexels.com/photos/7988113/pexels-photo-7988113.jpeg?auto=compress&cs=tinysrgb&w=600'),
('BSc Artificial Intelligence', 1, 3, 'Focuses on machine learning, deep learning, and AI applications.', 'The BSc Artificial Intelligence course explores the fundamentals of AI, machine learning, and data science, focusing on designing intelligent systems and applications. Students will learn to create algorithms for automated decision-making, analyze large datasets, and implement AI technologies to solve real-world problems in various industries.', 'https://images.pexels.com/photos/3913031/pexels-photo-3913031.jpeg?auto=compress&cs=tinysrgb&w=600'),
('BSc Cyber Security', 1, 4, 'Explores network security, ethical hacking, and digital forensics.', 'The BSc Cyber Security course focuses on protecting computer systems and networks from cyber threats. It covers topics like network security, cryptography, ethical hacking, and digital forensics. Students will acquire the skills to prevent cyber attacks and implement security protocols, preparing them for roles in safeguarding digital infrastructures.', 'https://images.pexels.com/photos/1181354/pexels-photo-1181354.jpeg?auto=compress&cs=tinysrgb&w=600'),
('BSc Data Science', 1, 5, 'Covers big data, machine learning, and statistical computing.', 'The BSc Data Science course teaches students how to gather, analyze, and interpret datasets to uncover actionable insights. It covers key areas such as machine learning, statistical analysis, and data visualization. Students will gain expertise in predictive modeling and business intelligence, enabling them to solve problems in like finance and healthcare.', 'https://images.pexels.com/photos/577210/pexels-photo-577210.jpeg?auto=compress&cs=tinysrgb&w=600'),
('MSc Machine Learning', 2, 11, 'A postgraduate degree focusing on deep learning, AI ethics, and neural networks.', 'The MSc Machine Learning course provides advanced knowledge in machine learning algorithms, data modeling, and artificial intelligence. It focuses on deep learning, and neural networks. Students will engage with challenges and develop data-driven solutions, preparing them for leadership roles in the AI and technology industries.', 'https://images.pexels.com/photos/4389986/pexels-photo-4389986.jpeg?auto=compress&cs=tinysrgb&w=600'),
('MSc Cyber Security', 2, 12, 'A specialized programme covering digital forensics, cyber threat intelligence, and security policy.','The MSc Cyber Security course covers digital forensics, cyber threat intelligence, and secure software development. Students will learn to assess vulnerabilities, design secure systems, and apply ethical hacking techniques, preparing them for high-level cybersecurity roles to protect digital infrastructures.', 'https://images.pexels.com/photos/1181336/pexels-photo-1181336.jpeg?auto=compress&cs=tinysrgb&w=600'),
('MSc Data Science', 2, 13, 'Focuses on big data analytics, cloud computing, and AI-driven insights.','The MSc Data Science course offers an advanced curriculum in data analysis, machine learning, and predictive analytics. Students will explore big data technologies and AI tools to solve complex problems in business and research. The course emphasizes hands-on experience with data mining and statistical methods for data-driven decision-making.', 'https://images.pexels.com/photos/3913021/pexels-photo-3913021.jpeg?auto=compress&cs=tinysrgb&w=600'),
('MSc Artificial Intelligence', 2, 14, 'Explores autonomous systems, AI ethics, and deep learning technologies.','The MSc Artificial Intelligence course explores cutting-edge AI technologies and their applications in fields such as robotics and autonomous systems. Students will learn to design AI-driven solutions, create intelligent systems, and understand the ethical implications of AI, preparing them for high-demand careers in the field.', 'https://images.pexels.com/photos/8728556/pexels-photo-8728556.jpeg?auto=compress&cs=tinysrgb&w=600'),
('MSc Software Engineering', 2, 15, 'Emphasizes software design, blockchain applications, and cutting-edge methodologies.','The MSc Software Engineering course focuses on advanced software design principles, including agile methodologies and blockchain technologies. Students will learn to manage software development projects and build scalable software systems, preparing them to lead teams and contribute to the tech industry innovations.', 'https://images.pexels.com/photos/7988747/pexels-photo-7988747.jpeg?auto=compress&cs=tinysrgb&w=600');

-- ProgrammeModules (using ProgrammeID from AUTO_INCREMENT)
INSERT INTO ProgrammeModules (ProgrammeID, ModuleID, Year) VALUES
-- Shared Year 1 (All UG Programmes)
(1, 1, 1), (1, 2, 1), (1, 3, 1), (1, 4, 1),
(2, 1, 1), (2, 2, 1), (2, 3, 1), (2, 4, 1),
(3, 1, 1), (3, 2, 1), (3, 3, 1), (3, 4, 1),
(4, 1, 1), (4, 2, 1), (4, 3, 1), (4, 4, 1),
(5, 1, 1), (5, 2, 1), (5, 3, 1), (5, 4, 1),
-- Year 2 (Increasing Specialization)
(1, 5, 2), (1, 6, 2), (1, 7, 2), (1, 8, 2), -- BSc Computer Science
(2, 5, 2), (2, 6, 2), (2, 12, 2), (2, 14, 2), -- BSc Software Engineering
(3, 5, 2), (3, 9, 2), (3, 8, 2), (3, 10, 2), -- BSc Artificial Intelligence
(4, 7, 2), (4, 10, 2), (4, 11, 2), (4, 17, 2), -- BSc Cyber Security
(5, 5, 2), (5, 6, 2), (5, 9, 2), (5, 16, 2), -- BSc Data Science
-- Year 3 (Advanced Topics & Final Year Project with fixes)
(1, 11, 3), (1, 13, 3), (1, 15, 3), (1, 18, 3), -- BSc Computer Science
(2, 13, 3), (2, 15, 3), (2, 16, 3), (2, 18, 3), -- BSc Software Engineering (replaced 12, 14 with 13, 15)
(3, 13, 3), (3, 15, 3), (3, 16, 3), (3, 18, 3), -- BSc Artificial Intelligence (replaced 8, 9 with 13, 16)
(4, 15, 3), (4, 16, 3), (4, 17, 3), (4, 18, 3), -- BSc Cyber Security (replaced 10, 11 with 15, 16; kept 17)
(5, 9, 3), (5, 14, 3), (5, 16, 3), (5, 18, 3), -- BSc Data Science
-- Postgraduate (unchanged)
(6, 19, 1), (6, 24, 1), (6, 27, 1), (6, 29, 1), (6, 31, 1), -- MSc Machine Learning
(7, 20, 1), (7, 26, 1), (7, 30, 1), (7, 23, 1), (7, 31, 1), -- MSc Cyber Security
(8, 21, 1), (8, 22, 1), (8, 27, 1), (8, 28, 1), (8, 31, 1), -- MSc Data Science
(9, 19, 1), (9, 24, 1), (9, 28, 1), (9, 29, 1), (9, 31, 1), -- MSc Artificial Intelligence
(10, 23, 1), (10, 22, 1), (10, 25, 1), (10, 26, 1), (10, 31, 1); -- MSc Software Engineering

-- InterestedStudents (sample data)
INSERT INTO InterestedStudents (ProgrammeID, StudentName, Email) VALUES
(1, 'John Doe', 'john.doe@example.com'), -- BSc Computer Science
(4, 'Jane Smith', 'jane.smith@example.com'), -- BSc Cyber Security
(6, 'Alex Brown', 'alex.brown@example.com'), -- MSc Machine Learning
(9, 'Priya Patel', 'priya.patel@example.com'); -- MSc Artificial Intelligence
