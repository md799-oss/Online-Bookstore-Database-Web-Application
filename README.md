# Online Bookstore Database & Web Application

A full-stack Online Bookstore web application and normalized relational database system built with PHP, MySQL, and HTML/CSS. Designed from conceptual ER/EER diagrams through Third Normal Form (3NF), the application supports book browsing, order placement with automated inventory updates, verified-purchase customer reviews, and session-protected administrative CRUD workflows.

---

## Tech Stack
* **Front-End:** HTML5, CSS3
* **Back-End:** PHP (`mysqli` with prepared statements)
* **Database:** MySQL (14-table relational schema normalized to 3NF)
* **Local Environment:** XAMPP / Apache

---

## Key Features

### Customer Storefront
* **Book Catalog & Search:** Browse available books with live search by title, author, or category (`index.php`).
* **Order Placement:** Place orders with automatic stock deduction, total calculation, and payment record creation (`orders.php`).
* **Verified-Purchase Reviews:** Submit 1–5 star ratings and comments; backend validation ensures customers can only review books they have purchased (`reviews.php`).

### Admin Dashboard
* **Session-Protected Login:** Authenticated admin access (`login.php`).
* **Inventory CRUD:** Add new books with duplicate-ISBN protection, edit pricing/stock, and safely delete unreferenced books (`add_book.php`, `edit_book.php`, `delete_book.php`).
* **Catalog & Order Management:** Add authors and categories (`author_categories.php`), update order shipping statuses, and moderate customer reviews.

---

## Database Design
* **14 Normalized Relations (3NF):** `Book`, `Author`, `Category`, `Customer`, `ZipCode`, `Orders`, `OrderItem`, `Payment`, `Review`, `Administrator`, `Book_Author`, `Book_Category`, `Admin_Book`, and `Admin_Category`.
* **Normalization Highlights:** Eliminated transitive dependencies by decomposing `ZipCode` (`ZipCode`, `City`, `State`) out of `Customer`.
* **Integrity Constraints:** Enforced and tested `PRIMARY KEY`, `FOREIGN KEY`, `UNIQUE`, `NOT NULL`, and `CHECK` constraints (e.g., preventing negative book prices and duplicate customer emails).

---

## Screenshots

### ER Diagram
<img width="2082" height="1703" alt="OnlineBookStore_Phase1-ER-Diagram drawio (1)" src="https://github.com/user-attachments/assets/ddbf3782-9a9a-4f33-9c08-ac2e0162a3d2" />

<img width="1998" height="1532" alt="OnlineBookStore_Phase1-Relational Schema drawio (1)" src="https://github.com/user-attachments/assets/136e2edd-dafb-4ad9-bf9b-dc0efd8466e0" />
### Book Catalog


<img width="1999" height="1250" alt="image7" src="https://github.com/user-attachments/assets/5aa4fa3f-f83f-4b09-94bb-67f546f4a189" />

### Admin Dashboard
<img width="1999" height="1250" alt="image1" src="https://github.com/user-attachments/assets/89c0da64-aa1b-44ee-8386-e726bd827a2a" />


---

## Local Setup (XAMPP)
1. Clone the repository into your XAMPP `htdocs/` directory:
   ```bash
   git clone [https://github.com/md799-oss/Online-Bookstore-Database-Web-Application.git](https://github.com/md799-oss/Online-Bookstore-Database-Web-Application.git)
