-- 1. Create Categories Container
CREATE TABLE IF NOT EXISTS `categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(100) UNIQUE NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Create Core Products Catalog Storage
CREATE TABLE IF NOT EXISTS `products` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `category_id` INT,
  `name` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) UNIQUE NOT NULL,
  `description` TEXT,
  `price` DECIMAL(10,2) NOT NULL,
  `stock` INT DEFAULT 0,
  `image` VARCHAR(255) DEFAULT 'default-product.png',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Seed Mock Sample Categories
INSERT INTO `categories` (`id`, `name`, `slug`) VALUES
(1, 'Electronics', 'electronics'),
(2, 'Apparel & Fashion', 'apparel-fashion'),
(3, 'Home & Living', 'home-living');

-- 4. Seed Mock Sample Catalog Inventory
INSERT INTO `products` (`category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`) VALUES
(1, 'Pro Wireless Noise-Cancelling Headphones', 'pro-wireless-headphones', 'Experience pure studio-grade acoustics with adaptive active ambient sound suppression and a robust 40-hour continuous playback cell.', 249.99, 15, 'headphones.jpg'),
(1, 'Mechanical Ergonomic Backlit Keyboard', 'mechanical-backlit-keyboard', 'Tactile structural linear switches paired with customizable multi-zone RGB diode mapping layouts for optimized tactile computing performance.', 129.50, 22, 'keyboard.jpg'),
(2, 'Weatherproof Core Expedition Parka', 'weatherproof-expedition-parka', 'Triple-layer ballistic weave nylon outer membrane shell packed with water-resistant insulation designed for active alpine conditions.', 189.00, 8, 'parka.jpg'),
(3, 'Minimalist Brushed Alloy Desktop Organizer', 'minimalist-alloy-organizer', 'Precision anodized space-grade material module featuring dedicated channels for device arrays and cord management configurations.', 45.00, 50, 'organizer.jpg');