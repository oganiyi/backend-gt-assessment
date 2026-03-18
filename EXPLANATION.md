# Task Management API – Explanation

## Approach to Implementation

I approached this task by first breaking down the requirements into three main parts:

1. Data structure (Tasks and relationships with users)
2. Business rules (who can do what)
3. API endpoints and validation

I started by designing the database schema for tasks, making sure it captures all required fields such as title, priority, status, assignedTo, and assignedBy. After that, I implemented the core logic in layers to keep things organized and maintainable.

From there, I built the API endpoints incrementally:
- First, task creation
- Then listing (with optional filtering)
- Then updates and status changes
- Finally, unassigning and deleting

At each step, I ensured validation and authorization rules were enforced properly.

---

## Why I Structured the Code This Way

I used a layered structure to keep responsibilities clearly separated:

- **Controllers**: Handle HTTP requests and responses only
- **Form Requests**: Handle validation cleanly
- **Service Layer**: Contains business logic (authorization rules, updates, etc.)
- **Resources**: Standardize API responses
- **Enums**: Ensure consistency for status and priority values

This structure makes the code:
- Easier to read
- Easier to test
- Easier to extend in the future

For example, instead of putting authorization checks inside controllers, I placed them in a service class so the logic stays reusable and clean.

---

## Assumptions Made

- The authenticated user ID is provided via the `x-user-id` header
- Users already exist in the system (Created 2 default users with seeder)
- Task priority values are predefined (low, medium, high)
- Status values are predefined (pending, in-progress, completed)
- A task can exist without an assignee after being unassigned
- Assigners can assign task to themselves
- No role system (e.g., admin) was required

---

## What I Would Improve With More Time

If I had more time, I would:

- Replace manual authorization checks with **Laravel Policies**
- Add **feature tests** for all endpoints
- Implement **authentication (Laravel Sanctum or Passport)**
- Add **API versioning** (e.g., `/api/v1`)
- Add API documentation using sribe or swagger
- Introduce **DTOs or Data Objects** for stricter typing
- Improve filtering (e.g., pagination, sorting, search)
- Add logging and monitoring for better debugging in production

---

## Tools and AI Assistance

I used the **Copilot Chat extension in VS Code** to assist with some boilerplate code and suggestions during development. 

However, the architecture decisions, business logic, and overall structure were carefully reviewed and adjusted to ensure they align with best practices.