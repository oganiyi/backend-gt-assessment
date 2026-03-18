# Task 1 – API Reasoning

## 1. Validation

Before creating an order, both **data validation** and **business logic validation** need to be checked.

### Data Validation
First, we need to ensure the request is properly structured:

- `userId` must be present and should be a valid integer.
- `items` must be present and should be an array with at least 1 item.
- Each item in the `items` array must contain:
  - `productId` (required, integer)
  - `quantity` (required, integer, greater than 0)

This ensures the API is receiving the correct format and avoids breaking the system.

### Business Logic Validation
After confirming the structure, we validate real-world logic:

- The user must exist in the database.
- Each product must exist.
- The requested quantity must be available in stock.
- The user should be allowed to place orders (e.g., not banned or restricted).
- The `items` array should not be empty.

These checks ensure the request makes sense from a business perspective, not just technically.

---

## 2. Possible Errors

Some common errors that could occur when processing the request:

- **Invalid user** – The `userId` does not exist.
- **Product not found** – The `productId` does not exist.
- **Insufficient stock** – The requested quantity exceeds available stock.
- **Invalid request structure** – Missing or incorrect fields (e.g., no `items` or invalid data types).
- **Empty items array** – The order contains no products.
- **Invalid quantity** – Quantity is zero, negative, or not a number.
- **Database failure** – Something goes wrong while saving the order.

---

## 3. HTTP Responses

### Successful order creation
- **Status Code:** `201 Created`  
- **Reason:** A new resource (order) has been successfully created.

### Invalid request body
- **Status Code:** `422 Unprocessable Entity`  
- **Reason:** The request was understood, but the data provided is invalid (e.g., missing fields, wrong data types).

### Product not found
- **Status Code:** `404 Not Found`  
- **Reason:** The requested resource (product) does not exist.

### Server error
- **Status Code:** `500 Internal Server Error`  
- **Reason:** Something unexpected went wrong on the server side (e.g., database crash, unhandled exception).

---

## Summary

The API should first validate the **structure of the request**, then check **business rules**, and return **clear HTTP status codes** to ensure predictable behavior for clients.