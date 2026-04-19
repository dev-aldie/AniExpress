

USE aniexpress_db;

-- Re-capture farmer profile ID
SET @farmer_id = (
  SELECT fp.id
  FROM farmer_profiles fp
  INNER JOIN users u ON fp.user_id = u.id
  WHERE u.email = 'malapadmeranet@gmail.com'
  LIMIT 1
);

-- ============================================================
-- FRUITS (category_id = 2)
-- ============================================================

-- Mangga (Mango)
INSERT INTO products (farmer_id, category_id, name, description, price, unit, stock, badge, rating, review_count, is_active)
VALUES (@farmer_id, 2, 'Mangga (Mango)',
  'Sweet and ripe Philippine mangoes fresh from the farm. Perfect for eating fresh, making smoothies, or halo-halo. Sold per kilogram.',
  80.00, 'kg', 150, 'new', 4.9, 30, 1);

-- Saging (Banana)
INSERT INTO products (farmer_id, category_id, name, description, price, unit, stock, badge, rating, review_count, is_active)
VALUES (@farmer_id, 2, 'Saging (Banana)',
  'Naturally ripened lakatan bananas grown without chemicals. Great for snacking, turon, or banana cue. Sold per dozen.',
  45.00, 'dozen', 120, 'organic', 4.7, 25, 1);

-- Pakwan (Watermelon)
INSERT INTO products (farmer_id, category_id, name, description, price, unit, stock, badge, rating, review_count, is_active)
VALUES (@farmer_id, 2, 'Pakwan (Watermelon)',
  'Big, juicy watermelons grown under the Marinduque sun. Refreshing and naturally sweet. Sold per piece.',
  120.00, 'piece', 60, '', 4.8, 18, 1);

-- Rambutan
INSERT INTO products (farmer_id, category_id, name, description, price, unit, stock, badge, rating, review_count, is_active)
VALUES (@farmer_id, 2, 'Rambutan',
  'Freshly picked rambutan with sweet, juicy flesh. A tropical favorite from local farms. Sold per kilogram.',
  70.00, 'kg', 80, 'new', 4.6, 14, 1);

-- Niyog (Coconut)
INSERT INTO products (farmer_id, category_id, name, description, price, unit, stock, badge, rating, review_count, is_active)
VALUES (@farmer_id, 2, 'Niyog (Coconut)',
  'Fresh mature coconuts from Marinduque. Great for cooking, buko juice, kakanin, and latik. Sold per piece.',
  25.00, 'piece', 200, '', 4.8, 40, 1);

-- ============================================================
-- HERBS (category_id = 3)
-- ============================================================

-- Oregano
INSERT INTO products (farmer_id, category_id, name, description, price, unit, stock, badge, rating, review_count, is_active)
VALUES (@farmer_id, 3, 'Oregano',
  'Fresh oregano leaves known for their culinary and medicinal uses. Good for cough, sore throat, and flavoring dishes. Sold per 50g bundle.',
  20.00, '50g', 100, 'organic', 4.7, 10, 1);

-- Tanglad (Lemongrass)
INSERT INTO products (farmer_id, category_id, name, description, price, unit, stock, badge, rating, review_count, is_active)
VALUES (@farmer_id, 3, 'Tanglad (Lemongrass)',
  'Fragrant lemongrass stalks used for teas, soups, and Filipino dishes like tinola. Also great as a natural insect repellent. Sold per bundle.',
  25.00, 'bundle', 90, 'organic', 4.8, 16, 1);

-- Sambong
INSERT INTO products (farmer_id, category_id, name, description, price, unit, stock, badge, rating, review_count, is_active)
VALUES (@farmer_id, 3, 'Sambong',
  'Medicinal herb widely used in the Philippines for kidney stones, colds, and hypertension. DOST and DOH-approved herbal medicine. Sold per 50g bundle.',
  30.00, '50g', 70, 'organic', 4.9, 22, 1);

-- Lagundi
INSERT INTO products (farmer_id, category_id, name, description, price, unit, stock, badge, rating, review_count, is_active)
VALUES (@farmer_id, 3, 'Lagundi',
  'Fresh lagundi leaves, a DOH-approved herbal plant effective for cough and asthma relief. Brew as tea or use as poultice. Sold per 50g bundle.',
  30.00, '50g', 65, 'organic', 5.0, 19, 1);

-- Pandan
INSERT INTO products (farmer_id, category_id, name, description, price, unit, stock, badge, rating, review_count, is_active)
VALUES (@farmer_id, 3, 'Pandan',
  'Fresh pandan leaves with a sweet, floral aroma. Used for flavoring rice, kakanin, teas, and desserts. Sold per bundle.',
  20.00, 'bundle', 110, 'organic', 4.8, 28, 1);

-- ============================================================
-- ROOT CROPS (category_id = 4)
-- ============================================================

-- Gabi (Taro)
INSERT INTO products (farmer_id, category_id, name, description, price, unit, stock, badge, rating, review_count, is_active)
VALUES (@farmer_id, 4, 'Gabi (Taro)',
  'Fresh taro roots great for sinigang, ginataan, and nilaga. Soft and starchy when cooked. Sold per kilogram.',
  55.00, 'kg', 100, '', 4.6, 15, 1);

-- Kamoteng Kahoy (Cassava)
INSERT INTO products (farmer_id, category_id, name, description, price, unit, stock, badge, rating, review_count, is_active)
VALUES (@farmer_id, 4, 'Kamoteng Kahoy (Cassava)',
  'Fresh cassava root perfect for pichi-pichi, cassava cake, and suman. Starchy and filling. Sold per kilogram.',
  40.00, 'kg', 130, '', 4.5, 20, 1);

-- Singkamas (Jicama / Turnip)
INSERT INTO products (farmer_id, category_id, name, description, price, unit, stock, badge, rating, review_count, is_active)
VALUES (@farmer_id, 4, 'Singkamas (Jicama)',
  'Crisp and mildly sweet jicama roots. Great eaten fresh with bagoong or used in lumpiang sariwa. Sold per kilogram.',
  45.00, 'kg', 80, 'new', 4.7, 12, 1);

-- Ube (Purple Yam)
INSERT INTO products (farmer_id, category_id, name, description, price, unit, stock, badge, rating, review_count, is_active)
VALUES (@farmer_id, 4, 'Ube (Purple Yam)',
  'Fresh purple yam from the farm. Perfect for ube halaya, ice cream, pandesal filling, and kakanin. Sold per kilogram.',
  90.00, 'kg', 70, 'new', 5.0, 35, 1);

-- Karot (Carrot)
INSERT INTO products (farmer_id, category_id, name, description, price, unit, stock, badge, rating, review_count, is_active)
VALUES (@farmer_id, 4, 'Karot (Carrot)',
  'Fresh, crunchy carrots grown locally. Used in soups, stews, chopsuey, and fresh salads. Sold per kilogram.',
  60.00, 'kg', 110, 'organic', 4.7, 24, 1);

-- Patatas (Potato)
INSERT INTO products (farmer_id, category_id, name, description, price, unit, stock, badge, rating, review_count, is_active)
VALUES (@farmer_id, 4, 'Patatas (Potato)',
  'Firm, starchy potatoes ideal for kare-kare, mechado, beef stew, and fries. Sold per kilogram.',
  65.00, 'kg', 120, '', 4.6, 18, 1);

-- Kamote (Sweet Potato)
INSERT INTO products (farmer_id, category_id, name, description, price, unit, stock, badge, rating, review_count, is_active)
VALUES (@farmer_id, 4, 'Kamote (Sweet Potato)',
  'Naturally sweet orange-flesh sweet potatoes. Great boiled, baked, or used in desserts. Sold per kilogram.',
  50.00, 'kg', 95, 'organic', 4.8, 21, 1);

-- ============================================================
-- EGGS & DAIRY (category_id = 5)
-- ============================================================

-- Itlog ng Manok (Chicken Egg)
INSERT INTO products (farmer_id, category_id, name, description, price, unit, stock, badge, rating, review_count, is_active)
VALUES (@farmer_id, 5, 'Itlog ng Manok (Chicken Egg)',
  'Fresh free-range chicken eggs from locally raised native hens. Richer yolk and better flavor than commercial eggs. Sold per dozen.',
  90.00, 'dozen', 200, 'new', 4.9, 45, 1);

-- Itlog ng Pato (Duck Egg)
INSERT INTO products (farmer_id, category_id, name, description, price, unit, stock, badge, rating, review_count, is_active)
VALUES (@farmer_id, 5, 'Itlog ng Pato (Duck Egg)',
  'Fresh duck eggs — larger and richer than chicken eggs. Perfect for salted eggs, balut, or baking. Sold per dozen.',
  120.00, 'dozen', 100, '', 4.8, 28, 1);

-- Gatas (Fresh Carabao Milk)
INSERT INTO products (farmer_id, category_id, name, description, price, unit, stock, badge, rating, review_count, is_active)
VALUES (@farmer_id, 5, 'Gatas (Fresh Carabao Milk)',
  'Pure fresh carabao milk from locally raised carabaos. Creamier and more nutritious than regular cow milk. Great for pastillas, kesong puti, and drinking. Sold per liter.',
  120.00, 'liter', 60, 'new', 5.0, 17, 1);

-- ============================================================
-- HONEY & MORE (category_id = 6)
-- ============================================================

-- Wild Honey
INSERT INTO products (farmer_id, category_id, name, description, price, unit, stock, badge, rating, review_count, is_active)
VALUES (@farmer_id, 6, 'Wild Honey',
  'Naturally harvested wild honey from forest beehives. Raw, unprocessed, and packed with natural enzymes and antioxidants. Sold per 250ml jar.',
  250.00, '250ml', 50, 'organic', 5.0, 32, 1);

-- Purong Pulot Pukyutan (Pure Bee Honey)
INSERT INTO products (farmer_id, category_id, name, description, price, unit, stock, badge, rating, review_count, is_active)
VALUES (@farmer_id, 6, 'Purong Pulot Pukyutan (Pure Bee Honey)',
  'Unfiltered pure honey from locally kept bee farms. No additives, no preservatives — just pure golden honey. Sold per 250ml jar.',
  220.00, '250ml', 60, 'organic', 4.9, 25, 1);

-- Flavored Honey - Lemon
INSERT INTO products (farmer_id, category_id, name, description, price, unit, stock, badge, rating, review_count, is_active)
VALUES (@farmer_id, 6, 'Flavored Honey - Lemon',
  'Pure bee honey infused with fresh lemon zest. Great for tea, toast, and boosting immunity naturally. Sold per 250ml jar.',
  280.00, '250ml', 40, 'new', 4.8, 14, 1);

-- Flavored Honey - Ginger
INSERT INTO products (farmer_id, category_id, name, description, price, unit, stock, badge, rating, review_count, is_active)
VALUES (@farmer_id, 6, 'Flavored Honey - Ginger',
  'Pure bee honey infused with fresh ginger. Perfect for sore throat relief, teas, and cold remedies. Sold per 250ml jar.',
  280.00, '250ml', 40, 'new', 4.9, 11, 1);

-- ============================================================
-- GRAINS (category_id = 7)
-- ============================================================

-- Bigas (Rice)
INSERT INTO products (farmer_id, category_id, name, description, price, unit, stock, badge, rating, review_count, is_active)
VALUES (@farmer_id, 7, 'Bigas (Rice)',
  'Freshly milled local rice from Marinduque farms. Soft, aromatic, and free from artificial preservatives. Sold per kilogram.',
  55.00, 'kg', 500, '', 4.8, 60, 1);

-- Mais (Dried Corn / Feed Corn)
INSERT INTO products (farmer_id, category_id, name, description, price, unit, stock, badge, rating, review_count, is_active)
VALUES (@farmer_id, 7, 'Mais (Dried Corn)',
  'Sun-dried corn kernels suitable for grinding into cornmeal, feeds, or homemade sinangag na mais. Sold per kilogram.',
  40.00, 'kg', 300, '', 4.6, 22, 1);

-- ============================================================
-- VERIFY — show all inserted products with categories
-- ============================================================
SELECT 
  p.id,
  c.name AS category,
  p.name,
  p.price,
  p.unit,
  p.stock,
  p.badge
FROM products p
JOIN categories c ON p.category_id = c.id
JOIN farmer_profiles fp ON p.farmer_id = fp.id
JOIN users u ON fp.user_id = u.id
WHERE u.email = 'malapadmeranet@gmail.com'
ORDER BY c.name, p.name;
