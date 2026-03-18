# Task Management API Setup and Usage

## Clone the repository
git clone <your-repo-url>


## Move to project directory
cd task-2-api-implementation

## Install dependencies
composer install

## Copy the environment file
cp .env.example .env

## Generate the application key
php artisan key:generate

## Run migrations
php artisan migrate

## Seed the database with initial users
php artisan db:seed

## Start the development server
php artisan serve

## The API will be available at:
## http://127.0.0.1:8000/api

## 🔐 Authentication
## This project uses a simple header-based approach:
## x-user-id: 1
## Required for all protected endpoints (create, update, delete, unassign, update status)

## 📌 API Endpoints & Example Requests

## 1. Create Task (Only Assigner)
## POST /tasks
## {
##   "title": "Finish report",
##   "priority": "high",
##   "assigned_to": 2
## }

## 2. Get All Tasks (Public)
## GET /tasks
## Optional query parameters:
## /tasks?assignedTo=2&status=pending

## 3. Update Task (Only Assigner)
## PATCH /tasks/{id}
## {
##   "title": "Updated title",
##   "priority": "medium"
## }

## 4. Update Task Status (Only Assignee)
## PATCH /tasks/{id}/status
## {
##   "status": "completed"
## }

## 5. Unassign Task (Only Assigner)
## PATCH /tasks/{id}/unassign

## 6. Delete Task (Only Assigner)
## DELETE /tasks/{id}

## 🧪 Example Headers
## x-user-id: 1
## Content-Type: application/json
## Accept: application/json

## ✅ Business Rules
## - The assigner can:
##   - Update task details
##   - Delete the task
##   - Unassign the task
## - The assignee can:
##   - Only update the task status

## 💡 Notes
## - Layered structure: Controllers -> Form Requests -> Service Layer -> Resources
## - Enums used for task status and priority
## - Authorization enforced in service layer
## - Assumptions:
##     * x-user-id header provides authenticated user
##     * No admin role system
##     * Tasks can exist unassigned
## - Tools used: Copilot Chat extension in VS Code (for boilerplate)