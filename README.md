&#x20;<div align="center">

# 🍰 Borcelle – Online Cake Shop

### Full-Stack E-Commerce Web Application

<img src="https://readme-typing-svg.demolab.com?font=Poppins&weight=600&size=24&duration=3000&pause=1000&color=BA68C8&center=true&vCenter=true&width=700&lines=Welcome+to+Borcelle+%F0%9F%8E%82;Discover+%7C+Customize+%7C+Order;Powered+by+PHP%2C+MySQL+%26+AJAX;Integrated+PayHere+Payments+%26+SMTP" alt="Animated Borcelle introduction"/>

**A modern online bakery platform bringing a delightful cake-shopping experience to the web.**

<br/>







\


</div>

---

## 📖 Project Overview

**Borcelle – Online Cake Shop** is a full-stack e-commerce web application developed to provide customers with a convenient platform to discover, customize, and purchase cakes online.

Built using PHP, MySQL, JavaScript, AJAX, HTML5, and CSS3, the application combines an interactive customer storefront with administrative functionality for managing the online bakery.

The platform incorporates AJAX-powered shopping cart updates, customized cake ordering, PayHere online payment gateway integration, and SMTP-based transactional email notifications.

The project demonstrates practical full-stack development skills, including frontend engineering, backend development, database management, asynchronous communication, payment integration, and email automation.

## ✨ Key Features

### 🛍️ Customer Features

- **Online Cake Storefront:** Explore available cakes through an interactive online bakery.
- **Cake Customization:** Place customized cake orders.
- **Dynamic Shopping Cart:** Update cart information without full-page reloads using AJAX.
- **Checkout System:** Complete the online ordering process.
- **Online Payments:** Integrated PayHere payment gateway.
- **Automated Order Receipts:** SMTP-based transactional email delivery after checkout.

### ⚙️ Administrative Features

- **Admin Dashboard:** Dedicated administrative interface.
- **Administrative Management:** Provides an interface for managing bakery operations.
- **Centralized Administration:** Separates administrative functionality from the customer-facing storefront.

*Specific administrative operations depend on the functionality implemented in the application.*

### 🔌 Integrations

| Integration | Purpose                                |
| ----------- | -------------------------------------- |
| PayHere     | Online payment processing              |
| SMTP        | Transactional email delivery           |
| MySQL       | Persistent application data            |
| AJAX        | Reload-free shopping cart interactions |
| PHP         | Backend processing                     |

---

## 🛠️ Technology Stack

| Technology | Usage                               |
| ---------- | ----------------------------------- |
| HTML5      | Frontend structure                  |
| CSS3       | Styling and presentation            |
| JavaScript | Client-side functionality           |
| AJAX       | Asynchronous frontend communication |
| PHP        | Backend application logic           |
| MySQL      | Relational database                 |
| XAMPP      | Local development environment       |
| PayHere    | Online payment gateway              |
| SMTP       | Automated transactional emails      |

---

## 🏗️ System Architecture

Borcelle follows a client-server architecture that separates customer interactions, administrative operations, backend processing, database management, and external service integrations.

The system supports two primary user interfaces:

1. Customer storefront – for browsing, customizing, and purchasing cakes.
2. Admin dashboard – for administrative operations.

### Architecture Diagram

```mermaid
flowchart TB
    subgraph USERS["Application Users"]
        C["Customer"]
        A["Administrator"]
    end

    subgraph FRONTEND["Presentation Layer"]
        S["Customer Storefront"]
        D["Admin Dashboard"]
        JS["HTML5 / CSS3 / JavaScript"]
        AJAX["AJAX Communication"]
    end

    subgraph BACKEND["PHP Backend"]
        API["PHP Request Processing"]
        AUTH["Authentication / Access Control"]
        ORDER["Order Management"]
        CART["Shopping Cart Processing"]
        ADMIN["Admin Operations"]
        PAYMENT["Payment Processing"]
        EMAIL["Email Notification Processing"]
    end

    DB[("MySQL Database")]

    subgraph EXTERNAL["External Integrations"]
        PAYHERE["PayHere Payment Gateway"]
        SMTP["SMTP Email Server"]
    end

    C --> S
    A --> D
    S --> JS
    D --> JS
    JS --> AJAX
    AJAX --> API
    API --> AUTH
    AUTH --> CART
    AUTH --> ORDER
    AUTH --> ADMIN
    CART --> DB
    ORDER --> PAYMENT
    ORDER --> DB
    ADMIN --> DB
    PAYMENT <--> PAYHERE
    PAYMENT --> EMAIL
    EMAIL --> SMTP

    style USERS fill:#fce4ec,stroke:#ba68c8,color:#333
    style FRONTEND fill:#f3e5f5,stroke:#8e24aa,color:#333
    style BACKEND fill:#ede7f6,stroke:#673ab7,color:#333
    style EXTERNAL fill:#fff3e0,stroke:#fb8c00,color:#333
    style DB fill:#d1c4e9,stroke:#673ab7,color:#333
```

### Architecture Components

| Component           | Responsibility                          |
| ------------------- | --------------------------------------- |
| Customer Storefront | Customer-facing cake shopping interface |
| Admin Dashboard     | Administrative interface                |
| JavaScript / AJAX   | Dynamic frontend interactions           |
| PHP Backend         | Server-side business logic              |
| MySQL               | Application data storage                |
| PayHere             | Online payment integration              |
| SMTP                | Transactional email delivery            |

---

## 🔄 Customer Order & Payment Workflow

The following diagram illustrates the customer journey, including cake customization, AJAX cart updates, checkout, PayHere payment integration, and transactional email delivery.

```mermaid
flowchart TD
    A(["Start"]) --> B["Visit Borcelle Store"]
    B --> C["Browse Cake Collection"]
    C --> D["Select Cake"]
    D --> E["Customize Order"]
    E --> F["Add to Shopping Cart"]
    F --> G["AJAX Cart Update"]
    G --> H{"Continue Shopping?"}

    H -->|Yes| C
    H -->|No| I["Proceed to Checkout"]

    I --> J["Enter Customer & Order Details"]
    J --> K["Initiate PayHere Payment"]
    K --> L["PayHere Payment Processing"]

    L --> M{"Payment Successful?"}

    M -->|No| N["Handle Unsuccessful Payment"]
    N --> K

    M -->|Yes| O["Process Order"]
    O --> P[("Save Order Information")]
    P --> Q["Send Transactional Email via SMTP"]
    Q --> R["Customer Receives Order Receipt"]
    R --> S(["Order Completed"])

    style A fill:#f3e5f5,stroke:#8e24aa,color:#333
    style S fill:#e8f5e9,stroke:#43a047,color:#333
    style M fill:#fff3e0,stroke:#fb8c00,color:#333
```

*This is a logical workflow representation. The actual payment callback, verification, and order-status handling should reflect your implemented PayHere integration.*

---

## 🔐 Administrative Workflow

The admin dashboard provides a dedicated interface for administrative operations, separate from the customer shopping experience.

```mermaid
flowchart TD
    A(["Administrator"]) --> B["Access Admin Dashboard"]
    B --> C["Administrative Interface"]
    C --> D["Manage Bakery Operations"]
    D --> E["Review Available Management Functions"]
    E --> F["Perform Administrative Actions"]
    F --> G[("MySQL Database")]
    G --> H["Updated Application Data"]
    H --> I(["End"])

    style A fill:#fce4ec,stroke:#ba68c8,color:#333
    style C fill:#e1bee7,stroke:#8e24aa,color:#333
    style G fill:#d1c4e9,stroke:#673ab7,color:#333
```

---

## 🗄️ Database Architecture – ER Diagram

Borcelle uses MySQL as its relational database management system.

The following conceptual ER diagram illustrates the major entities that may be involved in an online cake-shopping system, including customers, cakes, orders, order items, payments, and customizations.

```mermaid
erDiagram
    CUSTOMER ||--o{ ORDERS : places
    ORDERS ||--|{ ORDER_ITEMS : contains
    CAKES ||--o{ ORDER_ITEMS : included_in
    ORDERS ||--o| PAYMENTS : has
    ORDER_ITEMS ||--o| CUSTOMIZATIONS : supports
    ADMINISTRATORS {
        int admin_id PK
        string username
        string password
    }

    CUSTOMER {
        int customer_id PK
        string name
        string email
    }

    CAKES {
        int cake_id PK
        string cake_name
        decimal price
        string description
    }

    ORDERS {
        int order_id PK
        int customer_id FK
        decimal total_amount
        string order_status
    }

    ORDER_ITEMS {
        int order_item_id PK
        int order_id FK
        int cake_id FK
        int quantity
    }

    PAYMENTS {
        int payment_id PK
        int order_id FK
        decimal amount
        string payment_status
    }

    CUSTOMIZATIONS {
        int customization_id PK
        int order_item_id FK
        string customization_details
    }
```

**Note:** This is a conceptual illustration, not a verified copy of the actual database schema. The actual SQL export should be used to confirm table names, primary keys, foreign keys, and relationships.

---

## 💳 Payment Gateway Integration – PayHere

Borcelle integrates PayHere to support online payment processing during checkout.

The payment integration forms part of the customer order workflow:

- Customer proceeds to checkout.
- The application initiates the payment process.
- PayHere handles the payment interaction.
- Payment results are used in the application's order-processing workflow.

Payment credentials and secrets must be configured securely and must never be committed to the public repository.

Learn more: [PayHere Official Website](https://www.payhere.lk/)

## 📧 Automated Transactional Emails – SMTP

The application uses SMTP-based email delivery to send transactional order receipts.

This integration helps provide customers with email confirmation after checkout.

The email functionality is designed to connect the order-processing workflow with an external SMTP email server.

SMTP credentials should be stored in private configuration files or environment variables, never in publicly committed source code.

---

## 📸 Application Screenshots

Add actual screenshots of your completed application to showcase its user interface and functionality.

### 🏠 Customer Homepage



### 🎂 Cake Collection



### 🛒 Dynamic Shopping Cart



### 💳 Checkout & Payment



### ⚙️ Admin Dashboard



### 📧 Order Confirmation



---

## ⚙️ Installation & Setup

### Prerequisites

Install the following before running the application:

- XAMPP
- PHP
- MySQL
- Web browser
- Git

### 1. Clone the Repository

```bash
git clone https://github.com/YOUR-USERNAME/Borcelle-Online-Cake-Shop.git
```

### 2. Move the Project into XAMPP

Copy the project folder into:

```text
C:/xampp/htdocs/
```

### 3. Start XAMPP Services

Open XAMPP Control Panel and start:

- Apache
- MySQL

### 4. Create the Database

1. Open phpMyAdmin.
2. Create the database required by the application.
3. Import the SQL export included in the `database/` directory.
4. Verify that the tables have been created successfully.

### 5. Configure Database Connection

Update the database connection settings in the project's PHP configuration file.

Example configuration:

```php
<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "your_database_name";

$conn = new mysqli(
    $host,
    $username,
    $password,
    $database
);

if ($conn->connect_error) {
    die("Database connection failed");
}

?>
```

*Adjust the configuration to match your actual database and existing connection implementation.*

### 6. Configure PayHere

Configure the required PayHere integration credentials and settings using the appropriate private configuration.

### 7. Configure SMTP

Set up the SMTP server credentials and email configuration required by the application.

Do not publish private credentials in GitHub.

### 8. Launch the Application

Open:

```text
http://localhost/Borcelle-Online-Cake-Shop/
```

---

## 📁 Suggested Repository Structure

```text
Borcelle-Online-Cake-Shop/
│
├── admin/
│
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
│
├── config/
│
├── database/
│   └── borcelle.sql
│
├── includes/
│
├── screenshots/
│   ├── home.png
│   ├── products.png
│   ├── shopping-cart.png
│   ├── checkout.png
│   ├── admin-dashboard.png
│   └── order-confirmation.png
│
├── uploads/
│
├── index.php
├── .gitignore
└── README.md
```

*Adapt this structure to your existing project folders.*

---

## 🎓 Technical Skills Demonstrated

Through the development of Borcelle, I gained practical experience in:

- Full-stack web application development.
- Frontend development using HTML5 and CSS3.
- JavaScript-based client-side interactions.
- AJAX-powered dynamic shopping cart functionality.
- Server-side development using PHP.
- Relational database management using MySQL.
- Online payment gateway integration using PayHere.
- SMTP-based transactional email automation.
- Administrative dashboard development.
- Client-server communication and e-commerce workflows.

---

## 🚀 Future Enhancements

Potential improvements include:

- Advanced product filtering and search.
- Customer account management.
- Real-time order tracking.
- Customer reviews and ratings.
- Enhanced analytics for administrators.
- Improved reporting and inventory management.
- Additional payment and delivery options.

---

## 👩‍💻 Developer

**Dilmi Sevindi**

Software Engineering Undergraduate | Full-Stack Developer

Passionate about building interactive web applications, practical software solutions, and user-focused digital experiences.

---

## 📄 License & Copyright

Copyright © 2026 **Dilmi Sevindi**.

All rights reserved.

Developed as a Web Programming Viva Project for educational and portfolio demonstration purposes.

---

\<div align="center">

### 🍰 Thank You for Visiting Borcelle!

**Where technology meets sweetness.**

\<img src="[https://capsule-render.vercel.app/api?type=waving&color=gradient&customColorList=12,20,24&height=120&section=footer](https://capsule-render.vercel.app/api?type=waving\&color=gradient\&customColorList=12,20,24\&height=120\&section=footer)" width="100%" alt="Decorative footer"/>

\</div>
