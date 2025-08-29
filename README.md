Project Name: Laravel Multi-Database Report Handling System

This is a Laravel-based application that allows fetching reports from different databases (e.g., mysql_sg for Singapore and mysql_mx for Mexico) where each database represents a one country. The application dynamically handles fetching reports and prices based on the database selected, adding reports to the cart, and managing them via a shopping cart.

Table of Contents

Installation

Setup

Configuration

Database Setup

Service Explanation

Running the Application

Additional Notes

Installation

Follow these steps to get the project up and running locally.

Clone the repository:

git clone https://github.com/yourusername/yourrepository.git


Navigate to the project directory:

cd yourrepository


Install Composer dependencies:

composer install


Install NPM dependencies:

npm install


Run Vite to compile assets:

npm run dev

Setup

Copy the .env.example file to .env:

cp .env.example .env


Generate the application key:

php artisan key:generate


Set up your database configuration:

In your .env file, set up the database connections for both SG and MX. For example:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=job_central
DB_USERNAME=root
DB_PASSWORD=

DB_HOST_SG=127.0.0.1
DB_DATABASE_SG=job_sg
DB_USERNAME_SG=root
DB_PASSWORD_SG=

# Add another connection for MX (if needed)
DB_CONNECTION_MX=mysql
DB_HOST_MX=127.0.0.1
DB_PORT_MX=3306
DB_DATABASE_MX=job_mx
DB_USERNAME_MX=root
DB_PASSWORD_MX=


Create the required databases (if they don’t already exist) and run migrations.

Configuration

Report Fetching Logic: The report fetching logic is handled by the ReportService class, which determines the appropriate fetcher based on the selected country (mysql_sg for Singapore and mysql_mx for Mexico). The fetchers are country-specific classes that handle the database queries.

Cart Management: The cart is stored in a carts table, and each report added to the cart is linked to a specific user. The cart is managed based on the user's session.

Database Configuration

You can store the cart data in a centralized database or in multiple databases based on user needs. The current setup assumes a centralized cart database.

Cart Model: It tracks user carts and supports different databases.

Multi-database support: The app uses dynamic database connections based on the selected country (SG or MX).

Database Setup

Run migrations for the required tables:

php artisan migrate


This will create tables like:

companies

reports

carts

Migrate different databases if you are using multi-database support (e.g., mysql_sg, mysql_mx):

php artisan migrate --database=mysql_sg
php artisan migrate --database=mysql_mx

Service Explanation
ReportService Class

The ReportService class is responsible for fetching the report details based on the selected country’s database. It delegates the fetching logic to country-specific fetchers such as SGReportFetcher and MXReportFetcher.

Dynamic Fetching: The ReportService class has a method called getReportById() which dynamically determines which fetcher (SG or MX) should be used based on the country passed (mysql_sg or mysql_mx).

Abstracted Logic: The logic of fetching reports for different countries is abstracted into different fetchers, allowing for easy scalability if more countries are added in the future.

Example Usage of ReportService:
public function addToCart($database, $reportId)
{
    // Fetch the report using the ReportService
    $report = $this->reportService->getReportById($database, $reportId);

    // If the report is not found, return with an error message
    if (!$report) {
        return redirect()->back()->with('error', 'Report not found.');
    }

    // Add to cart logic here...
}

ReportFetcher Classes:

SGReportFetcher: Fetches reports directly from the reports table (all reports are available).

MXReportFetcher: Joins reports and report_state tables to fetch reports based on the company’s state_id and pricing from the report_state table.

Service Binding in AppServiceProvider:

In AppServiceProvider, we bind the correct fetcher to the ReportFetcherInterface, making it easy to add new databases.

public function register()
{
    $this->app->bind(ReportFetcherInterface::class, function ($app) {
        $country = request()->route('database'); // Get the database (SG, MX) from route

        if ($country === 'mysql_sg') {
            return new SGReportFetcher();
        } elseif ($country === 'mysql_mx') {
            return new MXReportFetcher();
        }

        return new SGReportFetcher(); // Default fetcher
    });
}

Running the Application

Start the local development server:

php artisan serve


Access the application at http://127.0.0.1:8000.

Log in using Laravel's default authentication system (via Breeze) to interact with reports and carts.

Additional Notes

Flash Messages: Flash messages are used to show success or error notifications (e.g., when a report is added to the cart).

Tailwind CSS: This project uses Tailwind CSS for styling. You can customize it as needed in resources/css/app.css.

Database Handling: The multi-database setup ensures that different databases (SG and MX) are used to fetch reports and calculate pricing, ensuring a flexible and scalable solution.

Conclusion

This setup allows you to dynamically fetch reports from multiple databases (e.g., mysql_sg, mysql_mx), and efficiently manage cart operations. The ReportService abstracts away the complexity of querying different databases, making the application scalable as new countries and databases are added in the future.