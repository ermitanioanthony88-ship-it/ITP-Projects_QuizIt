QUIZIT - BASIC PHP PROTOTYPE

REQUIREMENTS
- XAMPP with Apache and PHP
- No MySQL database is used.
- JSON stores accounts, quizzes, and questions in database/json/.
- CSV stores role-specific account records and submitted quiz results in database/csv/.
- Teacher and student accounts have separate registration and login pages.

SETUP
1. Extract the QuizIt folder into C:\xampp\htdocs\
2. Start Apache in the XAMPP Control Panel.
3. Open http://localhost/QuizIt/ in your browser.
4. Register a teacher account and a student account.
5. Sign in as teacher, create a quiz, and add questions.
6. Copy the Quiz ID shown on the teacher dashboard.
7. Sign in as student, enter the Quiz ID, take the quiz, and submit.
8. Sign in as teacher to view and export results.

IMPORTANT
- This is a classroom prototype, not a production-ready system.
- Keep the database folder protected from direct browser access.
- Back up JSON and CSV files before testing.
- The sample does not yet include quiz editing/deletion, quiz deadlines,
  one-attempt enforcement, or assignment of quizzes to specific sections.
