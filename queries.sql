CREATE DATABASE brac_parking;
USE brac_parking;

CREATE TABLE Users (
    user_id int not null,
    name varchar(100) not null,
    email varchar(150) not null,
    password_hash varchar(255) not null,
    role varchar(20) not null,
    status varchar(20),
    phone varchar(20),
    primary key (user_id)
);

CREATE TABLE Vehicles (
    vehicle_id int not null,
    user_id int not null,
    license_plate varchar(30) not null,
    model varchar(100),
    color varchar(30),
    primary key (vehicle_id),
    foreign key (user_id) references Users(user_id)
);

CREATE TABLE Parking_Zones (
    zone_id int not null,
    zone_name varchar(100) not null,
    capacity int not null,
    zone_type varchar(20) not null,
    primary key (zone_id),
    check (capacity >= 0)
);

CREATE TABLE Parking_Slots (
    slot_id int not null,
    zone_id int not null,
    slot_number varchar(20) not null,
    status varchar(20),
    primary key (slot_id),
    foreign key (zone_id) references Parking_Zones(zone_id)
);

CREATE TABLE Permits (
    permit_id int not null,
    vehicle_id int not null,
    permit_type varchar(50) not null,
    issue_date varchar(20) not null,
    expiry_date varchar(20) not null,
    status varchar(20),
    primary key (permit_id),
    foreign key (vehicle_id) references Vehicles(vehicle_id)
);

CREATE TABLE Reservations (
    reservation_id int not null,
    vehicle_id int not null,
    slot_id int not null,
    reservation_date varchar(20) not null,
    start_time varchar(20) not null,
    end_time varchar(20) not null,
    status varchar(20),
    primary key (reservation_id),
    foreign key (vehicle_id) references Vehicles(vehicle_id),
    foreign key (slot_id) references Parking_Slots(slot_id)
);

CREATE TABLE Parking_Records (
    record_id int not null,
    vehicle_id int not null,
    slot_id int not null,
    check_in varchar(30) not null,
    check_out varchar(30),
    fee int,
    payment_status varchar(20),
    primary key (record_id),
    foreign key (vehicle_id) references Vehicles(vehicle_id),
    foreign key (slot_id) references Parking_Slots(slot_id)
);

CREATE TABLE Fines (
    fine_id int not null,
    record_id int,
    vehicle_id int not null,
    violation_type varchar(100) not null,
    amount int not null,
    issue_date varchar(20) not null,
    payment_status varchar(20),
    primary key (fine_id),
    foreign key (record_id) references Parking_Records(record_id),
    foreign key (vehicle_id) references Vehicles(vehicle_id)
);

CREATE TABLE Payments (
    payment_id int not null,
    user_id int not null,
    record_id int,
    fine_id int,
    amount int not null,
    pay_method varchar(50) not null,
    receipt_no varchar(100) not null,
    payment_date varchar(30) not null,
    primary key (payment_id),
    foreign key (user_id) references Users(user_id),
    foreign key (record_id) references Parking_Records(record_id),
    foreign key (fine_id) references Fines(fine_id)
);

CREATE TABLE Notifications (
    noti_id int not null,
    user_id int not null,
    title varchar(200) not null,
    message varchar(500) not null,
    is_read int,
    primary key (noti_id),
    foreign key (user_id) references Users(user_id)
);

INSERT INTO Users VALUES
(1,'Rahim Uddin','rahim.uddin@g.bracu.ac.bd','Password123!','student','active','01712345678'),
(2,'Fatima Akter','fatima.akter@g.bracu.ac.bd','Password123!','student','active','01812345678'),
(3,'Dr. Kamal Hossain','kamal.hossain@bracu.ac.bd','Password123!','faculty','active','01912345678'),
(4,'Nasima Begum','nasima.begum@bracu.ac.bd','Password123!','staff','active','01612345678'),
(5,'Arif Rahman','arif.rahman@gmail.com','Password123!','visitor','active','01512345678'),
(6,'Admin User','admin@bracu.ac.bd','Password123!','admin','active','01412345678');

INSERT INTO Vehicles VALUES
(1,1,'DHAKA-KA-11-2234','Toyota Corolla 2019','White'),
(2,1,'DHAKA-GA-15-7890','Honda Dio Scooter','Black'),
(3,2,'DHAKA-KHA-22-5566','Suzuki Swift 2021','Silver'),
(4,3,'DHAKA-CHA-33-9988','Toyota Allion 2020','Blue'),
(5,3,'DHAKA-DA-44-1122','Honda CBR 150','Red'),
(6,4,'DHAKA-MA-55-3344','Nissan Sunny 2018','Grey'),
(7,5,'DHAKA-THA-66-5566','Hyundai i20 2022','White');

INSERT INTO Parking_Zones VALUES
(1,'Zone A Student Parking',30,'student'),
(2,'Zone B Faculty Parking',20,'faculty'),
(3,'Zone C VIP Parking',10,'vip'),
(4,'Zone D Visitor Parking',15,'visitor');

INSERT INTO Parking_Slots VALUES
(1,1,'A-01','available'),
(2,1,'A-02','available'),
(3,1,'A-03','occupied'),
(4,1,'A-04','available'),
(5,1,'A-05','reserved'),
(6,1,'A-06','available'),
(7,2,'B-01','available'),
(8,2,'B-02','occupied'),
(9,2,'B-03','available'),
(10,2,'B-04','available'),
(11,2,'B-05','maintenance'),
(12,3,'C-01','available'),
(13,3,'C-02','available'),
(14,3,'C-03','reserved'),
(15,3,'C-04','available'),
(16,4,'D-01','available'),
(17,4,'D-02','available'),
(18,4,'D-03','occupied'),
(19,4,'D-04','available'),
(20,4,'D-05','available');

INSERT INTO Permits VALUES
(1,1,'Semester','2026-01-15','2026-06-30','expired'),
(2,4,'Annual','2026-07-01','2027-06-30','active');

INSERT INTO Reservations VALUES
(1,3,5,'2026-08-20','14:00:00','17:00:00','active'),
(2,4,13,'2026-08-19','09:00:00','12:00:00','completed');

INSERT INTO Parking_Records VALUES
(1,1,3,'2026-08-20 10:30:00',NULL,NULL,'unpaid'),
(2,4,8,'2026-08-19 09:00:00','2026-08-19 12:00:00',90,'paid');

INSERT INTO Fines VALUES
(1,2,4,'Overtime Parking',200,'2026-08-19','unpaid');

INSERT INTO Payments VALUES
(1,3,2,NULL,90,'bKash','RCP-20260819-001','2026-08-19 12:15:00');

INSERT INTO Notifications VALUES
(1,2,'Reservation Confirmed','Your reservation for slot A-05 has been confirmed.',0),
(2,3,'Fine Issued','A fine of 200 BDT has been issued for overtime parking.',0),
(3,1,'Permit Expired','Your parking permit has expired. Please renew it.',1);
