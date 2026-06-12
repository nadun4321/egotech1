<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>EgoTECH</title>

    <meta name="description" content="Learn Database Design & Development Part 2 with EgoTECH: UML, Class Notation, Types of UML Diagrams, Use Case Diagrams, and Activities." />
    <meta name="keywords" content="Database Design, Database Development, UML, Unified Modeling Language, Class Notation, UML Diagrams, Use Case Diagram, Activity Diagram, Software Engineering, EgoTECH" />
    <meta name="author" content="EgoTECH" />
    <meta property="og:title" content="Database Design & Development - Part 2 - EgoTECH" />
    <meta property="og:description" content="A comprehensive guide to UML and its applications in database and software design." />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://egotechworld.com/courses/database-design-part2.php" /> <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
        }
        .animated-heading {
            animation: bounce 5s infinite;
        }
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-20px);
            }
            60% {
                transform: translateY(-10px);
            }
        }
        .sticky-sidebar {
            position: sticky;
            top: 80px; /* Adjust based on navbar height */
            height: calc(100vh - 80px);
            overflow-y: auto;
        }
        .section-title {
            border-left: 5px solid #0d6efd;
            padding-left: 10px;
            margin-top: 50px;
        }
        pre {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            overflow-x: auto;
            font-family: 'Consolas', 'Monaco', monospace;
            font-size: 0.9em;
            color: #333;
            border: 1px solid #e9ecef;
            box-shadow: inset 0 1px 3px rgba(0,0,0,0.05);
        }
        footer {
            background-color: #f1f1f1;
            padding: 40px 0;
            margin-top: 50px;
        }
        /* Specific style for the section headings */
        .section h2, .section h3 {
            margin-top: 30px;
            margin-bottom: 20px;
        }
        .bg-light.p-3.rounded.mb-4 h2 {
            margin-top: 0;
            margin-bottom: 0;
            color: #0d6efd; /* Match primary color */
        }
        .bg-primary {
            background-color: #0d6efd !important;
        }
        .text-white {
            color: #fff !important;
        }
        .content-card {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }
        .content-card ul, .content-card ol {
            margin-bottom: 1rem;
        }
        .content-card li {
            margin-bottom: 0.5rem;
        }
        .content-card h3 {
            color: #0d6efd;
            margin-top: 25px;
            margin-bottom: 15px;
        }
        .visual-diagram {
            background-color: #e9f5ff; /* Light blue background for diagrams */
            border: 1px dashed #a0d8ff;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            margin-bottom: 20px;
            overflow-x: auto; /* Ensure diagrams are scrollable if wide */
        }
    </style>
</head>
<body>

<?php include 'navigation.php'; ?>


<div class="container-fluid">
    <div class="row">
        <nav class="col-md-3 sticky-sidebar bg-white border-end p-3">
            <h5 class="text-center my-3">Topics</h5>
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link" href="#uml">Unified Modeling Language (UML)</a></li>
                <li class="nav-item"><a class="nav-link" href="#class-notation">Class Notation</a></li>
                <li class="nav-item"><a class="nav-link" href="#uml-diagrams">Types of UML Diagrams</a></li>
                <li class="nav-item"><a class="nav-link" href="#use-case-diagram">Use Case Diagram</a></li>
                <li class="nav-item"><a class="nav-link" href="#activity">Activities</a></li>
            </ul>
        </nav>

        <main class="col-md-9 p-4">
            <section id="uml" class="section-title">
                <div class="bg-light p-3 rounded mb-4">
                    <h2>Unified Modeling Language (UML)</h2>
                </div>
                <div class="content-card">
                    <p>Unified Modeling Language (UML) is a standardized visual modeling language widely used for designing and documenting software systems. It provides a versatile, flexible, and user-friendly way to visualize a system's architecture and functionality.</p>
                    <h3>Key Features of UML</h3>
                    <ul>
                        <li><strong>Standardized Notation:</strong> Ensures consistency and clarity in representing system designs across different teams and stakeholders.</li>
                        <li><strong>Versatility:</strong> Suitable for modeling a variety of systems, including software, hardware, and business processes.</li>
                        <li><strong>Comprehensive Approach:</strong> Enables specification, visualization, construction, and documentation of system artifacts.</li>
                    </ul>
                    <h3>Why Use UML?</h3>
                    <ul>
                        <li><strong>Behavior and Structure Representation:</strong> UML diagrams illustrate both the dynamic behavior and static structure of a system.</li>
                        <li><strong>Collaboration Across Stakeholders:</strong> UML aids software engineers, business analysts, and system architects in modeling, designing, and analyzing systems collaboratively.</li>
                        <li><strong>Improved Design and Analysis:</strong> By visualizing the system before development, UML helps identify potential issues early and ensures a robust design.</li>
                    </ul>
                    <h3>Applications of UML</h3>
                    <ul>
                        <li><strong>System Design:</strong> Create detailed blueprints of software systems.</li>
                        <li><strong>Requirement Analysis:</strong> Capture and validate functional and non-functional requirements.</li>
                        <li><strong>Documentation:</strong> Maintain clear records of system architecture for future reference or updates.</li>
                    </ul>
                </div>
            </section>

            <section id="class-notation" class="section-title">
                <div class="bg-light p-3 rounded mb-4">
                    <h2>Class Notation</h2>
                </div>
                <div class="content-card">
                    <p>Class Notation is a central aspect of Unified Modeling Language (UML) used to visualize, specify, construct, and document the structure of object-oriented systems.</p>
                    <h3>Class Notation Breakdown</h3>
                    <ol>
                        <li><strong>Class Name:</strong> Written in the top compartment of the class diagram. Centered and bold to distinguish it clearly. Italics can be used if the class is abstract.</li>
                        <li><strong>Attributes:</strong> Represent the properties or fields of the class. Listed in the middle compartment of the class box. Syntax: <code>visibility name: type = defaultValue</code>.</li>
                        <li><strong>Methods:</strong> Represent the operations or behaviors of the class. Listed in the bottom compartment of the class box. Syntax: <code>visibility name(parameters): returnType</code>.</li>
                        <li><strong>Visibility Notation:</strong> Indicates access levels of attributes and methods:
                            <ul>
                                <li><strong>+ Public:</strong> Accessible to all classes.</li>
                                <li><strong>- Private:</strong> Accessible only within the class.</li>
                                <li><strong># Protected:</strong> Accessible to subclasses.</li>
                                <li><strong>~ Package (default):</strong> Accessible within the same package.</li>
                            </ul>
                        </li>
                    </ol>
                    <h3>Example Class Notation</h3>
                    <pre>
- Student
- id: int = 0
- name: String
- age: int
+ getDetails(): String
+ setName(name: String): void
# calculateGrade(): float
                    </pre>
                </div>
            </section>

            <section id="uml-diagrams" class="section-title">
                <div class="bg-light p-3 rounded mb-4">
                    <h2>Types of UML Diagrams</h2>
                </div>
                <div class="content-card">
                    <p>UML diagrams are divided into two primary categories: <strong>Structural Diagrams</strong> and <strong>Behavioral Diagrams</strong>, representing different aspects of a system's design and functionality.</p>
                    <h3>Structural Diagrams</h3>
                    <ul>
                        <li><strong>Class Diagram:</strong> Represents the classes in a system and their relationships (attributes and methods).</li>
                        <li><strong>Component Diagram:</strong> Shows the organization and dependencies of software components.</li>
                        <li><strong>Object Diagram:</strong> Provides a snapshot of objects and their states at a specific moment.</li>
                        <li><strong>Deployment Diagram:</strong> Models the physical deployment of software on hardware nodes.</li>
                    </ul>
                    <h3>Behavioral Diagrams</h3>
                    <ul>
                        <li><strong>Use Case Diagram:</strong> Illustrates the functional requirements of a system through actors and use cases.</li>
                        <li><strong>Sequence Diagram:</strong> Depicts the sequence of messages exchanged between objects to achieve a specific task.</li>
                        <li><strong>Activity Diagram:</strong> Represents workflows or processes through a sequence of activities.</li>
                        <li><strong>State Diagram:</strong> Shows the states of an object and transitions based on events.</li>
                    </ul>
                </div>
            </section>

            <section id="use-case-diagram" class="section-title">
                <div class="bg-light p-3 rounded mb-4">
                    <h2>Use Case Diagram</h2>
                </div>
                <div class="content-card">
                    <p>A Use Case Diagram in Unified Modeling Language (UML) visually depicts functional requirements. It shows how various actors interact with specific functionalities (use cases) of the system, providing a clear, high-level overview of the system's behavior.</p>
                    <h3>When to Apply Use Case Diagrams</h3>
                    <ul>
                        <li><strong>Requirement Gathering and Analysis:</strong> Ideal for capturing interactions with the system.</li>
                        <li><strong>Facilitating Communication:</strong> Simplifies complex system interactions for technical and non-technical stakeholders.</li>
                        <li><strong>System Design and Validation:</strong> Ensures the system aligns with user expectations.</li>
                        <li><strong>Scope Definition:</strong> Clearly differentiates what is part of the system and what lies outside its scope.</li>
                        <li><strong>Documentation:</strong> Provides an easy-to-read overview of system functionality.</li>
                    </ul>
                    <h3>Use Case Diagram Notations</h3>
                    <ul>
                        <li><strong>Actors:</strong> External entities that interact with the system. Represented as stick figures.</li>
                        <li><strong>Use Cases:</strong> Specific functionalities or actions that the system performs. Represented as ovals.</li>
                        <li><strong>System Boundary:</strong> Highlights the scope of the system. Represented as a rectangular box surrounding the use cases.</li>
                    </ul>
                </div>
            </section>

            <section id="activity" class="section-title">
                <div class="bg-light p-3 rounded mb-4">
                    <h2>Activities</h2>
                </div>
                <div class="content-card">
                    <h3>Activity 01</h3>
                    <p><strong>Scenario Description:</strong> A <strong>library</strong> allows <strong>members</strong> to search for books, borrow books, and return books. The <strong>librarian</strong> manages the books in the system, including adding new books, removing old books, and updating book details.</p>
                    <h3>Activity 02</h3>
                    <p><strong>Scenario Description:</strong> An ATM allows users to withdraw cash, check their account balance, and deposit funds. The bank system processes these transactions and updates the account balance.</p>
                </div>
            </section>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>