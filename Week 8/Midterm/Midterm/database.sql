
-- Create the database if it does not already exist
CREATE DATABASE IF NOT EXISTS midterm
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Select the database to use
USE midterm;

-- Create the document_types table to store available document types
CREATE TABLE document_types (
  id int(11) NOT NULL AUTO_INCREMENT,
  type_code varchar(20) NOT NULL,
  name varchar(100) NOT NULL,
  estimated_days int(11) NOT NULL,
  is_active enum('active','inactive') NOT NULL DEFAULT 'active',
  template_file_path varchar(255) DEFAULT NULL,
  created_at datetime NOT NULL DEFAULT current_timestamp(),

  -- Set the primary key and ensure each document type has a unique code
  PRIMARY KEY (id),
  UNIQUE KEY type_code (type_code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create the document_requests table to store student document requests
CREATE TABLE document_requests (
  id int(11) NOT NULL AUTO_INCREMENT,
  request_code varchar(20) NOT NULL,
  type_code varchar(20) NOT NULL,
  purpose varchar(255) NOT NULL,
  copies_count int(11) NOT NULL DEFAULT 1,
  status enum('pending','processing','completed','rejected') NOT NULL DEFAULT 'pending',
  created_at datetime NOT NULL DEFAULT current_timestamp(),

  -- Set the primary key, unique request code, and index for type_code
  PRIMARY KEY (id),
  UNIQUE KEY request_code (request_code),
  KEY fk_requests_document_types (type_code),

  -- Link each request to an existing document type
  CONSTRAINT fk_requests_document_types
    FOREIGN KEY (type_code) REFERENCES document_types (type_code)
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample document types into the document_types table
INSERT INTO document_types
(id, type_code, name, estimated_days, is_active, template_file_path, created_at) VALUES
(1,'CT001','Application for Deposit Refund for Graduates and Withdrawn Students',3,'active','https://docs.google.com/viewer?url=https://media.isvnu.vn//Media/2_VNU_SinhVien/FolderFunc/202604/Documents/bm13-application-for-deposit-refund-for-graduates-withdrawn-20260407022728-e.doc','2026-10-31 23:16:41'),
(2,'CT002','Mẫu đơn xin rút học phí',3,'active','https://docs.google.com/viewer?url=https://media.isvnu.vn//Media/2_VNU_SinhVien/FolderFunc/202604/Documents/bm14-mau-don-xin-rut-hoc-phi-20260407022728-e.docx','2026-10-31 23:16:41'),
(3,'CT003','Tuition Refund Application',3,'active','https://docs.google.com/viewer?url=https://media.isvnu.vn//Media/2_VNU_SinhVien/FolderFunc/202604/Documents/bm14-tuition-refund-application-20260407022728-e.docx','2026-10-31 23:16:41'),
(4,'CT004','Đơn xin rút học phí thừa dành cho người học đã tốt nghiệp hoặc thôi học',3,'active','https://docs.google.com/viewer?url=https://media.isvnu.vn//Media/2_VNU_SinhVien/FolderFunc/202604/Documents/bm15-mau-don-xin-rut-hoc-phi-thua-cho-nguoi-hoc-da-tot-nghiep-thoi-hoc-20260407022728-e.docx','2026-10-31 23:16:41'),
(5,'CT005','Tuition Refund Application Form for Graduates and Withdrawn Students',3,'active','https://docs.google.com/viewer?url=https://media.isvnu.vn//Media/2_VNU_SinhVien/FolderFunc/202604/Documents/bm15-tution-refund-application-form-for-graduates-withdrawn-20260407022728-e.docx','2026-10-31 23:16:41'),
(6,'CT006','Đơn xin đăng ký phòng tự học',2,'active','https://docs.google.com/viewer?url=https://media.isvnu.vn//Media/2_VNU_SinhVien/FolderFunc/202107/Documents/mau-don-dang-ki-phong-tu-hoc-20210709021516-e.doc','2026-10-31 23:16:41'),
(7,'CT007','Mẫu đơn xin xác nhận',3,'active','https://docs.google.com/viewer?url=https://media.isvnu.vn//Media/2_VNU_SinhVien/FolderFunc/202107/Documents/mau-don-xin-xac-nhan-20210702085122-e.doc','2026-10-31 23:16:41'),
(8,'CT008','Đơn xin gia hạn học phí',3,'active','https://docs.google.com/viewer?url=https://media.isvnu.vn//Media/2_VNU_SinhVien/FolderFunc/202604/Documents/bm02-don-xin-gia-han-hoc-phi-vnese-20260407022852-e.doc','2026-10-31 23:16:41'),
(9,'CT009','Application for Tuition Fee Extension',3,'active','https://docs.google.com/viewer?url=https://media.isvnu.vn//Media/2_VNU_SinhVien/FolderFunc/202604/Documents/bm02application-for-tuition-fee-extension-20260407022852-e.doc','2026-10-31 23:16:41'),
(10,'CT010','Đơn xin quay lại sau bảo lưu',3,'active','https://docs.google.com/viewer?url=https://media.isvnu.vn//Media//2_VNU_SinhVien//FolderFunc//202608//Documents/don-xin-quay-lai-sau-bao-luu-20260824104245-e.docx','2026-10-31 23:16:41'),
(11,'CT011','Đơn xin thôi học',3,'active','https://docs.google.com/viewer?url=https://media.isvnu.vn//Media//2_VNU_SinhVien//FolderFunc//202608//Documents/don-xin-thoi-hoc-20260824104245-e.docx','2026-10-31 23:16:41'),
(12,'CT012','Mẫu đơn xin cấp bảng điểm',3,'active','https://docs.google.com/viewer?url=https://media.isvnu.vn//Media/2_VNU_SinhVien/FolderFunc/202107/Documents/mau-don-xin-cap-bang-diem-20210702084655-e.doc','2026-10-31 23:16:41'),
(13,'CT013','Mẫu đơn xin công nhận tương đương học phần tín chỉ',5,'active','https://docs.google.com/viewer?url=https://media.isvnu.vn//Media/2_VNU_SinhVien/FolderFunc/202107/Documents/mau-don-xin-cong-nhan-tuong-duong-hoc-phan-tin-chi-20210702084655-e.doc','2026-10-31 23:16:41'),
(14,'CT014','Đơn xin hoãn thi',3,'active','https://media.isvnu.vn//Media/2_VNU_SinhVien/FolderFunc/202506/Documents/don-xin-hoan-thi-062025-20250620110239-e.pdf','2026-10-31 23:16:41'),
(15,'CT015','Đơn xin phúc khảo',5,'active','https://media.isvnu.vn//Media//2_VNU_SinhVien//FolderFunc//202610//Documents/don-xin-phuc-khao-cap-nhat-102026-20261008090511-e.pdf','2026-10-31 23:16:41'),
(16,'CT016','Mẫu đơn đăng ký học ngoài hệ thống',3,'active','https://docs.google.com/viewer?url=https://media.isvnu.vn//Media/2_VNU_SinhVien/FolderFunc/202306/Documents/mau-don-dang-ky-hoc-ngoai-he-thong-20230620045831-e.doc','2026-10-31 23:16:41'),
(17,'CT017','Mẫu đơn hủy đăng ký học ngoài hệ thống',3,'active','https://docs.google.com/viewer?url=https://media.isvnu.vn//Media/2_VNU_SinhVien/FolderFunc/202306/Documents/mau-don-huy-dang-ky-hoc-ngoai-he-thong-20230620045831-e.doc','2026-10-31 23:16:41'),
(18,'CT018','Đơn đăng ký xét tốt nghiệp - Tiếng Việt',5,'active','https://docs.google.com/viewer?url=https://media.isvnu.vn//Media/2_VNU_SinhVien/FolderFunc/202510/Documents/update-don-dang-ky-xet-tn-20251030021521-e.doc','2026-10-31 23:16:41'),
(19,'CT019','Graduation Application Form - English',5,'active','https://docs.google.com/viewer?url=https://media.isvnu.vn//Media/2_VNU_SinhVien/FolderFunc/202601/Documents/01-dt-tn-graduation-application-form-20260129041435-e.doc','2026-10-31 23:16:41');

-- Insert sample requests into the document_requests table
INSERT INTO document_requests
(id, request_code, type_code, purpose, copies_count, status, created_at) VALUES
(1,'REQ001','CT001','Request for deposit refund after graduation',1,'completed','2026-10-01 09:00:00'),
(2,'REQ002','CT002','Request for tuition fee refund',1,'pending','2026-10-02 10:00:00'),
(3,'REQ003','CT003','Request for tuition refund',1,'processing','2026-10-03 08:30:00'),
(4,'REQ004','CT004','Request for excess tuition refund',1,'completed','2026-10-04 14:00:00'),
(5,'REQ005','CT005','Request for tuition refund after withdrawal',1,'rejected','2026-10-05 09:30:00'),
(6,'REQ006','CT006','Register for a self-study room',1,'completed','2026-10-06 10:00:00'),
(7,'REQ007','CT006','Register for a self-study room for group study',1,'pending','2026-10-07 13:30:00'),
(8,'REQ008','CT007','Request for student status confirmation',2,'completed','2026-10-08 08:00:00'),
(9,'REQ009','CT007','Confirmation for internship application',1,'processing','2026-10-09 09:15:00'),
(10,'REQ010','CT008','Request for tuition fee extension',1,'pending','2026-10-10 10:30:00'),
(11,'REQ011','CT009','Request for tuition fee extension',1,'completed','2026-10-11 11:00:00'),
(12,'REQ012','CT010','Request to return after temporary suspension',1,'processing','2026-10-12 14:30:00'),
(13,'REQ013','CT011','Request for university withdrawal',1,'pending','2026-10-13 09:00:00'),
(14,'REQ014','CT012','Request for academic transcript',2,'completed','2026-10-14 08:45:00'),
(15,'REQ015','CT013','Request for credit course equivalency recognition',1,'processing','2026-10-15 10:00:00'),
(16,'REQ016','CT014','Request to postpone an examination',1,'rejected','2026-10-16 13:00:00'),
(17,'REQ017','CT015','Request for examination re-marking',1,'pending','2026-10-17 15:00:00'),
(18,'REQ018','CT016','Request for course registration outside the system',1,'completed','2026-10-18 09:30:00'),
(19,'REQ019','CT017','Request to cancel course registration outside the system',1,'pending','2026-10-19 10:15:00'),
(20,'REQ020','CT018','Request for graduation consideration',1,'processing','2026-10-20 14:00:00');
