INSERT INTO books (
    title,
    author,
    isbn,
    publisher_name,
    pub_year,
    total_copies,
    avl_copies,
    date_added
)
VALUES
(
    'Clean Code',
    'Robert C. Martin',
    '9780132350884',
    'Prentice Hall',
    2008,
    10,
    8,
    NOW()
),
(
    'Design Patterns',
    'Erich Gamma',
    '9780201633610',
    'Addison-Wesley',
    1994,
    5,
    5,
    NOW()
),
(
    'The Pragmatic Programmer',
    'Andrew Hunt',
    '9780201616224',
    'Addison-Wesley',
    1999,
    7,
    6,
    NOW()
),
(
    'Introduction to Algorithms',
    'Thomas H. Cormen',
    '9780262033848',
    'MIT Press',
    2009,
    12,
    9,
    NOW()
),
(
    'Database System Concepts',
    'Abraham Silberschatz',
    '9780078022159',
    'McGraw Hill',
    2019,
    8,
    8,
    NOW()
),
(
    'Computer Networks',
    'Andrew S. Tanenbaum',
    '9780132126953',
    'Pearson',
    2010,
    6,
    4,
    NOW()
),
(
    'Operating System Concepts',
    'Abraham Silberschatz',
    '9781118063330',
    'Wiley',
    2018,
    9,
    7,
    NOW()
),
(
    'Head First Java',
    'Kathy Sierra',
    '9780596009205',
    'O Reilly Media',
    2005,
    15,
    12,
    NOW()
),
(
    'Python Crash Course',
    'Eric Matthes',
    '9781593279288',
    'No Starch Press',
    2019,
    10,
    10,
    NOW()
),
(
    'Artificial Intelligence: A Modern Approach',
    'Stuart Russell',
    '9780134610993',
    'Pearson',
    2021,
    4,
    3,
    NOW()
);