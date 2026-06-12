<?php include 'navigation.php'; ?>
    <div class="container my-5">
        <h1 class="text-center mb-4">Programming Basics - Software Engineering Diploma</h1>
        
        <section class="my-4">
            <h2 class="bg-light p-3 rounded">Introduction to Programming</h2>
            <p>Programming is the process of writing a sequence of instructions that a computer can execute to perform a specific task or solve a problem. These instructions are written in programming languages designed to communicate with the computer.</p>
            <p>Just like following a recipe, programming involves providing step-by-step instructions to the computer. Each instruction tells the computer what to do, such as adding numbers, storing information, or displaying text on a screen.</p>
        </section>

        <section class="my-4">
            <h2 class="bg-light p-3 rounded">Programming Languages</h2>
            <p>Programming instructions are written in various languages, including Python, Java, C++, and others. Each language has specific syntax (rules for writing code) and semantics (the meaning of the code).</p>
            <p>Example in Python:</p>
            <pre><code>print("Hello, World!")</code></pre>
        </section>

        <section class="my-4">
            <h2 class="bg-light p-3 rounded">Compilation and Interpretation</h2>
            <p>Once the code is written, it needs to be converted into a form the computer can understand (binary code). This is done via compilation (for compiled languages like C++) or interpretation (for interpreted languages like Python).</p>
        </section>

        <section class="my-4">
            <h2 class="bg-light p-3 rounded">Execution</h2>
            <p>After the code is translated, the computer executes the instructions one by one, following the exact order and logic defined by the programmer. The computer performs tasks such as calculations, data processing, or interacting with users.</p>
        </section>

        <section class="my-4">
            <h2 class="bg-light p-3 rounded">Automation and Efficiency</h2>
            <p>Programming allows tasks to be automated, which helps perform them more efficiently. Rather than manually completing repetitive tasks, a program can automate them, saving time and reducing human error.</p>
        </section>

        <section class="my-4">
            <h2 class="bg-light p-3 rounded">Problem-Solving with Programming</h2>
            <p>At its core, programming is about solving problems. Programmers analyze the problem, break it down into smaller parts, and write code to solve each part step by step.</p>
        </section>

        <section class="my-4">
            <h2 class="bg-light p-3 rounded">Key Benefits of Programming</h2>
            <ul>
                <li><strong>Automation:</strong> Saves time and reduces human error.</li>
                <li><strong>Driving Innovation:</strong> Programming is central to technological advancements, including AI, machine learning, and blockchain.</li>
                <li><strong>Connecting the World:</strong> The internet, social media platforms, and communication apps like WhatsApp and Zoom are powered by programming.</li>
                <li><strong>Enhancing Decision-Making:</strong> Programming tools analyze large data sets, helping businesses make informed decisions.</li>
                <li><strong>Scientific Research:</strong> Programming is essential in simulations, data analysis, and modeling in fields like biology, physics, and climate science.</li>
                <li><strong>Transforming Industries:</strong> Programming has revolutionized sectors like finance, healthcare, entertainment, and education.</li>
                <li><strong>Creating Job Opportunities:</strong> The demand for skilled programmers is high, creating a wealth of career opportunities in technology-related fields.</li>
            </ul>
        </section>

        <section class="my-4">
            <h2 class="bg-light p-3 rounded">Basic Structure of a Program</h2>
            <p>Every program has certain components that allow it to work effectively:</p>
            <ul>
                <li><strong>Variables:</strong> Containers for storing data values.</li>
                <li><strong>Data Types:</strong> Define the kind of data a variable can store, such as integers, floats, strings, and booleans.</li>
                <li><strong>Operators:</strong> Perform operations on variables and values, such as arithmetic and logical operations.</li>
                <li><strong>Expressions:</strong> A combination of variables, values, and operators that produce a result when evaluated.</li>
            </ul>
        </section>

        <section class="my-4">
            <h2 class="bg-light p-3 rounded">Control Structures</h2>
            <h3>If-Else Statements</h3>
            <p>If-Else statements allow the program to make decisions based on conditions. If the condition is true, one set of instructions is executed; if false, another set is executed.</p>
            <pre><code>if age >= 18:
    print("Adult")
else:
    print("Minor")</code></pre>

            <h3>Switch Statements</h3>
            <p>Switch statements are used to evaluate a variable against multiple possible values. While not directly available in Python, similar functionality can be implemented with dictionaries or if-else statements.</p>

            <h3>Loops</h3>
            <p>Loops allow a block of code to be executed repeatedly, either a fixed number of times or until a condition is met. The main types of loops are:</p>
            <ul>
                <li><strong>For Loops:</strong> Used when you know in advance how many times to repeat the code.</li>
                <li><strong>While Loops:</strong> Used when you want to repeat the code until a certain condition is no longer true.</li>
                <li><strong>Do-While Loops:</strong> Similar to while loops but ensures the code runs at least once.</li>
            </ul>
        </section>

        <section class="my-4">
            <h2 class="bg-light p-3 rounded">Functions</h2>
            <p>Functions are blocks of code designed to perform a specific task and can be reused throughout a program.</p>
            <pre><code>def greet(name):
    return f"Hello, {name}!"

print(greet("Alice"))</code></pre>
        </section>

        <section class="my-4">
            <h2 class="bg-light p-3 rounded">Classes and Objects</h2>
            <p>Object-Oriented Programming (OOP) organizes code into objects that represent real-world entities. Objects are instances of classes that define attributes and behaviors.</p>
            <pre><code>class Car:
    def __init__(self, make, model):
        self.make = make
        self.model = model

    def display_info(self):
        return f"{self.make} {self.model}"

car1 = Car("Toyota", "Corolla")
print(car1.display_info())</code></pre>
        </section>

        <section class="my-4">
            <h2 class="bg-light p-3 rounded">Error Handling</h2>
            <p>Handling errors in code ensures that the program doesn't crash unexpectedly. Python uses <code>try</code> and <code>except</code> blocks to catch and manage errors.</p>
            <pre><code>try:
    num = int(input("Enter a number: "))
except ValueError:
    print("That was not a valid number!")</code></pre>
        </section>

        <section class="my-4">
            <h2 class="bg-light p-3 rounded">Pseudocode Example</h2>
            <p>Pseudocode combines human-readable instructions with program logic to outline how a problem can be solved. For example, to print numbers from 1 to 10 and check whether each is odd or even:</p>
            <pre><code>while i <= 10:
    if i % 2 == 0:
        print(i, "Even")
    else:
        print(i, "Odd")
    i += 1</code></pre>
        </section>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
