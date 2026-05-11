<!DOCTYPE html>
<html>

<head>

    <title>Career Guidance Registration</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<!-- ADMIN LOGIN BUTTON -->

<a href="admin-login.php" class="top-admin">

    Admin Login

</a>

<div class="container">

    <h1>Career Guidance Program 2026</h1>

    <p>
        After 12th என்ன படிக்கலாம்?  
        Career opportunities பற்றி அறிய register பண்ணுங்கள்.
    </p>

    <form action="register.php" method="POST">

        <!-- STUDENT NAME -->

        <input type="text"
               name="student_name"
               placeholder="Student Name"
               required>

        <!-- EMAIL -->

        <input type="email"
               name="email"
               placeholder="Email Address"
               required>

        <!-- SCHOOL -->

        <input type="text"
               name="school_name"
               placeholder="School Name"
               required>

        <!-- GROUP SELECT -->

        <select name="group_name"
                id="groupSelect"
                onchange="showGroupInput()"
                required>

            <option value="">Select 12th Group</option>

            <option>Computer Science</option>

            <option>Biology Maths</option>

            <option>Commerce CA</option>

            <option>Biology CS</option>

            <option>Commerce Maths</option>

            <option value="Others">Others</option>

        </select>

        <!-- OTHER GROUP -->

        <input type="text"
               name="other_group"
               id="otherGroup"
               placeholder="Enter Your Group"
               style="display:none;">

        <!-- PHONE -->

        <input type="text"
               name="phone"
               placeholder="Phone Number"
               required>

        <!-- COURSE SELECT -->

        <select name="interested_course"
                id="courseSelect"
                onchange="showCourseInput()"
                required>

            <option value="">Interested Course</option>

            <option>BCA</option>

            <option>BSc Computer Science</option>

            <option>BCom</option>

            <option>BE CSE</option>

            <option>Data Science</option>

            <option value="Others">Others</option>

        </select>

        <!-- OTHER COURSE -->

        <input type="text"
               name="other_course"
               id="otherCourse"
               placeholder="Enter Interested Course"
               style="display:none;">

        <!-- BUTTON -->

        <button type="submit">

            Register Now

        </button>

    </form>

</div>

<script>

function showGroupInput(){

    let group = document.getElementById("groupSelect").value;

    if(group == "Others"){

        document.getElementById("otherGroup").style.display = "block";

    }
    else{

        document.getElementById("otherGroup").style.display = "none";

    }
}

function showCourseInput(){

    let course = document.getElementById("courseSelect").value;

    if(course == "Others"){

        document.getElementById("otherCourse").style.display = "block";

    }
    else{

        document.getElementById("otherCourse").style.display = "none";

    }
}

</script>

</body>
</html>