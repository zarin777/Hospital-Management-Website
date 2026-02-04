-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 24, 2023 at 04:58 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hospital`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `ID` int(100) NOT NULL,
  `Username` varchar(100) NOT NULL,
  `Password` varchar(100) NOT NULL,
  `Profile` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`ID`, `Username`, `Password`, `Profile`) VALUES
(1, 'admin', 'admin', 'login.jpeg'),
(2, 'Sumaiya', 'Sumaiya', 'sumaiya.jpeg'),
(4, 'Juthi', 'juthi', 'juthi.jpeg'),
(5, 'Meem', 'meem', 'sumaiya.jpeg'),
(7, 'ZarinT', 'PandaBear', 'cat.png');

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

CREATE TABLE `appointment` (
  `Appointment_No` int(10) NOT NULL,
  `Patient_ID` int(10) NOT NULL,
  `Doctor_ID` int(10) NOT NULL,
  `Time` int(10) NOT NULL,
  `Date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointment`
--

INSERT INTO `appointment` (`Appointment_No`, `Patient_ID`, `Doctor_ID`, `Time`, `Date`) VALUES
(1, 10, 30, 9, '2023-02-01'),
(2, 11, 31, 10, '2023-01-01'),
(3, 12, 32, 8, '2023-04-01'),
(4, 13, 33, 10, '2023-04-12'),
(5, 14, 34, 8, '2023-04-07');

-- --------------------------------------------------------

--
-- Table structure for table `bed`
--

CREATE TABLE `bed` (
  `Bed_No` int(11) NOT NULL,
  `Patient_ID` int(11) NOT NULL,
  `Rent` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bed`
--

INSERT INTO `bed` (`Bed_No`, `Patient_ID`, `Rent`) VALUES
(622, 12, 50000),
(623, 15, 60000),
(624, 14, 50000),
(625, 23, 80000),
(626, 24, 80000);

-- --------------------------------------------------------

--
-- Table structure for table `bill_pay_option`
--

CREATE TABLE `bill_pay_option` (
  `Bill_ID` int(10) NOT NULL,
  `Patient_ID` int(10) NOT NULL,
  `Total_Bill` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bill_pay_option`
--

INSERT INTO `bill_pay_option` (`Bill_ID`, `Patient_ID`, `Total_Bill`) VALUES
(20, 18, 30000),
(21, 19, 50000),
(22, 21, 55000),
(23, 24, 20000),
(24, 25, 45000);

-- --------------------------------------------------------

--
-- Table structure for table `diagnosis_lab`
--

CREATE TABLE `diagnosis_lab` (
  `Order_No` int(10) NOT NULL,
  `Patient_ID` int(10) NOT NULL,
  `Nurse_ID` int(10) NOT NULL,
  `Patient_Name` varchar(15) NOT NULL,
  `Diagnosis` varchar(15) NOT NULL,
  `Test` varchar(15) NOT NULL,
  `Test_Result` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `diagnosis_lab`
--

INSERT INTO `diagnosis_lab` (`Order_No`, `Patient_ID`, `Nurse_ID`, `Patient_Name`, `Diagnosis`, `Test`, `Test_Result`) VALUES
(601, 10, 1, 'Nowshin', '', '', ''),
(602, 11, 2, 'Mitu', '', '', ''),
(603, 12, 3, 'Robiul', '', '', ''),
(604, 14, 4, 'Aksha', '', '', ''),
(605, 15, 5, 'Shadman', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `doctor`
--

CREATE TABLE `doctor` (
  `Doctor_ID` int(10) NOT NULL,
  `Name` varchar(20) NOT NULL,
  `Mobile_No` varchar(15) NOT NULL,
  `Room_No` int(15) NOT NULL,
  `Address` varchar(20) NOT NULL,
  `Working_Day` varchar(20) NOT NULL,
  `Email` varchar(15) NOT NULL,
  `Specialization` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctor`
--

INSERT INTO `doctor` (`Doctor_ID`, `Name`, `Mobile_No`, `Room_No`, `Address`, `Working_Day`, `Email`, `Specialization`) VALUES
(30, 'Juthi', '019587654987', 501, 'Uttara', 'Sun-Thur', 'juthi@gmail.com', 'Medicine'),
(31, 'Sumaiya', '01631108245', 502, 'Bashundhara', 'Sun-Thur', 'sum@gmail.com', 'Medicine'),
(32, 'Anika', '019587654981', 503, 'Wari', 'sat-wed', 'anika@gmail.com', 'Medicine'),
(34, 'Meem', '019587654320', 504, 'Mirpur', 'Sun-Thur', 'meem@gmail.com', 'Endocrinologist'),
(36, 'Konok', '019507654521', 505, 'Narayanganj', 'Mon-Fri', 'konok@gmail.com', 'Endocrinologist'),
(40, 'Samia', '01866744047', 510, 'Uttara', 'Mon-Fri', 'samia@gmail.com', 'Endocrinologist'),
(41, 'Adham', '01866744086', 506, 'Khilgaon', 'sat-wed', 'adham@gmail.com', 'Medicine'),
(42, 'Sadia', '01631108893', 597, 'Bashundhara', 'sun-thur', 'sadia@gmail.com', 'Heart'),
(43, 'Monowara', '01866744040', 508, 'Narayanganj', 'Sun-Thur', 'mono@gmail.com', 'Medicine'),
(44, 'Jannat', '01631108895', 580, 'Uttara', 'mon-fri', 'jann@gmail.com', 'Endocrinologist');

-- --------------------------------------------------------

--
-- Table structure for table `doctor_resgistration`
--

CREATE TABLE `doctor_resgistration` (
  `Doctor_ID` int(10) NOT NULL,
  `Name` varchar(20) NOT NULL,
  `Mobile_No` varchar(15) NOT NULL,
  `Address` varchar(20) NOT NULL,
  `Email` varchar(20) NOT NULL,
  `Specialization` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctor_resgistration`
--

INSERT INTO `doctor_resgistration` (`Doctor_ID`, `Name`, `Mobile_No`, `Address`, `Email`, `Specialization`) VALUES
(30, 'Juthi', '019587654987', 'Uttara', 'juthi@gmail.com', 'Medicine'),
(31, 'Sumaiya', '01631108245', 'Bashundhara', 'sum@gmail.com', 'Medicine'),
(32, 'Anika', '019587654981', 'Wari', 'anika@gmail.com', 'Medicine'),
(33, 'Kabir', '01631108267', 'Khilgaon', 'kabir@gmail.com', 'Heart'),
(34, 'Meem', '019587654320', 'Mirpur', 'meem@gmail.com', 'Endocrinologist'),
(35, 'Rafiq', '01688389148', 'Bashundhara', 'rafiq@gmail.com', 'Medicine'),
(36, 'Konok', '019587654321', 'Narayanganj', 'konok@gmail.com', 'Endocrinologist'),
(37, 'Jobair', '01631108248', 'Khilgaon', 'jobair@gmail.com', 'Heart'),
(38, 'Lovely', '01783304108', 'Pirerbag', 'lovely@gmail.com', 'Endocrinologist'),
(39, 'Jeniya', '01628319708', 'Agargaon', 'jeniya@gmail.com', 'Medicine');

-- --------------------------------------------------------

--
-- Table structure for table `doctor_schedule`
--

CREATE TABLE `doctor_schedule` (
  `Doctor_ID` int(10) NOT NULL,
  `Doctor_Name` varchar(20) NOT NULL,
  `Cabin_No` int(10) NOT NULL,
  `Schedule_Add` int(10) DEFAULT NULL,
  `Time_Duration` int(10) DEFAULT NULL,
  `Appointment_No` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctor_schedule`
--

INSERT INTO `doctor_schedule` (`Doctor_ID`, `Doctor_Name`, `Cabin_No`, `Schedule_Add`, `Time_Duration`, `Appointment_No`) VALUES
(30, 'Juthi', 101, NULL, NULL, 1),
(31, 'Sumaiya', 102, NULL, NULL, 2),
(32, 'Anika', 103, NULL, NULL, 4),
(34, 'Meem', 104, NULL, NULL, 5),
(35, 'Rafiq', 105, NULL, NULL, 15);

-- --------------------------------------------------------

--
-- Table structure for table `employee_attendance`
--

CREATE TABLE `employee_attendance` (
  `Employee_ID` int(10) NOT NULL,
  `Attendance` varchar(10) NOT NULL,
  `Login_time` varchar(10) NOT NULL,
  `Logout_Time` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee_attendance`
--

INSERT INTO `employee_attendance` (`Employee_ID`, `Attendance`, `Login_time`, `Logout_Time`) VALUES
(80, 'Y', '9 AM', '10 PM'),
(81, 'Y', '8 AM', '9 PM'),
(83, 'Y', '9 AM', '11 PM'),
(86, 'Y', '7 AM', '9 PM'),
(89, 'Y', '10 AM', '11 PM');

-- --------------------------------------------------------

--
-- Table structure for table `employee_registration`
--

CREATE TABLE `employee_registration` (
  `Employee_ID` int(10) NOT NULL,
  `Name` varchar(15) NOT NULL,
  `Mobile_No` varchar(15) NOT NULL,
  `Address` varchar(20) NOT NULL,
  `Email` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee_registration`
--

INSERT INTO `employee_registration` (`Employee_ID`, `Name`, `Mobile_No`, `Address`, `Email`) VALUES
(80, 'Aunto', '019587654500', 'Uttara', 'aunto@gmail.com'),
(81, 'Ratri', '01631108200', 'Khilgaon', 'ratri@gmail.com'),
(82, 'Sumon', '019587654932', 'Mirpur', 'sumon@gmail.com'),
(83, 'Ema', '01631108522', 'Bashundhara', 'ema@gmail.com'),
(84, 'Shakib', '01783304999', 'Wari', 'sha@gmail.com'),
(85, 'Apu', '01628319700', 'Uttara', 'apu@gmail.com'),
(86, 'Bubli', '019587654098', 'Uttara', 'bubli@gmail.com'),
(87, 'Joy', '01628319711', 'Bashundhara', 'joy@gmail.com'),
(88, 'Vir', '019587654983', 'Pirerbag', 'Vir@gmail.com'),
(89, 'Shuvo', '01631108291', 'Khilgaon', 'shuvo@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `medication_order`
--

CREATE TABLE `medication_order` (
  `Medicine_ID` int(10) NOT NULL,
  `Patient_ID` int(10) NOT NULL,
  `Doctor_ID` int(10) NOT NULL,
  `Patient_Name` varchar(10) NOT NULL,
  `Price` int(10) NOT NULL,
  `Medicine_Name` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medication_order`
--

INSERT INTO `medication_order` (`Medicine_ID`, `Patient_ID`, `Doctor_ID`, `Patient_Name`, `Price`, `Medicine_Name`) VALUES
(200, 10, 30, 'Nowshin', 150, 'Monas10'),
(201, 11, 31, 'Mitu', 30, 'Napa'),
(202, 12, 32, 'Robiul', 80, 'Deslor'),
(203, 15, 33, 'Shadman', 200, 'Metformin'),
(204, 17, 36, 'Polok', 80, 'Fexo120');

-- --------------------------------------------------------

--
-- Table structure for table `nurse`
--

CREATE TABLE `nurse` (
  `Nurse_Id` int(10) NOT NULL,
  `Nurse_Name` varchar(20) NOT NULL,
  `Mobile_No` varchar(20) NOT NULL,
  `Address` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nurse`
--

INSERT INTO `nurse` (`Nurse_Id`, `Nurse_Name`, `Mobile_No`, `Address`) VALUES
(1, 'Nasrin', '01866744056', 'Mirpur'),
(2, 'Panna', '01631108243', 'Uttara'),
(3, 'Pappu', '01783304910', 'Wari'),
(4, 'Arafat', '01631108822', 'Khilgaon'),
(5, 'Shompa', '019587654533', 'Pirerbag');

-- --------------------------------------------------------

--
-- Table structure for table `online_bank_slip`
--

CREATE TABLE `online_bank_slip` (
  `Slip_ID` int(10) NOT NULL,
  `Bank_Name` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `online_bank_slip`
--

INSERT INTO `online_bank_slip` (`Slip_ID`, `Bank_Name`) VALUES
(404, 'Uttara'),
(405, 'Sonali '),
(406, 'Uttara'),
(407, 'Sonali '),
(408, 'Uttara');

-- --------------------------------------------------------

--
-- Table structure for table `patient`
--

CREATE TABLE `patient` (
  `Patient_ID` int(10) NOT NULL,
  `Patient_Name` varchar(20) NOT NULL,
  `Feedback` varchar(20) NOT NULL,
  `Doctor_ID` int(10) NOT NULL,
  `Doctor_Name` varchar(20) NOT NULL,
  `Test` varchar(15) NOT NULL,
  `Medicine_Name` varchar(20) NOT NULL,
  `Disease` varchar(20) NOT NULL,
  `Appointment_No` int(20) NOT NULL,
  `Admission_Date` date NOT NULL,
  `Discharge_Date` date NOT NULL,
  `Medical_Report` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patient`
--

INSERT INTO `patient` (`Patient_ID`, `Patient_Name`, `Feedback`, `Doctor_ID`, `Doctor_Name`, `Test`, `Medicine_Name`, `Disease`, `Appointment_No`, `Admission_Date`, `Discharge_Date`, `Medical_Report`) VALUES
(10, 'Nowshin', '', 30, 'Juthi', '', 'Monas10', 'Cold', 1, '2023-01-05', '2023-01-10', ''),
(11, 'Mitu', '', 31, 'Sumaiya', '', 'Napa', 'Fever', 2, '2023-02-01', '2023-02-06', ''),
(12, 'Robiul', '', 32, 'Anika', '', 'Deslor', 'Cold', 3, '2023-01-08', '2023-01-18', ''),
(14, 'Aksha', '', 33, 'Kabir', '', 'Citalopram', 'Mental Disorder', 4, '2023-02-08', '2023-03-08', ''),
(15, 'Shadman', '', 34, 'Meem', '', 'Metformin', 'Hormonal imbalance', 5, '2023-01-08', '2023-01-16', ''),
(16, 'Apurbo', '', 35, 'Rafiq', '', 'Napa extra', 'Fever', 6, '2023-04-01', '2023-04-06', ''),
(17, 'Polok', '', 36, 'Konok', '', 'Fexo120', 'Cold', 7, '2023-04-01', '2023-04-04', ''),
(18, 'Shopna', '', 37, 'Jobair', '', 'Fluoxctine', 'Mental Disorder', 8, '2023-04-01', '2023-06-10', ''),
(19, 'Parvin', '', 38, 'Lovely', '', 'Maxpro40', 'Gastric', 9, '2023-04-02', '2023-04-20', ''),
(20, 'Mamuni', '', 39, 'Jeniya', '', 'Napa', 'Dengue', 10, '2023-02-01', '2023-03-01', ''),
(21, 'Iquebal', '', 40, 'Samia', '', 'Vivitrol', 'Drug Addicted', 11, '2023-02-10', '2023-06-17', ''),
(22, 'Emon', '', 41, 'Adham', '', ' Napa extend', 'Fever', 12, '2023-04-08', '2023-04-20', ''),
(23, 'Leon', '', 42, 'Sadia', '', 'Zestril', 'High Blood pressure', 13, '2023-03-01', '2023-04-29', ''),
(24, 'Aaraf', '', 43, 'Monowara', '', 'Citalopram', 'Mental Disorder', 14, '2023-04-08', '2023-05-05', ''),
(25, 'Rion', '', 44, 'Jannat', '', 'Comet500', 'Hormonal imbalance', 15, '2023-02-02', '2023-02-10', '');

-- --------------------------------------------------------

--
-- Table structure for table `patient_registration`
--

CREATE TABLE `patient_registration` (
  `Patient_ID` int(10) NOT NULL,
  `firstname` varchar(50) NOT NULL,
  `surname` varchar(50) NOT NULL,
  `usernname` varchar(50) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `gender` varchar(50) NOT NULL,
  `patient_password` varchar(50) NOT NULL,
  `Address` varchar(100) NOT NULL,
  `Email` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patient_registration`
--

INSERT INTO `patient_registration` (`Patient_ID`, `firstname`, `surname`, `usernname`, `phone`, `gender`, `patient_password`, `Address`, `Email`) VALUES
(10, 'Nowshin', 'Islam', 'noshin10', '019587654323', 'Female', 'n101', 'Mirpur', 'nowshin@gmail.com'),
(11, 'Mitu', 'Islam', 'Mitu11', '019587654543', 'Female', 'm11', 'Uttara', 'mitu@gmail.com'),
(12, '', '', '', '01631108247', '', '', 'Uttara', 'robiul@gmail.com'),
(14, '', '', '', '01783304923', '', '', 'Wari', 'aksha@gmail.com'),
(15, '', '', '', '01688389147', '', '', 'Khilgaon', 'shadman@gmail.com'),
(16, '', '', '', '01866744045', '', '', 'Narayanganj', 'apurbo@gmail.com'),
(17, '', '', '', '01628319700', '', '', 'Narayanganj', 'polok@gmail.com'),
(18, '', '', '', '01783304109', '', '', 'Agargaon', 'shopna@gmail.com'),
(19, '', '', '', '01631108534', '', '', 'Agargaon', 'parvin@gmail.com'),
(20, '', '', '', '019587654980', '', '', 'Pirerbag', 'mamuni@gmail.com'),
(21, '', '', '', '01631108890', '', '', 'Bashundhara', 'iquebal@gmail.com'),
(22, '', '', '', '01783304954', '', '', 'Savar', 'emon@gmail.com'),
(23, '', '', '', '01628319701', '', '', 'Mirpur', 'leon@gmail.com'),
(24, '', '', '', '01783304103', '', '', 'Khilgaon', 'aaraf@gmail.com'),
(25, '', '', '', '01631108879', '', '', 'Wari', 'rion@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `product_list`
--

CREATE TABLE `product_list` (
  `Medicine_ID` int(10) NOT NULL,
  `Medicine_Name` varchar(10) NOT NULL,
  `Num_prod` int(10) NOT NULL,
  `Reciving_Prod` int(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_list`
--

INSERT INTO `product_list` (`Medicine_ID`, `Medicine_Name`, `Num_prod`, `Reciving_Prod`) VALUES
(200, 'Monas10', 5, NULL),
(201, 'Napa', 20, NULL),
(202, 'Deslor', 7, NULL),
(203, 'Metformin', 10, NULL),
(204, 'Fexo120', 13, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `salary`
--

CREATE TABLE `salary` (
  `ID` int(10) NOT NULL,
  `Doctor_ID` int(10) DEFAULT NULL,
  `Nurse_ID` int(10) DEFAULT NULL,
  `Employee_ID` int(10) DEFAULT NULL,
  `Salary` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `salary`
--

INSERT INTO `salary` (`ID`, `Doctor_ID`, `Nurse_ID`, `Employee_ID`, `Salary`) VALUES
(3, NULL, 3, NULL, 25000),
(4, NULL, 4, NULL, 30000),
(30, 30, NULL, NULL, 100000),
(33, 33, NULL, NULL, 150000),
(83, NULL, NULL, 83, 40000);

-- --------------------------------------------------------

--
-- Table structure for table `ward`
--

CREATE TABLE `ward` (
  `Ward_No` int(10) NOT NULL,
  `Bed_No` int(10) NOT NULL,
  `Type` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ward`
--

INSERT INTO `ward` (`Ward_No`, `Bed_No`, `Type`) VALUES
(331, 622, ''),
(332, 623, ''),
(333, 624, ''),
(334, 625, ''),
(335, 626, '');

-- --------------------------------------------------------

--
-- Table structure for table `working_hours`
--

CREATE TABLE `working_hours` (
  `Employee_ID` int(10) NOT NULL,
  `Employee_Name` varchar(10) NOT NULL,
  `Total_Working_Hrs` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `working_hours`
--

INSERT INTO `working_hours` (`Employee_ID`, `Employee_Name`, `Total_Working_Hrs`) VALUES
(80, 'Aunto', 19),
(81, 'Ratri', 10),
(84, 'Shakib', 21),
(85, 'Apu', 12),
(86, 'Bubli', 12);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`Appointment_No`);

--
-- Indexes for table `bed`
--
ALTER TABLE `bed`
  ADD PRIMARY KEY (`Bed_No`);

--
-- Indexes for table `bill_pay_option`
--
ALTER TABLE `bill_pay_option`
  ADD PRIMARY KEY (`Bill_ID`);

--
-- Indexes for table `doctor`
--
ALTER TABLE `doctor`
  ADD PRIMARY KEY (`Doctor_ID`);

--
-- Indexes for table `doctor_resgistration`
--
ALTER TABLE `doctor_resgistration`
  ADD PRIMARY KEY (`Doctor_ID`);

--
-- Indexes for table `doctor_schedule`
--
ALTER TABLE `doctor_schedule`
  ADD PRIMARY KEY (`Doctor_ID`);

--
-- Indexes for table `employee_attendance`
--
ALTER TABLE `employee_attendance`
  ADD PRIMARY KEY (`Employee_ID`);

--
-- Indexes for table `employee_registration`
--
ALTER TABLE `employee_registration`
  ADD PRIMARY KEY (`Employee_ID`);

--
-- Indexes for table `medication_order`
--
ALTER TABLE `medication_order`
  ADD PRIMARY KEY (`Medicine_ID`);

--
-- Indexes for table `nurse`
--
ALTER TABLE `nurse`
  ADD PRIMARY KEY (`Nurse_Id`);

--
-- Indexes for table `online_bank_slip`
--
ALTER TABLE `online_bank_slip`
  ADD PRIMARY KEY (`Slip_ID`);

--
-- Indexes for table `patient`
--
ALTER TABLE `patient`
  ADD PRIMARY KEY (`Patient_ID`);

--
-- Indexes for table `patient_registration`
--
ALTER TABLE `patient_registration`
  ADD PRIMARY KEY (`Patient_ID`);

--
-- Indexes for table `product_list`
--
ALTER TABLE `product_list`
  ADD PRIMARY KEY (`Medicine_ID`);

--
-- Indexes for table `salary`
--
ALTER TABLE `salary`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `ward`
--
ALTER TABLE `ward`
  ADD PRIMARY KEY (`Ward_No`);

--
-- Indexes for table `working_hours`
--
ALTER TABLE `working_hours`
  ADD PRIMARY KEY (`Employee_ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `ID` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `appointment`
--
ALTER TABLE `appointment`
  MODIFY `Appointment_No` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `bed`
--
ALTER TABLE `bed`
  MODIFY `Bed_No` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=627;

--
-- AUTO_INCREMENT for table `bill_pay_option`
--
ALTER TABLE `bill_pay_option`
  MODIFY `Bill_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `doctor`
--
ALTER TABLE `doctor`
  MODIFY `Doctor_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `doctor_resgistration`
--
ALTER TABLE `doctor_resgistration`
  MODIFY `Doctor_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `doctor_schedule`
--
ALTER TABLE `doctor_schedule`
  MODIFY `Doctor_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `employee_attendance`
--
ALTER TABLE `employee_attendance`
  MODIFY `Employee_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=90;

--
-- AUTO_INCREMENT for table `employee_registration`
--
ALTER TABLE `employee_registration`
  MODIFY `Employee_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=90;

--
-- AUTO_INCREMENT for table `medication_order`
--
ALTER TABLE `medication_order`
  MODIFY `Medicine_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=205;

--
-- AUTO_INCREMENT for table `nurse`
--
ALTER TABLE `nurse`
  MODIFY `Nurse_Id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `online_bank_slip`
--
ALTER TABLE `online_bank_slip`
  MODIFY `Slip_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=409;

--
-- AUTO_INCREMENT for table `patient`
--
ALTER TABLE `patient`
  MODIFY `Patient_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `patient_registration`
--
ALTER TABLE `patient_registration`
  MODIFY `Patient_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `product_list`
--
ALTER TABLE `product_list`
  MODIFY `Medicine_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=205;

--
-- AUTO_INCREMENT for table `salary`
--
ALTER TABLE `salary`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=84;

--
-- AUTO_INCREMENT for table `ward`
--
ALTER TABLE `ward`
  MODIFY `Ward_No` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=336;

--
-- AUTO_INCREMENT for table `working_hours`
--
ALTER TABLE `working_hours`
  MODIFY `Employee_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=87;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
