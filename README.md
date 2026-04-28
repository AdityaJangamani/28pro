# AI-Driven Intelligent Employee Remuneration & Attrition Prediction System

A complete full-stack project building a unified HR administration dashboard powered by open-source Python machine learning models (scikit-learn). 
It features prediction hubs for salary recommendation, attrition probability, promotional readiness, and productivity scoring.

## Tech Stack
- **Frontend:** HTML5, Vanilla CSS3 (Custom Glassmorphism Dark Mode)
- **Backend:** PHP 8+
- **AI/ML Engine:** Python 3.x, Flask, scikit-learn
- **Database:** MySQL
- **Server:** XAMPP (Localhost)

## Features Included
- ✅ Employee Attrition Prediction (Logistic Regression)

- ✅ Salary Prediction (Linear Regression)
- ✅ Employee Promotion Prediction (Random Forest)
- ✅ Productivity Analysis (Performance Score Model)
- ✅ Employee Management CRUD
- ✅ Automatically generated AI Reports and matrices
- ✅ Beautiful Analytics UI dashboard 

## Installation & Setup Instructions

### 1. Database Setup
1. Start **XAMPP** (Apache & MySQL).
2. Open phpMyAdmin (`http://localhost/phpmyadmin`).
3. Create a database manually or simply import the `database/schema.sql` file.
   *Note: Finding `schema.sql` in the `database/` folder and importing it will automatically create the `hr_ai_system` and its tables, plus default admin login.*

### 2. Python AI Engine Setup
1. Open a terminal and navigate to the project's `python/` folder:
   ```bash
   cd path/to/project/python
   ```
2. Create and activate a virtual environment (optional but recommended):
   ```bash
   python -m venv venv
   source venv/Scripts/activate # On Windows
   ```
3. Install required open source libraries:
   ```bash
   pip install -r requirements.txt
   ```
4. Generate the synthetic HR datatset and train the Machine Learning Models:
   ```bash
   python train_models.py
   ```
   *This command will create the models in the `models/` directory.*
5. Start the Flask API:
   ```bash
   python app.py
   ```
   *The Flask API is now running locally on `http://localhost:5000` waiting for PHP requests.*

### 3. Run the Web Application
1. Place the entire project folder inside XAMPP's `htdocs/` folder (e.g., `C:/xampp/htdocs/6th_project`).
2. Open your web browser.
3. Access the dashboard from: `http://localhost/6th_project/`

### 4. Admin Credentials
- **Username:** `admin`
- **Password:** `admin123`

Enjoy using the AI Predictive Model Dashboard!
