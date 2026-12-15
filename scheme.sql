CREATE TABLE Customer (
	customerID int PRIMARY KEY, 
	username varchar(255) NOT NULL, 
	password_hash varchar(255) NOT NULL,
	firstName varchar(255) NOT NULL,
	lastName varchar(255) NOT NULL,
	email varchar(255) NOT NULL,
	shippingAddress varchar(255) NOT NULL
);

CREATE TABLE Category(
	categoryID int PRIMARY KEY,	
	categoryName varchar(255) NOT NULL, 	
	description varchar(255) NOT NULL
);

CREATE TABLE Product(
	productID int PRIMARY KEY, 
	name varchar(225) NOT NULL,
	description varchar(255), 
	price numeric(10, 2) NOT NULL,
	advertiseStock int, 
	stockQuantity int, 
	image MEDIUMBLOB, 
	inDiscontinued boolean NOT NULL, 
	categoryID int NOT NULL,
	FOREIGN KEY (categoryID) REFERENCES Category(categoryID)
);

CREATE TABLE Employee(
	employeeID int PRIMARY KEY, 
	username varchar(225) NOT NULL,
	email varchar(225) NOT NULL, 
	password_hash varchar(225) NOT NULL
);


CREATE TABLE `Order`(
	orderID int PRIMARY KEY, 
	orderStatus varchar(225) NOT NULL, 
	totalAmount numeric (10, 2) NOT NULL, 
	customerID int NOT NULL, 
	FOREIGN KEY (customerID) 
REFERENCES Customer(customerID)
); 

CREATE TABLE ProductHistory(
	historyID int PRIMARY KEY, 
	productID int NOT NULL,
	employeeID int,
	customerID int,
	orderID int, 
	action varchar(225) NOT NULL, 
	timestamp TIMESTAMP NOT NULL, 
	oldPrice numeric(10,2),
	newPrice numeric(10,2), 
	oldStock int, 
	newStock int, 
	FOREIGN KEY (productID) REFERENCES Product(productID),
FOREIGN KEY (employeeID) REFERENCES Employee(employeeID),
FOREIGN KEY (customerID) REFERENCES Customer(customerID),
FOREIGN KEY (orderID) REFERENCES `Order`(orderID)
);

CREATE TABLE order_items(
	productID int NOT NULL, 
	orderID int NOT NULL,
	priceAtPurchase numeric(10,2) NOT NULL, 
	quantity int NOT NULL, 
	PRIMARY KEY(productID, orderID),
	FOREIGN KEY (productID) REFERENCES Product(productID),
	FOREIGN KEY (orderID) REFERENCES `Order`(orderID)
);

CREATE TABLE has_in_cart(
	productID int NOT NULL,
	customerID int NOT NULL, 
	quantity int NOT NULL, 
PRIMARY KEY(productID, customerID),
	FOREIGN KEY (productID) REFERENCES Product(productID),
	FOREIGN KEY (customerID) REFERENCES Customer(customerID)
);

CREATE TABLE has_changes(
	historyID int NOT NULL, 
	productID int NOT NULL, 
	PRIMARY KEY(historyID, productID),
	FOREIGN KEY (historyID) REFERENCES ProductHistory(historyID),
FOREIGN KEY (productID) REFERENCES Product(productID)
);

CREATE TABLE customerPerforms(
customerID int NOT NULL, 
	historyID int NOT NULL, 
	PRIMARY KEY(customerID, historyID),
FOREIGN KEY (customerID) REFERENCES Customer(customerID),
	FOREIGN KEY (historyID) REFERENCES ProductHistory(historyID)
);

CREATE TABLE employeePerforms(
employeeID int NOT NULL, 
	historyID int NOT NULL, 
	PRIMARY KEY(employeeID, historyID),
FOREIGN KEY (employeeID) REFERENCES Employee(employeeID),
	FOREIGN KEY (historyID) REFERENCES ProductHistory(historyID)
);
