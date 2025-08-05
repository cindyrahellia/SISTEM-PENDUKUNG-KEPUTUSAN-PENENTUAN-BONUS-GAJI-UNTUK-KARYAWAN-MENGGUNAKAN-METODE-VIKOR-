/*
SQLyog Ultimate v9.50 
MySQL - 5.5.5-10.4.22-MariaDB : Database - vikor_rekomendasi
*********************************************************************
*/


/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`vikor_rekomendasi` /*!40100 DEFAULT CHARACTER SET utf8mb4 */;

USE `vikor_rekomendasi`;

/*Table structure for table `tb_admin` */

DROP TABLE IF EXISTS `tb_admin`;

CREATE TABLE `tb_admin` (
  `user` varchar(16) NOT NULL,
  `pass` varchar(16) DEFAULT NULL,
  PRIMARY KEY (`user`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `tb_admin` */

insert  into `tb_admin`(`user`,`pass`) values ('admin','admin');

/*Table structure for table `tb_alternatif` */

DROP TABLE IF EXISTS `tb_alternatif`;

CREATE TABLE `tb_alternatif` (
  `kode_alternatif` varchar(16) NOT NULL,
  `nama_alternatif` varchar(255) DEFAULT NULL,
  `no_telepon` varchar(255) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `total` double DEFAULT NULL,
  `rank` int(11) DEFAULT NULL,
  PRIMARY KEY (`kode_alternatif`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

/*Data for the table `tb_alternatif` */

insert  into `tb_alternatif`(`kode_alternatif`,`nama_alternatif`,`no_telepon`,`alamat`,`total`,`rank`) values ('A001','Ani Sumarni','0857890021','Sleman,Yogyakarta',0.8864,5),('A003','Cindy Rahellia','098576488','Yogyakarta',0.0,1),('A004','Efi handayani','085600984133','Yogyakarta',0.2576,2),('A007','Frida Kusuma','082346798802','DKI jakarta',0.303,3),('A005','Elis Tia','085647889034','DKI jakarta',0.7955,4),('A006','Novita Wulandari','088900345682','DKI jakarta',0.9621,6),('A002','Cici Setyani','09823456678','Balikpapan, Kalimantan Timur',1,7);

/*Table structure for table `tb_hasil` */

DROP TABLE IF EXISTS `tb_hasil`;

CREATE TABLE `tb_hasil` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kode_alternatif` varchar(16) DEFAULT NULL,
  `nama_alternatif` varchar(255) DEFAULT NULL,
  `periode` varchar(255) DEFAULT NULL,
  `total` double DEFAULT NULL,
  `rank` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4;

/*Data for the table `tb_hasil` */

insert  into `tb_hasil`(`id`,`kode_alternatif`,`nama_alternatif`,`periode`,`total`,`rank`) values (1,'A001','Ani Sumarni','Periode 20 Jun 2024',0.8864,5),(2,'A003','Cindy Rahellia','Periode 20 Jun 2024',0.0,1),(3,'A004','Efi handayani','Periode 20 Jun 2024',0.2576,2),(4,'A007','Frida Kusuma','Periode 20 Jun 2024',0.303,3),(5,'A005','Elis Tia','Periode 20 Jun 2024',0.7955,4),(6,'A006','Novita Wulandari','Periode 20 Jun 2024',0.9621,6),(7,'A002','Cici Setyani','Periode 20 Jun 2024',1,7);

/*Table structure for table `tb_kriteria` */

DROP TABLE IF EXISTS `tb_kriteria`;

CREATE TABLE `tb_kriteria` (
  `kode_kriteria` varchar(16) NOT NULL,
  `nama_kriteria` varchar(255) DEFAULT NULL,
  `atribut` varchar(255) DEFAULT NULL,
  `bobot` double DEFAULT NULL,
  PRIMARY KEY (`kode_kriteria`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

/*Data for the table `tb_kriteria` */

insert  into `tb_kriteria`(`kode_kriteria`,`nama_kriteria`,`atribut`,`bobot`) values ('C04','Kedisiplinan','benefit',0.1),('C03','Selling','benefit',0.25),('C02','Osa','benefit',0.25),('C01','Kehadiran','benefit',0.25),('C05','Kinerja','benefit',0.15);

/*Table structure for table `tb_rel_alternatif` */

DROP TABLE IF EXISTS `tb_rel_alternatif`;

CREATE TABLE `tb_rel_alternatif` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `kode_alternatif` varchar(16) DEFAULT NULL,
  `kode_kriteria` varchar(16) DEFAULT NULL,
  `id_subkriteria` int(11) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=MyISAM AUTO_INCREMENT=479 DEFAULT CHARSET=latin1;

/*Data for the table `tb_rel_alternatif` */

insert  into `tb_rel_alternatif`(`ID`,`kode_alternatif`,`kode_kriteria`,`id_subkriteria`) values (210, 'A003', 'C01', 2),(211, 'A003', 'C02', 6),(212, 'A003', 'C03', 9),(218, 'A004', 'C02', 7),(220, 'A004', 'C04', 4),(217, 'A004', 'C01', 3),(219, 'A004', 'C03', 4),(213, 'A003', 'C04', 4),(199, 'A001', 'C04', 1),(196, 'A001', 'C01', 3),(197, 'A001', 'C02', 3),(198, 'A001', 'C03', 4),(251, 'A001', 'C05', 1),(253, 'A003', 'C05', 4),(254, 'A004', 'C05', 1),(261, 'A006', 'C01', 3),(262, 'A006', 'C02', 4),(263, 'A006', 'C03', 4),(264, 'A006', 'C04', 4),(265, 'A006', 'C05', 1),(267, 'A007', 'C01', 4),(268, 'A007', 'C02', 3),(269, 'A007', 'C03', 4),(270, 'A007', 'C04', 1),(271, 'A007', 'C05', 1),(303, 'A005', 'C01', 4),(304, 'A005', 'C02', 3),(305, 'A005', 'C03', 4),(306, 'A005', 'C04', 1),(307, 'A005', 'C05', 4),(297, 'A002', 'C01', 4),(298, 'A002', 'C02', 4),(299, 'A002', 'C03', 4),(300, 'A002', 'C04', 4),(301, 'A002', 'C05', 4);

/*Table structure for table `tb_subkriteria` */

DROP TABLE IF EXISTS `tb_subkriteria`;

CREATE TABLE `tb_subkriteria` (
  `id_subkriteria` int(11) NOT NULL AUTO_INCREMENT,
  `kode_kriteria` varchar(16) DEFAULT NULL,
  `nama_subkriteria` varchar(255) DEFAULT NULL,
  `nilai` double DEFAULT NULL,
  PRIMARY KEY (`id_subkriteria`)
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=latin1;

/*Data for the table `tb_subkriteria` */

insert  into `tb_subkriteria`(`id_subkriteria`,`kode_kriteria`,`nama_subkriteria`,`nilai`) values (2,'C01','Izin atau Sakit >10kali',1),(3,'C01','Izin atau Sakit 6 s/d 9 kali',2),(4,'C01','Izin atau Sakit 3 s/d 5 kali',3),(5,'C01','Izin atau sakit <3 kali',4),(6,'C01','Selalu Hadir',5),(7,'C02','86%-100%',5),(8,'C02','76%-85%',4),(9,'C02','65%-75%',3),(10,'C03','86%-100%',5),(11,'C03','76%-85%',4),(12,'C03','65%-75%',3),(15,'C04','Sangat Disiplin',4),(16,'C04','Cukup Disiplin',3),(18,'C04','Kurang Disiplin',2),(21,'C04','Sangat Kurang Disiplin',1),(23,'C05','Sangat totalitas',4),(24,'C05','Cukup Totalitas',3),(25,'C05','Kurang Totalitas',2),(26,'C05','sangat Kurang Totalitas',1);

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
