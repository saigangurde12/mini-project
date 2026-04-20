<?php
require_once 'config.php';

echo "<h2>EcoPlant Database Seeding Tool</h2>";

try {
    // Check if plants already exist
    $check = $pdo->query("SELECT count(*) FROM plants")->fetchColumn();
    
    $pdo->exec("DELETE FROM plants");
    echo "<p style='color: blue;'>Database cleared. Seeding 18 premium varieties...</p>";

    // Seed Categories
    $pdo->exec("INSERT OR IGNORE INTO categories (id, category_name) VALUES (1, 'Indoor Plants'), (2, 'Outdoor Plants'), (3, 'Succulents & Cacti'), (4, 'Flowering Plants'), (5, 'Medicinal Plants')");

    // Seed Plants with 18 high-quality varieties
    $plants_sql = "INSERT INTO plants (name, category_id, price, stock, description, watering, sunlight, pot_size, image) VALUES 
    ('Snake Plant', 1, 499.0, 25, 'The Snake Plant is a hardy indoor plant known for its air-purifying qualities and structural beauty.', 'Once every 2-3 weeks', 'Indirect sunlight', '6 inches', 'snake_plant.png'),
    ('Monstera Deliciosa', 1, 1299.0, 10, 'Known for its iconic Swiss cheese-like heart-shaped leaves, the Monstera Deliciosa is a statement piece.', 'Once a week', 'Bright indirect sunlight', '10 inches', 'monstera.png'),
    ('Aloe Vera', 5, 299.0, 50, 'Aloe Vera is a famous medicinal plant known for its soothing gel, perfect for skin treatments.', 'Once a week', 'Bright sunlight', '5 inches', 'aloe_vera.png'),
    ('Red Rose Bush', 4, 349.0, 30, 'A classic addition to any garden, these red roses bring fragrance and timeless elegance.', 'Daily', 'Full sunlight', '12 inches', 'red_rose.png'),
    ('Lavender', 2, 449.0, 20, 'Lavender is prized for its soothing scent and beautiful purple blooms. Great for gardens.', 'Twice a week', 'Full sunlight', '8 inches', 'lavender.png'),
    ('Echeveria Glauca', 3, 199.0, 40, 'A beautiful blue-green succulent that forms tight rosettes. Perfect for desks.', 'Every 2 weeks', 'Bright sunlight', '4 inches', 'echeveria.png'),
    ('Peace Lily', 1, 599.0, 15, 'Peace Lilies are elegant indoor plants that bloom beautiful white flowers.', 'Keep soil moist', 'Shade', '6 inches', 'peace_lily.png'),
    ('Spider Plant', 1, 399.0, 20, 'Spider Plants are incredibly easy to care for and produce baby spiderettes.', 'Once a week', 'Bright indirect light', '6 inches', 'spider_plant.png'),
    ('Jade Plant', 3, 449.0, 15, 'Symbol of good luck and prosperity. A perfect gift plant.', 'Once every 1-2 weeks', 'Bright light', '5 inches', 'jade_plant.png'),
    ('Bird of Paradise', 2, 1599.0, 8, 'A tropical marvel with architectural leaves and stunning orange-blue flowers.', 'Once a week', 'Full bright light', '14 inches', 'bird_of_paradise.png'),
    ('Fiddle Leaf Fig', 1, 1899.0, 5, 'The Fiddle Leaf Fig is the ultimate decorator plant with its large, glossy violin-shaped leaves.', 'Once every 10 days', 'Bright indirect sun', '12 inches', 'fiddle_leaf_fig.png'),
    ('ZZ Plant', 1, 649.0, 12, 'Thrives on neglect. Perfect for low light offices and beginners.', 'Once a month', 'Low light to shade', '8 inches', 'zz_plant.png'),
    ('Golden Pothos', 1, 249.0, 30, 'A resilient trailing vine with heart-shaped leaves marbled in yellow and green.', 'Once a week', 'Adaptable to any light', '6 inches', 'pothos.png'),
    ('Rubber Plant Burgundy', 1, 799.0, 10, 'Deep burgundy leaves add dramatic color to any room. Strong and upright.', 'Once a week', 'Bright filtered light', '10 inches', 'rubber_plant.png'),
    ('Calathea Orbifolia', 1, 949.0, 7, 'Featuring oversized leaves with elegant silvery strips, it is a living masterpiece.', 'Frequent misting', 'Filter shade', '8 inches', 'calathea.png'),
    ('Bromeliad Guzmania', 4, 699.0, 15, 'Add a pop of color with this tropical beauty that lasts for months.', 'Central cup watering', 'Indirect light', '6 inches', 'bromeliad.png'),
    ('Bonsai Ficus Retusa', 1, 2499.0, 3, 'Expertly shaped into a miniature tree, symbolizing harmony, peace, and balance.', 'Keep moist', 'Sunny windowsill', '12 inches', 'https://images.unsplash.com/photo-1526397739560-c3834821acc5?q=80&w=600&auto=format&fit=crop'),
    ('String of Pearls', 3, 549.0, 12, 'Unique succulent with pea-like leaves cascading down like a set of green beads.', 'Once every 2 weeks', 'Bright light', '6 inches', 'https://images.unsplash.com/photo-1620127407004-802c672d2f2d?q=80&w=600&auto=format&fit=crop')";
    
    $pdo->exec($plants_sql);
    
    echo "<p style='color: green; font-weight: bold;'>Success! Database has been populated with 10 varieties of plants.</p>";
    echo "<p>You can now search for 'Snake Plant', 'Rose', 'Succulent', etc.</p>";
    echo "<p><a href='index.php' style='padding: 10px 20px; background: #22C55E; color: white; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 10px;'>Go to Shop</a></p>";

} catch (Exception $e) {
    echo "<p style='color: red;'>Error seeding database: " . $e->getMessage() . "</p>";
}
?>
