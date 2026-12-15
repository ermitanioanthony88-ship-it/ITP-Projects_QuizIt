# QuizIt — UI Design and Additional Components

> **Purpose:** This document describes the visual design, page layout, additional components, and simple security/validation rules for the QuizIt PHP prototype.
>
> **Implementation approach:** Beginner-friendly procedural PHP, HTML forms, basic CSS, basic JavaScript, JSON files for accounts/quizzes/questions, CSV for results, and PHP sessions. No classes, frameworks, or SQL are required.

---

## 1. Brand and visual reference

### QuizIt logo

![QuizIt logo](assets/quizit-logo.webp)

Use the attached QuizIt logo in the landing page, login pages, registration pages, and optionally the dashboard header. Keep its proportions; do not stretch it. Use a transparent or dark background where the logo has the best contrast.

### Reference layout

![Quiz maker interface reference](assets/quiz-maker-reference.webp)

Use the reference as inspiration for the quiz-building workspace:
- A clear left-side brand/introduction area on the landing page.
- A large, bright quiz workspace on the right.
- Simple top navigation for Quiz, Settings, and Results where appropriate.
- Questions displayed as separate cards.
- Answer choices listed beneath each question.
- Clear buttons for adding questions, previewing, saving, and publishing.

Do not copy the reference website's branding. Keep QuizIt's own logo and colors.

---

## 2. Design direction

**Style:** Clean, modern, simple, and student-friendly.

**Suggested colors**
- Deep navy: `#071A52` — main brand/background color.
- Blue: `#1769E0` — primary buttons and links.
- Teal: `#08A6AD` — accent color inspired by the logo.
- White: `#FFFFFF` — cards and form surfaces.
- Light gray: `#F3F5F9` — page background.
- Dark text: `#202938` — headings and body text.
- Red: `#D93025` — validation and error messages.
- Green: `#18864B` — success and published status.

Use color consistently. Do not use too many gradients or animations. Prioritize readable labels, spacing, and buttons.

**Typography:** Arial or another simple sans-serif font. Use bold headings and normal-weight body text.

**Layout principles**
1. Keep forms centered and not too wide.
2. Use a consistent header and navigation.
3. Put each quiz question inside its own card.
4. Make primary actions visually obvious.
5. Display errors beside or above the relevant form.
6. Make pages usable on laptop and mobile widths.

---

## 3. Main navigation and page structure

### Landing page — `index.php`

- QuizIt logo and name.
- Short description: “Create quizzes. Share a Quiz ID. Review student results.”
- Two main choices:
  - Teacher
  - Student
- Each choice links to its own login page.
- Links to the matching registration page.

### Teacher pages

| Page | Main content and actions |
|---|---|
| `teacher/dashboard.php` | Welcome message, Create Quiz button, quiz list, status and question count. |
| `teacher/create_quiz.php` | Quiz title, subject, optional instructions, assigned section (if used), and expected number of questions. |
| `teacher/encode_questions.php` | Add question text, choices, correct answer, and optional explanation. |
| `teacher/review_questions.php` | Preview all questions and answers; edit or delete an individual question. |
| `teacher/manage_quiz.php` | View draft/published quizzes, open, edit, publish, archive or delete. |
| `teacher/view_results.php` | Student name, section, quiz, score, total, date; filter by quiz or section. |
| `teacher/export_results.php` | Download the teacher's quiz results as CSV. |

### Student pages

| Page | Main content and actions |
|---|---|
| `student/dashboard.php` | Welcome message, section, Enter Quiz ID, recent results. |
| `student/enter_quiz_id.php` | Form to enter the Quiz ID supplied by the teacher. |
| `student/quiz_details.php` | Quiz title, subject, instructions and number of questions before starting. |
| `student/take_quiz.php` | Questions and multiple-choice answers. |
| `student/submit_quiz.php` | Validate and check submitted answers, calculate score, save result. |
| `student/quiz_results.php` | Show the student's score and submission date. |

### Login and registration pages

Keep teacher and student entry points separate:

- `registration/teacher_register.php`
- `registration/student_register.php`
- `sign_in/teacher_login.php`
- `sign_in/student_login.php`
- `sign_in/logout.php`

Both account types may still be stored in one `accounts.json` file. Store a `role` value (`teacher` or `student`) and check it on every protected page.

---

## 4. Teacher quiz creation design

### Create Quiz form

Required fields:
1. Quiz title.
2. Subject (dropdown).
3. Number of questions.
4. Optional instructions.

Optional field:
- Assigned section, if the teacher wants to limit access to one section.

Suggested subject options:
- Computer Programming
- Networking
- Database Management
- Web Development
- Computer Systems Servicing
- Other

When **Other** is selected, show a text field for the subject name.

### Number of questions

The teacher enters the planned number of questions before encoding. Save this value as `question_count` in `quizzes.json`.

Example quiz record:

```json
{
  "quiz_id": "QZ-1024",
  "teacher_id": "teacher_001",
  "title": "Introduction to Networking",
  "subject": "Networking",
  "question_count": 10,
  "instructions": "Read each question carefully.",
  "status": "draft"
}
```

The teacher should not publish the quiz until the number of saved questions matches `question_count`.

### Question entry card

Each question card should contain:
- Question number.
- Question text.
- Choice A.
- Choice B.
- Choice C.
- Choice D.
- Correct answer dropdown or radio buttons.
- Optional explanation.
- Save Question button.

Keep the correct answer in the protected JSON data. Do not send it to the student's browser before submission.

### Review questions page

Display each question with all four choices. Mark the correct answer clearly for the teacher. Provide:
- Edit
- Delete
- Add another question
- Back to quiz
- Publish Quiz

Before publishing, check:
- Question count matches the planned count.
- No question text is blank.
- All required choices are filled.
- A valid correct answer is selected.
- No duplicate or empty question records are included.

---

## 5. Student quiz design

Before starting, show:
- Quiz title.
- Subject.
- Teacher's instructions.
- Number of questions.
- Start Quiz button.

During the quiz:
- Show one question card after another.
- Use radio buttons for multiple-choice answers.
- Clearly number each question.
- Require an answer for each question if the quiz rules require all questions to be answered.
- Show a confirmation prompt before final submission.

After submission:
- Calculate the score on the PHP server.
- Save the result to CSV.
- Display the score and total number of questions.

Do not put correct answers in hidden HTML fields or JavaScript. Students can inspect browser source and scripts.

---

## 6. Additional Components

These are optional components that improve usability without requiring advanced programming.

| Component | Where to use it | Simple behavior |
|---|---|---|
| Password show/hide eye icon | Teacher/student login and registration | JavaScript changes password input type between `password` and `text`. |
| Confirm password | Registration | PHP checks that password and confirmation match. |
| Subject dropdown | Create Quiz | Teacher selects a subject; “Other” reveals a text input. |
| Question counter | Encode Questions | Shows saved questions compared with planned question count. |
| Question preview | Review Questions | Displays question and choices as students will see them. |
| Edit question | Review Questions | Loads an existing question into an HTML form and saves changes to JSON. |
| Delete question | Review Questions | Removes only the selected question after confirmation. |
| Draft/Published label | Teacher dashboard | Shows whether students can access the quiz. |
| Publish confirmation | Teacher quiz page | Confirms the quiz is ready before making it available. |
| Delete quiz confirmation | Manage Quiz | Warns that quiz questions and associated results will also be deleted. |
| Flash messages | All forms | PHP session displays one-time success or error messages after redirect. |
| Section filter | Teacher results | Filters CSV result rows by section. |
| Search quiz | Teacher dashboard | Basic search by title or subject. |
| Copy Quiz ID | Teacher quiz page | JavaScript copies the displayed Quiz ID to clipboard. |
| Empty-state message | Dashboards and lists | Shows a helpful message when no quizzes or results exist. |

### Password eye icon

Use a button next to the password input. The button should have `type="button"` so it does not submit the form.

Example HTML:

```html
<div class="password-field">
    <input type="password" id="password" name="password" required>
    <button type="button" onclick="togglePassword('password', this)"
            aria-label="Show password">
        Show
    </button>
</div>
```

Example JavaScript (`style/js/script.js`):

```javascript
function togglePassword(inputId, button) {
    const passwordInput = document.getElementById(inputId);

    if (passwordInput.type === "password") {
        passwordInput.type = "text";
        button.textContent = "Hide";
        button.setAttribute("aria-label", "Hide password");
    } else {
        passwordInput.type = "password";
        button.textContent = "Show";
        button.setAttribute("aria-label", "Show password");
    }
}
```

Use the same function for confirmation password by giving that input a different ID:

```html
<input type="password" id="confirm_password" name="confirm_password">
<button type="button"
        onclick="togglePassword('confirm_password', this)">
    Show
</button>
```

The words “Show” and “Hide” can later be replaced with eye and eye-slash icons. The button must remain keyboard-accessible.

---

## 7. Simple but important security and validation rules

Security should be handled mainly in PHP. JavaScript validation is only for convenience and can be bypassed.

### A. Registration validation

Use a user-defined function such as `validateRegistration()` to check:
- Required fields are not empty.
- Email format is valid using `filter_var()`.
- Password meets the chosen minimum length.
- Password and confirmation match.
- Role is one of the allowed values.
- Email is not already registered.
- Student section is supplied if required.

Store passwords using `password_hash($password, PASSWORD_DEFAULT)`. Never save plain-text passwords.

### B. Login validation

- Check required fields.
- Find the account by email.
- Verify the password with `password_verify()`.
- Check that the account role matches the login page.
- Regenerate the session ID after successful login using `session_regenerate_id(true)`.

### C. Page access protection

At the top of every protected teacher page:
- Start the session.
- Check that the user is logged in.
- Check that the role is `teacher`.
- Check that the teacher owns the quiz before editing or deleting it.

Do the equivalent for student pages.

Hiding a link or button is not security. PHP must check access again when the page or action is requested.

### D. Form request protection

For forms that create, edit, publish, or delete data:
- Accept changes only through `POST`.
- Use a session CSRF token.
- Compare the submitted token with the session token using `hash_equals()`.
- Reject the request if the token is missing or incorrect.

### E. Input handling

- Use `trim()` for text input.
- Use `filter_var()` for email validation.
- Use `filter_input()` where suitable.
- Use `htmlspecialchars()` when displaying user-entered text in HTML.
- Check IDs and values against the actual JSON records.
- Do not trust hidden form fields for ownership, role, score, or correct answers.

### F. JSON and CSV file handling

- Keep JSON and CSV files outside public access where possible. If they remain under the project folder, deny direct HTTP access using Apache configuration.
- Check that files can be read and written.
- Use `json_decode(..., true)` and check for invalid JSON.
- Use `LOCK_EX` when writing JSON.
- Use file locking when appending CSV results.
- Do not let a user choose an arbitrary file path.
- Escape values appropriately when displaying CSV data in HTML.
- Consider CSV formula injection when exporting user-controlled text (for example, values beginning with `=`, `+`, `-`, or `@`).

### G. Quiz submission validation

On the server:
- Confirm the quiz exists and is published.
- Confirm the student is allowed to take it.
- Confirm the question IDs belong to that quiz.
- Check that submitted answers are valid choices.
- Calculate the score using the saved correct answers, not values submitted by the browser.
- Prevent repeated submissions if the prototype's rules allow only one attempt.
- Save the result only after all checks pass.

### H. Safe quiz deletion

- Use POST, not a delete link using GET.
- Verify the logged-in teacher owns the quiz.
- Ask for confirmation in the interface.
- Remove matching quiz questions.
- Remove or archive related CSV results according to the project's deletion policy.
- Save updated files and show a session message.

For a classroom prototype, explain that file-based JSON/CSV storage is suitable for demonstration but is not as reliable as a database for many simultaneous users. Back up files before testing.

---

## 8. Recommended folder structure

```text
QuizIt/
│
├── database/
│   ├── json/
│   │   ├── accounts.json
│   │   ├── quizzes.json
│   │   └── questions.json
│   ├── csv/
│   │   └── results.csv
│   └── .htaccess
│
├── teacher/
│   ├── dashboard.php
│   ├── create_quiz.php
│   ├── encode_questions.php
│   ├── review_questions.php
│   ├── edit_question.php
│   ├── delete_question.php
│   ├── manage_quiz.php
│   ├── publish_quiz.php
│   ├── delete_quiz.php
│   ├── view_results.php
│   └── export_results.php
│
├── student/
│   ├── dashboard.php
│   ├── enter_quiz_id.php
│   ├── quiz_details.php
│   ├── take_quiz.php
│   ├── submit_quiz.php
│   └── quiz_results.php
│
├── registration/
│   ├── teacher_register.php
│   └── student_register.php
│
├── sign_in/
│   ├── teacher_login.php
│   ├── student_login.php
│   └── logout.php
│
├── includes/
│   ├── functions.php
│   ├── session.php
│   ├── message.php
│   └── csrf.php
│
├── style/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── script.js
│
├── assets/
│   └── quizit-logo.webp
│
└── index.php
```

---

## 9. Suggested user-defined functions

Keep the functions small and give each one a clear purpose. Avoid building one very large function that handles an entire page.

| Function | Responsibility |
|---|---|
| `validateRegistration()` | Validate registration values. |
| `validateLogin()` | Validate login values. |
| `findAccount()` | Find an account by email. |
| `validateQuiz()` | Validate quiz details and question count. |
| `generateQuizID()` | Generate a unique quiz ID. |
| `findQuiz()` | Find a quiz by ID. |
| `validateQuestion()` | Validate question text, choices, and correct answer. |
| `getQuizQuestions()` | Get questions belonging to a quiz. |
| `saveJson()` | Save an array to a JSON file. |
| `loadJson()` | Read a JSON file into an array. |
| `updateQuestion()` | Update a question in JSON. |
| `deleteQuestion()` | Delete one question. |
| `deleteQuiz()` | Delete a quiz and its related data. |
| `calculateScore()` | Calculate the score on the server. |
| `saveResult()` | Append a result to CSV. |
| `readResults()` | Read CSV results. |
| `requireLogin()` | Protect pages from logged-out users. |
| `requireRole()` | Check the user's account role. |
| `verifyCsrfToken()` | Validate form request tokens. |

---

## 10. Development order

Build and test the system in small stages:

1. Create folders, JSON files, and the CSV file.
2. Build shared session, message, JSON, and validation functions.
3. Build separate teacher and student registration pages.
4. Build separate teacher and student login pages.
5. Build the teacher dashboard and quiz creation form.
6. Build question encoding and question-count validation.
7. Build question preview, editing, and deletion.
8. Build quiz publishing and Quiz ID access.
9. Build the student quiz-taking and submission pages.
10. Build score calculation and CSV saving.
11. Build teacher result filtering and CSV export.
12. Build quiz deletion and related-data cleanup.
13. Apply CSS, JavaScript, and test invalid inputs and unauthorized access.

**Keep the prototype scope manageable:** use multiple-choice questions with four choices, one correct answer, and CSV results. Add timers, random questions, images in questions, and advanced analytics only if time allows.
