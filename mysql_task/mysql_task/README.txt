HOW TO RUN THIS PROJECT
========================

1. Put the whole "mysql_task" folder inside your server's root
   (e.g. htdocs folder if you use XAMPP).

2. Open phpMyAdmin and import "database.sql".
   This creates the database "mysql_task_db" with sample data.

3. If your MySQL username/password is different from root/(empty),
   edit config.php and change $user and $pass.

4. Open http://localhost/mysql_task/index.php in your browser.

5. Click "Login" and use:
   Name: Ahmed
   Password: 123

6. Use the navbar to browse each task page (1 to 10).

FILES
-----
config.php                        - database connection
validate.php                      - input validation functions (Task 12)
auth.php                          - login check, included in protected pages (Task 11)
login.php / logout.php            - login system (Task 11)
index.php                         - home page (navbar + header)
includes/header.php, footer.php   - shared navbar/header/footer
style.css                         - all page styling
database.sql                      - database export (schema + sample data)

page1_high_salary.php             - Task 1: customers with salary > 20,000
page2_customer_by_id.php          - Task 2: search customer by ID
page3_orders_count.php            - Task 3: number of orders per customer
page4_best_sellers.php            - Task 4: best selling products + profit
page5_employees_managers.php      - Task 5: employees + manager (self-join)
page6_search_customer_name.php    - Task 6: search customers by name
page7_customers_by_city.php       - Task 7: customers by city (dropdown)
page8_products_qty_threshold.php  - Task 8: products above a quantity number
page9_top3_richest_city.php       - Task 9: top 3 richest people in a city
page10_product_sales_details.php  - Task 10: full sales details for a product ID
