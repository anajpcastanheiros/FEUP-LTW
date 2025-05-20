-- USERS: Both clients and freelancers
CREATE TABLE Users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT UNIQUE NOT NULL UNIQUE,
    name TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    password TEXT NOT NULL,
    bio TEXT,
    profile_picture TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    overall_rating INTEGER CHECK(rating BETWEEN 1 AND 5) NOT NULL,
    role TEXT CHECK(role IN ('admin', 'user')) NOT NULL DEFAULT 'user',  -- Role column to distinguish user types
);

-- CATEGORIES: For organizing services
CREATE TABLE Categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL UNIQUE
);

-- SERVICES: Offered by freelancers
CREATE TABLE Services (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    title TEXT NOT NULL,
    description TEXT NOT NULL,
    media_url TEXT,
    category_id INTEGER,
    price REAL NOT NULL,
    delivery_time_days INTEGER,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES Users(id),
    FOREIGN KEY (category_id) REFERENCES Categories(id)
);

-- ORDERS: When a client hires a freelancer
CREATE TABLE Orders (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    service_id INTEGER NOT NULL,
    client_id INTEGER NOT NULL,
    freelancer_id INTEGER NOT NULL,
    status TEXT CHECK(status IN ('pending', 'in_progress', 'completed', 'cancelled')) DEFAULT 'pending',
    start_date DATETIME,
    end_date DATETIME,
    total_price REAL,
    FOREIGN KEY (service_id) REFERENCES Services(id),
    FOREIGN KEY (client_id) REFERENCES Users(id),
    FOREIGN KEY (freelancer_id) REFERENCES Users(id)
);

-- REVIEWS: Client feedback for an order
CREATE TABLE Reviews (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL UNIQUE,
    rating INTEGER CHECK(rating BETWEEN 1 AND 5) NOT NULL,
    comment TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES Orders(id)
);

-- MESSAGES: Chat between users
CREATE TABLE Messages (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    sender_id INTEGER NOT NULL,
    receiver_id INTEGER NOT NULL,
    content TEXT NOT NULL,
    sent_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES Users(id),
    FOREIGN KEY (receiver_id) REFERENCES Users(id)
);

-- NOTIFICATIONS: Alerts for users (e.g., new message, order update)
CREATE TABLE Notifications (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    type TEXT NOT NULL, -- e.g., 'message', 'order', 'review'
    message TEXT NOT NULL,
    is_read INTEGER DEFAULT 0, -- 0 = unread, 1 = read
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES Users(id)
    order_id INTEGER NOT NULL,
);


INSERT INTO Categories (name) VALUES ("Web Development");

INSERT INTO Users (username, name, email, password, bio, profile_picture, overall_rating)
VALUES ("bro", "Bro Dev", "bro@example.com", "1234", "Full-stack dev agency", "freelancer1.png", 5),
("me", "meman", "meman@example.com", "meme", "bro", "../images/Screenshot from 2025-04-26 00-10-44.png", 5);


INSERT INTO Services (user_id, title, description, media_url, category_id, price, delivery_time_days, skills) VALUES
(1, 'Pipe Repair', 'Fixing leaks and repairing damaged pipes.', 'plumbing_logo2.jpg', 1, 100.0, 2, 'Pipe Repair, Leak Fixing'),
(1, 'Water Heater Installation', 'Installing and maintaining water heaters for homes and businesses.', 'plumbing_logo2.jpg', 1, 300.0, 3, 'Water Heater Installation, Plumbing'),
(1, 'Faucet Installation', 'Installing faucets in kitchens, bathrooms, and outdoor spaces.', 'plumbing_logo2.jpg', 1, 75.0, 1, 'Faucet Installation, Plumbing'),
(2, 'Wiring Installation', 'Professional wiring services for homes and offices.', 'electrical_logo2.jpg', 2, 200.0, 3, 'Wiring, Electrical Installation'),
(2, 'Circuit Breaker Repair', 'Repairing or replacing faulty circuit breakers.', 'electrical_logo2.jpg', 2, 120.0, 2, 'Circuit Breaker Repair, Electrical'),
(2, 'Lighting Installation', 'Installing lighting fixtures and setups for homes and businesses.', 'electrical_logo2.jpg', 2, 150.0, 2, 'Lighting Installation, Electrical'),
(3, 'Interior Painting', 'Interior painting for homes, offices, and commercial buildings.', 'painting_logo2.jpg', 3, 400.0, 5, 'Interior Painting, Residential Painting'),
(3, 'Exterior Painting', 'Exterior painting services for houses and businesses.', 'painting_logo2.jpg', 3, 500.0, 7, 'Exterior Painting, Commercial Painting'),
(4, 'Custom Woodworking', 'Custom woodworking for furniture, cabinetry, and more.', 'carpentry_logo2.jpg', 4, 700.0, 10, 'Woodworking, Furniture Design'),
(4, 'Deck Building', 'Building custom decks and outdoor structures.', 'carpentry_logo2.jpg', 4, 1500.0, 15, 'Deck Building, Woodworking'),
(5, 'Lawn Mowing', 'Lawn mowing and care for residential and commercial properties.', 'landscaping_logo2.jpg', 5, 50.0, 2, 'Lawn Mowing, Landscaping'),
(5, 'Tree Trimming', 'Tree trimming and maintenance for safety and aesthetics.', 'landscaping_logo2.jpg', 5, 100.0, 3, 'Tree Trimming, Landscaping'),
(6, 'Sewer Line Repair', 'Repairing and replacing damaged or clogged sewer lines.', 'plumbing_logo_updated.jpg', 1, 500.0, 5, 'Sewer Repair, Plumbing'),
(6, 'Water Leak Detection', 'Using advanced tools to detect hidden leaks in pipes and walls.', 'plumbing_logo_updated.jpg', 1, 150.0, 2, 'Leak Detection, Plumbing'),
(7, 'Home Electrical Wiring', 'Complete home wiring for new construction or renovation.', 'electrical_logo_bright.jpg', 2, 800.0, 7, 'Wiring Installation, Electrical'),
(7, 'Smart Home System Installation', 'Install smart home technology for lighting, security, and appliances.', 'electrical_logo_bright.jpg', 2, 1000.0, 5, 'Smart Home, Electrical'),
(8, 'Wall Mural Painting', 'Custom murals for your walls, tailored to your style.', 'painting_logo_mastercoat.jpg', 3, 600.0, 10, 'Mural Painting, Residential Painting'),
(8, 'Exterior House Painting', 'Exterior painting for homes to improve curb appeal and weather resistance.', 'painting_logo_mastercoat.jpg', 3, 800.0, 12, 'Exterior Painting, Commercial Painting'),
(9, 'Custom Wood Cabinets', 'Designing and crafting custom wood cabinets for kitchens, bathrooms, and offices.', 'carpentry_logo_artisan.jpg', 4, 1200.0, 15, 'Cabinet Design, Carpentry'),
(9, 'Wood Flooring Installation', 'Installing high-quality wood flooring to elevate your space.', 'carpentry_logo_artisan.jpg', 4, 1500.0, 10, 'Flooring Installation, Carpentry'),
(10, 'Garden Design & Planting', 'Designing and installing beautiful, sustainable gardens for residential and commercial properties.', 'landscaping_logo_greenhorizon.jpg', 5, 700.0, 7, 'Garden Design, Landscaping'),
(10, 'Lawn Maintenance', 'Regular lawn mowing, fertilizing, and weed control to keep your lawn healthy and beautiful.', 'landscaping_logo_greenhorizon.jpg', 5, 150.0, 3, 'Lawn Care, Landscaping'),
(11, 'Sump Pump Installation', 'Installing and maintaining sump pumps to prevent flooding in basements and crawlspaces.', 'plumbing_logo2.jpg', 1, 300.0, 4, 'Sump Pump Installation, Plumbing'),
(11, 'Leak Detection', 'Advanced technology to detect hidden leaks in pipes and walls.', 'plumbing_logo2.jpg', 1, 150.0, 2, 'Leak Detection, Plumbing'),
(11, 'Pipe Insulation', 'Insulating pipes to prevent freezing and improve energy efficiency.', 'plumbing_logo2.jpg', 1, 180.0, 3, 'Pipe Insulation, Plumbing'),
(12, 'Electrical Safety Inspection', 'Conducting thorough electrical inspections to ensure safety and compliance.', 'electro_logo2.jpg', 2, 250.0, 3, 'Electrical Safety, Inspection'),
(12, 'Home Theater Installation', 'Installing home theater systems including wiring, setup, and optimization.', 'electro_logo2.jpg', 2, 400.0, 5, 'Home Theater Installation, Electrical'),
(12, 'EV Charger Installation', 'Install electric vehicle chargers for home use or commercial spaces.', 'electro_logo2.jpg', 2, 800.0, 4, 'EV Charger Installation, Electrical'),
(13, 'Graffiti Removal', 'Specialized graffiti removal from walls and other surfaces using safe, effective methods.', 'painting_logo3.jpg', 3, 150.0, 2, 'Graffiti Removal, Painting'),
(13, 'Cabinet Painting', 'Professional painting services for cabinets and furniture to update their look.', 'painting_logo3.jpg', 3, 300.0, 4, 'Cabinet Painting, Residential Painting'),
(13, 'Wallpaper Removal', 'Removing old wallpaper and preparing surfaces for new finishes or paint.', 'painting_logo3.jpg', 3, 120.0, 1, 'Wallpaper Removal, Painting'),
(14, 'Wooden Staircase Design', 'Custom design and installation of wooden staircases with various styles.', 'woodwork_logo2.jpg', 4, 1500.0, 10, 'Staircase Design, Carpentry'),
(14, 'Furniture Restoration', 'Restoring old furniture pieces to their former glory with new finishes and repairs.', 'woodwork_logo2.jpg', 4, 400.0, 5, 'Furniture Restoration, Woodworking'),
(14, 'Door Installation', 'Installing custom wooden doors for homes and offices, including hardware and finishing.', 'woodwork_logo2.jpg', 4, 350.0, 3, 'Door Installation, Carpentry'),
(15, 'Irrigation System Installation', 'Installing irrigation systems to keep lawns and gardens healthy and hydrated.', 'landscaping_logo2.jpg', 5, 1000.0, 7, 'Irrigation Installation, Landscaping'),
(15, 'Retaining Wall Construction', 'Building retaining walls to enhance garden aesthetics and prevent soil erosion.', 'landscaping_logo2.jpg', 5, 1500.0, 10, 'Retaining Walls, Landscaping'),
(15, 'Landscape Lighting Installation', 'Designing and installing landscape lighting to enhance outdoor areas at night.', 'landscaping_logo2.jpg', 5, 600.0, 5, 'Landscape Lighting, Landscaping'),
(17, 'Drain Cleaning', 'Professional drain cleaning to prevent clogs and backups in pipes and plumbing systems.', 'plumbing_logo3.jpg', 1, 150.0, 2, 'Drain Cleaning, Plumbing'),
(17, 'Sewer Line Inspection', 'Using advanced tools to inspect sewer lines and prevent future problems.', 'plumbing_logo3.jpg', 1, 200.0, 3, 'Sewer Inspection, Plumbing'),
(18, 'Electrical Panel Upgrade', 'Upgrade your electrical panel to support more appliances and improved safety.', 'electric_logo2.jpg', 2, 350.0, 4, 'Panel Upgrade, Electrical'),
(18, 'Smart Home Wiring', 'Install smart home systems including lights, locks, and security devices.', 'electric_logo2.jpg', 2, 450.0, 5, 'Smart Home, Wiring'),
(19, 'Wallpaper Installation', 'Installing beautiful wallpaper for a stunning home transformation.', 'painting_logo3.jpg', 3, 200.0, 3, 'Wallpaper Installation, Painting'),
(19, 'Touch-Up Painting', 'Small-scale touch-up painting for interiors or exteriors.', 'painting_logo3.jpg', 3, 100.0, 1, 'Touch-Up Painting, Painting'),
(20, 'Custom Shelving', 'Design and install custom shelving for homes or offices to maximize storage space.', 'carpentry_logo3.jpg', 4, 250.0, 5, 'Shelving, Carpentry'),
(20, 'Cabinet Refacing', 'Refacing existing cabinets with new finishes and hardware to improve appearance and functionality.', 'carpentry_logo3.jpg', 4, 600.0, 10, 'Cabinet Refacing, Carpentry'),
(21, 'Garden Design', 'Custom garden designs including plant selection, layout, and irrigation systems.', 'landscaping_logo3.jpg', 5, 500.0, 7, 'Garden Design, Landscaping'),
(21, 'Hardscaping', 'Installation of non-plant elements like patios, walkways, and retaining walls.', 'landscaping_logo3.jpg', 5, 1200.0, 15, 'Hardscaping, Landscaping');



DROP TABLE IF EXISTS Users;

CREATE TABLE Users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT UNIQUE NOT NULL UNIQUE,
    name TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    password TEXT NOT NULL,
    bio TEXT,
    profile_picture TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    overall_rating INTEGER CHECK(rating BETWEEN 1 AND 5) NOT NULL,
    role TEXT CHECK(role IN ('admin', 'user')) NOT NULL DEFAULT 'user',  -- Role column to distinguish user types
);

INSERT INTO Users (username, name, email, password, bio, profile_picture, overall_rating)
VALUES ("bro", "Bro Dev", "bro@example.com", "1234", "Full-stack dev agency", "freelancer1.png", 5),
("me", "meman", "meman@example.com", "meme", "bro", "../images/Screenshot from 2025-04-26 00-10-44.png", 5);
