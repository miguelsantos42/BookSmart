USE booksmart;

ALTER TABLE users 
ADD COLUMN phone VARCHAR(20) AFTER name;

ALTER TABLE users 
ADD COLUMN address TEXT AFTER phone;

ALTER TABLE users 
ADD COLUMN notes TEXT AFTER address;
