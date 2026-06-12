<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>EgoTECH – Networking Basics</title>

    <meta name="description" content="Learn Networking Basics with EgoTECH: network concepts, topologies, protocols (TCP/IP, HTTP, DNS), IP addressing, routing, switching, and essential network security." />
    <meta name="keywords" content="Networking Basics, Computer Network, Network Protocols, TCP/IP, OSI Model, Network Topologies, LAN, WAN, IP Addressing, Routing, Switching, DNS, DHCP, ARP, Network Security, Cybersecurity, EgoTECH" />
    <meta name="author" content="EgoTECH" />
    <meta property="og:title" content="Networking Basics - EgoTECH" />
    <meta property="og:description" content="A comprehensive guide to fundamental networking principles, protocols, devices, and security concepts." />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://egotechworld.com/courses/networking-basics.php" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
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

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand animated-heading" href="#"><b>EgoTECH</b></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="../index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="../jobs.php">Jobs</a></li>
                <li class="nav-item"><a class="nav-link" href="../courses.php">Courses</a></li>
                <li class="nav-item"><a class="nav-link" href="../services.php">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="../industry.php">Industry</a></li>
                <li class="nav-item"><a class="nav-link" href="../about.php">About</a></li>
            </ul>
        </div>
    </div>
</nav>
<div class="container my-4">
    <div class="bg-light p-4 rounded shadow-sm d-flex justify-content-between align-items-center">
        <h2 class="text-primary m-0">Networking Basics</h2>
        <a href="../online test/online_certificate_networking_basics.php" class="btn btn-primary btn-lg">Test Your Networking Knowledge</a>
    </div>
</div>

<div class="container-fluid">
    <div class="row">
        <nav class="col-md-3 sticky-sidebar bg-white border-end p-3">
            <h5 class="text-center my-3">Networking Topics</h5>
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link" href="#introduction">What is a Network?</a></li>
                <li class="nav-item"><a class="nav-link" href="#basic-concepts">Basic Concepts of Networking</a></li>
                <li class="nav-item"><a class="nav-link" href="#importance">Importance of Networking</a></li>
                <li class="nav-item"><a class="nav-link" href="#network-types">Network Types (LAN, WAN, MAN, PAN)</a></li>
                <li class="nav-item"><a class="nav-link" href="#network-topologies">Network Topologies</a></li>
                <li class="nav-item"><a class="nav-link" href="#architecture-models">Network Architecture Models (OSI & TCP/IP)</a></li>
                <li class="nav-item"><a class="nav-link" href="#common-protocols">Common Protocols</a></li>
                <li class="nav-item"><a class="nav-link" href="#ip-addressing">IP Addressing (IPv4, IPv6, Classes)</a></li>
                <li class="nav-item"><a class="nav-link" href="#subnetting">Subnetting</a></li>
                <li class="nav-item"><a class="nav-link" href="#routing-switching">Routing and Switching Basics</a></li>
                <li class="nav-item"><a class="nav-link" href="#nat">Network Address Translation (NAT)</a></li>
                <li class="nav-item"><a class="nav-link" href="#dns">Domain Name System (DNS)</a></li>
                <li class="nav-item"><a class="nav-link" href="#dhcp">Dynamic Host Configuration Protocol (DHCP)</a></li>
                <li class="nav-item"><a class="nav-link" href="#arp">Address Resolution Protocol (ARP)</a></li>
                <li class="nav-item"><a class="nav-link" href="#network-security">Network Security Basics</a></li>
            </ul>
        </nav>

        <main class="col-md-9 p-4">
            <section id="introduction" class="section-title">
                <div class="bg-light p-3 rounded mb-4">
                    <h2>What is a Network?</h2>
                </div>
                <div class="content-card">
                    <p>At its core, **networking in computing** refers to the practice of connecting various computers, devices, and systems to facilitate the sharing of data and resources. These resources can range from simple files and printers to complex internet access and shared databases. Networks enable seamless communication between devices, regardless of their physical location, forming the backbone of modern digital interaction.</p>
                    <p>Fundamentally, a network is established when at least two computer systems are linked, whether through a **wired connection** (like Ethernet cables) or a **wireless connection** (like Wi-Fi or Bluetooth). This interconnectedness allows for efficient data exchange, collaboration, and centralized management of resources, transforming isolated devices into a cohesive digital ecosystem.</p>
                    <p>From a small home network connecting a few devices to the vast global internet, the principles of networking underpin almost every digital activity we engage in today.</p>
                </div>
            </section>

            <section id="basic-concepts" class="section-title">
                <div class="bg-light p-3 rounded mb-4">
                    <h2>Basic Concepts of Networking</h2>
                </div>
                <div class="content-card">
                    <p>Understanding networking begins with grasping several fundamental concepts that define how devices interact and data flows.</p>
                    <ul>
                        <li>
                            <strong>Nodes and Devices:</strong> In a network context, any active electronic device attached to the network and capable of sending, receiving, or forwarding information is referred to as a **node**. Examples include computers, smartphones, servers, printers, and network switches. Each node has a unique identifier that allows it to be addressed and communicate within the network.
                        </li>
                        <li>
                            <strong>Protocols:</strong> These are the bedrock of network communication. **Protocols** are standardized sets of rules and conventions that govern how data is formatted, transmitted, received, and interpreted across a network. Without protocols, devices would not be able to understand each other. Key examples include:
                            <ul>
                                <li><strong>TCP/IP (Transmission Control Protocol/Internet Protocol):</strong> The foundational suite of protocols for the internet, enabling reliable and routed communication.</li>
                                <li><strong>HTTP (Hypertext Transfer Protocol):</strong> The primary protocol for transferring hypermedia documents like HTML files, forming the basis of the World Wide Web.</li>
                                <li><strong>IoT Protocols (Internet of Things):</strong> Specialized protocols for low-power, often wireless communication among IoT devices, such as:
                                    <ul>
                                        <li>**Bluetooth:** For short-range wireless data exchange between fixed and mobile devices.</li>
                                        <li>**Wi-Fi:** Enables local area network (LAN) connectivity for devices wirelessly.</li>
                                        <li>**Zigbee:** A low-power, low-data-rate wireless mesh networking standard for smart home ecosystems.</li>
                                        <li>**Z-Wave:** Another wireless protocol primarily used for home automation systems.</li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <strong>IP Address:</strong> An **IP (Internet Protocol) address** is a unique numerical label assigned to each device connected to a computer network that uses the Internet Protocol for communication. It serves two main functions: host or network interface identification and location addressing. For example, an **IPv4 address** uses 32-bit dotted-decimal notation (e.g., `172.16.254.1`), while **IPv6** uses 128 bits for a vastly larger address space.
                        </li>
                        <li>
                            <strong>LAN, WAN, and Internet:</strong> Networks are categorized by their geographical scope:
                            <ul>
                                <li><strong>LAN (Local Area Network):</strong> A network that connects devices within a relatively small, confined area, such as a home, office building, or school campus. LANs typically offer high data transfer rates.</li>
                                <li><strong>WAN (Wide Area Network):</strong> A network that spans a large geographical area, connecting multiple LANs across cities, countries, or even continents. The internet is the largest example of a WAN.</li>
                                <li><strong>Internet:</strong> A global network of interconnected computer networks that uses the standard Internet Protocol Suite (TCP/IP) to link billions of devices worldwide. It is a vast public network used for communication, information sharing, and online services.</li>
                            </ul>
                        </li>
                        <li>
                            <strong>Router and Switches:</strong> These are crucial network devices that manage data flow:
                            <ul>
                                <li><strong>Router:</strong> A network device that connects different computer networks (e.g., your home LAN to the internet). Its primary function is to direct data packets between these networks based on IP addresses, determining the most efficient path for data transmission.</li>
                                <li><strong>Switch:</strong> A network device that connects multiple devices (like computers, printers, servers) within a single local area network (LAN). It directs data packets to specific destination devices based on their MAC addresses, significantly improving network efficiency by avoiding unnecessary data broadcasts.</li>
                            </ul>
                        </li>
                        <li>
                            <strong>Bandwidth:</strong> **Bandwidth** refers to the maximum amount of data that can be transmitted over a network connection in a given amount of time. It's typically measured in megabits per second (Mbps) or gigabits per second (Gbps). Higher bandwidth means faster data transfer and better performance, especially for activities like streaming video or large file downloads.
                        </li>
                    </ul>
                </div>
            </section>

            <section id="importance" class="section-title">
                <div class="bg-light p-3 rounded mb-4">
                    <h2>Importance of Networking</h2>
                </div>
                <div class="content-card">
                    <p>Networking is no longer just a convenience; it's a fundamental requirement for almost all modern personal, business, and societal functions. Its importance stems from several key benefits:</p>
                    <ul>
                        <li>
                            <strong>Data Sharing and Communication:</strong> Networks enable instantaneous and efficient sharing of information, documents, and multimedia files among users and devices. This facilitates seamless collaboration, supports remote work models, and powers global communication platforms.
                        </li>
                        <li>
                            <strong>Resource Sharing:</strong> One of the most significant advantages of networking is the ability to share hardware resources (like printers, scanners, and storage devices) and software resources (like applications and databases) among multiple users. This reduces costs by minimizing the need for individual devices for each user and centralizes management.
                        </li>
                        <li>
                            <strong>Internet Access:</strong> Networks are the gateway to the internet, providing access to a vast repository of information, online services, cloud computing, and global communication channels. Without networking, the internet as we know it would not exist.
                        </li>
                        <li>
                            <strong>Scalability and Growth:</strong> Well-designed networks are scalable, meaning they can easily accommodate new users, devices, and services without requiring a complete overhaul of the existing infrastructure. This supports organizational growth and technological evolution.
                        </li>
                        <li>
                            <strong>Centralized Management and Security:</strong> Networks allow for centralized management of users, devices, and security policies. This makes it easier to implement security measures, monitor network activity, deploy software updates, and troubleshoot issues across an organization.
                        </li>
                        <li>
                            <strong>Enabling Modern Technologies (Cloud Computing & IoT):</strong> Cloud computing relies entirely on robust networks to provide on-demand access to computing resources over the internet. Similarly, the Internet of Things (IoT) depends on networked connections to allow smart devices to collect, exchange, and act upon data, driving innovation in smart homes, smart cities, and industrial automation.
                        </li>
                    </ul>
                    <p>In essence, networking transforms individual computing devices into a powerful, interconnected system that drives efficiency, fosters innovation, and enables communication on a global scale.</p>
                </div>
            </section>

            <section id="network-types" class="section-title">
                <div class="bg-light p-3 rounded mb-4">
                    <h2>Network Types</h2>
                </div>
                <div class="content-card">
                    <p>Networks are commonly classified based on their geographical reach and the purpose they serve:</p>
                    <ul>
                        <li>
                            <strong>LAN (Local Area Network):</strong>
                            <p>A high-speed network that covers a small geographical area, such as a home, office building, or school. LANs typically connect devices like personal computers, servers, printers, and other network-attached devices. They are characterized by high data transfer rates and minimal latency.</p>
                            <div class="visual-diagram">
                                <pre>
    +------------+        +------------+        +------------+
    |  _______   |--------|  _______   |--------|  _______   |
    | |       |  |        | |       |  |        | |       |  |
    | |   PC  |  |        | | Switch|  |        | | Printer| |
    | |_______|  |        | |_______|  |        | |_______|  |
    +------------+        +------------+        +------------+
          |                     |
    +------------+        +------------+
    |  _______   |        |  _______   |
    | |       |  |        | |       |  |
    | | Laptop|  |        | | Server|  |
    | |_______|  |        | |_______|  |
    +------------+        +------------+
                                </pre>
                                <p class="text-center"><em>Fig 1: A typical Local Area Network (LAN) setup.</em></p>
                            </div>
                        </li>
                        <li>
                            <strong>WAN (Wide Area Network):</strong>
                            <p>A network that extends over a large geographical area, often spanning cities, countries, or even continents. WANs connect multiple LANs and typically use slower, long-distance communication links like fiber-optic cables, satellite links, or public switched telephone networks. The internet is the most prominent example of a WAN.</p>
                            <div class="visual-diagram">
                                <pre>
    +------------+            +------------+            +------------+
    |  _______   |            |  _______   |            |  _______   |
    | |       |  |            | |       |  |            | |       |  |
    | | City A |  |============| Internet |============| | City B |  |
    | |_______|  |            | |_______|  |            | |_______|  |
    +------------+            +------------+            +------------+
                                </pre>
                                <p class="text-center"><em>Fig 2: Two geographically separate networks connected via a Wide Area Network (WAN), often the Internet.</em></p>
                            </div>
                        </li>
                        <li>
                            <strong>MAN (Metropolitan Area Network):</strong>
                            <p>A network that spans a large city or a large campus. MANs are larger than LANs but smaller than WANs. They often connect multiple LANs within a metropolitan area, providing high-speed connectivity for a community or several organizations within a city. City-wide Wi-Fi networks or connected university campuses are examples.</p>
                            <div class="visual-diagram">
                                <pre>
    +------------+            +------------+            +------------+
    |  _______   |            |  _______   |            |  _______   |
    | |       |  |            | |       |  |            | |       |  |
    | | Area 1 |  |------------|   MAN    |------------| | Area 2 |  |
    | |_______|  |            | |_______|  |            | |_______|  |
    +------------+            +------------+            +------------+
                                </pre>
                                <p class="text-center"><em>Fig 3: A Metropolitan Area Network (MAN) connecting different areas within a city.</em></p>
                            </div>
                        </li>
                        <li>
                            <strong>PAN (Personal Area Network):</strong>
                            <p>A network used for communication among various computer devices (like telephones, personal digital assistants, smartphones, and smart devices) located close to a single user. PANs can be wired (e.g., USB) or wireless (e.g., Bluetooth, IrDA). The reach of a PAN is typically a few meters.</p>
                            <div class="visual-diagram">
                                <pre>
    +------------+            +------------+            +------------+
    |  _______   |            |  _______   |            |  _______   |
    | |       |  |            | |       |  |            | |       |  |
    | | Phone |  |~~~~~~~~~~~~| | Laptop |~~~~~~~~~~~~| | Headset|  |
    | |_______|  |            | |_______|  |            | |_______|  |
    +------------+            +------------+            +------------+
                                </pre>
                                <p class="text-center"><em>Fig 4: A Personal Area Network (PAN) connecting personal devices.</em></p>
                            </div>
                        </li>
                    </ul>
                </div>
            </section>

            <section id="network-topologies" class="section-title">
                <div class="bg-light p-3 rounded mb-4">
                    <h2>Network Topologies</h2>
                </div>
                <div class="content-card">
                    <p>Network topology refers to the physical or logical arrangement of connected devices in a network. It dictates how data flows and how resilient the network is to failures.</p>
                    <ul>
                        <li>
                            <strong>Bus Topology:</strong>
                            <p>In a bus topology, all devices are connected to a single central cable (the "bus" or backbone). Data travels in one direction from the source to the destination. While simple and inexpensive to set up, a break in the main cable brings down the entire network, and it's less suitable for large networks due to signal degradation.</p>
                            <div class="visual-diagram">
                                <pre>
    +---------+        +---------+        +---------+
    |  Node 1 |--------|  Node 2 |--------|  Node 3 |---- ... ----| Node N |
    +---------+        +---------+        +---------+
                                </pre>
                                <p class="text-center"><em>Fig 5: Bus Topology with a shared central cable.</em></p>
                            </div>
                        </li>
                        <li>
                            <strong>Star Topology:</strong>
                            <p>In a star topology, all network devices are connected to a central device, typically a **hub** or a **switch**. Each device has its dedicated connection to the central hub. This is the most common topology in modern LANs due to its ease of management and fault tolerance; if one connection fails, only that specific device is affected, not the entire network. However, the central device is a single point of failure.</p>
                            <div class="visual-diagram">
                                <pre>
              +---------+
              |   Hub   |
              +----+----+
                   |
        +----------+----------+
        |          |          |
    +---------+ +---------+ +---------+
    |  Node 1 | |  Node 2 | |  Node 3 |
    +---------+ +---------+ +---------+
                                </pre>
                                <p class="text-center"><em>Fig 6: Star Topology with a central hub connecting all nodes.</em></p>
                            </div>
                        </li>
                        <li>
                            <strong>Ring Topology:</strong>
                            <p>In a ring topology, each device is connected to exactly two other devices, forming a circular data path. Data travels in one direction around the ring, with each device acting as a repeater for the signal. This topology can be efficient for specific network traffic patterns but is highly vulnerable to a single point of failure (a break in the ring or a failed node can disrupt the entire network).</p>
                            <div class="visual-diagram">
                                <pre>
    +---------+        +---------+        +---------+
    |  Node 1 |--------|  Node 2 |--------|  Node 3 |
    +---------+        +---------+        +---------+
      \                                         /
       \                                       /
        \                                     /
         +---------+        +---------+
         |  Node 5 |--------|  Node 4 |
         +---------+        +---------+
                                </pre>
                                <p class="text-center"><em>Fig 7: Ring Topology with a closed-loop connection.</em></p>
                            </div>
                        </li>
                        <li>
                            <strong>Mesh Topology:</strong>
                            <p>In a mesh topology, every device is connected to every other device in the network. This creates multiple redundant paths for data, making it highly reliable and fault-tolerant, as traffic can be rerouted if a path fails. However, it is also the most complex and expensive topology to implement, especially for large networks, due to the number of connections required.</p>
                            <div class="visual-diagram">
                                <pre>
    +---------+        +---------+        +---------+
    |  Node 1 |--------|  Node 2 |--------|  Node 3 |
    +----+----+        +----+----+        +----+----+
         |   \            /   |            /   |
         |    \          /    |           /    |
         |     \        /     |          /     |
         +------+------+------+---------+------+
                                </pre>
                                <p class="text-center"><em>Fig 8: Mesh Topology showing redundant connections between nodes.</em></p>
                            </div>
                        </li>
                        <li>
                            <strong>Tree Topology:</strong>
                            <p>Also known as a hierarchical topology, a tree topology combines characteristics of bus and star topologies. It features a central root node (often a hub or switch) that connects to multiple star-configured networks or branches. This structure allows for easy expansion and management, but the root node remains a single point of failure.</p>
                            <div class="visual-diagram">
                                <pre>
              +---------+
              |   Root  |
              +----+----+
                   |
        +----------+----------+
        |          |          |
    +---------+ +---------+ +---------+
    |  Node 1 | |  Node 2 | |  Node 3 |
    +---------+ +---------+ +---------+
        |          |          |
    +---------+ +---------+ +---------+
    |  Node 4 | |  Node 5 | |  Node 6 |
    +---------+ +---------+ +---------+
                                </pre>
                                <p class="text-center"><em>Fig 9: Tree Topology, a hierarchical structure.</em></p>
                            </div>
                        </li>
                        <li>
                            <strong>Hybrid Topology:</strong>
                            <p>A hybrid topology combines two or more different topologies (e.g., star-bus, star-ring) to leverage the advantages of each while mitigating their weaknesses. This approach offers significant flexibility and scalability, allowing organizations to design networks that precisely meet their specific needs, though it also increases complexity in design and management.</p>
                            <div class="visual-diagram">
                                <pre>
    +---------+        +---------+        +---------+
    |  Node 1 |--------|  Node 2 |--------|  Node 3 |  (Bus backbone)
    +----+----+        +----+----+        +----+----+
         |                  |                  |
         |                  |                  |
         |                  |                  |
       +---------+      +---------+      +---------+
       |  Hub A  |      |  Hub B  |      |  Hub C  |  (Star networks)
       +----+----+      +----+----+      +----+----+
            |                |                |
    +---+---+---+    +---+---+---+    +---+---+---+
    | N4| N5| N6|    | N7| N8| N9|    |N10|N11|N12|
    +---+---+---+    +---+---+---+    +---+---+---+
                                </pre>
                                <p class="text-center"><em>Fig 10: Hybrid Topology (example: Star-Bus).</em></p>
                            </div>
                        </li>
                    </ul>
                </div>
            </section>

            <section id="architecture-models" class="section-title">
                <div class="bg-light p-3 rounded mb-4">
                    <h2>Network Architecture Models (OSI & TCP/IP)</h2>
                </div>
                <div class="content-card">
                    <p>To facilitate communication between diverse systems and standardize networking processes, conceptual models were developed. The two most prominent are the OSI Model and the TCP/IP Model.</p>
                    <h3 id="osi-model">OSI Model (Open Systems Interconnection)</h3>
                    <p>The **OSI Model** is a conceptual framework that standardizes the functions of a telecommunication or computing system into seven distinct layers. Each layer performs specific network functions and interacts with the layers immediately above and below it. While the OSI model is more theoretical, it's highly valuable for understanding network processes and troubleshooting.</p>
                    <ol>
                        <li><strong>Physical Layer (Layer 1):</strong> Deals with the physical transmission of raw bit streams over the network medium (e.g., cables, connectors, voltages, data rates).</li>
                        <li><strong>Data Link Layer (Layer 2):</strong> Provides reliable point-to-point data transfer between two directly connected nodes. It manages physical addressing (MAC addresses) and error detection.</li>
                        <li><strong>Network Layer (Layer 3):</strong> Responsible for logical addressing (IP addresses) and routing data packets across different networks. Routers operate at this layer.</li>
                        <li><strong>Transport Layer (Layer 4):</strong> Manages end-to-end communication, providing reliable (TCP) or unreliable (UDP) data transfer, flow control, and segmentation/reassembly of data.</li>
                        <li><strong>Session Layer (Layer 5):</strong> Establishes, manages, and terminates communication sessions between applications.</li>
                        <li><strong>Presentation Layer (Layer 6):</strong> Translates data between the application layer and the network format, handling data encryption, decryption, compression, and formatting (e.g., ASCII, JPEG).</li>
                        <li><strong>Application Layer (Layer 7):</strong> Provides network services directly to end-user applications (e.g., web browsers, email clients). Protocols like HTTP, FTP, SMTP, and DNS operate here.</li>
                    </ol>
                    <h3 id="tcp-ip-model">TCP/IP Model</h3>
                    <p>The **TCP/IP Model** is a four-layer conceptual model used in the actual implementation of the Internet and most modern networks. It's more practical and less theoretical than the OSI model, directly reflecting the suite of protocols it represents.</p>
                    <ol>
                        <li><strong>Network Access Layer (or Link Layer / Network Interface Layer):</strong> Combines the Physical and Data Link layers of the OSI model. It deals with hardware addressing (MAC addresses) and the physical transmission of data frames over a specific network technology (e.g., Ethernet, Wi-Fi).</li>
                        <li><strong>Internet Layer:</strong> Corresponds to the Network layer of the OSI model. It handles logical addressing (IP addresses) and routing of packets across different networks. The primary protocol here is IP.</li>
                        <li><strong>Transport Layer:</strong> Similar to the OSI Transport layer, it provides end-to-end communication services. The main protocols are TCP (reliable, connection-oriented) and UDP (unreliable, connectionless).</li>
                        <li><strong>Application Layer:</strong> Combines the Session, Presentation, and Application layers of the OSI model. It includes protocols that provide services directly to applications, such as HTTP, FTP, DNS, SMTP, etc.</li>
                    </ol>
                </div>
            </section>

            <section id="common-protocols" class="section-title">
                <div class="bg-light p-3 rounded mb-4">
                    <h2>Common Protocols</h2>
                </div>
                <div class="content-card">
                    <p>Beyond TCP/IP itself, numerous other protocols are essential for network functionality:</p>
                    <ul>
                        <li>
                            <strong>IP (Internet Protocol):</strong> Operates at the Network Layer (OSI Layer 3). Responsible for addressing and routing data packets between source and destination hosts across networks. It doesn't guarantee delivery, but provides the fundamental mechanism for internetworking.
                        </li>
                        <li>
                            <strong>TCP (Transmission Control Protocol):</strong> Operates at the Transport Layer (OSI Layer 4). Provides reliable, connection-oriented data transmission. It ensures data delivery, flow control, and error checking, breaking data into segments and reassembling them at the destination.
                        </li>
                        <li>
                            <strong>UDP (User Datagram Protocol):</strong> Also at the Transport Layer (OSI Layer 4). Offers an unreliable, connectionless data transfer service. It's faster than TCP because it has less overhead (no error checking, no flow control), making it suitable for applications where speed is critical, such as video streaming or online gaming.
                        </li>
                        <li>
                            <strong>HTTP/HTTPS (Hypertext Transfer Protocol / Secure HTTP):</strong> Application Layer (OSI Layer 7) protocols used for transferring hypertext on the World Wide Web. HTTPS adds a layer of encryption (SSL/TLS) for secure communication.
                        </li>
                        <li>
                            <strong>FTP (File Transfer Protocol):</strong> Application Layer protocol (OSI Layer 7) used for transferring files between a client and a server on a computer network.
                        </li>
                        <li>
                            <strong>DNS (Domain Name System):</strong> Application Layer protocol (OSI Layer 7) that translates human-readable domain names (e.g., example.com) into machine-readable IP addresses (e.g., 192.0.2.1).
                        </li>
                        <li>
                            <strong>SMTP (Simple Mail Transfer Protocol):</strong> Application Layer protocol (OSI Layer 7) used for sending and receiving email.
                        </li>
                        <li>
                            <strong>SSH (Secure Shell):</strong> Application Layer protocol (OSI Layer 7) used for secure remote command-line access and other secure network services over an unsecured network.
                        </li>
                    </ul>
                </div>
            </section>

            <section id="ip-addressing" class="section-title">
                <div class="bg-light p-3 rounded mb-4">
                    <h2>IP Addressing</h2>
                </div>
                <div class="content-card">
                    <p>An **IP address** is a unique numerical label assigned to each device participating in a computer network that uses the Internet Protocol for communication. It serves two principal functions: host or network interface identification and location addressing.</p>
                    <ul>
                        <li>
                            <strong>IPv4 (Internet Protocol version 4):</strong>
                            <p>The most widely used IP addressing scheme, although it's being phased out due to address exhaustion. IPv4 addresses are **32-bit numerical addresses** expressed in dotted-decimal notation (e.g., `192.168.1.1`). This format allows for approximately 4.3 billion unique addresses.</p>
                        </li>
                        <li>
                            <strong>IPv6 (Internet Protocol version 6):</strong>
                            <p>The successor to IPv4, designed to address the problem of IPv4 address exhaustion. IPv6 addresses are **128-bit hexadecimal addresses**, typically written as eight groups of four hexadecimal digits separated by colons (e.g., `2001:0db8:85a3:0000:0000:8a2e:0370:7334`, which can be abbreviated to `2001:0db8:85a3::8a2e:0370:7334`). IPv6 provides an astronomically larger address space, capable of supporting the vast number of devices in modern networks.</p>
                        </li>
                        <li>
                            <strong>IP Address Classes (Legacy for IPv4):</strong>
                            <p>In older IPv4 addressing, addresses were categorized into classes based on their first octet, primarily defining the network and host portions of an address. While mostly superseded by CIDR (Classless Inter-Domain Routing), understanding them provides historical context:</p>
                            <ul>
                                <li><strong>Class A:</strong> Used for very large networks (first octet 1-126). Default subnet mask 255.0.0.0.</li>
                                <li><strong>Class B:</strong> Used for medium to large networks (first octet 128-191). Default subnet mask 255.255.0.0.</li>
                                <li><strong>Class C:</strong> Used for small to medium networks (first octet 192-223). Default subnet mask 255.255.255.0.</li>
                                <li><strong>Class D:</strong> Reserved for multicast addressing (first octet 224-239).</li>
                                <li><strong>Class E:</strong> Reserved for experimental use (first octet 240-255).</li>
                            </ul>
                        </li>
                        <li>
                            <strong>Static vs. Dynamic IP Addresses:</strong>
                            <ul>
                                <li><strong>Static IP:</strong> An IP address that is manually configured and assigned to a device, remaining constant over time. Often used for servers, printers, or other devices that need a consistent network location.</li>
                                <li><strong>Dynamic IP:</strong> An IP address that is automatically assigned to a device by a DHCP server (Dynamic Host Configuration Protocol) when it connects to the network. These addresses can change periodically or upon reconnection, simplifying network administration for end-user devices like laptops and smartphones.</li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </section>

            <section id="subnetting" class="section-title">
                <div class="bg-light p-3 rounded mb-4">
                    <h2>Subnetting</h2>
                </div>
                <div class="content-card">
                    <p>**Subnetting** is the practice of dividing a single large IP address space (a network) into smaller, more manageable sub-networks (subnets). This process is crucial for efficient network traffic management, improved security, and conservation of IP addresses.</p>
                    <p>By using a **subnet mask**, a network administrator can specify which portion of an IP address refers to the network and which portion refers to the host within that network. This allows for hierarchical organization of IP addresses and routing. For instance, instead of having one huge network, you can create multiple smaller subnets for different departments (e.g., sales, marketing, IT) or different types of devices, each with its own logical segment.</p>
                    <p>The benefits of subnetting include:</p>
                    <ul>
                        <li><strong>Reduced Network Traffic:</strong> Broadcast traffic is confined to its respective subnet, reducing overall network congestion.</li>
                        <li><strong>Improved Security:</strong> Subnets can be isolated, preventing unauthorized access or limiting the spread of security breaches.</li>
                        <li><strong>Efficient IP Address Utilization:</strong> Helps in allocating IP addresses more judiciously, especially for IPv4.</li>
                        <li><strong>Simplified Network Management:</strong> Easier to organize and troubleshoot smaller, independent network segments.</li>
                    </ul>
                    <p>Subnetting is a fundamental concept for network design and administration, enabling the creation of complex yet efficient network infrastructures.</p>
                </div>
            </section>

            <section id="routing-switching" class="section-title">
                <div class="bg-light p-3 rounded mb-4">
                    <h2>Routing and Switching Basics</h2>
                </div>
                <div class="content-card">
                    <p>Routing and switching are two essential functions in networking, responsible for directing data traffic within and between networks. While both involve devices that manage data flow, they operate at different layers of the OSI model and serve distinct roles.</p>

                    <h3 id="switching-basics">Switching Basics</h3>
                    <p><strong>Switching</strong> is the process of forwarding data packets (specifically, Ethernet frames) within a **single local area network (LAN)**. A network **switch** is the primary device that performs this function. It directs data to its destination based on the **MAC (Media Access Control) address** of the device. Switches operate at the **Data Link Layer (Layer 2)** of the OSI model. When a switch receives a frame, it reads the destination MAC address and, if it has that address in its MAC address table, forwards the frame only to the port connected to the destination device, rather than broadcasting it to all ports. This makes communication within a LAN very efficient.</p>
                    <div class="visual-diagram">
                        <pre>
    +---------+        +---------+        +---------+
    |  PC 1   |--------|  Switch |--------|  PC 2   |
    +---------+        +---------+        +---------+
                             |
                       +---------+
                       | Printer |
                       +---------+
                        </pre>
                        <p class="text-center"><em>Fig 11: Data transfer within a LAN managed by a Switch.</em></p>
                    </div>

                    <h3 id="routing-basics">Routing Basics</h3>
                    <p><strong>Routing</strong> is the process of directing data packets **between different networks**. A **router** is the network device responsible for this. Routers analyze the destination **IP address** of each data packet and use routing tables to determine the best path (the next hop) to send the data toward its final destination. Routers operate at the **Network Layer (Layer 3)** of the OSI model. They connect various networks (e.g., your home network to your ISP's network, or different subnets within a large organization) and enable communication across the internet.</p>
                    <div class="visual-diagram">
                        <pre>
    +-----------+        +----------+        +-----------+
    |  Network A |--------|  Router  |--------|  Network B |
    | (192.168.1.0)|      |          |      | (10.0.0.0) |
    +-----------+        +----------+        +-----------+
                        </pre>
                        <p class="text-center"><em>Fig 12: A Router directing traffic between two different networks.</em></p>
                    </div>
                    <p>In summary, switches manage traffic within a single network segment based on MAC addresses (Layer 2), while routers manage traffic between different networks based on IP addresses (Layer 3).</p>
                </div>
            </section>

            <section id="nat" class="section-title">
                <div class="bg-light p-3 rounded mb-4">
                    <h2>Network Address Translation (NAT)</h2>
                </div>
                <div class="content-card">
                    <p>**Network Address Translation (NAT)** is a method of remapping an IP address space into another by modifying network address information in the IP header of packets while they are in transit across a traffic routing device. The primary use of NAT is to allow multiple devices on a private network to share a single public IP address to access the internet, effectively conserving the dwindling supply of IPv4 addresses and adding a layer of security.</p>

                    <h3>How NAT Works</h3>
                    <p>When a device on a private network (which uses a private IP address, like `192.168.x.x`) initiates a connection to a public network like the internet, the router performing NAT translates the device's private IP address and port number into the router's public IP address and a different port number. When the response comes back from the internet, the NAT-enabled router uses its translation table to map the public IP and port back to the original private IP and port, directing the response to the correct device within the private network.</p>
                    <p>There are typically three types of NAT:</p>
                    <ul>
                        <li><strong>Static NAT:</strong> A one-to-one mapping between a private IP address and a public IP address.</li>
                        <li><strong>Dynamic NAT:</strong> Maps private IP addresses to a pool of public IP addresses as they become available.</li>
                        <li><strong>Port Address Translation (PAT) / NAT Overload:</strong> The most common type, where multiple private IP addresses are mapped to a single public IP address using different port numbers.</li>
                    </ul>
                    <div class="visual-diagram">
                        <pre>
                                    Internet (Public IP: 203.0.113.1)
                                         |
                                         | Request (Source: 203.0.113.1:PortX)
                                         V
    +---------+          +---------+          +---------+
    |  PC 1   |--------->|  Router |--------->| Internet|
    +---------+          + (NAT)   +          +---------+
     Private IP:          +---------+
     192.168.1.2
     (Source: 192.168.1.2:PortA)
                                         ^
                                         | Response (Dest: 203.0.113.1:PortX)
                                         |
                                    (Router translates back to 192.168.1.2:PortA)
                        </pre>
                        <p class="text-center"><em>Fig 13: NAT Process: Private IP translated to Public IP by Router.</em></p>
                    </div>
                    <p>NAT provides enhanced security by hiding the internal IP addresses of devices on a private network from the public internet, making it harder for external attackers to target specific internal machines.</p>
                </div>
            </section>

            <section id="dns" class="section-title">
                <div class="bg-light p-3 rounded mb-4">
                    <h2>Domain Name System (DNS)</h2>
                </div>
                <div class="content-card">
                    <p>The **Domain Name System (DNS)** is a hierarchical and decentralized naming system for computers, services, or any resource connected to the Internet or a private network. It is arguably one of the most critical components of the internet, functioning as the "phonebook of the Internet." Its primary role is to translate human-readable **domain names** (like `www.example.com`) into machine-readable **IP addresses** (like `199.232.228.6`) that computers use to identify each other on the network.</p>

                    <h3>How DNS Works (DNS Resolution Process)</h3>
                    <p>When you type a domain name into your web browser, a complex but rapid process called DNS resolution occurs to find the corresponding IP address:</p>
                    <ol>
                        <li><strong>User Device Query:</strong> Your device (client) sends a DNS query to a local DNS resolver (often provided by your ISP or local router) for the IP address of the domain name you entered (e.g., `www.example.com`).</li>
                        <li><strong>Recursive DNS Resolver:</strong> The local DNS resolver receives the query and, if it doesn't have the answer cached, begins a recursive search across the DNS hierarchy.</li>
                        <li><strong>Root Name Server:</strong> The resolver queries a **Root Name Server**, which directs it to the Top-Level Domain (TLD) Name Server for `.com`.</li>
                        <li><strong>TLD Name Server:</strong> The TLD Name Server (e.g., for `.com`) directs the resolver to the authoritative name server for `example.com`.</li>
                        <li><strong>Authoritative Name Server:</strong> The **Authoritative Name Server** (which holds the actual DNS records for `example.com`) provides the IP address for `www.example.com` back to the resolver.</li>
                        <li><strong>Resolver to Client:</strong> The recursive resolver sends the IP address back to your device.</li>
                        <li><strong>Connection Established:</strong> Your browser then uses this IP address to connect to the web server hosting `www.example.com`.</li>
                    </ol>
                    <div class="visual-diagram">
                        <pre>
    +----------+        +----------+        +-------------+        +------------+
    |  User    | Request |  Local   | Query  |   Root DNS  | Point  |   TLD DNS  | Point  | Authoritative| Sends IP |  Web     |
    |  Browser |-------->| Resolver |------->|    Server   |------->|   Server   |------->|   DNS Server |--------->|  Server  |
    +----------+        +----------+        +-------------+        +------------+        +--------------+          +----------+
      (example.com)                                                                              (192.0.2.1)
                        </pre>
                        <p class="text-center"><em>Fig 14: Simplified DNS Resolution Process.</em></p>
                    </div>
                    <p>DNS is critical for the usability of the internet, making it possible for humans to use memorable domain names instead of complex numerical IP addresses.</p>
                </div>
            </section>

            <section id="dhcp" class="section-title">
                <div class="bg-light p-3 rounded mb-4">
                    <h2>Dynamic Host Configuration Protocol (DHCP)</h2>
                </div>
                <div class="content-card">
                    <p>The **Dynamic Host Configuration Protocol (DHCP)** is a network management protocol used to automatically assign IP addresses and other critical network configuration parameters (like subnet mask, default gateway, and DNS server addresses) to devices connected to a network. DHCP simplifies network administration significantly by eliminating the need for manual IP address configuration for each device, preventing IP address conflicts, and ensuring efficient use of the IP address space.</p>

                    <h3>How DHCP Works (DORA Process)</h3>
                    <p>The process by which a client device obtains an IP address from a DHCP server is commonly referred to by the acronym **DORA**:</p>
                    <ol>
                        <li>
                            <strong>DHCP Discover:</strong>
                            <p>When a client device (e.g., your laptop, smartphone) connects to a network and needs an IP address, it broadcasts a **DHCP Discover** message. This message is sent to find any available DHCP servers on the local network segment. The client uses a broadcast address (`255.255.255.255`) because it doesn't yet have an IP address to communicate directly.</p>
                        </li>
                        <li>
                            <strong>DHCP Offer:</strong>
                            <p>Any DHCP server that receives the Discover message and has an available IP address from its configured pool responds with a **DHCP Offer** message. This offer includes an available IP address, subnet mask, default gateway, DNS server information, and the lease duration for the IP address.</p>
                        </li>
                        <li>
                            <strong>DHCP Request:</strong>
                            <p>The client receives one or more DHCP Offer messages. It selects one of the offers (typically the first one it receives or based on server preference) and broadcasts a **DHCP Request** message to the network. This message informs all DHCP servers which offer the client has accepted, effectively declining other offers.</p>
                        </li>
                        <li>
                            <strong>DHCP Acknowledgment (ACK):</strong>
                            <p>The DHCP server whose offer was accepted responds with a **DHCP ACK** (Acknowledgment) message. This message confirms the IP address lease to the client and provides the final network configuration parameters. Upon receiving the ACK, the client configures its network interface with the assigned IP address and other details, and it can now fully participate in the network.</p>
                        </li>
                    </ol>
                    <p>This automated process makes connecting new devices to a network seamless and greatly reduces the administrative overhead, especially in large and dynamic environments.</p>
                </div>
            </section>

            <section id="arp" class="section-title">
                <div class="bg-light p-3 rounded mb-4">
                    <h2>Address Resolution Protocol (ARP)</h2>
                </div>
                <div class="content-card">
                    <p>The **Address Resolution Protocol (ARP)** is a crucial protocol operating at the Data Link Layer (OSI Layer 2) and Network Layer (OSI Layer 3) that translates **IP addresses to MAC addresses** within a local network segment. While IP addresses handle logical addressing for routing across networks, MAC addresses (Media Access Control addresses) are physical addresses embedded in network interface cards (NICs) and are essential for direct communication between devices on the same local network segment.</p>
                    <p>Think of it this way: when one device on a LAN wants to send a packet to another device on the same LAN, it knows the destination's IP address. But for the Ethernet frame to reach the specific hardware, it needs the destination's MAC address. ARP provides this translation service.</p>

                    <h3>How ARP Works</h3>
                    <p>The ARP process typically involves two main messages:</p>
                    <ol>
                        <li>
                            <strong>ARP Request:</strong>
                            <p>When a sending device (Client A) needs to communicate with another device (Client B) on the same local network but only knows Client B's IP address, Client A first checks its **ARP cache** (a table storing recent IP-to-MAC mappings). If the mapping for Client B's IP address is not found in the cache, Client A broadcasts an **ARP Request** packet to the entire local network segment. This request essentially asks: "Who has IP address X? Tell me your MAC address."</p>
                        </li>
                        <li>
                            <strong>ARP Reply:</strong>
                            <p>All devices on the local network receive the ARP Request. Only the device that owns the requested IP address (Client B) responds. Client B sends an **ARP Reply** packet directly back to Client A (unicast). This reply contains Client B's MAC address, confirming its identity.</p>
                        </li>
                        <li>
                            <strong>Mapping and Communication:</strong>
                            <p>Upon receiving the ARP Reply, Client A stores the IP-to-MAC mapping for Client B in its ARP cache. This allows Client A to efficiently send subsequent data frames directly to Client B's MAC address without needing to broadcast another ARP Request for a certain period. Communication can then proceed.</p>
                        </li>
                    </ol>
                    <p>ARP is vital for the proper functioning of IP-based networks, enabling seamless communication at the local level by bridging the gap between logical (IP) and physical (MAC) addresses.</p>
                </div>
            </section>

            <section id="network-security" class="section-title">
                <div class="bg-light p-3 rounded mb-4">
                    <h2>Network Security Basics</h2>
                </div>
                <div class="content-card">
                    <p>**Network security** encompasses the practices, policies, and technologies designed to protect the integrity, confidentiality, and accessibility of computer networks and data using both software and hardware technologies. It is a critical aspect of modern computing, given the increasing sophistication of cyber threats and the reliance on digital infrastructure.</p>

                    <h3>Key Concepts of Network Security (CIA Triad)</h3>
                    <p>The core objectives of network security are often summarized by the **CIA Triad:**</p>
                    <ul>
                        <li>
                            <strong>Confidentiality:</strong> Ensures that information is accessible only to authorized individuals. This involves preventing unauthorized access to data, often achieved through encryption, access controls, and authentication mechanisms.
                        </li>
                        <li>
                            <strong>Integrity:</strong> Guarantees that data remains accurate, complete, and untampered with throughout its lifecycle. This means protecting data from unauthorized modification or deletion, typically through hashing, digital signatures, and version control.
                        </li>
                        <li>
                            <strong>Availability:</strong> Ensures that authorized users can access network resources and data when needed. This involves protecting against denial-of-service attacks, ensuring proper maintenance of hardware and software, and implementing redundancy.
                        </li>
                    </ul>

                    <h3>Common Network Security Threats</h3>
                    <p>Understanding common threats is the first step in defending a network:</p>
                    <ul>
                        <li>
                            <strong>Malware:</strong> Malicious software, including viruses, worms, Trojans, ransomware, and spyware, designed to damage, steal data, or disrupt computer systems and networks.
                        </li>
                        <li>
                            <strong>Phishing:</strong> A type of social engineering attack where attackers impersonate a trustworthy entity to trick individuals into revealing sensitive information (e.g., passwords, credit card numbers) or installing malware.
                        </li>
                        <li>
                            <strong>DDoS Attacks (Distributed Denial-of-Service):</strong> An attempt to overwhelm a network, server, or application with a flood of illegitimate traffic from multiple compromised sources, making the targeted service unavailable to legitimate users.
                        </li>
                        <li>
                            <strong>Man-in-the-Middle (MitM) Attacks:</strong> An attacker intercepts communication between two parties, secretly relays and possibly alters the communication between them, making it appear as if they are communicating directly.
                        </li>
                        <li>
                            <strong>SQL Injection:</strong> A code injection technique used to attack data-driven applications, in which malicious SQL statements are inserted into an entry field for execution (e.g., to dump database contents to the attacker).
                        </li>
                        <li>
                            <strong>Cross-Site Scripting (XSS):</strong> A type of security vulnerability typically found in web applications. XSS enables attackers to inject client-side scripts into web pages viewed by other users.
                        </li>
                    </ul>

                    <h3>Basic Network Security Measures</h3>
                    <p>Implementing a layered security approach is essential:</p>
                    <ul>
                        <li>
                            <strong>Firewalls:</strong> Act as barriers between a trusted internal network and untrusted external networks (like the internet), controlling inbound and outbound network traffic based on predefined security rules.
                        </li>
                        <li>
                            <strong>Intrusion Detection/Prevention Systems (IDS/IPS):</strong> Monitor network traffic for suspicious activity and known threats. IDSs detect and alert, while IPSs can actively block or prevent detected attacks.
                        </li>
                        <li>
                            <strong>VPNs (Virtual Private Networks):</strong> Create a secure, encrypted tunnel over a public network (like the internet), allowing users to send and receive data as if their computing devices were directly connected to the private network.
                        </li>
                        <li>
                            <strong>Antivirus/Anti-malware Software:</strong> Protects endpoints (computers, servers) from malicious software.
                        </li>
                        <li>
                            <strong>Access Controls:</strong> Restrict who can access network resources and what actions they can perform (e.g., strong passwords, multi-factor authentication, role-based access).
                        </li>
                        <li>
                            <strong>Encryption:</strong> Converts data into a code to prevent unauthorized access. Used for data in transit (e.g., HTTPS, VPNs) and data at rest (e.g., encrypted hard drives).
                        </li>
                        <li>
                            <strong>Regular Updates and Patching:</strong> Keeping operating systems, applications, and network devices updated with the latest security patches closes known vulnerabilities that attackers could exploit.
                        </li>
                        <li>
                            <strong>Security Awareness Training:</strong> Educating users about phishing, social engineering, and best security practices is crucial, as humans are often the weakest link in security.
                        </li>
                    </ul>
                    <p>Network security is an ongoing process that requires continuous monitoring, adaptation to new threats, and a comprehensive strategy to protect valuable assets.</p>
                </div>
            </section>
        </main>
    </div>
</div>

<footer class="bg-dark text-white text-center py-4">
    <div class="container">
        <p>&copy; 2025 EgoTECH. Learn Smart. Build Smart.</p>
        <a href="https://egotechworld.com" class="btn btn-outline-primary mt-2">Visit Website</a>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>