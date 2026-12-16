Fitness System
A Laravel-based fitness management application for managing workouts,
clients, and bookings. The project includes a traditional web interface
and a REST-style API intended to allow external clients, such as Android
and iOS applications, to communicate with the same Laravel backend.
Project status: The web application and initial API functionality
have been developed. API authorization, record ownership, validation,
and other security controls are still undergoing review. Do not expose
this project to the public internet or use it with real customer data
until that review is complete.

Table of Contents
- Overview
- Features
- User Roles
- Technology Stack
- Application Architecture
- Database Structure
- Requirements
- Installation
- Configuration
- Running the Application
- API Overview
- API Authentication
- Testing with Postman
- Security Notes
- Project Structure
- Development Roadmap
- Contributing
- License
- Author
Overview
Fitness System is designed to help a fitness business manage its
day-to-day activities through one application.

Administrators can manage workout information, while clients can browse
workouts and make bookings. The application uses Laravel models and
database relationships to keep users, workouts, and bookings connected.

The project has two ways to interact with the backend:
1. Web interface: Laravel web routes and Blade templates render
   pages for users in a browser.
2. API: API routes return JSON responses so external applications
   can request and manage data through Laravel.
Both interfaces use the same Laravel application and database. The API
is not a separate application or a separate database.
Features
Web application
- User registration and login using Laravel's web authentication.
- Role-based distinction between administrators and clients.
- Dashboard with database-driven totals for workouts, bookings, and
  users.
- Workout listing and workout details.
- Workout creation and management for administrators.
- Booking functionality.
- User profile functionality.
- Workout image and video upload support.
- Responsive styling intended to make the interface usable on
  different screen sizes.
API
The initial API implementation includes:
- API login endpoint that checks user credentials and issues a Laravel
  Sanctum personal access token.
- Authenticated-user endpoint.
- Workout retrieval and create, update, and delete operations.
- Booking retrieval and creation operations.
- JSON responses that can be consumed by Postman or a future mobile
  application.
Note: API permissions and ownership checks are part of the ongoing
security review. See Security Notes before using the
API outside a local development environment.
User Roles
Administrator
The administrator role is intended for users who manage the fitness
business. Depending on the route and authorization rules, administrator
functions include managing workouts and viewing system information.
Client
The client role is intended for ordinary users of the fitness service.
Clients should be able to browse available workouts and create and view
their own bookings.

A role stored in the database does not, by itself, protect a route.
Every sensitive web and API operation must enforce authorization on the
server.
Technology Stack
  Technology                      Purpose
  PHP 8.2 or compatible version   Backend programming language
Laravel 12                      Application framework
SQLite (development setup)      Relational database
Laravel Sanctum                 API token authentication
Blade                           Server-rendered web pages
HTML, CSS, JavaScript           Frontend presentation and interaction
Vite                            Frontend asset development and build
Postman                         API request testing
Composer                        PHP dependency management
npm                             Frontend dependency management

The project was developed with PHP 8.2.12 and Laravel 12.77.0. Other
compatible versions may work, but have not necessarily been tested.
Application Architecture
At a high level, requests follow these paths:
Browser
   |
   v
Laravel web routes
   |
   v
Middleware / Controllers
   |
   v
Models
   |
   v
Database
   |
   v
Blade HTML response
API requests follow a similar backend path, but return JSON:
Mobile app / Postman / External client
   |
   v
Laravel API routes
   |
   v
Authentication and authorization
   |
   v
API Controllers
   |
   v
Models
   |
   v
Database
   |
   v
JSON response
The mobile application does not connect directly to the database. It
communicates with the Laravel API, which is responsible for
authentication, validation, authorization, and data access.
Database Structure
The main application entities include the following tables.
Users
Stores account information, including:
- id
- name
- email
- password
- role
The role is used to distinguish administrators from clients.
Workouts
Stores workout information, including:
- id
- user_id
- title
- description
- price
- image
- video
- video_url
The user_id field identifies the user associated with creating the
workout.
Bookings
Stores booking information, including:
- id
- user_id
- workout_id
- booking_date
- status
A booking belongs to a user and a workout. These relationships allow the
application to associate a booking with the client who made it and the
workout selected.
Sanctum personal access tokens
Laravel Sanctum uses the personal_access_tokens table to store hashed
representations and metadata for personal access tokens.

Database tables are created through Laravel migrations.
Requirements
Before installing the project, make sure you have:
- PHP 8.2 or a Laravel 12-compatible PHP version.
- Composer.
- Node.js and npm.
- Git.
- SQLite enabled in PHP, or another database supported by Laravel
  after configuration.
- A local PHP development environment such as XAMPP, if preferred.
Installation
1. Clone the repository
Replace the example URL with the actual GitHub repository URL after
publishing:
git clone https://github.com/isaumar27-ctrl/Fitness_System.git
cd Fitness_System
If the repository is given a different name on GitHub, use that
repository URL and folder name.
2. Install PHP dependencies
composer install
3. Install frontend dependencies
npm install
4. Create the environment file
On Windows PowerShell:
Copy-Item .env.example .env
On macOS or Linux:
cp .env.example .env
5. Generate the application key
php artisan key:generate
6. Configure SQLite
In .env, configure the database connection:
DB_CONNECTION=sqlite
Create the SQLite database file if it does not already exist.

On Windows PowerShell:
New-Item -ItemType File -Path database/database.sqlite -Force
On macOS or Linux:
touch database/database.sqlite
Then run the migrations:
php artisan migrate
If you choose to use MySQL or another supported database, update the
database settings in .env and create the database before running
migrations.
7. Create the public storage link
php artisan storage:link
This allows files stored on Laravel's public disk to be served through
the public storage path.
8. Build frontend assets
For a production-style build:
npm run build
For frontend development with Vite:
npm run dev
9. Start the Laravel development server
In a separate terminal:
php artisan serve
Open the local URL displayed by Artisan, commonly:
http://127.0.0.1:8000
You may need to create an administrator account through the
application's supported registration or administrative process. Do not
publish default credentials or real user passwords.
Configuration
The .env file contains environment-specific configuration, such as:
- Application environment and URL.
- Database connection.
- Mail settings.
- Cache and session settings.
- Other service credentials.
Never commit .env or real secrets to GitHub. The repository should
contain .env.example with placeholder values only.

For local development, set an appropriate application URL and database
configuration in .env.
Running the Application
Common development commands:
# Start Laravel
php artisan serve

# Run database migrations
php artisan migrate

# Build frontend assets
npm run build

# Run Vite in development mode
npm run dev

# List registered routes
php artisan route:list

# Clear Laravel's cached configuration and routes
php artisan optimize:clear
API Overview
The API is intended to be accessed through URLs prefixed with /api.

The initial API routes developed for this project include:

  Method   Endpoint               Purpose
  POST     /api/login           Verify credentials and issue an API token
GET      /api/user            Return the authenticated user
GET      /api/workouts        Retrieve workouts
POST     /api/workouts        Create a workout
PUT      /api/workouts/{id}   Update a workout
DELETE   /api/workouts/{id}   Delete a workout
GET      /api/bookings        Retrieve bookings
POST     /api/bookings        Create a booking

The exact middleware and authorization rules must be confirmed against
the current routes/api.php file. Do not assume that an endpoint is
protected merely because it is listed here.
HTTP methods
- GET retrieves information.
- POST submits information to create a resource or perform an
  operation.
- PUT updates an existing resource.
- DELETE removes a resource.
API responses are JSON. The exact response fields depend on the
controller implementation.
API Authentication
The API uses Laravel Sanctum personal access tokens.

The general login flow is:
1. A client sends an email address and password to POST /api/login
   over HTTPS.
2. Laravel validates the submitted fields.
3. The application finds the user and verifies the submitted password
   against the stored password hash.
4. Sanctum creates a personal access token for the user.
5. The API returns the token to the client.
6. The client sends the token with later protected requests using the
   HTTP Authorization header.
Example header:
Authorization: Bearer YOUR_API_TOKEN
Accept: application/json
The token is a secret credential. Store it securely in a mobile
application's secure storage, never expose it in source control, and
revoke it when it is no longer needed.

The API login endpoint should be protected by rate limiting. Production
deployments should use HTTPS.
Testing with Postman
Postman can be used to test the API before a mobile application is
connected.

A typical local testing sequence is:
1. Start the Laravel server.
2. Send a POST request to /api/login with the required email and
   password fields.
3. Copy the returned token.
4. For protected requests, select Authorization → Bearer Token in
   Postman and paste the token.
5. Set Accept: application/json.
6. Test the workout and booking endpoints using the HTTP methods shown
   in the API overview.
7. Check both successful responses and expected error responses.
Example login request body:
{
  "email": "your-account@example.com",
  "password": "your-password"
}
Use your own local test account. Do not place real passwords or live
tokens in screenshots, documentation, issue reports, or Git commits.
Security Notes
Security is an ongoing part of this project's development. Before
deploying the application or making the API available publicly, review
and verify all of the following:
- Require authentication for every endpoint that exposes private
  information or changes data.
- Enforce administrator permissions on administrative operations.
- Enforce client permissions and booking ownership on every booking
  operation.
- Ensure clients cannot update or delete another user's records by
  changing an ID.
- Validate all incoming data and use explicit allowed fields when
  creating or updating models.
- Avoid mass-assigning untrusted request data.
- Apply rate limiting to login and other sensitive endpoints.
- Use HTTPS in deployed environments.
- Keep application keys, database credentials, API tokens, and .env
  files private.
- Configure production settings with APP_DEBUG=false.
- Review file-upload validation, storage permissions, file size
  limits, and allowed file types.
- Return only the user information needed by the client.
- Test unauthorized and forbidden requests, not only successful
  requests.
This README describes the intended API capabilities; it is not a
certification that every listed security control has already been
implemented.
Project Structure
A simplified view of the important Laravel directories:
Fitness_System/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/
│   │   │       ├── AuthController.php
│   │   │       ├── WorkoutController.php
│   │   │       └── BookingController.php
│   │   └── Middleware/
│   └── Models/
│       ├── User.php
│       ├── Workout.php
│       └── Booking.php
├── database/
│   ├── migrations/
│   └── database.sqlite
├── resources/
│   └── views/
├── routes/
│   ├── api.php
│   ├── auth.php
│   └── web.php
├── public/
├── storage/
├── .env.example
├── composer.json
├── package.json
└── README.md
This is a simplified guide to the main project files; your local project
may contain additional Laravel files and directories.
Development Roadmap
Planned improvements include:
- Complete API route and controller security review.
- Consistent validation and JSON error responses.
- Complete admin/client authorization for API operations.
- Record ownership enforcement for bookings and other user-owned data.
- Review Sanctum token expiration and revocation practices.
- Further Postman testing of successful, unauthorized, and invalid
  requests.
- Connect an Android or iOS application to the Laravel API.
- Improve automated tests and project documentation.
Contributing
Contributions, suggestions, and bug reports are welcome.

If you would like to contribute:
1. Fork the repository.
2. Create a branch for your change.
3. Make and test your changes.
4. Submit a pull request describing what you changed.
Please do not include secrets, real user data, or production credentials
in contributions.
License
This project is licensed under the MIT License. See the
LICENSE file for the full license text.
Author
Issa Olupot

GitHub: isaumar27-ctrl

If you find this project useful for learning Laravel development, API
design, or fitness management workflows, feel free to explore the code
and share constructive feedbacks