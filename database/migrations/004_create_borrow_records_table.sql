CREATE TABLE IF NOT EXISTS borrow_records (
  borrow_id int NOT NULL AUTO_INCREMENT,
  member_id int NOT NULL,
  book_id int NOT NULL,
  borrow_date DATE NOT NULL,
  due_date DATE NOT NULL,
  date_return DATE,
  borrow_status ENUM('BORROWED', 'RETURNED', 'OVERDUE') NOT NULL DEFAULT 'BORROWED',
  PRIMARY KEY (borrow_id),
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_borrow_member
        FOREIGN KEY (member_id)
        REFERENCES members(member_id),

    CONSTRAINT fk_borrow_book
        FOREIGN KEY (book_id)
        REFERENCES books(book_id)
);

