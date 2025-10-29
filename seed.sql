-- seed.sql
USE veloshop;

INSERT INTO types (name) VALUES
 ('Горный (MTB)'),
 ('Городской (Urban)'),
 ('Гравийный (Gravel)'),
 ('Подростковый'),
 ('Шоссейный'),
 ('Электровелосипед');

INSERT INTO brands (name) VALUES
 ('Cube'), ('Merida'), ('Trek'), ('Giant'), ('Specialized'), ('Stels'), ('Forward');

INSERT INTO products (name, type_id, brand_id, description, price, image_url) VALUES
('Cube Aim Pro 29 (2025)', 1, 1, 'Жёсткий хардтэйл 29" с гидравлическими тормозами и трансмиссией Shimano Cues 1x9.', 88200,
 'https://www.gambacicli.com/media/catalog/product/cache/e246aa750e2d641e9b1e0568a5fcd6ca/c/u/cube-aim-pro-black-n-slateblack.jpg'),
('Cube Attention 29', 1, 1, 'Кросс‑кантрийный хардтэйл с вилкой RockShox Judy и трансмиссией Shimano Deore 2x11.', 118000,
 'https://www.rabe-bike.de/img/900/600/resize/catalog/product/6/0/603100_f1_00_3.jpg'),
('Cube Nuroad', 3, 1, 'Гравийный велосипед на алюминиевой раме, шины 40 мм — комфорт на грейдере и плохом асфальте.', 135000,
 'https://cdn.velostrana.ru/upload/models/velo/62434/full.jpg'),
('Merida Big Nine 100', 1, 2, 'Надёжный MTB 29" на пневмовилке и гидравлических тормозах.', 105000,
 'https://mtbdatabase.com/wp-content/uploads/2024/08/2025-Merida-BIG.NINE-100.jpg'),
('Merida Scultura 200', 5, 2, 'Базовый шоссейный велосипед на алюминиевой раме с механическими дисковыми тормозами.', 118000,
 'https://roadbikedatabase.com/wp-content/uploads/2023/12/2024-Merida-SCULTURA-200.jpg'),
('Trek Marlin 5', 1, 3, 'Популярный начальный MTB — универсален для города и парков.', 99000,
 'https://mtbdatabase.com/wp-content/uploads/2024/05/2024-Trek-Marlin-5.jpg'),
('Trek Domane AL 2', 5, 3, 'Дорожный велосипед для шоссе и фитнеса с комфортной геометрией.', 135000,
 'https://roadbikedatabase.com/wp-content/uploads/2021/09/2022-Trek-Domane-AL-2.jpg'),
('Giant Talon 2', 1, 4, 'Классический хардтэйл Giant для первых трейлов, 27.5/29".', 98000,
 'https://mtbdatabase.com/wp-content/uploads/2023/06/2024-Giant-Talon-2.jpg'),
('Giant Escape 3', 2, 4, 'Лёгкий городской/фитнес‑велосипед на 700C.', 73000,
 'https://roadbikedatabase.com/wp-content/uploads/2023/05/2023-Giant-Escape-3.jpg'),
('Specialized Rockhopper', 1, 5, 'MTB для начинающих и продвинутых райдеров: лёгкая рама и надёжные компоненты.', 110000,
 'https://mtbdatabase.com/wp-content/uploads/2020/06/2021-Specialized-Rockhopper.jpg'),
('Stels Navigator Teen 26', 4, 6, 'Подростковый MTB 26" — простая и надёжная комплектация.', 42000,
 'https://upload.wikimedia.org/wikipedia/commons/thumb/2/24/Bicycle_mountain_hardtail_example.jpg/640px-Bicycle_mountain_hardtail_example.jpg'),
('Forward Berlin E1.0', 6, 7, 'Городской электровелосипед Forward серии E — комфортная посадка и помощь электродвигателя.', 168000,
 'https://cdn.velostrana.ru/upload/models/velo/64134/full.jpg');
