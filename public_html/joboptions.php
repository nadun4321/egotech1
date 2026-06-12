
    <label for="skills" class="form-label">Your IT Skills</label>
    <select class="form-control" id="it_skills" name="it_skills" required>
        <option value="" disabled selected>Select your skill</option>
        
        <!-- Frontend Options -->
        <optgroup label="Frontend">
            <option value="frontend_html_css">Frontend - HTML, CSS</option>
            <option value="frontend_html_css_js">Frontend - HTML, CSS, JavaScript</option>
            <option value="frontend_html_css_js_react">Frontend - HTML, CSS, JavaScript, React</option>
            <option value="frontend_html_css_js_angular">Frontend - HTML, CSS, JavaScript, Angular</option>
            <option value="frontend_html_css_js_vue">Frontend - HTML, CSS, JavaScript, Vue.js</option>
            <option value="frontend_html_css_tailwind">Frontend - HTML, CSS, Tailwind</option>
            <option value="frontend_html_css_js_bootstrap">Frontend - HTML, CSS, JavaScript, Bootstrap</option>
            <option value="frontend_sass_less">Frontend - Sass, Less</option>
            <option value="frontend_html_css_js_typescript">Frontend - HTML, CSS, JavaScript, TypeScript</option>
        </optgroup>
        
        <!-- Backend Options -->
        <optgroup label="Backend">
            <option value="backend_php">Backend - PHP</option>
            <option value="backend_php_laravel">Backend - PHP, Laravel</option>
            <option value="backend_php_codeigniter">Backend - PHP, CodeIgniter</option>
            <option value="backend_php_symfony">Backend - PHP, Symfony</option>
            <option value="backend_python_django">Backend - Python, Django</option>
            <option value="backend_python_flask">Backend - Python, Flask</option>
            <option value="backend_nodejs">Backend - Node.js</option>
            <option value="backend_java_spring">Backend - Java, Spring</option>
            <option value="backend_csharp_dotnet">Backend - C#, .NET</option>
            <option value="backend_ruby_rails">Backend - Ruby, Rails</option>
            <option value="backend_go">Backend - Go</option>
        </optgroup>
        
        <!-- Database Options -->
        <optgroup label="Database">
            <option value="db_mysql">Database - MySQL</option>
            <option value="db_postgresql">Database - PostgreSQL</option>
            <option value="db_mongodb">Database - MongoDB</option>
            <option value="db_sqlite">Database - SQLite</option>
            <option value="db_oracle">Database - Oracle</option>
            <option value="db_sql_server">Database - SQL Server</option>
            <option value="db_firebase">Database - Firebase</option>
            <option value="db_cassandra">Database - Cassandra</option>
            <option value="db_redis">Database - Redis</option>
            <option value="db_elasticsearch">Database - Elasticsearch</option>
        </optgroup>
        
        <!-- UI/UX Options -->
        <optgroup label="UI/UX">
            <option value="uiux_figma">UI/UX - Figma</option>
            <option value="uiux_adobe_xd">UI/UX - Adobe XD</option>
            <option value="uiux_sketch">UI/UX - Sketch</option>
            <option value="uiux_photoshop">UI/UX - Photoshop</option>
            <option value="uiux_illustrator">UI/UX - Illustrator</option>
            <option value="uiux_invision">UI/UX - InVision</option>
            <option value="uiux_canvas">UI/UX - Canva</option>
            <option value="uiux_balsamiq">UI/UX - Balsamiq</option>
        </optgroup>
        
        <!-- Fullstack Options -->
        <optgroup label="Fullstack">
            <option value="fullstack_mevn">Fullstack - MEVN (MongoDB, Express, Vue, Node.js)</option>
            <option value="fullstack_mean">Fullstack - MEAN (MongoDB, Express, Angular, Node.js)</option>
            <option value="fullstack_mern">Fullstack - MERN (MongoDB, Express, React, Node.js)</option>
            <option value="fullstack_lamp">Fullstack - LAMP (Linux, Apache, MySQL, PHP)</option>
            <option value="fullstack_lemp">Fullstack - LEMP (Linux, Nginx, MySQL, PHP)</option>
            <option value="fullstack_php_laravel">Fullstack - PHP, Laravel</option>
            <option value="fullstack_php_codeigniter">Fullstack - PHP, CodeIgniter</option>
            <option value="fullstack_python_django">Fullstack - Python, Django</option>
            <option value="fullstack_python_flask">Fullstack - Python, Flask</option>
            <option value="fullstack_dotnet">Fullstack - .NET</option>
        </optgroup>
        
        <!-- DevOps Options -->
        <optgroup label="DevOps">
            <option value="devops_aws">DevOps - AWS</option>
            <option value="devops_azure">DevOps - Azure</option>
            <option value="devops_docker">DevOps - Docker</option>
            <option value="devops_kubernetes">DevOps - Kubernetes</option>
            <option value="devops_jenkins">DevOps - Jenkins</option>
            <option value="devops_git_github">DevOps - Git, GitHub</option>
            <option value="devops_terraform">DevOps - Terraform</option>
            <option value="devops_ansible">DevOps - Ansible</option>
            <option value="devops_puppet">DevOps - Puppet</option>
            <option value="devops_circleci">DevOps - CircleCI</option>
        </optgroup>
        
        <!-- Data Analysis & AI -->
        <optgroup label="Data Analysis & AI">
            <option value="data_analysis_python">Data Analysis - Python (Pandas, NumPy)</option>
            <option value="ml_ai">Machine Learning/AI - Python (TensorFlow, PyTorch)</option>
            <option value="data_visualization_powerbi">Data Visualization - Power BI</option>
            <option value="data_visualization_tableau">Data Visualization - Tableau</option>
            <option value="bigdata_hadoop">Big Data - Hadoop</option>
            <option value="bigdata_spark">Big Data - Spark</option>
        </optgroup>
        
        <!-- Networking and Cybersecurity -->
        <optgroup label="Networking & Cybersecurity">
            <option value="networking_cisco">Networking - Cisco</option>
            <option value="networking_juniper">Networking - Juniper</option>
            <option value="cybersecurity_ethical_hacking">Cybersecurity - Ethical Hacking</option>
            <option value="cybersecurity_pentest">Cybersecurity - Penetration Testing</option>
            <option value="cybersecurity_ceh">Cybersecurity - CEH</option>
        </optgroup>
        
        <!-- Game Development -->
        <optgroup label="Game Development">
            <option value="game_dev_unity">Game Development - Unity</option>
            <option value="game_dev_unreal">Game Development - Unreal Engine</option>
            <option value="game_dev_godot">Game Development - Godot</option>
        </optgroup>
    </select>

