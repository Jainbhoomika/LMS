CREATE TABLE IF NOT EXISTS books (
  book_id int NOT NULL AUTO_INCREMENT,
  title varchar(100) NOT NULL,
  author varchar(50) NOT NULL,
  isbn varchar(50) NOT NULL UNIQUE,
  publisher_name varchar(100) NOT NULL,
  pub_year int NOT NULL,
  total_copies int NOT NULL,
  avl_copies int NOT NULL,
  date_added DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (book_id)
);
