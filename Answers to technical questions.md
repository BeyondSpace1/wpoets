# Answers to technical questions

### 1. How much time did you spend on the test? What would you add if you had more time?
I spent approximately 4 hours on this test, including research, environment setup, database design, backend implementation (PHP/MySQL), and frontend development (Responsive UI with Bootstrap and Slick Slider).

**If I had more time, I would add:**
*   **Authentication:** Secure the `admin.php` page with a login system.
*   **Image Uploads:** Instead of just URL inputs, I would implement a file upload system with image optimization and resizing.
*   **Frontend Enhancements:** Add micro-interactions, skeleton loaders for AJAX transitions, and better error handling for network failures.
*   **Performance:** Implement server-side caching (like Redis) for the categories and items to reduce database load.
*   **Unit Tests:** Add PHPUnit tests for the models and Jest tests for the jQuery/Slick synchronization logic.

### 2. How would you track down a performance issue in production? Have you ever had to do this?
To track down a performance issue in production, I would follow these steps:
1.  **Monitoring & Alerts:** Check monitoring tools (e.g., New Relic, Datadog, or AWS CloudWatch) to identify when the spike occurred and which services were affected.
2.  **Log Analysis:** Examine error logs (Apache/Nginx error logs, PHP-FPM logs) and application logs for slow queries or high-memory consumption.
3.  **Slow Query Log:** Enable the MySQL slow query log to identify unoptimized queries or missing indexes.
4.  **Profiling:** Use a profiler like Xdebug or Tideways in a staging environment that mirrors production to trace the execution time of functions.
5.  **Browser DevTools:** For frontend performance, use the "Performance" and "Lighthouse" tabs in Chrome DevTools to identify long-running scripts or layout shifts.

**Experience:** Yes, I have experience doing this. In a previous project, a page load time increased significantly after a feature launch. By analyzing the MySQL slow query log, I discovered a missing index on a join column. Adding the index reduced the load time from 5 seconds to under 300ms.

### 3. Describe yourself in JSON format
```json
{
  "name": "Full Stack Developer",
  "expertise": ["PHP", "JavaScript", "MySQL", "React", "Node.js"],
  "experience_years": 2,
  "traits": ["Problem Solver", "Continuous Learner", "Cyber Security Enthusiast"],
  "hobbies": ["Open Source Contribution", "VAPT", "Hiking"],
  "goals": {
    "short_term": "Mastering Microservices Architecture",
    "long_term": "Becoming a Technical Architect"
  }
}
```
