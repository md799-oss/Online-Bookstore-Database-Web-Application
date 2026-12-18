CREATE TABLE Administrator (
    AdminID INT PRIMARY KEY,
    Username VARCHAR(50) NOT NULL UNIQUE,
    PasswordHash VARCHAR(255) NOT NULL,
    FirstName VARCHAR(50) NOT NULL,
    MiddleInitial VARCHAR(1),
    LastName VARCHAR(50) NOT NULL
);

CREATE TABLE Category (
    CategoryID INT PRIMARY KEY,
    Name VARCHAR(100) NOT NULL
);

CREATE TABLE Author (
    AuthorID INT PRIMARY KEY,
    FirstName VARCHAR(50) NOT NULL,
    LastName VARCHAR(50) NOT NULL,
    MiddleInitial VARCHAR(1),
    Biography VARCHAR(1000),
    Nationality VARCHAR(50)
);

CREATE TABLE Book (
    ISBN VARCHAR(13) PRIMARY KEY,
    Title VARCHAR(255) NOT NULL,
    Edition VARCHAR(50),
    Price DECIMAL(10,2) NOT NULL,
    PublicationYear INT NOT NULL,
    StockQuantity INT NOT NULL,

    CHECK (Price >= 0),
    CHECK (StockQuantity >= 0),
    CHECK (PublicationYear > 0)
);

CREATE TABLE ZipCode (
    ZipCode VARCHAR(20) PRIMARY KEY,
    City VARCHAR(20) NOT NULL,
    State VARCHAR(20) NOT NULL
);

CREATE TABLE Customer (
    CustomerID INT PRIMARY KEY,
    FirstName VARCHAR(50) NOT NULL,
    LastName VARCHAR(50) NOT NULL,
    MiddleInitial VARCHAR(1),
    Phone VARCHAR(20),
    Email VARCHAR(100) NOT NULL UNIQUE,
    RegistrationDate DATE NOT NULL,

    BillingNumber VARCHAR(20),  
    BillingStreet VARCHAR(100),
    BillingAptNum VARCHAR(20),
    BillingZipCode VARCHAR(20),
    
    ShippingNumber VARCHAR(20),
    ShippingStreet VARCHAR(100), 
    ShippingAptNum VARCHAR(20),
    ShippingZipCode VARCHAR(20), 

    FOREIGN KEY (BillingZipCode)
        REFERENCES ZipCode(ZipCode), 

    FOREIGN KEY (ShippingZipCode)
        REFERENCES ZipCode(ZipCode)
);


CREATE TABLE Orders (
    OrderID INT PRIMARY KEY,
    OrderDate DATE NOT NULL,
    ShippingStatus VARCHAR(50) NOT NULL,
    TotalAmount DECIMAL(10,2) NOT NULL,
    CustomerID INT NOT NULL,
    AdminID INT,

    FOREIGN KEY (CustomerID)
        REFERENCES Customer(CustomerID),

    FOREIGN KEY (AdminID)
        REFERENCES Administrator(AdminID),

    CHECK (TotalAmount >= 0)
);

CREATE TABLE OrderItem (
    OrderItemID INT PRIMARY KEY,
    Quantity INT NOT NULL,
    UnitPrice DECIMAL(10,2) NOT NULL,
    OrderID INT NOT NULL,
    ISBN VARCHAR(13) NOT NULL,

    FOREIGN KEY (OrderID)
        REFERENCES Orders(OrderID),

    FOREIGN KEY (ISBN)
        REFERENCES Book(ISBN),

    CHECK (Quantity > 0),
    CHECK (UnitPrice >= 0)
);

CREATE TABLE Payment (
    PaymentID INT PRIMARY KEY,
    OrderID INT NOT NULL UNIQUE,
    Amount DECIMAL(10,2) NOT NULL,
    PaymentMethod VARCHAR(50) NOT NULL,
    PaymentDate DATE NOT NULL,

    FOREIGN KEY (OrderID)
        REFERENCES Orders(OrderID),

    CHECK (Amount >= 0)
);

CREATE TABLE Review (
    ReviewID INT PRIMARY KEY,
    Rating INT NOT NULL,
    ReviewComment VARCHAR(1000),
    ReviewDate DATE NOT NULL,
    CustomerID INT NOT NULL,
    ISBN VARCHAR(13) NOT NULL,

    FOREIGN KEY (CustomerID)
        REFERENCES Customer(CustomerID),

    FOREIGN KEY (ISBN)
        REFERENCES Book(ISBN),

    UNIQUE (CustomerID, ISBN),

    CHECK (Rating BETWEEN 1 AND 5)
);

CREATE TABLE Admin_Book (
    AdminID INT NOT NULL,
    ISBN VARCHAR(13) NOT NULL,

    PRIMARY KEY (AdminID, ISBN),

    FOREIGN KEY (AdminID)
        REFERENCES Administrator(AdminID),

    FOREIGN KEY (ISBN)
        REFERENCES Book(ISBN)
);

CREATE TABLE Admin_Category (
    AdminID INT NOT NULL,
    CategoryID INT NOT NULL,

    PRIMARY KEY (AdminID, CategoryID),

    FOREIGN KEY (AdminID)
        REFERENCES Administrator(AdminID),

    FOREIGN KEY (CategoryID)
        REFERENCES Category(CategoryID)
);

CREATE TABLE Book_Author (
    ISBN VARCHAR(13) NOT NULL,
    AuthorID INT NOT NULL,

    PRIMARY KEY (ISBN, AuthorID),

    FOREIGN KEY (ISBN)
        REFERENCES Book(ISBN),

    FOREIGN KEY (AuthorID)
        REFERENCES Author(AuthorID)
);

CREATE TABLE Book_Category (
    ISBN VARCHAR(13) NOT NULL,
    CategoryID INT NOT NULL,

    PRIMARY KEY (ISBN, CategoryID),

    FOREIGN KEY (ISBN)
        REFERENCES Book(ISBN),

    FOREIGN KEY (CategoryID)
        REFERENCES Category(CategoryID)
);
