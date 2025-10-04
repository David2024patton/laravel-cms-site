# Patriot Pest Control Website

This is the Laravel version of the Patriot Pest Control website.

## Requirements

- PHP 8.1 or higher
- Composer
- SQLite (for development)

## Installation

1. Clone the repository
2. Navigate to the project directory
3. Install dependencies:

```bash
composer install
```

4. Create a copy of the .env file:

```bash
cp .env.example .env
```

5. Generate an application key:

```bash
php artisan key:generate
```

6. Create the SQLite database:

```bash
touch database/database.sqlite
```

7. Run migrations:

```bash
php artisan migrate
```

## Running the Application

To start the development server:

```bash
php artisan serve --port=8181
```

The application will be available at http://localhost:8181.

## Project Structure

- `app/Http/Controllers`: Contains all the controllers
- `resources/views/layouts`: Contains the main layout template
- `resources/views/includes`: Contains reusable view components like header and footer
- `resources/views/pages`: Contains the individual page views
- `routes/web.php`: Contains all the routes for the application

## Adding New Pages

1. Create a new view file in the `resources/views/pages` directory
2. Add a new route in the `routes/web.php` file
3. Create a new controller method to handle the route

## Deployment

For production deployment:

1. Set up a production server with PHP 8.1 or higher
2. Configure your web server (Apache, Nginx, etc.) to point to the `public` directory
3. Set up a production database
4. Update the `.env` file with production settings
5. Run the following commands:

```bash
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## License

This project is proprietary and confidential. Unauthorized copying, transferring, or reproduction of the contents of this project, via any medium, is strictly prohibited.