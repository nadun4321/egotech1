<?php include 'navigation.php'; ?>
<?php include 'programming_nav.php'; ?>
    <div class="container my-5">
        <h1 class="text-center mb-4">Variables in Programming</h1>
        
        <section>
            <h2 class="bg-light p-3 rounded">What are Variables?</h2>
            <p>In programming, a <strong>variable</strong> is a storage location in the computer’s memory that is associated with a name (identifier) and used to store data that can be modified during program execution. The value of a variable can change, and it allows the program to hold data for later use.</p>
            <p>Think of a variable as a labeled box that can hold a value. You can change the value inside the box, but the label (the variable name) remains the same.</p>
        </section>

        <section>
            <h2 class="bg-light p-3 rounded">How to Declare Variables</h2>
            <p>In most programming languages, variables must be declared before they can be used. In Python, variables are dynamically typed, meaning you don't have to specify their type when declaring them. The type is determined automatically based on the assigned value.</p>
            <h3>Example in Python:</h3>
            <pre><code>age = 25
name = "Alice"
is_student = True</code></pre>
            <p>In this example:</p>
            <ul>
                <li><code>age</code> is an integer variable holding the value 25.</li>
                <li><code>name</code> is a string variable holding the value "Alice".</li>
                <li><code>is_student</code> is a boolean variable holding the value True.</li>
            </ul>
        </section>

        <section>
            <h2 class="bg-light p-3 rounded">Variable Naming Rules</h2>
            <p>In Python, variable names must follow certain rules:</p>
            <ul>
                <li>Must start with a letter (a-z, A-Z) or an underscore (_).</li>
                <li>The remaining characters can be letters, numbers (0-9), or underscores (_).</li>
                <li>Variable names are case-sensitive (e.g., <code>age</code> and <code>Age</code> are different variables).</li>
                <li>Cannot use Python keywords (e.g., <code>class</code>, <code>if</code>, <code>else</code>, etc.) as variable names.</li>
            </ul>
            <h3>Examples:</h3>
            <pre><code>user_name = "John"   # Valid variable name
_123abc = 10            # Valid variable name
class = "Programming"   # Invalid variable name (reserved keyword)</code></pre>
        </section>

        <section>
            <h2 class="bg-light p-3 rounded">Types of Variables</h2>
            <p>Variables can hold different types of data. The type of data a variable holds defines what operations can be performed on it. Below are common types of variables:</p>
            <ul>
                <li><strong>Integer:</strong> Whole numbers, e.g., <code>age = 30</code></li>
                <li><strong>Float:</strong> Decimal numbers, e.g., <code>price = 19.99</code></li>
                <li><strong>String:</strong> A sequence of characters, e.g., <code>name = "Alice"</code></li>
                <li><strong>Boolean:</strong> True or False values, e.g., <code>is_active = True</code></li>
                <li><strong>List:</strong> An ordered collection of items, e.g., <code>numbers = [1, 2, 3]</code></li>
                <li><strong>Dictionary:</strong> A collection of key-value pairs, e.g., <code>person = {"name": "John", "age": 25}</code></li>
            </ul>
        </section>

        <section>
            <h2 class="bg-light p-3 rounded">Assigning Values to Variables</h2>
            <p>In Python, assigning a value to a variable is simple. You use the assignment operator <code>=</code>. This operator assigns the value on the right to the variable on the left.</p>
            <h3>Example in Python:</h3>
            <pre><code>height = 5.7      # Assigning a float value
name = "Alice"      # Assigning a string value
is_active = True    # Assigning a boolean value</code></pre>
            <p>Once assigned, you can use the variable in your program for calculations, decisions, or displaying the value.</p>
        </section>

        <section>
            <h2 class="bg-light p-3 rounded">Reassigning Variable Values</h2>
            <p>Variables are dynamic in Python, meaning you can change the value of a variable at any time. This is called reassigning a variable.</p>
            <h3>Example of Reassigning:</h3>
            <pre><code>age = 25
print(age)    # Output: 25

age = 30      # Reassigning a new value
print(age)    # Output: 30</code></pre>
            <p>Here, we first assign <code>age</code> the value 25 and print it. Then, we reassign <code>age</code> to 30 and print the new value.</p>
        </section>

        <section>
            <h2 class="bg-light p-3 rounded">Using Variables in Expressions</h2>
            <p>Variables can be used in expressions to perform operations on the stored data. You can combine variables, use arithmetic operators, and more.</p>
            <h3>Example:</h3>
            <pre><code>x = 10
y = 5
sum = x + y       # Adding two variables
product = x * y   # Multiplying two variables

print(sum)        # Output: 15
print(product)    # Output: 50</code></pre>
            <p>In this example, we use variables <code>x</code> and <code>y</code> in an addition and multiplication expression to compute their sum and product.</p>
        </section>

        <section>
            <h2 class="bg-light p-3 rounded">Scope of Variables</h2>
            <p>The <strong>scope</strong> of a variable defines where it can be accessed in the program. There are two main types of scope:</p>
            <ul>
                <li><strong>Local Scope:</strong> A variable is local if it is defined inside a function. It can only be accessed within that function.</li>
                <li><strong>Global Scope:</strong> A variable is global if it is defined outside any function. It can be accessed from anywhere in the program.</li>
            </ul>
            <h3>Example of Scope:</h3>
            <pre><code>x = 10    # Global variable

def my_function():
    y = 5   # Local variable
    print(x)  # Can access global variable

my_function()
print(y)  # Error: 'y' is not defined outside the function</code></pre>
            <p>In this example, the global variable <code>x</code> is accessible inside the function <code>my_function</code>, but the local variable <code>y</code> cannot be accessed outside the function.</p>
        </section>

        <section>
            <h2 class="bg-light p-3 rounded">Best Practices for Naming Variables</h2>
            <p>Good variable names make your code more readable and maintainable. Here are some best practices for naming variables:</p>
            <ul>
                <li><strong>Descriptive Names:</strong> Use names that describe the data the variable holds. For example, use <code>age</code> for a variable that stores a person's age, instead of just <code>x</code>.</li>
                <li><strong>Use CamelCase or Snake_case:</strong> In Python, it's common to use <strong>snake_case</strong> (e.g., <code>student_age</code>) for variable names.</li>
                <li><strong>Avoid Single Letters:</strong> While variables like <code>x</code> or <code>y</code> are fine for temporary values, use meaningful names for clarity.</li>
                <li><strong>Consistency:</strong> Stick to a consistent naming style throughout your program to improve readability.</li>
            </ul>
        </section>

        <section>
            <h2 class="bg-light p-3 rounded">Conclusion</h2>
            <p>Variables are fundamental in programming, allowing data to be stored, manipulated, and reused throughout your program. By understanding how to declare, assign, and use variables effectively, you can start building more complex programs and solving real-world problems.</p>
            <p>As you continue your learning, remember to follow good practices for naming variables and manage their scope appropriately to write clean and efficient code.</p>
        </section>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
