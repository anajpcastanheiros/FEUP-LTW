-- USERS: Both clients and freelancers
CREATE TABLE Users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT UNIQUE NOT NULL UNIQUE,
    name TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    password TEXT NOT NULL,
    -- role TEXT CHECK(role IN ('client', 'freelancer')) NOT NULL,
    bio TEXT,
    profile_picture TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    overall_rating INTEGER CHECK(rating BETWEEN 1 AND 5) NOT NULL,
);

CREATE TABLE Admins (
    user_id INTEGER PRIMARY KEY, -- FK to Users
    granted_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES Users(id) ON DELETE CASCADE,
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
);

INSERT INTO Services (user_id, title, description, media_url, category_id, price, delivery_time_days)
VALUES
(1, "Web Chrome", "We will build or rebuild your website...", "freelancer1.png", 1, 98.00, 7),
(1, "Argon Media", "Professional WordPress design services", "freelancer2.png", 1, 176.00, 5),
(1, "CopyCraft", "Compelling copywriting that sells", "freelancer3.png", 2, 75.00, 3),
(1, "VideoKing", "High-quality video editing", "freelancer4.png", 3, 120.00, 4);

INSERT INTO Categories (name) VALUES ("Web Development");

INSERT INTO Users (username, name, email, password, bio, profile_picture, overall_rating)
VALUES ("bro", "Bro Dev", "bro@example.com", "1234", "Full-stack dev agency", "freelancer1.png", 5);

