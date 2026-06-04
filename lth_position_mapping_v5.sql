SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;

-- Create table for position-specific competency requirements
CREATE TABLE IF NOT EXISTS `lth_position_competencies` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `division` varchar(255) DEFAULT NULL,
  `department` varchar(255) DEFAULT NULL,
  `position` varchar(255) DEFAULT NULL,
  `r_level` varchar(50) DEFAULT NULL,
  `competency_id` int(11) NOT NULL,
  `expect_level` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

TRUNCATE TABLE `lth_position_competencies`;

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Marketing Operations Officer', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Marketing Operations Officer', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Marketing Operations Officer', 'R1-R3', 3, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Marketing Operations Officer', 'R1-R3', 4, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Marketing Operations Officer', 'R1-R3', 6, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Marketing Operations Officer', 'R1-R3', 7, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Graphic Designer', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Graphic Designer', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Graphic Designer', 'R1-R3', 3, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Graphic Designer', 'R1-R3', 4, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Graphic Designer', 'R1-R3', 6, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Graphic Designer', 'R1-R3', 7, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'VDO Editor', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'VDO Editor', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'VDO Editor', 'R1-R3', 3, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'VDO Editor', 'R1-R3', 4, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'VDO Editor', 'R1-R3', 6, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'VDO Editor', 'R1-R3', 7, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Social Media Content Creator', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Social Media Content Creator', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Social Media Content Creator', 'R1-R3', 3, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Social Media Content Creator', 'R1-R3', 4, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Social Media Content Creator', 'R1-R3', 6, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Social Media Content Creator', 'R1-R3', 7, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Senior Graphic Designer', 'R4', 1, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Senior Graphic Designer', 'R4', 2, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Senior Graphic Designer', 'R4', 3, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Senior Graphic Designer', 'R4', 4, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Senior Graphic Designer', 'R4', 8, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Senior Graphic Designer', 'R4', 9, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Senior Graphic Designer', 'R4', 10, 4);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Senior VDO Editor', 'R4', 1, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Senior VDO Editor', 'R4', 2, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Senior VDO Editor', 'R4', 3, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Senior VDO Editor', 'R4', 4, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Senior VDO Editor', 'R4', 8, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Senior VDO Editor', 'R4', 9, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Senior VDO Editor', 'R4', 10, 4);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Content & Media Lead', 'R4', 1, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Content & Media Lead', 'R4', 2, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Content & Media Lead', 'R4', 3, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Content & Media Lead', 'R4', 4, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Content & Media Lead', 'R4', 11, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Content & Media Lead', 'R4', 12, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Content & Media Lead', 'R4', 13, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Content & Media Lead', 'R4', 14, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Creative & Art Lead', 'R5-R6', 1, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Creative & Art Lead', 'R5-R6', 2, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Creative & Art Lead', 'R5-R6', 3, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Creative & Art Lead', 'R5-R6', 4, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Creative & Art Lead', 'R5-R6', 6, 4);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Assistant Marketing Manager', 'R5-R6', 1, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Assistant Marketing Manager', 'R5-R6', 2, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Assistant Marketing Manager', 'R5-R6', 3, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Assistant Marketing Manager', 'R5-R6', 4, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Assistant Marketing Manager', 'R5-R6', 11, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Assistant Marketing Manager', 'R5-R6', 12, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Assistant Marketing Manager', 'R5-R6', 13, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Assistant Marketing Manager', 'R5-R6', 14, 4);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Marketing Manager', 'R5-R6', 1, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Marketing Manager', 'R5-R6', 2, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Marketing Manager', 'R5-R6', 3, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Marketing Manager', 'R5-R6', 4, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Marketing Manager', 'R5-R6', 11, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Marketing Manager', 'R5-R6', 12, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Marketing Manager', 'R5-R6', 13, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Marketing', 'Marketing Manager', 'R5-R6', 14, 5);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Sales Representative IM', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Sales Representative IM', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Sales Representative IM', 'R1-R3', 3, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Sales Representative IM', 'R1-R3', 4, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Sales Representative IM', 'R1-R3', 6, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Sales Representative IM', 'R1-R3', 7, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Sales Representative CE', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Sales Representative CE', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Sales Representative CE', 'R1-R3', 3, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Sales Representative CE', 'R1-R3', 4, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Sales Representative CE', 'R1-R3', 6, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Sales Representative CE', 'R1-R3', 7, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Customer Support', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Customer Support', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Customer Support', 'R1-R3', 3, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Customer Support', 'R1-R3', 4, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Customer Support', 'R1-R3', 6, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Customer Support', 'R1-R3', 7, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Stock Controller', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Stock Controller', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Stock Controller', 'R1-R3', 3, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Stock Controller', 'R1-R3', 4, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Stock Controller', 'R1-R3', 6, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Stock Controller', 'R1-R3', 7, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Apple Guru', 'R1-R3', 1, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Apple Guru', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Apple Guru', 'R1-R3', 3, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Apple Guru', 'R1-R3', 4, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Apple Guru', 'R1-R3', 6, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Apple Guru', 'R1-R3', 7, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Assistant Showroom Manager', 'R1-R3', 1, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Assistant Showroom Manager', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Assistant Showroom Manager', 'R1-R3', 3, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Assistant Showroom Manager', 'R1-R3', 4, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Assistant Showroom Manager', 'R1-R3', 11, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Assistant Showroom Manager', 'R1-R3', 12, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Assistant Showroom Manager', 'R1-R3', 13, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Assistant Showroom Manager', 'R1-R3', 14, 2);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Stock Supervisor', 'R4', 1, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Stock Supervisor', 'R4', 2, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Stock Supervisor', 'R4', 3, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Stock Supervisor', 'R4', 4, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Stock Supervisor', 'R4', 11, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Stock Supervisor', 'R4', 12, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Stock Supervisor', 'R4', 13, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Stock Supervisor', 'R4', 14, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Product Trainer', 'R4', 1, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Product Trainer', 'R4', 2, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Product Trainer', 'R4', 3, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Product Trainer', 'R4', 4, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Product Trainer', 'R4', 11, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Product Trainer', 'R4', 12, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Product Trainer', 'R4', 13, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Product Trainer', 'R4', 14, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Showroom Manager', 'R4', 1, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Showroom Manager', 'R4', 2, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Showroom Manager', 'R4', 3, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Showroom Manager', 'R4', 4, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Showroom Manager', 'R4', 11, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Showroom Manager', 'R4', 12, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Showroom Manager', 'R4', 13, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Showroom Manager', 'R4', 14, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Supervisor', 'R4', 1, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Supervisor', 'R4', 2, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Supervisor', 'R4', 3, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Supervisor', 'R4', 4, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Supervisor', 'R4', 11, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Supervisor', 'R4', 12, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Supervisor', 'R4', 13, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Supervisor', 'R4', 14, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Assistant Retail Manager', 'R5-R6', 1, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Assistant Retail Manager', 'R5-R6', 2, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Assistant Retail Manager', 'R5-R6', 3, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Assistant Retail Manager', 'R5-R6', 4, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Assistant Retail Manager', 'R5-R6', 11, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Assistant Retail Manager', 'R5-R6', 12, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Assistant Retail Manager', 'R5-R6', 13, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Assistant Retail Manager', 'R5-R6', 14, 4);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Manager', 'R5-R6', 1, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Manager', 'R5-R6', 2, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Manager', 'R5-R6', 3, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Manager', 'R5-R6', 4, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Manager', 'R5-R6', 11, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Manager', 'R5-R6', 12, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Manager', 'R5-R6', 13, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Retail Manager', 'R5-R6', 14, 5);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Online Channel Representative', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Online Channel Representative', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Online Channel Representative', 'R1-R3', 3, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Online Channel Representative', 'R1-R3', 4, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Online Channel Representative', 'R1-R3', 6, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Online Channel Representative', 'R1-R3', 7, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Online Channel Supervisor', 'R1-R3', 1, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Online Channel Supervisor', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Online Channel Supervisor', 'R1-R3', 3, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Online Channel Supervisor', 'R1-R3', 4, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Online Channel Supervisor', 'R1-R3', 11, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Online Channel Supervisor', 'R1-R3', 12, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Online Channel Supervisor', 'R1-R3', 13, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Online Channel Supervisor', 'R1-R3', 14, 2);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Online Channel Manager', 'R4', 1, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Online Channel Manager', 'R4', 2, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Online Channel Manager', 'R4', 3, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Online Channel Manager', 'R4', 4, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Online Channel Manager', 'R4', 11, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Online Channel Manager', 'R4', 12, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Online Channel Manager', 'R4', 13, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Retail Division', 'Retail', 'Online Channel Manager', 'R4', 14, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Retail Administrator', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Retail Administrator', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Retail Administrator', 'R1-R3', 3, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Retail Administrator', 'R1-R3', 4, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Retail Administrator', 'R1-R3', 6, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Retail Administrator', 'R1-R3', 7, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Product Assistant', 'R4', 1, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Product Assistant', 'R4', 2, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Product Assistant', 'R4', 3, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Product Assistant', 'R4', 4, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Product Assistant', 'R4', 8, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Product Assistant', 'R4', 9, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Product Assistant', 'R4', 10, 4);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Assistant Product Manager - IM', 'R5-R6', 1, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Assistant Product Manager - IM', 'R5-R6', 2, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Assistant Product Manager - IM', 'R5-R6', 3, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Assistant Product Manager - IM', 'R5-R6', 4, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Assistant Product Manager - IM', 'R5-R6', 11, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Assistant Product Manager - IM', 'R5-R6', 12, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Assistant Product Manager - IM', 'R5-R6', 13, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Assistant Product Manager - IM', 'R5-R6', 14, 4);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Assistant Product Manager - CE', 'R5-R6', 1, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Assistant Product Manager - CE', 'R5-R6', 2, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Assistant Product Manager - CE', 'R5-R6', 3, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Assistant Product Manager - CE', 'R5-R6', 4, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Assistant Product Manager - CE', 'R5-R6', 11, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Assistant Product Manager - CE', 'R5-R6', 12, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Assistant Product Manager - CE', 'R5-R6', 13, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Assistant Product Manager - CE', 'R5-R6', 14, 4);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Product Manager', 'R5-R6', 1, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Product Manager', 'R5-R6', 2, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Product Manager', 'R5-R6', 3, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Product Manager', 'R5-R6', 4, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Product Manager', 'R5-R6', 11, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Product Manager', 'R5-R6', 12, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Product Manager', 'R5-R6', 13, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Product', 'Product Manager', 'R5-R6', 14, 5);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Channel Sales', 'Local Sales Representative', 'R1-R3', 1, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Channel Sales', 'Local Sales Representative', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Channel Sales', 'Local Sales Representative', 'R1-R3', 3, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Channel Sales', 'Local Sales Representative', 'R1-R3', 4, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Channel Sales', 'Local Sales Representative', 'R1-R3', 6, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Channel Sales', 'Local Sales Representative', 'R1-R3', 7, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Channel Sales', 'Local Sales Supervisor', 'R4', 1, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Channel Sales', 'Local Sales Supervisor', 'R4', 2, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Channel Sales', 'Local Sales Supervisor', 'R4', 3, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Channel Sales', 'Local Sales Supervisor', 'R4', 4, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Channel Sales', 'Local Sales Supervisor', 'R4', 11, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Channel Sales', 'Local Sales Supervisor', 'R4', 12, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Channel Sales', 'Local Sales Supervisor', 'R4', 13, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Channel Sales', 'Local Sales Supervisor', 'R4', 14, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Channel Sales', 'Assistant Channel Sales Manager', 'R5-R6', 1, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Channel Sales', 'Assistant Channel Sales Manager', 'R5-R6', 2, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Channel Sales', 'Assistant Channel Sales Manager', 'R5-R6', 3, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Channel Sales', 'Assistant Channel Sales Manager', 'R5-R6', 4, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Channel Sales', 'Assistant Channel Sales Manager', 'R5-R6', 11, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Channel Sales', 'Assistant Channel Sales Manager', 'R5-R6', 12, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Channel Sales', 'Assistant Channel Sales Manager', 'R5-R6', 13, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Channel Sales', 'Assistant Channel Sales Manager', 'R5-R6', 14, 4);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Channel Sales', 'Channel Sales Manager', 'R5-R6', 1, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Channel Sales', 'Channel Sales Manager', 'R5-R6', 2, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Channel Sales', 'Channel Sales Manager', 'R5-R6', 3, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Channel Sales', 'Channel Sales Manager', 'R5-R6', 4, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Channel Sales', 'Channel Sales Manager', 'R5-R6', 11, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Channel Sales', 'Channel Sales Manager', 'R5-R6', 12, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Channel Sales', 'Channel Sales Manager', 'R5-R6', 13, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Channel Sales', 'Channel Sales Manager', 'R5-R6', 14, 5);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Channel Sales', 'Channel Sales Administration Officer', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Channel Sales', 'Channel Sales Administration Officer', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Channel Sales', 'Channel Sales Administration Officer', 'R1-R3', 3, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Channel Sales', 'Channel Sales Administration Officer', 'R1-R3', 4, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Channel Sales', 'Channel Sales Administration Officer', 'R1-R3', 6, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Channel Sales', 'Channel Sales Administration Officer', 'R1-R3', 7, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Project Sales', 'Project Sales Coordinator', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Project Sales', 'Project Sales Coordinator', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Project Sales', 'Project Sales Coordinator', 'R1-R3', 3, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Project Sales', 'Project Sales Coordinator', 'R1-R3', 4, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Project Sales', 'Project Sales Coordinator', 'R1-R3', 6, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Project Sales', 'Project Sales Coordinator', 'R1-R3', 7, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Project Sales', 'Assistant Project Sales Manager', 'R5-R6', 1, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Project Sales', 'Assistant Project Sales Manager', 'R5-R6', 2, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Project Sales', 'Assistant Project Sales Manager', 'R5-R6', 3, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Project Sales', 'Assistant Project Sales Manager', 'R5-R6', 4, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Project Sales', 'Assistant Project Sales Manager', 'R5-R6', 11, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Project Sales', 'Assistant Project Sales Manager', 'R5-R6', 12, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Project Sales', 'Assistant Project Sales Manager', 'R5-R6', 13, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Project Sales', 'Assistant Project Sales Manager', 'R5-R6', 14, 4);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Project Sales', 'Project Sales Manager', 'R5-R6', 1, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Project Sales', 'Project Sales Manager', 'R5-R6', 2, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Project Sales', 'Project Sales Manager', 'R5-R6', 3, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Project Sales', 'Project Sales Manager', 'R5-R6', 4, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Project Sales', 'Project Sales Manager', 'R5-R6', 11, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Project Sales', 'Project Sales Manager', 'R5-R6', 12, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Project Sales', 'Project Sales Manager', 'R5-R6', 13, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Project Sales', 'Project Sales Manager', 'R5-R6', 14, 5);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Housekeeper', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Housekeeper', 'R1-R3', 2, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Housekeeper', 'R1-R3', 3, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Housekeeper', 'R1-R3', 4, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Housekeeper', 'R1-R3', 6, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Housekeeper', 'R1-R3', 7, 2);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Retail Service Assistant', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Retail Service Assistant', 'R1-R3', 2, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Retail Service Assistant', 'R1-R3', 3, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Retail Service Assistant', 'R1-R3', 4, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Retail Service Assistant', 'R1-R3', 6, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Retail Service Assistant', 'R1-R3', 7, 2);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Personal Helper', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Personal Helper', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Personal Helper', 'R1-R3', 3, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Personal Helper', 'R1-R3', 4, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Personal Helper', 'R1-R3', 6, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Personal Helper', 'R1-R3', 7, 2);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'General Affairs & Administration Officer', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'General Affairs & Administration Officer', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'General Affairs & Administration Officer', 'R1-R3', 3, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'General Affairs & Administration Officer', 'R1-R3', 4, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'General Affairs & Administration Officer', 'R1-R3', 6, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'General Affairs & Administration Officer', 'R1-R3', 7, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Recruitment and Employee Relations Officer', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Recruitment and Employee Relations Officer', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Recruitment and Employee Relations Officer', 'R1-R3', 3, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Recruitment and Employee Relations Officer', 'R1-R3', 4, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Recruitment and Employee Relations Officer', 'R1-R3', 6, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Recruitment and Employee Relations Officer', 'R1-R3', 7, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Compensation and Benefits Officer', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Compensation and Benefits Officer', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Compensation and Benefits Officer', 'R1-R3', 3, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Compensation and Benefits Officer', 'R1-R3', 4, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Compensation and Benefits Officer', 'R1-R3', 6, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Compensation and Benefits Officer', 'R1-R3', 7, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Compensation and Benefits Supervisor', 'R4', 1, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Compensation and Benefits Supervisor', 'R4', 2, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Compensation and Benefits Supervisor', 'R4', 3, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Compensation and Benefits Supervisor', 'R4', 4, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Compensation and Benefits Supervisor', 'R4', 8, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Compensation and Benefits Supervisor', 'R4', 9, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Compensation and Benefits Supervisor', 'R4', 10, 4);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Recruitment and Employee Relations Supervisor', 'R4', 1, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Recruitment and Employee Relations Supervisor', 'R4', 2, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Recruitment and Employee Relations Supervisor', 'R4', 3, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Recruitment and Employee Relations Supervisor', 'R4', 4, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Recruitment and Employee Relations Supervisor', 'R4', 8, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Recruitment and Employee Relations Supervisor', 'R4', 9, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Recruitment and Employee Relations Supervisor', 'R4', 10, 4);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Human Resources & Administration Supervisor', 'R4', 1, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Human Resources & Administration Supervisor', 'R4', 2, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Human Resources & Administration Supervisor', 'R4', 3, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Human Resources & Administration Supervisor', 'R4', 4, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Human Resources & Administration Supervisor', 'R4', 11, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Human Resources & Administration Supervisor', 'R4', 12, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Human Resources & Administration Supervisor', 'R4', 13, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Human Resources & Administration Supervisor', 'R4', 14, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Assistant Human Resources & Administration Manager', 'R5-R6', 1, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Assistant Human Resources & Administration Manager', 'R5-R6', 2, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Assistant Human Resources & Administration Manager', 'R5-R6', 3, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Assistant Human Resources & Administration Manager', 'R5-R6', 4, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Assistant Human Resources & Administration Manager', 'R5-R6', 11, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Assistant Human Resources & Administration Manager', 'R5-R6', 12, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Assistant Human Resources & Administration Manager', 'R5-R6', 13, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Assistant Human Resources & Administration Manager', 'R5-R6', 14, 4);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Human Resources & Administration Manager', 'R5-R6', 1, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Human Resources & Administration Manager', 'R5-R6', 2, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Human Resources & Administration Manager', 'R5-R6', 3, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Human Resources & Administration Manager', 'R5-R6', 4, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Human Resources & Administration Manager', 'R5-R6', 11, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Human Resources & Administration Manager', 'R5-R6', 12, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Human Resources & Administration Manager', 'R5-R6', 13, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Human Resources & Administration Manager', 'R5-R6', 14, 5);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Human Resource Development Manager', 'R5-R6', 1, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Human Resource Development Manager', 'R5-R6', 2, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Human Resource Development Manager', 'R5-R6', 3, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Human Resource Development Manager', 'R5-R6', 4, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Human Resource Development Manager', 'R5-R6', 11, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Human Resource Development Manager', 'R5-R6', 12, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Human Resource Development Manager', 'R5-R6', 13, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Human Resource', 'Human Resource Development Manager', 'R5-R6', 14, 5);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Inventory Auditor', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Inventory Auditor', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Inventory Auditor', 'R1-R3', 3, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Inventory Auditor', 'R1-R3', 4, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Inventory Auditor', 'R1-R3', 6, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Inventory Auditor', 'R1-R3', 7, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Accounting & Finance Officer', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Accounting & Finance Officer', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Accounting & Finance Officer', 'R1-R3', 3, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Accounting & Finance Officer', 'R1-R3', 4, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Accounting & Finance Officer', 'R1-R3', 6, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Accounting & Finance Officer', 'R1-R3', 7, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Account Payable Officer', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Account Payable Officer', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Account Payable Officer', 'R1-R3', 3, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Account Payable Officer', 'R1-R3', 4, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Account Payable Officer', 'R1-R3', 6, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Account Payable Officer', 'R1-R3', 7, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Account Receivable Officer', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Account Receivable Officer', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Account Receivable Officer', 'R1-R3', 3, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Account Receivable Officer', 'R1-R3', 4, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Account Receivable Officer', 'R1-R3', 6, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Account Receivable Officer', 'R1-R3', 7, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Accounting & Finance Supervisor', 'R4', 1, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Accounting & Finance Supervisor', 'R4', 2, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Accounting & Finance Supervisor', 'R4', 3, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Accounting & Finance Supervisor', 'R4', 4, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Accounting & Finance Supervisor', 'R4', 11, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Accounting & Finance Supervisor', 'R4', 12, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Accounting & Finance Supervisor', 'R4', 13, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Accounting & Finance Supervisor', 'R4', 14, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Assistant Accounting & Finance Manager', 'R5-R6', 1, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Assistant Accounting & Finance Manager', 'R5-R6', 2, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Assistant Accounting & Finance Manager', 'R5-R6', 3, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Assistant Accounting & Finance Manager', 'R5-R6', 4, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Assistant Accounting & Finance Manager', 'R5-R6', 11, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Assistant Accounting & Finance Manager', 'R5-R6', 12, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Assistant Accounting & Finance Manager', 'R5-R6', 13, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Assistant Accounting & Finance Manager', 'R5-R6', 14, 4);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Accounting & Finance Manager', 'R5-R6', 1, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Accounting & Finance Manager', 'R5-R6', 2, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Accounting & Finance Manager', 'R5-R6', 3, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Accounting & Finance Manager', 'R5-R6', 4, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Accounting & Finance Manager', 'R5-R6', 11, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Accounting & Finance Manager', 'R5-R6', 12, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Accounting & Finance Manager', 'R5-R6', 13, 5);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Accounting & Finance', 'Accounting & Finance Manager', 'R5-R6', 14, 5);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Process Innovation', 'Process Innovation Officer', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Process Innovation', 'Process Innovation Officer', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Process Innovation', 'Process Innovation Officer', 'R1-R3', 3, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Process Innovation', 'Process Innovation Officer', 'R1-R3', 4, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Process Innovation', 'Process Innovation Officer', 'R1-R3', 6, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Process Innovation', 'Process Innovation Officer', 'R1-R3', 7, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Process Innovation', 'Process Innovation Supervisor', 'R4', 1, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Process Innovation', 'Process Innovation Supervisor', 'R4', 2, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Process Innovation', 'Process Innovation Supervisor', 'R4', 3, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Process Innovation', 'Process Innovation Supervisor', 'R4', 4, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Process Innovation', 'Process Innovation Supervisor', 'R4', 8, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Process Innovation', 'Process Innovation Supervisor', 'R4', 9, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Process Innovation', 'Process Innovation Supervisor', 'R4', 10, 4);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Process Innovation', 'Assistant Process Innovation Manager', 'R5-R6', 1, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Process Innovation', 'Assistant Process Innovation Manager', 'R5-R6', 2, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Process Innovation', 'Assistant Process Innovation Manager', 'R5-R6', 3, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Process Innovation', 'Assistant Process Innovation Manager', 'R5-R6', 4, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Process Innovation', 'Assistant Process Innovation Manager', 'R5-R6', 11, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Process Innovation', 'Assistant Process Innovation Manager', 'R5-R6', 12, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Process Innovation', 'Assistant Process Innovation Manager', 'R5-R6', 13, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Process Innovation', 'Assistant Process Innovation Manager', 'R5-R6', 14, 4);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'iService', 'iService Receptionist', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'iService', 'iService Receptionist', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'iService', 'iService Receptionist', 'R1-R3', 3, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'iService', 'iService Receptionist', 'R1-R3', 4, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'iService', 'iService Receptionist', 'R1-R3', 6, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'iService', 'iService Receptionist', 'R1-R3', 7, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'iService', 'iService Technician', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'iService', 'iService Technician', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'iService', 'iService Technician', 'R1-R3', 3, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'iService', 'iService Technician', 'R1-R3', 4, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'iService', 'iService Technician', 'R1-R3', 6, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'iService', 'iService Technician', 'R1-R3', 7, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'iService', 'iService Branch Manager', 'R4', 1, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'iService', 'iService Branch Manager', 'R4', 2, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'iService', 'iService Branch Manager', 'R4', 3, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'iService', 'iService Branch Manager', 'R4', 4, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'iService', 'iService Branch Manager', 'R4', 11, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'iService', 'iService Branch Manager', 'R4', 12, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'iService', 'iService Branch Manager', 'R4', 13, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'iService', 'iService Branch Manager', 'R4', 14, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Technician MX', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Technician MX', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Technician MX', 'R1-R3', 3, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Technician MX', 'R1-R3', 4, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Technician MX', 'R1-R3', 6, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Technician MX', 'R1-R3', 7, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Technician CE', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Technician CE', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Technician CE', 'R1-R3', 3, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Technician CE', 'R1-R3', 4, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Technician CE', 'R1-R3', 6, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Technician CE', 'R1-R3', 7, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Technicial Supervisor', 'R4', 1, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Technicial Supervisor', 'R4', 2, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Technicial Supervisor', 'R4', 3, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Technicial Supervisor', 'R4', 4, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Technicial Supervisor', 'R4', 11, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Technicial Supervisor', 'R4', 12, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Technicial Supervisor', 'R4', 13, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Technicial Supervisor', 'R4', 14, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Receptionist', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Receptionist', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Receptionist', 'R1-R3', 3, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Receptionist', 'R1-R3', 4, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Receptionist', 'R1-R3', 6, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Receptionist', 'R1-R3', 7, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Part Controller', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Part Controller', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Part Controller', 'R1-R3', 3, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Part Controller', 'R1-R3', 4, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Part Controller', 'R1-R3', 6, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Part Controller', 'R1-R3', 7, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Administrator', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Administrator', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Administrator', 'R1-R3', 3, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Administrator', 'R1-R3', 4, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Administrator', 'R1-R3', 6, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Administrator', 'R1-R3', 7, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Branch Manager', 'R4', 1, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Branch Manager', 'R4', 2, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Branch Manager', 'R4', 3, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Branch Manager', 'R4', 4, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Branch Manager', 'R4', 11, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Branch Manager', 'R4', 12, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Branch Manager', 'R4', 13, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Samsung Customer Service Provider', 'Customer Service Branch Manager', 'R4', 14, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'IT', 'IT Support', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'IT', 'IT Support', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'IT', 'IT Support', 'R1-R3', 3, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'IT', 'IT Support', 'R1-R3', 4, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'IT', 'IT Support', 'R1-R3', 6, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'IT', 'IT Support', 'R1-R3', 7, 2);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'IT', 'IT Support Officer', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'IT', 'IT Support Officer', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'IT', 'IT Support Officer', 'R1-R3', 3, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'IT', 'IT Support Officer', 'R1-R3', 4, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'IT', 'IT Support Officer', 'R1-R3', 6, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'IT', 'IT Support Officer', 'R1-R3', 7, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'IT', 'IT Manager', 'R5-R6', 1, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'IT', 'IT Manager', 'R5-R6', 2, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'IT', 'IT Manager', 'R5-R6', 3, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'IT', 'IT Manager', 'R5-R6', 4, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'IT', 'IT Manager', 'R5-R6', 11, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'IT', 'IT Manager', 'R5-R6', 12, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'IT', 'IT Manager', 'R5-R6', 13, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'IT', 'IT Manager', 'R5-R6', 14, 4);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Business Relationships', 'Business Relationships Manager', 'R5-R6', 1, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Business Relationships', 'Business Relationships Manager', 'R5-R6', 2, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Business Relationships', 'Business Relationships Manager', 'R5-R6', 3, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Business Relationships', 'Business Relationships Manager', 'R5-R6', 4, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Business Relationships', 'Business Relationships Manager', 'R5-R6', 11, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Business Relationships', 'Business Relationships Manager', 'R5-R6', 12, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Business Relationships', 'Business Relationships Manager', 'R5-R6', 13, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Business Relationships', 'Business Relationships Manager', 'R5-R6', 14, 4);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Logistics Staff IM', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Logistics Staff IM', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Logistics Staff IM', 'R1-R3', 3, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Logistics Staff IM', 'R1-R3', 4, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Logistics Staff IM', 'R1-R3', 6, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Logistics Staff IM', 'R1-R3', 7, 2);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Logistics Staff IM (ขับรถต่างแขวง)', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Logistics Staff IM (ขับรถต่างแขวง)', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Logistics Staff IM (ขับรถต่างแขวง)', 'R1-R3', 3, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Logistics Staff IM (ขับรถต่างแขวง)', 'R1-R3', 4, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Logistics Staff IM (ขับรถต่างแขวง)', 'R1-R3', 6, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Logistics Staff IM (ขับรถต่างแขวง)', 'R1-R3', 7, 2);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Assistant Logistics Supervisor IM', 'R1-R3', 1, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Assistant Logistics Supervisor IM', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Assistant Logistics Supervisor IM', 'R1-R3', 3, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Assistant Logistics Supervisor IM', 'R1-R3', 4, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Assistant Logistics Supervisor IM', 'R1-R3', 11, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Assistant Logistics Supervisor IM', 'R1-R3', 12, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Assistant Logistics Supervisor IM', 'R1-R3', 13, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Assistant Logistics Supervisor IM', 'R1-R3', 14, 2);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse Officer IM', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse Officer IM', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse Officer IM', 'R1-R3', 3, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse Officer IM', 'R1-R3', 4, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse Officer IM', 'R1-R3', 6, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse Officer IM', 'R1-R3', 7, 2);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Assistant Warehouse Supervisor IM', 'R1-R3', 1, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Assistant Warehouse Supervisor IM', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Assistant Warehouse Supervisor IM', 'R1-R3', 3, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Assistant Warehouse Supervisor IM', 'R1-R3', 4, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Assistant Warehouse Supervisor IM', 'R1-R3', 11, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Assistant Warehouse Supervisor IM', 'R1-R3', 12, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Assistant Warehouse Supervisor IM', 'R1-R3', 13, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Assistant Warehouse Supervisor IM', 'R1-R3', 14, 2);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse & Logistics Supervisor IM', 'R4', 1, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse & Logistics Supervisor IM', 'R4', 2, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse & Logistics Supervisor IM', 'R4', 3, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse & Logistics Supervisor IM', 'R4', 4, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse & Logistics Supervisor IM', 'R4', 11, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse & Logistics Supervisor IM', 'R4', 12, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse & Logistics Supervisor IM', 'R4', 13, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse & Logistics Supervisor IM', 'R4', 14, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Logistics Staff CE', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Logistics Staff CE', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Logistics Staff CE', 'R1-R3', 3, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Logistics Staff CE', 'R1-R3', 4, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Logistics Staff CE', 'R1-R3', 6, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Logistics Staff CE', 'R1-R3', 7, 2);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Assistant Logistics Supervisor CE', 'R1-R3', 1, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Assistant Logistics Supervisor CE', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Assistant Logistics Supervisor CE', 'R1-R3', 3, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Assistant Logistics Supervisor CE', 'R1-R3', 4, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Assistant Logistics Supervisor CE', 'R1-R3', 11, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Assistant Logistics Supervisor CE', 'R1-R3', 12, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Assistant Logistics Supervisor CE', 'R1-R3', 13, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Assistant Logistics Supervisor CE', 'R1-R3', 14, 2);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse Staff CE', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse Staff CE', 'R1-R3', 2, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse Staff CE', 'R1-R3', 3, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse Staff CE', 'R1-R3', 4, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse Staff CE', 'R1-R3', 6, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse Staff CE', 'R1-R3', 7, 2);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse Officer CE', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse Officer CE', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse Officer CE', 'R1-R3', 3, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse Officer CE', 'R1-R3', 4, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse Officer CE', 'R1-R3', 6, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse Officer CE', 'R1-R3', 7, 2);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Assistant Warehouse Supervisor CE', 'R1-R3', 1, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Assistant Warehouse Supervisor CE', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Assistant Warehouse Supervisor CE', 'R1-R3', 3, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Assistant Warehouse Supervisor CE', 'R1-R3', 4, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Assistant Warehouse Supervisor CE', 'R1-R3', 11, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Assistant Warehouse Supervisor CE', 'R1-R3', 12, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Assistant Warehouse Supervisor CE', 'R1-R3', 13, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Assistant Warehouse Supervisor CE', 'R1-R3', 14, 2);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse & Logistics Supervisor CE', 'R4', 1, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse & Logistics Supervisor CE', 'R4', 2, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse & Logistics Supervisor CE', 'R4', 3, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse & Logistics Supervisor CE', 'R4', 4, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse & Logistics Supervisor CE', 'R4', 11, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse & Logistics Supervisor CE', 'R4', 12, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse & Logistics Supervisor CE', 'R4', 13, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse & Logistics Supervisor CE', 'R4', 14, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse & Logistics Manager', 'R5-R6', 1, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse & Logistics Manager', 'R5-R6', 2, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse & Logistics Manager', 'R5-R6', 3, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse & Logistics Manager', 'R5-R6', 4, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse & Logistics Manager', 'R5-R6', 11, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse & Logistics Manager', 'R5-R6', 12, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse & Logistics Manager', 'R5-R6', 13, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'Warehouse & Logistics', 'Warehouse & Logistics Manager', 'R5-R6', 14, 4);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'After Sales & Maintenance', 'After Sales & Maintenance Technician', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'After Sales & Maintenance', 'After Sales & Maintenance Technician', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'After Sales & Maintenance', 'After Sales & Maintenance Technician', 'R1-R3', 3, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'After Sales & Maintenance', 'After Sales & Maintenance Technician', 'R1-R3', 4, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'After Sales & Maintenance', 'After Sales & Maintenance Technician', 'R1-R3', 6, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'After Sales & Maintenance', 'After Sales & Maintenance Technician', 'R1-R3', 7, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'After Sales & Maintenance', 'After Sales & Maintenance Supervisor', 'R4', 1, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'After Sales & Maintenance', 'After Sales & Maintenance Supervisor', 'R4', 2, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'After Sales & Maintenance', 'After Sales & Maintenance Supervisor', 'R4', 3, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'After Sales & Maintenance', 'After Sales & Maintenance Supervisor', 'R4', 4, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'After Sales & Maintenance', 'After Sales & Maintenance Supervisor', 'R4', 11, 4);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'After Sales & Maintenance', 'After Sales & Maintenance Supervisor', 'R4', 12, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'After Sales & Maintenance', 'After Sales & Maintenance Supervisor', 'R4', 13, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES ('Warehouse & Logistics', 'After Sales & Maintenance', 'After Sales & Maintenance Supervisor', 'R4', 14, 3);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Others', 'Barista', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Others', 'Barista', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Others', 'Barista', 'R1-R3', 3, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Others', 'Barista', 'R1-R3', 4, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Others', 'Barista', 'R1-R3', 6, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Others', 'Barista', 'R1-R3', 7, 2);

INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Others', 'Shop Manager', 'R1-R3', 1, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Others', 'Shop Manager', 'R1-R3', 2, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Others', 'Shop Manager', 'R1-R3', 3, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Others', 'Shop Manager', 'R1-R3', 4, 3);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Others', 'Shop Manager', 'R1-R3', 11, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Others', 'Shop Manager', 'R1-R3', 12, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Others', 'Shop Manager', 'R1-R3', 13, 2);
INSERT INTO `lth_position_competencies` (`division`, `department`, `position`, `r_level`, `competency_id`, `expect_level`) VALUES (NULL, 'Others', 'Shop Manager', 'R1-R3', 14, 2);


COMMIT;
