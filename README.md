# Online Shop (OOP PHP)

A small online shop built with native PHP using object-oriented programming. I made it to practice OOP and to learn how a project is built with classes.

## Features
- Add, show, edit and delete products
- Image upload
- Form validation
- Success and error messages using sessions

## OOP Concepts Used
- Classes and objects
- Inheritance: `Products` extends `Mysql`
- Encapsulation: private and protected properties
- Namespaces
- Static methods: `Str::limit()` and `Img::remove()`

## Project Structure
```
classes/    Mysql, Products, Request, Session, Validation, Img, Str
handlers/   addProduct, editProduct, deleteProduct
inc/        header and footer
css/        style.css
images/     product images
database.sql
```

## Built With
- PHP
- MySQL
- Bootstrap 5

## How to Run
1. Download or clone the project.
2. Import `database.sql` into MySQL.
3. Set your database settings in `classes/Mysql.php`.
4. Run `php -S localhost:8000` inside the project folder.
5. Open `http://localhost:8000`.
