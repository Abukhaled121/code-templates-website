-- Updated Database Schema with Plain Text Passwords for Demo
-- Admin Table
CREATE TABLE admin (
    id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE developer (
    id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    mobile VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE programming_language (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE category (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Code Table
CREATE TABLE code (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT NOT NULL,
    language_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    code TEXT NOT NULL,
    date DATE NOT NULL,
    developer_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES category(id) ON DELETE CASCADE,
    FOREIGN KEY (language_id) REFERENCES programming_language(id) ON DELETE CASCADE,
    FOREIGN KEY (developer_id) REFERENCES developer(id) ON DELETE SET NULL
);

-- Insert default admin user (password: admin123) - PLAIN TEXT
INSERT INTO admin (first_name, last_name, email, password) VALUES 
('Demo', 'Admin', 'admin@example.com', 'admin123');

-- Insert sample programming languages
INSERT INTO programming_language (name, description) VALUES 
('PHP', 'A popular general-purpose scripting language that is especially suited to web development'),
('JavaScript', 'A programming language that conforms to the ECMAScript specification'),
('Python', 'An interpreted, high-level and general-purpose programming language'),
('Java', 'A class-based, object-oriented programming language'),
('C++', 'A general-purpose programming language created as an extension of the C programming language'),
('HTML', 'The standard markup language for documents designed to be displayed in a web browser'),
('CSS', 'A style sheet language used for describing the presentation of a document written in HTML'),
('SQL', 'A domain-specific language used in programming for managing data in relational databases');

-- Insert sample categories
INSERT INTO category (name) VALUES 
('Web Development'),
('Data Structures'),
('Algorithms'),
('Database'),
('UI/UX'),
('API Development'),
('Authentication'),
('File Handling'),
('Form Validation'),
('Utilities');

-- Insert sample developer (password: dev123) - PLAIN TEXT
INSERT INTO developer (first_name, last_name, email, password, mobile) VALUES 
('Demo', 'Developer', 'developer@example.com', 'dev123', NULL);

-- Insert sample code templates
INSERT INTO code (category_id, language_id, title, description, code, date, developer_id) VALUES 
(2, 3, 'Binary Search Algorithm', 'Implementation of binary search in Python', 
'def binary_search(arr, target):
    left, right = 0, len(arr) - 1
    
    while left <= right:
        mid = (left + right) // 2
        if arr[mid] == target:
            return mid
        elif arr[mid] < target:
            left = mid + 1
        else:
            right = mid - 1
    
    return -1', '2024-05-02', 1),

(1, 2, 'JavaScript Form Validation', 'Client-side form validation using JavaScript', 
'function validateForm() {
    const email = document.getElementById("email").value;
    const password = document.getElementById("password").value;
    
    if (!email || !password) {
        alert("Please fill in all fields");
        return false;
    }
    
    const emailRegex = /^[^\\s@]+@[^\\s@]+\\.[^\\s@]+$/;
    if (!emailRegex.test(email)) {
        alert("Please enter a valid email");
        return false;
    }
    
    return true;
}', '2024-05-03', 1); 