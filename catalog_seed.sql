-- Catalog additions for the OutlookMobiles demo (generated 2026-12-10).
-- Safe to run more than once: every insert is skipped when the row already exists.
-- Images referenced here live in assets/images/products and assets/images/brands.
SET NAMES utf8mb4;

-- New brands
INSERT INTO brands (brand_name, brand_image, is_active, created_at) SELECT 'Xiaomi', 'brand-xiaomi.png', 1, NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM brands WHERE brand_name = 'Xiaomi');
INSERT INTO brands (brand_name, brand_image, is_active, created_at) SELECT 'realme', 'brand-realme.png', 1, NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM brands WHERE brand_name = 'realme');
INSERT INTO brands (brand_name, brand_image, is_active, created_at) SELECT 'Motorola', 'brand-motorola.png', 1, NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM brands WHERE brand_name = 'Motorola');
INSERT INTO brands (brand_name, brand_image, is_active, created_at) SELECT 'OPPO', 'brand-oppo.png', 1, NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM brands WHERE brand_name = 'OPPO');
INSERT INTO brands (brand_name, brand_image, is_active, created_at) SELECT 'ASUS', 'brand-asus.png', 1, NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM brands WHERE brand_name = 'ASUS');

-- OnePlus logo (was a product photo)
UPDATE brands SET brand_image = 'brand-oneplus.png' WHERE brand_name = 'OnePlus' AND brand_image = '1602688287.jpg';

-- New products (each with a 4-image gallery)
INSERT INTO products (brand_id, brand, pdt_sku, spl_offer_pdt, top_pdt, best_selling_pdt, featured_pdt, top_twenty_pdt, pdt_name, pdt_specification, pdt_desc, old_pdt_cost, new_pdt_cost, pdt_color, pdt_stk, pdt_image, is_active, created_at)
SELECT b.id, b.brand_name, 'XI-RN9P-464', 'no', 'no', 'yes', 'yes', 'yes', 'Redmi Note 9 Pro (Aurora Blue, 4GB RAM, 64GB Storage)', 'Redmi Note 9 Pro Full Specifications
General
Brand	Xiaomi
Model	Redmi Note 9 Pro
Colour	Aurora Blue
Weight (g)	209
Display
Screen	6.67-inch FHD+ DotDisplay (1080x2400)
Performance
Processor	Qualcomm Snapdragon 720G octa-core
RAM	4 GB
Internal storage	64 GB
Camera
Rear camera	48 MP + 8 MP + 5 MP + 2 MP quad camera
Front camera	16 MP
Battery
Battery	5020 mAh, 18W fast charging
Software
Operating system	MIUI 12, Android 10
Connectivity
Network	Dual SIM, 4G VoLTE
Wi-Fi / Bluetooth	Wi-Fi 802.11 a/b/g/n/ac, Bluetooth 5.0
Port	USB Type-C', 'Redmi Note 9 Pro Summary
The Redmi Note 9 Pro comes in a stylish Aurora Blue finish and pairs its 6.67-inch FHD+ DotDisplay (1080x2400) with the Qualcomm Snapdragon 720G octa-core processor, 4 GB of RAM and 64 GB of built-in storage, so everyday apps, games and multitasking stay smooth.

Photography is handled by a 48 MP + 8 MP + 5 MP + 2 MP quad camera setup on the back and a 16 MP front camera for selfies and video calls. Its 5020 mAh, 18W fast charging battery keeps you going through a full day of use.

The phone runs MIUI 12, Android 10, supports dual SIM 4G VoLTE and charges over USB Type-C. In the box: handset, charger, USB Type-C cable, SIM ejector tool, protective case and user guide.', '16999', '13999', 'Aurora Blue', 25, 'pdt-xi-rn9p-464.jpg', 1, NOW()
FROM brands b WHERE b.brand_name = 'Xiaomi' AND NOT EXISTS (SELECT 1 FROM products WHERE pdt_sku = 'XI-RN9P-464') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-xi-rn9p-464-back.jpg' FROM products p WHERE p.pdt_sku = 'XI-RN9P-464' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-xi-rn9p-464-back.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-xi-rn9p-464-front.jpg' FROM products p WHERE p.pdt_sku = 'XI-RN9P-464' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-xi-rn9p-464-front.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-xi-rn9p-464-studio.jpg' FROM products p WHERE p.pdt_sku = 'XI-RN9P-464' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-xi-rn9p-464-studio.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-xi-rn9p-464-angle.jpg' FROM products p WHERE p.pdt_sku = 'XI-RN9P-464' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-xi-rn9p-464-angle.jpg') LIMIT 1;

INSERT INTO products (brand_id, brand, pdt_sku, spl_offer_pdt, top_pdt, best_selling_pdt, featured_pdt, top_twenty_pdt, pdt_name, pdt_specification, pdt_desc, old_pdt_cost, new_pdt_cost, pdt_color, pdt_stk, pdt_image, is_active, created_at)
SELECT b.id, b.brand_name, 'XI-MI10I-6128', 'yes', 'no', 'no', 'yes', 'yes', 'Mi 10i 5G (Pacific Sunrise, 6GB RAM, 128GB Storage)', 'Mi 10i 5G Full Specifications
General
Brand	Xiaomi
Model	Mi 10i 5G
Colour	Pacific Sunrise
Weight (g)	214.5
Display
Screen	6.67-inch FHD+ 120Hz AdaptiveSync display
Performance
Processor	Qualcomm Snapdragon 750G 5G
RAM	6 GB
Internal storage	128 GB
Camera
Rear camera	108 MP + 8 MP + 2 MP + 2 MP quad camera
Front camera	16 MP
Battery
Battery	4820 mAh, 33W fast charging
Software
Operating system	MIUI 12, Android 10
Connectivity
Network	Dual SIM, 4G VoLTE, 5G
Wi-Fi / Bluetooth	Wi-Fi 802.11 a/b/g/n/ac, Bluetooth 5.0
Port	USB Type-C', 'Mi 10i 5G Summary
The Mi 10i 5G comes in a stylish Pacific Sunrise finish and pairs its 6.67-inch FHD+ 120Hz AdaptiveSync display with the Qualcomm Snapdragon 750G 5G processor, 6 GB of RAM and 128 GB of built-in storage, so everyday apps, games and multitasking stay smooth.

Photography is handled by a 108 MP + 8 MP + 2 MP + 2 MP quad camera setup on the back and a 16 MP front camera for selfies and video calls. Its 4820 mAh, 33W fast charging battery keeps you going through a full day of use.

The phone runs MIUI 12, Android 10, supports dual SIM 4G VoLTE and charges over USB Type-C. In the box: handset, charger, USB Type-C cable, SIM ejector tool, protective case and user guide.', '23999', '21999', 'Pacific Sunrise', 18, 'pdt-xi-mi10i-6128.jpg', 1, NOW()
FROM brands b WHERE b.brand_name = 'Xiaomi' AND NOT EXISTS (SELECT 1 FROM products WHERE pdt_sku = 'XI-MI10I-6128') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-xi-mi10i-6128-back.jpg' FROM products p WHERE p.pdt_sku = 'XI-MI10I-6128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-xi-mi10i-6128-back.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-xi-mi10i-6128-front.jpg' FROM products p WHERE p.pdt_sku = 'XI-MI10I-6128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-xi-mi10i-6128-front.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-xi-mi10i-6128-studio.jpg' FROM products p WHERE p.pdt_sku = 'XI-MI10I-6128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-xi-mi10i-6128-studio.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-xi-mi10i-6128-angle.jpg' FROM products p WHERE p.pdt_sku = 'XI-MI10I-6128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-xi-mi10i-6128-angle.jpg') LIMIT 1;

INSERT INTO products (brand_id, brand, pdt_sku, spl_offer_pdt, top_pdt, best_selling_pdt, featured_pdt, top_twenty_pdt, pdt_name, pdt_specification, pdt_desc, old_pdt_cost, new_pdt_cost, pdt_color, pdt_stk, pdt_image, is_active, created_at)
SELECT b.id, b.brand_name, 'XI-R9PWR-464', 'no', 'no', 'yes', 'no', 'yes', 'Redmi 9 Power (Mighty Black, 4GB RAM, 64GB Storage)', 'Redmi 9 Power Full Specifications
General
Brand	Xiaomi
Model	Redmi 9 Power
Colour	Mighty Black
Weight (g)	198
Display
Screen	6.53-inch FHD+ display (1080x2340)
Performance
Processor	Qualcomm Snapdragon 662 octa-core
RAM	4 GB
Internal storage	64 GB
Camera
Rear camera	48 MP + 8 MP + 2 MP + 2 MP quad camera
Front camera	8 MP
Battery
Battery	6000 mAh, 18W fast charging
Software
Operating system	MIUI 12, Android 10
Connectivity
Network	Dual SIM, 4G VoLTE
Wi-Fi / Bluetooth	Wi-Fi 802.11 a/b/g/n/ac, Bluetooth 5.0
Port	USB Type-C', 'Redmi 9 Power Summary
The Redmi 9 Power comes in a stylish Mighty Black finish and pairs its 6.53-inch FHD+ display (1080x2340) with the Qualcomm Snapdragon 662 octa-core processor, 4 GB of RAM and 64 GB of built-in storage, so everyday apps, games and multitasking stay smooth.

Photography is handled by a 48 MP + 8 MP + 2 MP + 2 MP quad camera setup on the back and a 8 MP front camera for selfies and video calls. Its 6000 mAh, 18W fast charging battery keeps you going through a full day of use.

The phone runs MIUI 12, Android 10, supports dual SIM 4G VoLTE and charges over USB Type-C. In the box: handset, charger, USB Type-C cable, SIM ejector tool, protective case and user guide.', '12999', '10999', 'Mighty Black', 40, 'pdt-xi-r9pwr-464.jpg', 1, NOW()
FROM brands b WHERE b.brand_name = 'Xiaomi' AND NOT EXISTS (SELECT 1 FROM products WHERE pdt_sku = 'XI-R9PWR-464') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-xi-r9pwr-464-back.jpg' FROM products p WHERE p.pdt_sku = 'XI-R9PWR-464' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-xi-r9pwr-464-back.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-xi-r9pwr-464-front.jpg' FROM products p WHERE p.pdt_sku = 'XI-R9PWR-464' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-xi-r9pwr-464-front.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-xi-r9pwr-464-studio.jpg' FROM products p WHERE p.pdt_sku = 'XI-R9PWR-464' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-xi-r9pwr-464-studio.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-xi-r9pwr-464-angle.jpg' FROM products p WHERE p.pdt_sku = 'XI-R9PWR-464' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-xi-r9pwr-464-angle.jpg') LIMIT 1;

INSERT INTO products (brand_id, brand, pdt_sku, spl_offer_pdt, top_pdt, best_selling_pdt, featured_pdt, top_twenty_pdt, pdt_name, pdt_specification, pdt_desc, old_pdt_cost, new_pdt_cost, pdt_color, pdt_stk, pdt_image, is_active, created_at)
SELECT b.id, b.brand_name, 'RM-7PRO-8128', 'no', 'no', 'yes', 'yes', 'yes', 'realme 7 Pro (Mirror Silver, 8GB RAM, 128GB Storage)', 'realme 7 Pro Full Specifications
General
Brand	realme
Model	realme 7 Pro
Colour	Mirror Silver
Weight (g)	182
Display
Screen	6.4-inch Super AMOLED FHD+ display
Performance
Processor	Qualcomm Snapdragon 720G octa-core
RAM	8 GB
Internal storage	128 GB
Camera
Rear camera	64 MP + 8 MP + 2 MP + 2 MP quad camera
Front camera	32 MP
Battery
Battery	4500 mAh, 65W SuperDart charging
Software
Operating system	realme UI, Android 10
Connectivity
Network	Dual SIM, 4G VoLTE
Wi-Fi / Bluetooth	Wi-Fi 802.11 a/b/g/n/ac, Bluetooth 5.0
Port	USB Type-C', 'realme 7 Pro Summary
The realme 7 Pro comes in a stylish Mirror Silver finish and pairs its 6.4-inch Super AMOLED FHD+ display with the Qualcomm Snapdragon 720G octa-core processor, 8 GB of RAM and 128 GB of built-in storage, so everyday apps, games and multitasking stay smooth.

Photography is handled by a 64 MP + 8 MP + 2 MP + 2 MP quad camera setup on the back and a 32 MP front camera for selfies and video calls. Its 4500 mAh, 65W SuperDart charging battery keeps you going through a full day of use.

The phone runs realme UI, Android 10, supports dual SIM 4G VoLTE and charges over USB Type-C. In the box: handset, charger, USB Type-C cable, SIM ejector tool, protective case and user guide.', '21999', '19999', 'Mirror Silver', 22, 'pdt-rm-7pro-8128.jpg', 1, NOW()
FROM brands b WHERE b.brand_name = 'realme' AND NOT EXISTS (SELECT 1 FROM products WHERE pdt_sku = 'RM-7PRO-8128') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-rm-7pro-8128-back.jpg' FROM products p WHERE p.pdt_sku = 'RM-7PRO-8128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-rm-7pro-8128-back.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-rm-7pro-8128-front.jpg' FROM products p WHERE p.pdt_sku = 'RM-7PRO-8128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-rm-7pro-8128-front.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-rm-7pro-8128-studio.jpg' FROM products p WHERE p.pdt_sku = 'RM-7PRO-8128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-rm-7pro-8128-studio.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-rm-7pro-8128-angle.jpg' FROM products p WHERE p.pdt_sku = 'RM-7PRO-8128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-rm-7pro-8128-angle.jpg') LIMIT 1;

INSERT INTO products (brand_id, brand, pdt_sku, spl_offer_pdt, top_pdt, best_selling_pdt, featured_pdt, top_twenty_pdt, pdt_name, pdt_specification, pdt_desc, old_pdt_cost, new_pdt_cost, pdt_color, pdt_stk, pdt_image, is_active, created_at)
SELECT b.id, b.brand_name, 'RM-NZ20P-664', 'yes', 'no', 'no', 'no', 'yes', 'realme Narzo 20 Pro (Black Ninja, 6GB RAM, 64GB Storage)', 'realme Narzo 20 Pro Full Specifications
General
Brand	realme
Model	realme Narzo 20 Pro
Colour	Black Ninja
Weight (g)	191
Display
Screen	6.5-inch FHD+ 90Hz display
Performance
Processor	MediaTek Helio G95 octa-core
RAM	6 GB
Internal storage	64 GB
Camera
Rear camera	48 MP + 8 MP + 2 MP + 2 MP quad camera
Front camera	16 MP
Battery
Battery	4500 mAh, 65W SuperDart charging
Software
Operating system	realme UI, Android 10
Connectivity
Network	Dual SIM, 4G VoLTE
Wi-Fi / Bluetooth	Wi-Fi 802.11 a/b/g/n/ac, Bluetooth 5.0
Port	USB Type-C', 'realme Narzo 20 Pro Summary
The realme Narzo 20 Pro comes in a stylish Black Ninja finish and pairs its 6.5-inch FHD+ 90Hz display with the MediaTek Helio G95 octa-core processor, 6 GB of RAM and 64 GB of built-in storage, so everyday apps, games and multitasking stay smooth.

Photography is handled by a 48 MP + 8 MP + 2 MP + 2 MP quad camera setup on the back and a 16 MP front camera for selfies and video calls. Its 4500 mAh, 65W SuperDart charging battery keeps you going through a full day of use.

The phone runs realme UI, Android 10, supports dual SIM 4G VoLTE and charges over USB Type-C. In the box: handset, charger, USB Type-C cable, SIM ejector tool, protective case and user guide.', '15999', '14999', 'Black Ninja', 4, 'pdt-rm-nz20p-664.jpg', 1, NOW()
FROM brands b WHERE b.brand_name = 'realme' AND NOT EXISTS (SELECT 1 FROM products WHERE pdt_sku = 'RM-NZ20P-664') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-rm-nz20p-664-back.jpg' FROM products p WHERE p.pdt_sku = 'RM-NZ20P-664' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-rm-nz20p-664-back.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-rm-nz20p-664-front.jpg' FROM products p WHERE p.pdt_sku = 'RM-NZ20P-664' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-rm-nz20p-664-front.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-rm-nz20p-664-studio.jpg' FROM products p WHERE p.pdt_sku = 'RM-NZ20P-664' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-rm-nz20p-664-studio.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-rm-nz20p-664-angle.jpg' FROM products p WHERE p.pdt_sku = 'RM-NZ20P-664' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-rm-nz20p-664-angle.jpg') LIMIT 1;

INSERT INTO products (brand_id, brand, pdt_sku, spl_offer_pdt, top_pdt, best_selling_pdt, featured_pdt, top_twenty_pdt, pdt_name, pdt_specification, pdt_desc, old_pdt_cost, new_pdt_cost, pdt_color, pdt_stk, pdt_image, is_active, created_at)
SELECT b.id, b.brand_name, 'RM-C15-332', 'no', 'no', 'yes', 'no', 'no', 'realme C15 (Power Blue, 3GB RAM, 32GB Storage)', 'realme C15 Full Specifications
General
Brand	realme
Model	realme C15
Colour	Power Blue
Weight (g)	209
Display
Screen	6.5-inch HD+ mini-drop display
Performance
Processor	MediaTek Helio G35 octa-core
RAM	3 GB
Internal storage	32 GB
Camera
Rear camera	13 MP + 8 MP + 2 MP + 2 MP quad camera
Front camera	8 MP
Battery
Battery	6000 mAh, 18W quick charging
Software
Operating system	realme UI, Android 10
Connectivity
Network	Dual SIM, 4G VoLTE
Wi-Fi / Bluetooth	Wi-Fi 802.11 a/b/g/n/ac, Bluetooth 5.0
Port	USB Type-C', 'realme C15 Summary
The realme C15 comes in a stylish Power Blue finish and pairs its 6.5-inch HD+ mini-drop display with the MediaTek Helio G35 octa-core processor, 3 GB of RAM and 32 GB of built-in storage, so everyday apps, games and multitasking stay smooth.

Photography is handled by a 13 MP + 8 MP + 2 MP + 2 MP quad camera setup on the back and a 8 MP front camera for selfies and video calls. Its 6000 mAh, 18W quick charging battery keeps you going through a full day of use.

The phone runs realme UI, Android 10, supports dual SIM 4G VoLTE and charges over USB Type-C. In the box: handset, charger, USB Type-C cable, SIM ejector tool, protective case and user guide.', '10999', '9999', 'Power Blue', 35, 'pdt-rm-c15-332.jpg', 1, NOW()
FROM brands b WHERE b.brand_name = 'realme' AND NOT EXISTS (SELECT 1 FROM products WHERE pdt_sku = 'RM-C15-332') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-rm-c15-332-back.jpg' FROM products p WHERE p.pdt_sku = 'RM-C15-332' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-rm-c15-332-back.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-rm-c15-332-front.jpg' FROM products p WHERE p.pdt_sku = 'RM-C15-332' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-rm-c15-332-front.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-rm-c15-332-studio.jpg' FROM products p WHERE p.pdt_sku = 'RM-C15-332' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-rm-c15-332-studio.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-rm-c15-332-angle.jpg' FROM products p WHERE p.pdt_sku = 'RM-C15-332' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-rm-c15-332-angle.jpg') LIMIT 1;

INSERT INTO products (brand_id, brand, pdt_sku, spl_offer_pdt, top_pdt, best_selling_pdt, featured_pdt, top_twenty_pdt, pdt_name, pdt_specification, pdt_desc, old_pdt_cost, new_pdt_cost, pdt_color, pdt_stk, pdt_image, is_active, created_at)
SELECT b.id, b.brand_name, 'MO-G5G-6128', 'no', 'no', 'no', 'yes', 'yes', 'moto g 5G (Volcanic Grey, 6GB RAM, 128GB Storage)', 'moto g 5G Full Specifications
General
Brand	Motorola
Model	moto g 5G
Colour	Volcanic Grey
Weight (g)	212
Display
Screen	6.7-inch FHD+ LTPS display
Performance
Processor	Qualcomm Snapdragon 750G 5G
RAM	6 GB
Internal storage	128 GB
Camera
Rear camera	48 MP + 8 MP + 2 MP triple camera
Front camera	16 MP
Battery
Battery	5000 mAh, 20W TurboPower
Software
Operating system	Android 10
Connectivity
Network	Dual SIM, 4G VoLTE, 5G
Wi-Fi / Bluetooth	Wi-Fi 802.11 a/b/g/n/ac, Bluetooth 5.0
Port	USB Type-C', 'moto g 5G Summary
The moto g 5G comes in a stylish Volcanic Grey finish and pairs its 6.7-inch FHD+ LTPS display with the Qualcomm Snapdragon 750G 5G processor, 6 GB of RAM and 128 GB of built-in storage, so everyday apps, games and multitasking stay smooth.

Photography is handled by a 48 MP + 8 MP + 2 MP triple camera setup on the back and a 16 MP front camera for selfies and video calls. Its 5000 mAh, 20W TurboPower battery keeps you going through a full day of use.

The phone runs Android 10, supports dual SIM 4G VoLTE and charges over USB Type-C. In the box: handset, charger, USB Type-C cable, SIM ejector tool, protective case and user guide.', '22999', '20999', 'Volcanic Grey', 15, 'pdt-mo-g5g-6128.jpg', 1, NOW()
FROM brands b WHERE b.brand_name = 'Motorola' AND NOT EXISTS (SELECT 1 FROM products WHERE pdt_sku = 'MO-G5G-6128') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-mo-g5g-6128-back.jpg' FROM products p WHERE p.pdt_sku = 'MO-G5G-6128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-mo-g5g-6128-back.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-mo-g5g-6128-front.jpg' FROM products p WHERE p.pdt_sku = 'MO-G5G-6128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-mo-g5g-6128-front.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-mo-g5g-6128-studio.jpg' FROM products p WHERE p.pdt_sku = 'MO-G5G-6128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-mo-g5g-6128-studio.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-mo-g5g-6128-angle.jpg' FROM products p WHERE p.pdt_sku = 'MO-G5G-6128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-mo-g5g-6128-angle.jpg') LIMIT 1;

INSERT INTO products (brand_id, brand, pdt_sku, spl_offer_pdt, top_pdt, best_selling_pdt, featured_pdt, top_twenty_pdt, pdt_name, pdt_specification, pdt_desc, old_pdt_cost, new_pdt_cost, pdt_color, pdt_stk, pdt_image, is_active, created_at)
SELECT b.id, b.brand_name, 'MO-G9PWR-464', 'yes', 'no', 'yes', 'no', 'no', 'moto g9 power (Electric Violet, 4GB RAM, 64GB Storage)', 'moto g9 power Full Specifications
General
Brand	Motorola
Model	moto g9 power
Colour	Electric Violet
Weight (g)	221
Display
Screen	6.8-inch HD+ Max Vision display
Performance
Processor	Qualcomm Snapdragon 662 octa-core
RAM	4 GB
Internal storage	64 GB
Camera
Rear camera	64 MP + 2 MP + 2 MP triple camera
Front camera	16 MP
Battery
Battery	6000 mAh, 20W TurboPower
Software
Operating system	Android 10
Connectivity
Network	Dual SIM, 4G VoLTE
Wi-Fi / Bluetooth	Wi-Fi 802.11 a/b/g/n/ac, Bluetooth 5.0
Port	USB Type-C', 'moto g9 power Summary
The moto g9 power comes in a stylish Electric Violet finish and pairs its 6.8-inch HD+ Max Vision display with the Qualcomm Snapdragon 662 octa-core processor, 4 GB of RAM and 64 GB of built-in storage, so everyday apps, games and multitasking stay smooth.

Photography is handled by a 64 MP + 2 MP + 2 MP triple camera setup on the back and a 16 MP front camera for selfies and video calls. Its 6000 mAh, 20W TurboPower battery keeps you going through a full day of use.

The phone runs Android 10, supports dual SIM 4G VoLTE and charges over USB Type-C. In the box: handset, charger, USB Type-C cable, SIM ejector tool, protective case and user guide.', '13999', '11999', 'Electric Violet', 3, 'pdt-mo-g9pwr-464.jpg', 1, NOW()
FROM brands b WHERE b.brand_name = 'Motorola' AND NOT EXISTS (SELECT 1 FROM products WHERE pdt_sku = 'MO-G9PWR-464') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-mo-g9pwr-464-back.jpg' FROM products p WHERE p.pdt_sku = 'MO-G9PWR-464' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-mo-g9pwr-464-back.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-mo-g9pwr-464-front.jpg' FROM products p WHERE p.pdt_sku = 'MO-G9PWR-464' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-mo-g9pwr-464-front.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-mo-g9pwr-464-studio.jpg' FROM products p WHERE p.pdt_sku = 'MO-G9PWR-464' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-mo-g9pwr-464-studio.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-mo-g9pwr-464-angle.jpg' FROM products p WHERE p.pdt_sku = 'MO-G9PWR-464' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-mo-g9pwr-464-angle.jpg') LIMIT 1;

INSERT INTO products (brand_id, brand, pdt_sku, spl_offer_pdt, top_pdt, best_selling_pdt, featured_pdt, top_twenty_pdt, pdt_name, pdt_specification, pdt_desc, old_pdt_cost, new_pdt_cost, pdt_color, pdt_stk, pdt_image, is_active, created_at)
SELECT b.id, b.brand_name, 'MO-1FUSP-6128', 'no', 'no', 'no', 'no', 'yes', 'motorola one fusion+ (Twilight Blue, 6GB RAM, 128GB Storage)', 'motorola one fusion+ Full Specifications
General
Brand	Motorola
Model	motorola one fusion+
Colour	Twilight Blue
Weight (g)	210
Display
Screen	6.5-inch FHD+ Total Vision display
Performance
Processor	Qualcomm Snapdragon 730G octa-core
RAM	6 GB
Internal storage	128 GB
Camera
Rear camera	64 MP + 8 MP + 5 MP + 2 MP quad camera
Front camera	16 MP pop-up
Battery
Battery	5000 mAh, 18W TurboPower
Software
Operating system	Android 10
Connectivity
Network	Dual SIM, 4G VoLTE
Wi-Fi / Bluetooth	Wi-Fi 802.11 a/b/g/n/ac, Bluetooth 5.0
Port	USB Type-C', 'motorola one fusion+ Summary
The motorola one fusion+ comes in a stylish Twilight Blue finish and pairs its 6.5-inch FHD+ Total Vision display with the Qualcomm Snapdragon 730G octa-core processor, 6 GB of RAM and 128 GB of built-in storage, so everyday apps, games and multitasking stay smooth.

Photography is handled by a 64 MP + 8 MP + 5 MP + 2 MP quad camera setup on the back and a 16 MP pop-up front camera for selfies and video calls. Its 5000 mAh, 18W TurboPower battery keeps you going through a full day of use.

The phone runs Android 10, supports dual SIM 4G VoLTE and charges over USB Type-C. In the box: handset, charger, USB Type-C cable, SIM ejector tool, protective case and user guide.', '18999', '16999', 'Twilight Blue', 20, 'pdt-mo-1fusp-6128.jpg', 1, NOW()
FROM brands b WHERE b.brand_name = 'Motorola' AND NOT EXISTS (SELECT 1 FROM products WHERE pdt_sku = 'MO-1FUSP-6128') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-mo-1fusp-6128-back.jpg' FROM products p WHERE p.pdt_sku = 'MO-1FUSP-6128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-mo-1fusp-6128-back.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-mo-1fusp-6128-front.jpg' FROM products p WHERE p.pdt_sku = 'MO-1FUSP-6128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-mo-1fusp-6128-front.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-mo-1fusp-6128-studio.jpg' FROM products p WHERE p.pdt_sku = 'MO-1FUSP-6128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-mo-1fusp-6128-studio.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-mo-1fusp-6128-angle.jpg' FROM products p WHERE p.pdt_sku = 'MO-1FUSP-6128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-mo-1fusp-6128-angle.jpg') LIMIT 1;

INSERT INTO products (brand_id, brand, pdt_sku, spl_offer_pdt, top_pdt, best_selling_pdt, featured_pdt, top_twenty_pdt, pdt_name, pdt_specification, pdt_desc, old_pdt_cost, new_pdt_cost, pdt_color, pdt_stk, pdt_image, is_active, created_at)
SELECT b.id, b.brand_name, 'OP-F17P-8128', 'no', 'no', 'no', 'yes', 'yes', 'OPPO F17 Pro (Matte Black, 8GB RAM, 128GB Storage)', 'OPPO F17 Pro Full Specifications
General
Brand	OPPO
Model	OPPO F17 Pro
Colour	Matte Black
Weight (g)	164
Display
Screen	6.43-inch FHD+ AMOLED display
Performance
Processor	MediaTek Helio P95 octa-core
RAM	8 GB
Internal storage	128 GB
Camera
Rear camera	48 MP + 8 MP + 2 MP + 2 MP quad camera
Front camera	16 MP + 2 MP dual
Battery
Battery	4015 mAh, 30W VOOC Flash Charge 4.0
Software
Operating system	ColorOS 7.2, Android 10
Connectivity
Network	Dual SIM, 4G VoLTE
Wi-Fi / Bluetooth	Wi-Fi 802.11 a/b/g/n/ac, Bluetooth 5.0
Port	USB Type-C', 'OPPO F17 Pro Summary
The OPPO F17 Pro comes in a stylish Matte Black finish and pairs its 6.43-inch FHD+ AMOLED display with the MediaTek Helio P95 octa-core processor, 8 GB of RAM and 128 GB of built-in storage, so everyday apps, games and multitasking stay smooth.

Photography is handled by a 48 MP + 8 MP + 2 MP + 2 MP quad camera setup on the back and a 16 MP + 2 MP dual front camera for selfies and video calls. Its 4015 mAh, 30W VOOC Flash Charge 4.0 battery keeps you going through a full day of use.

The phone runs ColorOS 7.2, Android 10, supports dual SIM 4G VoLTE and charges over USB Type-C. In the box: handset, charger, USB Type-C cable, SIM ejector tool, protective case and user guide.', '24990', '22990', 'Matte Black', 28, 'pdt-op-f17p-8128.jpg', 1, NOW()
FROM brands b WHERE b.brand_name = 'OPPO' AND NOT EXISTS (SELECT 1 FROM products WHERE pdt_sku = 'OP-F17P-8128') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-op-f17p-8128-back.jpg' FROM products p WHERE p.pdt_sku = 'OP-F17P-8128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-op-f17p-8128-back.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-op-f17p-8128-front.jpg' FROM products p WHERE p.pdt_sku = 'OP-F17P-8128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-op-f17p-8128-front.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-op-f17p-8128-studio.jpg' FROM products p WHERE p.pdt_sku = 'OP-F17P-8128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-op-f17p-8128-studio.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-op-f17p-8128-angle.jpg' FROM products p WHERE p.pdt_sku = 'OP-F17P-8128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-op-f17p-8128-angle.jpg') LIMIT 1;

INSERT INTO products (brand_id, brand, pdt_sku, spl_offer_pdt, top_pdt, best_selling_pdt, featured_pdt, top_twenty_pdt, pdt_name, pdt_specification, pdt_desc, old_pdt_cost, new_pdt_cost, pdt_color, pdt_stk, pdt_image, is_active, created_at)
SELECT b.id, b.brand_name, 'OP-RENO4P-8128', 'yes', 'no', 'yes', 'yes', 'yes', 'OPPO Reno4 Pro (Galactic Blue, 8GB RAM, 128GB Storage)', 'OPPO Reno4 Pro Full Specifications
General
Brand	OPPO
Model	OPPO Reno4 Pro
Colour	Galactic Blue
Weight (g)	161
Display
Screen	6.5-inch FHD+ 90Hz Super AMOLED curved display
Performance
Processor	Qualcomm Snapdragon 720G octa-core
RAM	8 GB
Internal storage	128 GB
Camera
Rear camera	48 MP + 8 MP + 2 MP + 2 MP quad camera
Front camera	32 MP
Battery
Battery	4000 mAh, 65W SuperVOOC 2.0
Software
Operating system	ColorOS 7.2, Android 10
Connectivity
Network	Dual SIM, 4G VoLTE
Wi-Fi / Bluetooth	Wi-Fi 802.11 a/b/g/n/ac, Bluetooth 5.0
Port	USB Type-C', 'OPPO Reno4 Pro Summary
The OPPO Reno4 Pro comes in a stylish Galactic Blue finish and pairs its 6.5-inch FHD+ 90Hz Super AMOLED curved display with the Qualcomm Snapdragon 720G octa-core processor, 8 GB of RAM and 128 GB of built-in storage, so everyday apps, games and multitasking stay smooth.

Photography is handled by a 48 MP + 8 MP + 2 MP + 2 MP quad camera setup on the back and a 32 MP front camera for selfies and video calls. Its 4000 mAh, 65W SuperVOOC 2.0 battery keeps you going through a full day of use.

The phone runs ColorOS 7.2, Android 10, supports dual SIM 4G VoLTE and charges over USB Type-C. In the box: handset, charger, USB Type-C cable, SIM ejector tool, protective case and user guide.', '37990', '34990', 'Galactic Blue', 12, 'pdt-op-reno4p-8128.jpg', 1, NOW()
FROM brands b WHERE b.brand_name = 'OPPO' AND NOT EXISTS (SELECT 1 FROM products WHERE pdt_sku = 'OP-RENO4P-8128') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-op-reno4p-8128-back.jpg' FROM products p WHERE p.pdt_sku = 'OP-RENO4P-8128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-op-reno4p-8128-back.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-op-reno4p-8128-front.jpg' FROM products p WHERE p.pdt_sku = 'OP-RENO4P-8128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-op-reno4p-8128-front.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-op-reno4p-8128-studio.jpg' FROM products p WHERE p.pdt_sku = 'OP-RENO4P-8128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-op-reno4p-8128-studio.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-op-reno4p-8128-angle.jpg' FROM products p WHERE p.pdt_sku = 'OP-RENO4P-8128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-op-reno4p-8128-angle.jpg') LIMIT 1;

INSERT INTO products (brand_id, brand, pdt_sku, spl_offer_pdt, top_pdt, best_selling_pdt, featured_pdt, top_twenty_pdt, pdt_name, pdt_specification, pdt_desc, old_pdt_cost, new_pdt_cost, pdt_color, pdt_stk, pdt_image, is_active, created_at)
SELECT b.id, b.brand_name, 'OP-A53-464', 'no', 'no', 'no', 'no', 'no', 'OPPO A53 (Fancy Blue, 4GB RAM, 64GB Storage)', 'OPPO A53 Full Specifications
General
Brand	OPPO
Model	OPPO A53
Colour	Fancy Blue
Weight (g)	186
Display
Screen	6.5-inch HD+ 90Hz punch-hole display
Performance
Processor	Qualcomm Snapdragon 460 octa-core
RAM	4 GB
Internal storage	64 GB
Camera
Rear camera	13 MP + 2 MP + 2 MP triple camera
Front camera	16 MP
Battery
Battery	5000 mAh, 18W fast charging
Software
Operating system	ColorOS 7.2, Android 10
Connectivity
Network	Dual SIM, 4G VoLTE
Wi-Fi / Bluetooth	Wi-Fi 802.11 a/b/g/n/ac, Bluetooth 5.0
Port	USB Type-C', 'OPPO A53 Summary
The OPPO A53 comes in a stylish Fancy Blue finish and pairs its 6.5-inch HD+ 90Hz punch-hole display with the Qualcomm Snapdragon 460 octa-core processor, 4 GB of RAM and 64 GB of built-in storage, so everyday apps, games and multitasking stay smooth.

Photography is handled by a 13 MP + 2 MP + 2 MP triple camera setup on the back and a 16 MP front camera for selfies and video calls. Its 5000 mAh, 18W fast charging battery keeps you going through a full day of use.

The phone runs ColorOS 7.2, Android 10, supports dual SIM 4G VoLTE and charges over USB Type-C. In the box: handset, charger, USB Type-C cable, SIM ejector tool, protective case and user guide.', '15990', '12990', 'Fancy Blue', 30, 'pdt-op-a53-464.jpg', 1, NOW()
FROM brands b WHERE b.brand_name = 'OPPO' AND NOT EXISTS (SELECT 1 FROM products WHERE pdt_sku = 'OP-A53-464') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-op-a53-464-back.jpg' FROM products p WHERE p.pdt_sku = 'OP-A53-464' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-op-a53-464-back.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-op-a53-464-front.jpg' FROM products p WHERE p.pdt_sku = 'OP-A53-464' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-op-a53-464-front.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-op-a53-464-studio.jpg' FROM products p WHERE p.pdt_sku = 'OP-A53-464' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-op-a53-464-studio.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-op-a53-464-angle.jpg' FROM products p WHERE p.pdt_sku = 'OP-A53-464' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-op-a53-464-angle.jpg') LIMIT 1;

INSERT INTO products (brand_id, brand, pdt_sku, spl_offer_pdt, top_pdt, best_selling_pdt, featured_pdt, top_twenty_pdt, pdt_name, pdt_specification, pdt_desc, old_pdt_cost, new_pdt_cost, pdt_color, pdt_stk, pdt_image, is_active, created_at)
SELECT b.id, b.brand_name, 'AS-ROG3-8128', 'yes', 'no', 'no', 'yes', 'yes', 'ASUS ROG Phone 3 (Black Glare, 8GB RAM, 128GB Storage)', 'ASUS ROG Phone 3 Full Specifications
General
Brand	ASUS
Model	ASUS ROG Phone 3
Colour	Black Glare
Weight (g)	240
Display
Screen	6.59-inch FHD+ 144Hz AMOLED display
Performance
Processor	Qualcomm Snapdragon 865+ octa-core
RAM	8 GB
Internal storage	128 GB
Camera
Rear camera	64 MP + 13 MP + 5 MP triple camera
Front camera	24 MP
Battery
Battery	6000 mAh, 30W HyperCharge
Software
Operating system	ROG UI, Android 10
Connectivity
Network	Dual SIM, 4G VoLTE
Wi-Fi / Bluetooth	Wi-Fi 802.11 a/b/g/n/ac, Bluetooth 5.0
Port	USB Type-C', 'ASUS ROG Phone 3 Summary
The ASUS ROG Phone 3 comes in a stylish Black Glare finish and pairs its 6.59-inch FHD+ 144Hz AMOLED display with the Qualcomm Snapdragon 865+ octa-core processor, 8 GB of RAM and 128 GB of built-in storage, so everyday apps, games and multitasking stay smooth.

Photography is handled by a 64 MP + 13 MP + 5 MP triple camera setup on the back and a 24 MP front camera for selfies and video calls. Its 6000 mAh, 30W HyperCharge battery keeps you going through a full day of use.

The phone runs ROG UI, Android 10, supports dual SIM 4G VoLTE and charges over USB Type-C. In the box: handset, charger, USB Type-C cable, SIM ejector tool, protective case and user guide.', '49999', '46999', 'Black Glare', 8, 'pdt-as-rog3-8128.jpg', 1, NOW()
FROM brands b WHERE b.brand_name = 'ASUS' AND NOT EXISTS (SELECT 1 FROM products WHERE pdt_sku = 'AS-ROG3-8128') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-as-rog3-8128-back.jpg' FROM products p WHERE p.pdt_sku = 'AS-ROG3-8128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-as-rog3-8128-back.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-as-rog3-8128-front.jpg' FROM products p WHERE p.pdt_sku = 'AS-ROG3-8128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-as-rog3-8128-front.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-as-rog3-8128-studio.jpg' FROM products p WHERE p.pdt_sku = 'AS-ROG3-8128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-as-rog3-8128-studio.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-as-rog3-8128-angle.jpg' FROM products p WHERE p.pdt_sku = 'AS-ROG3-8128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-as-rog3-8128-angle.jpg') LIMIT 1;

INSERT INTO products (brand_id, brand, pdt_sku, spl_offer_pdt, top_pdt, best_selling_pdt, featured_pdt, top_twenty_pdt, pdt_name, pdt_specification, pdt_desc, old_pdt_cost, new_pdt_cost, pdt_color, pdt_stk, pdt_image, is_active, created_at)
SELECT b.id, b.brand_name, 'AS-ZF7P-8256', 'no', 'no', 'no', 'no', 'yes', 'ASUS ZenFone 7 Pro (Aurora Black, 8GB RAM, 256GB Storage)', 'ASUS ZenFone 7 Pro Full Specifications
General
Brand	ASUS
Model	ASUS ZenFone 7 Pro
Colour	Aurora Black
Weight (g)	230
Display
Screen	6.67-inch FHD+ 90Hz AMOLED NanoEdge display
Performance
Processor	Qualcomm Snapdragon 865+ octa-core
RAM	8 GB
Internal storage	256 GB
Camera
Rear camera	64 MP + 12 MP + 8 MP flip camera
Front camera	Flip camera (same as rear)
Battery
Battery	5000 mAh, 30W fast charging
Software
Operating system	ZenUI 7, Android 10
Connectivity
Network	Dual SIM, 4G VoLTE
Wi-Fi / Bluetooth	Wi-Fi 802.11 a/b/g/n/ac, Bluetooth 5.0
Port	USB Type-C', 'ASUS ZenFone 7 Pro Summary
The ASUS ZenFone 7 Pro comes in a stylish Aurora Black finish and pairs its 6.67-inch FHD+ 90Hz AMOLED NanoEdge display with the Qualcomm Snapdragon 865+ octa-core processor, 8 GB of RAM and 256 GB of built-in storage, so everyday apps, games and multitasking stay smooth.

Photography is handled by a 64 MP + 12 MP + 8 MP flip camera setup on the back and a Flip camera (same as rear) front camera for selfies and video calls. Its 5000 mAh, 30W fast charging battery keeps you going through a full day of use.

The phone runs ZenUI 7, Android 10, supports dual SIM 4G VoLTE and charges over USB Type-C. In the box: handset, charger, USB Type-C cable, SIM ejector tool, protective case and user guide.', '59999', '54999', 'Aurora Black', 5, 'pdt-as-zf7p-8256.jpg', 1, NOW()
FROM brands b WHERE b.brand_name = 'ASUS' AND NOT EXISTS (SELECT 1 FROM products WHERE pdt_sku = 'AS-ZF7P-8256') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-as-zf7p-8256-back.jpg' FROM products p WHERE p.pdt_sku = 'AS-ZF7P-8256' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-as-zf7p-8256-back.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-as-zf7p-8256-front.jpg' FROM products p WHERE p.pdt_sku = 'AS-ZF7P-8256' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-as-zf7p-8256-front.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-as-zf7p-8256-studio.jpg' FROM products p WHERE p.pdt_sku = 'AS-ZF7P-8256' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-as-zf7p-8256-studio.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-as-zf7p-8256-angle.jpg' FROM products p WHERE p.pdt_sku = 'AS-ZF7P-8256' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-as-zf7p-8256-angle.jpg') LIMIT 1;

INSERT INTO products (brand_id, brand, pdt_sku, spl_offer_pdt, top_pdt, best_selling_pdt, featured_pdt, top_twenty_pdt, pdt_name, pdt_specification, pdt_desc, old_pdt_cost, new_pdt_cost, pdt_color, pdt_stk, pdt_image, is_active, created_at)
SELECT b.id, b.brand_name, 'SA-S20FE-8128', 'yes', 'no', 'yes', 'yes', 'yes', 'Samsung Galaxy S20 FE (Cloud Navy, 8GB RAM, 128GB Storage)', 'Samsung Galaxy S20 FE Full Specifications
General
Brand	Samsung
Model	Samsung Galaxy S20 FE
Colour	Cloud Navy
Weight (g)	190
Display
Screen	6.5-inch FHD+ 120Hz Super AMOLED Infinity-O display
Performance
Processor	Samsung Exynos 990 octa-core
RAM	8 GB
Internal storage	128 GB
Camera
Rear camera	12 MP + 12 MP + 8 MP triple camera
Front camera	32 MP
Battery
Battery	4500 mAh, 25W super fast charging
Software
Operating system	One UI 2.5, Android 10
Connectivity
Network	Dual SIM, 4G VoLTE
Wi-Fi / Bluetooth	Wi-Fi 802.11 a/b/g/n/ac, Bluetooth 5.0
Port	USB Type-C', 'Samsung Galaxy S20 FE Summary
The Samsung Galaxy S20 FE comes in a stylish Cloud Navy finish and pairs its 6.5-inch FHD+ 120Hz Super AMOLED Infinity-O display with the Samsung Exynos 990 octa-core processor, 8 GB of RAM and 128 GB of built-in storage, so everyday apps, games and multitasking stay smooth.

Photography is handled by a 12 MP + 12 MP + 8 MP triple camera setup on the back and a 32 MP front camera for selfies and video calls. Its 4500 mAh, 25W super fast charging battery keeps you going through a full day of use.

The phone runs One UI 2.5, Android 10, supports dual SIM 4G VoLTE and charges over USB Type-C. In the box: handset, charger, USB Type-C cable, SIM ejector tool, protective case and user guide.', '49999', '40999', 'Cloud Navy', 16, 'pdt-sa-s20fe-8128.jpg', 1, NOW()
FROM brands b WHERE b.brand_name = 'Samsung' AND NOT EXISTS (SELECT 1 FROM products WHERE pdt_sku = 'SA-S20FE-8128') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-sa-s20fe-8128-back.jpg' FROM products p WHERE p.pdt_sku = 'SA-S20FE-8128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-sa-s20fe-8128-back.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-sa-s20fe-8128-front.jpg' FROM products p WHERE p.pdt_sku = 'SA-S20FE-8128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-sa-s20fe-8128-front.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-sa-s20fe-8128-studio.jpg' FROM products p WHERE p.pdt_sku = 'SA-S20FE-8128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-sa-s20fe-8128-studio.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-sa-s20fe-8128-angle.jpg' FROM products p WHERE p.pdt_sku = 'SA-S20FE-8128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-sa-s20fe-8128-angle.jpg') LIMIT 1;

INSERT INTO products (brand_id, brand, pdt_sku, spl_offer_pdt, top_pdt, best_selling_pdt, featured_pdt, top_twenty_pdt, pdt_name, pdt_specification, pdt_desc, old_pdt_cost, new_pdt_cost, pdt_color, pdt_stk, pdt_image, is_active, created_at)
SELECT b.id, b.brand_name, 'SA-M31-6128', 'no', 'no', 'yes', 'no', 'yes', 'Samsung Galaxy M31 (Ocean Blue, 6GB RAM, 128GB Storage)', 'Samsung Galaxy M31 Full Specifications
General
Brand	Samsung
Model	Samsung Galaxy M31
Colour	Ocean Blue
Weight (g)	191
Display
Screen	6.4-inch FHD+ sAMOLED Infinity-U display
Performance
Processor	Samsung Exynos 9611 octa-core
RAM	6 GB
Internal storage	128 GB
Camera
Rear camera	64 MP + 8 MP + 5 MP + 5 MP quad camera
Front camera	32 MP
Battery
Battery	6000 mAh, 15W fast charging
Software
Operating system	One UI 2.0, Android 10
Connectivity
Network	Dual SIM, 4G VoLTE
Wi-Fi / Bluetooth	Wi-Fi 802.11 a/b/g/n/ac, Bluetooth 5.0
Port	USB Type-C', 'Samsung Galaxy M31 Summary
The Samsung Galaxy M31 comes in a stylish Ocean Blue finish and pairs its 6.4-inch FHD+ sAMOLED Infinity-U display with the Samsung Exynos 9611 octa-core processor, 6 GB of RAM and 128 GB of built-in storage, so everyday apps, games and multitasking stay smooth.

Photography is handled by a 64 MP + 8 MP + 5 MP + 5 MP quad camera setup on the back and a 32 MP front camera for selfies and video calls. Its 6000 mAh, 15W fast charging battery keeps you going through a full day of use.

The phone runs One UI 2.0, Android 10, supports dual SIM 4G VoLTE and charges over USB Type-C. In the box: handset, charger, USB Type-C cable, SIM ejector tool, protective case and user guide.', '19999', '16499', 'Ocean Blue', 26, 'pdt-sa-m31-6128.jpg', 1, NOW()
FROM brands b WHERE b.brand_name = 'Samsung' AND NOT EXISTS (SELECT 1 FROM products WHERE pdt_sku = 'SA-M31-6128') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-sa-m31-6128-back.jpg' FROM products p WHERE p.pdt_sku = 'SA-M31-6128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-sa-m31-6128-back.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-sa-m31-6128-front.jpg' FROM products p WHERE p.pdt_sku = 'SA-M31-6128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-sa-m31-6128-front.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-sa-m31-6128-studio.jpg' FROM products p WHERE p.pdt_sku = 'SA-M31-6128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-sa-m31-6128-studio.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-sa-m31-6128-angle.jpg' FROM products p WHERE p.pdt_sku = 'SA-M31-6128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-sa-m31-6128-angle.jpg') LIMIT 1;

INSERT INTO products (brand_id, brand, pdt_sku, spl_offer_pdt, top_pdt, best_selling_pdt, featured_pdt, top_twenty_pdt, pdt_name, pdt_specification, pdt_desc, old_pdt_cost, new_pdt_cost, pdt_color, pdt_stk, pdt_image, is_active, created_at)
SELECT b.id, b.brand_name, 'OPL-NORD-8128', 'no', 'no', 'yes', 'yes', 'yes', 'OnePlus Nord 5G (Blue Marble, 8GB RAM, 128GB Storage)', 'OnePlus Nord 5G Full Specifications
General
Brand	OnePlus
Model	OnePlus Nord 5G
Colour	Blue Marble
Weight (g)	184
Display
Screen	6.44-inch FHD+ 90Hz Fluid AMOLED display
Performance
Processor	Qualcomm Snapdragon 765G 5G
RAM	8 GB
Internal storage	128 GB
Camera
Rear camera	48 MP + 8 MP + 5 MP + 2 MP quad camera
Front camera	32 MP + 8 MP dual
Battery
Battery	4115 mAh, Warp Charge 30T
Software
Operating system	OxygenOS 10.5, Android 10
Connectivity
Network	Dual SIM, 4G VoLTE, 5G
Wi-Fi / Bluetooth	Wi-Fi 802.11 a/b/g/n/ac, Bluetooth 5.0
Port	USB Type-C', 'OnePlus Nord 5G Summary
The OnePlus Nord 5G comes in a stylish Blue Marble finish and pairs its 6.44-inch FHD+ 90Hz Fluid AMOLED display with the Qualcomm Snapdragon 765G 5G processor, 8 GB of RAM and 128 GB of built-in storage, so everyday apps, games and multitasking stay smooth.

Photography is handled by a 48 MP + 8 MP + 5 MP + 2 MP quad camera setup on the back and a 32 MP + 8 MP dual front camera for selfies and video calls. Its 4115 mAh, Warp Charge 30T battery keeps you going through a full day of use.

The phone runs OxygenOS 10.5, Android 10, supports dual SIM 4G VoLTE and charges over USB Type-C. In the box: handset, charger, USB Type-C cable, SIM ejector tool, protective case and user guide.', '29999', '27999', 'Blue Marble', 20, 'pdt-opl-nord-8128.jpg', 1, NOW()
FROM brands b WHERE b.brand_name = 'OnePlus' AND NOT EXISTS (SELECT 1 FROM products WHERE pdt_sku = 'OPL-NORD-8128') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-opl-nord-8128-back.jpg' FROM products p WHERE p.pdt_sku = 'OPL-NORD-8128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-opl-nord-8128-back.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-opl-nord-8128-front.jpg' FROM products p WHERE p.pdt_sku = 'OPL-NORD-8128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-opl-nord-8128-front.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-opl-nord-8128-studio.jpg' FROM products p WHERE p.pdt_sku = 'OPL-NORD-8128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-opl-nord-8128-studio.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-opl-nord-8128-angle.jpg' FROM products p WHERE p.pdt_sku = 'OPL-NORD-8128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-opl-nord-8128-angle.jpg') LIMIT 1;

INSERT INTO products (brand_id, brand, pdt_sku, spl_offer_pdt, top_pdt, best_selling_pdt, featured_pdt, top_twenty_pdt, pdt_name, pdt_specification, pdt_desc, old_pdt_cost, new_pdt_cost, pdt_color, pdt_stk, pdt_image, is_active, created_at)
SELECT b.id, b.brand_name, 'GO-PIX5-8128', 'no', 'no', 'no', 'yes', 'yes', 'Google Pixel 5 (Sorta Sage, 8GB RAM, 128GB Storage)', 'Google Pixel 5 Full Specifications
General
Brand	Google
Model	Google Pixel 5
Colour	Sorta Sage
Weight (g)	151
Display
Screen	6.0-inch FHD+ 90Hz OLED Smooth Display
Performance
Processor	Qualcomm Snapdragon 765G 5G
RAM	8 GB
Internal storage	128 GB
Camera
Rear camera	12.2 MP + 16 MP ultra-wide dual camera
Front camera	8 MP
Battery
Battery	4080 mAh, 18W fast + wireless charging
Software
Operating system	Android 11
Connectivity
Network	Dual SIM, 4G VoLTE, 5G
Wi-Fi / Bluetooth	Wi-Fi 802.11 a/b/g/n/ac, Bluetooth 5.0
Port	USB Type-C', 'Google Pixel 5 Summary
The Google Pixel 5 comes in a stylish Sorta Sage finish and pairs its 6.0-inch FHD+ 90Hz OLED Smooth Display with the Qualcomm Snapdragon 765G 5G processor, 8 GB of RAM and 128 GB of built-in storage, so everyday apps, games and multitasking stay smooth.

Photography is handled by a 12.2 MP + 16 MP ultra-wide dual camera setup on the back and a 8 MP front camera for selfies and video calls. Its 4080 mAh, 18W fast + wireless charging battery keeps you going through a full day of use.

The phone runs Android 11, supports dual SIM 4G VoLTE and charges over USB Type-C. In the box: handset, charger, USB Type-C cable, SIM ejector tool, protective case and user guide.', '74999', '69999', 'Sorta Sage', 10, 'pdt-go-pix5-8128.jpg', 1, NOW()
FROM brands b WHERE b.brand_name = 'Google' AND NOT EXISTS (SELECT 1 FROM products WHERE pdt_sku = 'GO-PIX5-8128') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-go-pix5-8128-back.jpg' FROM products p WHERE p.pdt_sku = 'GO-PIX5-8128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-go-pix5-8128-back.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-go-pix5-8128-front.jpg' FROM products p WHERE p.pdt_sku = 'GO-PIX5-8128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-go-pix5-8128-front.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-go-pix5-8128-studio.jpg' FROM products p WHERE p.pdt_sku = 'GO-PIX5-8128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-go-pix5-8128-studio.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-go-pix5-8128-angle.jpg' FROM products p WHERE p.pdt_sku = 'GO-PIX5-8128' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-go-pix5-8128-angle.jpg') LIMIT 1;

INSERT INTO products (brand_id, brand, pdt_sku, spl_offer_pdt, top_pdt, best_selling_pdt, featured_pdt, top_twenty_pdt, pdt_name, pdt_specification, pdt_desc, old_pdt_cost, new_pdt_cost, pdt_color, pdt_stk, pdt_image, is_active, created_at)
SELECT b.id, b.brand_name, 'NO-54-464', 'no', 'no', 'no', 'no', 'no', 'Nokia 5.4 (Polar Night, 4GB RAM, 64GB Storage)', 'Nokia 5.4 Full Specifications
General
Brand	Nokia
Model	Nokia 5.4
Colour	Polar Night
Weight (g)	181
Display
Screen	6.39-inch HD+ punch-hole display
Performance
Processor	Qualcomm Snapdragon 662 octa-core
RAM	4 GB
Internal storage	64 GB
Camera
Rear camera	48 MP + 5 MP + 2 MP + 2 MP quad camera
Front camera	16 MP
Battery
Battery	4000 mAh, 10W charging
Software
Operating system	Android 10 (Android One)
Connectivity
Network	Dual SIM, 4G VoLTE
Wi-Fi / Bluetooth	Wi-Fi 802.11 a/b/g/n/ac, Bluetooth 5.0
Port	USB Type-C', 'Nokia 5.4 Summary
The Nokia 5.4 comes in a stylish Polar Night finish and pairs its 6.39-inch HD+ punch-hole display with the Qualcomm Snapdragon 662 octa-core processor, 4 GB of RAM and 64 GB of built-in storage, so everyday apps, games and multitasking stay smooth.

Photography is handled by a 48 MP + 5 MP + 2 MP + 2 MP quad camera setup on the back and a 16 MP front camera for selfies and video calls. Its 4000 mAh, 10W charging battery keeps you going through a full day of use.

The phone runs Android 10 (Android One), supports dual SIM 4G VoLTE and charges over USB Type-C. In the box: handset, charger, USB Type-C cable, SIM ejector tool, protective case and user guide.', '15499', '13999', 'Polar Night', 24, 'pdt-no-54-464.jpg', 1, NOW()
FROM brands b WHERE b.brand_name = 'Nokia' AND NOT EXISTS (SELECT 1 FROM products WHERE pdt_sku = 'NO-54-464') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-no-54-464-back.jpg' FROM products p WHERE p.pdt_sku = 'NO-54-464' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-no-54-464-back.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-no-54-464-front.jpg' FROM products p WHERE p.pdt_sku = 'NO-54-464' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-no-54-464-front.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-no-54-464-studio.jpg' FROM products p WHERE p.pdt_sku = 'NO-54-464' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-no-54-464-studio.jpg') LIMIT 1;
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'pdt-no-54-464-angle.jpg' FROM products p WHERE p.pdt_sku = 'NO-54-464' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'pdt-no-54-464-angle.jpg') LIMIT 1;

-- Gallery views for existing products that had none
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-1-studio.jpg' FROM products p WHERE p.id = 1 AND p.pdt_image = '1602475680.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-1-studio.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-1-left.jpg' FROM products p WHERE p.id = 1 AND p.pdt_image = '1602475680.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-1-left.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-1-right.jpg' FROM products p WHERE p.id = 1 AND p.pdt_image = '1602475680.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-1-right.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-3-studio.jpg' FROM products p WHERE p.id = 3 AND p.pdt_image = '1602477176.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-3-studio.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-3-left.jpg' FROM products p WHERE p.id = 3 AND p.pdt_image = '1602477176.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-3-left.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-3-right.jpg' FROM products p WHERE p.id = 3 AND p.pdt_image = '1602477176.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-3-right.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-6-studio.jpg' FROM products p WHERE p.id = 6 AND p.pdt_image = '1602478384.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-6-studio.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-6-left.jpg' FROM products p WHERE p.id = 6 AND p.pdt_image = '1602478384.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-6-left.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-6-right.jpg' FROM products p WHERE p.id = 6 AND p.pdt_image = '1602478384.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-6-right.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-7-studio.jpg' FROM products p WHERE p.id = 7 AND p.pdt_image = '1602479782.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-7-studio.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-7-left.jpg' FROM products p WHERE p.id = 7 AND p.pdt_image = '1602479782.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-7-left.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-7-right.jpg' FROM products p WHERE p.id = 7 AND p.pdt_image = '1602479782.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-7-right.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-8-studio.jpg' FROM products p WHERE p.id = 8 AND p.pdt_image = '1602480245.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-8-studio.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-8-left.jpg' FROM products p WHERE p.id = 8 AND p.pdt_image = '1602480245.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-8-left.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-8-right.jpg' FROM products p WHERE p.id = 8 AND p.pdt_image = '1602480245.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-8-right.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-9-studio.jpg' FROM products p WHERE p.id = 9 AND p.pdt_image = '1602480383.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-9-studio.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-9-left.jpg' FROM products p WHERE p.id = 9 AND p.pdt_image = '1602480383.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-9-left.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-9-right.jpg' FROM products p WHERE p.id = 9 AND p.pdt_image = '1602480383.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-9-right.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-10-studio.jpg' FROM products p WHERE p.id = 10 AND p.pdt_image = '1602480646.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-10-studio.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-10-left.jpg' FROM products p WHERE p.id = 10 AND p.pdt_image = '1602480646.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-10-left.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-10-right.jpg' FROM products p WHERE p.id = 10 AND p.pdt_image = '1602480646.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-10-right.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-11-studio.jpg' FROM products p WHERE p.id = 11 AND p.pdt_image = '1602481060.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-11-studio.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-11-left.jpg' FROM products p WHERE p.id = 11 AND p.pdt_image = '1602481060.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-11-left.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-11-right.jpg' FROM products p WHERE p.id = 11 AND p.pdt_image = '1602481060.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-11-right.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-12-studio.jpg' FROM products p WHERE p.id = 12 AND p.pdt_image = '1602481373.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-12-studio.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-12-left.jpg' FROM products p WHERE p.id = 12 AND p.pdt_image = '1602481373.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-12-left.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-12-right.jpg' FROM products p WHERE p.id = 12 AND p.pdt_image = '1602481373.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-12-right.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-13-studio.jpg' FROM products p WHERE p.id = 13 AND p.pdt_image = '1602481513.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-13-studio.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-13-left.jpg' FROM products p WHERE p.id = 13 AND p.pdt_image = '1602481513.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-13-left.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-13-right.jpg' FROM products p WHERE p.id = 13 AND p.pdt_image = '1602481513.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-13-right.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-14-studio.jpg' FROM products p WHERE p.id = 14 AND p.pdt_image = '1602481880.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-14-studio.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-14-left.jpg' FROM products p WHERE p.id = 14 AND p.pdt_image = '1602481880.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-14-left.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-14-right.jpg' FROM products p WHERE p.id = 14 AND p.pdt_image = '1602481880.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-14-right.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-15-studio.jpg' FROM products p WHERE p.id = 15 AND p.pdt_image = '1602485560.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-15-studio.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-15-left.jpg' FROM products p WHERE p.id = 15 AND p.pdt_image = '1602485560.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-15-left.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-15-right.jpg' FROM products p WHERE p.id = 15 AND p.pdt_image = '1602485560.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-15-right.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-16-studio.jpg' FROM products p WHERE p.id = 16 AND p.pdt_image = '1602486052.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-16-studio.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-16-left.jpg' FROM products p WHERE p.id = 16 AND p.pdt_image = '1602486052.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-16-left.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-16-right.jpg' FROM products p WHERE p.id = 16 AND p.pdt_image = '1602486052.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-16-right.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-17-studio.jpg' FROM products p WHERE p.id = 17 AND p.pdt_image = '1602486322.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-17-studio.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-17-left.jpg' FROM products p WHERE p.id = 17 AND p.pdt_image = '1602486322.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-17-left.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-17-right.jpg' FROM products p WHERE p.id = 17 AND p.pdt_image = '1602486322.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-17-right.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-18-studio.jpg' FROM products p WHERE p.id = 18 AND p.pdt_image = '1602486722.png' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-18-studio.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-18-left.jpg' FROM products p WHERE p.id = 18 AND p.pdt_image = '1602486722.png' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-18-left.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-18-right.jpg' FROM products p WHERE p.id = 18 AND p.pdt_image = '1602486722.png' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-18-right.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-19-studio.jpg' FROM products p WHERE p.id = 19 AND p.pdt_image = '1602487193.jpeg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-19-studio.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-19-left.jpg' FROM products p WHERE p.id = 19 AND p.pdt_image = '1602487193.jpeg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-19-left.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-19-right.jpg' FROM products p WHERE p.id = 19 AND p.pdt_image = '1602487193.jpeg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-19-right.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-20-studio.jpg' FROM products p WHERE p.id = 20 AND p.pdt_image = '1602487551.jpeg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-20-studio.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-20-left.jpg' FROM products p WHERE p.id = 20 AND p.pdt_image = '1602487551.jpeg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-20-left.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-20-right.jpg' FROM products p WHERE p.id = 20 AND p.pdt_image = '1602487551.jpeg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-20-right.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-21-studio.jpg' FROM products p WHERE p.id = 21 AND p.pdt_image = '1602487828.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-21-studio.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-21-left.jpg' FROM products p WHERE p.id = 21 AND p.pdt_image = '1602487828.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-21-left.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-21-right.jpg' FROM products p WHERE p.id = 21 AND p.pdt_image = '1602487828.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-21-right.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-22-studio.jpg' FROM products p WHERE p.id = 22 AND p.pdt_image = '1602488083.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-22-studio.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-22-left.jpg' FROM products p WHERE p.id = 22 AND p.pdt_image = '1602488083.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-22-left.jpg');
INSERT INTO multi_image (brand_id, pdt_id, pdt_color, multi_pdt_image) SELECT p.brand_id, p.id, p.pdt_color, 'gal-22-right.jpg' FROM products p WHERE p.id = 22 AND p.pdt_image = '1602488083.jpg' AND NOT EXISTS (SELECT 1 FROM multi_image WHERE multi_pdt_image = 'gal-22-right.jpg');
