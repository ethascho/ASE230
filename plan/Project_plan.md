### 📘 Project 1 – Plan

This project demonstrates the complete design, implementation, and deployment of a secure RESTful API using PHP, MySQL, and NGINX. It includes full CRUD operations for managing student data, user authentication with Bearer tokens, and both cURL and HTML/JavaScript interfaces for endpoint testing. The final deliverable showcases a real-world backend service that is both modular and production-ready, supported by comprehensive documentation and presentation slides.

#### **Objective**

Build a secure and deployable REST API using **PHP and MySQL**, implement **Bearer Token Authentication**, create **cURL and HTML/JS testing interfaces**, and finally deploy the system using **NGINX**.

---

#### **Main Components**

1. **Backend Development (PHP/MySQL)**

   * Create RESTful endpoints for `/students` (CRUD operations).
   * Implement authentication with `/auth/login` and `/auth/profile`.
   * Integrate database tables: `students`, `users`.

2. **Testing**

   * `curl_tests.php` to validate all endpoints automatically.
   * `html_js_tests.html` for browser-based interface testing.

3. **Deployment**

   * Deploy REST API via **NGINX** server at `localhost:8080`.
   * Verify with `nginx -t` and ensure all endpoints respond correctly.

4. **Documentation**

   * Create 20+ **Marp slides** (`Project1_Tutorial.md`) showing endpoint design, usage, and deployment.
   * Export slides as PDF and store in `presentation/` folder.

---

#### **Timeline**

| Week   | Tasks                                             |
| ------ | ------------------------------------------------- |
| Week 5 | Initial setup and planning                        |
| Week 6 | Implement student and auth endpoints              |
| Week 7 | Integrate database and test with cURL             |
| Week 8 | Build HTML/JS test page and NGINX setup           |
| Week 9 | Finalize documentation, slides, and GitHub upload |

---

#### **Deliverables**

* **code/** folder – All PHP scripts, database SQL, and tests
* **plan/** folder – This project plan (`Project1_Plan.md`)
* **presentation/** folder – Marp slides and screenshots
* **GitHub Repository** – Contains all project folders and PDFs
* **Canvas Submission** – Zipped copy of the full project

---

#### **Success Criteria**

- At least 8 working REST APIs
- 2 Bearer Token endpoints
- Database CRUD verified
- Testing interfaces functional
- NGINX deployment confirmed
- Marp slides 20+ pages and PDF exported
- GitHub + Canvas submission completed
