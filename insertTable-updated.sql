INSERT INTO Administrator
(AdminID, Username, PasswordHash, FirstName, MiddleInitial, LastName)
VALUES (1, 'admin21', 'hash1', 'Alex', 'A', 'Frank');

INSERT INTO Administrator
(AdminID, Username, PasswordHash, FirstName, MiddleInitial, LastName)
VALUES (2, 'admin22', 'hash2', 'Steve', 'B', 'Johnson');

INSERT INTO Administrator
(AdminID, Username, PasswordHash, FirstName, MiddleInitial, LastName)
VALUES (3, 'admin23', 'hash3', 'Steven', 'C', 'Brown');

INSERT INTO Administrator
(AdminID, Username, PasswordHash, FirstName, MiddleInitial, LastName)
VALUES (4, 'admin24', 'hash4', 'Emily', 'D', 'Dane');

INSERT INTO Administrator
(AdminID, Username, PasswordHash, FirstName, MiddleInitial, LastName)
VALUES (5, 'admin25', 'hash5', 'Daniel', 'E', 'William');

INSERT INTO Administrator
(AdminID, Username, PasswordHash, FirstName, MiddleInitial, LastName)
VALUES (6, 'admin26', 'hash6', 'Ashley', 'F', 'Martinez');

INSERT INTO Category (CategoryID, Name)
VALUES (1, 'Romance');

INSERT INTO Category (CategoryID, Name)
VALUES (2, 'Fantasy');

INSERT INTO Category (CategoryID, Name)
VALUES (3, 'Horror');

INSERT INTO Category (CategoryID, Name)
VALUES (4, 'Adventure');

INSERT INTO Category (CategoryID, Name)
VALUES (5, 'Fiction');

INSERT INTO Category (CategoryID, Name)
VALUES (6, 'Thriller');


INSERT INTO Author
(AuthorID, FirstName, LastName, MiddleInitial, Biography, Nationality)
VALUES
(1, 'Lily', 'Williams', 'A', 'Romance novelist known for emotional stories.', 'British');

INSERT INTO Author
(AuthorID, FirstName, LastName, MiddleInitial, Biography, Nationality)
VALUES
(2, 'Jenny', 'Olympia', 'B', 'Fantasy writer who creates magical worlds.', 'American');

INSERT INTO Author
(AuthorID, FirstName, LastName, MiddleInitial, Biography, Nationality)
VALUES
(3, 'Olivia', 'Martinez', 'C', 'Horror author specializing in suspenseful stories.', 'Canadian');

INSERT INTO Author
(AuthorID, FirstName, LastName, MiddleInitial, Biography, Nationality)
VALUES
(4, 'Daniel', 'David', 'D', 'Adventure writer inspired by travel and exploration.', 'American');

INSERT INTO Author
(AuthorID, FirstName, LastName, MiddleInitial, Biography, Nationality)
VALUES
(5, 'Emily', 'Reyes', 'E', 'Fiction writer focused on family and friendship.', 'Canadian');

INSERT INTO Author
(AuthorID, FirstName, LastName, MiddleInitial, Biography, Nationality)
VALUES
(6, 'Sebastian', 'Lucas', 'F', 'Thriller author known for mystery and suspense.', 'Australian');


INSERT INTO Book
(ISBN, Title, Edition, Price, PublicationYear, StockQuantity)
VALUES
('3520000000001', 'The Mystery of the Missing Teddy', '1st', 19.99, 2022, 25);

INSERT INTO Book
(ISBN, Title, Edition, Price, PublicationYear, StockQuantity)
VALUES
('3520000000002', 'The Secret Behind the Door', '1st', 24.99, 2023, 30);

INSERT INTO Book
(ISBN, Title, Edition, Price, PublicationYear, StockQuantity)
VALUES
('3520000000003', 'The Magical Rainbow', '2nd', 17.50, 2021, 20);

INSERT INTO Book
(ISBN, Title, Edition, Price, PublicationYear, StockQuantity)
VALUES
('3520000000004', 'The Enchanted Forest', '1st', 22.00, 2024, 15);

INSERT INTO Book
(ISBN, Title, Edition, Price, PublicationYear, StockQuantity)
VALUES
('3520000000005', 'The Little Bunny Adventure', '1st', 18.99, 2020, 40);

INSERT INTO Book
(ISBN, Title, Edition, Price, PublicationYear, StockQuantity)
VALUES
('3520000000006', 'The Secret Treehouse', '2nd', 26.50, 2025, 18);


INSERT INTO ZipCode (ZipCode, City, State)
VALUES ('07102', 'Newark', 'NJ');

INSERT INTO ZipCode (ZipCode, City, State)
VALUES ('07011', 'Clifton', 'NJ');

INSERT INTO ZipCode (ZipCode, City, State)
VALUES ('07055', 'Passaic', 'NJ');

INSERT INTO ZipCode (ZipCode, City, State)
VALUES ('07003', 'Bloomfield', 'NJ');

INSERT INTO ZipCode (ZipCode, City, State)
VALUES ('07014', 'Clifton', 'NJ');

INSERT INTO ZipCode (ZipCode, City, State)
VALUES ('07104', 'Newark', 'NJ');


INSERT INTO Customer
(CustomerID, FirstName, LastName, MiddleInitial, Phone, Email,
RegistrationDate, BillingNumber, BillingStreet, BillingAptNum, BillingZipCode, ShippingNumber,
ShippingStreet, ShippingAptNum, ShippingZipCode)
VALUES
(1, 'Alice', 'Wilson', 'A', '8889990001', 'alice@example.com',
DATE '2026-01-15', '120', 'Alice Palace Lane', '2A', '07102', '120',
'Alice Palace Lane', '2A', '07102');

INSERT INTO Customer
(CustomerID, FirstName, LastName, MiddleInitial, Phone, Email,
RegistrationDate, BillingNumber, BillingStreet, BillingAptNum, BillingZipCode, ShippingNumber,
ShippingStreet, ShippingAptNum, ShippingZipCode)
VALUES
(2, 'Bella', 'Taylor', 'B', '8889990002', 'bella@example.com',
DATE '2026-02-10', '45', 'Bella Stella Street', '3B', '07011', '45',
'Bella Stella Street', '3B', '07011');

INSERT INTO Customer
(CustomerID, FirstName, LastName, MiddleInitial, Phone, Email,
RegistrationDate, BillingNumber, BillingStreet, BillingAptNum, BillingZipCode, ShippingNumber,
ShippingStreet, ShippingAptNum, ShippingZipCode)
VALUES
(3, 'Charlie', 'Brown', 'C', '8889990003', 'charlie@example.com',
DATE '2026-03-05', '78', 'Charlie Barley Road', NULL, '07055', '78',
'Charlie Barley Road', NULL, '07055');

INSERT INTO Customer
(CustomerID, FirstName, LastName, MiddleInitial, Phone, Email,
RegistrationDate, BillingNumber, BillingStreet, BillingAptNum, BillingZipCode, ShippingNumber,
ShippingStreet, ShippingAptNum, ShippingZipCode)
VALUES
(4, 'Daniel', 'Garcia', 'D', '8889990004', 'daniel@example.com',
DATE '2026-04-20', '210', 'Daniel Spaniel Avenue', '4C', '07003', '210',
'Daniel Spaniel Avenue', '4C', '07003');

INSERT INTO Customer
(CustomerID, FirstName, LastName, MiddleInitial, Phone, Email,
RegistrationDate, BillingNumber, BillingStreet, BillingAptNum, BillingZipCode, ShippingNumber,
ShippingStreet, ShippingAptNum, ShippingZipCode)
VALUES
(5, 'Emma', 'Martinez', 'E', '8889990005', 'emma@example.com',
DATE '2026-05-12', '35', 'Emma Gemma Street', NULL, '07014', '35',
'Emma Gemma Street', NULL, '07014');

INSERT INTO Customer
(CustomerID, FirstName, LastName, MiddleInitial, Phone, Email,
RegistrationDate, BillingNumber, BillingStreet, BillingAptNum, BillingZipCode, ShippingNumber,
ShippingStreet, ShippingAptNum, ShippingZipCode)
VALUES
(6, 'Fiona', 'Anderson', 'F', '8889990006', 'fiona@example.com',
DATE '2026-06-18', '95', 'Fiona Mona Lane', '5D', '07104', '95',
'Fiona Mona Lane', '5D', '07104');


INSERT INTO Orders
(OrderID, OrderDate, ShippingStatus, TotalAmount, CustomerID, AdminID)
VALUES
(1, DATE '2026-07-01', 'Delivered', 19.99, 1, 1);

INSERT INTO Orders
(OrderID, OrderDate, ShippingStatus, TotalAmount, CustomerID, AdminID)
VALUES
(2, DATE '2026-07-05', 'Shipped', 49.98, 2, 2);

INSERT INTO Orders
(OrderID, OrderDate, ShippingStatus, TotalAmount, CustomerID, AdminID)
VALUES
(3, DATE '2026-07-10', 'Processing', 17.50, 3, 3);

INSERT INTO Orders
(OrderID, OrderDate, ShippingStatus, TotalAmount, CustomerID, AdminID)
VALUES
(4, DATE '2026-07-15', 'Delivered', 44.00, 4, 4);

INSERT INTO Orders
(OrderID, OrderDate, ShippingStatus, TotalAmount, CustomerID, AdminID)
VALUES
(5, DATE '2026-07-20', 'Pending', 18.99, 5, 5);

INSERT INTO Orders
(OrderID, OrderDate, ShippingStatus, TotalAmount, CustomerID, AdminID)
VALUES
(6, DATE '2026-07-25', 'Shipped', 53.00, 6, 6);


INSERT INTO OrderItem
(OrderItemID, Quantity, UnitPrice, OrderID, ISBN)
VALUES (1, 1, 19.99, 1, '3520000000001');

INSERT INTO OrderItem
(OrderItemID, Quantity, UnitPrice, OrderID, ISBN)
VALUES (2, 2, 24.99, 2, '3520000000002');

INSERT INTO OrderItem
(OrderItemID, Quantity, UnitPrice, OrderID, ISBN)
VALUES (3, 1, 17.50, 3, '3520000000003');

INSERT INTO OrderItem
(OrderItemID, Quantity, UnitPrice, OrderID, ISBN)
VALUES (4, 2, 22.00, 4, '3520000000004');

INSERT INTO OrderItem
(OrderItemID, Quantity, UnitPrice, OrderID, ISBN)
VALUES (5, 1, 18.99, 5, '3520000000005');

INSERT INTO OrderItem
(OrderItemID, Quantity, UnitPrice, OrderID, ISBN)
VALUES (6, 2, 26.50, 6, '3520000000006');


INSERT INTO Payment
(PaymentID, OrderID, Amount, PaymentMethod, PaymentDate)
VALUES (1, 1, 19.99, 'Credit Card', DATE '2026-07-01');

INSERT INTO Payment
(PaymentID, OrderID, Amount, PaymentMethod, PaymentDate)
VALUES (2, 2, 49.98, 'Debit Card', DATE '2026-07-05');

INSERT INTO Payment
(PaymentID, OrderID, Amount, PaymentMethod, PaymentDate)
VALUES (3, 3, 17.50, 'PayPal', DATE '2026-07-10');

INSERT INTO Payment
(PaymentID, OrderID, Amount, PaymentMethod, PaymentDate)
VALUES (4, 4, 44.00, 'Credit Card', DATE '2026-07-15');

INSERT INTO Payment
(PaymentID, OrderID, Amount, PaymentMethod, PaymentDate)
VALUES (5, 5, 18.99, 'Debit Card', DATE '2026-07-20');

INSERT INTO Payment
(PaymentID, OrderID, Amount, PaymentMethod, PaymentDate)
VALUES (6, 6, 53.00, 'PayPal', DATE '2026-07-25');



INSERT INTO Review
(ReviewID, Rating, ReviewComment, ReviewDate, CustomerID, ISBN)
VALUES
(1, 5, 'Amazing book!', DATE '2026-08-01', 1, '3520000000001');

INSERT INTO Review
(ReviewID, Rating, ReviewComment, ReviewDate, CustomerID, ISBN)
VALUES
(2, 4, 'Very interesting and fun to read.', DATE '2026-08-05', 2, '3520000000002');

INSERT INTO Review
(ReviewID, Rating, ReviewComment, ReviewDate, CustomerID, ISBN)
VALUES
(3, 5, 'A magical story with great characters.', DATE '2026-08-10', 3, '3520000000003');

INSERT INTO Review
(ReviewID, Rating, ReviewComment, ReviewDate, CustomerID, ISBN)
VALUES
(4, 4, 'I enjoyed the adventure in this book.', DATE '2026-08-15', 4, '3520000000004');

INSERT INTO Review
(ReviewID, Rating, ReviewComment, ReviewDate, CustomerID, ISBN)
VALUES
(5, 5, 'Such a heartwarming story.', DATE '2026-08-20', 5, '3520000000005');

INSERT INTO Review
(ReviewID, Rating, ReviewComment, ReviewDate, CustomerID, ISBN)
VALUES
(6, 4, 'A wonderful story for young readers.', DATE '2026-08-25', 6, '3520000000006');


INSERT INTO Admin_Book (AdminID, ISBN)
VALUES (1, '3520000000001');

INSERT INTO Admin_Book (AdminID, ISBN)
VALUES (2, '3520000000002');

INSERT INTO Admin_Book (AdminID, ISBN)
VALUES (3, '3520000000003');

INSERT INTO Admin_Book (AdminID, ISBN)
VALUES (4, '3520000000004');

INSERT INTO Admin_Book (AdminID, ISBN)
VALUES (5, '3520000000005');

INSERT INTO Admin_Book (AdminID, ISBN)
VALUES (6, '3520000000006');


INSERT INTO Admin_Category (AdminID, CategoryID)
VALUES (1, 1);

INSERT INTO Admin_Category (AdminID, CategoryID)
VALUES (2, 2);

INSERT INTO Admin_Category (AdminID, CategoryID)
VALUES (3, 3);

INSERT INTO Admin_Category (AdminID, CategoryID)
VALUES (4, 4);

INSERT INTO Admin_Category (AdminID, CategoryID)
VALUES (5, 5);

INSERT INTO Admin_Category (AdminID, CategoryID)
VALUES (6, 6);



INSERT INTO Book_Author (ISBN, AuthorID)
VALUES ('3520000000001', 6);

INSERT INTO Book_Author (ISBN, AuthorID)
VALUES ('3520000000002', 6);

INSERT INTO Book_Author (ISBN, AuthorID)
VALUES ('3520000000003', 2);

INSERT INTO Book_Author (ISBN, AuthorID)
VALUES ('3520000000004', 2);

INSERT INTO Book_Author (ISBN, AuthorID)
VALUES ('3520000000005', 5);

INSERT INTO Book_Author (ISBN, AuthorID)
VALUES ('3520000000006', 5);


INSERT INTO Book_Category (ISBN, CategoryID)
VALUES ('3520000000001', 6);

INSERT INTO Book_Category (ISBN, CategoryID)
VALUES ('3520000000002', 6);

INSERT INTO Book_Category (ISBN, CategoryID)
VALUES ('3520000000003', 2);

INSERT INTO Book_Category (ISBN, CategoryID)
VALUES ('3520000000004', 2);

INSERT INTO Book_Category (ISBN, CategoryID)
VALUES ('3520000000005', 5);

INSERT INTO Book_Category (ISBN, CategoryID)
VALUES ('3520000000006', 5);

COMMIT;