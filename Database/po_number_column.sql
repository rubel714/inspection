-- "PO Number per inspection" text field of the Inspection Status Update page
-- Run after dropdown_tables.sql. Run only once.

-- --------------------------------------------------------
-- t_transaction: 1 new nullable text column
-- --------------------------------------------------------

ALTER TABLE `t_transaction`
  ADD COLUMN `PONumber` varchar(150) DEFAULT NULL AFTER `ProductCategoryId`;
