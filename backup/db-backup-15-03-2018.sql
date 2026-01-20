DROP TABLE tbl_color;

CREATE TABLE `tbl_color` (
  `color_id` int(11) NOT NULL AUTO_INCREMENT,
  `color_code` varchar(250) NOT NULL,
  PRIMARY KEY (`color_id`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=latin1;

INSERT INTO tbl_color VALUES("1","858");
INSERT INTO tbl_color VALUES("2","SF-858");
INSERT INTO tbl_color VALUES("3","992");
INSERT INTO tbl_color VALUES("4","BT");
INSERT INTO tbl_color VALUES("5","2257");
INSERT INTO tbl_color VALUES("6","2258");
INSERT INTO tbl_color VALUES("7","C.wallnut");
INSERT INTO tbl_color VALUES("8","DREAM WHITE 2247");
INSERT INTO tbl_color VALUES("9","D.elm");
INSERT INTO tbl_color VALUES("10","Dark Gry SF");
INSERT INTO tbl_color VALUES("12","DARK EBONY");
INSERT INTO tbl_color VALUES("13","D.PINE");
INSERT INTO tbl_color VALUES("14","H.PINE");
INSERT INTO tbl_color VALUES("15","4039");
INSERT INTO tbl_color VALUES("16","DARK WALLNUT SF");
INSERT INTO tbl_color VALUES("18","FROSTY WHITE   SF");
INSERT INTO tbl_color VALUES("20","PA-108");
INSERT INTO tbl_color VALUES("21","CLOUD ASH ");
INSERT INTO tbl_color VALUES("22","VARGIN OAK FB");
INSERT INTO tbl_color VALUES("23","192");
INSERT INTO tbl_color VALUES("24","880");
INSERT INTO tbl_color VALUES("25","OSR 858");
INSERT INTO tbl_color VALUES("26","PALIN MDF");
INSERT INTO tbl_color VALUES("27","OSR WHITE");



DROP TABLE tbl_plan;

CREATE TABLE `tbl_plan` (
  `plan_id` int(11) NOT NULL AUTO_INCREMENT,
  `plan_num` varchar(100) NOT NULL,
  `plan_color` varchar(100) NOT NULL,
  `plan_9mm` varchar(100) NOT NULL,
  `plan_date_9mm` varchar(100) NOT NULL,
  `plan_15mm` varchar(100) NOT NULL,
  `plan_date_15mm` varchar(100) NOT NULL,
  `plan_17mm` varchar(100) NOT NULL,
  `plan_date_17mm` varchar(100) NOT NULL,
  `plan_18mm` varchar(100) NOT NULL,
  `plan_date_18mm` varchar(100) NOT NULL,
  `plan_25mm` varchar(100) NOT NULL,
  `plan_date_25mm` varchar(100) NOT NULL,
  `plan_35mm` varchar(100) NOT NULL,
  `plan_date_35mm` varchar(100) NOT NULL,
  `plan_date` varchar(100) NOT NULL,
  PRIMARY KEY (`plan_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

INSERT INTO tbl_plan VALUES("1","V-92","sf-858","9","16.1.18","11","16.1.18","20","16.1.18","18","20.1.18","50","18.1.18","100","22.02.2018","14.03.2018");



