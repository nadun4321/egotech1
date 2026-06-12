<?php include 'navigation.php'; ?>
<?php include 'programming_nav.php'; ?>
    <div class="container my-5">
        <h1 class="text-center mb-4">Control Structures in Programming</h1>
        
        <section>
            <h2 class="bg-light p-3 rounded">What are Control Structures?</h2>
            <p>In programming, control structures are constructs that manage the flow of execution based on certain conditions or repetitions. They help to determine the path of execution for the program. Control structures are essential for making decisions, looping through code, and controlling the flow of logic in a program.</p>
            <p>There are three main types of control structures:</p>
            <ul>
                <li><strong>Conditional Statements:</strong> Make decisions based on conditions (e.g., <code>if</code>, <code>else</code>, <code>elif</code>).</li>
                <li><strong>Loops:</strong> Repeat a block of code multiple times (e.g., <code>for</code>, <code>while</code>).</li>
                <li><strong>Switch Statements:</strong> Test a variable against multiple values (though not directly supported in Python, alternatives are available).</li>
            </ul>
        </section>

        <section>
            <h2 class="bg-light p-3 rounded">Conditional Statements</h2>
            <p>Conditional statements allow your program to make decisions based on conditions (true or false). In Python, the most common conditional statements are <code>if</code>, <code>elif</code>, and <code>else</code>.</p>
            
            <h3>if Statement</h3>
            <p>The <code>if</code> statement evaluates a condition, and if it’s true, the code block inside it is executed.</p>
            <h4>Example:</h4>
            <pre><code>age = 18
if age >= 18:
    print("You are an adult")  # This will be printed since the condition is true</code></pre>

            <h3>elif (Else if) Statement</h3>
            <p>If the initial <code>if</code> condition is false, the <code>elif</code> statement can be used to check for another condition.</p>
            <h4>Example:</h4>
            <pre><code>age = 16
if age >= 18:
    print("You are an adult")
elif age >= 13:
    print("You are a teenager")  # This will be printed since the first condition is false but the second one is true</code></pre>

            <h3>else Statement</h3>
            <p>If none of the conditions in the <code>if</code> or <code>elif</code> blocks are true, the code inside the <code>else</code> block is executed.</p>
            <h4>Example:</h4>
            <pre><code>age = 10
if age >= 18:
    print("You are an adult")
elif age >= 13:
    print("You are a teenager")
else:
    print("You are a child")  # This will be printed since the previous conditions are false</code></pre>
        </section>

        <section>
            <h2 class="bg-light p-3 rounded">Loops</h2>
            <p>Loops are used to execute a block of code multiple times. There are two main types of loops in Python: the <code>for</code> loop and the <code>while</code> loop.</p>

            <h3>for Loop</h3>
            <p>The <code>for</code> loop is used when you know beforehand how many times you want to execute a statement or a block of statements. It is commonly used to iterate over a sequence (like a list, string, or range).</p>
            <h4>Example:</h4>
            <pre><code>for i in range(5):
    print(i)  # This will print numbers from 0 to 4</code></pre>

            <p>The <code>range()</code> function generates a sequence of numbers, which the <code>for</code> loop iterates over.</p>

            <h3>while Loop</h3>
            <p>The <code>while</code> loop repeats a block of code as long as a specified condition is true. This loop is used when you don't know beforehand how many times the loop should run.</p>
            <h4>Example:</h4>
            <pre><code>i = 0
while i < 5:
    print(i)
    i += 1  # This will print numbers from 0 to 4</code></pre>

            <p>In this example, the loop runs as long as the condition <code>i < 5</code> is true. The value of <code>i</code> is incremented inside the loop until the condition becomes false.</p>

            <h3>Nested Loops</h3>
            <p>Sometimes, you may need to place one loop inside another. These are called nested loops.</p>
            <h4>Example:</h4>
            <pre><code>for i in range(3):
    for j in range(3):
        print(f"i = {i}, j = {j}")  # This will print combinations of i and j</code></pre>
        </section>

        <section>
            <h2 class="bg-light p-3 rounded">Switch Statement</h2>
            <p>Python does not have a built-in <code>switch</code> statement like other programming languages such as C or Java. However, we can simulate switch-like behavior using <code>if</code>-<code>elif</code>-<code>else</code> statements or dictionaries.</p>

            <h3>Simulating Switch Using if-elif-else</h3>
            <p>Here’s an example of how you can simulate a switch statement in Python using <code>if</code>-<code>elif</code>-<code>else</code>:</p>
            <h4>Example:</h4>
            <pre><code>day = 3
if day == 1:
    print("Monday")
elif day == 2:
    print("Tuesday")
elif day == 3:
    print("Wednesday")  # This will be printed for day == 3</code></pre>

            <h3>Simulating Switch Using Dictionary</h3>
            <p>Another approach is to use a dictionary to map keys to values and simulate the switch statement functionality:</p>
            <h4>Example:</h4>
            <pre><code>days = {1: "Monday", 2: "Tuesday", 3: "Wednesday"}
day = 3
print(days.get(day, "Invalid day"))  # This will print "Wednesday" for day == 3</code></pre>
        </section>

        <section>
            <h2 class="bg-light p-3 rounded">Break and Continue Statements</h2>
            <p>Python also supports the <code>break</code> and <code>continue</code> statements, which are used to alter the flow of loops.</p>

            <h3>break Statement</h3>
            <p>The <code>break</code> statement is used to exit a loop prematurely when a certain condition is met.</p>
            <h4>Example:</h4>
            <pre><code>for i in range(5):
    if i == 3:
        break  # This will stop the loop when i == 3
    print(i)</code></pre>
            <p>In this example, the loop will break when <code>i == 3</code>, so it will print 0, 1, and 2.</p>

            <h3>continue Statement</h3>
            <p>The <code>continue</code> statement is used to skip the current iteration of a loop and proceed to the next iteration.</p>
            <h4>Example:</h4>
            <pre><code>for i in range(5):
    if i == 3:
        continue  # This will skip the iteration when i == 3
    print(i)</code></pre>
            <p>In this example, the loop will skip the iteration where <code>i == 3</code> and print 0, 1, 2, and 4.</p>
        </section>

        <section>
            <h2 class="bg-light p-3 rounded">Conclusion</h2>
            <p>Control structures are essential building blocks in programming, allowing you to make decisions and repeat tasks. Understanding how to use conditional statements, loops, and other control flow mechanisms helps you create more efficient and powerful programs.</p>
            <p>As you advance, you will learn more about complex control structures, but these fundamental concepts are the foundation of all programming logic.</p>
        </section>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
