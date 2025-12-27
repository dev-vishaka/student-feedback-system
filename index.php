<!DOCTYPE html>
<html>

<head>
  <title>Student Feedback System</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta http-equiv="content-Type" content="text/html; charset=utf-8" />
  <script type="application/x-javascript">
    addEventListener("load", function() {
      setTimeout(hideURLbar, 0);
    }, false);

    function hideURLbar() {
      window.scrollTo(0, 1);
    }
  </script>
  <link href="css/styles.css" rel="stylesheet" type="text/css" media="all" />
</head>

<body>
  <form action="php/admin.php" method="POST">
    <div class="admin-login">
      <input type="submit" name="admin" value="Admin" id="admin" />
    </div>
  </form>

  <h1 class="main-heading">Student Feedback System</h1>

  <div class="container">
    <h3>
      Fill this student feedback form so that we can make our teaching better.
    </h3>

    <form action="php/feedback.php" method="post" class="student-form">
      <div class="student-details">
        <label for="year">Academic Year</label>
        <select name="year" id="year">
          <option value="2024">2023 - 2024</option>
          <!-- <option value="2023">2023</option>
          <option value="2022">2022</option>
          <option value="2021">2021</option> -->
        </select>
        <br />

        <label for="sem">Semester</label>
        <select name="sem" id="sem">
          <!-- <option value="1st">Sem 1</option>
          <option value="2nd">Sem 2</option>
          <option value="3rd">Sem 3</option>
          <option value="4th">Sem 4</option> -->
          <option value="5th">Sem 5</option>
          <option value="6th">Sem 6</option>
        </select>
        <br />

        <label for="date">Date of Feedback</label>
        <input type="date" id="date" name="date" />
        <br />

        <label for="branch">Branch</label>
        <select name="branch" id="branch">
          <option value="BA">B.A</option>
          <option value="BCOM">B.COM</option>
          <option value="BSC">B.SC</option>
          <option value="BCA">B.C.A</option>
          <option value="BBA">B.B.A</option>
        </select>
        <br />

        <label for="faculty">Faculty</label>
        <select name="faculty" id="faculty">
          <option value="Commerce & Management">Commerce & Management</option>
          <option value="Science & Technology">Science & Technology</option>
          <option value="Humanities">Humanities</option>
        </select>
        <br />

        <label for="RollNo">Roll No</label>
        <input type="number" name="RollNo" id="RollNo">
        </input>
        <br />
      </div>

      <div class="student-feedback">
        <!-- Question 1 -->
        <h4>
          1) How would you rate the teacher's communication skills?
        </h4>
        <label>
          <input type="radio" id="ques-1-5" name="ques1" value="Excellent" />
          Excellent
        </label>
        <label>
          <input type="radio" id="ques-1-4" name="ques1" value="Very Good" />
          Very Good
        </label>
        <label>
          <input type="radio" id="ques-1-3" name="ques1" value="Good" />
          Good
        </label>
        <label>
          <input type="radio" id="ques-1-2" name="ques1" value="Average" />
          Average
        </label>
        <label>
          <input type="radio" id="ques-1-1" name="ques1" value="Below Average" />
          Below Average
        </label>
        <br /><br />
        <!-- Question 2 -->
        <h4>2) Effectiveness of Collage in terms of:</h4>
        <!-- Question 2-i -->
        <h4>i. Technical Content</h4>
        <label>
          <input type="radio" id="ques-2i-5" name="ques-2i" value="Excellent" />
          Excellent
        </label>
        <label>
          <input type="radio" id="ques-2i-4" name="ques-2i" value="Very Good" />
          Very Good
        </label>
        <label>
          <input type="radio" id="ques-2i-3" name="ques-2i" value="Good" />
          Good
        </label>
        <label>
          <input type="radio" id="ques-2i-2" name="ques-2i" value="Average" />
          Average
        </label>
        <label>
          <input type="radio" id="ques-2i-1" name="ques-2i" value="Below Average" />
          Below Average
        </label>
        <br /><br />
        <!-- Question 2-ii -->
        <h4>ii. Course Content</h4>
        <label>
          <input type="radio" id="ques-2ii-5" name="ques-2ii" value="Excellent" />
          Excellent
        </label>
        <label>
          <input type="radio" id="ques-2ii-4" name="ques-2ii" value="Very Good" />
          Very Good
        </label>
        <label>
          <input type="radio" id="ques-2ii-3" name="ques-2ii" value="Good" />
          Good
        </label>
        <label>
          <input type="radio" id="ques-2ii-2" name="ques-2ii" value="Average" />
          Average
        </label>
        <label>
          <input type="radio" id="ques-2ii-1" name="ques-2ii" value="Below Average" />
          Below Average
        </label>
        <br /><br />
        <!-- Question 2-iii -->
        <h4>
          iii. Examination
        </h4>
        <label>
          <input type="radio" id="ques-2iii-5" name="ques-2iii" value="Excellent" />
          Excellent
        </label>
        <label>
          <input type="radio" id="ques-2iii-4" name="ques-2iii" value="Very Good" />
          Very Good
        </label>
        <label>
          <input type="radio" id="ques-2iii-3" name="ques-2iii" value="Good" />
          Good
        </label>
        <label>
          <input type="radio" id="ques-2iii-2" name="ques-2iii" value="Average" />
          Average
        </label>
        <label>
          <input type="radio" id="ques-2iii-1" name="ques-2iii" value="Below Average" />
          Below Average
        </label>
        <br /><br />
        <!-- Question 2-iv -->
        <h4>iv. Lab Work</h4>
        <label>
          <input type="radio" id="ques-2iv-5" name="ques-2iv" value="Excellent" />
          Excellent
        </label>
        <label>
          <input type="radio" id="ques-2iv-4" name="ques-2iv" value="Very Good" />
          Very Good
        </label>
        <label>
          <input type="radio" id="ques-2iv-3" name="ques-2iv" value="Good" />
          Good
        </label>
        <label>
          <input type="radio" id="ques-2iv-2" name="ques-2iv" value="Average" />
          Average
        </label>
        <label>
          <input type="radio" id="ques-2iv-1" name="ques-2iv" value="Below Average" />
          Below Average
        </label>
        <br /><br />
        <!-- Question 2-v -->
        <h4>v. Other Facilities</h4>
        <label>
          <input type="radio" id="ques-2v-5" name="ques-2v" value="Excellent" />
          Excellent
        </label>
        <label>
          <input type="radio" id="ques-2v-4" name="ques-2v" value="Very Good" />
          Very Good
        </label>
        <label>
          <input type="radio" id="ques-2v-3" name="ques-2v" value="Good" />
          Good
        </label>
        <label>
          <input type="radio" id="ques-2v-2" name="ques-2v" value="Average" />
          Average
        </label>
        <label>
          <input type="radio" id="ques-2v-1" name="ques-2v" value="Below Average" />
          Below Average
        </label>
        <br /><br />
        <!-- Question 3 -->
        <h4>3) Did the classroom environment support a positive and conducive learning experience?</h4>
        <label>
          <input type="radio" id="ques3-5" name="ques3" value="Excellent" />
          Excellent
        </label>
        <label>
          <input type="radio" id="ques3-4" name="ques3" value="Very Good" />
          Very Good
        </label>
        <label>
          <input type="radio" id="ques3-3" name="ques3" value="Good" />
          Good
        </label>
        <label>
          <input type="radio" id="ques3-2" name="ques3" value="Average" />
          Average
        </label>
        <label>
          <input type="radio" id="ques3-1" name="ques3" value="Below Average" />
          Below Average
        </label>
        <br /><br />
        <!-- Question 4 -->
        <h4>4) how satisfied are you with the overall course experience?</h4>
        <label>
          <input type="radio" id="ques4-5" name="ques4" value="Excellent" />
          Excellent
        </label>
        <label>
          <input type="radio" id="ques4-4" name="ques4" value="Very Good" />
          Very Good
        </label>
        <label>
          <input type="radio" id="ques4-3" name="ques4" value="Good" />
          Good
        </label>
        <label>
          <input type="radio" id="ques4-2" name="ques4" value="Average" />
          Average
        </label>
        <label>
          <input type="radio" id="ques4-1" name="ques4" value="Below Average" />
          Below Average
        </label>
        <br /><br />
        <!-- Question 5 -->
        <h4>5) Do you have any specific suggestions for improving the course?</h4>
        <textarea name="remarks" rows="5"></textarea>
        <br /><br />
      </div>

      <div class="submit-form">
        <input type="submit" name="submit" value="Submit" id="submit" />
      </div>
    </form>
    <br />
  </div>
  <div class="copyright-text">
    <p>© Copyright Ankita 2024</p>
  </div>
</body>

</html>