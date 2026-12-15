# QuizIt – Complete UI/UX Redesign, Responsive Layout, and Consistent Navigation

Act as a senior UI/UX designer and frontend developer. Redesign the entire QuizIt application, focusing on visual consistency, accessibility, responsiveness, and easy navigation.

Prioritize the frontend and UI before modifying any backend functionality.

## 1. Overall Design Direction

Create a modern, polished, professional educational quiz platform.

Use this consistent design system:

- Primary background: Dark navy (#06111F).
- Secondary background: Deep blue-black (#0B1728).
- Accent color: Teal (#08B6B5).
- Primary button: Blue gradient (#3478F6 to #2457D6).
- Secondary accent: Purple (#873DEB).
- Main content cards: White (#FFFFFF).
- Alternative card background: Light blue (#F5F8FF).
- Main text: Dark navy (#10243E).
- Secondary text: Muted gray (#718096).

Use subtle teal and purple ambient gradient lighting.

Keep the design clean, professional, readable, and visually balanced.

## 2. QuizIt Logo and Branding

Make the QuizIt logo a recognizable and prominent part of the interface.

Requirements:

- Use the existing QuizIt logo.
- Display the logo beside the QuizIt name.
- Make the logo clearly visible in the landing page header.
- Display it prominently in the teacher and student sidebars.
- Preserve its original proportions.
- Do not stretch, distort, or unnecessarily crop it.
- Use appropriate spacing between the logo and brand name.
- Make the logo responsive without making it too small.
- Maintain consistent logo placement throughout the application.

The logo should stand out against the dark navy background.

## 3. Main Landing Page (index.php)

Redesign the landing page as an attractive educational platform.

Include:

- QuizIt logo and brand name.
- Clean header and navigation.
- Prominent hero section.
- Large heading: "Make Learning More Engaging."
- Short platform description.
- Two prominent role-selection buttons:
  - Teacher
  - Student
- Subtle teal and purple background lighting.
- Clear visual hierarchy.
- Responsive layout.

Keep the Teacher and Student buttons visually distinct but consistent.

## 4. Persistent Sidebar Navigation

Create a consistent sidebar for both teacher and student workspaces.

### Teacher Navigation

- Dashboard
- Create a Quiz
- My Quizzes
- Results
- Logout

### Student Navigation

- Dashboard
- Enter Quiz ID
- Logout

### Sidebar Behavior

- Keep the sidebar visible when navigating between pages.
- Use a fixed or sticky sidebar on desktop.
- The sidebar must not disappear when opening another navigation page.
- Keep the QuizIt logo at the top.
- Keep navigation items in consistent positions.
- Highlight the currently active navigation item.
- Use consistent icons and labels.
- Add subtle hover effects.
- Keep Logout at the bottom of the sidebar.
- Ensure the content area does not overlap the sidebar.
- Allow sidebar navigation to remain accessible while the main content scrolls.

### Mobile Navigation

On smaller screens:

- Replace the permanent sidebar with a collapsible navigation drawer.
- Add a visible menu button.
- Allow users to open and close the navigation.
- Close the drawer after selecting a navigation item.
- Keep the QuizIt logo visible in the mobile header.
- Ensure navigation is accessible without covering important content permanently.

Do not create a completely different navigation design for every page.

## 5. Responsive Design Requirements

Make the entire application responsive across desktop, tablet, and mobile devices.

### Desktop (1200px and above)

- Full sidebar navigation.
- Spacious main content area.
- Properly aligned cards and forms.
- Balanced whitespace.
- Comfortable typography.

### Tablet (768px–1199px)

- Use a narrower sidebar or collapsible sidebar.
- Adjust card widths.
- Maintain readable typography.
- Prevent navigation and content overlap.
- Keep buttons and forms properly aligned.

### Mobile (below 768px)

- Use a mobile header with a menu button.
- Use a collapsible sidebar or navigation drawer.
- Display cards in a single-column layout.
- Make forms fit the available screen width.
- Make buttons easy to tap.
- Stack action buttons when necessary.
- Prevent horizontal scrolling.
- Keep headings and descriptions readable.
- Make tables responsive using horizontal scrolling or an appropriate stacked layout.

Test the layouts at different screen sizes.

Do not simply shrink the desktop layout. Adapt the layout to the available screen space.

## 6. Content Cards and Containers

Redesign all content cards to complement the dark background.

Requirements:

- White or slightly blue-tinted surfaces.
- 18–22px rounded corners.
- Soft shadows.
- Subtle borders.
- Consistent internal padding.
- Clear heading and description hierarchy.
- Consistent input field styling.
- Coordinated button styles.

Avoid excessive glass effects that reduce readability.

## 7. Authentication Pages

Apply the same design to:

- Teacher Login
- Student Login
- Teacher Registration
- Student Registration

Include:

- Centered authentication cards.
- Prominent QuizIt branding.
- Clear page titles.
- Short descriptions.
- Consistent input fields.
- Clear error and validation messages.
- Easy-to-find links between registration and login.
- Responsive authentication layouts.

### 7.1 Teacher and Student Sign In Pages

Both sign-in pages must use the same visual design and input-field structure.

**Email field:**

- Display an email/envelope icon inside the input field on the left.
- Use an appropriate placeholder such as "Enter your email address."
- Keep the icon aligned vertically with the input text.
- Maintain consistent spacing between the icon and text.
- Do not allow the icon to overlap the user's input.

**Password field:**

- Display a lock icon inside the input field on the left.
- Use an appropriate placeholder such as "Enter your password."
- Add an eye icon button on the right side of the password input.
- The eye icon must toggle between showing and hiding the password.
- Use an open-eye icon when the password is visible.
- Use a closed-eye icon when the password is hidden.
- Keep the eye icon properly aligned inside the input field.
- Make the eye icon clickable and accessible.
- Use `type="password"` by default.
- Change to `type="text"` when the user clicks the eye icon.
- Allow the user to click again to hide the password.
- Use simple JavaScript for the toggle behavior.
- Do not change the existing PHP login processing or input names.

**Additional requirements:**

- Use consistent icon sizes and colors.
- Use subtle focus effects when an input is selected.
- Ensure icons remain visible against the input background.
- Keep all input fields usable on mobile devices.
- Use buttons for interactive eye icons with appropriate accessible labels.
- Ensure the email and password icons do not interfere with form submission.

### 7.2 Registration Pages

Apply the same input styling to teacher and student registration.

Include:

- Email icon for the email field.
- Lock icon for password fields.
- Eye toggle for password visibility.
- Matching styling for the confirm password field.
- Appropriate icons for other fields where useful.

Keep registration and login pages visually consistent.

## 8. Teacher Workspace

Use the shared sidebar and content layout.

Include:

- Dashboard
- Create a Quiz
- My Quizzes
- Results
- Logout

Dashboard content:

- Welcome message.
- Create a Quiz button.
- View Results button.
- My Quizzes section.
- Quiz information cards.
- Total quiz count.

Each quiz card should display:

- Quiz title.
- Subject.
- Number of questions.
- Quiz ID.
- Add Questions action.
- Manage Quiz action.

Keep information organized and easy to scan.

## 9. Student Workspace

Use the same overall dashboard design.

Navigation:

- Dashboard
- Enter Quiz ID
- Logout

Dashboard content:

- Student welcome message.
- Section information.
- Enter Quiz ID button.
- Recent quiz results.
- Empty state when there are no results.

Keep the student experience simple and easy to understand.

## 10. Quiz Creation and Question Encoding

Make question creation straightforward.

Include:

- Quiz title.
- Subject.
- Question input.
- Multiple-choice answer fields.
- Correct-answer selection.
- Add Question button.
- Preview Questions section.
- Edit and Delete Question actions.
- Save Quiz button.

Use separate question cards with consistent spacing.

## 11. Quiz Preview and Student Quiz Interface

Include:

- Clear question numbering.
- Spacious answer choices.
- Selected-answer highlighting.
- Visible progress indicator.
- Previous and Next buttons.
- Submit Quiz button.
- Submission confirmation.

Make the quiz-taking interface comfortable on mobile devices.

## 12. Results Interface

Use organized result cards and tables.

Include:

- Student name.
- Section.
- Quiz title.
- Score.
- Date submitted.
- Export to CSV action.

Use readable table headers, subtle alternating row backgrounds, and responsive table layouts.

## 13. Shared Design Consistency

All pages must follow the same design system.

Maintain consistent:

- Logo placement.
- Background colors.
- Sidebar dimensions.
- Navigation spacing.
- Active navigation indicators.
- Typography.
- Button sizes.
- Card styles.
- Input fields.
- Email, password, and eye icons.
- Border radiuses.
- Shadows.
- Hover and focus effects.
- Responsive breakpoints.

Avoid creating separate visual styles for individual pages.

## 14. Development Restrictions and Technology

IMPORTANT:

- PHP must remain the primary programming language for the application.
- Use procedural PHP and beginner-friendly coding practices.
- Use HTML and CSS for the frontend structure and design.
- Bootstrap 5 may be used for responsive layouts, forms, buttons, cards, tables, and navigation components.
- Use custom CSS to maintain the QuizIt visual identity.
- Use simple JavaScript only when necessary for basic interface interactions, such as password visibility and mobile navigation.
- Avoid React, Vue, Laravel, and other unnecessary frameworks.
- Do not use object-oriented PHP or complicated programming patterns.
- Prioritize frontend design improvements before modifying backend functionality.
- Inspect the existing project structure before making changes.
- Do not modify existing PHP backend operations unless absolutely necessary.
- Do not change JSON or CSV data structures.
- Do not modify session handling or existing form-processing logic.
- Do not rename existing PHP files.
- Do not break existing navigation links.
- Do not remove working features.
- Preserve existing form methods, input names, actions, and backend connections.
- Reuse existing PHP files and shared CSS files whenever possible.
- Keep the code simple, organized, maintainable, and easy to explain during a project presentation.
- Make changes incrementally and test each page.

## 15. Final Objective

QuizIt must look and feel like one complete, professionally designed educational platform.

The landing page should establish a strong visual identity. The authentication pages should feel consistent. The teacher and student dashboards should share the same design language.

Both sign-in pages must have properly positioned email and password icons, plus a working open/close eye icon for password visibility.

Most importantly, navigation must remain accessible and consistent across every page, with responsive behavior on desktop, tablet, and mobile devices.

Focus on usability, visual hierarchy, accessibility, and maintainable code.