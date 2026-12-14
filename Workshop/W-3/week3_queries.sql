-- ============================================================
-- 5CS045 | Week 3 Workshop - Gyan Learning Resource Platform (4 Tables)
-- Database: np02cs4a250076
-- ============================================================

-- 0. RESET (Run only if replacing the previous 3-table setup)
-- DROP VIEW IF EXISTS course_resources_view;
-- DROP TABLE IF EXISTS resources;
-- DROP TABLE IF EXISTS courses;
-- DROP TABLE IF EXISTS levels;
-- DROP TABLE IF EXISTS categories;

-- 1. CREATE TABLES (4 Tables, Normalized to 3NF)

CREATE TABLE categories (
    CategoryID INT AUTO_INCREMENT PRIMARY KEY,
    CategoryName VARCHAR(100) NOT NULL UNIQUE,
    CategoryDescription VARCHAR(255)
) ENGINE=InnoDB;

CREATE TABLE levels (
    LevelID INT AUTO_INCREMENT PRIMARY KEY,
    LevelName VARCHAR(50) NOT NULL UNIQUE,
    LevelDescription VARCHAR(255)
) ENGINE=InnoDB;

CREATE TABLE courses (
    CourseID INT AUTO_INCREMENT PRIMARY KEY,
    CategoryID INT NOT NULL,
    LevelID INT NOT NULL,
    Title VARCHAR(150) NOT NULL,
    Description TEXT NOT NULL,
    DurationWeeks INT NOT NULL,
    ImageURL VARCHAR(255),
    AltText VARCHAR(255),
    CONSTRAINT fk_courses_category
        FOREIGN KEY (CategoryID) REFERENCES categories(CategoryID)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_courses_level
        FOREIGN KEY (LevelID) REFERENCES levels(LevelID)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE resources (
    ResourceID INT AUTO_INCREMENT PRIMARY KEY,
    CourseID INT NOT NULL,
    Title VARCHAR(150) NOT NULL,
    ResourceType VARCHAR(50) NOT NULL,
    ResourceURL VARCHAR(255) NOT NULL,
    CONSTRAINT fk_resources_course
        FOREIGN KEY (CourseID) REFERENCES courses(CourseID)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 2. INSERT SAMPLE DATA

INSERT INTO categories (CategoryName, CategoryDescription) VALUES
('Web development', 'Building websites and web applications with HTML, CSS, and JS'),
('Study skills', 'Habits, focus techniques, and effective learning strategies'),
('Programming', 'Core coding concepts and problem-solving projects');

INSERT INTO levels (LevelName, LevelDescription) VALUES
('Beginner', 'No prior experience required; starts from the fundamentals'),
('Intermediate', 'Builds on core basics with hands-on practice projects'),
('Advanced', 'Deep-dive topics for experienced learners');

INSERT INTO courses (CategoryID, LevelID, Title, Description, DurationWeeks, ImageURL, AltText) VALUES
(1, 1, 'Build Your First Website', 'Start with HTML and CSS foundations, then turn a blank page into something useful.', 6, 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=900&q=85', 'Laptop displaying code in a dark workspace'),
(2, 1, 'Study With Intention', 'Learn small habits that make difficult subjects feel more manageable.', 4, 'https://images.unsplash.com/photo-1456324504439-367cee3b3c32?auto=format&fit=crop&w=900&q=85', 'Notebook, pen, and coffee ready for focused study'),
(3, 2, 'Learn Python By Building', 'Practice programming fundamentals by making small projects that grow your confidence.', 9, 'https://images.unsplash.com/photo-1521737711867-e3b375f902?auto=format&fit=crop&w=900&q=85', 'Team members discussing ideas around a table'),
(1, 2, 'Responsive Layouts Lab', 'Practice Flexbox and CSS Grid layouts for mobile and desktop screens.', 3, 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=900&q=85', 'Workspace showing responsive layout design');

-- Note: CourseID 4 ('Responsive Layouts Lab') intentionally has NO resources
-- so LEFT JOIN vs INNER JOIN can be demonstrated.
INSERT INTO resources (CourseID, Title, ResourceType, ResourceURL) VALUES
(1, 'HTML & CSS Starter Guide', 'Article', 'https://developer.mozilla.org/en-US/docs/Learn'),
(1, 'Semantic HTML Checklist', 'Guide', 'https://developer.mozilla.org/en-US/docs/Glossary/Semantics'),
(2, 'Focus Playlist (Ambient Study Session)', 'Audio', 'https://cdn.pixabay.com/audio/2022/10/18/audio_9462c1e5a8.mp3'),
(3, 'Python for Beginners Tutorial', 'Video', 'https://www.youtube.com/embed/kqtD5dpn9C8'),
(3, 'Python Mini-Project Ideas', 'Article', 'https://docs.python.org/3/tutorial/');

-- 3. INNER JOIN (Only courses that have matching resources)

SELECT c.CourseID, c.Title AS CourseTitle, cat.CategoryName, l.LevelName, r.Title AS ResourceTitle, r.ResourceType
FROM courses c
INNER JOIN categories cat ON c.CategoryID = cat.CategoryID
INNER JOIN levels l ON c.LevelID = l.LevelID
INNER JOIN resources r ON c.CourseID = r.CourseID;

-- 4. LEFT JOIN (All courses, including 'Responsive Layouts Lab' with NULL resource)

SELECT c.CourseID, c.Title AS CourseTitle, l.LevelName, r.Title AS ResourceTitle, r.ResourceType
FROM courses c
INNER JOIN levels l ON c.LevelID = l.LevelID
LEFT JOIN resources r ON c.CourseID = r.CourseID;

-- 5. CREATE VIEW & TEST IT

CREATE VIEW course_resources_view AS
SELECT c.CourseID, c.Title AS CourseTitle, l.LevelName, c.DurationWeeks, cat.CategoryName, r.Title AS ResourceTitle, r.ResourceType
FROM courses c
INNER JOIN categories cat ON c.CategoryID = cat.CategoryID
INNER JOIN levels l ON c.LevelID = l.LevelID
INNER JOIN resources r ON c.CourseID = r.CourseID;

SELECT * FROM course_resources_view;

-- 6. AGGREGATION & GROUP BY

SELECT c.CourseID, c.Title AS CourseTitle, COUNT(r.ResourceID) AS ResourceCount
FROM courses c
LEFT JOIN resources r ON c.CourseID = r.CourseID
GROUP BY c.CourseID, c.Title;

SELECT l.LevelName, COUNT(*) AS TotalCourses, SUM(c.DurationWeeks) AS TotalWeeks
FROM courses c
INNER JOIN levels l ON c.LevelID = l.LevelID
GROUP BY l.LevelName;

-- 7. COMMON TABLE EXPRESSION (CTE)

WITH ResourceCounts AS (
    SELECT CourseID, COUNT(*) AS ResourceCount
    FROM resources
    GROUP BY CourseID
)
SELECT c.Title AS CourseTitle, l.LevelName, COALESCE(rc.ResourceCount, 0) AS ResourceCount
FROM courses c
INNER JOIN levels l ON c.LevelID = l.LevelID
LEFT JOIN ResourceCounts rc ON c.CourseID = rc.CourseID;
