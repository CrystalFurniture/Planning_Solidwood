-- ordereport view (tally_io_demo_test): timestamp restored as before (td.timestamp, after Verified),
-- plus ProductPolish / ProductWood / ProductFabric used by ImportOrder.php.
CREATE OR REPLACE
    ALGORITHM = UNDEFINED
    DEFINER = `root`@`localhost`
    SQL SECURITY DEFINER
VIEW `tally_io_demo_test`.`ordereport` AS
select `td`.`order_id` AS `torder_id`,`o`.`CustomerOrderId` AS `orderNum`,`o`.`CustomerName` AS `CustomerName`,`td`.`product_name` AS `ProductName`,`td`.`product_price` AS `ProductPrice`,`td`.`ProductDiscount` AS `ProductDiscount`,`td`.`ProductDescription` AS `ProductDescription`,`td`.`ProductColor` AS `ProductColor`,`td`.`ProductSize` AS `ProductSize`,`td`.`product_quantity` AS `product_quantity`,`td`.`product_BalQty` AS `product_BalQty`,`o`.`creation_date` AS `creation_date`,`td`.`verified` AS `Verified`,`td`.`timestamp` AS `timestamp`,`td`.`ProductPolish` AS `ProductPolish`,`td`.`ProductWood` AS `ProductWood`,`td`.`ProductFabric` AS `ProductFabric` from (`tally_io_demo_test`.`tbl_order_details` `td` join `tally_io_demo_test`.`tbl_order` `o` on(`td`.`orderCustomer_id` = `o`.`order_id`)) where `td`.`product_BalQty` <> '0' and `td`.`product_BalQty` <> ' ' and `o`.`deleted` = '0' and `td`.`deleted` = '0' order by `td`.`order_id`;
