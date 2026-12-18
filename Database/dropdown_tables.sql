-- Dropdown lookup tables (source: IMS Requirement.docx)
--   Inspection Type            -> t_inspection_type
--   Inspection Result          -> t_inspection_result
--   Reason for Failure         -> t_reason_for_failure
--   Product Category / Process -> t_product_category

-- --------------------------------------------------------
-- Table structure
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `t_inspection_type` (
  `InspectionTypeId` smallint(6) NOT NULL AUTO_INCREMENT,
  `InspectionTypeName` varchar(100) NOT NULL,
  PRIMARY KEY (`InspectionTypeId`),
  UNIQUE KEY `UK_t_inspection_type_InspectionTypeName` (`InspectionTypeName`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS `t_inspection_result` (
  `InspectionResultId` smallint(6) NOT NULL AUTO_INCREMENT,
  `InspectionResultName` varchar(100) NOT NULL,
  PRIMARY KEY (`InspectionResultId`),
  UNIQUE KEY `UK_t_inspection_result_InspectionResultName` (`InspectionResultName`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS `t_reason_for_failure` (
  `ReasonForFailureId` smallint(6) NOT NULL AUTO_INCREMENT,
  `ReasonForFailureName` varchar(100) NOT NULL,
  PRIMARY KEY (`ReasonForFailureId`),
  UNIQUE KEY `UK_t_reason_for_failure_ReasonForFailureName` (`ReasonForFailureName`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS `t_product_category` (
  `ProductCategoryId` smallint(6) NOT NULL AUTO_INCREMENT,
  `ProductCategoryName` varchar(100) NOT NULL,
  PRIMARY KEY (`ProductCategoryId`),
  UNIQUE KEY `UK_t_product_category_ProductCategoryName` (`ProductCategoryName`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------
-- Data
-- --------------------------------------------------------

INSERT INTO `t_inspection_type` (`InspectionTypeId`, `InspectionTypeName`) VALUES
(1, 'Mass Production Inspection (FRI)'),
(2, 'Implantation Inspection (FRI)'),
(3, 'Online Inspection'),
(4, '100% Inspection'),
(5, '1st Re-FRI'),
(6, '2nd Re-FRI'),
(7, '3rd Re-FRI'),
(8, 'Above 3rd Re-FRI');

INSERT INTO `t_inspection_result` (`InspectionResultId`, `InspectionResultName`) VALUES
(1, 'Pass'),
(2, 'Fail');

INSERT INTO `t_reason_for_failure` (`ReasonForFailureId`, `ReasonForFailureName`) VALUES
(1, 'Workmanship'),
(2, 'Measurement'),
(3, 'Other');

INSERT INTO `t_product_category` (`ProductCategoryId`, `ProductCategoryName`) VALUES
(1, 'Woven'),
(2, 'Natural Knit Process'),
(3, 'Synthetic Knit Process'),
(4, 'Component (Knit)'),
(5, 'Component (Woven)'),
(6, 'Component (Others)'),
(7, 'Footwear'),
(8, 'Yarn-to-Product Process (Sweater)'),
(9, 'Yarn-to-Product Process (Headwear)'),
(10, 'Heavy Stitch (Sleeping Bag)'),
(11, 'Heavy Stitch (Hammock)'),
(12, 'Heavy Stitch (Backpack)'),
(13, 'Heavy stitch (Tent)'),
(14, 'Heavy Stitch (Chair)'),
(15, 'Heavy Stitch (Goal bar)'),
(16, 'Heavy Stitch (Others)');

-- --------------------------------------------------------
-- t_transaction: 4 new nullable columns with foreign keys
-- --------------------------------------------------------

ALTER TABLE `t_transaction`
  ADD COLUMN `InspectionTypeId` smallint(6) DEFAULT NULL AFTER `InspectorUserId`,
  ADD COLUMN `InspectionResultId` smallint(6) DEFAULT NULL AFTER `InspectionTypeId`,
  ADD COLUMN `ReasonForFailureId` smallint(6) DEFAULT NULL AFTER `InspectionResultId`,
  ADD COLUMN `ProductCategoryId` smallint(6) DEFAULT NULL AFTER `ReasonForFailureId`,
  ADD KEY `FK_t_transaction_t_inspection_type` (`InspectionTypeId`),
  ADD KEY `FK_t_transaction_t_inspection_result` (`InspectionResultId`),
  ADD KEY `FK_t_transaction_t_reason_for_failure` (`ReasonForFailureId`),
  ADD KEY `FK_t_transaction_t_product_category` (`ProductCategoryId`),
  ADD CONSTRAINT `FK_t_transaction_t_inspection_type` FOREIGN KEY (`InspectionTypeId`) REFERENCES `t_inspection_type` (`InspectionTypeId`),
  ADD CONSTRAINT `FK_t_transaction_t_inspection_result` FOREIGN KEY (`InspectionResultId`) REFERENCES `t_inspection_result` (`InspectionResultId`),
  ADD CONSTRAINT `FK_t_transaction_t_reason_for_failure` FOREIGN KEY (`ReasonForFailureId`) REFERENCES `t_reason_for_failure` (`ReasonForFailureId`),
  ADD CONSTRAINT `FK_t_transaction_t_product_category` FOREIGN KEY (`ProductCategoryId`) REFERENCES `t_product_category` (`ProductCategoryId`);
