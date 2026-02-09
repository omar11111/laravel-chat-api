💬 Chat API System (Laravel & JWT)

A robust, real-time Chat API built with Laravel 10. This project follows the Service Pattern and uses Traits for standardized API responses, ensuring clean, maintainable, and scalable code.
🚀 Features

    Secure Authentication: Fully implemented JWT-based Auth (Login/Register/Logout).

    Clean Architecture: Business logic is decoupled from Controllers using the Service Layer.

    Strict Validation: Data integrity is handled via specialized FormRequests.

    Standardized API Responses: A unified JSON structure (status, message, data) across all endpoints using a custom ApiResponse Trait.

    Real-time Capabilities: Broadcasting events for sending messages (MessageSent) and updating read status (MessageRead).

    Automated Testing: High reliability with comprehensive Feature Tests.

🛠️ Tech Stack

    Framework: Laravel 11

    Authentication: tymon/jwt-auth

    Real-time: Laravel Echo & Pusher/Soketi

    Database: MySQL / PostgreSQL

📖 API Endpoints
1. Authentication
Method	Route	Description	Auth Required
POST	/api/register	Register a new user	No
POST	/api/login	Login and receive JWT Token	No
POST	/api/logout	Revoke token and logout	Yes
2. Chat Operations
Method	Route	Description	Auth Required
POST	/api/chat/send	Send a new message	Yes
GET	/api/chat/messages/{receiverId}	Get conversation history (Paginated)	Yes
PATCH	/api/chat/read/{messageId}	Mark a specific message as read	Yes
🧪 Testing & Quality Assurance

Run the following command to execute the feature tests:
Bash

php artisan test --filter ChatTest

📬 Postman Collection

The project includes a Postman collection in the /docs folder.

    Automated Script: The Login and Register requests include a test script that automatically updates the {{token}} environment variable for all subsequent requests.

⚙️ Installation & Setup

    Clone the project: git clone <repo-url>

    Install dependencies: composer install

    Environment Setup:

        cp .env.example .env

        Configure your database in .env

    Generate Keys:

        php artisan key:generate

        php artisan jwt:secret

    Database Migration & Seeding:

        Run the following to set up tables and seed dummy users:
    Bash

    php artisan migrate --seed

    Run Server: php artisan serve
