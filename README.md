# Laravel Weather App with Actions

A simple weather application built with Laravel 11, Breeze (Vue.js), and Laravel Actions. This application allows authenticated users to search for weather information by city name.

## Features

- **Laravel 11** - Latest version of Laravel framework
- **Laravel Breeze with Vue.js** - Authentication scaffolding with Vue.js frontend
- **Tailwind CSS** - Modern utility-first CSS framework for styling
- **Laravel Actions** - All controllers have been replaced with Laravel Actions for better code organization
- **Weather API Integration** - Fetches real-time weather data from OpenWeatherMap API
- **SQLite Database** - Lightweight database for development

## Architecture

### Laravel Actions

This project uses [Laravel Actions](https://laravelactions.com/) to replace traditional controllers. Actions provide a more flexible and reusable approach to handling application logic.

#### Actions Structure

**Weather Actions:**
- `App\Actions\ShowWeatherPage` - Displays the weather search page
- `App\Actions\GetWeatherData` - Fetches weather data from the API

**Profile Actions:**
- `App\Actions\EditProfile` - Shows the profile edit form
- `App\Actions\UpdateProfile` - Updates user profile information
- `App\Actions\DeleteProfile` - Deletes user account

**Authentication Actions:**
- `App\Actions\Auth\ShowLoginForm` - Displays login form
- `App\Actions\Auth\LoginUser` - Handles user login
- `App\Actions\Auth\LogoutUser` - Handles user logout
- `App\Actions\Auth\ShowRegistrationForm` - Displays registration form
- `App\Actions\Auth\RegisterUser` - Handles user registration
- `App\Actions\Auth\ShowPasswordResetLinkForm` - Shows forgot password form
- `App\Actions\Auth\SendPasswordResetLink` - Sends password reset email
- `App\Actions\Auth\ShowPasswordResetForm` - Shows reset password form
- `App\Actions\Auth\ResetPassword` - Handles password reset
- `App\Actions\Auth\ShowEmailVerificationPrompt` - Shows email verification prompt
- `App\Actions\Auth\VerifyEmail` - Verifies user email
- `App\Actions\Auth\SendEmailVerificationNotification` - Sends verification email
- `App\Actions\Auth\ShowPasswordConfirmForm` - Shows password confirmation form
- `App\Actions\Auth\ConfirmPassword` - Confirms user password
- `App\Actions\Auth\UpdatePassword` - Updates user password

## Installation

### Prerequisites

- PHP 8.1 or higher
- Composer
- Node.js and npm
- SQLite

### Setup Steps

1. **Clone the repository**
   ```bash
   cd weather-app
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Set up database**
   ```bash
   touch database/database.sqlite
   php artisan migrate
   ```

6. **Build frontend assets**
   ```bash
   npm run build
   # or for development with hot reload
   npm run dev
   ```

7. **Start the development server**
   ```bash
   php artisan serve
   ```

8. **Access the application**
   Open your browser and navigate to `http://localhost:8000`

## Configuration

### Weather API

The application uses OpenWeatherMap API for weather data. To use your own API key:

1. Sign up for a free API key at [OpenWeatherMap](https://openweathermap.org/api)
2. Add your API key to the `.env` file:
   ```
   OPENWEATHER_API_KEY=your_api_key_here
   ```

Note: The application currently uses a demo mode if no API key is provided.

## Usage

1. **Register an account** - Create a new user account
2. **Login** - Sign in with your credentials
3. **Navigate to Weather** - Click on "Weather" in the navigation menu
4. **Search for weather** - Enter a city name and click "Search"
5. **View weather data** - See current temperature, conditions, humidity, and wind speed

## Technology Stack

- **Backend:** Laravel 11
- **Frontend:** Vue.js 3 with Inertia.js
- **Styling:** Tailwind CSS
- **Authentication:** Laravel Breeze
- **Actions:** Laravel Actions (lorisleiva/laravel-actions)
- **Database:** SQLite
- **API:** OpenWeatherMap API

## Project Structure

```
weather-app/
├── app/
│   ├── Actions/              # Laravel Actions (replaces Controllers)
│   │   ├── Auth/            # Authentication actions
│   │   ├── DeleteProfile.php
│   │   ├── EditProfile.php
│   │   ├── GetWeatherData.php
│   │   ├── ShowWeatherPage.php
│   │   └── UpdateProfile.php
│   └── Http/
│       └── Controllers/      # Original controllers (kept for reference)
├── resources/
│   ├── js/
│   │   ├── Pages/
│   │   │   ├── Weather/     # Weather Vue components
│   │   │   │   └── Index.vue
│   │   │   ├── Auth/        # Authentication pages
│   │   │   └── Profile/     # Profile pages
│   │   └── Layouts/
│   │       └── AuthenticatedLayout.vue
│   └── views/
├── routes/
│   ├── web.php              # Web routes using Actions
│   └── auth.php             # Authentication routes using Actions
└── database/
    └── database.sqlite      # SQLite database
```

## Key Features of Laravel Actions

### Benefits

1. **Reusability** - Actions can be used as controllers, jobs, listeners, and more
2. **Single Responsibility** - Each action has a single, clear purpose
3. **Testability** - Actions are easier to test in isolation
4. **Type Safety** - Better IDE support and type hinting
5. **Flexibility** - Can be invoked in multiple contexts

### Example Action

```php
<?php

namespace App\Actions;

use Lorisleiva\Actions\Concerns\AsAction;
use Inertia\Inertia;
use Inertia\Response;

class ShowWeatherPage
{
    use AsAction;

    public function handle(): Response
    {
        return Inertia::render('Weather/Index');
    }

    public function asController(): Response
    {
        return $this->handle();
    }
}
```

## Development

### Running in Development Mode

```bash
# Terminal 1 - Start Laravel server
php artisan serve

# Terminal 2 - Start Vite dev server for hot reload
npm run dev
```

### Building for Production

```bash
npm run build
```

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Credits

- [Laravel](https://laravel.com)
- [Laravel Breeze](https://laravel.com/docs/starter-kits#laravel-breeze)
- [Laravel Actions](https://laravelactions.com)
- [Vue.js](https://vuejs.org)
- [Tailwind CSS](https://tailwindcss.com)
- [OpenWeatherMap API](https://openweathermap.org)
