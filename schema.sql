-- Create users table
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Create list_data table
-- Holds metadata for lists.
-- Note: In the code, `list_id` is often treated as the identifier, but `user_to_lists` seems to generate it.
-- However, `add_to_list` inserts into `list_data` using an ID fetched from `user_to_lists`.
-- To support the logic `INSERT INTO user_to_lists (user_id) VALUES (...)` to generate a list ID,
-- and then `INSERT INTO list_data ...`, we need to structure it carefully.
-- Based on code analysis, `user_to_lists` generates the ID.

CREATE TABLE IF NOT EXISTS user_to_lists (
    list_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS list_data (
    list_id INT PRIMARY KEY,
    banner_image TEXT,
    title VARCHAR(255),
    description TEXT,
    FOREIGN KEY (list_id) REFERENCES user_to_lists(list_id) ON DELETE CASCADE
);

-- Create list_albums table
CREATE TABLE IF NOT EXISTS list_albums (
    id INT AUTO_INCREMENT PRIMARY KEY,
    list_id INT NOT NULL,
    album_id VARCHAR(255) NOT NULL,
    FOREIGN KEY (list_id) REFERENCES list_data(list_id) ON DELETE CASCADE
);

-- Note: user_album_list table was seen in code but usage seemed redundant/buggy.
-- Including it just in case, though it might not be strictly necessary for core function.
CREATE TABLE IF NOT EXISTS user_album_list (
    id INT AUTO_INCREMENT PRIMARY KEY,
    banner_image TEXT,
    title VARCHAR(255),
    description TEXT
);
