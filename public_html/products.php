<?php
// Array of products with new systems and placeholder images
$products = [
    [
        "title" => "Class Management System",
        "image" => "products/images/class_management_system.jpg",
        "link" => "products/class_management_system.php",
        "description" => "A PHP-based system to manage classes, students, and schedules efficiently."
    ],
    [
        "title" => "BMI Tracking System",
        "image" => "products/images/bmi_tracking_system.jpg",
        "link" => "products/bmi_tracking_system.php",
        "description" => "A Python application to track and calculate Body Mass Index (BMI)."
    ],
    [
        "title" => "Point of Sale (POS) System",
        "image" => "products/images/pos_system.jpg",
        "link" => "products/pos_system.php",
        "description" => "A PHP-based POS system for managing sales and inventory."
    ],
    [
        "title" => "Pizza Ordering System",
        "image" => "products/images/pizza_ordering_system.jpg",
        "link" => "products/pizza_ordering_system.php",
        "description" => "A CodeIgniter-based system for online pizza ordering and delivery."
    ],
    [
        "title" => "Gas Distribution System",
        "image" => "products/images/gas_distribution_system.jpg",
        "link" => "products/gas_distribution_system.php",
        "description" => "A PHP-based system to manage gas distribution and billing."
    ],
    [
        "title" => "Taxi Rental System",
        "image" => "products/images/taxi_rental_system.jpg",
        "link" => "products/taxi_rental_system.php",
        "description" => "A system for managing taxi bookings and rentals."
    ],
    [
        "title" => "Library Management System",
        "image" => "products/images/library_system.jpg",
        "link" => "products/library_system.php",
        "description" => "A system to manage library books, members, and transactions."
    ],
    [
        "title" => "School Bell System",
        "image" => "products/images/school_bell_system.jpg",
        "link" => "products/school_bell_system.php",
        "description" => "An automated system to manage school bell schedules."
    ],
    [
        "title" => "Stock Management System",
        "image" => "products/images/stock_management_system.jpg",
        "link" => "products/stock_management_system.php",
        "description" => "An automated system to manage school bell schedules."
    ]
];

include 'includes/head.php';
?>

<div class="container my-5">
    <h1 class="text-center mb-4 display-4 bg-warning rounded-5 p-3">IT Products/Systems - Free Download</h1>
    <p class="text-justify lead">
        <b>Explore our diverse range of IT products and systems</b> designed to cater to various needs, from education and health to retail and transportation. Each platform is crafted to enhance efficiency and improve user experience, ensuring you find the perfect tool to meet your digital aspirations.
    </p>
    <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php foreach ($products as $product): ?>
            <div class="col mb-4"> <!-- Added mb-4 for margin-bottom -->
                <div class="card h-100 shadow-sm p-3">
                    <img src="<?= $product['image']; ?>" class="card-img-top" alt="<?= $product['title']; ?>" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title"><?= $product['title']; ?></h5>
                        <p class="card-text"><?= $product['description']; ?></p>
                    </div>
                    <div class="card-footer bg-transparent">
                        <a href="<?= $product['link']; ?>" class="btn btn-primary w-100">View Project</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>