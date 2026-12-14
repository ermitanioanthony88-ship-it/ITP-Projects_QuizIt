# Integ_System_QuizIt
System Features


<h1>Project Notes:</h1>
<table>
      <tr><td>Teacher and Student Account Login</td></tr>
      <tr><td>Create Quiz – Allows teachers to create quizzes.</td></tr>
      <tr><td>Encode Questions – Allows teachers to add questions, choices, and correct answers.</td></tr>
      <tr><td>View Available Quizzes – Allows students to see assigned quizzes.</td></tr>
      <tr><td>Take and Submit Quiz </td></tr>
      <tr><td>Save and Export Results to CSV</td></tr>
      <tr><td>View Results and Scores</td></tr>
      <tr><td>QuizIt is a web-based quiz platform for teachers and students.</td></tr>
      <tr><td>Teachers can view and export student results using only in a CSV file.</td></tr>
      <tr><td>JSON files are used to store accounts, quizzes, and questions, while CSV files store quiz results.</td></tr>
      <tr><td>The system does not support multiplayer quizzes, or advanced analytics.</td></tr>
</table>

<h1>Quick Overview</h1>
<p>
      QuizIt is a simple web-based quiz platform designed for teachers and students. It allows teachers to create quizzes, encode questions and answers, and manage student scores. Students can access available quizzes by entering a Quiz ID, answer questions, submit their quizzes, and view their results.
The system uses JSON files to store user accounts, quiz information, and questions, while CSV files are used to save and export quiz results.
The main purpose of QuizIt is to provide a simple way for teachers to conduct quizzes, record student scores, and organize results according to student sections.
</p>

<h3>User Types</h3>
<b>The system has two types of users:</b>
<p>Teacher - Teachers are responsible for creating and managing quizzes, encoding questions, and viewing student results.</p>
<p>Student - Students can enter a Quiz ID, take available quizzes, submit answers, and view their scores.</p>

<h2>Teacher Account Features</h2>
<table border="1">
    <thead>
        <tr>
            <th>Feature</th>
            <th>Description</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Teacher Login</td>
            <td>Allows teachers to log in using their registered accounts.</td>
        </tr>
        <tr>
            <td>Create Quiz</td>
            <td>Allows teachers to create new quizzes and generate a Quiz ID.</td>
        </tr>
        <tr>
            <td>Encode Questions</td>
            <td>Allows teachers to add questions, choices, and correct answers.</td>
        </tr>
        <tr>
            <td>Manage Quizzes</td>
            <td>Allows teachers to view and manage the quizzes they created.</td>
        </tr>
        <tr>
            <td>View Results and Scores</td>
            <td>Displays students' scores after completing a quiz.</td>
        </tr>
        <tr>
            <td>Sort Students by Section</td>
            <td>Allows teachers to organize student results according to their respective sections.</td>
        </tr>
        <tr>
            <td>Export Results to CSV</td>
            <td>Allows teachers to download quiz results in CSV format for record-keeping.</td>
        </tr>
    </tbody>
</table>

<h2>Student Account Features</h2>
<table border="1">
    <thead>
        <tr>
            <th>Feature</th>
            <th>Description</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Student Login</td>
            <td>Allows students to log in using their registered accounts.</td>
        </tr>
        <tr>
            <td>Enter Quiz ID</td>
            <td>Allows students to enter a Quiz ID provided by their teacher.</td>
        </tr>
        <tr>
            <td>Take Quiz</td>
            <td>Allows students to answer questions and select their choices.</td>
        </tr>
        <tr>
            <td>Submit Quiz</td>
            <td>Allows students to submit their answers for checking.</td>
        </tr>
        <tr>
            <td>View Quiz Results</td>
            <td>Displays the student's score after submitting the quiz.</td>
        </tr>
    </tbody>
</table>

<h2>How the System Works</h2>
<p>The proposed system follows this process: <br><br>
1. User Login - Teacher or Student<br>
 >Teacher - Create Quiz-> Generate Quiz ID -> View Results (Sort by Section) -> Export Results (Sort by Section)<br>
 >Student - Enter Quiz ID -> Answer Questions -> Submit Quiz -> See Results -> Account management<br>
2. Check and Record Scores - Automatically check answers and save results.<br>
3. View Results - Students view their own scores; teachers view and sort class results.<br>
4. Export Results - CSV File - Teachers download student quiz records.<br>
</p>

<h2>File Types</h2>
<table border="1">
      <thead>
            <tr>
                  <th>File Format</th>
                  <th>Purpose</th>
                  <th>Stored Information</th>
            </tr>
      </thead>
      <tbody>
            <tr>
                  <td>JSON</td>
                  <td>Stores system data</td>
                  <td>User accounts, quizzes, questions, choices, correct answers</td>
            </tr>
            <tr>
                  <td>CSV</td>
                  <td>Stores quiz results</td>
                  <td>Student name, section, Quiz ID, score, total items, date</td>
            </tr>
      </tbody>
</table>

<h2>The Parts</h2>
<table>
      <thead>
            <tr>
                  <th>Tech</th>
                  <th>Usage</th>
            </tr>
      </thead>
      <tbody>
            <tr>
                  <td>HTML</td>
                  <td>Website structure</td>
            </tr>
            <tr>
                  <td>CSS</td>
                  <td>Website design and layout</td>
            </tr>
            <tr>
                  <td>Javascrip</td>
                  <td>Basic client-side interactions</td>
            </tr>
            <tr>
                  <td>PHP</td>
                  <td>Backend processing, login, quiz checking, and file management</td>
            </tr>
            <tr>
                  <td>JSON</td>
                  <td>Storage of accounts, quizzes, and questions</td>
            </tr>
            <tr>
                  <td>CSV</td>
                  <td>Storage and export of quiz results</td>
            </tr>
      </tbody>
</table>
