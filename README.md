# 

This project is a simple Laravel 12 application.

## 🛠 Tech Stack

- PHP ^8.2
- Laravel ^12.0
- Laravel Blade

---

## 📂 Installation

1. **Clone the repository:**

```bash
git clone https://github.com/Alfas1511/iocod_test.git
cd iocod_test
----------------------------------------------

2. **Install dependencies:**
composer install
----------------------------------------------

3. **Set up .env file**
cp .env.example .env
php artisan key:generate
----------------------------------------------

4. **Configure database in .env**
DB_DATABASE=your_database
DB_USERNAME=your_database_username
DB_PASSWORD=your_database_password
QUEUE_CONNECTION=database
----------------------------------------------

5. **Run migrations and seed fake products**
php artisan migrate
php artisan db:seed InvestorSeeder
php artisan db:seed LeadSeeder (optional)
---------------------------------------------

6. **commands to run**
php artisan serve
php artisan queue:work 
php artisan fund-deals
----------------------------------------------

7. **Other changes to make**
Copy file leads.csv from "sample_files_for usage/leads.csv" to "storage\app\public\mock\" directory.
----------------------------------------------

8. **Import the postman collection**
POSTMAN collection file path = IOCOD_TEST.postman_collection.json
----------------------------------------------


👨‍💻 Author

Name: Alfas Salim
Contact: alfassalim123@gmail.com






