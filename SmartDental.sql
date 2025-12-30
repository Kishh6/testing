CREATE DATABASE SmartDental;
USE SmartDental;

CREATE TABLE Patients(
	patientID int PRIMARY KEY,
    fullName varchar(255),
    IC_number varchar(255),					
    phone_number varchar(255),	
    email varchar(255),
    address varchar(255),
    dateofBirth date,
    gender enum('Male', 'Female'),	
    RegisterDate date,
    password varchar(255)
);

CREATE TABLE Admin(
	adminID int PRIMARY KEY AUTO_INCREMENT,
    adminEmail varchar(255),
    password varchar(255)
);

CREATE TABLE Staff(
	staffID int PRIMARY KEY AUTO_INCREMENT,
    fullName varchar(255),
    role enum('Clerk', 'Dental Surgery Assistant', 'Dentist'),
    phone_number varchar(255),
    email varchar(255),
    specialization varchar(255)
) AUTO_INCREMENT = 101;
INSERT INTO Staff(fullName, role, phone_number, email, specialization)
	VALUES ('Muse', 'Clerk', '413-448 9745', 'muse@email.com', 'Human Resource'),
		   ('Liv', 'Dental Surgery Assistant', '413-535 4535', 'liv@email.com', 'General Dentistry Assistant'),
           ('Alya', 'Dental Surgery Assistant', '413-836 9456', 'alya@email.com', 'General Dentistry Assistant'),
           ('Rosh', 'Dentist', '413-867 4384', 'rosh@email.com', 'General Dentistry'),
           ('Nick', 'Dentist', '413-796 9385', 'nick@email.com', 'General Dentistry');
           
CREATE TABLE Service(
	serviceID int PRIMARY KEY AUTO_INCREMENT,
    serviceName varchar(255),
    descriptions text,
    duration int,
    defaultPrice decimal(10,2)
) AUTO_INCREMENT = 201;
INSERT INTO Service(serviceName, descriptions, duration, defaultPrice)
	VALUES 	('Tooth Extraction', 'Extrating damaged tooth that can take up to 1 hour', 60, 100.00),
			('Dental Fillings', 'Fillings decayed tooth that can take up to 1 hour', 60, 150.50),
            ('Scalling and Polishing', 'Teeth maintenance that can take up to 45 minutes', 45, 90.00),
            ('Teeth Whitening', 'Whitening stained teeth that can take up to 45 minutes', 45, 80.00),
            ('Dental Implants', 'Implant missing or damaged tooth that can take up to 1 hour', 60, 199.99);

CREATE TABLE Appointments(
	appointmentID int PRIMARY KEY AUTO_INCREMENT,
    patientID int,
    staffID int,
    serviceID int,
    appointmentDate date,
    appointmentTime time,
    status enum('confirmed','checked_in','in_progress','completed','cancelled'),
    notes text,
    FOREIGN KEY (patientID) REFERENCES Patients(patientID),
	FOREIGN KEY (staffID) REFERENCES Staff(staffID),
    FOREIGN KEY (serviceID) REFERENCES Service(serviceID)
) AUTO_INCREMENT = 301;

SELECT * FROM Patients;
SELECT * FROM Admin;
SELECT * FROM Staff;
SELECT * FROM Service;
SELECT * FROM Appointments;


