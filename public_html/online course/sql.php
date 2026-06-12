<?php include 'navigation.php'; ?>
    <div class="container my-5">
        <section id="sql_and_databases" class="mb-5">
            <h2 class="mb-3">SQL and Popular Database Systems</h2>
            <p>Structured Query Language (SQL) is the standard language used to interact with relational databases. It allows users to perform various operations such as creating, reading, updating, and deleting data (commonly referred to as CRUD operations). SQL is essential for managing and querying relational databases efficiently, ensuring data consistency and accessibility.</p>

            <h3>What is SQL?</h3>
            <ul>
                <li><strong>Definition:</strong> SQL is a domain-specific language designed to manage and manipulate relational databases. It is the backbone of relational database management systems (RDBMS).</li>
                <li><strong>Key Features:</strong>
                    <ul>
                        <li><strong>Querying Data:</strong> Use <code>SELECT</code> to retrieve specific data from a database.</li>
                        <li><strong>Inserting Data:</strong> Add new records using <code>INSERT</code>.</li>
                        <li><strong>Updating Data:</strong> Modify existing data with <code>UPDATE</code>.</li>
                        <li><strong>Deleting Data:</strong> Remove records using <code>DELETE</code>.</li>
                        <li><strong>Schema Management:</strong> Use <code>CREATE</code>, <code>ALTER</code>, and <code>DROP</code> to manage tables and databases.</li>
                        <li><strong>Data Integrity:</strong> Enforce constraints like primary keys, foreign keys, and unique constraints to ensure data consistency.</li>
                    </ul>
                </li>
            </ul>

            <div class="row">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">1. MySQL</h4>
                            <p class="card-text">MySQL is a widely used open-source RDBMS, known for its reliability, speed, and scalability. It powers numerous web applications and platforms worldwide.</p>
                            <ul>
                                <li><strong>Best For:</strong> Web applications, blogs, and content management systems.</li>
                                <li><strong>Key Features:</strong>
                                    <ul>
                                        <li>Support for ACID compliance with InnoDB storage engine.</li>
                                        <li>Wide range of supported programming languages (PHP, Python, Java, etc.).</li>
                                        <li>Robust backup and recovery options.</li>
                                    </ul>
                                </li>
                                <li><strong>Examples:</strong> Used by platforms like WordPress, Facebook, and Twitter.</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">2. PostgreSQL</h4>
                            <p class="card-text">PostgreSQL is a powerful, open-source database system known for its compliance with SQL standards and advanced features like extensibility and concurrency control.</p>
                            <ul>
                                <li><strong>Best For:</strong> High-volume data processing and complex queries.</li>
                                <li><strong>Key Features:</strong>
                                    <ul>
                                        <li>Support for advanced data types (JSON, XML, arrays).</li>
                                        <li>High concurrency with MVCC (Multi-Version Concurrency Control).</li>
                                        <li>Extensible through custom functions and stored procedures.</li>
                                    </ul>
                                </li>
                                <li><strong>Examples:</strong> Used by companies like Instagram and Spotify.</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">3. Microsoft SQL Server</h4>
                            <p class="card-text">Microsoft SQL Server is a proprietary RDBMS designed for enterprise applications with a focus on scalability, security, and integration.</p>
                            <ul>
                                <li><strong>Best For:</strong> Large-scale enterprise systems and business intelligence.</li>
                                <li><strong>Key Features:</strong>
                                    <ul>
                                        <li>Advanced analytics and reporting tools (SSRS, SSAS).</li>
                                        <li>Integration with Microsoft Azure for cloud capabilities.</li>
                                        <li>Robust security features, including data encryption.</li>
                                    </ul>
                                </li>
                                <li><strong>Examples:</strong> Commonly used in ERP systems and enterprise applications.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">4. SQLite</h4>
                            <p class="card-text">SQLite is a lightweight, self-contained database that requires no server setup. It is ideal for mobile applications and small-scale projects.</p>
                            <ul>
                                <li><strong>Best For:</strong> Mobile apps, embedded systems, and prototyping.</li>
                                <li><strong>Key Features:</strong>
                                    <ul>
                                        <li>No configuration or server required; data is stored in a single file.</li>
                                        <li>Small memory footprint and fast performance.</li>
                                        <li>Highly portable across platforms.</li>
                                    </ul>
                                </li>
                                <li><strong>Examples:</strong> Used in Android and iOS applications.</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">5. Oracle Database</h4>
                            <p class="card-text">Oracle Database is a robust RDBMS designed for high-availability, mission-critical systems. It is known for its enterprise-grade features and scalability.</p>
                            <ul>
                                <li><strong>Best For:</strong> Financial systems, large-scale ERP systems, and high-transaction environments.</li>
                                <li><strong>Key Features:</strong>
                                    <ul>
                                        <li>Supports distributed databases and Real Application Clusters (RAC).</li>
                                        <li>Advanced data recovery and backup options.</li>
                                        <li>Comprehensive security with data encryption and auditing.</li>
                                    </ul>
                                </li>
                                <li><strong>Examples:</strong> Used by banks, airlines, and large corporations.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <h3 class="mt-5">SQL Syntax Example</h3>
            <p>Here’s a detailed SQL example using a <em>Student</em> table:</p>
            <pre class="bg-light p-3">
CREATE TABLE Student (
    StudentID INT PRIMARY KEY,
    Name VARCHAR(100),
    Age INT,
    Major VARCHAR(50)
);

-- Insert data
INSERT INTO Student (StudentID, Name, Age, Major) 
VALUES (1, 'Alice', 20, 'Computer Science'),
       (2, 'Bob', 21, 'Mechanical Engineering');

-- Query data
SELECT * FROM Student WHERE Major = 'Computer Science';

-- Update data
UPDATE Student
SET Major = 'Software Engineering'
WHERE StudentID = 1;

-- Delete data
DELETE FROM Student WHERE StudentID = 2;
            </pre>

            <h3 class="mt-5">How to Choose the Right RDBMS?</h3>
            <ul>
                <li><strong>Project Scale:</strong> Choose SQLite for small applications, PostgreSQL or MySQL for medium to large projects, and Oracle or SQL Server for enterprise-level systems.</li>
                <li><strong>Performance Needs:</strong> For high-performance analytics, PostgreSQL and Oracle are excellent options.</li>
                <li><strong>Budget:</strong> MySQL and PostgreSQL are free, while Oracle and SQL Server are premium products with advanced features.</li>
                <li><strong>Integration:</strong> SQL Server integrates well with Microsoft tools, while MySQL works with various platforms.</li>
            </ul>
        </section>
    </div>
    
    <footer class="bg-dark text-white text-center py-4">
        <p>&copy; 2025 Advanced Database Systems. All Rights Reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
