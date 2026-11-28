/*CREATE TABLE*/
-- Create the jobs table
USE cgroup_project2;
CREATE TABLE jobs(
    job_reference VARCHAR (20) PRIMARY KEY,
    title VARCHAR (100) NOT NULL,
    job_type VARCHAR (30) NOT NULL,
    description text NOT NULL,
    location VARCHAR(100) NOT NULL,
    salary VARCHAR(80) NOT NULL,
    reports_to VARCHAR(100) NOT NULL

);

-- Create the job items table
CREATE TABLE job_items (
    item_id INT AUTO_INCREMENT PRIMARY KEY,
    job_reference VARCHAR(20) NOT NULL,
    item_type VARCHAR(50) NOT NULL,
    item_text TEXT NOT NULL,
    FOREIGN KEY (job_reference)
        REFERENCES jobs(job_reference) -- check job ref with jobs table 
);
 
/*INSERT VALUE INTO TABLE*/
-- Insert job descriptions
INSERT INTO jobs (
    job_reference,
    title,
    job_type,
    description,
    location,
    salary,
    reports_to
)
VALUES
(
    'SOL01',
    'Front-End Web Developer',
    'FULL TIME',
    'Develop and maintain responsive, accessible, and user-friendly websites that support our clean energy projects. Work with designers and back-end developers to create reliable digital experiences across different devices and browsers.',
    'Melbourne, Australia',
    'AUD $85,000-$105,000 / yr',
    'Digital Technology Manager'
),
(
    'SOL02',
    'Backend Developer',
    'FULL TIME',
    'Develop and maintain secure, reliable, and scalable server-side applications that support our clean energy projects. Work with databases, APIs, and front-end developers to deliver efficient digital solutions for customers and communities.',
    'Melbourne, Australia',
    'AUD $90,000 - $110,000 / yr',
    'Backend Engineering Lead'
);

-- Insert job responsibilities and requirements
INSERT INTO job_items (job_reference, item_type, item_text)
VALUES

-- SOL01: Key Responsibilities
('SOL01', 'responsibility', 'Develop and maintain responsive web pages using HTML, CSS, and JavaScript.'),
('SOL01', 'responsibility', 'Translate approved designs into functional and accessible user interfaces.'),
('SOL01', 'responsibility', 'Collaborate with back-end developers to integrate APIs and dynamic content.'),
('SOL01', 'responsibility', 'Test, debug, and resolve cross-browser compatibility issues.'),
('SOL01', 'responsibility', 'Improve website performance, accessibility, and mobile usability.'),

-- SOL01: Essential Requirements
('SOL01', 'essential', 'Strong knowledge of HTML5, CSS3, and JavaScript.'),
('SOL01', 'essential', 'Understanding of responsive web design and cross-browser compatibility.'),
('SOL01', 'essential', 'Familiarity with Git and version control workflows.'),
('SOL01', 'essential', 'Basic knowledge of web accessibility standards and testing.'),
('SOL01', 'essential', 'Good problem-solving, communication, and teamwork skills.'),

-- SOL01: Preferable Requirements
('SOL01', 'preferable', 'Experience with a front-end framework such as React or Vue.'),
('SOL01', 'preferable', 'Familiarity with REST APIs and front-end performance optimisation.'),
('SOL01', 'preferable', 'Interest in renewable energy and sustainable technology.'),

-- SOL02: Key Responsibilities
('SOL02', 'responsibility', 'Develop and maintain server-side applications using Node.js or Python.'),
('SOL02', 'responsibility', 'Design, develop, and maintain RESTful APIs for web applications.'),
('SOL02', 'responsibility', 'Design and optimise database queries to ensure efficient data management.'),
('SOL02', 'responsibility', 'Implement secure authentication, data validation, and error handling.'),
('SOL02', 'responsibility', 'Collaborate with front-end developers to integrate server-side functionality.'),
('SOL02', 'responsibility', 'Test, debug, and improve application performance, reliability, and scalability.'),

-- SOL02: Essential Requirements
('SOL02', 'essential', 'Proficiency in at least one server-side programming language, such as JavaScript (with Node.js) or Python.'),
('SOL02', 'essential', 'Good understanding of relational databases, SQL, and database management.'),
('SOL02', 'essential', 'Experience developing and integrating RESTful APIs.'),
('SOL02', 'essential', 'Understanding of web security, authentication, and data validation.'),
('SOL02', 'essential', 'Familiarity with Git and version control workflows.'),
('SOL02', 'essential', 'Strong problem-solving, debugging, and teamwork skills.'),

-- SOL02: Preferable Requirements
('SOL02', 'preferable', 'Experience with cloud platforms such as AWS or Microsoft Azure.'),
('SOL02', 'preferable', 'Familiarity with Docker and containerised applications.'),
('SOL02', 'preferable', 'Knowledge of automated testing and continuous integration practices.'),
('SOL02', 'preferable', 'Interest in renewable energy and sustainable technology.');