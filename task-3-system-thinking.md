# Task 3 – System Thinking

## 1. Scaling

If this API starts receiving thousands of requests per minute, a few problems are likely to show up:

- **Database bottlenecks** – Too many queries at once (especially writes like creating tasks or orders) can slow the system down or even cause timeouts.
- **Server resource exhaustion** – High traffic can consume CPU and memory quickly, leading to slow responses or crashes.
- **Race conditions or data inconsistencies** – Two requests updating the same record simultaneously could lead to incorrect data.
- **Increased response times** – Users may experience delays because the system cannot process requests fast enough.

---

## 2. Performance Improvements

Several techniques can help improve performance under high load:

- **Caching** – Frequently accessed data (like product details) can be stored in memory using tools like Redis, reducing repeated database queries.
- **Database optimization** – Add indexes, optimize queries, and avoid unnecessary queries (e.g., N+1 problems).
- **Queueing heavy tasks** – Instead of processing everything immediately, some operations (like sending notifications) can be handled in the background.
- **Load balancing** – Distribute traffic across multiple servers so no single server is overwhelmed.
- **Horizontal scaling** – Add more servers to handle increased load over time.

---

## 3. Production Monitoring

To ensure the API is healthy in production, monitor key metrics:

- **Response time** – Shows how fast the API responds. Slow responses indicate performance issues.
- **Error rate** – Tracks how often requests fail (e.g., 4xx or 5xx errors).
- **CPU and memory usage** – Detects when servers are under heavy load.
- **Database performance** – Includes query execution time, slow queries, and connection usage.
- **Request throughput** – Number of requests per second or minute, useful for understanding traffic patterns.

---

## Summary

As traffic grows, the main challenges are **performance, reliability, and data consistency**.  
The solution is to combine **optimization (caching, indexing)** with **scaling strategies (queues, load balancing, horizontal scaling)** and **continuous monitoring** to maintain a stable and responsive system.