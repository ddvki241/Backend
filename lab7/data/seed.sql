USE routers_catalog;

INSERT INTO manufacturers (id, name, country) VALUES
(1, 'MikroTik', 'Латвія'),
(2, 'TP-Link', 'Китай'),
(3, 'ASUS', 'Тайвань'),
(4, 'Ubiquiti', 'США');

INSERT INTO routers (id, model, vendor, price, manufacturer_id, image) VALUES
(1, 'hAP ax3', 'MikroTik', 5499.00, 1, 'uploads/01-big-asus-tuf-gaming-ax4200.jpg'),
(2, 'Archer AX73', 'TP-Link', 3899.00, 2, 'uploads/46560973757565.png'),
(3, 'RT-AX58U', 'ASUS', 4750.00, 3, 'uploads/bf7147df_MikroTik-hAP-ac2-tower.jpg'),
(4, 'UniFi Dream Router', 'Ubiquiti', 9800.00, 4, 'uploads/router_6ad91191cbecd2.67696903.webp');