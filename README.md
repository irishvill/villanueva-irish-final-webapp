# 🧩 Employee Training Management System (ETMS)

## 📘 Project Overview
The **Employee Training Management System (ETMS)** is a web-based platform designed to automate and manage employee training processes. It allows administrators to schedule training sessions, manage employees and trainers, record attendance, and generate analytical reports. Meanwhile, employees can view assigned trainings, track progress, and monitor attendance. The system ensures efficient training operations and data-driven decision-making for human resource management.

---

## 🚀 Features Implemented
### 👨‍💼 Admin Features
- Secure login and authentication  
- Manage employees, trainers, and courses (Add/Edit/Delete)  
- Assign training sessions and set schedules  
- Record attendance (Present, Late, Absent)  
- Generate analytical reports and dashboard visualizations  
- View enrollment per course, attendance summary, and completion rate  

### 👩‍🏫 Trainer Features
- View assigned sessions  
- Record attendance and monitor trainee performance  

### 👷 Employee Features
- Login and access personalized dashboard  
- View assigned trainings and attendance records  
- Track progress and completion status  

---
🗂️ Database Structure
Table Name	           Description
users	               Stores login credentials and user roles (admin, trainer, employee)
admin_info	           Stores admin personal details
trainer_info	       Contains trainer information
employee_info	       Contains employee details such as department and position
courses	               Stores course titles, duration, and descriptions
training_sessions      Contains training session schedules, trainers, and assigned employees
enrollments	           Tracks which employees are enrolled in which training sessions
attendance	           Records attendance per session (Present, Late, Absent)
employee_progress	   Tracks completion rate of each employee
reports	               Stores generated summaries and analytics data

💻 PHP Functions and Their Purposes
Function	           Purpose
addEmployee()	       Adds new employee record
editEmployee()	       Updates employee details
deleteEmployee()       Removes an employee record
addCourse()	           Adds new course information
scheduleSession()      Assigns sessions and trainers
recordAttendance()	   Marks attendance per session
generateReport()	   Produces analytical summaries and charts
loginUser()	           Authenticates users based on credentials
logoutUser()	       Logs out and ends user session

🌐 API Endpoints and Descriptions
Endpoint	          Method	      Description
/api/login	          POST	          Authenticates user credentials
/api/employees	      GET	          Retrieves list of all employees
/api/employees/{id}	  GET	          Retrieves a single employee by ID
/api/employees	      POST	          Adds a new employee record
/api/sessions	      GET	          Lists all scheduled training sessions
/api/attendance	      POST	          Records employee attendance
/api/reports	      GET	          Generates training performance reports
