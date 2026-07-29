create database db;

use db;

create table user (
    id int primary key auto_increment,
    name varchar(100),
    email varchar(100),
    password varchar(255),
    created_at datetime default current_timestamp
);

create table campus_posts1 (
    id int primary key auto_increment,
    title varchar(100),
    content text,
    category varchar(50),
    image varchar(255),
    user_id int,
    created_at datetime default current_timestamp,

    constraint fk_campus_user
    foreign key (user_id)
    references user(id)
    on delete cascade
);

select * from user;
select * from courses1;
delete from courses1;