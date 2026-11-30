-- Polish / Wood / Fabric imported from tally_io_demo_test.tbl_order_details (ImportOrder.php),
-- carried into the plan JSON and written to tbl_finishedgoods.fg_Polish / fg_Wood / fg_Fabric on packing.
ALTER TABLE crystal_solidwood.sale_order_details
    ADD COLUMN item_polish VARCHAR(100) NULL DEFAULT NULL AFTER item_color_id,
    ADD COLUMN item_wood   VARCHAR(100) NULL DEFAULT NULL AFTER item_polish,
    ADD COLUMN item_fabric VARCHAR(100) NULL DEFAULT NULL AFTER item_wood;
