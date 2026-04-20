-- SQLite Schema for Plant Nursery

CREATE TABLE IF NOT EXISTS admins (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  username TEXT NOT NULL,
  password TEXT NOT NULL
);

INSERT INTO admins (id, username, password) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

CREATE TABLE IF NOT EXISTS users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL,
  email TEXT NOT NULL UNIQUE,
  phone TEXT NOT NULL,
  password TEXT NOT NULL,
  address TEXT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS categories (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  category_name TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS plants (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  category_id INTEGER NOT NULL,
  name TEXT NOT NULL,
  price REAL NOT NULL,
  stock INTEGER NOT NULL DEFAULT 0,
  image TEXT DEFAULT NULL,
  description TEXT,
  watering TEXT,
  sunlight TEXT,
  pot_size TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS cart (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER NOT NULL,
  plant_id INTEGER NOT NULL,
  qty INTEGER NOT NULL DEFAULT 1,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (plant_id) REFERENCES plants(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS orders (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER NOT NULL,
  total_amount REAL NOT NULL,
  payment_mode TEXT NOT NULL,
  status TEXT DEFAULT 'Pending',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS order_items (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  order_id INTEGER NOT NULL,
  plant_id INTEGER NOT NULL,
  qty INTEGER NOT NULL,
  price REAL NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (plant_id) REFERENCES plants(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS wishlist (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER NOT NULL,
  plant_id INTEGER NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (plant_id) REFERENCES plants(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS reviews (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER NOT NULL,
  plant_id INTEGER NOT NULL,
  rating INTEGER NOT NULL CHECK (rating >= 1 AND rating <= 5),
  comment TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (plant_id) REFERENCES plants(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS newsletter (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  email TEXT NOT NULL UNIQUE,
  subscribed_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Seed Data for Categories
INSERT INTO categories (id, category_name) VALUES (1, 'Indoor Plants');
INSERT INTO categories (id, category_name) VALUES (2, 'Outdoor Plants');
INSERT INTO categories (id, category_name) VALUES (3, 'Succulents & Cacti');
INSERT INTO categories (id, category_name) VALUES (4, 'Flowering Plants');
INSERT INTO categories (id, category_name) VALUES (5, 'Medicinal Plants');

-- Seed Data for Plants
INSERT INTO plants (name, category_id, price, stock, description, watering, sunlight, pot_size, image) VALUES 
('Snake Plant', 1, 499.00, 25, 'The Snake Plant, or Sansevieria, is a hardy indoor plant known for its air-purifying qualities and structural beauty.', 'Once every 2-3 weeks', 'Indirect sunlight', '6 inches', 'https://images.unsplash.com/photo-1593482892290-f54927ae1eb6?q=80&w=600&auto=format&fit=crop'),
('Monstera Deliciosa', 1, 1299.00, 10, 'Known for its iconic Swiss cheese-like heart-shaped leaves, the Monstera Deliciosa is a statement piece for any home.', 'Once a week', 'Bright indirect sunlight', '10 inches', 'https://images.unsplash.com/photo-1614594975525-e45190c55d0b?q=80&w=600&auto=format&fit=crop'),
('Aloe Vera', 5, 299.00, 50, 'Aloe Vera is a famous medicinal plant known for its soothing gel, perfect for skin treatments and air purification.', 'Once a week', 'Bright direct/indirect sunlight', '5 inches', 'https://images.unsplash.com/photo-1596547609652-9cf5d8d76921?q=80&w=600&auto=format&fit=crop'),
('Red Rose Bush', 4, 349.00, 30, 'A classic addition to any garden, these red roses bring fragrance and timeless elegance to outdoor spaces.', 'Daily or every other day', 'Full sunlight', '12 inches', 'https://images.unsplash.com/photo-1496062031456-07b8f162a322?q=80&w=600&auto=format&fit=crop'),
('Lavender', 2, 449.00, 20, 'Lavender is prized for its soothing scent and beautiful purple blooms. Great for gardens and attracting pollinators.', 'Twice a week', 'Full sunlight', '8 inches', 'https://images.unsplash.com/photo-1565011523534-747a8601f10a?q=80&w=600&auto=format&fit=crop'),
('Echeveria Glauca', 3, 199.00, 40, 'A beautiful blue-green succulent that forms tight rosettes. Perfect for desks and sunny windowsills.', 'Every 2 weeks', 'Bright sunlight', '4 inches', 'https://images.unsplash.com/photo-1509937528035-ad76254b0356?q=80&w=600&auto=format&fit=crop'),
('Peace Lily', 1, 599.00, 15, 'Peace Lilies are elegant indoor plants that bloom beautiful white flowers and signify purity and harmony.', 'Keep soil moist', 'Shade to partial light', '6 inches', 'https://images.unsplash.com/photo-1597055181300-e3633a207519?q=80&w=600&auto=format&fit=crop'),
('Spider Plant', 1, 399.00, 20, 'Spider Plants are incredibly easy to care for and produce baby "spiderettes" that can be propagated into new plants.', 'Once a week', 'Bright indirect light', '6 inches', 'https://images.unsplash.com/photo-1572688062111-995d365ed8d8?q=80&w=600&auto=format&fit=crop'),
('Jade Plant', 3, 449.00, 15, 'Also known as the Money Tree, the Jade Plant is a succulent symbol of good luck and prosperity.', 'Once every 1-2 weeks', 'Bright light', '5 inches', 'https://images.unsplash.com/photo-1605342232938-2df807204439?q=80&w=600&auto=format&fit=crop'),
('English Ivy', 1, 249.00, 25, 'A versatile trailing plant that can be grown in hanging baskets or used to cover indoor walls stylishly.', 'Keep soil moist', 'Indirect light', '5 inches', 'https://images.unsplash.com/photo-1545239571-063a8a927a3c?q=80&w=600&auto=format&fit=crop');
