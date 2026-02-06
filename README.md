# PHP REST, WEB, SOAP APIs

Simple demonstration on how to use rest, web and soap api using php.

## Features
- User Registration (REST API)
- Get all user (WEB API)
- Get a specific user by username (SOAP API)

## Technologies Used
- PHP
- MySQL
- Apache XAMPP
- Tailwind CSS

## How to run/test?

- Clone the repository and place it inside your XAMPP `htdocs` folder
- Start **Apache** and **MySQL** using XAMPP
- Create your own config file:
- Inside `config/config.php`, return an array containing your database credentials
Example:

``` php
return [
    'db_host' => 'localhost',
    'db_name' => 'user_db',
    'db_username' => 'admin',
    'db_password' => 'adminpass',
];
```
- Open the project in your browser:
```
http://localhost/phpAPIs/index.html

```
