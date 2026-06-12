<?php include 'navigation.php'; ?>
<?php include 'programming_nav.php'; ?>
    <div class="container my-5">
        <h1 class="text-center mb-4">Functions in Programming</h1>
        
        <section>
            <h2 class="bg-light p-3 rounded">What Are Functions?</h2>
            <p>A <strong>function</strong> is a block of code designed to perform a specific task. Functions help organize your code by grouping related instructions together, making your programs more modular, readable, and reusable. Once a function is defined, it can be called multiple times throughout the program, which helps avoid code duplication.</p>
            <p>Functions are essential in programming as they allow you to write code that can be executed multiple times without having to rewrite the same logic. This leads to more efficient and maintainable code.</p>
        </section>

        <section>
            <h2 class="bg-light p-3 rounded">Defining Functions</h2>
            <p>In Python, functions are defined using the <code>def</code> keyword followed by the function name, parentheses, and a colon. The block of code inside the function is indented.</p>
            <h3>Basic Syntax of a Function:</h3>
            <pre><code>def function_name(parameters):
    # Function body
    statement(s)
    return result</code></pre>
            <p>Let’s break this down:</p>
            <ul>
                <li><strong>def:</strong> This keyword is used to define a function in Python.</li>
                <li><strong>function_name:</strong> The name of the function (choose descriptive names).</li>
                <li><strong>parameters:</strong> The values you pass to the function (optional; a function may not have parameters).</li>
                <li><strong>return:</strong> This keyword returns the result from the function (optional).</li>
            </ul>
        </section>

        <section>
            <h2 class="bg-light p-3 rounded">Function Example</h2>
            <p>Let’s look at a basic example of a function that adds two numbers:</p>
            <h3>Example:</h3>
            <pre><code>def add_numbers(x, y):
    result = x + y
    return result

# Calling the function
sum = add_numbers(10, 20)
print(sum)  # Output: 30</code></pre>
            <p>In this example:</p>
            <ul>
                <li>The function <code>add_numbers</code> takes two parameters, <code>x</code> and <code>y</code>.</li>
                <li>The function calculates their sum and returns the result.</li>
                <li>The function is then called with arguments 10 and 20, and the result is printed.</li>
            </ul>
        </section>

        <section>
            <h2 class="bg-light p-3 rounded">Function Parameters</h2>
            <p>Functions can accept inputs, called <strong>parameters</strong>, that can be used inside the function body. Parameters allow you to pass data into the function when calling it. There are different ways to pass parameters into a function:</p>

            <h3>Positional Parameters</h3>
            <p>Positional parameters are the most common type. The values are passed to the function in the same order as the parameters are defined in the function signature.</p>
            <h4>Example:</h4>
            <pre><code>def greet(name, age):
    print(f"Hello, {name}. You are {age} years old.")

greet("Alice", 25)  # Output: "Hello, Alice. You are 25 years old."</code></pre>

            <h3>Keyword Parameters</h3>
            <p>Keyword parameters are passed to the function by explicitly specifying the parameter names. The order of the arguments doesn't matter when using keyword arguments.</p>
            <h4>Example:</h4>
            <pre><code>def greet(name, age):
    print(f"Hello, {name}. You are {age} years old.")

greet(age=25, name="Alice")  # Output: "Hello, Alice. You are 25 years old."</code></pre>

            <h3>Default Parameters</h3>
            <p>You can assign default values to parameters. If no argument is passed for a parameter, the default value is used.</p>
            <h4>Example:</h4>
            <pre><code>def greet(name, age=18):
    print(f"Hello, {name}. You are {age} years old.")

greet("Alice")  # Output: "Hello, Alice. You are 18 years old."
greet("Bob", 30)  # Output: "Hello, Bob. You are 30 years old."</code></pre>
        </section>

        <section>
            <h2 class="bg-light p-3 rounded">Return Statement</h2>
            <p>The <code>return</code> statement is used to send a result from the function back to the caller. Once the <code>return</code> statement is executed, the function exits, and the program continues with the code after the function call.</p>
            <h3>Example of Return:</h3>
            <pre><code>def multiply(a, b):
    return a * b

result = multiply(5, 4)
print(result)  # Output: 20</code></pre>
            <p>In this example, the function <code>multiply</code> returns the product of the two input values <code>a</code> and <code>b</code>. The returned result is stored in the variable <code>result</code> and printed.</p>
        </section>

        <section>
            <h2 class="bg-light p-3 rounded">Function Scope</h2>
            <p>The <strong>scope</strong> of a variable refers to where that variable can be accessed within the program. Variables defined inside a function are called <strong>local variables</strong> and are only accessible within that function. Variables defined outside any function are called <strong>global variables</strong> and can be accessed throughout the program.</p>

            <h3>Local Variable Example:</h3>
            <pre><code>def my_function():
    x = 10  # Local variable
    print(x)

my_function()  # Output: 10
print(x)  # Error: NameError: name 'x' is not defined outside the function</code></pre>

            <h3>Global Variable Example:</h3>
            <pre><code>x = 5  # Global variable

def my_function():
    print(x)  # Accessing global variable

my_function()  # Output: 5</code></pre>
        </section>

        <section>
            <h2 class="bg-light p-3 rounded">Lambda Functions</h2>
            <p>A <strong>lambda function</strong> is a small anonymous function that can take any number of arguments but can only have one expression. The <code>lambda</code> function is useful for short, simple operations where you don't want to define a full function.</p>
            <h3>Syntax:</h3>
            <pre><code>lambda arguments: expression</code></pre>
            <h3>Example:</h3>
            <pre><code>multiply = lambda a, b: a * b
result = multiply(5, 4)
print(result)  # Output: 20</code></pre>
            <p>The <code>lambda</code> function takes two parameters, <code>a</code> and <code>b</code>, and returns their product. It is assigned to the variable <code>multiply</code>, and then called with the arguments 5 and 4.</p>
        </section>

        <section>
            <h2 class="bg-light p-3 rounded">Recursion</h2>
            <p>A function is said to be <strong>recursive</strong> if it calls itself in order to solve a problem. Recursion is useful for problems that can be broken down into smaller subproblems, like calculating factorials or navigating tree structures.</p>

            <h3>Example of Recursion (Factorial):</h3>
            <pre><code>def factorial(n):
    if n == 1:
        return 1
    else:
        return n * factorial(n-1)

print(factorial(5))  # Output: 120</code></pre>
            <p>In this example, the <code>factorial</code> function calls itself to calculate the factorial of a number. The recursion continues until it reaches the base case (<code>n == 1</code>).</p>
        </section>

        <section>
            <h2 class="bg-light p-3 rounded">Conclusion</h2>
            <p>Functions are fundamental building blocks in programming. They allow you to break down your code into smaller, reusable pieces. By mastering functions, you can write clean, modular, and efficient code.</p>
            <p>As you continue learning, you’ll explore more advanced concepts related to functions, such as higher-order functions, decorators, and closures. But for now, understanding the basics of defining and using functions will help you structure your programs effectively.</p>
        </section>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
