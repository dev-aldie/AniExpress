

USE aniexpress_db;


INSERT INTO users (full_name, email, password, phone, address, role, avatar_color, is_active)
VALUES (
  'Meranet Malapad',
  'malapadmeranet@gmail.com',
  '$2y$10$dzqF3ANvTnOS4Wj/uXbmB.Y9yncY/8ADQqZ43aZpG9YOp5Oa.ksIW',
  '09633287534',
  'Mogpog, Marinduque',
  'farmer',
  '#40916C',
  1
);


INSERT INTO farmer_profiles (user_id, farm_name, municipality, province, specialty, bio, initials, is_verified)
VALUES (
  (SELECT id FROM users WHERE email = 'malapadmeranet@gmail.com'),
  'Malapad Farm',
  'Mogpog',
  'Marinduque',
  'Vegetables & Herbs',
  'Fresh and organic produce from the heart of Mogpog, Marinduque.',
  'MM',
  1
);

-- ── Products ─────────────────────────────────────────────────
-- farmer_id, category_id, name, description, price, unit, stock, badge, rating, review_count, is_active

-- 1. Corn (Mais) — Grains (7)
INSERT INTO products (farmer_id, category_id, name, description, price, unit, stock, badge, rating, review_count, is_active)
VALUES (
  (SELECT id FROM farmer_profiles WHERE user_id = (SELECT id FROM users WHERE email = 'malapadmeranet@gmail.com')),
  7,
  'Corn (Mais)',
  'Freshly harvested sweet corn from Mogpog, Marinduque. Perfect for boiling, grilling, or making ginataan.',
  35.00, 'piece', 200, 'new', 4.8, 12, 1
);

-- 2. Chili (Siling Labuyo) — Vegetables (1)
INSERT INTO products (farmer_id, category_id, name, description, price, unit, stock, badge, rating, review_count, is_active)
VALUES (
  (SELECT id FROM farmer_profiles WHERE user_id = (SELECT id FROM users WHERE email = 'malapadmeranet@gmail.com')),
  1,
  'Chili (Siling Labuyo)',
  'Hot native chili peppers grown without pesticides. Essential for Filipino dishes like dinuguan and sawsawan. Sold per 100g.',
  25.00, '100g', 150, 'organic', 4.9, 20, 1
);

-- 3. Tomatoes (Kamatis) — Vegetables (1)
INSERT INTO products (farmer_id, category_id, name, description, price, unit, stock, badge, rating, review_count, is_active)
VALUES (
  (SELECT id FROM farmer_profiles WHERE user_id = (SELECT id FROM users WHERE email = 'malapadmeranet@gmail.com')),
  1,
  'Tomatoes (Kamatis)',
  'Ripe, juicy tomatoes grown in rich Marinduque soil. Great for sawsawan, sinigang, or fresh salads. Sold per kilogram.',
  60.00, 'kg', 120, 'organic', 4.7, 35, 1
);

-- 4. Eggplant (Talong) — Vegetables (1)
INSERT INTO products (farmer_id, category_id, name, description, price, unit, stock, badge, rating, review_count, is_active)
VALUES (
  (SELECT id FROM farmer_profiles WHERE user_id = (SELECT id FROM users WHERE email = 'malapadmeranet@gmail.com')),
  1,
  'Eggplant (Talong)',
  'Long, tender eggplants perfect for tortang talong, pinakbet, or inihaw na talong. Harvested fresh every morning.',
  50.00, 'kg', 100, '', 4.6, 18, 1
);

-- 5. Lettuce (Litsugas) — Vegetables (1)
INSERT INTO products (farmer_id, category_id, name, description, price, unit, stock, badge, rating, review_count, is_active)
VALUES (
  (SELECT id FROM farmer_profiles WHERE user_id = (SELECT id FROM users WHERE email = 'malapadmeranet@gmail.com')),
  1,
  'Lettuce (Litsugas)',
  'Crisp, fresh lettuce grown using organic methods. Ideal for salads, burger wraps, and healthy meal prep. Sold per head.',
  30.00, 'head', 80, 'organic', 4.8, 22, 1
);

-- 6. Turmeric (Luyang Dilaw) — Herbs (3)
INSERT INTO products (farmer_id, category_id, name, description, price, unit, stock, badge, rating, review_count, is_active)
VALUES (
  (SELECT id FROM farmer_profiles WHERE user_id = (SELECT id FROM users WHERE email = 'malapadmeranet@gmail.com')),
  3,
  'Turmeric (Luyang Dilaw)',
  'Fresh organic turmeric root with vibrant yellow color and earthy aroma. Used in soups, teas, and natural remedies. Sold per 100g.',
  40.00, '100g', 90, 'organic', 5.0, 15, 1
);
