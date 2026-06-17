INSERT INTO borrow_records (
    member_id,
    book_id,
    borrow_date,
    due_date,
    date_return,
    borrow_status
)
VALUES
(1, 1, '2026-06-01', '2026-06-11', NULL, 'BORROWED'),

(2, 2, '2026-05-20', '2026-05-30', '2026-05-28', 'RETURNED'),

(3, 3, '2026-05-15', '2026-05-25', NULL, 'OVERDUE'),

(4, 4, '2026-06-05', '2026-06-15', NULL, 'BORROWED'),

(5, 5, '2026-05-10', '2026-05-20', '2026-05-18', 'RETURNED'),

(6, 6, '2026-05-25', '2026-06-04', NULL, 'OVERDUE'),

(7, 7, '2026-06-08', '2026-06-18', NULL, 'BORROWED'),

(8, 8, '2026-05-12', '2026-05-22', '2026-05-20', 'RETURNED'),

(9, 9, '2026-06-02', '2026-06-12', NULL, 'BORROWED'),

(10, 10, '2026-05-18', '2026-05-28', NULL, 'OVERDUE');