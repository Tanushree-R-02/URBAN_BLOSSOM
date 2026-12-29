# 🌸 Urban Blossom – Online Flower Bouquet Shopping Website


**Live Website:** [Visit Urban Blossom](http://urbanblossom.42web.io/)


## 📖 About the Project

**Urban Blossom – The Flower Experts** is a PHP and MySQL-based online flower bouquet shopping website developed to provide customers with a convenient and enjoyable flower-shopping experience.

The website allows customers to explore different flower bouquets, save their favourite products, add items to their shopping cart, access order-related information, submit reviews, set reminders for special occasions and contact the website for assistance.

The project combines frontend technologies with PHP backend processing, session management, browser storage, file handling and MySQL database operations to provide different website functionalities.

---

## 🎯 Project Objectives

- To develop an easy-to-use online flower shopping platform.
- To provide customers with different flower bouquet choices.
- To simplify the process of selecting and ordering bouquets.
- To allow customers to save favourite products.
- To provide a platform for sharing product feedback.
- To help customers remember important occasions.
- To provide a contact facility for customer queries and complaints.
- To understand the practical implementation of frontend and backend web development.

---

## ✨ Features and How They Work

### 1. User Authentication

The website begins with a customer login system.

- Customers enter their login credentials.
- PHP processes the submitted information.
- After successful authentication, a PHP session is used to maintain the customer's login state.
- Protected pages check whether the customer is logged in before displaying their content.
- Customers can log out using the logout option, which destroys the active session.

This prevents unauthenticated visitors from accessing protected customer pages.

### 2. Home Page

The home page acts as the main entry point after login.

It includes:

- Website branding and navigation icons.
- Recommended flower bouquets.
- New arrivals.
- Shop Now options.
- Customer stories.
- Blog and other promotional sections.

Customers can navigate to the different sections of the website using the navigation icons.

### 3. Products Page

The products page displays the available flower bouquets.

Each product contains:

- Product name.
- Product image.
- Description.
- Price.

Customers can browse the available bouquets and choose the products they want.

The page also includes product search functionality to help customers find bouquets by name.

### 4. Wishlist

The wishlist allows customers to save bouquets they are interested in purchasing later.

**How it works:**

1. The customer selects the wishlist icon on a product.
2. PHP receives the selected product information.
3. The product name, price and image are stored in the PHP session.
4. Duplicate products are prevented from being added repeatedly.
5. Customers can visit the Wishlist page to view their saved products.
6. They can remove products from the wishlist when they no longer need them.

The wishlist uses PHP session storage, so saved items are temporary and depend on the active session.

### 5. Shopping Cart

The shopping cart allows customers to manage the bouquets they want to purchase.

Customers can:

- Add products to their cart.
- Select the required quantity.
- Add a personalised message.
- Choose urgent delivery where available.
- View the calculated amount.

The PHP backend processes the cart information and calculates the total based on the selected product, quantity and additional options.

The cart uses PHP session data to maintain the selected items during the customer's browsing session.

### 6. Orders

The Orders section provides customers with access to the order-related functionality supported by the application.

It acts as the place where customers can view order information and follow the order-related features implemented in the website.

### 7. Special Occasion Reminders

The reminder feature helps customers remember important dates.

Customers can:

- Enter a person's name.
- Select an occasion such as Birthday, Anniversary or Event.
- Choose the date.
- Add an optional relationship.

The application uses JavaScript and browser Local Storage to save reminders.

The reminder page also provides:

- A live preview.
- Saved reminder lists.
- Delete options.
- Highlights for today's reminders.
- Upcoming occasion highlights within seven days.

Local Storage allows reminders to remain available in the same browser even after refreshing the page. The reminders are stored in the browser rather than the MySQL database.

### 8. Customer Reviews

The Customer Reviews page allows customers to share their shopping experience and product feedback.

Customers can:

1. Enter their name.
2. Select the bouquet they want to review.
3. Choose a rating from one to five stars.
4. Write their comments.
5. Submit the review.

PHP processes the submitted information and saves the review in `reviews.txt`.

The page reads the saved review records and displays the customer name, selected product, rating, review and submission date.

The application also supports displaying older reviews saved using the previous text-file format.

### 9. Contact Us

The Contact Us page provides a communication facility between customers and Urban Blossom.

Customers can submit:

- Full name.
- Email address.
- Mobile number.
- Type of query.
- Message or complaint.

The available query categories include:

- Order Issue.
- Delivery Query.
- Refund.
- General Question.

**How it works:**

1. The customer fills in the contact form.
2. The form submits its information to the PHP backend.
3. PHP receives and processes the submitted values.
4. The application connects to the MySQL database using MySQLi.
5. The submitted information is inserted into the `contact_messages` table.
6. A success or error message is displayed depending on the result.

This allows submitted customer queries and complaints to be stored in the database for later reference.

### 10. About Us

The About Us page introduces the Urban Blossom brand.

It contains:

- Brand introduction.
- Company background.
- Mission statement.
- Vision statement.

---

## ⚙️ How the Website Works – Technical Overview

Urban Blossom uses different technologies to handle the frontend, backend and data storage.

### Frontend

**HTML5** is used to structure the website pages.

**CSS3** is used to design the pages, including:

- Layouts.
- Colours and backgrounds.
- Navigation bars.
- Product cards.
- Forms.
- Buttons.
- Responsive styling.

**JavaScript** provides interactive functionality such as:

- Product searching.
- Reminder management.
- Live previews.
- Browser Local Storage operations.

### Backend – PHP

PHP handles the server-side operations of the application.

It is responsible for:

- Processing form submissions.
- Managing customer sessions.
- Handling login and logout.
- Adding and removing wishlist items.
- Managing cart information.
- Saving and displaying customer reviews.
- Connecting to the MySQL database.
- Processing contact form submissions.

PHP sessions help maintain temporary customer information while navigating between pages.

### Database – MySQL

MySQL is used to store structured application data.

The project uses a database named `urban_blossoms`.

The database contains the following tables:

| Table | Purpose |
|---|---|
| `users` | Stores registered user information |
| `blog_comments` | Stores submitted blog comments |
| `contact_messages` | Stores customer enquiries and complaints |

The database structure is provided in `database.sql`.

### File Storage

The website also uses file-based storage.

For example:

- `reviews.txt` stores submitted customer reviews.

PHP file handling is used to save and retrieve review information.

### Browser Storage

JavaScript Local Storage is used by the reminder feature to save occasion information in the customer's browser.

This allows reminders to remain available in the same browser even after the page is refreshed.

---

## 🔄 Application Workflow

The general customer journey is:

1. The customer opens the website.
2. The customer logs in.
3. The home page displays available website sections.
4. The customer browses the bouquet collection.
5. The customer adds favourite bouquets to the wishlist.
6. The customer adds selected products to the shopping cart.
7. The customer proceeds through the order-related functionality.
8. The customer can submit product reviews.
9. The customer can create reminders for special occasions.
10. The customer can contact Urban Blossom for questions or complaints.
11. The customer logs out when finished.

---

## 🛠️ Technologies Used

| Technology | Purpose |
|---|---|
| HTML5 | Website structure |
| CSS3 | Styling and layouts |
| JavaScript | Interactive functionality |
| PHP | Backend processing |
| MySQL | Database storage |
| phpMyAdmin | Database management |
| XAMPP | Local development environment |

---

## 💻 Installation and Setup

### Prerequisites

Before running the project, make sure the following are installed:

- XAMPP
- PHP
- MySQL / MariaDB
- phpMyAdmin
- Web browser
- Git (optional, for cloning the repository)

### Steps to Run the Project

**1. Clone the Repository**

Open a terminal and execute:

```bash
git clone YOUR_GITHUB_REPOSITORY_URL
```

Alternatively, download the repository as a ZIP file and extract it.

**2. Move the Project Folder**

Place the project folder inside the XAMPP `htdocs` directory.

Example:

```text
C:\xampp\htdocs\urban_flo4\urban_flo
```

**3. Start XAMPP**

Open the XAMPP Control Panel and start:

- Apache
- MySQL

**4. Create the Database**

Open phpMyAdmin in your browser:

```text
http://localhost/phpmyadmin/
```

Create a database named:

```text
urban_blossoms
```

**5. Import the Database**

1. Select the `urban_blossoms` database.
2. Click the Import tab.
3. Choose the `database.sql` file.
4. Click Import.

This creates the required database tables.

**6. Configure the Database Connection**

Update the database connection settings in the PHP files according to your local MySQL configuration.

Example local configuration:

| Setting | Value |
|---|---|
| Host | localhost |
| Username | root |
| Password | Blank, if using the default XAMPP configuration |
| Database | urban_blossoms |
| Port | 3307, if your MySQL server uses this port |

Make sure the database credentials and port match your XAMPP configuration.

**7. Run the Website**

Open the following URL in your browser:

```text
http://localhost/urban_flo4/urban_flo/
```

The Urban Blossom website should now be accessible locally.

---

## 📁 Project Structure

The project contains PHP pages, stylesheets, JavaScript files, images and database resources.

An illustrative project structure is shown below:

```text
Urban-Blossom/
│
├── index.php
├── login.php
├── products.php
├── wishlist.php
├── cart.php
├── orders.php
├── reminder.php
├── review.php
├── about.php
├── contact.php
├── logout.php
│
├── css/
│
├── images/
│
├── reviews.txt
│
├── database.sql
│
└── README.md
```

*Note: This is an illustrative structure. Actual folders and filenames may differ depending on the project files.*

---

## 🔐 Important Notes

- The `database.sql` file contains the database structure without real customer records or existing user credentials.
- Local database credentials may differ from the credentials required by a hosting provider.
- Session-based cart and wishlist information is temporary and depends on the active PHP session.
- Occasion reminders are stored in the browser's Local Storage.
- Customer reviews are stored in a text file.
- Contact form submissions are stored in the MySQL database.
- For public deployment, configure the database connection using the hosting provider's database credentials.
- Do not upload private credentials, real customer information or sensitive configuration files to a public repository.

---

## 🚀 Future Enhancements

The following features can be considered for future development:

- Online payment gateway integration.
- Admin dashboard for managing products and orders.
- Improved order tracking.
- Database-based permanent customer reviews.
- Email notifications for order updates.
- Enhanced customer support and complaint management.
- Permanent wishlist and cart storage.
- Improved mobile responsiveness.
- Additional bouquet categories and product filtering.

---

## 🌷 Conclusion

Urban Blossom demonstrates the development of an online flower bouquet shopping platform using PHP, MySQL, HTML, CSS and JavaScript.

The project brings together product browsing, wishlist management, shopping cart functionality, customer feedback, special occasion reminders and customer communication in one application.

It provides practical experience in frontend development, backend programming, session management, database connectivity, browser storage and file handling.

**Developed as a PHP and MySQL Web Development Project.**
