<?php include 'navigation.php'; ?>
<?php include 'programming_nav.php'; ?>
    <div class="container my-5">
        <h1 class="text-center mb-4">Object-Oriented Programming (OOP)</h1>
        
        <section>
            <h2 class="bg-light p-3 rounded">What is Object-Oriented Programming (OOP)?</h2>
            <p>Object-Oriented Programming (OOP) is a programming paradigm that uses objects and classes to organize code. In OOP, programs are structured around data (objects) and the operations that can be performed on them (methods). It’s designed to model real-world systems more intuitively, making code more reusable, scalable, and maintainable.</p>
            <p>OOP revolves around four key principles:</p>
            <ul>
                <li><strong>Encapsulation:</strong> Bundling data and methods into a single unit (class).</li>
                <li><strong>Abstraction:</strong> Hiding complex implementation details and exposing only necessary parts.</li>
                <li><strong>Inheritance:</strong> A mechanism that allows one class to inherit attributes and methods from another class.</li>
                <li><strong>Polymorphism:</strong> The ability to use a method or attribute in multiple ways, depending on the context.</li>
            </ul>
        </section>

        <section>
            <h2 class="bg-light p-3 rounded">Classes and Objects</h2>
            <p>In OOP, the main building blocks are <strong>classes</strong> and <strong>objects</strong>.</p>

            <h3>Class</h3>
            <p>A <strong>class</strong> is a blueprint for creating objects. It defines the properties (attributes) and methods (functions) that an object created from the class will have.</p>

            <h3>Object</h3>
            <p>An <strong>object</strong> is an instance of a class. It contains real values for the properties defined in the class and can use the methods defined by the class.</p>

            <h4>Example:</h4>
            <pre><code>class Person:
    def __init__(self, name, age):
        self.name = name
        self.age = age

    def greet(self):
        return f"Hello, my name is {self.name} and I am {self.age} years old."

# Creating an object
person1 = Person("Alice", 30)
print(person1.greet())  # Output: "Hello, my name is Alice and I am 30 years old."</code></pre>
            <p>In this example, <code>Person</code> is the class, and <code>person1</code> is an object (instance) of the class. The class defines two attributes, <code>name</code> and <code>age</code>, and a method <code>greet()</code>.</p>
        </section>

        <section>
            <h2 class="bg-light p-3 rounded">Encapsulation</h2>
            <p><strong>Encapsulation</strong> refers to bundling the data (attributes) and methods that operate on the data into a single unit, i.e., a class. It helps in hiding the internal state of an object and only exposing the necessary details through public methods.</p>
            <p>In Python, encapsulation can be achieved by using <strong>private</strong> and <strong>public</strong> access modifiers. By convention, variables prefixed with an underscore (<code>_</code>) are considered "protected," and variables with two underscores (<code>__</code>) are considered "private" (not directly accessible from outside the class).</p>
            
            <h4>Example:</h4>
            <pre><code>class Car:
    def __init__(self, make, model):
        self.make = make  # Public attribute
        self.__model = model  # Private attribute

    def get_model(self):
        return self.__model

# Creating an object
car = Car("Toyota", "Corolla")
print(car.make)  # Output: "Toyota"
print(car.get_model())  # Output: "Corolla"
print(car.__model)  # Error: AttributeError: 'Car' object has no attribute '__model'</code></pre>
            <p>In this example, the attribute <code>__model</code> is private, and cannot be accessed directly from outside the class. The <code>get_model()</code> method is used to access the private attribute.</p>
        </section>

        <section>
            <h2 class="bg-light p-3 rounded">Abstraction</h2>
            <p><strong>Abstraction</strong> allows you to hide complex implementation details and only expose the necessary parts of an object or function. It helps simplify code and improves readability by reducing complexity.</p>

            <h4>Example of Abstraction Using an Abstract Base Class:</h4>
            <pre><code>from abc import ABC, abstractmethod

class Animal(ABC):
    @abstractmethod
    def sound(self):
        pass

class Dog(Animal):
    def sound(self):
        return "Bark"

class Cat(Animal):
    def sound(self):
        return "Meow"

dog = Dog()
cat = Cat()
print(dog.sound())  # Output: "Bark"
print(cat.sound())  # Output: "Meow"</code></pre>
            <p>In this example, <code>Animal</code> is an abstract base class that defines an abstract method <code>sound()</code>, which is implemented by the derived classes <code>Dog</code> and <code>Cat</code>. This hides the specific implementation of the sound for each animal.</p>
        </section>

        <section>
            <h2 class="bg-light p-3 rounded">Inheritance</h2>
            <p><strong>Inheritance</strong> is a mechanism that allows one class (child class) to inherit attributes and methods from another class (parent class). This helps to reuse code and create a hierarchical relationship between classes.</p>

            <h4>Example of Inheritance:</h4>
            <pre><code>class Animal:
    def __init__(self, name):
        self.name = name

    def speak(self):
        return f"{self.name} makes a sound."

class Dog(Animal):
    def __init__(self, name, breed):
        super().__init__(name)  # Calling the parent class constructor
        self.breed = breed

    def speak(self):
        return f"{self.name} barks."

# Creating an object of the Dog class
dog = Dog("Buddy", "Golden Retriever")
print(dog.speak())  # Output: "Buddy barks."</code></pre>
            <p>In this example, the <code>Dog</code> class inherits from the <code>Animal</code> class. The <code>super()</code> function is used to call the constructor of the parent class and initialize the <code>name</code> attribute. The child class <code>Dog</code> also overrides the <code>speak()</code> method to provide a specific implementation.</p>
        </section>

        <section>
            <h2 class="bg-light p-3 rounded">Polymorphism</h2>
            <p><strong>Polymorphism</strong> allows methods to behave differently based on the object they are called on. It allows one function to operate on different classes and exhibit different behaviors depending on the specific object.</p>

            <h4>Example of Polymorphism:</h4>
            <pre><code>class Animal:
    def speak(self):
        return "Animal makes a sound."

class Dog(Animal):
    def speak(self):
        return "Dog barks."

class Cat(Animal):
    def speak(self):
        return "Cat meows."

def animal_sound(animal):
    print(animal.speak())

# Creating objects
dog = Dog()
cat = Cat()

animal_sound(dog)  # Output: "Dog barks."
animal_sound(cat)  # Output: "Cat meows."</code></pre>
            <p>In this example, both the <code>Dog</code> and <code>Cat</code> classes override the <code>speak()</code> method. The function <code>animal_sound()</code> demonstrates polymorphism by calling the same method on different objects, producing different results based on the object type.</p>
        </section>

        <section>
            <h2 class="bg-light p-3 rounded">Conclusion</h2>
            <p>Object-Oriented Programming (OOP) is a powerful paradigm that helps structure programs by organizing code into objects and classes. The core principles of OOP—encapsulation, abstraction, inheritance, and polymorphism—allow you to create modular, reusable, and maintainable code.</p>
            <p>As you explore OOP in Python, you will continue to deepen your understanding of these concepts and apply them in more complex programs. Mastering OOP will greatly improve your ability to write efficient and scalable software.</p>
        </section>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
