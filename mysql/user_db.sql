create database user_db;
use user_db;

create table user (
	id int primary key auto_increment,
    username varchar(50) not null unique,
    user_password varchar(255) not null,
    email varchar(100) not null unique,
    created_at datetime default current_timestamp,
    
    first_name varchar(20),
    last_name varchar(20)
);
