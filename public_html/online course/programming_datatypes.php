<?php include 'navigation.php'; ?>
<?php include 'programming_nav.php'; ?>
    <div class="container my-5">
        <h1 class="text-center mb-4">Data Types in Programming</h1>
        
        <section>
            <h2 class="bg-light p-3 rounded">What Are Data Types?</h2>
            <p>In programming, a <strong>data type</strong> defines the type of data that can be stored in a variable. It determines the operations that can be performed on that data and how it is stored in memory. Each programming language supports a set of built-in data types, and Python is no exception.</p>
            <p>Python is a dynamically typed language, meaning that you do not have to explicitly declare the type of a variable when assigning it a value. The type is inferred automatically based on the value assigned to the variable.</p>
        </section>

        <section>
            <h2 class="bg-light p-3 rounded">Common Data Types in Python</h2>
            <p>Python supports several built-in data types that are used for different kinds of data. Below are the most commonly used data types:</p>
            <ul>
                <li><strong>Integer (<code>int</code>):</strong> Whole numbers, e.g., 1, -5, 100.</li>
                <li><strong>Floating Point Number (<code>float</code>):</strong> Decimal numbers, e.g., 3.14, -0.001, 100.0.</li>
                <li><strong>String (<code>str</code>):</strong> Sequence of characters enclosed in quotes, e.g., "Hello, World!", "Python".</li>
                <li><strong>Boolean (<code>bool</code>):</strong> Logical values, either <code>True</code> or <code>False</code>.</li>
                <li><strong>List (<code>list</code>):</strong> Ordered collection of items, which can be of different data types, e.g., [1, 2, 3], ["apple", 10, True].</li>
                <li><strong>Tuple (<code>tuple</code>):</strong> Ordered, immutable collection of items, e.g., (1, 2, 3), ("red", "green").</li>
                <li><strong>Dictionary (<code>dict</code>):</strong> Collection of key-value pairs, e.g., {"name": "Alice", "age": 30}.</li>
                <li><strong>Set (<code>set</code>):</strong> Unordered collection of unique items, e.g., {1, 2, 3}, {"apple", "banana"}.</li>
            </ul>
        </section>

        <section>
            <h2 class="bg-light p-3 rounded">Examples of Python Data Types</h2>
            <p>Here are examples showing how each of these data types is used in Python:</p>

            <h3>Integer</h3>
            <pre><code>x = 10
y = -5
print(x + y)  # Output: 5</code></pre>
            
            <h3>Float</h3>
            <pre><code# Decimal numbers
x = 3.14
y = -0.001
print(x * y)  # Output: -0.00000314</code></pre>

            <h3>String</h3>
            <pre><code# Sequence of characters
greeting = "Hello, World!"
name = "Alice"
print(greeting + " " + name)  # Output: "Hello, World! Alice"</code></pre>

            <h3>Boolean</h3>
            <pre><code# Logical values
is_valid = True
is_admin = False
print(is_valid and is_admin)  # Output: False</code></pre>

            <h3>List</h3>
            <pre><code# Ordered collection of items
fruits = ["apple", "banana", "cherry"]
print(fruits[1])  # Output: "banana"</code></pre>

            <h3>Tuple</h3>
            <pre><code# Ordered, immutable collection of items
coordinates = (10, 20)
print(coordinates[0])  # Output: 10</code></pre>

            <h3>Dictionary</h3>
            <pre><code# Collection of key-value pairs
person = {"name": "Alice", "age": 30}
print(person["name"])  # Output: "Alice"</code></pre>

            <h3>Set</h3>
            <pre><code# Unordered collection of unique items
unique_numbers = {1, 2, 3, 3}
print(unique_numbers)  # Output: {1, 2, 3}</code></pre>
        </section>

        <section>
            <h2 class="bg-light p-3 rounded">How Python Handles Data Types</h2>
            <p>Python is dynamically typed, which means you don’t need to explicitly define the type of a variable. Python will automatically infer the type based on the assigned value.</p>
            <h3>Example of Dynamic Typing:</h3>
            <pre><code>x = 10   # x is an integer
x = "Hello"  # Now, x is a string
print(type(x))  # Output: <class 'str'></code></pre>
            <p>In this example, the type of <code>x</code> changes from an integer to a string. The <code>type()</code> function shows the current type of the variable.</p>
        </section>

        <section>
            <h2 class="bg-light p-3 rounded">Type Conversion</h2>
            <p>In Python, you can convert one data type to another using type conversion functions. Here are some common type conversion functions:</p>
            <ul>
                <li><strong>int():</strong> Converts a value to an integer.</li>
                <li><strong>float():</strong> Converts a value to a float.</li>
                <li><strong>str():</strong> Converts a value to a string.</li>
                <li><strong>bool():</strong> Converts a value to a boolean (True or False).</li>
            </ul>
            <h3>Example of Type Conversion:</h3>
            <pre><code# Converting a float to an integer
x = 3.14
y = int(x)
print(y)  # Output: 3

# Converting an integer to a string
z = str(y)
print(z)  # Output: "3"</code></pre>
        </section>

        <section>
            <h2 class="bg-light p-3 rounded">Mutable vs Immutable Types</h2>
            <p>In Python, some data types are <strong>mutable</strong>, which means their values can be changed after they are created, while others are <strong>immutable</strong>, meaning their values cannot be changed once they are created.</p>
            <h3>Mutable Data Types:</h3>
            <ul>
                <li><strong>List:</strong> Lists are mutable, and their contents can be modified.</li>
                <li><strong>Dictionary:</strong> Dictionaries are mutable, and key-value pairs can be added or removed.</li>
                <li><strong>Set:</strong> Sets are mutable, and elements can be added or removed.</li>
            </ul>
            <h3>Immutable Data Types:</h3>
            <ul>
                <li><strong>String:</strong> Strings are immutable, and their contents cannot be changed.</li>
                <li><strong>Tuple:</strong> Tuples are immutable, and their values cannot be modified.</li>
                <li><strong>Integer:</strong> Integers are immutable. Any operation that appears to change an integer actually creates a new object.</li>
            </ul>
            <h3>Example of Mutability:</h3>
            <pre><code# List (mutable)
numbers = [1, 2, 3]
numbers[0] = 10
print(numbers)  # Output: [10, 2, 3]

# String (immutable)
text = "Hello"
text[0] = "h"  # This will cause an error: 'str' object does not support item assignment</code></pre>
        </section>

        <section>
            <h2 class="bg-light p-3 rounded">Conclusion</h2>
            <p>Understanding data types is fundamental to programming. They help define the kinds of operations you can perform on data and how that data is stored in memory. Python’s built-in data types provide a wide range of options for managing different types of information in your programs.</p>
            <p>As you advance in your programming journey, you'll learn more about how to use these data types effectively, how to convert between them, and how to choose the right one for the task at hand.</p>
        </section>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
