-- PostgreSQL schema converted from MySQL dump
-- Generated for Supabase deployment

DROP TABLE IF EXISTS shipment_status CASCADE;
DROP TABLE IF EXISTS fleet_status CASCADE;
DROP TABLE IF EXISTS users CASCADE;
DROP TABLE IF EXISTS division CASCADE;
DROP TABLE IF EXISTS picking_list CASCADE;
DROP TABLE IF EXISTS outbound_mng CASCADE;
DROP TABLE IF EXISTS inbound_mng CASCADE;
DROP TABLE IF EXISTS delivery_order CASCADE;

CREATE TABLE delivery_order (
    po_id SERIAL PRIMARY KEY,
    po_no VARCHAR(20),
    fleet_type VARCHAR(15),
    tenant VARCHAR(50),
    loading_address VARCHAR(100),
    tenant_phone BIGINT,
    pickup_date DATE,
    destination_address VARCHAR(100),
    status VARCHAR(20)
);

CREATE TABLE division (
    division_id SERIAL PRIMARY KEY,
    division_name VARCHAR(20),
    division_description VARCHAR(100)
);

CREATE TABLE fleet_status (
    plate_id SERIAL PRIMARY KEY,
    no_plate VARCHAR(20),
    fleet_type VARCHAR(25),
    driver_name VARCHAR(30),
    driver_phone VARCHAR(20),
    fleet_location VARCHAR(30),
    surat_jalan VARCHAR(20),
    flt_status VARCHAR(20)
);

CREATE TABLE inbound_mng (
    smu_id SERIAL PRIMARY KEY,
    smu_no VARCHAR(20),
    shipment_date DATE,
    tenant VARCHAR(30),
    sku_no VARCHAR(20),
    quantity INTEGER,
    expired_date DATE,
    manufacturing_date DATE,
    order_status VARCHAR(20)
);

CREATE TABLE outbound_mng (
    so_id SERIAL PRIMARY KEY,
    so_no VARCHAR(20),
    tenant VARCHAR(50),
    sku_no VARCHAR(15),
    category VARCHAR(30),
    quantity INTEGER,
    address VARCHAR(100),
    so_status VARCHAR(20)
);

CREATE TABLE picking_list (
    picking_list_id SERIAL PRIMARY KEY,
    so_id INTEGER,
    so_no VARCHAR(20),
    tenant VARCHAR(50),
    sku_no VARCHAR(15),
    category VARCHAR(30),
    quantity INTEGER,
    address VARCHAR(100)
);

CREATE TABLE shipment_status (
    shipment_id SERIAL PRIMARY KEY,
    no_plate VARCHAR(20),
    fleet_type VARCHAR(25),
    no_surat VARCHAR(20),
    po_no VARCHAR(20),
    fleet_location VARCHAR(30),
    surat_jalan VARCHAR(20),
    shp_status VARCHAR(20),
    plate_id INTEGER REFERENCES fleet_status(plate_id)
);

CREATE TABLE users (
    user_id SERIAL PRIMARY KEY,
    user_name VARCHAR(20),
    account_number BIGINT,
    username VARCHAR(20),
    user_bank VARCHAR(20),
    password VARCHAR(20),
    division_id INTEGER REFERENCES division(division_id)
);

CREATE INDEX idx_shipment_status_plate_id ON shipment_status(plate_id);
CREATE INDEX idx_users_division_id ON users(division_id);

INSERT INTO delivery_order (po_id, po_no, fleet_type, tenant, loading_address, tenant_phone, pickup_date, destination_address, status) VALUES
(1, 'PO-0026999', 'Truck Z21', 'Buah Batu Store', 'jl. Telekomunikasi No.10', 2147483647, '2021-10-14', 'Jl. Dipaitukur', 'In Delivery'),
(2, 'PO-0026', 'Truck Z21', 'Griya Yoyga', 'Jl. Baleendah Gudang 2', 2147483647, '2021-10-06', 'Jl. Bojongsoang no. 25 Rt.3', 'In Process'),
(3, 'PO-0026', 'Truck Box', 'Buah Batu Store', 'jl. Telekomunikasi No.10', 2147483647, '2021-10-08', 'Jl. Bojongsoang no. 25 Rt.3', 'In Delivery'),
(4, 'PO-0027', 'Colt Double Die', 'Borma Bojongsoang', 'Jl. Baleendah Gudang 2', 2147483647, '2021-10-12', 'jl. Telekomunikasi No.10', 'In Delivery');

INSERT INTO division (division_id, division_name, division_description) VALUES
(1, 'Client', 'Managing Tenant Order '),
(2, 'Warehouse', 'Managing warehouse activities'),
(3, 'Transporter', 'Managing transportation activities');

INSERT INTO fleet_status (plate_id, no_plate, fleet_type, driver_name, driver_phone, fleet_location, surat_jalan, flt_status) VALUES
(1, 'B 1234 OKE', 'Truck Z21', 'Mr. Adtif', '085211732810', 'Jl. Telekomunikasi no.3', 'Available', 'In Delivery'),
(2, 'G 4NTENG', 'Truck Box', 'Mr. Santoso', '086239101192', 'Jl. Batunuggal no.50', 'Available', 'Shipped'),
(3, 'D 1234 ABC', 'Colt Double Diesel', 'Mr. Budi', '081234567890', 'Jl. Telekomunikasi no.10', 'Available', 'Available');

INSERT INTO inbound_mng (smu_id, smu_no, shipment_date, tenant, sku_no, quantity, expired_date, manufacturing_date, order_status) VALUES
(2, 'SMU-000256', '2021-10-01', 'Buah Batu Store', 'A21', 8000, '2021-10-13', '2021-10-22', 'Stored'),
(3, 'SMU-000312', '2021-10-11', 'Griya Yoyga', 'A555', 1500, '2023-10-10', '2021-10-05', 'Stored'),
(4, 'SMU-000312', '2021-10-11', 'Buah Batu Store', 'A21', 1500, '2022-06-15', '2021-10-07', 'Stored'),
(5, 'SMU-0058', '2021-10-12', 'Borma Bojongsoang', 'A21', 1500, '2022-06-02', '2021-10-08', 'Stored');

INSERT INTO outbound_mng (so_id, so_no, tenant, sku_no, category, quantity, address, so_status) VALUES
(2, 'S0-0035', 'Deltamart', 'A21', 'Food', 1000, 'Jln. Rumah Teman saya no.2 Rt 10 ', 'Open Sales Order'),
(3, 'S0-00315', 'Griya Yoyga', 'A555', 'Food', 1500, 'Jl. Bojongsoang No.25 Rt 3', 'Checking'),
(4, 'S0-0075', 'Buah Batu Store', 'A21', 'Food', 1500, 'Jl. Bojongsoang No.25 Rt 3', 'Checking'),
(5, 'S0-0045', 'Borma Bojongsoang', 'A21', 'Food', 1500, 'jl. Telekomunikasi No.10', 'Checking');

INSERT INTO shipment_status (shipment_id, no_plate, fleet_type, no_surat, po_no, fleet_location, surat_jalan, shp_status, plate_id) VALUES
(5, 'B 1234 OKE', 'Truck Z2A', 'SJ-0061000920001', 'PO-0026', 'Jl. Telekomunikasi no.3', 'Available', 'In Delivery', 1),
(6, 'B 1235 OKE', 'Truck Box', 'SJ-0061000922222', 'PO-0026', 'Jl. Telekomunikasi no.10', 'Available', 'Shipped', 3),
(7, 'B 1234 OKE', 'Colt Double Diesel', 'SJ-0061000920002', 'PO-0026', 'Jl. Telekomunikasi no.10', 'Available', 'Shipped', 2);

INSERT INTO users (user_id, user_name, account_number, username, user_bank, password, division_id) VALUES
(1, 'RENO', 2147483647, 'reno_client', 'Mandiri', '123456', 1),
(2, 'TACO', 1200058005, 'taco_wrh', 'BNI', '123456', 2),
(3, 'DAFF', 2147483647, 'daff_trp', 'BCA', '123456', 3),
(4, 'RIRI', 2147483647, 'riri_wrh', 'Mandiri', '123456', 2),
(5, 'BEGE', 2147483647, 'bege_client', 'Mandiri', '123456', 1);

SELECT setval('delivery_order_po_id_seq', 5);
SELECT setval('division_division_id_seq', 3);
SELECT setval('fleet_status_plate_id_seq', 3);
SELECT setval('inbound_mng_smu_id_seq', 5);
SELECT setval('outbound_mng_so_id_seq', 5);
SELECT setval('shipment_status_shipment_id_seq', 7);
SELECT setval('users_user_id_seq', 5);
